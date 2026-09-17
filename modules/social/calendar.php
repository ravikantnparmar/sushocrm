<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/helpers.php';
requireLogin();

$pageTitle = 'Content Calendar — Social Hub';
$pdo = db();

// Handle AJAX rescheduling
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['ajax_action'])) {
    header('Content-Type: application/json');
    if ($_POST['ajax_action'] === 'reschedule_post') {
        $postId = (int)($_POST['post_id'] ?? 0);
        $newDate = $_POST['new_date'] ?? '';
        if ($postId && $newDate) {
            $stmt = $pdo->prepare("UPDATE social_posts SET scheduled_at = ?, status = 'scheduled' WHERE id = ?");
            $stmt->execute([$newDate, $postId]);
            echo json_encode(['success' => true, 'message' => 'Post rescheduled successfully!']);
            exit;
        }
    }
    echo json_encode(['success' => false, 'message' => 'Invalid parameters.']);
    exit;
}

// Fetch posts
$posts = $pdo->query("SELECT * FROM social_posts ORDER BY COALESCE(scheduled_at, published_at, created_at) ASC")->fetchAll(PDO::FETCH_ASSOC);

// Also fetch active ad campaigns from marketing_campaigns for the unified view!
$campaigns = [];
try {
    $campaigns = $pdo->query("SELECT id, name, campaign_code, start_date, end_date, status, budget_total FROM marketing_campaigns WHERE deleted_at IS NULL ORDER BY start_date ASC")->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) {}

include __DIR__ . '/../../includes/header.php'; ?>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>

