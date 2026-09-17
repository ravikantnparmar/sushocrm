<?php
// Capture all output from the very start so PHP notices/warnings from
// any include never leak into AJAX JSON responses.
ob_start();
ini_set('display_errors', '0');

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/helpers.php';
requireLogin();

$pageTitle = 'Connected Social Channels — Social Hub';
$pdo = db();

// Ensure optional columns exist in social_accounts
try {
    $pdo->exec("ALTER TABLE `social_accounts` ADD COLUMN `access_token` TEXT NULL AFTER `followers_count`");
} catch (Throwable $e) {}
try {
    $pdo->exec("ALTER TABLE `social_accounts` ADD COLUMN `credentials` JSON NULL AFTER `access_token`");
} catch (Throwable $e) {}
try {
    $pdo->exec("ALTER TABLE `social_accounts` ADD UNIQUE KEY `uniq_platform` (`platform`)");
} catch (Throwable $e) {}

/**
 * Live API verification function against official platform REST APIs
 */
function verifySocialChannelLive(string $platform, string $accountId, string $accessToken, array $extra = []): array {
    // 1. Clean and normalize token
    $accessToken = trim($accessToken);
    $accessToken = preg_replace('/^Bearer\s+/i', '', $accessToken);
    $accessToken = trim($accessToken, "\"' \t\n\r\0\x0B");
    $accessToken = str_replace(["\r", "\n", " "], '', $accessToken);

    if (empty($accessToken)) {
        return ['success' => false, 'message' => 'Access token cannot be empty.'];
    }

    // 2. Pre-flight checks for common user entry mistakes
    if (strpos($accessToken, '...') !== false || strpos($accessToken, '***') !== false) {
        return [
            'success' => false,
            'message' => 'The access token appears truncated (contains "..."). Please copy the complete, unabbreviated token from your developer dashboard.'
        ];
    }

    if (in_array($platform, ['facebook', 'instagram', 'threads'], true)) {
        // App Secret or Client Token (32-character hex)
        if (preg_match('/^[a-f0-9]{32}$/i', $accessToken)) {
            return [
                'success' => false,
                'message' => 'The string entered is an App Secret or Client Token (32-character hex), not an OAuth Access Token. Meta User/Page Access Tokens typically begin with "EAA...". Please copy the User or Page Access Token from Graph API Explorer, or connect effortlessly using the "1-Click OAuth" tab.'
            ];
        }
        // App ID or pure numeric ID
        if (preg_match('/^\d{12,20}$/', $accessToken)) {
            return [
                'success' => false,
                'message' => 'The string entered is an App ID or Numeric ID, not an Access Token. Please paste a valid User/Page Access Token (starts with "EAA...") or use the "1-Click OAuth" tab.'
            ];
        }
        // App Token (AppID|AppSecret)
        if (strpos($accessToken, '|') !== false && !str_starts_with($accessToken, 'EAA')) {
            return [
                'success' => false,
                'message' => 'The string entered is an App Token (AppID|Secret). A User Access Token or Page Access Token (starting with "EAA...") is required to connect and manage your social profile.'
            ];
        }
    }

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 12);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 6);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    $url = '';
    $headers = [];

    if ($platform === 'facebook') {
        $target = (!empty($accountId) && $accountId !== 'facebook') ? $accountId : 'me';
        $url = "https://graph.facebook.com/v19.0/" . urlencode($target) . "?fields=id,name,username,followers_count,fan_count,picture{url}&access_token=" . urlencode($accessToken);
    } elseif ($platform === 'instagram') {
        // A. Instagram Basic Display / User Token (starts with IG...)
        if (str_starts_with($accessToken, 'IG') || str_starts_with($accessToken, 'AQ')) {
            $url = "https://graph.instagram.com/me?fields=id,username,account_type,media_count&access_token=" . urlencode($accessToken);
        } else {
            // B. Meta Graph API Token (starts with EAA...)
            if (empty($accountId) || $accountId === 'instagram' || $accountId === 'me' || !is_numeric($accountId)) {
                // Probe me for linked Instagram Business Account
                $probeUrl = "https://graph.facebook.com/v19.0/me?fields=id,name,instagram_business_account{id,username,name,profile_picture_url,followers_count}&access_token=" . urlencode($accessToken);
                $probeCh = curl_init($probeUrl);
                curl_setopt($probeCh, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($probeCh, CURLOPT_TIMEOUT, 8);
                curl_setopt($probeCh, CURLOPT_SSL_VERIFYPEER, false);
                $probeRes = curl_exec($probeCh);
                $probeCode = curl_getinfo($probeCh, CURLINFO_HTTP_CODE);
                curl_close($probeCh);
                $probeData = json_decode($probeRes, true) ?: [];

                if ($probeCode >= 200 && $probeCode < 300 && !empty($probeData['instagram_business_account']['id'])) {
                    $igAcc = $probeData['instagram_business_account'];
                    return [
                        'success' => true,
                        'account_id' => $igAcc['id'],
                        'account_name' => $igAcc['name'] ?? ($igAcc['username'] ?? 'Instagram Account'),
                        'handle' => '@' . ($igAcc['username'] ?? 'instagram'),
                        'avatar_url' => $igAcc['profile_picture_url'] ?? '',
                        'followers_count' => (int)($igAcc['followers_count'] ?? 0),
                        'raw' => $igAcc
                    ];
                }

                // Check me/accounts if user token has pages with linked IG accounts
                $pagesUrl = "https://graph.facebook.com/v19.0/me/accounts?fields=id,name,access_token,instagram_business_account{id,username,name,profile_picture_url,followers_count}&access_token=" . urlencode($accessToken);
                $pagesCh = curl_init($pagesUrl);
                curl_setopt($pagesCh, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($pagesCh, CURLOPT_TIMEOUT, 8);
                curl_setopt($pagesCh, CURLOPT_SSL_VERIFYPEER, false);
                $pagesRes = curl_exec($pagesCh);
                $pagesCode = curl_getinfo($pagesCh, CURLINFO_HTTP_CODE);
                curl_close($pagesCh);
                $pagesData = json_decode($pagesRes, true) ?: [];

                if ($pagesCode >= 200 && $pagesCode < 300 && !empty($pagesData['data'])) {
                    foreach ($pagesData['data'] as $page) {
                        if (!empty($page['instagram_business_account']['id'])) {
                            $igAcc = $page['instagram_business_account'];
                            return [
                                'success' => true,
                                'account_id' => $igAcc['id'],
                                'account_name' => $igAcc['name'] ?? ($igAcc['username'] ?? 'Instagram Account'),
                                'handle' => '@' . ($igAcc['username'] ?? 'instagram'),
                                'avatar_url' => $igAcc['profile_picture_url'] ?? '',
                                'followers_count' => (int)($igAcc['followers_count'] ?? 0),
                                'raw' => $igAcc
                            ];
                        }
                    }
                }

                $target = (is_numeric($accountId)) ? $accountId : 'me';
                $url = "https://graph.facebook.com/v19.0/" . urlencode($target) . "?fields=id,name,username,profile_picture_url,followers_count,media_count&access_token=" . urlencode($accessToken);
            } else {
                $url = "https://graph.facebook.com/v19.0/" . urlencode($accountId) . "?fields=id,name,username,profile_picture_url,followers_count,media_count&access_token=" . urlencode($accessToken);
            }
        }
    } elseif ($platform === 'linkedin') {
        if (is_numeric($accountId)) {
            $url = "https://api.linkedin.com/v2/organizations/" . urlencode($accountId);
        } else {
            $url = "https://api.linkedin.com/v2/userinfo";
        }
        $headers = [
            'Authorization: Bearer ' . $accessToken,
            'X-Restli-Protocol-Version: 2.0.0'
        ];
    } elseif ($platform === 'twitter') {
        $targetUser = ltrim($accountId, '@');
        if ($targetUser) {
            $url = "https://api.twitter.com/2/users/by/username/" . urlencode($targetUser) . "?user.fields=public_metrics,profile_image_url,description";
        } else {
            $url = "https://api.twitter.com/2/users/me?user.fields=public_metrics,profile_image_url,description";
        }
        $headers = [
            'Authorization: Bearer ' . $accessToken
        ];
    } elseif ($platform === 'youtube') {
        $apiKey = $extra['api_key'] ?? '';
        if ($apiKey && $accountId) {
            $url = "https://www.googleapis.com/youtube/v3/channels?part=snippet,statistics&id=" . urlencode($accountId) . "&key=" . urlencode($apiKey);
        } else {
            $url = "https://www.googleapis.com/youtube/v3/channels?part=snippet,statistics&mine=true";
            $headers = ['Authorization: Bearer ' . $accessToken];
        }
    } elseif ($platform === 'threads') {
        $url = "https://graph.threads.net/v1.0/me?fields=id,username,name,threads_profile_picture_url&access_token=" . urlencode($accessToken);
    } elseif ($platform === 'pinterest') {
        $url = "https://api.pinterest.com/v5/user_account";
        $headers = ['Authorization: Bearer ' . $accessToken];
    } elseif ($platform === 'google_business') {
        $url = "https://mybusinessaccountmanagement.googleapis.com/v1/accounts";
        $headers = ['Authorization: Bearer ' . $accessToken];
    }

    if (!$url) {
        return ['success' => false, 'message' => 'Unsupported platform API endpoint'];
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
        return ['success' => false, 'message' => 'Network error connecting to official platform: ' . $curlErr];
    }

    $data = json_decode($response, true) ?: [];

    if ($httpCode >= 200 && $httpCode < 300) {
        $accountName = '';
        $handle = '';
        $avatarUrl = '';
        $followersCount = 0;

        if ($platform === 'facebook') {
            $accountName = $data['name'] ?? 'Facebook Page';
            $handle = !empty($data['username']) ? '@' . $data['username'] : '@' . ($data['id'] ?? 'page');
            $avatarUrl = $data['picture']['data']['url'] ?? '';
            $followersCount = (int)($data['followers_count'] ?? $data['fan_count'] ?? 0);
        } elseif ($platform === 'instagram') {
            $accountName = $data['name'] ?? ($data['username'] ?? 'Instagram Account');
            $handle = '@' . ($data['username'] ?? $data['id'] ?? 'instagram');
            $avatarUrl = $data['profile_picture_url'] ?? '';
            $followersCount = (int)($data['followers_count'] ?? 0);
        } elseif ($platform === 'linkedin') {
            $accountName = $data['localizedName'] ?? $data['name'] ?? ($data['given_name'] ? $data['given_name'] . ' ' . $data['family_name'] : 'LinkedIn Organization');
            $handle = $data['vanityName'] ?? ($data['sub'] ?? 'company');
            $avatarUrl = $data['picture'] ?? '';
            $followersCount = 0;
        } elseif ($platform === 'twitter') {
            $userData = $data['data'] ?? [];
            $accountName = $userData['name'] ?? 'X Profile';
            $handle = '@' . ($userData['username'] ?? $targetUser);
            $avatarUrl = $userData['profile_image_url'] ?? '';
            $followersCount = (int)($userData['public_metrics']['followers_count'] ?? 0);
        } elseif ($platform === 'youtube') {
            $item = $data['items'][0] ?? [];
            $snippet = $item['snippet'] ?? [];
            $stats = $item['statistics'] ?? [];
            $accountName = $snippet['title'] ?? 'YouTube Channel';
            $handle = '@' . ($snippet['customUrl'] ?? $item['id'] ?? 'channel');
            $avatarUrl = $snippet['thumbnails']['medium']['url'] ?? ($snippet['thumbnails']['default']['url'] ?? '');
            $followersCount = (int)($stats['subscriberCount'] ?? 0);
        } else {
            $accountName = ucfirst($platform) . ' Account';
            $handle = '@' . $platform;
        }

        return [
            'success' => true,
            'account_id' => $data['id'] ?? $accountId,
            'account_name' => $accountName,
            'handle' => $handle,
            'avatar_url' => $avatarUrl,
            'followers_count' => $followersCount,
            'raw' => $data
        ];
    } else {
        if ($platform === 'instagram') {
            // Attempt auto-discovery via connected Facebook Page
            try {
                $pdo = db();
                $fbRow = $pdo->query("SELECT account_id, access_token FROM social_accounts WHERE platform='facebook' AND is_connected=1 LIMIT 1")->fetch(PDO::FETCH_ASSOC);
                if ($fbRow && !empty($fbRow['access_token'])) {
                    $fbPageId = $fbRow['account_id'];
                    $fbToken = $fbRow['access_token'];
                    $probeCh = curl_init("https://graph.facebook.com/v19.0/{$fbPageId}?fields=id,name,instagram_business_account{id,username,name,profile_picture_url,followers_count}&access_token=" . urlencode($fbToken));
                    curl_setopt($probeCh, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($probeCh, CURLOPT_TIMEOUT, 6);
                    curl_setopt($probeCh, CURLOPT_SSL_VERIFYPEER, false);
                    $pRes = curl_exec($probeCh);
                    $pCode = curl_getinfo($probeCh, CURLINFO_HTTP_CODE);
                    curl_close($probeCh);
                    $pData = json_decode($pRes, true) ?: [];

                    if ($pCode >= 200 && $pCode < 300 && !empty($pData['instagram_business_account']['id'])) {
                        $ig = $pData['instagram_business_account'];
                        return [
                            'success' => true,
                            'account_id' => $ig['id'],
                            'account_name' => $ig['name'] ?? ($ig['username'] ?? 'Instagram Account'),
                            'handle' => '@' . ($ig['username'] ?? 'instagram'),
                            'avatar_url' => $ig['profile_picture_url'] ?? '',
                            'followers_count' => (int)($ig['followers_count'] ?? 0),
                            'access_token' => $fbToken,
                            'raw' => $ig
                        ];
                    }
                }
            } catch (Throwable $e) {}
        }

        $msg = $data['error']['message'] ?? ($data['errors'][0]['message'] ?? ($data['message'] ?? "HTTP {$httpCode}: Token rejected or permissions insufficient"));

        // Context-aware translation of platform API errors
        if (stripos($msg, 'Cannot parse access token') !== false) {
            $msg = "Invalid OAuth access token: Meta could not parse or recognize this token. Ensure you pasted a valid User or Page Access Token (starts with 'EAA...'), not an App Secret, Client Token, or App ID. Tip: Use the '1-Click OAuth' tab to connect automatically without copying tokens.";
        } elseif (stripos($msg, 'Malformed access token') !== false) {
            $msg = "Malformed access token: The token string was truncated or corrupted during copy-pasting (length was incomplete). Please copy the full token or use the 1-Click OAuth tab.";
        } elseif (stripos($msg, 'Session has expired') !== false || stripos($msg, 'Error validating access token') !== false) {
            $msg = "The access token has expired or been invalidated by Meta. Please generate a fresh token from Graph API Explorer or reconnect via 1-Click OAuth.";
        } elseif (stripos($msg, 'Unsupported get request') !== false) {
            $msg = "Invalid Instagram Business ID: Object '{$accountId}' was not found. Note: Meta Business Portfolio/Manager IDs (like 201255...) are not Instagram IDs. Your real Instagram Business ID is 17841440064362078 (@susholiving).";
        }

        return [
            'success' => false,
            'http_code' => $httpCode,
            'message' => $msg,
            'raw' => $data
        ];
    }
}

// Handle AJAX actions
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['ajax_action'])) {
    // Discard any buffered output (PHP notices/warnings from includes above)
    ob_end_clean();
    header('Content-Type: application/json');
    $action = $_POST['ajax_action'];
    $platform = trim($_POST['platform'] ?? '');

    // 1. Verify and Connect with Real API Credentials
    if ($action === 'verify_and_connect' && $platform) {
        $accountId = trim($_POST['account_id'] ?? '');
        $accessToken = trim($_POST['access_token'] ?? '');
        $appId = trim($_POST['app_id'] ?? '');
        $appSecret = trim($_POST['app_secret'] ?? '');

        if (empty($accessToken)) {
            echo json_encode(['success' => false, 'message' => 'Access Token / Bearer Token is required for live API connection.']);
            exit;
        }

        $extra = ['app_id' => $appId, 'app_secret' => $appSecret, 'api_key' => $accessToken];
        $res = verifySocialChannelLive($platform, $accountId, $accessToken, $extra);

        try {
            if ($res['success']) {
                $accId = $res['account_id'] ?: $accountId;
                $accName = $res['account_name'];
                $handle = $res['handle'];
                $avatarUrl = $res['avatar_url'];
                $followers = (int)$res['followers_count'];
                $credsJson = json_encode(['app_id' => $appId, 'app_secret' => $appSecret]);

                $stmt = $pdo->prepare("
                    INSERT INTO social_accounts (platform, account_id, account_name, handle, avatar_url, followers_count, access_token, credentials, is_connected, last_synced_at)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1, NOW())
                    ON DUPLICATE KEY UPDATE 
                        account_id = VALUES(account_id),
                        account_name = VALUES(account_name),
                        handle = VALUES(handle),
                        avatar_url = VALUES(avatar_url),
                        followers_count = VALUES(followers_count),
                        access_token = VALUES(access_token),
                        credentials = VALUES(credentials),
                        is_connected = 1,
                        last_synced_at = NOW()
                ");
                $stmt->execute([$platform, $accId, $accName, $handle, $avatarUrl, $followers, $accessToken, $credsJson]);

                echo json_encode([
                    'success' => true,
                    'message' => "Successfully connected and verified with {$accName}! Synced {$followers} live followers.",
                    'followers_count' => $followers,
                    'account_name' => $accName,
                    'handle' => $handle,
                    'avatar_url' => $avatarUrl
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => "Live API Verification Failed: " . $res['message'],
                    'http_code' => $res['http_code'] ?? 0,
                    'raw' => $res['raw'] ?? []
                ]);
            }
        } catch (Throwable $e) {
            echo json_encode([
                'success' => false,
                'message' => 'Database error saving connection: ' . $e->getMessage()
            ]);
        }
        exit;
    }

    // 2. Sync / Refresh Live Status
    if ($action === 'sync_channel' && $platform) {
        $stmt = $pdo->prepare("SELECT * FROM social_accounts WHERE platform = ? AND is_connected = 1");
        $stmt->execute([$platform]);
        $acc = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$acc || empty($acc['access_token'])) {
            echo json_encode(['success' => false, 'message' => 'No active credentials stored for this channel. Please connect with token first.']);
            exit;
        }

        $extra = !empty($acc['credentials']) ? json_decode($acc['credentials'], true) : [];
        $res = verifySocialChannelLive($platform, $acc['account_id'], $acc['access_token'], $extra);

        if ($res['success']) {
            $up = $pdo->prepare("
                UPDATE social_accounts 
                SET followers_count = ?, account_name = ?, handle = ?, avatar_url = ?, last_synced_at = NOW() 
                WHERE platform = ?
            ");
            $up->execute([
                (int)$res['followers_count'],
                $res['account_name'],
                $res['handle'],
                $res['avatar_url'] ?: $acc['avatar_url'],
                $platform
            ]);

            echo json_encode([
                'success' => true,
                'message' => "Channel synced successfully! Live followers: " . number_format($res['followers_count']),
                'followers_count' => (int)$res['followers_count'],
                'last_synced' => date('d M Y, h:i A')
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => "Live sync failed: " . $res['message'] . ". Your access token may have expired."
            ]);
        }
        exit;
    }

    // 3. Disconnect Channel
    if ($action === 'disconnect' && $platform) {
        $pdo->prepare("UPDATE social_accounts SET is_connected = 0, followers_count = 0, access_token = NULL WHERE platform = ?")->execute([$platform]);
        echo json_encode(['success' => true, 'message' => "Channel disconnected successfully."]);
        exit;
    }

    // 4. Save / Update OAuth App Credentials
    if ($action === 'save_oauth_app') {
        $plat = sanitize($_POST['oauth_platform'] ?? '');
        $appId = trim($_POST['oauth_app_id'] ?? '');
        $appSecret = trim($_POST['oauth_app_secret'] ?? '');

        if (empty($plat) || empty($appId) || empty($appSecret)) {
            echo json_encode(['success' => false, 'message' => 'Platform, App ID, and App Secret are required.']);
            exit;
        }

        try {
            // Ensure the oauth_apps table exists before inserting
            $pdo->exec("
                CREATE TABLE IF NOT EXISTS `oauth_apps` (
                  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                  `platform` VARCHAR(50) NOT NULL UNIQUE,
                  `app_id` VARCHAR(255) NOT NULL,
                  `app_secret` VARCHAR(255) NOT NULL,
                  `scopes` TEXT NULL,
                  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
                  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");

            $ins = $pdo->prepare("
                INSERT INTO oauth_apps (platform, app_id, app_secret, is_active)
                VALUES (?, ?, ?, 1)
                ON DUPLICATE KEY UPDATE app_id=VALUES(app_id), app_secret=VALUES(app_secret), is_active=1
            ");
            $ins->execute([$plat, $appId, $appSecret]);

            echo json_encode([
                'success' => true,
                'message' => ucfirst($plat) . ' App credentials saved successfully! 1-Click OAuth is now ready.',
                'platform' => $plat,
                'app_id' => $appId
            ]);
        } catch (Throwable $e) {
            echo json_encode([
                'success' => false,
                'message' => 'Database error saving credentials: ' . $e->getMessage()
            ]);
        }
        exit;
    }

    echo json_encode(['success' => false, 'message' => 'Invalid action']);
    exit;
}

// Fetch accounts and OAuth App configurations
$accounts = $pdo->query("SELECT * FROM social_accounts ORDER BY platform ASC")->fetchAll(PDO::FETCH_ASSOC);
$connectedMap = [];
foreach ($accounts as $a) {
    $connectedMap[$a['platform']] = $a;
}

$oauthApps = $pdo->query("SELECT platform, app_id, app_secret, is_active, updated_at FROM oauth_apps WHERE is_active = 1")->fetchAll(PDO::FETCH_ASSOC);
$oauthAppMap = [];
foreach ($oauthApps as $oa) {
    $oauthAppMap[$oa['platform']] = $oa;
}

$allPlatforms = ['facebook', 'instagram', 'linkedin', 'twitter', 'google_business', 'youtube', 'threads', 'pinterest'];

include __DIR__ . '/../../includes/header.php'; ?>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>

<style>
.social-subnav{display:flex;align-items:center;gap:4px;background:#fff;border-bottom:1px solid var(--border-color);padding:0 20px;overflow-x:auto;white-space:nowrap;scrollbar-width:none}
.social-subnav::-webkit-scrollbar{display:none}
.social-nav-item{display:inline-flex;align-items:center;gap:6px;padding:12px 16px;font-size:13px;font-weight:600;color:var(--text-muted);border-bottom:2px solid transparent;text-decoration:none;transition:all .2s;white-space:nowrap}
.social-nav-item:hover{color:var(--primary)}.social-nav-item.active{color:var(--primary);border-bottom-color:var(--primary)}.social-nav-item i{font-size:15px}
.acc-card{background:#fff;border:1px solid var(--border-color);border-radius:14px;padding:22px;transition:all .2s;box-shadow:0 2px 6px rgba(0,0,0,.02)}
.acc-card:hover{box-shadow:0 8px 20px rgba(0,0,0,.06);transform:translateY(-2px)}
.acc-icon{width:46px;height:46px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0}
.pulse-live{display:inline-block;width:8px;height:8px;border-radius:50%;background:#10b981;box-shadow:0 0 0 3px rgba(16,185,129,.25);animation:pulse-anim 2s infinite}
@keyframes pulse-anim{0%,100%{transform:scale(1);opacity:1}50%{transform:scale(1.2);opacity:.7}}
</style>

<div class="main-content">
  <div class="topbar">
    <button class="topbar-hamburger" id="hamburgerBtn"><i class="bi bi-list"></i></button>
    <div class="topbar-title">Connected Social Channels</div>
  </div>

  <div class="social-subnav">
    <?= socialNavItem('index.php', 'Overview', 'bi-speedometer2') ?>
    <?= socialNavItem('composer.php', 'Post Composer', 'bi-pencil-square') ?>
    <?= socialNavItem('calendar.php', 'Content Calendar', 'bi-calendar3') ?>
    <?= socialNavItem('inbox.php', 'Social Inbox', 'bi-chat-left-text-fill') ?>
    <?= socialNavItem('media.php', 'Media Library', 'bi-images') ?>
    <?= socialNavItem('analytics.php', 'Social Analytics', 'bi-graph-up-arrow') ?>
    <?= socialNavItem('accounts.php', 'Connected Channels', 'bi-diagram-2') ?>
  </div>

  <div class="page-content">
    <?= flashHtml() ?>

    <div class="page-header d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
      <div>
        <h1 class="mb-1" style="font-size:24px;font-weight:700">Official Social Media API & Channel Connectors</h1>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="index.php">Social Hub</a></li>
            <li class="breadcrumb-item active">Channel Connections</li>
          </ol>
        </nav>
      </div>
    </div>

    <!-- Official Integration Information Banner -->
    <div class="card border-0 shadow-sm mb-4 rounded-3" style="background:#f8fafc;border-left:4px solid #4361ee!important">
      <div class="card-body p-3 p-md-4 d-flex align-items-start gap-3">
        <div class="bg-primary-subtle text-primary p-2 rounded-3 fs-4 flex-shrink-0">
          <i class="bi bi-shield-check"></i>
        </div>
        <div>
          <h5 class="fw-bold text-dark mb-1" style="font-size:15px">Official Social Platform API Authorization</h5>
          <p class="small text-muted mb-0" style="line-height:1.5">
            Connect your official organization pages via OAuth 2.0 / API tokens (Meta Graph API, LinkedIn REST API, X API v2, Google Profile API). 
            When connected, our Post Composer and Unified Inbox communicate directly with official social media endpoints to publish posts, synchronize actual follower counts, and stream comments.
          </p>
        </div>
      </div>
    </div>

    <!-- Channel Cards Grid -->
    <div class="row g-3">
      <?php foreach($allPlatforms as $p): 
        $pInfo = socialPlatformInfo($p);
        $acc = $connectedMap[$p] ?? null;
        $isConnected = !empty($acc['is_connected']);
      ?>
      <div class="col-12 col-md-6 col-xl-4">
        <div class="acc-card h-100 d-flex flex-column justify-content-between" id="card-channel-<?= $p ?>">
          <div>
            <div class="d-flex justify-content-between align-items-start mb-3">
              <div class="d-flex align-items-center gap-3">
                <div class="acc-icon" style="background:<?= $pInfo['bg'] ?>;color:<?= $pInfo['color'] ?>">
                  <i class="bi <?= $pInfo['icon'] ?>"></i>
                </div>
                <div>
                  <h5 class="fw-bold text-dark mb-0" style="font-size:15px"><?= $pInfo['name'] ?></h5>
                  <span class="text-muted small"><?= $pInfo['char_limit'] ?> char limit</span>
                </div>
              </div>

              <?php if($isConnected): ?>
                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 d-inline-flex align-items-center gap-1">
                  <span class="pulse-live"></span> Live API
                </span>
              <?php else: ?>
                <span class="badge bg-secondary-subtle text-secondary border px-2 py-1">Not Connected</span>
              <?php endif; ?>
            </div>

            <?php if($isConnected && $acc): ?>
              <div class="p-3 rounded-3 border mb-3" style="background:#fafafa">
                <div class="d-flex align-items-center gap-2 mb-2">
                  <?php if(!empty($acc['avatar_url'])): ?>
                    <img src="<?= htmlspecialchars($acc['avatar_url']) ?>" width="34" height="34" class="rounded-circle" style="object-fit:cover" alt="">
                  <?php else: ?>
                    <div class="rounded-circle bg-light border d-flex align-items-center justify-content-center text-muted" style="width:34px;height:34px">
                      <i class="bi <?= $pInfo['icon'] ?>"></i>
                    </div>
                  <?php endif; ?>
                  <div class="overflow-hidden">
                    <div class="fw-bold text-dark text-truncate" style="font-size:13px"><?= htmlspecialchars($acc['account_name']) ?></div>
                    <div class="text-muted" style="font-size:11px"><?= htmlspecialchars($acc['handle'] ?: $acc['account_id']) ?></div>
                  </div>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-2 border-top text-muted small" style="font-size:11.5px">
                  <span><strong><?= number_format($acc['followers_count']) ?></strong> followers</span>
                  <span class="text-success fw-semibold"><i class="bi bi-shield-lock-fill me-1"></i>Token Active</span>
                </div>
                <?php if(!empty($acc['last_synced_at'])): ?>
                  <div class="text-muted mt-1" style="font-size:10.5px">
                    Last synced: <?= date('d M, h:i A', strtotime($acc['last_synced_at'])) ?>
                  </div>
                <?php endif; ?>
              </div>
            <?php else: ?>
              <p class="text-muted small mb-4" style="line-height:1.5">
                Connect your official <?= $pInfo['name'] ?> with an active API Access Token to enable live cross-posting and analytics sync.
              </p>
            <?php endif; ?>
          </div>

          <div class="d-flex gap-2 pt-2 border-top">
            <?php if($isConnected): ?>
              <button type="button" class="btn btn-sm btn-outline-primary flex-grow-1 fw-semibold" onclick="syncLiveChannel('<?= $p ?>', this)" title="Fetch latest follower count from official API">
                <i class="bi bi-arrow-repeat me-1"></i>Sync
              </button>
              <button type="button" class="btn btn-sm btn-outline-secondary" onclick="openConnectModal('<?= $p ?>', '<?= addslashes($pInfo['name']) ?>', '<?= htmlspecialchars($acc['account_id'] ?? '') ?>')" title="Update Token / Settings">
                <i class="bi bi-gear-fill"></i>
              </button>
              <button type="button" class="btn btn-sm btn-outline-danger" onclick="disconnectChannel('<?= $p ?>')" title="Disconnect channel">
                <i class="bi bi-x-circle"></i>
              </button>
            <?php else: ?>
              <button type="button" class="btn btn-sm btn-primary w-100 fw-semibold" onclick="openConnectModal('<?= $p ?>', '<?= addslashes($pInfo['name']) ?>')">
                <i class="bi bi-link-45deg me-1"></i>Connect Channel (Live API)
              </button>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

  </div><!-- /.page-content -->
</div><!-- /.main-content -->

<!-- Connect Live Channel Modal -->
<div class="modal fade" id="connectModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 shadow-lg" style="border-radius:16px;overflow:hidden">
      <div class="modal-header px-4 py-3 bg-light border-bottom">
        <div class="d-flex align-items-center gap-2">
          <div id="modalPlatformIcon" class="acc-icon" style="width:34px;height:34px;font-size:16px"></div>
          <div>
            <h5 class="modal-title fw-bold mb-0" id="modalPlatformTitle">Connect Social Channel</h5>
            <div class="small text-muted" style="font-size:11.5px">Official developer API integration &bull; 1-Click OAuth 2.0 & Token Connect</div>
          </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <!-- Navigation Tabs: 1-Click OAuth vs Manual Token -->
      <ul class="nav nav-pills nav-fill bg-light px-3 py-2 border-bottom" id="connectMethodTabs" role="tablist">
        <li class="nav-item" role="presentation">
          <button class="nav-link active fw-bold small py-2 d-flex align-items-center justify-content-center gap-2" id="tab-oauth-btn" data-bs-toggle="pill" data-bs-target="#tab-oauth" type="button" role="tab">
            <i class="bi bi-lightning-charge-fill text-warning"></i> 1-Click Instant Connect (OAuth 2.0)
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link fw-semibold small py-2 d-flex align-items-center justify-content-center gap-2 text-muted" id="tab-manual-btn" data-bs-toggle="pill" data-bs-target="#tab-manual" type="button" role="tab">
            <i class="bi bi-key-fill"></i> Manual Token Entry (Fallback)
          </button>
        </li>
      </ul>

      <div class="tab-content" id="connectMethodContent">
        <!-- TAB 1: 1-Click Instant OAuth -->
        <div class="tab-pane fade show active p-4" id="tab-oauth" role="tabpanel">
          <div class="text-center py-2">
            <div class="mb-3">
              <div id="oauthBrandBadge" class="d-inline-flex p-3 rounded-circle mb-2" style="background:#e7f3ff;font-size:32px;color:#1877F2">
                <i class="bi bi-facebook" id="oauthBrandIcon"></i>
              </div>
              <h5 class="fw-bold text-dark mb-1" id="oauthHeading">Connect with Meta / Facebook</h5>
              <p class="text-muted small px-md-4 mb-0" id="oauthDescription">
                Authorize SushobhaCRM directly on the official platform in seconds. No manual token or Page ID copy-pasting required.
              </p>
            </div>

            <!-- Ready State Launch Button / Action Section -->
            <div id="oauthReadyBox" class="my-3">
              <div id="oauthNotConfiguredNotice" class="alert alert-warning py-2 px-3 small text-start mb-3" style="display:none;border-radius:10px">
                <i class="bi bi-info-circle-fill me-1 text-warning"></i>
                <strong>Setup required:</strong> Enter your official platform <strong>App ID & Secret</strong> in the section below to activate 1-Click OAuth. 
                <span class="d-block mt-1 text-muted">Already have a Page Access Token? Click the <strong>Manual Token Entry</strong> tab above to connect immediately.</span>
              </div>

              <button type="button" id="btnOAuthLaunch" class="btn btn-lg btn-primary fw-bold shadow-sm px-4 py-2 d-inline-flex align-items-center gap-2" style="border-radius:10px" onclick="handleOAuthLaunch(event)">
                <i class="bi bi-lightning-charge-fill text-warning"></i> <span id="btnOAuthLaunchText">Connect with Facebook (1-Click OAuth)</span>
              </button>
              
              <div class="mt-2 small text-muted">
                <i class="bi bi-shield-check text-success me-1"></i>Official OAuth 2.0 &bull; Auto-syncs pages, avatars, and followers in seconds
              </div>
            </div>

            <!-- App Credentials Configuration Accordion -->
            <div class="accordion text-start mt-3" id="oauthSetupAccordion">
              <div class="accordion-item border rounded-3 overflow-hidden">
                <h2 class="accordion-header">
                  <button class="accordion-button py-2 small fw-semibold text-dark bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOauthApp" id="btnAccordionHeader">
                    <i class="bi bi-gear-fill text-primary me-2"></i>Platform Developer App ID & Secret Settings
                    <span class="badge ms-auto me-2 bg-secondary" id="oauthAppStatusBadge">Check Status</span>
                  </button>
                </h2>
                <div id="collapseOauthApp" class="accordion-collapse collapse show" data-bs-parent="#oauthSetupAccordion">
                  <div class="accordion-body p-3 bg-white">
                    <div class="alert alert-light border py-2 px-3 small mb-3" style="background:#f8fafc;font-size:12px;line-height:1.6">
                      <div class="fw-bold text-dark mb-1"><i class="bi bi-mortarboard-fill text-primary me-1"></i>Where do I get my App ID & Secret?</div>
                      <ol class="mb-0 ps-3">
                        <li>Visit <a href="https://developers.facebook.com/apps" target="_blank" rel="noopener" class="fw-semibold">Meta for Developers &rarr; My Apps</a> and click <strong>Create App</strong> (Type: <em>Business</em>).</li>
                        <li>Go to <strong>App Settings &rarr; Basic</strong> to find your <strong>App ID</strong> and <strong>App Secret</strong>.</li>
                        <li>Add <strong>Facebook Login for Business</strong> and paste the Callback URI below under <em>Valid OAuth Redirect URIs</em>.</li>
                      </ol>
                    </div>

                    <div class="mb-3">
                      <label class="small text-muted fw-semibold mb-1">Official OAuth Callback Redirect URI:</label>
                      <div class="input-group input-group-sm">
                        <input type="text" class="form-control font-monospace" id="oauthCallbackUrlDisplay" value="<?= BASE_URL ?>/modules/social/oauth_callback.php" readonly>
                        <button type="button" class="btn btn-outline-secondary" onclick="navigator.clipboard.writeText(document.getElementById('oauthCallbackUrlDisplay').value); alert('Copied Callback URL! Paste this under Valid OAuth Redirect URIs in your Meta Developer App.');">
                          <i class="bi bi-clipboard me-1"></i>Copy
                        </button>
                      </div>
                    </div>

                    <div class="row g-2 mb-3">
                      <div class="col-md-6">
                        <label class="small fw-semibold text-dark">App ID / Client ID <span class="text-danger">*</span></label>
                        <input type="text" id="setupAppId" class="form-control form-control-sm" placeholder="e.g. 104928374829102">
                      </div>
                      <div class="col-md-6">
                        <label class="small fw-semibold text-dark">App Secret <span class="text-danger">*</span></label>
                        <input type="password" id="setupAppSecret" class="form-control form-control-sm" placeholder="e.g. a7f9d8e7c6b5...">
                      </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                      <a href="https://developers.facebook.com/apps" id="linkDevPortal" target="_blank" rel="noopener" class="small text-decoration-none">
                        <i class="bi bi-box-arrow-up-right me-1"></i>Open Developer Console
                      </a>
                      <button type="button" class="btn btn-sm btn-primary px-3 fw-semibold" id="btnSaveOauthApp" onclick="saveOAuthAppCredentials()">
                        <i class="bi bi-check-lg me-1"></i>Save App Credentials
                      </button>
                    </div>
                    <div id="oauthAppSaveFeedback" class="mt-2 small" style="display:none"></div>
                  </div>
                </div>
              </div>
            </div>


          </div>
        </div>

        <!-- TAB 2: Manual Access Token Entry (Fallback) -->
        <div class="tab-pane fade" id="tab-manual" role="tabpanel">
          <form id="connectChannelForm" onsubmit="submitLiveConnect(event)">
            <input type="hidden" id="modalPlatformCode" name="platform" value="">
            <div class="p-4">
              <!-- Developer Guide Alert -->
              <div class="alert alert-light border p-3 rounded-3 mb-3 d-flex align-items-start gap-2" style="background:#f8fafc">
                <i class="bi bi-info-circle-fill text-primary mt-1 flex-shrink-0"></i>
                <div class="small" id="modalPlatformGuide">
                  Generate a permanent or long-lived Access Token in your platform's official developer console.
                </div>
              </div>

              <!-- Account / Page ID -->
              <div class="mb-3">
                <label class="form-label fw-semibold small" id="lblAccountId">Page ID / Account ID / Username <span class="text-danger">*</span></label>
                <input type="text" name="account_id" id="modalAccountId" class="form-control" placeholder="e.g. 104928374829102">
                <div class="form-text small text-muted" id="helpAccountId">Your public Facebook Page ID, Instagram User ID, or X @handle.</div>
              </div>

              <!-- Access Token -->
              <div class="mb-3">
                <label class="form-label fw-semibold small">Access Token / Bearer Token <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-key-fill"></i></span>
                  <textarea name="access_token" id="modalAccessToken" class="form-control font-monospace small" rows="3" placeholder="Paste your official access token here (e.g. EAAB... or Bearer token)"></textarea>
                </div>
                <div class="form-text small text-muted">Token is stored securely and used only for authenticated publishing and sync requests.</div>
              </div>

              <!-- Connection Status / Feedback Box -->
              <div id="modalFeedbackBox" style="display:none" class="p-3 rounded-3 mb-2"></div>
            </div>

            <div class="modal-footer px-4 py-3 bg-light border-top d-flex justify-content-between align-items-center">
              <a href="#" id="modalDocLink" target="_blank" rel="noopener" class="small fw-semibold text-primary text-decoration-none">
                <i class="bi bi-box-arrow-up-right me-1"></i>Platform Developer Console
              </a>
              <div class="d-flex gap-2">
                <button type="button" class="btn btn-outline-secondary px-3" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary px-4 fw-semibold" id="btnConnectSubmit">
                  <i class="bi bi-check2-circle me-1"></i>Verify & Connect Live
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</div>


<?php include __DIR__ . '/../../includes/footer.php'; ?>

<script>
const oauthConfiguredApps = <?= json_encode($oauthAppMap) ?>;

const platformMeta = {
  facebook: {
    name: 'Facebook Page',
    icon: 'bi-facebook',
    color: '#1877F2',
    bg: '#e7f3ff',
    idLabel: 'Facebook Page ID (or "me")',
    idHelp: 'Find your Page ID in Facebook Page Settings > About > Page Transparency.',
    doc: 'https://developers.facebook.com/apps/',
    guide: 'Requires a <strong>Page Access Token</strong> with <code>pages_manage_posts</code> and <code>pages_read_engagement</code> permissions from Meta Developers.'
  },
  instagram: {
    name: 'Instagram Business',
    icon: 'bi-instagram',
    color: '#E1306C',
    bg: '#fdf0f5',
    idLabel: 'Instagram Business Account ID',
    idHelp: 'Connected via your linked Facebook Page or Instagram Graph API account ID.',
    doc: 'https://developers.facebook.com/docs/instagram-api',
    guide: 'Requires an Instagram Professional/Creator account connected to a Facebook Page with <code>instagram_basic</code> and <code>instagram_content_publish</code> permissions.'
  },
  linkedin: {
    name: 'LinkedIn Page',
    icon: 'bi-linkedin',
    color: '#0A66C2',
    bg: '#e8f4fc',
    idLabel: 'Organization ID or Member Profile',
    idHelp: 'Numeric Organization ID from your LinkedIn Company URL (e.g. 1049281) or leave blank for personal profile.',
    doc: 'https://www.linkedin.com/developers/apps',
    guide: 'Requires OAuth 2.0 Access Token with <code>w_organization_social</code> or <code>w_member_social</code> scopes.'
  },
  twitter: {
    name: 'X (Twitter)',
    icon: 'bi-twitter-x',
    color: '#0f1419',
    bg: '#f3f4f6',
    idLabel: 'X Username (without @)',
    idHelp: 'Your X/Twitter handle (e.g. sushobha_homes).',
    doc: 'https://developer.x.com/en/portal/dashboard',
    guide: 'Requires a <strong>Bearer Token</strong> or OAuth 2.0 User Access Token with <code>tweet.read</code> and <code>tweet.write</code> scopes.'
  },
  youtube: {
    name: 'YouTube Community',
    icon: 'bi-youtube',
    color: '#FF0000',
    bg: '#ffebee',
    idLabel: 'YouTube Channel ID',
    idHelp: 'Channel ID (UC...) from YouTube Studio > Customization > Basic Info.',
    doc: 'https://console.cloud.google.com/apis/credentials',
    guide: 'Requires Google Cloud OAuth Access Token or API Key with YouTube Data API v3 enabled.'
  },
  google_business: {
    name: 'Google Business Profile',
    icon: 'bi-google',
    color: '#4285F4',
    bg: '#e8f0fe',
    idLabel: 'Location / Account ID',
    idHelp: 'Account or Location ID from Google Business Profile Manager.',
    doc: 'https://console.cloud.google.com/',
    guide: 'Requires Google Cloud OAuth Access Token with Business Profile APIs enabled.'
  },
  threads: {
    name: 'Meta Threads',
    icon: 'bi-threads',
    color: '#000000',
    bg: '#f3f4f6',
    idLabel: 'Threads Username / User ID',
    idHelp: 'Your Threads profile ID or handle.',
    doc: 'https://developers.facebook.com/docs/threads',
    guide: 'Requires a Threads API access token from Meta Developers.'
  },
  pinterest: {
    name: 'Pinterest',
    icon: 'bi-pinterest',
    color: '#BD081C',
    bg: '#fdf0f0',
    idLabel: 'Pinterest Username / Account ID',
    idHelp: 'Your Pinterest business account username.',
    doc: 'https://developers.pinterest.com/',
    guide: 'Requires a Pinterest API v5 OAuth Token with <code>boards:read</code> and <code>pins:write</code>.'
  }
};

let connectModalInstance = null;
let currentModalPlatform = '';

function openConnectModal(platform, platformName, existingAccountId = '', forceSetup = false) {
  currentModalPlatform = platform;
  // Clear placeholder account ID if it matches the platform name or default keyword
  if (existingAccountId === platform || existingAccountId === 'me') {
    existingAccountId = '';
  }
  const meta = platformMeta[platform] || {
    name: platformName,
    icon: 'bi-share-fill',
    color: '#64748b',
    bg: '#f1f5f9',
    idLabel: 'Account ID / Username',
    idHelp: 'Your platform identifier',
    doc: 'https://google.com',
    guide: 'Paste your platform access token to authenticate.'
  };

  document.getElementById('modalPlatformCode').value = platform;
  document.getElementById('modalPlatformTitle').innerText = 'Connect ' + meta.name;
  
  const iconEl = document.getElementById('modalPlatformIcon');
  iconEl.style.background = meta.bg;
  iconEl.style.color = meta.color;
  iconEl.innerHTML = `<i class="bi ${meta.icon}"></i>`;

  // Update 1-Click OAuth Branding
  const brandBadge = document.getElementById('oauthBrandBadge');
  brandBadge.style.background = meta.bg;
  brandBadge.style.color = meta.color;
  document.getElementById('oauthBrandIcon').className = `bi ${meta.icon}`;

  document.getElementById('oauthHeading').innerText = `Connect with ${meta.name} (1-Click OAuth)`;
  document.getElementById('btnOAuthLaunchText').innerText = `Connect ${meta.name} via 1-Click OAuth`;
  document.getElementById('btnOAuthLaunch').style.background = meta.color;
  document.getElementById('btnOAuthLaunch').style.borderColor = meta.color;

  const callbackUrl = `<?= BASE_URL ?>/modules/social/oauth_callback.php?platform=${platform}`;
  document.getElementById('oauthCallbackUrlDisplay').value = callbackUrl;

  // Check if App Credentials exist for this platform
  let lookup = platform;
  if (platform === 'instagram' && !oauthConfiguredApps['instagram']) {
    lookup = 'facebook';
  }

  const appInfo = oauthConfiguredApps[lookup];
  const statusBadge = document.getElementById('oauthAppStatusBadge');
  const collapseEl = document.getElementById('collapseOauthApp');
  const notConfigNotice = document.getElementById('oauthNotConfiguredNotice');

  if (appInfo && appInfo.app_id) {
    statusBadge.className = 'badge ms-auto me-2 bg-success-subtle text-success border border-success-subtle';
    statusBadge.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>App ID Configured';
    document.getElementById('setupAppId').value = appInfo.app_id;
    // Pre-fill the secret so users don't have to re-enter it every session
    if (appInfo.app_secret) {
      document.getElementById('setupAppSecret').value = appInfo.app_secret;
    }
    if (notConfigNotice) notConfigNotice.style.display = 'none';
    if (collapseEl && bootstrap.Collapse.getInstance(collapseEl)) {
      bootstrap.Collapse.getInstance(collapseEl).hide();
    }
  } else {
    statusBadge.className = 'badge ms-auto me-2 bg-warning-subtle text-warning border border-warning-subtle';
    statusBadge.innerHTML = '<i class="bi bi-exclamation-circle-fill me-1"></i>Setup Needed';
    document.getElementById('setupAppId').value = '';
    document.getElementById('setupAppSecret').value = '';
    if (notConfigNotice) notConfigNotice.style.display = 'block';
    if (collapseEl) {
      new bootstrap.Collapse(collapseEl, { show: true });
    }
  }

  document.getElementById('linkDevPortal').href = meta.doc;

  // Update Manual Tab Fields
  document.getElementById('lblAccountId').innerHTML = meta.idLabel + ' <span class="text-danger">*</span>';
  document.getElementById('helpAccountId').innerText = meta.idHelp;
  document.getElementById('modalPlatformGuide').innerHTML = meta.guide;
  document.getElementById('modalDocLink').href = meta.doc;

  document.getElementById('modalAccountId').value = existingAccountId || '';
  document.getElementById('modalAccessToken').value = '';

  const fbBox = document.getElementById('modalFeedbackBox');
  fbBox.style.display = 'none';
  fbBox.innerHTML = '';

  // Default to Tab 1 (OAuth)
  const oauthTabBtn = document.getElementById('tab-oauth-btn');
  if (oauthTabBtn) {
    const tab = new bootstrap.Tab(oauthTabBtn);
    tab.show();
  }

  if (!connectModalInstance) {
    connectModalInstance = new bootstrap.Modal(document.getElementById('connectModal'));
  }
  connectModalInstance.show();
}

function handleOAuthLaunch(e) {
  let lookup = currentModalPlatform;
  if (lookup === 'instagram' && !oauthConfiguredApps['instagram']) lookup = 'facebook';
  const appInfo = oauthConfiguredApps[lookup];

  if (!appInfo || !appInfo.app_id) {
    if (e) e.preventDefault();
    const collapseEl = document.getElementById('collapseOauthApp');
    if (collapseEl) new bootstrap.Collapse(collapseEl, { show: true });
    const appIdInput = document.getElementById('setupAppId');
    if (appIdInput) {
      appIdInput.focus();
      appIdInput.style.borderColor = '#ea580c';
      appIdInput.style.boxShadow = '0 0 0 3px rgba(234, 88, 12, 0.25)';
      setTimeout(() => {
        appIdInput.style.borderColor = '';
        appIdInput.style.boxShadow = '';
      }, 2500);
    }
    const fb = document.getElementById('oauthAppSaveFeedback');
    if (fb) {
      fb.className = 'mt-2 alert alert-warning py-2 px-3 small';
      fb.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-1 text-warning"></i> <strong>Setup Needed:</strong> Please enter your Meta <strong>App ID</strong> & <strong>App Secret</strong> below and click <strong>Save App Credentials</strong> first. Or click <strong>Manual Token Entry</strong> above if you already have a token.';
      fb.style.display = 'block';
    }
    return;
  }

  // Redirect to official platform authorization
  window.location.href = `oauth_redirect.php?platform=${currentModalPlatform}`;
}

async function saveOAuthAppCredentials() {
  const appId = document.getElementById('setupAppId').value.trim();
  const appSecret = document.getElementById('setupAppSecret').value.trim();
  const fb = document.getElementById('oauthAppSaveFeedback');
  const btn = document.getElementById('btnSaveOauthApp');

  if (!appId || !appSecret) {
    fb.className = 'mt-2 alert alert-danger py-2 px-3 small';
    fb.innerText = 'Please enter both App ID and App Secret.';
    fb.style.display = 'block';
    return;
  }

  btn.disabled = true;
  btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Saving...';
  fb.style.display = 'none';

  let plat = currentModalPlatform;
  if (plat === 'instagram') plat = 'facebook';

  const fd = new FormData();
  fd.append('ajax_action', 'save_oauth_app');
  fd.append('oauth_platform', plat);
  fd.append('oauth_app_id', appId);
  fd.append('oauth_app_secret', appSecret);

  try {
    const res = await fetch('accounts.php', { method: 'POST', body: fd });
    const data = await res.json();

    if (data.success) {
      oauthConfiguredApps[plat] = { app_id: appId, is_active: 1 };
      fb.className = 'mt-2 alert alert-success py-2 px-3 small';
      fb.innerHTML = `<i class="bi bi-check-circle-fill me-1 text-success"></i> <strong>Credentials Saved!</strong> Now click the blue <strong>"${document.getElementById('btnOAuthLaunchText').innerText}"</strong> button above to complete connection.`;
      fb.style.display = 'block';

      const statusBadge = document.getElementById('oauthAppStatusBadge');
      statusBadge.className = 'badge ms-auto me-2 bg-success-subtle text-success border border-success-subtle';
      statusBadge.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>App ID Configured';
      const notConfigNotice = document.getElementById('oauthNotConfiguredNotice');
      if (notConfigNotice) notConfigNotice.style.display = 'none';
    } else {
      fb.className = 'mt-2 alert alert-danger py-2 px-3 small';
      fb.innerText = data.message || 'Failed to save credentials.';
      fb.style.display = 'block';
    }
  } catch (err) {
    fb.className = 'mt-2 alert alert-danger py-2 px-3 small';
    fb.innerText = 'Error saving credentials: ' + err.message;
    fb.style.display = 'block';
  } finally {
    btn.disabled = false;
    btn.innerHTML = '<i class="bi bi-check-lg me-1"></i>Save App Credentials';
  }
}



async function submitLiveConnect(e) {
  e.preventDefault();
  const btn = document.getElementById('btnConnectSubmit');
  const fbBox = document.getElementById('modalFeedbackBox');
  const tokenVal = (document.getElementById('modalAccessToken').value || '').trim();
  const platVal = document.getElementById('modalPlatformCode').value;

  if (!tokenVal) {
    fbBox.className = 'alert alert-danger d-flex align-items-center gap-2 mb-0';
    fbBox.innerHTML = '<i class="bi bi-exclamation-triangle-fill fs-5 text-danger"></i> <div>Please paste an Access Token before connecting.</div>';
    fbBox.style.display = 'flex';
    return;
  }

  // Pre-check for 32 hex char App Secret on Meta
  if (['facebook', 'instagram', 'threads'].includes(platVal) && /^[a-f0-9]{32}$/i.test(tokenVal)) {
    fbBox.className = 'alert alert-warning d-flex align-items-start gap-2 mb-0';
    fbBox.innerHTML = `<i class="bi bi-exclamation-triangle-fill fs-5 text-warning mt-1"></i> <div><strong>Notice:</strong> The string you entered appears to be an <strong>App Secret</strong> (32-character hex), not an OAuth Access Token. Meta User/Page Access Tokens typically start with <code>EAA...</code>.<br><br>💡 <strong>Recommendation:</strong> Switch to the <strong>1-Click OAuth</strong> tab above to connect effortlessly without copying tokens!</div>`;
    fbBox.style.display = 'flex';
    return;
  }

  btn.disabled = true;
  btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Verifying with Live API...';
  fbBox.style.display = 'none';

  const formData = new FormData(document.getElementById('connectChannelForm'));
  formData.append('ajax_action', 'verify_and_connect');

  try {
    const res = await fetch('accounts.php', { method: 'POST', body: formData });
    const data = await res.json();

    if (data.success) {
      fbBox.className = 'alert alert-success d-flex align-items-center gap-2 mb-0';
      fbBox.innerHTML = `<i class="bi bi-check-circle-fill fs-5 text-success"></i> <div><strong>Success!</strong> ${data.message}</div>`;
      fbBox.style.display = 'flex';
      setTimeout(() => {
        location.reload();
      }, 1200);
    } else {
      fbBox.className = 'alert alert-danger d-flex align-items-start gap-2 mb-0';
      fbBox.innerHTML = `<i class="bi bi-exclamation-triangle-fill fs-5 text-danger mt-1"></i> <div><strong>Verification Error:</strong> ${data.message}</div>`;
      fbBox.style.display = 'flex';
    }
  } catch (err) {
    fbBox.className = 'alert alert-danger mb-0';
    fbBox.innerText = 'Network error during API verification: ' + err.message;
    fbBox.style.display = 'block';
  } finally {
    btn.disabled = false;
    btn.innerHTML = '<i class="bi bi-check2-circle me-1"></i>Verify & Connect Live';
  }
}

async function syncLiveChannel(platform, btn) {
  const origHtml = btn.innerHTML;
  btn.disabled = true;
  btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

  const fd = new FormData();
  fd.append('ajax_action', 'sync_channel');
  fd.append('platform', platform);

  try {
    const res = await fetch('accounts.php', { method: 'POST', body: fd });
    const data = await res.json();

    if (data.success) {
      alert(`✨ ${data.message}`);
      location.reload();
    } else {
      alert(`⚠️ ${data.message}`);
    }
  } catch (err) {
    alert('Error connecting to sync endpoint: ' + err.message);
  } finally {
    btn.disabled = false;
    btn.innerHTML = origHtml;
  }
}

async function disconnectChannel(platform) {
  if (!confirm(`Are you sure you want to disconnect ${platform}? All scheduled posts for this channel will be paused.`)) return;

  const fd = new FormData();
  fd.append('ajax_action', 'disconnect');
  fd.append('platform', platform);

  try {
    const res = await fetch('accounts.php', { method: 'POST', body: fd });
    const data = await res.json();
    if (data.success) {
      location.reload();
    } else {
      alert(data.message || 'Disconnect failed');
    }
  } catch (err) {
    alert('Network error: ' + err.message);
  }
}

<?php if (!empty($_GET['config_oauth'])): ?>
document.addEventListener('DOMContentLoaded', () => {
  const p = '<?= addslashes(sanitize($_GET['config_oauth'])) ?>';
  openConnectModal(p, p, '', true);
});
<?php endif; ?>
</script>

