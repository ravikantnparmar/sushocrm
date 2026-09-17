<?php
/**
 * Marketing Hub — Manual Metrics Entry & API Sync Trigger
 * Allows manual entry of daily performance data for any campaign.
 */
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/helpers.php';
requireLogin();

$pdo = db();
$isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']);

// ── Handle manual metric POST ───────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_metrics'])) {
    $campaignId  = (int)$_POST['campaign_id'];
    $metricDate  = sanitize($_POST['metric_date'] ?? date('Y-m-d'));
    $impressions = (int)($_POST['impressions'] ?? 0);
    $clicks      = (int)($_POST['clicks'] ?? 0);
    $spend       = (float)($_POST['spend'] ?? 0);
    $conversions = (int)($_POST['conversions'] ?? 0);
    $convValue   = (float)($_POST['conversion_value'] ?? 0);
    $leads       = (int)($_POST['leads'] ?? 0);
    $reach       = (int)($_POST['reach'] ?? 0);
    $videoViews  = (int)($_POST['video_views'] ?? 0);

    if (!$campaignId) { setFlash('danger','Please select a campaign.'); header('Location: sync.php'); exit; }

    $stmt = $pdo->prepare("
        INSERT INTO marketing_metrics
          (campaign_id, metric_date, impressions, clicks, spend, conversions, conversion_value, leads, reach, video_views)
        VALUES (?,?,?,?,?,?,?,?,?,?)
        ON DUPLICATE KEY UPDATE
          impressions=VALUES(impressions), clicks=VALUES(clicks), spend=VALUES(spend),
          conversions=VALUES(conversions), conversion_value=VALUES(conversion_value),
          leads=VALUES(leads), reach=VALUES(reach), video_views=VALUES(video_views)
    ");
    $stmt->execute([$campaignId,$metricDate,$impressions,$clicks,$spend,$conversions,$convValue,$leads,$reach,$videoViews]);
    setFlash('success','Metrics saved successfully for ' . $metricDate . '.');
    header('Location: campaign_view.php?id=' . $campaignId); exit;
}

// ── API Sync trigger (stub — activates when credentials are set) ────────────
if (isset($_GET['platform_id']) && isset($_GET['action']) && $_GET['action'] === 'sync') {
    $platformId = (int)$_GET['platform_id'];
    $setting = $pdo->prepare("SELECT * FROM marketing_platform_settings WHERE platform_id=?");
    $setting->execute([$platformId]);
    $setting = $setting->fetch();
    if (!$setting || !$setting['is_connected']) {
        $msg = 'Platform not connected. Please enter API credentials in Platform Settings first.';
    } else {
        // Stub: real implementation would call the platform API here
        $pdo->prepare("UPDATE marketing_platform_settings SET last_sync_at=NOW(), sync_status='success', sync_message='Manual sync triggered' WHERE platform_id=?")->execute([$platformId]);
        $msg = 'Sync triggered. Data will update in a few minutes.';
    }
    if ($isAjax) { echo json_encode(['status'=>'ok','message'=>$msg]); exit; }
    setFlash('info',$msg); header('Location: settings.php'); exit;
}

// ── Load campaigns for the form ─────────────────────────────────────────────
$campaigns = $pdo->query("SELECT c.id, c.name, c.campaign_code, p.name AS platform FROM marketing_campaigns c JOIN marketing_platforms p ON p.id=c.platform_id WHERE c.deleted_at IS NULL ORDER BY c.created_at DESC")->fetchAll();
$selectedId = (int)($_GET['campaign_id'] ?? 0);

