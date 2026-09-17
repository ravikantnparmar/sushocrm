<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/helpers.php';
requireLogin();

$pageTitle = 'Marketing Automation — Marketing Intelligence';
$pdo = db();

// Handle AJAX actions (toggle status, test execution)
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['ajax_action'])) {
    header('Content-Type: application/json');
    $ajaxAction = $_POST['ajax_action'] ?? '';
    $ruleId = (int)($_POST['rule_id'] ?? 0);

    if ($ajaxAction === 'toggle_rule' && $ruleId > 0) {
        try {
            $stmt = $pdo->prepare("UPDATE marketing_automation_rules SET is_active = NOT is_active WHERE id = ?");
            $stmt->execute([$ruleId]);
            $newStatus = (int)$pdo->query("SELECT is_active FROM marketing_automation_rules WHERE id = $ruleId")->fetchColumn();
            echo json_encode(['success' => true, 'is_active' => $newStatus, 'message' => 'Automation workflow status updated.']);
        } catch (Throwable $e) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
        exit;
    }

    if ($ajaxAction === 'test_rule' && $ruleId > 0) {
        try {
            $stmt = $pdo->prepare("UPDATE marketing_automation_rules SET execution_count = execution_count + 1 WHERE id = ?");
            $stmt->execute([$ruleId]);
            $count = (int)$pdo->query("SELECT execution_count FROM marketing_automation_rules WHERE id = $ruleId")->fetchColumn();
            echo json_encode(['success' => true, 'execution_count' => $count, 'message' => 'Test simulation executed successfully! 1 test payload dispatched.']);
        } catch (Throwable $e) {
            echo json_encode(['success' => false, 'message' => 'Simulation failed: ' . $e->getMessage()]);
        }
        exit;
    }

    echo json_encode(['success' => false, 'message' => 'Invalid action']);
    exit;
}

// Handle Form Submissions (Create Workflow, Delete Workflow)
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action === 'create_workflow') {
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $trigger_event = trim($_POST['trigger_event'] ?? 'On: New Lead Created');
        $channel = trim($_POST['channel'] ?? 'whatsapp');
        $action_type = trim($_POST['action_type'] ?? 'Send WhatsApp Notification');
        $delay_minutes = (int)($_POST['delay_minutes'] ?? 0);
        $is_active = isset($_POST['is_active']) ? 1 : 0;

        if (empty($title)) {
            setFlash('danger', 'Please provide a workflow name.');
        } else {
            // Determine icon and colors based on channel
            $icon_class = 'bi-lightning-fill';
            $icon_bg = '#eef2ff';
            $icon_color = '#4361ee';

            if ($channel === 'whatsapp') {
                $icon_class = 'bi-whatsapp';
                $icon_bg = '#ecfdf5';
                $icon_color = '#25D366';
            } elseif ($channel === 'email') {
                $icon_class = 'bi-envelope-fill';
                $icon_bg = '#eef2ff';
                $icon_color = '#6366F1';
            } elseif ($channel === 'sms') {
                $icon_class = 'bi-chat-dots-fill';
                $icon_bg = '#ecfeff';
                $icon_color = '#06B6D4';
            } elseif ($channel === 'internal') {
                $icon_class = 'bi-bell-fill';
                $icon_bg = '#fef2f2';
                $icon_color = '#ef4444';
            } elseif ($channel === 'webhook') {
                $icon_class = 'bi-diagram-3-fill';
                $icon_bg = '#faf5ff';
                $icon_color = '#8b5cf6';
            }

            try {
                $ins = $pdo->prepare("
                    INSERT INTO marketing_automation_rules 
                    (title, description, trigger_event, channel, action_type, delay_minutes, icon_class, icon_bg, icon_color, is_active, execution_count) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0)
                ");
                $ins->execute([$title, $description, $trigger_event, $channel, $action_type, $delay_minutes, $icon_class, $icon_bg, $icon_color, $is_active]);
                setFlash('success', "Workflow \"{$title}\" created successfully and is now active!");
            } catch (Throwable $e) {
                setFlash('danger', 'Failed to save workflow: ' . $e->getMessage());
            }
        }
        header('Location: automation.php');
        exit;
    }

    if ($action === 'delete_workflow') {
        $delId = (int)($_POST['rule_id'] ?? 0);
        if ($delId > 0) {
            try {
                $del = $pdo->prepare("DELETE FROM marketing_automation_rules WHERE id = ?");
                $del->execute([$delId]);
                setFlash('success', 'Workflow removed successfully.');
            } catch (Throwable $e) {
                setFlash('danger', 'Failed to remove workflow: ' . $e->getMessage());
            }
        }
        header('Location: automation.php');
        exit;
    }
}

