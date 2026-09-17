<?php
/**
 * SushobhaCRM — 1-Click OAuth 2.0 Callback Receiver
 * Handles authorization codes, exchanges them for long-lived tokens,
 * automatically extracts managed pages/profiles, and updates social_accounts.
 */
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
requireLogin();

$pdo = db();

// Check for OAuth provider error responses
if (!empty($_GET['error'])) {
    $errDesc = sanitize($_GET['error_description'] ?? $_GET['error_reason'] ?? $_GET['error']);
    setFlash('warning', 'OAuth connection was not completed: ' . $errDesc);
    header('Location: accounts.php');
    exit;
}

$platform = sanitize($_GET['platform'] ?? $_SESSION['oauth_platform'] ?? '');
$validPlatforms = ['facebook', 'instagram', 'linkedin', 'google_business', 'twitter', 'youtube'];

if (!in_array($platform, $validPlatforms, true)) {
    setFlash('danger', 'Unknown OAuth platform in callback response.');
    header('Location: accounts.php');
    exit;
}

// Security Check: Verify CSRF State
$savedState = $_SESSION['oauth_state_' . $platform] ?? '';
$receivedState = $_GET['state'] ?? '';

if (empty($receivedState) || empty($savedState) || !hash_equals($savedState, $receivedState)) {
    setFlash('danger', 'Security verification failed: OAuth state mismatch or expired session. Please try connecting again.');
    header('Location: accounts.php');
    exit;
}
unset($_SESSION['oauth_state_' . $platform]);

$code = trim($_GET['code'] ?? '');
if (empty($code)) {
    setFlash('danger', 'Authorization code missing from official platform response.');
    header('Location: accounts.php');
    exit;
}

// Retrieve App Credentials
$lookupPlatform = $platform;
if ($platform === 'instagram') {
    $hasIg = $pdo->query("SELECT id FROM oauth_apps WHERE platform = 'instagram' AND is_active = 1")->fetchColumn();
    if (!$hasIg) {
        $lookupPlatform = 'facebook';
    }
}

$stmt = $pdo->prepare("SELECT * FROM oauth_apps WHERE platform = ? AND is_active = 1 LIMIT 1");
$stmt->execute([$lookupPlatform]);
$app = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$app || empty($app['app_id']) || empty($app['app_secret'])) {
    setFlash('danger', 'OAuth App Credentials missing for ' . ucfirst($platform));
    header('Location: accounts.php');
    exit;
}

$redirectUri = BASE_URL . '/modules/social/oauth_callback.php?platform=' . urlencode($platform);

/**
 * Robust JSON cURL helper
 */
function oauthCurl(string $url, string $method = 'GET', array $params = [], array $headers = []): array {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 8);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    if (strtoupper($method) === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        if (!empty($params)) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));
        }
    } elseif (!empty($params)) {
        $url .= (strpos($url, '?') !== false ? '&' : '?') . http_build_query($params);
    }

    curl_setopt($ch, CURLOPT_URL, $url);
    if (!empty($headers)) {
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    }

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr = curl_error($ch);
    curl_close($ch);

    if ($curlErr) {
        return ['ok' => false, 'code' => $httpCode, 'error' => 'Network error: ' . $curlErr];
    }

    $data = json_decode($response, true);
    return ['ok' => ($httpCode >= 200 && $httpCode < 300), 'code' => $httpCode, 'data' => $data, 'raw' => $response];
}

