<?php
/**
 * SushobhaCRM — Instagram Access Token Generator & Webhook Setup
 * Handles:
 *  1. Generate long-lived Instagram access tokens via Meta OAuth
 *  2. Exchange short-lived → 60-day long-lived token
 *  3. Register / verify webhook subscriptions for Instagram
 */
ob_start();
ini_set('display_errors', '0');

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/helpers.php';
requireLogin();

$pdo = db();
$pageTitle = 'Instagram Token & Webhook Setup — Social Hub';

/* ── Helper: robust cURL JSON fetch ─────────────────────────────── */
function igCurl(string $url, string $method = 'GET', array $params = [], array $headers = []): array {
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 15,
        CURLOPT_CONNECTTIMEOUT => 8,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_USERAGENT      => 'SushobhaCRM/1.0',
    ]);
    if (strtoupper($method) === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));
    } elseif (!empty($params)) {
        $url .= (str_contains($url, '?') ? '&' : '?') . http_build_query($params);
    }
    curl_setopt($ch, CURLOPT_URL, $url);
    if (!empty($headers)) curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

    $raw      = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err      = curl_error($ch);
    curl_close($ch);

    if ($err) return ['ok' => false, 'code' => 0, 'error' => $err, 'data' => []];
    $data = json_decode($raw, true) ?? [];
    return ['ok' => ($httpCode >= 200 && $httpCode < 300), 'code' => $httpCode, 'data' => $data, 'raw' => $raw];
}

/* ── Ensure DB tables exist ──────────────────────────────────────── */
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS `oauth_apps` (
        `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `platform` VARCHAR(50) NOT NULL UNIQUE,
        `app_id` VARCHAR(255) NOT NULL,
        `app_secret` VARCHAR(255) NOT NULL,
        `scopes` TEXT NULL,
        `is_active` TINYINT(1) NOT NULL DEFAULT 1,
        `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
} catch (Throwable $e) {}

try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS `ig_webhooks` (
        `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `platform` VARCHAR(50) NOT NULL DEFAULT 'instagram',
        `object_type` VARCHAR(50) NOT NULL DEFAULT 'instagram',
        `subscribed_fields` TEXT NULL,
        `verify_token` VARCHAR(255) NOT NULL,
        `webhook_url` VARCHAR(500) NOT NULL,
        `subscription_id` VARCHAR(255) NULL,
        `is_active` TINYINT(1) NOT NULL DEFAULT 1,
        `last_verified_at` DATETIME NULL,
        `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
} catch (Throwable $e) {}

/* ── Load stored data ────────────────────────────────────────────── */
try { $fbApp  = $pdo->query("SELECT * FROM oauth_apps WHERE platform='facebook' AND is_active=1 LIMIT 1")->fetch(PDO::FETCH_ASSOC); } catch(Throwable $e){ $fbApp = null; }
try { $igApp  = $pdo->query("SELECT * FROM oauth_apps WHERE platform='instagram' AND is_active=1 LIMIT 1")->fetch(PDO::FETCH_ASSOC); } catch(Throwable $e){ $igApp = null; }
$appRow = $igApp ?: $fbApp;

try { $igAccount  = $pdo->query("SELECT * FROM social_accounts WHERE platform='instagram' AND is_connected=1 LIMIT 1")->fetch(PDO::FETCH_ASSOC); } catch(Throwable $e){ $igAccount = null; }
try { $webhookRow = $pdo->query("SELECT * FROM ig_webhooks WHERE platform='instagram' ORDER BY id DESC LIMIT 1")->fetch(PDO::FETCH_ASSOC); } catch(Throwable $e){ $webhookRow = null; }

$webhookUrl  = BASE_URL . '/modules/social/webhook_receiver.php';
$callbackUrl = BASE_URL . '/modules/social/oauth_callback.php?platform=instagram';

