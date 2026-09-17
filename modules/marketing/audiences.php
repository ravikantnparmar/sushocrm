<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/helpers.php';
requireLogin();
$pageTitle = 'Audience Manager — Marketing Intelligence';
$pdo = db();

$audiences = $pdo->query("SELECT a.*, p.name AS platform_name, p.slug, p.color FROM marketing_audiences a LEFT JOIN marketing_platforms p ON p.id=a.platform_id WHERE a.status='active' ORDER BY a.created_at DESC")->fetchAll();


$typeColors = ['saved'=>'primary','lookalike'=>'info','retargeting'=>'warning','custom'=>'success'];
$typeIcons  = ['saved'=>'bi-bookmark-fill','lookalike'=>'bi-people-fill','retargeting'=>'bi-arrow-repeat','custom'=>'bi-sliders'];

// Handle new audience POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aud_name'])) {
    $stmt = $pdo->prepare("INSERT INTO marketing_audiences (name,description,type,size_estimate,platform_id,created_by) VALUES (?,?,?,?,?,?)");
    $stmt->execute([
        sanitize($_POST['aud_name']),
        sanitize($_POST['aud_desc']),
        sanitize($_POST['aud_type']),
        (int)($_POST['size_estimate']??0),
        (int)($_POST['platform_id']??0)?:null,
        $_SESSION['user_id'] ?? null,
    ]);
    setFlash('success','Audience segment created.');
    header('Location: audiences.php'); exit;
}
$platforms = $pdo->query("SELECT * FROM marketing_platforms WHERE is_active=1 ORDER BY sort_order")->fetchAll();

