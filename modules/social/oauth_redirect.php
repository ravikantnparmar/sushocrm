<?php
/**
 * SushobhaCRM — 1-Click OAuth 2.0 Initiation Controller
 * Initiates the official OAuth authorization flow with Facebook/Meta, LinkedIn, Google, or Twitter.
 */
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
requireLogin();

$pdo = db();
$platform = sanitize($_GET['platform'] ?? '');
$validPlatforms = ['facebook', 'instagram', 'linkedin', 'google_business', 'twitter', 'youtube'];

if (!in_array($platform, $validPlatforms, true)) {
    setFlash('danger', 'Unsupported OAuth platform requested.');
    header('Location: accounts.php');
    exit;
}

// Map platform aliases if needed
$lookupPlatform = $platform;
if ($platform === 'instagram') {
    // Check if distinct instagram app exists, otherwise fallback to facebook/meta
    $hasIg = $pdo->query("SELECT id FROM oauth_apps WHERE platform = 'instagram' AND is_active = 1")->fetchColumn();
    if (!$hasIg) {
        $lookupPlatform = 'facebook';
    }
}

// Retrieve App Credentials
$stmt = $pdo->prepare("SELECT * FROM oauth_apps WHERE platform = ? AND is_active = 1 LIMIT 1");
$stmt->execute([$lookupPlatform]);
$app = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$app || empty($app['app_id']) || empty($app['app_secret'])) {
    setFlash('warning', "1-Click OAuth requires your " . ucfirst($platform) . " App ID & Secret. Please configure them below to connect.");
    header('Location: accounts.php?config_oauth=' . urlencode($platform));
    exit;
}

// Generate cryptographically secure CSRF state
try {
    $state = bin2hex(random_bytes(16));
} catch (Throwable $e) {
    $state = md5(uniqid((string)mt_rand(), true));
}

$_SESSION['oauth_state_' . $platform] = $state;
$_SESSION['oauth_platform'] = $platform;

// Dynamic Redirect URI back to SushobhaCRM
$redirectUri = BASE_URL . '/modules/social/oauth_callback.php?platform=' . urlencode($platform);

$authUrl = '';

switch ($lookupPlatform) {
    case 'facebook':
        // Meta Graph API Dialog
        $defaultScopes = 'pages_show_list,pages_read_engagement,pages_manage_posts,pages_manage_metadata,instagram_basic,instagram_content_publish';
        $scopes = !empty($app['scopes']) ? $app['scopes'] : $defaultScopes;

        $authUrl = 'https://www.facebook.com/v19.0/dialog/oauth?' . http_build_query([
            'client_id'     => trim($app['app_id']),
            'redirect_uri'  => $redirectUri,
            'state'         => $state,
            'scope'         => $scopes,
            'response_type' => 'code'
        ]);
        break;

    case 'linkedin':
        // LinkedIn OAuth 2.0 (Modern OpenID Connect & Member Social)
        $defaultScopes = 'openid profile email w_member_social';
        $scopes = !empty($app['scopes']) ? str_replace(',', ' ', $app['scopes']) : $defaultScopes;

        $authUrl = 'https://www.linkedin.com/oauth/v2/authorization?' . http_build_query([
            'response_type' => 'code',
            'client_id'     => trim($app['app_id']),
            'redirect_uri'  => $redirectUri,
            'state'         => $state,
            'scope'         => $scopes
        ]);
        break;

    case 'google_business':
    case 'youtube':
        // Google Identity OAuth
        $defaultScopes = ($lookupPlatform === 'youtube') 
            ? 'https://www.googleapis.com/auth/youtube.readonly' 
            : 'https://www.googleapis.com/auth/business.manage';
        $scopes = !empty($app['scopes']) ? $app['scopes'] : $defaultScopes;

        $authUrl = 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query([
            'client_id'     => trim($app['app_id']),
            'redirect_uri'  => $redirectUri,
            'response_type' => 'code',
            'scope'         => $scopes,
            'state'         => $state,
            'access_type'   => 'offline',
            'prompt'        => 'consent'
        ]);
        break;

    case 'twitter':
        // Twitter/X OAuth 2.0
        $defaultScopes = 'tweet.read tweet.write users.read offline.access';
        $scopes = !empty($app['scopes']) ? $app['scopes'] : $defaultScopes;

        $authUrl = 'https://twitter.com/i/oauth2/authorize?' . http_build_query([
            'response_type'         => 'code',
            'client_id'             => trim($app['app_id']),
            'redirect_uri'          => $redirectUri,
            'scope'                 => $scopes,
            'state'                 => $state,
            'code_challenge'        => 'challenge',
            'code_challenge_method' => 'plain'
        ]);
        break;
}

if (empty($authUrl)) {
    setFlash('danger', 'Unable to build authorization URL for ' . ucfirst($platform));
    header('Location: accounts.php');
    exit;
}

// Redirect user directly to the official platform login/consent screen
header('Location: ' . $authUrl);
exit;