/* ══════════════════════════════════════════════════════════════════
   AJAX / POST HANDLERS
   ══════════════════════════════════════════════════════════════════ */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax_action'])) {
    ob_end_clean();
    header('Content-Type: application/json');
    $action = $_POST['ajax_action'];

    /* ── 1. Save App Credentials ─────────────────────────────────── */
    if ($action === 'save_ig_app') {
        $appId     = trim($_POST['app_id'] ?? '');
        $appSecret = trim($_POST['app_secret'] ?? '');
        $platform  = trim($_POST['platform'] ?? 'facebook');
        if (!$appId || !$appSecret) {
            echo json_encode(['success' => false, 'message' => 'App ID and App Secret are required.']);
            exit;
        }
        try {
            $pdo->prepare("INSERT INTO oauth_apps (platform, app_id, app_secret, is_active)
                VALUES (?, ?, ?, 1)
                ON DUPLICATE KEY UPDATE app_id=VALUES(app_id), app_secret=VALUES(app_secret), is_active=1")
                ->execute([$platform, $appId, $appSecret]);
            echo json_encode(['success' => true, 'message' => 'App credentials saved! You can now generate a token.']);
        } catch (Throwable $e) {
            echo json_encode(['success' => false, 'message' => 'DB error: ' . $e->getMessage()]);
        }
        exit;
    }

    /* ── 2. Exchange Short-Lived Token → Long-Lived (60-day) ──────── */
    if ($action === 'exchange_token') {
        $shortToken = trim($_POST['short_token'] ?? '');
        $appId      = trim($_POST['app_id'] ?? $appRow['app_id'] ?? '');
        $appSecret  = trim($_POST['app_secret'] ?? $appRow['app_secret'] ?? '');
        if (!$shortToken || !$appId || !$appSecret) {
            echo json_encode(['success' => false, 'message' => 'Short-lived token, App ID, and App Secret are required.']);
            exit;
        }
        $longRes = igCurl('https://graph.facebook.com/v19.0/oauth/access_token', 'GET', [
            'grant_type'        => 'fb_exchange_token',
            'client_id'         => $appId,
            'client_secret'     => $appSecret,
            'fb_exchange_token' => $shortToken,
        ]);
        if (!$longRes['ok'] || empty($longRes['data']['access_token'])) {
            $err = $longRes['data']['error']['message'] ?? 'Token exchange failed. Check App ID/Secret and token validity.';
            echo json_encode(['success' => false, 'message' => $err]);
            exit;
        }
        $longToken  = $longRes['data']['access_token'];
        $expiresIn  = $longRes['data']['expires_in'] ?? 5183944;
        $expiryDate = date('d M Y', time() + (int)$expiresIn);

        // Discover linked Instagram Business Account
        $pagesRes = igCurl('https://graph.facebook.com/v19.0/me/accounts', 'GET', [
            'fields'       => 'id,name,access_token,instagram_business_account{id,username,profile_picture_url,followers_count,name}',
            'access_token' => $longToken,
        ]);
        $igFound   = null;
        $pageToken = $longToken;
        $pageName  = '';
        if ($pagesRes['ok'] && !empty($pagesRes['data']['data'])) {
            foreach ($pagesRes['data']['data'] as $page) {
                if (!empty($page['instagram_business_account'])) {
                    $igFound   = $page['instagram_business_account'];
                    $pageToken = $page['access_token'] ?? $longToken;
                    $pageName  = $page['name'];
                    break;
                }
            }
        }
        if (!$igFound) {
            echo json_encode([
                'success'    => false,
                'message'    => 'No Instagram Business Account found linked to your Facebook Pages. Make sure your Instagram account is a Professional/Business account connected to a Facebook Page.',
                'long_token' => $longToken,
                'expiry'     => $expiryDate,
            ]);
            exit;
        }
        $igId        = $igFound['id'];
        $igUsername  = $igFound['username'] ?? $igFound['name'] ?? 'instagram';
        $igFollowers = (int)($igFound['followers_count'] ?? 0);
        $igAvatar    = $igFound['profile_picture_url'] ?? '';
        try {
            $pdo->prepare("INSERT INTO social_accounts
                    (platform, account_id, account_name, handle, avatar_url, followers_count, is_connected, access_token, last_synced_at)
                    VALUES ('instagram', ?, ?, ?, ?, ?, 1, ?, NOW())
                    ON DUPLICATE KEY UPDATE
                        account_id=VALUES(account_id), account_name=VALUES(account_name), handle=VALUES(handle),
                        avatar_url=VALUES(avatar_url), followers_count=VALUES(followers_count),
                        is_connected=1, access_token=VALUES(access_token), last_synced_at=NOW()")
                ->execute([$igId, $igUsername, '@' . $igUsername, $igAvatar, $igFollowers, $pageToken]);
        } catch (Throwable $e) {}
        echo json_encode([
            'success'      => true,
            'message'      => "Instagram Business Account @{$igUsername} connected! Long-lived token valid until {$expiryDate}.",
            'ig_id'        => $igId,
            'ig_username'  => $igUsername,
            'ig_followers' => $igFollowers,
            'ig_avatar'    => $igAvatar,
            'page_name'    => $pageName,
            'long_token'   => $pageToken,
            'expiry'       => $expiryDate,
        ]);
        exit;
    }

    /* ── 3. Verify Token ─────────────────────────────────────────── */
    if ($action === 'verify_token') {
        $token = trim($_POST['token'] ?? $igAccount['access_token'] ?? '');
        $igId  = trim($_POST['ig_id'] ?? $igAccount['account_id'] ?? 'me');
        if (!$token) { echo json_encode(['success' => false, 'message' => 'No token to verify.']); exit; }
        $res = igCurl("https://graph.facebook.com/v19.0/{$igId}", 'GET', [
            'fields'       => 'id,username,name,followers_count,profile_picture_url,biography',
            'access_token' => $token,
        ]);
        if ($res['ok'] && !empty($res['data']['id'])) {
            $d = $res['data'];
            echo json_encode(['success' => true, 'message' => "Token is valid! Account: @{$d['username']} · {$d['followers_count']} followers.",
                'username' => $d['username'] ?? '', 'followers' => $d['followers_count'] ?? 0]);
        } else {
            $err = $res['data']['error']['message'] ?? 'Token is invalid or expired.';
            echo json_encode(['success' => false, 'message' => $err]);
        }
        exit;
    }

    /* ── 4. Subscribe Webhook ──────────────────────────────────────── */
    if ($action === 'subscribe_webhook') {
        $appId       = trim($_POST['app_id'] ?? $appRow['app_id'] ?? '');
        $appSecret   = trim($_POST['app_secret'] ?? $appRow['app_secret'] ?? '');
        $verifyToken = trim($_POST['verify_token'] ?? '');
        $fields      = trim($_POST['fields'] ?? 'messages,comments,mentions,story_insights,feed');
        if (!$appId || !$appSecret || !$verifyToken) {
            echo json_encode(['success' => false, 'message' => 'App ID, App Secret, and a Verify Token are required.']);
            exit;
        }
        $appTokenRes = igCurl('https://graph.facebook.com/v19.0/oauth/access_token', 'GET', [
            'client_id' => $appId, 'client_secret' => $appSecret, 'grant_type' => 'client_credentials',
        ]);
        if (!$appTokenRes['ok'] || empty($appTokenRes['data']['access_token'])) {
            echo json_encode(['success' => false, 'message' => 'Failed to get App Access Token: ' . ($appTokenRes['data']['error']['message'] ?? 'Unknown error')]);
            exit;
        }
        $appToken = $appTokenRes['data']['access_token'];
        $subRes = igCurl("https://graph.facebook.com/v19.0/{$appId}/subscriptions", 'POST', [
            'object' => 'instagram', 'callback_url' => $webhookUrl,
            'verify_token' => $verifyToken, 'fields' => $fields, 'access_token' => $appToken,
        ]);
        if (!$subRes['ok'] || empty($subRes['data']['success'])) {
            $subRes2 = igCurl("https://graph.facebook.com/v19.0/{$appId}/subscriptions", 'POST', [
                'object' => 'page', 'callback_url' => $webhookUrl,
                'verify_token' => $verifyToken, 'fields' => 'feed,messages,mention', 'access_token' => $appToken,
            ]);
            if (!$subRes2['ok'] || empty($subRes2['data']['success'])) {
                $err = $subRes['data']['error']['message'] ?? $subRes2['data']['error']['message'] ?? 'Subscription failed. Ensure your Callback URL is publicly accessible.';
                echo json_encode(['success' => false, 'message' => $err]);
                exit;
            }
        }
        try {
            $pdo->prepare("INSERT INTO ig_webhooks (platform, object_type, subscribed_fields, verify_token, webhook_url, is_active, last_verified_at)
                VALUES ('instagram','instagram',?,?,?,1,NOW())
                ON DUPLICATE KEY UPDATE subscribed_fields=VALUES(subscribed_fields), verify_token=VALUES(verify_token),
                    webhook_url=VALUES(webhook_url), is_active=1, last_verified_at=NOW()")
                ->execute([$fields, $verifyToken, $webhookUrl]);
        } catch (Throwable $e) {}
        echo json_encode(['success' => true, 'message' => 'Webhook subscribed! Instagram will push real-time events to your server.', 'fields' => $fields, 'url' => $webhookUrl]);
        exit;
    }

    /* ── 5. Check Webhook Subscriptions ───────────────────────────── */
    if ($action === 'check_webhooks') {
        $appId     = trim($_POST['app_id'] ?? $appRow['app_id'] ?? '');
        $appSecret = trim($_POST['app_secret'] ?? $appRow['app_secret'] ?? '');
        if (!$appId || !$appSecret) { echo json_encode(['success' => false, 'message' => 'App credentials required.']); exit; }
        $appTokenRes = igCurl('https://graph.facebook.com/v19.0/oauth/access_token', 'GET', [
            'client_id' => $appId, 'client_secret' => $appSecret, 'grant_type' => 'client_credentials',
        ]);
        if (!$appTokenRes['ok'] || empty($appTokenRes['data']['access_token'])) {
            echo json_encode(['success' => false, 'message' => 'Could not authenticate to check webhooks.']);
            exit;
        }
        $checkRes = igCurl("https://graph.facebook.com/v19.0/{$appId}/subscriptions", 'GET', [
            'access_token' => $appTokenRes['data']['access_token'],
        ]);
        echo json_encode(['success' => $checkRes['ok'], 'data' => $checkRes['data']['data'] ?? [],
            'message' => $checkRes['ok'] ? 'Subscriptions retrieved.' : 'Could not retrieve subscriptions.']);
        exit;
    }

    echo json_encode(['success' => false, 'message' => 'Unknown action.']);
    exit;
}

/* ── Auto-create webhook receiver if missing ─────────────────────── */
$webhookFile = __DIR__ . '/webhook_receiver.php';
if (!file_exists($webhookFile)) {
    file_put_contents($webhookFile, '<?php
require_once __DIR__ . \'/../../config/config.php\';
require_once __DIR__ . \'/../../config/db.php\';
$pdo = db();
// Hub Challenge Verification (GET)
if ($_SERVER[\'REQUEST_METHOD\'] === \'GET\') {
    $mode = $_GET[\'hub_mode\'] ?? \'\'; $challenge = $_GET[\'hub_challenge\'] ?? \'\'; $token = $_GET[\'hub_verify_token\'] ?? \'\';
    try { $row = $pdo->query("SELECT verify_token FROM ig_webhooks WHERE is_active=1 ORDER BY id DESC LIMIT 1")->fetch(); } catch(Throwable $e){ $row = null; }
    if ($mode === \'subscribe\' && $row && hash_equals($row[\'verify_token\'], $token)) { http_response_code(200); echo $challenge; }
    else { http_response_code(403); echo \'Forbidden\'; }
    exit;
}
// Event Payload Processing (POST)
if ($_SERVER[\'REQUEST_METHOD\'] === \'POST\') {
    $payload = file_get_contents(\'php://input\');
    $data = json_decode($payload, true) ?? [];
    try {
        $pdo->exec("CREATE TABLE IF NOT EXISTS `webhook_events` (`id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, `object_type` VARCHAR(50) NULL, `event_type` VARCHAR(100) NULL, `sender_id` VARCHAR(255) NULL, `payload` LONGTEXT NULL, `received_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        foreach (($data[\'entry\'] ?? []) as $entry) {
            $senderId = $entry[\'id\'] ?? null;
            foreach (($entry[\'changes\'] ?? [[]]) as $change) {
                $pdo->prepare("INSERT INTO webhook_events (object_type, event_type, sender_id, payload) VALUES (?, ?, ?, ?)")
                    ->execute([$data[\'object\'] ?? \'unknown\', $change[\'field\'] ?? \'event\', $senderId, json_encode($change)]);
            }
        }
    } catch (Throwable $e) {}
    http_response_code(200); echo \'EVENT_RECEIVED\'; exit;
}
http_response_code(405);
');
}

$verifyTokenSuggestion = 'igwebhook_' . substr(md5(BASE_URL . date('Ymd')), 0, 12);

include __DIR__ . '/../../includes/header.php'; ?>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>

<style>
.social-subnav{display:flex;align-items:center;gap:4px;background:#fff;border-bottom:1px solid var(--border-color);padding:0 20px;overflow-x:auto;white-space:nowrap;scrollbar-width:none}
.social-subnav::-webkit-scrollbar{display:none}
.social-nav-item{display:inline-flex;align-items:center;gap:6px;padding:12px 16px;font-size:13px;font-weight:600;color:var(--text-muted);border-bottom:2px solid transparent;text-decoration:none;transition:all .2s;white-space:nowrap}
.social-nav-item:hover{color:var(--primary)}.social-nav-item.active{color:var(--primary);border-bottom-color:var(--primary)}.social-nav-item i{font-size:15px}
.ig-step-card{background:#fff;border:1px solid #e2e8f0;border-radius:16px;padding:24px;margin-bottom:20px;box-shadow:0 2px 8px rgba(0,0,0,.04);transition:box-shadow .2s}
.ig-step-card:hover{box-shadow:0 6px 20px rgba(0,0,0,.07)}
.step-badge{width:32px;height:32px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:13px;font-weight:800;flex-shrink:0}
.ig-gradient{background:linear-gradient(135deg,#833ab4,#fd1d1d,#fcb045)}
.status-dot{width:10px;height:10px;border-radius:50%;display:inline-block}
.status-dot.connected{background:#10b981;box-shadow:0 0 0 3px rgba(16,185,129,.2);animation:pulse 2s infinite}
.status-dot.disconnected{background:#94a3b8}
@keyframes pulse{0%,100%{transform:scale(1)}50%{transform:scale(1.25)}}
.token-display{font-family:monospace;font-size:11.5px;background:#0f172a;color:#a3e635;border-radius:8px;padding:12px 14px;word-break:break-all;line-height:1.6;max-height:100px;overflow:hidden}
.field-chip{display:inline-flex;align-items:center;gap:4px;padding:4px 12px;border:1.5px solid #e2e8f0;border-radius:20px;font-size:12px;font-weight:600;cursor:pointer;transition:all .15s;user-select:none;background:#f8fafc;color:#475569}
.field-chip.selected{border-color:#833ab4;background:#fdf4ff;color:#7c3aed}
.field-chip:hover{border-color:#c4b5fd}
.webhook-url-box{background:#f0f9ff;border:1px solid #bae6fd;border-radius:8px;padding:10px 12px;font-family:monospace;font-size:12px;color:#0369a1;word-break:break-all}
</style>

<div class="main-content">
  <div class="topbar">
    <button class="topbar-hamburger" id="hamburgerBtn"><i class="bi bi-list"></i></button>
    <div class="topbar-title">Instagram Token &amp; Webhook Setup</div>
    <div class="topbar-right">
      <a href="accounts.php" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back to Channels
      </a>
    </div>
  </div>

  <div class="social-subnav">
    <?= socialNavItem('index.php', 'Overview', 'bi-speedometer2') ?>
    <?= socialNavItem('composer.php', 'Post Composer', 'bi-pencil-square') ?>
    <?= socialNavItem('calendar.php', 'Content Calendar', 'bi-calendar3') ?>
    <?= socialNavItem('inbox.php', 'Social Inbox', 'bi-chat-left-text-fill') ?>
    <?= socialNavItem('analytics.php', 'Social Analytics', 'bi-graph-up-arrow') ?>
    <?= socialNavItem('accounts.php', 'Connected Channels', 'bi-diagram-2') ?>
  </div>

  <div class="page-content">
    <?= flashHtml() ?>

    <!-- Header -->
    <div class="d-flex align-items-center gap-3 mb-4">
      <div class="ig-gradient rounded-3 p-2 d-flex align-items-center justify-content-center" style="width:48px;height:48px">
        <i class="bi bi-instagram text-white fs-4"></i>
      </div>
      <div>
        <h1 class="mb-0" style="font-size:22px;font-weight:700">Instagram Access Token Generator</h1>
        <p class="text-muted small mb-0">Generate long-lived tokens &amp; configure webhook subscriptions via Meta Graph API</p>
      </div>
      <?php if (!empty($igAccount['is_connected'])): ?>
      <div class="ms-auto d-flex align-items-center gap-2 badge bg-success-subtle text-success border border-success-subtle px-3 py-2" style="font-size:13px">
        <span class="status-dot connected"></span>
        <strong>@<?= htmlspecialchars($igAccount['account_name']) ?></strong> Connected
      </div>
      <?php endif; ?>
    </div>

    <div class="row g-4">
      <!-- ══ LEFT COLUMN ══════════════════════════════════════════════ -->
      <div class="col-12 col-xl-7">

        <!-- STEP 1: App Credentials -->
        <div class="ig-step-card">
          <div class="d-flex align-items-center gap-3 mb-3">
            <span class="step-badge ig-gradient text-white">1</span>
            <div>
              <div class="fw-bold text-dark" style="font-size:15px">Meta Developer App Credentials</div>
              <div class="text-muted small">Your Facebook App ID &amp; Secret (used for both Facebook &amp; Instagram)</div>
            </div>
            <?php if ($appRow): ?>
            <span class="ms-auto badge bg-success-subtle text-success border border-success-subtle small">
              <i class="bi bi-check-circle-fill me-1"></i>Configured
            </span>
            <?php else: ?>
            <span class="ms-auto badge bg-warning-subtle text-warning border border-warning-subtle small">
              <i class="bi bi-exclamation-circle-fill me-1"></i>Not Set
            </span>
            <?php endif; ?>
          </div>

          <div class="alert alert-light border small mb-3" style="background:#f8fafc;font-size:12px;line-height:1.7">
            <div class="fw-bold mb-1"><i class="bi bi-mortarboard-fill text-primary me-1"></i>How to get your credentials:</div>
            <ol class="mb-0 ps-3">
              <li>Go to <a href="https://developers.facebook.com/apps" target="_blank" rel="noopener" class="fw-semibold">Meta for Developers → My Apps</a> and open your App</li>
              <li>Select <strong>App Settings → Basic</strong>, copy the <strong>App ID</strong> and click <strong>Show</strong> next to App Secret</li>
              <li>Under <strong>Add a Product</strong>, add <strong>Instagram Graph API</strong> and <strong>Facebook Login for Business</strong></li>
              <li>In Facebook Login settings, add your OAuth Callback URI to <strong>Valid OAuth Redirect URIs</strong></li>
            </ol>
          </div>

          <div class="row g-2 mb-3">
            <div class="col-md-6">
              <label class="form-label small fw-semibold">App ID / Client ID <span class="text-danger">*</span></label>
              <input type="text" id="appId" class="form-control form-control-sm font-monospace"
                placeholder="e.g. 104928374829102"
                value="<?= htmlspecialchars($appRow['app_id'] ?? '') ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">App Secret <span class="text-danger">*</span></label>
              <div class="input-group input-group-sm">
                <input type="password" id="appSecret" class="form-control font-monospace"
                  placeholder="••••••••••••••••"
                  value="<?= htmlspecialchars($appRow['app_secret'] ?? '') ?>">
                <button type="button" class="btn btn-outline-secondary" onclick="toggleSecret('appSecret',this)">
                  <i class="bi bi-eye"></i>
                </button>
              </div>
            </div>
          </div>

          <div class="d-flex justify-content-between align-items-center">
            <a href="https://developers.facebook.com/apps" target="_blank" rel="noopener" class="small text-decoration-none text-muted">
              <i class="bi bi-box-arrow-up-right me-1"></i>Open Meta Developer Portal
            </a>
            <button class="btn btn-sm btn-primary px-3 fw-semibold" onclick="saveAppCredentials()">
              <i class="bi bi-save me-1"></i>Save Credentials
            </button>
          </div>
          <div id="appCredFeedback" class="mt-2 small" style="display:none"></div>
        </div>

        <!-- STEP 2: Generate Token -->
        <div class="ig-step-card">
          <div class="d-flex align-items-center gap-3 mb-3">
            <span class="step-badge ig-gradient text-white">2</span>
            <div>
              <div class="fw-bold text-dark" style="font-size:15px">Generate Instagram Access Token</div>
              <div class="text-muted small">Choose: 1-Click OAuth (recommended) or manual short-lived token exchange</div>
            </div>
          </div>

          <!-- Method A: 1-Click OAuth -->
          <div class="border rounded-3 p-3 mb-3" style="background:#f8fafc">
            <div class="fw-semibold small text-dark mb-2">
              <span class="badge bg-primary me-2">Method A</span>1-Click OAuth — Automatic Token Generation
            </div>
            <p class="small text-muted mb-2">
              Click below to authorize via Meta's official login dialog. We'll automatically extract your Instagram Business Account and store the long-lived Page Access Token.
            </p>
            <div class="mb-2 small fw-semibold text-muted">OAuth Callback URI <span class="fw-normal">(add to Meta App → Valid OAuth Redirect URIs):</span></div>
            <div class="input-group input-group-sm mb-3">
              <input type="text" class="form-control font-monospace" id="callbackUrlDisplay"
                value="<?= htmlspecialchars($callbackUrl) ?>" readonly>
              <button class="btn btn-outline-secondary" type="button"
                onclick="copyField('callbackUrlDisplay')">
                <i class="bi bi-clipboard me-1"></i>Copy
              </button>
            </div>
            <a href="oauth_redirect.php?platform=instagram" class="btn btn-primary d-inline-flex align-items-center gap-2 fw-semibold">
              <i class="bi bi-lightning-charge-fill text-warning"></i>
              Launch Instagram 1-Click OAuth
            </a>
          </div>

          <!-- Method B: Manual Exchange -->
          <div class="border rounded-3 p-3" style="background:#fdf4ff">
            <div class="fw-semibold small text-dark mb-2">
              <span class="badge bg-secondary me-2">Method B</span>Exchange Short-Lived Token → 60-Day Long-Lived Token
            </div>
            <p class="small text-muted mb-2">
              Get a short-lived User Access Token from the
              <a href="https://developers.facebook.com/tools/explorer/" target="_blank" rel="noopener" class="fw-semibold">Meta Graph API Explorer</a>,
              paste it below and we'll exchange it for a 60-day long-lived Page Access Token and auto-detect your linked Instagram Business account.
            </p>
            <label class="form-label small fw-semibold mb-1">Short-Lived User Access Token</label>
            <textarea id="shortToken" class="form-control form-control-sm font-monospace" rows="3"
              placeholder="EAABx... (paste from Graph API Explorer)"></textarea>
            <button class="btn btn-sm btn-outline-primary px-3 mt-2 fw-semibold" onclick="exchangeToken()">
              <i class="bi bi-arrow-repeat me-1"></i>Exchange for Long-Lived Token
            </button>
            <div id="exchangeFeedback" class="mt-2 small" style="display:none"></div>
          </div>
        </div>

        <!-- STEP 3: Webhooks -->
        <div class="ig-step-card">
          <div class="d-flex align-items-center gap-3 mb-3">
            <span class="step-badge ig-gradient text-white">3</span>
            <div>
              <div class="fw-bold text-dark" style="font-size:15px">Webhook Subscriptions</div>
              <div class="text-muted small">Receive real-time push events: comments, DMs, mentions, story insights</div>
            </div>
            <?php if ($webhookRow): ?>
            <span class="ms-auto badge bg-success-subtle text-success border border-success-subtle small">
              <i class="bi bi-check-circle-fill me-1"></i>Active
            </span>
            <?php endif; ?>
          </div>

          <div class="alert alert-light border small mb-3" style="background:#f8fafc;font-size:12px;line-height:1.7">
            <div class="fw-bold mb-1"><i class="bi bi-broadcast-pin text-primary me-1"></i>Webhook Receiver URL (auto-created):</div>
            <div class="webhook-url-box mb-2"><?= htmlspecialchars($webhookUrl) ?></div>
            <i class="bi bi-exclamation-triangle-fill text-warning me-1"></i>
            <strong>Important:</strong> This URL must be publicly accessible (not localhost) for Meta to verify it.
            Use <a href="https://ngrok.com" target="_blank" rel="noopener">ngrok</a> or deploy to a live server for local development.
          </div>

          <div class="row g-2 mb-3">
            <div class="col-md-7">
              <label class="form-label small fw-semibold">
                Verify Token <span class="text-danger">*</span>
                <span class="text-muted fw-normal ms-1">(a secret string you define)</span>
              </label>
              <div class="input-group input-group-sm">
                <input type="text" id="verifyToken" class="form-control font-monospace"
                  value="<?= htmlspecialchars($webhookRow['verify_token'] ?? $verifyTokenSuggestion) ?>"
                  placeholder="e.g. my_secret_webhook_token">
                <button class="btn btn-outline-secondary" onclick="copyField('verifyToken')" type="button">
                  <i class="bi bi-clipboard"></i>
                </button>
              </div>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold">Subscribe to Webhook Fields</label>
            <div class="d-flex flex-wrap gap-2" id="fieldPicker">
              <?php
              $allFields = [
                'messages'       => ['💬', 'Direct Messages'],
                'comments'       => ['💭', 'Post Comments'],
                'mentions'       => ['📣', 'Mentions'],
                'story_insights' => ['📊', 'Story Insights'],
                'feed'           => ['🖼️', 'Feed Posts'],
                'live_comments'  => ['🔴', 'Live Comments'],
                'follows'        => ['👤', 'New Follows'],
              ];
              $activeFields = explode(',', $webhookRow['subscribed_fields'] ?? 'messages,comments,mentions,story_insights,feed');
              foreach ($allFields as $field => [$emoji, $label]):
                $sel = in_array(trim($field), array_map('trim', $activeFields)) ? 'selected' : '';
              ?>
              <span class="field-chip <?= $sel ?>" data-field="<?= $field ?>" onclick="this.classList.toggle('selected')">
                <?= $emoji ?> <?= $label ?>
              </span>
              <?php endforeach; ?>
            </div>
          </div>

          <div class="d-flex gap-2 flex-wrap">
            <button class="btn btn-sm btn-primary px-3 fw-semibold" onclick="subscribeWebhook()">
              <i class="bi bi-bell-fill me-1"></i>Subscribe Webhooks
            </button>
            <button class="btn btn-sm btn-outline-secondary px-3" onclick="checkWebhooks()">
              <i class="bi bi-search me-1"></i>Check Active Subscriptions
            </button>
          </div>
          <div id="webhookFeedback" class="mt-2 small" style="display:none"></div>
          <div id="webhookSubsDisplay" class="mt-3" style="display:none"></div>
        </div>

      </div><!-- /col-7 -->

      <!-- ══ RIGHT COLUMN ════════════════════════════════════════════ -->
      <div class="col-12 col-xl-5">
        <div class="sticky-top" style="top:20px">

          <!-- Account Status -->
          <div class="ig-step-card mb-3">
            <div class="fw-bold text-dark mb-3" style="font-size:14px">
              <i class="bi bi-instagram me-2" style="background:linear-gradient(135deg,#833ab4,#fd1d1d,#fcb045);-webkit-background-clip:text;-webkit-text-fill-color:transparent"></i>
              Instagram Account Status
            </div>
            <?php if (!empty($igAccount['is_connected'])): ?>
            <div class="d-flex align-items-center gap-3 p-3 rounded-3 border" style="background:#f0fdf4">
              <?php if ($igAccount['avatar_url']): ?>
              <img src="<?= htmlspecialchars($igAccount['avatar_url']) ?>" class="rounded-circle border" width="52" height="52" style="object-fit:cover" alt="">
              <?php else: ?>
              <div class="ig-gradient rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:52px;height:52px">
                <i class="bi bi-instagram text-white fs-5"></i>
              </div>
              <?php endif; ?>
              <div class="flex-grow-1">
                <div class="fw-bold text-dark">@<?= htmlspecialchars($igAccount['account_name']) ?></div>
                <div class="small text-muted">ID: <code><?= htmlspecialchars($igAccount['account_id']) ?></code></div>
                <div class="small text-success fw-semibold">
                  <span class="status-dot connected me-1"></span>Live &nbsp;·&nbsp; <?= number_format($igAccount['followers_count'] ?? 0) ?> followers
                </div>
              </div>
            </div>
            <?php if (!empty($igAccount['access_token'])): ?>
            <div class="mt-3">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="small fw-semibold text-dark">Stored Access Token</span>
                <div class="d-flex gap-1">
                  <button class="btn btn-xs btn-outline-secondary py-0 px-2" style="font-size:11px" onclick="copyStoredToken()">
                    <i class="bi bi-clipboard me-1"></i>Copy
                  </button>
                  <button class="btn btn-xs btn-outline-success py-0 px-2" style="font-size:11px" onclick="verifyStoredToken()">
                    <i class="bi bi-shield-check me-1"></i>Verify
                  </button>
                </div>
              </div>
              <div class="token-display"><?= htmlspecialchars(substr($igAccount['access_token'], 0, 130)) ?>...</div>
              <span id="fullToken" style="display:none"><?= htmlspecialchars($igAccount['access_token']) ?></span>
            </div>
            <?php endif; ?>
            <div class="mt-2 small text-muted">
              <i class="bi bi-clock me-1"></i>Last synced: <?= $igAccount['last_synced_at'] ? date('d M Y, h:i A', strtotime($igAccount['last_synced_at'])) : 'Never' ?>
            </div>
            <?php else: ?>
            <div class="text-center py-4">
              <div class="ig-gradient rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width:56px;height:56px;opacity:.6">
                <i class="bi bi-instagram text-white fs-5"></i>
              </div>
              <div class="text-muted small">No Instagram account connected yet.</div>
              <div class="text-muted small mt-1">Complete Steps 1 &amp; 2 above to connect.</div>
            </div>
            <?php endif; ?>
            <div id="verifyFeedback" class="mt-2 small" style="display:none"></div>
          </div>

          <!-- Webhook Status -->
          <div class="ig-step-card mb-3">
            <div class="fw-bold text-dark mb-3" style="font-size:14px">
              <i class="bi bi-broadcast-pin text-primary me-2"></i>Webhook Status
            </div>
            <?php if ($webhookRow): ?>
            <div class="p-3 rounded-3 border" style="background:#f0f9ff">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="fw-semibold small text-dark">Active Subscription</span>
                <span class="badge bg-success-subtle text-success border border-success-subtle">Live</span>
              </div>
              <div class="small mb-1 text-muted">Receiver: <code style="font-size:10px;word-break:break-all"><?= htmlspecialchars($webhookRow['webhook_url']) ?></code></div>
              <div class="small mb-1"><span class="text-muted">Fields:</span> <strong><?= htmlspecialchars($webhookRow['subscribed_fields'] ?? '—') ?></strong></div>
              <div class="small text-muted"><i class="bi bi-clock me-1"></i>Last verified: <?= $webhookRow['last_verified_at'] ? date('d M Y, h:i A', strtotime($webhookRow['last_verified_at'])) : 'Never' ?></div>
            </div>
            <?php else: ?>
            <div class="text-center py-3">
              <i class="bi bi-broadcast-pin fs-2 text-muted opacity-50 d-block mb-2"></i>
              <div class="small text-muted">No webhook subscription active.</div>
              <div class="small text-muted mt-1">Complete Step 3 to enable real-time push events.</div>
            </div>
            <?php endif; ?>
          </div>

          <!-- Quick Reference -->
          <div class="ig-step-card">
            <div class="fw-bold text-dark mb-2" style="font-size:13px">
              <i class="bi bi-lightning-charge-fill text-warning me-1"></i>Required Permissions / Scopes
            </div>
            <div class="small" style="line-height:2">
              <div><code>pages_manage_posts</code> <span class="text-muted">— Publish posts to Pages</span></div>
              <div><code>instagram_basic</code> <span class="text-muted">— Read profile &amp; media</span></div>
              <div><code>instagram_content_publish</code> <span class="text-muted">— Create &amp; publish media</span></div>
              <div><code>instagram_manage_comments</code> <span class="text-muted">— Manage comments</span></div>
              <div><code>instagram_manage_insights</code> <span class="text-muted">— Analytics &amp; metrics</span></div>
              <div><code>instagram_manage_messages</code> <span class="text-muted">— DM inbox access</span></div>
            </div>
            <div class="mt-3 pt-2 border-top">
              <a href="https://developers.facebook.com/docs/instagram-api" target="_blank" rel="noopener" class="small fw-semibold text-decoration-none">
                <i class="bi bi-book me-1"></i>Instagram Graph API Docs →
              </a>
            </div>
          </div>

        </div><!-- /sticky -->
      </div><!-- /col-5 -->
    </div><!-- /row -->
  </div><!-- /page-content -->
</div><!-- /main-content -->

<?php include __DIR__ . '/../../includes/footer.php'; ?>

<script>
function toggleSecret(id, btn) {
  const inp = document.getElementById(id);
  inp.type = inp.type === 'password' ? 'text' : 'password';
  btn.querySelector('i').className = inp.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
}

function copyField(id) {
  const el = document.getElementById(id);
  navigator.clipboard.writeText(el.value || el.textContent).then(() => showToast('Copied!'));
}

function copyStoredToken() {
  const el = document.getElementById('fullToken');
  if (el) { navigator.clipboard.writeText(el.textContent); showToast('Access token copied!'); }
}

function showToast(msg, type = 'success') {
  const t = document.createElement('div');
  t.className = `alert alert-${type} position-fixed shadow`;
  t.style.cssText = 'bottom:24px;right:24px;z-index:9999;min-width:240px;font-size:13px;border-radius:10px';
  t.innerHTML = `<i class="bi bi-check-circle-fill me-2"></i>${msg}`;
  document.body.appendChild(t);
  setTimeout(() => t.remove(), 3000);
}

function setFeedback(id, msg, ok) {
  const el = document.getElementById(id);
  el.className = `mt-2 small alert py-2 px-3 ${ok ? 'alert-success' : 'alert-danger'}`;
  el.innerHTML = `<i class="bi bi-${ok ? 'check-circle-fill' : 'exclamation-triangle-fill'} me-1"></i>${msg}`;
  el.style.display = 'block';
}

function setLoading(id, msg) {
  const el = document.getElementById(id);
  el.className = 'mt-2 small alert alert-info py-2 px-3';
  el.innerHTML = `<span class="spinner-border spinner-border-sm me-2"></span>${msg}`;
  el.style.display = 'block';
}

async function apiPost(data) {
  const fd = new FormData();
  for (const [k, v] of Object.entries(data)) fd.append(k, v);
  const res = await fetch('instagram_setup.php', { method: 'POST', body: fd });
  return res.json();
}

async function saveAppCredentials() {
  const appId = document.getElementById('appId').value.trim();
  const appSecret = document.getElementById('appSecret').value.trim();
  if (!appId || !appSecret) { setFeedback('appCredFeedback', 'Both App ID and App Secret are required.', false); return; }
  try {
    const r = await apiPost({ ajax_action: 'save_ig_app', app_id: appId, app_secret: appSecret, platform: 'facebook' });
    setFeedback('appCredFeedback', r.message, r.success);
    if (r.success) showToast('App credentials saved!');
  } catch(e) { setFeedback('appCredFeedback', 'Request failed: ' + e.message, false); }
}

async function exchangeToken() {
  const shortToken = document.getElementById('shortToken').value.trim();
  const appId = document.getElementById('appId').value.trim();
  const appSecret = document.getElementById('appSecret').value.trim();
  if (!shortToken) { setFeedback('exchangeFeedback', 'Paste a short-lived token first.', false); return; }
  setLoading('exchangeFeedback', 'Exchanging token with Meta Graph API...');
  try {
    const r = await apiPost({ ajax_action: 'exchange_token', short_token: shortToken, app_id: appId, app_secret: appSecret });
    if (r.success) {
      const fb = document.getElementById('exchangeFeedback');
      fb.className = 'mt-2 small alert alert-success py-2 px-3';
      fb.innerHTML = `<i class="bi bi-check-circle-fill me-1"></i><strong>${r.message}</strong><br>
        <div class="mt-1">Account: <strong>@${r.ig_username}</strong> &bull; ${Number(r.ig_followers||0).toLocaleString()} followers</div>
        <div>Token valid until: <strong>${r.expiry}</strong></div>
        <div class="mt-2 token-display" style="max-height:60px">${r.long_token.substring(0,100)}...</div>`;
      showToast('Instagram connected! Reloading...');
      setTimeout(() => location.reload(), 2500);
    } else { setFeedback('exchangeFeedback', r.message, false); }
  } catch(e) { setFeedback('exchangeFeedback', 'Error: ' + e.message, false); }
}

async function verifyStoredToken() {
  setLoading('verifyFeedback', 'Verifying token with Instagram API...');
  try {
    const r = await apiPost({ ajax_action: 'verify_token' });
    setFeedback('verifyFeedback', r.message, r.success);
  } catch(e) { setFeedback('verifyFeedback', 'Verification failed: ' + e.message, false); }
}

async function subscribeWebhook() {
  const appId = document.getElementById('appId').value.trim();
  const appSecret = document.getElementById('appSecret').value.trim();
  const verifyToken = document.getElementById('verifyToken').value.trim();
  const fields = [...document.querySelectorAll('.field-chip.selected')].map(c => c.dataset.field).join(',');
  if (!appId || !appSecret) { setFeedback('webhookFeedback', 'Save App credentials in Step 1 first.', false); return; }
  if (!verifyToken) { setFeedback('webhookFeedback', 'Enter a Verify Token.', false); return; }
  if (!fields) { setFeedback('webhookFeedback', 'Select at least one webhook field.', false); return; }
  setLoading('webhookFeedback', 'Subscribing to Meta Webhooks...');
  try {
    const r = await apiPost({ ajax_action: 'subscribe_webhook', app_id: appId, app_secret: appSecret, verify_token: verifyToken, fields });
    if (r.success) {
      const fb = document.getElementById('webhookFeedback');
      fb.className = 'mt-2 small alert alert-success py-2 px-3';
      fb.innerHTML = `<i class="bi bi-check-circle-fill me-1"></i><strong>${r.message}</strong><br>
        <div class="small mt-1">Fields: <code>${r.fields}</code><br>Receiver: <code style="font-size:10px">${r.url}</code></div>`;
      showToast('Webhooks subscribed!');
    } else { setFeedback('webhookFeedback', r.message, false); }
  } catch(e) { setFeedback('webhookFeedback', 'Error: ' + e.message, false); }
}

async function checkWebhooks() {
  const appId = document.getElementById('appId').value.trim();
  const appSecret = document.getElementById('appSecret').value.trim();
  if (!appId || !appSecret) { setFeedback('webhookFeedback', 'Enter App credentials first.', false); return; }
  setLoading('webhookFeedback', 'Checking active subscriptions...');
  try {
    const r = await apiPost({ ajax_action: 'check_webhooks', app_id: appId, app_secret: appSecret });
    const disp = document.getElementById('webhookSubsDisplay');
    if (r.success && r.data && r.data.length > 0) {
      setFeedback('webhookFeedback', `Found ${r.data.length} active subscription(s).`, true);
      disp.style.display = 'block';
      disp.innerHTML = r.data.map(sub => `<div class="border rounded-3 p-2 mb-2 small bg-light">
        <div class="d-flex justify-content-between"><span class="fw-bold">${sub.object||'instagram'}</span><span class="badge bg-success-subtle text-success">Active</span></div>
        <div class="text-muted mt-1">Fields: <code>${(sub.fields||[]).map(f=>f.name).join(', ')}</code></div>
        <div class="text-muted">Callback: <code style="font-size:10px">${sub.callback_url||'—'}</code></div>
      </div>`).join('');
    } else {
      setFeedback('webhookFeedback', r.data && r.data.length === 0 ? 'No active webhook subscriptions found.' : r.message, r.success);
      disp.style.display = 'none';
    }
  } catch(e) { setFeedback('webhookFeedback', 'Check failed: ' + e.message, false); }
}
</script>

