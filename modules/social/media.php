<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/helpers.php';
requireLogin();

$pageTitle = 'Media & Brand Asset Library — Social Hub';
$pdo = db();

// Handle Add Asset
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['add_asset'])) {
    $fileName = trim($_POST['file_name'] ?? '');
    $fileUrl = trim($_POST['file_url'] ?? '');
    $category = trim($_POST['category'] ?? 'Portfolio');
    $tags = trim($_POST['tags'] ?? '');

    if ($fileName && $fileUrl) {
        $ins = $pdo->prepare("
            INSERT INTO social_media_library (file_name, file_url, file_type, category, tags, dimensions, file_size_kb)
            VALUES (?, ?, 'image', ?, ?, '1920x1080', 1450)
        ");
        $ins->execute([$fileName, $fileUrl, $category, $tags]);
        setFlash('success', 'Asset added to Brand Media Library!');
    }
    header('Location: media.php');
    exit;
}

$category = $_GET['category'] ?? 'all';
$where = ($category !== 'all') ? "WHERE category = " . $pdo->quote($category) : '';
$assets = $pdo->query("SELECT * FROM social_media_library $where ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/../../includes/header.php'; ?>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>

<style>
.social-subnav{display:flex;align-items:center;gap:4px;background:#fff;border-bottom:1px solid var(--border-color);padding:0 20px;overflow-x:auto;white-space:nowrap;scrollbar-width:none}
.social-subnav::-webkit-scrollbar{display:none}
.social-nav-item{display:inline-flex;align-items:center;gap:6px;padding:12px 16px;font-size:13px;font-weight:600;color:var(--text-muted);border-bottom:2px solid transparent;text-decoration:none;transition:all .2s;white-space:nowrap}
.social-nav-item:hover{color:var(--primary)}.social-nav-item.active{color:var(--primary);border-bottom-color:var(--primary)}.social-nav-item i{font-size:15px}
.media-card{background:#fff;border:1px solid var(--border-color);border-radius:12px;overflow:hidden;transition:all .2s}
.media-card:hover{box-shadow:0 8px 20px rgba(0,0,0,.08);transform:translateY(-2px)}
.media-thumb-box{height:180px;background:#000;overflow:hidden;position:relative}
.media-thumb-box img{width:100%;height:100%;object-fit:cover;transition:transform .3s}
.media-card:hover .media-thumb-box img{transform:scale(1.04)}
</style>

<div class="main-content">
  <div class="topbar">
    <button class="topbar-hamburger" id="hamburgerBtn"><i class="bi bi-list"></i></button>
    <div class="topbar-title">Media & Brand Library</div>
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
        <h1 class="mb-1" style="font-size:24px;font-weight:700">Brand Asset & Media Library</h1>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="index.php">Social Hub</a></li>
            <li class="breadcrumb-item active">Media Library</li>
          </ol>
        </nav>
      </div>
      <button type="button" class="btn btn-primary fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#uploadAssetModal">
        <i class="bi bi-cloud-arrow-up-fill me-1"></i>Add Media Asset
      </button>
    </div>

    <!-- Category Filters -->
    <div class="d-flex gap-2 mb-4 flex-wrap">
      <a href="media.php?category=all" class="btn btn-sm <?= $category==='all'?'btn-primary':'btn-outline-secondary' ?> fw-semibold">All Assets (<?= count($assets) ?>)</a>
      <a href="media.php?category=Portfolio" class="btn btn-sm <?= $category==='Portfolio'?'btn-primary':'btn-outline-secondary' ?>">Residential Portfolio</a>
      <a href="media.php?category=Commercial" class="btn btn-sm <?= $category==='Commercial'?'btn-primary':'btn-outline-secondary' ?>">Commercial Fitouts</a>
      <a href="media.php?category=Branding" class="btn btn-sm <?= $category==='Branding'?'btn-primary':'btn-outline-secondary' ?>">Brand Logos & Watermarks</a>
    </div>

    <!-- Asset Cards Grid -->
    <div class="row g-3">
      <?php foreach($assets as $asset): ?>
      <div class="col-12 col-sm-6 col-md-4 col-xl-3">
        <div class="media-card">
          <div class="media-thumb-box">
            <img src="<?= htmlspecialchars($asset['file_url']) ?>" alt="">
            <span class="badge bg-dark position-absolute top-0 end-0 m-2 bg-opacity-75" style="font-size:10px"><?= htmlspecialchars($asset['category']) ?></span>
          </div>
          <div class="p-3">
            <div class="fw-bold text-dark text-truncate mb-1" style="font-size:13.5px"><?= htmlspecialchars($asset['file_name']) ?></div>
            <div class="text-muted small mb-3 d-flex justify-content-between" style="font-size:11px">
              <span><?= htmlspecialchars($asset['dimensions'] ?: '1920x1080') ?></span>
              <span><?= round($asset['file_size_kb'] / 1024, 2) ?> MB</span>
            </div>
            <div class="d-flex gap-2">
              <a href="composer.php?media_url=<?= urlencode($asset['file_url']) ?>" class="btn btn-sm btn-primary w-100 fw-semibold">
                <i class="bi bi-pencil-square me-1"></i>Use in Post
              </a>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
      <?php if(empty($assets)): ?>
      <div class="col-12">
        <div class="card border-0 shadow-sm rounded-3 p-5 text-center text-muted" style="background:#fff">
          <i class="bi bi-images text-secondary fs-1 mb-2"></i>
          <h5 class="fw-bold text-dark">Media Library is Empty</h5>
          <p class="small text-muted mb-3">Upload your architectural photos, project handovers, and brand graphics.</p>
          <div>
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#uploadAssetModal">
              <i class="bi bi-cloud-arrow-up me-1"></i>Add Media Asset
            </button>
          </div>
        </div>
      </div>
      <?php endif; ?>
    </div>

  </div><!-- /.page-content -->
</div><!-- /.main-content -->

<!-- Upload Asset Modal -->
<div class="modal fade" id="uploadAssetModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg" style="border-radius:16px;overflow:hidden">
      <form method="POST">
        <input type="hidden" name="add_asset" value="1">
        <div class="modal-header px-4 py-3 bg-light border-bottom">
          <h5 class="modal-title fw-bold"><i class="bi bi-cloud-arrow-up-fill text-primary me-2"></i>Add Media Asset</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body p-4">
          <div class="mb-3">
            <label class="form-label fw-semibold small">Asset Name <span class="text-danger">*</span></label>
            <input type="text" name="file_name" class="form-control" placeholder="e.g. Indiranagar Duplex Master Lounge.jpg" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Image / Video URL <span class="text-danger">*</span></label>
            <input type="url" name="file_url" class="form-control" placeholder="https://..." required>
          </div>
          <div class="row g-2 mb-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Category</label>
              <select name="category" class="form-select">
                <option value="Portfolio">Residential Portfolio</option>
                <option value="Commercial">Commercial Fitouts</option>
                <option value="Branding">Brand Assets & Logos</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Tags</label>
              <input type="text" name="tags" class="form-control" placeholder="villa, marble, modern">
            </div>
          </div>
        </div>
        <div class="modal-footer px-4 py-3 bg-light border-top">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary fw-semibold px-4">Save Asset</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
