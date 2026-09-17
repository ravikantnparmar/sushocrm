<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/helpers.php';
requireLogin();

$pdo = db();
$id  = (int)($_GET['id'] ?? 0);
$isEdit = $id > 0;
$pageTitle = $isEdit ? 'Edit Campaign' : 'New Campaign — Marketing Intelligence';

$platforms = $pdo->query("SELECT * FROM marketing_platforms WHERE is_active=1 ORDER BY sort_order")->fetchAll();

$campaign = null;
if ($isEdit) {
    $s = $pdo->prepare("SELECT c.*, p.slug AS platform_slug FROM marketing_campaigns c JOIN marketing_platforms p ON p.id=c.platform_id WHERE c.id=? AND c.deleted_at IS NULL");
    $s->execute([$id]);
    $campaign = $s->fetch();
    if (!$campaign) {
        // Demo campaign — redirect to create new with a hint
        setFlash('info','This is a demo campaign. Create a real campaign below to start tracking your actual ad data.');
        header('Location: campaign_create.php');
        exit;
    }
}


// Handle POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'platform_id'     => (int)$_POST['platform_id'],
        'name'            => sanitize($_POST['name'] ?? ''),
        'objective'       => sanitize($_POST['objective'] ?? ''),
        'status'          => sanitize($_POST['status'] ?? 'draft'),
        'start_date'      => sanitize($_POST['start_date'] ?? '') ?: null,
        'end_date'        => sanitize($_POST['end_date'] ?? '') ?: null,
        'budget_total'    => (float)($_POST['budget_total'] ?? 0),
        'budget_daily'    => (float)($_POST['budget_daily'] ?? 0),
        'target_audience' => sanitize($_POST['target_audience'] ?? ''),
        'target_locations'=> sanitize($_POST['target_locations'] ?? ''),
        'notes'           => sanitize($_POST['notes'] ?? ''),
    ];
    if (empty($data['name']) || !$data['platform_id']) {
        setFlash('danger','Campaign name and platform are required.');
    } else {
        if ($isEdit) {
            $s = $pdo->prepare("UPDATE marketing_campaigns SET platform_id=?,name=?,objective=?,status=?,start_date=?,end_date=?,budget_total=?,budget_daily=?,target_audience=?,target_locations=?,notes=?,updated_at=NOW() WHERE id=?");
            $s->execute([...$data, $id]);
            setFlash('success','Campaign updated successfully.');
        } else {
            $data['campaign_code'] = mktGenerateCode();
            $data['created_by']    = $_SESSION['user_id'] ?? null;
            $s = $pdo->prepare("INSERT INTO marketing_campaigns (platform_id,name,objective,status,start_date,end_date,budget_total,budget_daily,target_audience,target_locations,notes,campaign_code,created_by) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)");
            $s->execute(array_values($data));
            $newId = $pdo->lastInsertId();
            setFlash('success','Campaign created successfully.');
            header('Location: campaign_view.php?id='.$newId); exit;
        }
        header('Location: campaigns.php'); exit;
    }
}

include __DIR__ . '/../../includes/header.php'; ?>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>