try {
    if ($lookupPlatform === 'facebook') {
        // ── 1. Exchange Code for Short-Lived User Access Token ─────────────
        $tokenRes = oauthCurl('https://graph.facebook.com/v19.0/oauth/access_token', 'GET', [
            'client_id'     => trim($app['app_id']),
            'client_secret' => trim($app['app_secret']),
            'redirect_uri'  => $redirectUri,
            'code'          => $code
        ]);

        if (!$tokenRes['ok'] || empty($tokenRes['data']['access_token'])) {
            $err = $tokenRes['data']['error']['message'] ?? 'Failed to exchange code for access token';
            throw new Exception("Meta Token Exchange Error: " . $err);
        }

        $shortToken = $tokenRes['data']['access_token'];

        // ── 2. Exchange for 60-Day Long-Lived User Access Token ────────────
        $longTokenRes = oauthCurl('https://graph.facebook.com/v19.0/oauth/access_token', 'GET', [
            'grant_type'        => 'fb_exchange_token',
            'client_id'         => trim($app['app_id']),
            'client_secret'     => trim($app['app_secret']),
            'fb_exchange_token' => $shortToken
        ]);

        $userToken = (!empty($longTokenRes['data']['access_token'])) 
            ? $longTokenRes['data']['access_token'] 
            : $shortToken;

        // ── 3. Fetch Managed Facebook Pages and Linked Instagram Accounts ──
        $pagesRes = oauthCurl('https://graph.facebook.com/v19.0/me/accounts', 'GET', [
            'fields'       => 'id,name,category,access_token,followers_count,fan_count,picture{url},instagram_business_account{id,username,profile_picture_url,followers_count}',
            'access_token' => $userToken
        ]);

        if (!$pagesRes['ok'] || empty($pagesRes['data']['data'])) {
            // Check if user has personal account or test user info
            $meRes = oauthCurl('https://graph.facebook.com/v19.0/me?fields=id,name,picture{url}&access_token=' . urlencode($userToken));
            if ($meRes['ok'] && !empty($meRes['data']['id'])) {
                $me = $meRes['data'];
                $avatar = $me['picture']['data']['url'] ?? '';

                // Upsert Facebook Account
                $upsert = $pdo->prepare("
                    INSERT INTO social_accounts (platform, account_id, account_name, handle, avatar_url, followers_count, is_connected, access_token, last_synced_at)
                    VALUES ('facebook', ?, ?, ?, ?, 0, 1, ?, NOW())
                    ON DUPLICATE KEY UPDATE 
                        account_name=VALUES(account_name), handle=VALUES(handle), avatar_url=VALUES(avatar_url),
                        is_connected=1, access_token=VALUES(access_token), last_synced_at=NOW()
                ");
                $upsert->execute([$me['id'], $me['name'], '@' . strtolower(preg_replace('/[^a-zA-Z0-9_]/', '', $me['name'])), $avatar, $userToken]);

                setFlash('success', "Connected Facebook Account \"{$me['name']}\" successfully via OAuth!");
                header('Location: accounts.php');
                exit;
            }

            throw new Exception("No managed Facebook Pages found on this Meta account. Ensure your Facebook account has admin access to a Facebook Page.");
        }

        $pages = $pagesRes['data']['data'];
        $firstPage = $pages[0];

        $pageId      = $firstPage['id'];
        $pageName    = $firstPage['name'];
        $pageToken   = $firstPage['access_token'] ?? $userToken; // Permanent Page Token
        $followers   = (int)($firstPage['followers_count'] ?? $firstPage['fan_count'] ?? 0);
        $avatarUrl   = $firstPage['picture']['data']['url'] ?? '';
        $cleanHandle = '@' . strtolower(preg_replace('/[^a-zA-Z0-9_]/', '', $pageName));

        // Upsert Facebook Page
        $upsertFb = $pdo->prepare("
            INSERT INTO social_accounts (platform, account_id, account_name, handle, avatar_url, followers_count, is_connected, access_token, last_synced_at)
            VALUES ('facebook', ?, ?, ?, ?, ?, 1, ?, NOW())
            ON DUPLICATE KEY UPDATE 
                account_id=VALUES(account_id), account_name=VALUES(account_name), handle=VALUES(handle),
                avatar_url=VALUES(avatar_url), followers_count=VALUES(followers_count), is_connected=1,
                access_token=VALUES(access_token), last_synced_at=NOW()
        ");
        $upsertFb->execute([$pageId, $pageName, $cleanHandle, $avatarUrl, $followers, $pageToken]);

        $connectedMsg = "Connected Facebook Page \"{$pageName}\" (" . number_format($followers) . " followers)";

        // Check if there is an Instagram Business Account linked to this page
        if (!empty($firstPage['instagram_business_account'])) {
            $ig = $firstPage['instagram_business_account'];
            $igId        = $ig['id'];
            $igUsername  = $ig['username'] ?? $pageName;
            $igFollowers = (int)($ig['followers_count'] ?? 0);
            $igAvatar    = $ig['profile_picture_url'] ?? $avatarUrl;

            $upsertIg = $pdo->prepare("
                INSERT INTO social_accounts (platform, account_id, account_name, handle, avatar_url, followers_count, is_connected, access_token, last_synced_at)
                VALUES ('instagram', ?, ?, ?, ?, ?, 1, ?, NOW())
                ON DUPLICATE KEY UPDATE 
                    account_id=VALUES(account_id), account_name=VALUES(account_name), handle=VALUES(handle),
                    avatar_url=VALUES(avatar_url), followers_count=VALUES(followers_count), is_connected=1,
                    access_token=VALUES(access_token), last_synced_at=NOW()
            ");
            $upsertIg->execute([$igId, $igUsername, '@' . $igUsername, $igAvatar, $igFollowers, $pageToken]);

            $connectedMsg .= " and linked Instagram Business account \"@{$igUsername}\"";
        }

        setFlash('success', "⚡ 1-Click OAuth Success: " . $connectedMsg . " in seconds!");
        header('Location: accounts.php');
        exit;

    } elseif ($lookupPlatform === 'linkedin') {
        // LinkedIn OAuth Token Exchange
        $tokenRes = oauthCurl('https://www.linkedin.com/oauth/v2/accessToken', 'POST', [
            'grant_type'    => 'authorization_code',
            'code'          => $code,
            'redirect_uri'  => $redirectUri,
            'client_id'     => trim($app['app_id']),
            'client_secret' => trim($app['app_secret'])
        ]);

        if (!$tokenRes['ok'] || empty($tokenRes['data']['access_token'])) {
            $err = $tokenRes['data']['error_description'] ?? 'Failed to exchange LinkedIn authorization code';
            throw new Exception("LinkedIn Token Error: " . $err);
        }

        $liToken = $tokenRes['data']['access_token'];

        // Fetch User / Organization Info
        $profileRes = oauthCurl('https://api.linkedin.com/v2/userinfo', 'GET', [], [
            'Authorization: Bearer ' . $liToken
        ]);

        $liName = 'LinkedIn Organization';
        $liId = 'li_' . substr(md5($liToken), 0, 10);
        $liAvatar = '';

        if ($profileRes['ok'] && !empty($profileRes['data'])) {
            $p = $profileRes['data'];
            $liName = trim(($p['given_name'] ?? '') . ' ' . ($p['family_name'] ?? '')) ?: $liName;
            $liId = $p['sub'] ?? $liId;
            $liAvatar = $p['picture'] ?? '';
        }

        $upsertLi = $pdo->prepare("
            INSERT INTO social_accounts (platform, account_id, account_name, handle, avatar_url, followers_count, is_connected, access_token, last_synced_at)
            VALUES ('linkedin', ?, ?, ?, ?, 0, 1, ?, NOW())
            ON DUPLICATE KEY UPDATE 
                account_id=VALUES(account_id), account_name=VALUES(account_name), handle=VALUES(handle),
                avatar_url=VALUES(avatar_url), is_connected=1, access_token=VALUES(access_token), last_synced_at=NOW()
        ");
        $upsertLi->execute([$liId, $liName, '@' . strtolower(preg_replace('/[^a-zA-Z0-9_]/', '', $liName)), $liAvatar, $liToken]);

        // Also sync token to Marketing Hub (platform_id 3: LinkedIn Ads)
        try {
            $mktCreds = json_encode([
                'api_key' => $app['app_id'],
                'api_secret' => $app['app_secret'],
                'access_token' => $liToken
            ]);
            $pdo->prepare("
                INSERT INTO marketing_platform_settings (platform_id, account_id, credentials, is_connected, sync_status, last_sync_at)
                VALUES (3, ?, ?, 1, 'success', NOW())
                ON DUPLICATE KEY UPDATE account_id=?, credentials=?, is_connected=1, sync_status='success', last_sync_at=NOW()
            ")->execute([$liId, $mktCreds, $liId, $mktCreds]);
        } catch (Throwable $e) {}

        setFlash('success', "⚡ 1-Click OAuth Success: Connected LinkedIn account \"{$liName}\"!");
        header('Location: accounts.php');
        exit;

    } elseif ($lookupPlatform === 'google_business' || $lookupPlatform === 'youtube') {
        // Google OAuth Token Exchange
        $tokenRes = oauthCurl('https://oauth2.googleapis.com/token', 'POST', [
            'code'          => $code,
            'client_id'     => trim($app['app_id']),
            'client_secret' => trim($app['app_secret']),
            'redirect_uri'  => $redirectUri,
            'grant_type'    => 'authorization_code'
        ]);

        if (!$tokenRes['ok'] || empty($tokenRes['data']['access_token'])) {
            $err = $tokenRes['data']['error_description'] ?? 'Failed to exchange Google authorization code';
            throw new Exception("Google Token Error: " . $err);
        }

        $gToken = $tokenRes['data']['access_token'];

        // Fetch User Info
        $userInfo = oauthCurl('https://www.googleapis.com/oauth2/v2/userinfo', 'GET', [], [
            'Authorization: Bearer ' . $gToken
        ]);

        $gName = 'Google Business Account';
        $gId = 'gbp_' . substr(md5($gToken), 0, 10);
        $gAvatar = '';

        if ($userInfo['ok'] && !empty($userInfo['data'])) {
            $u = $userInfo['data'];
            $gName = $u['name'] ?? $gName;
            $gId = $u['id'] ?? $gId;
            $gAvatar = $u['picture'] ?? '';
        }

        $targetPlatform = ($lookupPlatform === 'youtube') ? 'youtube' : 'google_business';
        $upsertG = $pdo->prepare("
            INSERT INTO social_accounts (platform, account_id, account_name, handle, avatar_url, followers_count, is_connected, access_token, last_synced_at)
            VALUES (?, ?, ?, ?, ?, 0, 1, ?, NOW())
            ON DUPLICATE KEY UPDATE 
                account_id=VALUES(account_id), account_name=VALUES(account_name), handle=VALUES(handle),
                avatar_url=VALUES(avatar_url), is_connected=1, access_token=VALUES(access_token), last_synced_at=NOW()
        ");
        $upsertG->execute([$targetPlatform, $gId, $gName, $gName, $gAvatar, $gToken]);

        setFlash('success', "⚡ 1-Click OAuth Success: Connected " . ucfirst(str_replace('_', ' ', $targetPlatform)) . " \"{$gName}\"!");
        header('Location: accounts.php');
        exit;
    }

} catch (Throwable $e) {
    setFlash('danger', 'OAuth Connection Error: ' . $e->getMessage());
    header('Location: accounts.php');
    exit;
}