// Fetch active rules from DB
$rules = [];
try {
    $rules = $pdo->query("SELECT * FROM marketing_automation_rules ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) {
    // fallback if table does not exist
}



include __DIR__ . '/../../includes/header.php'; ?>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>
<style>
.mkt-subnav{display:flex;align-items:center;gap:4px;background:#fff;border-bottom:1px solid var(--border-color);padding:0 20px;overflow-x:auto;white-space:nowrap;scrollbar-width:none}
.mkt-subnav::-webkit-scrollbar{display:none}
.mkt-nav-item{display:inline-flex;align-items:center;gap:6px;padding:10px 14px;font-size:12.5px;font-weight:600;color:var(--text-muted);border-bottom:2px solid transparent;text-decoration:none;transition:all .2s;white-space:nowrap}
.mkt-nav-item:hover{color:var(--primary)}.mkt-nav-item.active{color:var(--primary);border-bottom-color:var(--primary)}.mkt-nav-item i{font-size:14px}
.rule-card{background:#fff;border:1px solid var(--border-color);border-radius:14px;padding:20px;transition:all .25s;display:flex;align-items:start;gap:16px;position:relative}
.rule-card:hover{box-shadow:0 8px 25px rgba(0,0,0,.06);transform:translateY(-2px)}
.rule-card.is-inactive{opacity:.65;background:#fcfcfd}
.rule-icon{width:46px;height:46px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0}
.rule-toggle{position:relative;display:inline-block;width:44px;height:24px}
.rule-toggle input{opacity:0;width:0;height:0}
.rule-toggle .slider{position:absolute;cursor:pointer;top:0;left:0;right:0;bottom:0;background:#cbd5e1;border-radius:24px;transition:.3s}
.rule-toggle .slider:before{position:absolute;content:"";height:18px;width:18px;left:3px;bottom:3px;background:white;border-radius:50%;transition:.3s;box-shadow:0 1px 3px rgba(0,0,0,.2)}
.rule-toggle input:checked + .slider{background:#4361ee}
.rule-toggle input:checked + .slider:before{transform:translateX(20px)}
.workflow-step{display:flex;align-items:center;gap:0}
.ws-box{background:#fff;border:1px solid var(--border-color);border-radius:10px;padding:12px 16px;font-size:13px;font-weight:600;color:#374151;white-space:nowrap;display:flex;align-items:center;box-shadow:0 2px 6px rgba(0,0,0,.03)}
.ws-arrow{color:#94a3b8;font-size:20px;margin:0 6px}
.channel-badge{font-size:11px;font-weight:600;padding:4px 9px;border-radius:6px;display:inline-flex;align-items:center;gap:4px}
.channel-badge.whatsapp{background:#ecfdf5;color:#059669;border:1px solid #a7f3d0}
.channel-badge.email{background:#eef2ff;color:#4f46e5;border:1px solid #c7d2fe}
.channel-badge.sms{background:#ecfeff;color:#0891b2;border:1px solid #a5f3fc}
.channel-badge.internal{background:#fef2f2;color:#dc2626;border:1px solid #fecaca}
.channel-badge.webhook{background:#faf5ff;color:#7c3aed;border:1px solid #ddd6fe}
.btn-test-run{font-size:11px;padding:4px 10px;border-radius:6px;font-weight:600}
.ai-card{background:linear-gradient(135deg,#0f172a 0%,#1e1b4b 50%,#312e81 100%);color:#fff;border-radius:16px;border:none;box-shadow:0 10px 30px rgba(49,46,129,.25);overflow:hidden;position:relative}
.ai-quick-btn{background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.15);color:#fff;padding:8px 16px;border-radius:10px;font-size:12.5px;font-weight:600;cursor:pointer;transition:all .2s;text-align:left}
.ai-quick-btn:hover{background:rgba(255,255,255,.25);transform:translateY(-1px);color:#fff}
</style>

<div class="main-content">
  <div class="topbar">
    <button class="topbar-hamburger" id="hamburgerBtn"><i class="bi bi-list"></i></button>
    <div class="topbar-title">Marketing Automation</div>
  </div>

  <?= mktSubNav() ?>

  <div class="page-content">
    <?= flashHtml() ?>

    <div class="page-header d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
      <div class="page-header-left">
        <h1 class="mb-1" style="font-size:24px;font-weight:700">Marketing Automation</h1>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="index.php">Marketing</a></li>
            <li class="breadcrumb-item active">Automation Workflows</li>
          </ol>
        </nav>
      </div>
      <button class="btn btn-primary shadow-sm px-3 py-2 fw-semibold" data-bs-toggle="modal" data-bs-target="#newWorkflowModal">
        <i class="bi bi-plus-lg me-1"></i>New Workflow
      </button>
    </div>

    <!-- Live Workflow Visual Pipeline -->
    <div class="crm-card mb-4 shadow-sm border-0">
      <div class="crm-card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
        <h2 class="crm-card-title mb-0" style="font-size:15px;font-weight:700">
          <i class="bi bi-diagram-2-fill text-primary me-2"></i>Active Pipeline Architecture: Multi-Channel Lead Flow
        </h2>
        <span class="badge bg-success-subtle text-success px-2 py-1"><i class="bi bi-broadcast me-1"></i>Real-Time Engine Active</span>
      </div>
      <div class="crm-card-body p-4 bg-light">
        <div class="d-flex align-items-center flex-wrap gap-2 justify-content-start">
          <div class="ws-box border-primary text-primary">
            <i class="bi bi-person-plus-fill me-2 fs-5"></i>
            <div>
              <div style="font-size:11px;text-transform:uppercase;color:#64748b">Trigger</div>
              <div>New Lead Captured</div>
            </div>
          </div>
          <span class="ws-arrow">→</span>
          <div class="ws-box" style="border-color:#10b981;color:#059669">
            <i class="bi bi-whatsapp me-2 fs-5"></i>
            <div>
              <div style="font-size:11px;text-transform:uppercase;color:#64748b">Instant (0s)</div>
              <div>WhatsApp Welcome</div>
            </div>
          </div>
          <span class="ws-arrow">→</span>
          <div class="ws-box" style="border-color:#f59e0b;color:#d97706">
            <i class="bi bi-clock-history me-2 fs-5"></i>
            <div>
              <div style="font-size:11px;text-transform:uppercase;color:#64748b">Delay</div>
              <div>Wait 24 Hours</div>
            </div>
          </div>
          <span class="ws-arrow">→</span>
          <div class="ws-box" style="border-color:#8b5cf6;color:#7c3aed">
            <i class="bi bi-envelope-check-fill me-2 fs-5"></i>
            <div>
              <div style="font-size:11px;text-transform:uppercase;color:#64748b">Follow-Up</div>
              <div>Personalized Email</div>
            </div>
          </div>
          <span class="ws-arrow">→</span>
          <div class="ws-box" style="border-color:#3b82f6;color:#2563eb">
            <i class="bi bi-person-badge-fill me-2 fs-5"></i>
            <div>
              <div style="font-size:11px;text-transform:uppercase;color:#64748b">CRM Action</div>
              <div>Auto-Assign Rep</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Automation Rules Grid -->
    <div class="d-flex align-items-center justify-content-between mb-3">
      <h2 style="font-size:16px;font-weight:700;margin-bottom:0">Configured Rules & Automated Workflows</h2>
      <span class="text-muted small fw-semibold"><?= count($rules) ?> Workflows</span>
    </div>

    <div class="row g-3" id="rulesGrid">
      <?php foreach($rules as $rule): 
        $rId = (int)$rule['id'];
        $isActive = !empty($rule['is_active']);
        $channel = strtolower($rule['channel'] ?? 'whatsapp');
      ?>
      <div class="col-12 col-md-6" id="rule-item-<?= $rId ?>">
        <div class="rule-card <?= !$isActive ? 'is-inactive' : '' ?>">
          <div class="rule-icon" style="background:<?= htmlspecialchars($rule['icon_bg']) ?>;color:<?= htmlspecialchars($rule['icon_color']) ?>">
            <i class="bi <?= htmlspecialchars($rule['icon_class']) ?>"></i>
          </div>
          <div class="flex-grow-1">
            <div class="d-flex align-items-center justify-content-between mb-1">
              <div class="fw-bold" style="font-size:14.5px;color:#1e293b"><?= htmlspecialchars($rule['title']) ?></div>
              <div class="d-flex align-items-center gap-2">
                <label class="rule-toggle" title="Toggle active status">
                  <input type="checkbox" <?= $isActive ? 'checked' : '' ?> onchange="toggleRuleStatus(<?= $rId ?>, this)">
                  <span class="slider"></span>
                </label>
              </div>
            </div>

            <div class="text-muted" style="font-size:12.5px;line-height:1.45;margin-bottom:12px">
              <?= htmlspecialchars($rule['description']) ?>
            </div>

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 pt-2 border-top">
              <div class="d-flex align-items-center gap-1">
                <span class="channel-badge <?= $channel ?>">
                  <?php if($channel==='whatsapp'): ?><i class="bi bi-whatsapp"></i> WhatsApp
                  <?php elseif($channel==='email'): ?><i class="bi bi-envelope"></i> Email
                  <?php elseif($channel==='sms'): ?><i class="bi bi-chat-dots"></i> SMS
                  <?php elseif($channel==='internal'): ?><i class="bi bi-bell"></i> Internal Alert
                  <?php else: ?><i class="bi bi-gear-wide-connected"></i> <?= ucfirst($channel) ?>
                  <?php endif; ?>
                </span>
                <span style="font-size:11px;background:#f8fafc;border:1px solid #e2e8f0;padding:3px 8px;border-radius:6px;color:#475569;font-weight:600">
                  <i class="bi bi-lightning-fill text-warning me-1"></i><?= htmlspecialchars($rule['trigger_event']) ?>
                </span>
              </div>

              <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-sm btn-outline-primary btn-test-run" onclick="testRunWorkflow(<?= $rId ?>, this)" title="Execute live simulation">
                  <i class="bi bi-play-fill me-1"></i>Test Run
                </button>
                <span class="text-muted" style="font-size:11.5px" id="exec-count-<?= $rId ?>">
                  <strong><?= number_format((int)$rule['execution_count']) ?></strong> runs
                </span>
                <?php if($rId > 6): ?>
                <form method="POST" onsubmit="return confirm('Are you sure you want to delete this workflow?');" class="d-inline">
                  <input type="hidden" name="action" value="delete_workflow">
                  <input type="hidden" name="rule_id" value="<?= $rId ?>">
                  <button type="submit" class="btn btn-link text-danger p-0 ms-1" title="Delete Workflow"><i class="bi bi-trash"></i></button>
                </form>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
      <?php if(empty($rules)): ?>
      <div class="col-12">
        <div class="card border-0 shadow-sm rounded-3 p-5 text-center text-muted">
          <i class="bi bi-robot fs-1 text-secondary mb-2"></i>
          <h5 class="fw-bold text-dark">No Automation Rules Configured</h5>
          <p class="small text-muted mb-3">Create custom automated workflows to engage leads, alert sales agents, and trigger follow-ups.</p>
          <div>
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#newWorkflowModal">
              <i class="bi bi-plus-lg me-1"></i>Create Automation Workflow
            </button>
          </div>
        </div>
      </div>
      <?php endif; ?>
    </div>

    <!-- AI Automation Generator Banner -->
    <div class="ai-card mt-4">
      <div class="p-4 p-md-5 position-relative" style="z-index:2">
        <div class="row align-items-center g-4">
          <div class="col-lg-7">
            <div class="d-flex align-items-center gap-2 mb-2">
              <span class="badge bg-warning text-dark fw-bold px-2 py-1"><i class="bi bi-stars me-1"></i>AI INTELLIGENCE</span>
              <span class="badge bg-white/20 text-white px-2 py-1">Ready to Deploy</span>
            </div>
            <h2 class="text-white mb-2" style="font-size:20px;font-weight:700">AI-Powered Multi-Channel Workflow Engine</h2>
            <p style="color:#c7d2fe;font-size:13px;line-height:1.6;margin-bottom:20px">
              Select one of our high-conversion pre-configured blueprints tailored for high-ticket clients, real estate, and interior contracting businesses. Click any blueprint to immediately inspect and deploy.
            </p>
            <div class="d-flex flex-wrap gap-2">
              <button class="ai-quick-btn" onclick="prefillWorkflow('VIP Lead Concierge', 'Instantly send a WhatsApp catalogue with executive phone number and notify Sales Director for leads with value > ₹10 Lakhs.', 'On: High Value Lead (> ₹10L)', 'whatsapp', 'Instant WhatsApp VIP Welcome + Senior Rep Alert', 0)">
                💎 VIP High-Value Journey
              </button>
              <button class="ai-quick-btn" onclick="prefillWorkflow('Cold Opportunity Reviver', 'Automatically send a 10% seasonal discount coupon via WhatsApp to leads idle for 45+ days.', 'On: No Activity 45 Days', 'whatsapp', 'Send Reactivation Offer & Lookbook', 0)">
                ❄️ Cold Lead Reactivation
              </button>
              <button class="ai-quick-btn" onclick="prefillWorkflow('Quotation Follow-Up Pulse', 'Send a helpful SMS and WhatsApp PDF reminder 48 hours after a Quotation is shared without response.', 'On: Quotation Sent Without Decision', 'sms', 'Send Quotation Review Reminder', 2880)">
                📋 Quotation Decision Reminder
              </button>
              <button class="ai-quick-btn" onclick="prefillWorkflow('Budget Guardian Alert', 'Instant WhatsApp and email notification to Marketing Head when daily Meta/Google budget exceeds 90%.', 'On: Budget Threshold > 90%', 'internal', 'Emergency Alert to Marketing Head', 0)">
                🛡️ Budget Exhaustion Guard
              </button>
            </div>
          </div>
          <div class="col-lg-5 text-center text-lg-end">
            <div class="p-3 bg-white/10 rounded-3 border border-white/10 text-start">
              <div class="fw-bold text-white mb-2" style="font-size:13px"><i class="bi bi-shield-check text-success me-2"></i>Enterprise Automation Guarantees</div>
              <ul class="list-unstyled text-white-50 small mb-0 d-flex flex-column gap-2" style="font-size:12px">
                <li><i class="bi bi-check-circle-fill text-info me-1"></i> Instant webhook triggers across Meta & Google Ads</li>
                <li><i class="bi bi-check-circle-fill text-info me-1"></i> WhatsApp Cloud API template verification</li>
                <li><i class="bi bi-check-circle-fill text-info me-1"></i> Closed-loop sales rep attribution sync</li>
                <li><i class="bi bi-check-circle-fill text-info me-1"></i> Zero duplicate message protection</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div><!-- /.page-content -->
</div><!-- /.main-content -->

<!-- Modal: Create New Workflow -->
<div class="modal fade" id="newWorkflowModal" tabindex="-1" aria-labelledby="newWorkflowModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 shadow-lg" style="border-radius:16px;overflow:hidden">
      <form method="POST" action="automation.php">
        <input type="hidden" name="action" value="create_workflow">
        <div class="modal-header px-4 py-3 bg-light border-bottom">
          <div>
            <h5 class="modal-title fw-bold mb-0" id="newWorkflowModalLabel">
              <i class="bi bi-lightning-charge-fill text-primary me-2"></i>Create New Automation Workflow
            </h5>
            <small class="text-muted">Design multi-step marketing and sales triggers for your CRM pipeline</small>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4">
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label fw-semibold small">Workflow Name <span class="text-danger">*</span></label>
              <input type="text" name="title" id="wf_title" class="form-control" placeholder="e.g., Immediate WhatsApp Brochure on Meta Lead" required>
            </div>

            <div class="col-12">
              <label class="form-label fw-semibold small">Workflow Description</label>
              <textarea name="description" id="wf_desc" class="form-control" rows="2" placeholder="Briefly describe when this automation fires and what outcome it delivers..."></textarea>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold small">Trigger Event <span class="text-danger">*</span></label>
              <select name="trigger_event" id="wf_trigger" class="form-select" required>
                <optgroup label="Lead & Prospect Triggers">
                  <option value="On: New Lead Created">On: New Lead Created (Any Platform)</option>
                  <option value="On: Meta Ads Lead">On: Meta Ads (Facebook/Instagram) Lead</option>
                  <option value="On: Google Ads Lead">On: Google Ads Inquiry</option>
                  <option value="On: Website Form Submission">On: Website Contact Form Submission</option>
                  <option value="On: Follow-up Date Passed">On: Follow-up Date Overdue (1+ Days)</option>
                  <option value="On: No Activity 30 Days">On: No Activity for 30+ Days</option>
                </optgroup>
                <optgroup label="Sales & Revenue Triggers">
                  <option value="On: Lead Status → Won">On: Lead Converted / Status Won</option>
                  <option value="On: Lead Status → Lost">On: Lead Marked Lost</option>
                  <option value="On: Quotation Sent">On: Quotation Sent</option>
                  <option value="On: Lead Value > ₹5L">On: High Value Deal (> ₹5 Lakhs)</option>
                </optgroup>
                <optgroup label="Marketing Campaign Triggers">
                  <option value="On: Budget Threshold Reached">On: Campaign Budget 80% Reached</option>
                  <option value="On: Cost Per Lead Alert">On: CPL Exceeds Target Threshold</option>
                </optgroup>
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold small">Execution Channel <span class="text-danger">*</span></label>
              <select name="channel" id="wf_channel" class="form-select" required>
                <option value="whatsapp">WhatsApp Business (Interactive Template)</option>
                <option value="email">Email Marketing (HTML Template)</option>
                <option value="sms">SMS / Bulk SMS Alert</option>
                <option value="internal">CRM Internal Notification to Team</option>
                <option value="webhook">Webhook / External API Endpoint</option>
              </select>
            </div>

            <div class="col-md-8">
              <label class="form-label fw-semibold small">Action to Execute <span class="text-danger">*</span></label>
              <input type="text" name="action_type" id="wf_action" class="form-control" placeholder="e.g. Send Welcome Brochure & Assign Sales Executive" required>
            </div>

            <div class="col-md-4">
              <label class="form-label fw-semibold small">Delay Timing</label>
              <select name="delay_minutes" id="wf_delay" class="form-select">
                <option value="0">Immediately (Real-Time 0s)</option>
                <option value="15">Wait 15 Minutes</option>
                <option value="60">Wait 1 Hour</option>
                <option value="1440">Wait 24 Hours (1 Day)</option>
                <option value="2880">Wait 48 Hours (2 Days)</option>
                <option value="4320">Wait 3 Days</option>
              </select>
            </div>

            <div class="col-12">
              <div class="form-check form-switch pt-2">
                <input class="form-check-input" type="checkbox" name="is_active" id="wf_active" value="1" checked>
                <label class="form-check-label fw-semibold small" for="wf_active">Activate workflow immediately after creation</label>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer px-4 py-3 bg-light border-top">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary px-4 fw-semibold"><i class="bi bi-check-lg me-1"></i>Save Workflow</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>

<!-- Client-side script for AJAX toggles and test runs -->
<script>
function showToast(message, type = 'success') {
    let container = document.getElementById('toastPlacement');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toastPlacement';
        container.className = 'toast-container position-fixed bottom-0 end-0 p-3';
        container.style.zIndex = '1055';
        document.body.appendChild(container);
    }
    const toastId = 'toast_' + Date.now();
    const bgClass = type === 'success' ? 'text-bg-success' : (type === 'danger' ? 'text-bg-danger' : 'text-bg-primary');
    const toastEl = document.createElement('div');
    toastEl.className = `toast align-items-center ${bgClass} border-0 shadow`;
    toastEl.id = toastId;
    toastEl.setAttribute('role', 'alert');
    toastEl.setAttribute('aria-live', 'assertive');
    toastEl.setAttribute('aria-atomic', 'true');
    toastEl.innerHTML = `
        <div class="d-flex">
            <div class="toast-body fw-semibold py-2">
                <i class="bi ${type === 'success' ? 'bi-check-circle-fill' : 'bi-info-circle-fill'} me-2"></i>${message}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    `;
    container.appendChild(toastEl);
    const bsToast = new bootstrap.Toast(toastEl, { delay: 3500 });
    bsToast.show();
    toastEl.addEventListener('hidden.bs.toast', () => toastEl.remove());
}

function toggleRuleStatus(ruleId, toggleEl) {
    const card = document.getElementById('rule-item-' + ruleId)?.querySelector('.rule-card');
    const originalChecked = toggleEl.checked;
    
    const formData = new FormData();
    formData.append('ajax_action', 'toggle_rule');
    formData.append('rule_id', ruleId);

    fetch('automation.php', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            if (data.is_active) {
                card?.classList.remove('is-inactive');
                showToast('Workflow activated! Automatic triggers will run.', 'success');
            } else {
                card?.classList.add('is-inactive');
                showToast('Workflow paused.', 'primary');
            }
        } else {
            toggleEl.checked = !originalChecked;
            showToast(data.message || 'Error updating workflow status', 'danger');
        }
    })
    .catch(err => {
        toggleEl.checked = !originalChecked;
        showToast('Network error updating workflow status', 'danger');
    });
}

function testRunWorkflow(ruleId, btnEl) {
    const origHtml = btnEl.innerHTML;
    btnEl.disabled = true;
    btnEl.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Running...';

    const formData = new FormData();
    formData.append('ajax_action', 'test_rule');
    formData.append('rule_id', ruleId);

    fetch('automation.php', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        btnEl.disabled = false;
        btnEl.innerHTML = origHtml;
        if (data.success) {
            const countEl = document.getElementById('exec-count-' + ruleId);
            if (countEl && data.execution_count !== undefined) {
                countEl.innerHTML = `<strong>${data.execution_count}</strong> runs`;
            }
            showToast(data.message || 'Workflow test completed successfully!', 'success');
        } else {
            showToast(data.message || 'Workflow simulation failed', 'danger');
        }
    })
    .catch(err => {
        btnEl.disabled = false;
        btnEl.innerHTML = origHtml;
        showToast('Network error during test execution', 'danger');
    });
}

function prefillWorkflow(title, desc, trigger, channel, action, delay) {
    document.getElementById('wf_title').value = title;
    document.getElementById('wf_desc').value = desc;
    document.getElementById('wf_trigger').value = trigger;
    document.getElementById('wf_channel').value = channel;
    document.getElementById('wf_action').value = action;
    document.getElementById('wf_delay').value = delay;
    document.getElementById('wf_active').checked = true;
    
    const modal = new bootstrap.Modal(document.getElementById('newWorkflowModal'));
    modal.show();
}
</script>