<style>
.mkt-subnav{display:flex;align-items:center;gap:4px;background:#fff;border-bottom:1px solid var(--border-color);padding:0 20px;overflow-x:auto;white-space:nowrap;scrollbar-width:none}
.mkt-subnav::-webkit-scrollbar{display:none}
.mkt-nav-item{display:inline-flex;align-items:center;gap:6px;padding:10px 14px;font-size:12.5px;font-weight:600;color:var(--text-muted);border-bottom:2px solid transparent;text-decoration:none;transition:all .2s;white-space:nowrap}
.mkt-nav-item:hover{color:var(--primary)}.mkt-nav-item.active{color:var(--primary);border-bottom-color:var(--primary)}.mkt-nav-item i{font-size:14px}
.platform-option-card{border:2px solid var(--border-color);border-radius:10px;padding:12px;cursor:pointer;transition:all .2s;text-align:center}
.platform-option-card:hover{border-color:var(--primary)}
.platform-option-card.selected{border-color:var(--primary);background:#eef2ff}
.platform-option-card input[type=radio]{display:none}
</style>

<div class="main-content">
  <div class="topbar">
    <button class="topbar-hamburger" id="hamburgerBtn"><i class="bi bi-list"></i></button>
    <div class="topbar-title"><?= $isEdit ? 'Edit Campaign' : 'New Campaign' ?></div>
  </div>

  <div class="mkt-subnav">
    <?= mktNavItem('index.php','Executive Dashboard','bi-speedometer2') ?>
    <?= mktNavItem('campaigns.php','Campaign Hub','bi-collection-fill') ?>
    <?= mktNavItem('performance.php','Performance','bi-graph-up-arrow') ?>
    <?= mktNavItem('attribution.php','Attribution','bi-diagram-3-fill') ?>
    <?= mktNavItem('journey.php','Customer Journey','bi-signpost-split-fill') ?>
    <?= mktNavItem('audiences.php','Audience Manager','bi-people-fill') ?>
    <?= mktNavItem('automation.php','Automation','bi-lightning-fill') ?>
    <?= mktNavItem('budget.php','Budget & ROI','bi-currency-rupee') ?>
    <?= mktNavItem('reports.php','Reports','bi-file-earmark-bar-graph') ?>
    <?= mktNavItem('settings.php','Platform Settings','bi-plug-fill') ?>
  </div>

  <div class="page-content">
    <?= flashHtml() ?>
    <div class="page-header">
      <div class="page-header-left">
        <h1><?= $isEdit ? 'Edit Campaign' : 'Create New Campaign' ?></h1>
        <nav aria-label="breadcrumb"><ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Marketing</a></li>
          <li class="breadcrumb-item"><a href="campaigns.php">Campaigns</a></li>
          <li class="breadcrumb-item active"><?= $isEdit ? 'Edit' : 'New' ?></li>
        </ol></nav>
      </div>
    </div>

    <form method="POST">
      <div class="row g-4">
        <!-- Left Column -->
        <div class="col-lg-8">

          <!-- Platform Select -->
          <?php if (!$isEdit): ?>
          <div class="crm-card mb-4">
            <div class="crm-card-header"><h2 class="crm-card-title">Select Advertising Platform</h2></div>
            <div class="crm-card-body">
              <div class="row g-3" id="platformGrid">
                <?php foreach($platforms as $pl):
                  $pi = $platformIcons[$pl['slug']] ?? $platformIcons['other'];
                ?>
                <div class="col-6 col-md-4 col-lg-3">
                  <label class="platform-option-card d-block" onclick="selectPlatform(<?= $pl['id'] ?>,'<?= e($pl['slug']) ?>')">
                    <input type="radio" name="platform_id" value="<?= $pl['id'] ?>" required>
                    <div style="font-size:2rem;color:<?= $pi['color'] ?>"><i class="bi <?= $pi['icon'] ?>"></i></div>
                    <div style="font-size:11px;font-weight:700;margin-top:6px;color:#374151"><?= e($pl['name']) ?></div>
                  </label>
                </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
          <?php else: ?>
          <input type="hidden" name="platform_id" value="<?= $campaign['platform_id'] ?>">
          <?php endif; ?>

          <!-- Campaign Info -->
          <div class="crm-card mb-4">
            <div class="crm-card-header"><h2 class="crm-card-title"><i class="bi bi-info-circle me-2 text-primary"></i>Campaign Details</h2></div>
            <div class="crm-card-body">
              <div class="row g-3">
                <div class="col-12">
                  <label class="form-label fw-semibold">Campaign Name <span class="text-danger">*</span></label>
                  <input type="text" name="name" class="form-control" required placeholder="e.g. Brand Awareness — Q4 2026"
                         value="<?= e($campaign['name'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold">Objective</label>
                  <select name="objective" class="form-select">
                    <option value="">Select Objective</option>
                    <?php foreach($campaignObjectives as $obj): ?>
                    <option value="<?= $obj ?>" <?= ($campaign['objective'] ?? '') === $obj ? 'selected' : '' ?>><?= $obj ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold">Status</label>
                  <select name="status" class="form-select">
                    <?php foreach($campaignStatuses as $s): ?>
                    <option value="<?= $s ?>" <?= ($campaign['status'] ?? 'draft') === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold">Start Date</label>
                  <input type="date" name="start_date" class="form-control" value="<?= e($campaign['start_date'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold">End Date</label>
                  <input type="date" name="end_date" class="form-control" value="<?= e($campaign['end_date'] ?? '') ?>">
                </div>
              </div>
            </div>
          </div>

          <!-- Targeting -->
          <div class="crm-card mb-4">
            <div class="crm-card-header"><h2 class="crm-card-title"><i class="bi bi-bullseye me-2 text-danger"></i>Targeting & Audience</h2></div>
            <div class="crm-card-body">
              <div class="row g-3">
                <div class="col-12">
                  <label class="form-label fw-semibold">Target Audience Description</label>
                  <textarea name="target_audience" class="form-control" rows="3" placeholder="Describe your target audience: demographics, interests, behaviors..."><?= e($campaign['target_audience'] ?? '') ?></textarea>
                </div>
                <div class="col-12">
                  <label class="form-label fw-semibold">Target Locations</label>
                  <input type="text" name="target_locations" class="form-control" placeholder="e.g. Ahmedabad, Mumbai, Surat"
                         value="<?= e($campaign['target_locations'] ?? '') ?>">
                </div>
              </div>
            </div>
          </div>

          <!-- Notes -->
          <div class="crm-card">
            <div class="crm-card-header"><h2 class="crm-card-title"><i class="bi bi-journal-text me-2 text-secondary"></i>Notes</h2></div>
            <div class="crm-card-body">
              <textarea name="notes" class="form-control" rows="3" placeholder="Internal notes about this campaign..."><?= e($campaign['notes'] ?? '') ?></textarea>
            </div>
          </div>
        </div>

        <!-- Right Column -->
        <div class="col-lg-4">
          <div class="crm-card mb-4">
            <div class="crm-card-header"><h2 class="crm-card-title"><i class="bi bi-currency-rupee me-2 text-success"></i>Budget</h2></div>
            <div class="crm-card-body">
              <div class="row g-3">
                <div class="col-12">
                  <label class="form-label fw-semibold">Total Campaign Budget (₹)</label>
                  <input type="number" name="budget_total" class="form-control" min="0" step="100" placeholder="0.00"
                         value="<?= $campaign['budget_total'] ?? '' ?>">
                </div>
                <div class="col-12">
                  <label class="form-label fw-semibold">Daily Budget (₹)</label>
                  <input type="number" name="budget_daily" class="form-control" min="0" step="10" placeholder="0.00"
                         value="<?= $campaign['budget_daily'] ?? '' ?>">
                </div>
              </div>
            </div>
          </div>

          <div class="crm-card">
            <div class="crm-card-body">
              <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i><?= $isEdit ? 'Update Campaign' : 'Create Campaign' ?></button>
                <a href="campaigns.php" class="btn btn-outline-secondary">Cancel</a>
              </div>
              <?php if($isEdit): ?>
              <hr>
              <div class="text-muted small text-center">Campaign Code: <strong><?= e($campaign['campaign_code']) ?></strong></div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/main.js?v=<?= time() ?>"></script>
<script>
function selectPlatform(id, slug) {
  document.querySelectorAll('.platform-option-card').forEach(c => c.classList.remove('selected'));
  const lbl = document.querySelector(`input[value="${id}"]`).closest('label');
  if (lbl) lbl.classList.add('selected');
}
document.getElementById('sidebarOverlay')?.addEventListener('click', closeSidebar);
</script>
</body></html>