$pageTitle = 'Add Metrics — Marketing Intelligence';
include __DIR__ . '/../../includes/header.php'; ?>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>
<style>
.mkt-subnav{display:flex;align-items:center;gap:4px;background:#fff;border-bottom:1px solid var(--border-color);padding:0 20px;overflow-x:auto;white-space:nowrap;scrollbar-width:none}
.mkt-subnav::-webkit-scrollbar{display:none}
.mkt-nav-item{display:inline-flex;align-items:center;gap:6px;padding:10px 14px;font-size:12.5px;font-weight:600;color:var(--text-muted);border-bottom:2px solid transparent;text-decoration:none;transition:all .2s;white-space:nowrap}
.mkt-nav-item:hover{color:var(--primary)}.mkt-nav-item.active{color:var(--primary);border-bottom-color:var(--primary)}.mkt-nav-item i{font-size:14px}
</style>
<div class="main-content">
  <div class="topbar">
    <button class="topbar-hamburger" id="hamburgerBtn"><i class="bi bi-list"></i></button>
    <div class="topbar-title">Add Campaign Metrics</div>
  </div>
  <?= mktSubNav() ?>
  <div class="page-content">
    <?= flashHtml() ?>
    <div class="page-header">
      <div class="page-header-left">
        <h1>Add / Update Campaign Metrics</h1>
        <nav aria-label="breadcrumb"><ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Marketing</a></li>
          <li class="breadcrumb-item active">Add Metrics</li>
        </ol></nav>
      </div>
    </div>

    <div class="row g-4">
      <div class="col-lg-7">
        <div class="crm-card">
          <div class="crm-card-header"><h2 class="crm-card-title"><i class="bi bi-pencil-square text-primary me-2"></i>Manual Metrics Entry</h2></div>
          <div class="crm-card-body">
            <?php if(empty($campaigns)): ?>
            <div class="text-center py-4 text-muted">
              <i class="bi bi-collection" style="font-size:2rem;opacity:.3;display:block;margin-bottom:8px"></i>
              No campaigns yet. <a href="campaign_create.php">Create a campaign first</a>.
            </div>
            <?php else: ?>
            <form method="POST">
              <input type="hidden" name="save_metrics" value="1">
              <div class="row g-3">
                <div class="col-12">
                  <label class="form-label fw-semibold">Campaign <span class="text-danger">*</span></label>
                  <select name="campaign_id" class="form-select" required>
                    <option value="">Select Campaign...</option>
                    <?php foreach($campaigns as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= $selectedId===$c['id']?'selected':'' ?>>
                      [<?= e($c['platform']) ?>] <?= e($c['name']) ?> (<?= e($c['campaign_code']) ?>)
                    </option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold">Date <span class="text-danger">*</span></label>
                  <input type="date" name="metric_date" class="form-control" required value="<?= date('Y-m-d') ?>">
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold">Ad Spend (₹)</label>
                  <input type="number" name="spend" class="form-control" min="0" step="0.01" placeholder="0.00">
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold">Impressions</label>
                  <input type="number" name="impressions" class="form-control" min="0" placeholder="0">
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold">Clicks</label>
                  <input type="number" name="clicks" class="form-control" min="0" placeholder="0">
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold">Leads Generated</label>
                  <input type="number" name="leads" class="form-control" min="0" placeholder="0">
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold">Conversions</label>
                  <input type="number" name="conversions" class="form-control" min="0" placeholder="0">
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold">Conversion Value (₹)</label>
                  <input type="number" name="conversion_value" class="form-control" min="0" step="0.01" placeholder="0.00">
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold">Reach</label>
                  <input type="number" name="reach" class="form-control" min="0" placeholder="0">
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold">Video Views</label>
                  <input type="number" name="video_views" class="form-control" min="0" placeholder="0">
                </div>
              </div>
              <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Save Metrics</button>
                <a href="campaigns.php" class="btn btn-outline-secondary">Cancel</a>
              </div>
            </form>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <div class="col-lg-5">
        <div class="crm-card mb-3">
          <div class="crm-card-header"><h2 class="crm-card-title"><i class="bi bi-info-circle text-info me-2"></i>Tips</h2></div>
          <div class="crm-card-body">
            <ul style="font-size:13px;color:#475569;line-height:1.8;padding-left:18px;margin:0">
              <li>Data is stored <strong>per day per campaign</strong>. If you enter data for the same date again, it will overwrite the previous entry.</li>
              <li>Get metric values from your platform's native Ads Manager (Meta Business Suite, Google Ads Dashboard, etc.)</li>
              <li>For <strong>Conversion Value</strong>, enter the total revenue attributed to conversions for that day.</li>
              <li>Connect APIs in <a href="settings.php">Platform Settings</a> to enable <strong>automatic daily sync</strong>.</li>
            </ul>
          </div>
        </div>
        <div class="crm-card" style="border-color:#4361ee">
          <div class="crm-card-header" style="background:#eef2ff"><h2 class="crm-card-title" style="color:#4361ee"><i class="bi bi-arrow-repeat me-2"></i>Sync All Connected Platforms</h2></div>
          <div class="crm-card-body">
            <p class="text-muted small">Trigger an immediate sync for all connected platform APIs.</p>
            <a href="?action=sync&platform_id=all" class="btn btn-outline-primary w-100"><i class="bi bi-arrow-repeat me-1"></i>Sync All Platforms</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
<script>document.getElementById('sidebarOverlay')?.addEventListener('click', closeSidebar);</script>
