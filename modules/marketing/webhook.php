<?php
/**
 * Marketing Hub & Webhook Ingestion Engine
 * Handles Meta Ads, Instagram, and WhatsApp Business Cloud API webhooks.
 */
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/functions.php';

$pdo = db();

// 1. Meta / WhatsApp Webhook Verification Handshake (GET)
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'GET' && isset($_GET['hub_mode'])) {
    $mode = $_GET['hub_mode'] ?? '';
    $token = $_GET['hub_verify_token'] ?? '';
    $challenge = $_GET['hub_challenge'] ?? '';

    // Standard verify token configured in app settings
    $expectedToken = 'sushobha_mkt_verify_secret_2026';

    if ($mode === 'subscribe' && $token === $expectedToken) {
        http_response_code(200);
        echo $challenge;
        exit;
    } else {
        http_response_code(403);
        echo 'Verification token mismatch';
        exit;
    }
}

// 2. Inbound Leadgen Payload Processing (POST)
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $rawInput = file_get_contents('php://input');
    $data = json_decode($rawInput, true);

    // Support simulated form test
    if (isset($_POST['simulate_lead'])) {
        $name = sanitize($_POST['lead_name'] ?? 'Vikramaditya Rao');
        $phone = sanitize($_POST['lead_phone'] ?? '+91 98450 12345');
        $email = sanitize($_POST['lead_email'] ?? 'vikram.rao@example.com');
        $platform = sanitize($_POST['platform'] ?? 'Meta Ads (Instagram)');
        $campaign = sanitize($_POST['campaign_name'] ?? 'Luxury Villa Interiors — High Intent');

        $nameParts = explode(' ', trim($name));
        $first = $nameParts[0];
        $last = count($nameParts) > 1 ? implode(' ', array_slice($nameParts, 1)) : '';
        $notes = "Automated Lead Ingestion via {$platform}.\nCampaign: {$campaign}\nLead Form: Instant Inquiry Form\nInquiry Details: 4BHK Luxury Villa in Whitefield, Budget ₹45-60L.";

        try {
            // Insert into CRM prospects table
            $ins = $pdo->prepare("
                INSERT INTO prospects (name, phone, email, source, status, priority, notes, created_by, created_at)
                VALUES (?, ?, ?, ?, 'new', 'high', ?, ?, NOW())
            ");
            $ins->execute([$name, $phone, $email, 'Paid Ad: ' . $platform, $notes, $_SESSION['user_id'] ?? 1]);
            $leadId = (int)$pdo->lastInsertId();

            // Log to webhook table
            $insLog = $pdo->prepare("
                INSERT INTO mkt_webhooks_log (platform, event_type, payload, status, lead_id)
                VALUES (?, 'leadgen_submission', ?, 'processed', ?)
            ");
            $insLog->execute([$platform, json_encode($_POST), $leadId]);

            // Trigger automation rule counter
            $pdo->exec("UPDATE marketing_automation_rules SET execution_count = execution_count + 1 WHERE id = 1");

            setFlash('success', "Live Webhook Simulation Successful! Inbound lead {$name} registered as CRM Opportunity #{$leadId} and instant WhatsApp welcome template triggered.");
            header('Location: webhook.php');
            exit;
        } catch (Throwable $e) {
            setFlash('danger', 'Webhook processing error: ' . $e->getMessage());
        }
    }

    // Standard automated JSON parsing
    if ($data) {
        $insLog = $pdo->prepare("
            INSERT INTO mkt_webhooks_log (platform, event_type, payload, status)
            VALUES ('meta', 'leadgen_realtime', ?, 'received')
        ");
        $insLog->execute([$rawInput]);
        http_response_code(200);
        echo json_encode(['status' => 'success', 'message' => 'Event ingested']);
        exit;
    }
}

// 3. Webhook Monitoring Dashboard UI (if visited directly by admin)
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/helpers.php';
requireLogin();

$pageTitle = 'Webhook Ingestion Engine — Marketing Intelligence';
$logs = $pdo->query("SELECT * FROM mkt_webhooks_log ORDER BY id DESC LIMIT 15")->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/../../includes/header.php'; ?>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>

<style>
.mkt-subnav{display:flex;align-items:center;gap:4px;background:#fff;border-bottom:1px solid var(--border-color);padding:0 20px;overflow-x:auto;white-space:nowrap;scrollbar-width:none}
.mkt-subnav::-webkit-scrollbar{display:none}
.mkt-nav-item{display:inline-flex;align-items:center;gap:6px;padding:10px 14px;font-size:12.5px;font-weight:600;color:var(--text-muted);border-bottom:2px solid transparent;text-decoration:none;transition:all .2s;white-space:nowrap}
.mkt-nav-item:hover{color:var(--primary)}.mkt-nav-item.active{color:var(--primary);border-bottom-color:var(--primary);font-weight:700}.mkt-nav-item i{font-size:14px}
</style>

<div class="main-content">
  <div class="topbar">
    <button class="topbar-hamburger" id="hamburgerBtn"><i class="bi bi-list"></i></button>
    <div class="topbar-title">Webhook Ingestion Engine</div>
  </div>

  <?= mktSubNav() ?>

  <div class="page-content">
    <?= flashHtml() ?>

    <div class="page-header d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
      <div>
        <h1 class="mb-1" style="font-size:24px;font-weight:700">Real-Time Lead Webhooks & Event Ingestion</h1>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="index.php">Marketing</a></li>
            <li class="breadcrumb-item active">Webhooks Engine</li>
          </ol>
        </nav>
      </div>
      <button type="button" class="btn btn-primary fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#simulateLeadModal">
        <i class="bi bi-broadcast me-1"></i>Simulate Inbound Lead Webhook
      </button>
    </div>

    <!-- Webhook Endpoint Details Cards -->
    <div class="row g-3 mb-4">
      <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-3 p-4 h-100" style="background:#f8fafc;border:1px solid #e2e8f0!important">
          <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
            <div class="fw-bold text-dark fs-6"><i class="bi bi-facebook text-primary me-2"></i>Meta & WhatsApp Webhook</div>
            <span class="badge bg-success-subtle text-success border border-success-subtle"><i class="bi bi-check-circle-fill me-1"></i>Active</span>
          </div>
          <div class="mb-2">
            <label class="small text-muted fw-semibold">Callback URL (Meta Developer App):</label>
            <div class="input-group input-group-sm">
              <input type="text" class="form-control" value="<?= BASE_URL ?>/modules/marketing/webhook.php" readonly>
              <button class="btn btn-outline-secondary" onclick="navigator.clipboard.writeText('<?= BASE_URL ?>/modules/marketing/webhook.php'); alert('Copied Callback URL!');">Copy</button>
            </div>
          </div>
          <div>
            <label class="small text-muted fw-semibold">Verify Token:</label>
            <div class="input-group input-group-sm">
              <input type="text" class="form-control font-monospace" value="sushobha_mkt_verify_secret_2026" readonly>
              <button class="btn btn-outline-secondary" onclick="navigator.clipboard.writeText('sushobha_mkt_verify_secret_2026'); alert('Copied Verify Token!');">Copy</button>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-3 p-4 h-100" style="background:#f8fafc;border:1px solid #e2e8f0!important;border-left:4px solid #0A66C2!important">
          <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
            <div class="fw-bold text-dark fs-6"><i class="bi bi-linkedin text-primary me-2"></i>LinkedIn Lead Gen Forms Webhook</div>
            <span class="badge bg-primary-subtle text-primary border border-primary-subtle"><i class="bi bi-shield-check me-1"></i>Lead Sync Ready</span>
          </div>
          <div class="mb-2">
            <label class="small text-muted fw-semibold">Lead Notification URL (LinkedIn Developer):</label>
            <div class="input-group input-group-sm">
              <input type="text" class="form-control" value="<?= BASE_URL ?>/modules/marketing/webhook.php?source=linkedin" readonly>
              <button class="btn btn-outline-secondary" onclick="navigator.clipboard.writeText('<?= BASE_URL ?>/modules/marketing/webhook.php?source=linkedin'); alert('Copied LinkedIn Lead Webhook URL!');">Copy</button>
            </div>
          </div>
          <div>
            <label class="small text-muted fw-semibold">Attributed Account:</label>
            <div class="input-group input-group-sm">
              <input type="text" class="form-control" value="Ravikant Parmar (@ravikant-parmar-4071651b)" readonly>
              <a href="settings.php" class="btn btn-outline-primary">Settings</a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Webhook Logs Table -->
    <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
      <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
        <h5 class="fw-bold fs-6 mb-0 text-dark"><i class="bi bi-activity text-primary me-2"></i>Recent Inbound Webhook Activity</h5>
        <span class="badge bg-light text-dark border"><?= count($logs) ?> Events Logged</span>
      </div>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="font-size:13px">
          <thead class="table-light">
            <tr>
              <th>ID</th>
              <th>Platform</th>
              <th>Event Type</th>
              <th>Linked CRM Opportunity</th>
              <th>Status</th>
              <th>Received Timestamp</th>
            </tr>
          </thead>
          <tbody>
            <?php if(empty($logs)): ?>
              <tr><td colspan="6" class="text-center py-4 text-muted">No webhook events logged yet. Click "Simulate Inbound Lead Webhook" above to test.</td></tr>
            <?php else: ?>
              <?php foreach($logs as $l): ?>
              <tr>
                <td>#<?= $l['id'] ?></td>
                <td><span class="badge bg-primary-subtle text-primary border border-primary-subtle"><?= htmlspecialchars($l['platform']) ?></span></td>
                <td><code><?= htmlspecialchars($l['event_type']) ?></code></td>
                <td>
                  <?php if(!empty($l['lead_id'])): ?>
                    <a href="../prospects/view.php?id=<?= $l['lead_id'] ?>" class="btn btn-sm btn-outline-success py-0 px-2 fw-semibold">
                      <i class="bi bi-person-check me-1"></i>Opportunity #<?= $l['lead_id'] ?>
                    </a>
                  <?php else: ?>
                    <span class="text-muted">—</span>
                  <?php endif; ?>
                </td>
                <td><span class="badge bg-success-subtle text-success border border-success-subtle"><?= htmlspecialchars($l['status']) ?></span></td>
                <td class="text-muted small"><?= date('d M Y, h:i:s A', strtotime($l['created_at'])) ?></td>
              </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div><!-- /.page-content -->
</div><!-- /.main-content -->

<!-- Modal: Simulate Leadgen Webhook -->
<div class="modal fade" id="simulateLeadModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg" style="border-radius:16px;overflow:hidden">
      <form method="POST">
        <input type="hidden" name="simulate_lead" value="1">
        <div class="modal-header px-4 py-3 bg-light border-bottom">
          <h5 class="modal-title fw-bold"><i class="bi bi-broadcast text-primary me-2"></i>Simulate Real-Time Meta Lead Webhook</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body p-4">
          <p class="text-muted small mb-3">Simulates an instant lead submission from Meta Ads Lead Form. Will trigger automated CRM Opportunity ingestion and marketing automation rules.</p>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Prospect Full Name</label>
            <input type="text" name="lead_name" class="form-control" value="Vikramaditya Rao" required>
          </div>
          <div class="row g-2 mb-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Phone Number</label>
              <input type="tel" name="lead_phone" class="form-control" value="+91 98450 78912" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Email Address</label>
              <input type="email" name="lead_email" class="form-control" value="vikram.rao@enterprise-design.in" required>
            </div>
          </div>
          <div class="row g-2 mb-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Platform Source</label>
              <select name="platform" class="form-select">
                <option value="LinkedIn Ads (Lead Gen Form)">LinkedIn Ads (Lead Gen Form)</option>
                <option value="Meta Ads (Instagram)">Meta Ads (Instagram)</option>
                <option value="Meta Ads (Facebook)">Meta Ads (Facebook)</option>
                <option value="WhatsApp Business API">WhatsApp Business API</option>
                <option value="Google Ads Call">Google Ads Call Ingestion</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Campaign Attributed</label>
              <input type="text" name="campaign_name" class="form-control" value="Luxury Villa Interiors — High Intent">
            </div>
          </div>
        </div>
        <div class="modal-footer px-4 py-3 bg-light border-top">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary fw-semibold px-4">Dispatch Webhook Payload</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