<style>
.social-subnav{display:flex;align-items:center;gap:4px;background:#fff;border-bottom:1px solid var(--border-color);padding:0 20px;overflow-x:auto;white-space:nowrap;scrollbar-width:none}
.social-subnav::-webkit-scrollbar{display:none}
.social-nav-item{display:inline-flex;align-items:center;gap:6px;padding:12px 16px;font-size:13px;font-weight:600;color:var(--text-muted);border-bottom:2px solid transparent;text-decoration:none;transition:all .2s;white-space:nowrap}
.social-nav-item:hover{color:var(--primary)}.social-nav-item.active{color:var(--primary);border-bottom-color:var(--primary)}.social-nav-item i{font-size:15px}
.calendar-grid{display:grid;grid-template-columns:repeat(7,1fr);gap:1px;background:#e2e8f0;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden}
.calendar-day-header{background:#f8fafc;padding:12px 8px;text-align:center;font-size:12px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.5px}
.calendar-cell{background:#fff;min-height:130px;padding:8px;position:relative;transition:background .15s}
.calendar-cell:hover{background:#fafafa}
.calendar-cell.is-today{background:#f0f7ff}
.calendar-cell.is-today .day-number{background:#4361ee;color:#fff;border-radius:50%;width:24px;height:24px;display:flex;align-items:center;justify-content:center}
.day-number{font-size:12px;font-weight:700;color:#475569;margin-bottom:6px;width:24px;height:24px;display:flex;align-items:center;justify-content:center}
.cal-event-pill{font-size:11px;font-weight:600;padding:4px 7px;border-radius:6px;margin-bottom:4px;cursor:pointer;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;display:flex;align-items:center;gap:4px;transition:all .15s;border:1px solid transparent}
.cal-event-pill:hover{transform:translateY(-1px);box-shadow:0 2px 5px rgba(0,0,0,.08)}
.cal-event-pill.facebook{background:#e7f3ff;color:#1877f2;border-color:#bfdbfe}
.cal-event-pill.instagram{background:#fdf0f5;color:#e1306c;border-color:#fbcfe8}
.cal-event-pill.linkedin{background:#e8f4fc;color:#0a66c2;border-color:#bae6fd}
.cal-event-pill.campaign{background:#ecfdf5;color:#059669;border-color:#a7f3d0}
</style>

<div class="main-content">
  <div class="topbar">
    <button class="topbar-hamburger" id="hamburgerBtn"><i class="bi bi-list"></i></button>
    <div class="topbar-title">Content Calendar</div>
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
        <h1 class="mb-1" style="font-size:24px;font-weight:700">Visual Multi-Channel Content Calendar</h1>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="index.php">Social Hub</a></li>
            <li class="breadcrumb-item active">Calendar Schedule</li>
          </ol>
        </nav>
      </div>
      <div class="d-flex gap-2">
        <a href="composer.php" class="btn btn-primary shadow-sm fw-semibold">
          <i class="bi bi-plus-lg me-1"></i>Schedule New Content
        </a>
      </div>
    </div>

    <!-- Calendar Month Header Bar -->
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3 p-3 bg-white border rounded-3 shadow-sm">
      <div class="d-flex align-items-center gap-3">
        <div class="btn-group btn-group-sm">
          <button type="button" class="btn btn-outline-secondary"><i class="bi bi-chevron-left"></i></button>
          <button type="button" class="btn btn-outline-secondary px-3 fw-bold"><?= date('F Y') ?></button>
          <button type="button" class="btn btn-outline-secondary"><i class="bi bi-chevron-right"></i></button>
        </div>
        <button type="button" class="btn btn-sm btn-outline-primary fw-semibold">Today</button>
      </div>

      <!-- Filters & Legend -->
      <div class="d-flex align-items-center gap-3 flex-wrap small">
        <span class="d-flex align-items-center gap-1"><span class="badge bg-primary" style="width:10px;height:10px;padding:0;border-radius:50%"></span> Organic Facebook</span>
        <span class="d-flex align-items-center gap-1"><span class="badge" style="background:#e1306c;width:10px;height:10px;padding:0;border-radius:50%"></span> Organic Instagram</span>
        <span class="d-flex align-items-center gap-1"><span class="badge" style="background:#0a66c2;width:10px;height:10px;padding:0;border-radius:50%"></span> Organic LinkedIn</span>
        <span class="d-flex align-items-center gap-1"><span class="badge bg-success" style="width:10px;height:10px;padding:0;border-radius:50%"></span> Paid Ad Flight</span>
      </div>
    </div>

    <!-- 7-Day Week Grid -->
    <div class="calendar-grid mb-4">
      <div class="calendar-day-header">Sun</div>
      <div class="calendar-day-header">Mon</div>
      <div class="calendar-day-header">Tue</div>
      <div class="calendar-day-header">Wed</div>
      <div class="calendar-day-header">Thu</div>
      <div class="calendar-day-header">Fri</div>
      <div class="calendar-day-header">Sat</div>

      <?php
      // Build current calendar month days
      $year = (int)date('Y');
      $month = (int)date('m');
      $firstDayTimestamp = mktime(0, 0, 0, $month, 1, $year);
      $daysInMonth = (int)date('t', $firstDayTimestamp);
      $startDayOfWeek = (int)date('w', $firstDayTimestamp); // 0=Sun, 6=Sat

      // Empty lead days
      for ($i = 0; $i < $startDayOfWeek; $i++): ?>
        <div class="calendar-cell text-muted" style="background:#f8fafc"></div>
      <?php endfor;

      // Actual month days
      $today = (int)date('j');
      for ($d = 1; $d <= $daysInMonth; $d++):
        $isToday = ($d === $today);
        $dateStr = sprintf('%04d-%02d-%02d', $year, $month, $d);
      ?>
      <div class="calendar-cell <?= $isToday ? 'is-today' : '' ?>">
        <div class="d-flex justify-content-between align-items-center">
          <div class="day-number"><?= $d ?></div>
          <?php if($isToday): ?>
            <span class="badge bg-primary px-1" style="font-size:9px">Today</span>
          <?php endif; ?>
        </div>

        <div class="d-flex flex-column gap-1 mt-1">
          <?php
          // Render organic posts scheduled for this day
          foreach($posts as $p):
            $pDate = !empty($p['scheduled_at']) ? date('Y-m-d', strtotime($p['scheduled_at'])) : (!empty($p['published_at']) ? date('Y-m-d', strtotime($p['published_at'])) : '');
            if ($pDate === $dateStr):
          ?>
            <div class="cal-event-pill instagram" onclick="openPostModal('<?= addslashes($p['title']) ?>', '<?= addslashes($p['master_content']) ?>', '<?= addslashes($p['status']) ?>')">
              <i class="bi bi-instagram"></i>
              <span class="text-truncate"><?= htmlspecialchars($p['title']) ?></span>
            </div>
          <?php endif; endforeach; ?>

          <?php
          // Render paid campaign flights active on this day
          foreach($campaigns as $c):
            if (!empty($c['start_date']) && !empty($c['end_date'])):
              if ($dateStr >= $c['start_date'] && $dateStr <= $c['end_date']):
          ?>
            <div class="cal-event-pill campaign" title="Paid Campaign: <?= htmlspecialchars($c['name']) ?>">
              <i class="bi bi-megaphone-fill"></i>
              <span class="text-truncate"><?= htmlspecialchars($c['name']) ?></span>
            </div>
          <?php endif; endif; endforeach; ?>
        </div>
      </div>
      <?php endfor; ?>
    </div>

  </div><!-- /.page-content -->
</div><!-- /.main-content -->

<!-- Post Quick Preview Modal -->
<div class="modal fade" id="postModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg" style="border-radius:16px;overflow:hidden">
      <div class="modal-header px-4 py-3 bg-light border-bottom">
        <h5 class="modal-title fw-bold" id="modalPostTitle">Post Preview</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        <div class="mb-3">
          <span class="badge bg-primary px-2 py-1 mb-2" id="modalPostStatus">Scheduled</span>
          <p class="text-dark" id="modalPostContent" style="font-size:13.5px;line-height:1.6;white-space:pre-line"></p>
        </div>
        <div class="p-3 bg-light rounded-3 small">
          <div class="fw-semibold text-muted mb-1"><i class="bi bi-diagram-2 me-1"></i>Cross-Channel Destinations:</div>
          <div>Facebook Page · Instagram Business · LinkedIn Page · X Handle</div>
        </div>
      </div>
      <div class="modal-footer px-4 py-3 bg-light border-top">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <a href="composer.php" class="btn btn-primary"><i class="bi bi-pencil me-1"></i>Edit in Composer</a>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>

<script>
function openPostModal(title, content, status) {
  document.getElementById('modalPostTitle').innerText = title;
  document.getElementById('modalPostContent').innerText = content;
  document.getElementById('modalPostStatus').innerText = status.toUpperCase();
  const modal = new bootstrap.Modal(document.getElementById('postModal'));
  modal.show();
}
</script>