include __DIR__ . '/../../includes/header.php'; ?>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>
<style>
.mkt-subnav{display:flex;align-items:center;gap:4px;background:#fff;border-bottom:1px solid var(--border-color);padding:0 20px;overflow-x:auto;white-space:nowrap;scrollbar-width:none}
.mkt-subnav::-webkit-scrollbar{display:none}
.mkt-nav-item{display:inline-flex;align-items:center;gap:6px;padding:10px 14px;font-size:12.5px;font-weight:600;color:var(--text-muted);border-bottom:2px solid transparent;text-decoration:none;transition:all .2s;white-space:nowrap}
.mkt-nav-item:hover{color:var(--primary)}.mkt-nav-item.active{color:var(--primary);border-bottom-color:var(--primary)}.mkt-nav-item i{font-size:14px}
.aud-card{background:#fff;border:1px solid var(--border-color);border-radius:12px;padding:18px;transition:all .25s;position:relative;overflow:hidden}
.aud-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:var(--aud-color,#4361ee)}
.aud-card:hover{transform:translateY(-2px);box-shadow:0 8px 20px rgba(0,0,0,.06)}
</style>
<div class="main-content">
  <div class="topbar">
    <button class="topbar-hamburger" id="hamburgerBtn"><i class="bi bi-list"></i></button>
    <div class="topbar-title">Audience Manager</div>
  </div>
  <?= mktSubNav() ?>
  <div class="page-content">
    <?= flashHtml() ?>
    <div class="page-header">
      <div class="page-header-left">
        <h1>Audience Manager</h1>
        <nav aria-label="breadcrumb"><ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Marketing</a></li>
          <li class="breadcrumb-item active">Audiences</li>
        </ol></nav>
      </div>
      <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newAudienceModal">
        <i class="bi bi-plus-lg me-1"></i>New Audience Segment
      </button>
    </div>

    <!-- Type filters -->
    <div class="d-flex gap-2 mb-4 flex-wrap">
      <a href="audiences.php" class="btn btn-sm btn-primary">All (<?= count($audiences) ?>)</a>
      <a href="#" class="btn btn-sm btn-outline-secondary">Saved</a>
      <a href="#" class="btn btn-sm btn-outline-secondary">Lookalike</a>
      <a href="#" class="btn btn-sm btn-outline-secondary">Retargeting</a>
      <a href="#" class="btn btn-sm btn-outline-secondary">Custom</a>
    </div>

    <!-- Audience Cards Grid -->
    <div class="row g-3">
      <?php foreach($audiences as $a):
        $pi  = $platformIcons[$a['slug'] ?? 'other'] ?? $platformIcons['other'];
        $tc  = $typeColors[$a['type']] ?? 'secondary';
        $ti  = $typeIcons[$a['type']] ?? 'bi-people';
      ?>
      <div class="col-12 col-md-6 col-xl-4">
        <div class="aud-card" style="--aud-color:<?= $pi['color'] ?>">
          <div class="d-flex align-items-start justify-content-between mb-2">
            <span class="badge bg-<?= $tc ?>">
              <i class="bi <?= $ti ?> me-1"></i><?= ucfirst($a['type']) ?>
            </span>
            <?php if($a['platform_name']): ?>
            <span style="font-size:11px;font-weight:600;color:<?= $pi['color'] ?>">
              <i class="bi <?= $pi['icon'] ?> me-1"></i><?= e($a['platform_name']) ?>
            </span>
            <?php endif; ?>
          </div>
          <div class="fw-bold mb-1" style="font-size:14px"><?= e($a['name']) ?></div>
          <div class="text-muted" style="font-size:12px;line-height:1.4;margin-bottom:12px"><?= e($a['description']) ?></div>
          <div class="d-flex justify-content-between align-items-center">
            <div style="font-size:11px;color:#64748b">
              <i class="bi bi-people me-1"></i>
              Est. size: <strong><?= $a['size_estimate'] ? number_format((int)$a['size_estimate']) : 'Unknown' ?></strong>
            </div>
            <div style="font-size:11px;color:#94a3b8"><?= formatDate($a['created_at']) ?></div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
      <?php if(empty($audiences)): ?>
      <div class="col-12">
        <div class="card border-0 shadow-sm rounded-3 p-5 text-center text-muted">
          <i class="bi bi-people fs-1 text-secondary mb-2"></i>
          <h5 class="fw-bold text-dark">No Audience Segments Defined</h5>
          <p class="small text-muted mb-3">Create your first custom or lookalike audience segment to power targeted campaigns.</p>
          <div>
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#newAudienceModal">
              <i class="bi bi-plus-lg me-1"></i>New Audience Segment
            </button>
          </div>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>
</div>

<!-- New Audience Modal -->
<div class="modal fade" id="newAudienceModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content border-0 shadow" style="border-radius:12px;overflow:hidden">
      <div class="modal-header" style="background:linear-gradient(135deg,#4361ee,#7c3aed);color:#fff;border:none">
        <h5 class="modal-title fw-bold"><i class="bi bi-people-fill me-2"></i>Create Audience Segment</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form method="POST">
        <div class="modal-body p-4">
          <div class="row g-3">
            <div class="col-12"><label class="form-label fw-semibold">Audience Name <span class="text-danger">*</span></label>
              <input type="text" name="aud_name" class="form-control" required placeholder="e.g. Interior Design Enthusiasts"></div>
            <div class="col-md-6"><label class="form-label fw-semibold">Type</label>
              <select name="aud_type" class="form-select">
                <option value="saved">Saved Audience</option>
                <option value="lookalike">Lookalike Audience</option>
                <option value="retargeting">Retargeting</option>
                <option value="custom">Custom Audience</option>
              </select></div>
            <div class="col-md-6"><label class="form-label fw-semibold">Platform</label>
              <select name="platform_id" class="form-select">
                <option value="">Any / Manual</option>
                <?php foreach($platforms as $pl): ?>
                <option value="<?= $pl['id'] ?>"><?= e($pl['name']) ?></option>
                <?php endforeach; ?>
              </select></div>
            <div class="col-md-6"><label class="form-label fw-semibold">Estimated Size</label>
              <input type="number" name="size_estimate" class="form-control" placeholder="e.g. 250000"></div>
            <div class="col-12"><label class="form-label fw-semibold">Description</label>
              <textarea name="aud_desc" class="form-control" rows="3" placeholder="Describe the audience targeting criteria..."></textarea></div>
          </div>
        </div>
        <div class="modal-footer border-0 bg-light">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Create Segment</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/main.js?v=<?= time() ?>"></script>
<script>document.getElementById('sidebarOverlay')?.addEventListener('click', closeSidebar);</script>
</body></html>
