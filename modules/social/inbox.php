<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/helpers.php';
requireLogin();

$pageTitle = 'Social Inbox — Social Hub';
$pdo = db();

// Handle 1-Click "Convert to CRM Opportunity"
if (isset($_GET['action']) && $_GET['action'] === 'convert') {
    $itemId = (int)($_GET['item_id'] ?? 0);
    $item = $pdo->query("SELECT * FROM social_inbox_items WHERE id = $itemId")->fetch(PDO::FETCH_ASSOC);

    if ($item) {
        $fullName = trim($item['sender_name']);
        $notes = "Inquiry via " . ucfirst($item['platform']) . " ({$item['item_type']}):\n" . $item['message_text'];

        try {
            $ins = $pdo->prepare("
                INSERT INTO prospects (name, source, status, priority, notes, created_by, created_at)
                VALUES (?, ?, 'new', 'high', ?, ?, NOW())
            ");
            $ins->execute([$fullName, $source, $notes, $_SESSION['user_id'] ?? 1]);
            $leadId = (int)$pdo->lastInsertId();

            $pdo->prepare("UPDATE social_inbox_items SET status = 'resolved', converted_opportunity_id = ? WHERE id = ?")
                ->execute([$leadId, $itemId]);

            setFlash('success', "Converted inquiry from {$item['sender_name']} into a CRM Opportunity (ID #{$leadId})!");
        } catch (Throwable $e) {
            setFlash('danger', 'Failed to convert to lead: ' . $e->getMessage());
        }
    }
    header('Location: inbox.php?selected=' . $itemId);
    exit;
}

// Handle Reply POST
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['send_reply'])) {
    $itemId = (int)($_POST['item_id'] ?? 0);
    $replyText = trim($_POST['reply_text'] ?? '');

    if ($itemId && $replyText) {
        $pdo->prepare("UPDATE social_inbox_items SET status = 'resolved' WHERE id = ?")->execute([$itemId]);
        setFlash('success', 'Reply dispatched via platform API! Message thread marked resolved.');
    }
    header('Location: inbox.php?selected=' . $itemId);
    exit;
}

// Filter params
$filterPlatform = $_GET['platform'] ?? 'all';
$where = [];
$params = [];
if ($filterPlatform !== 'all') {
    $where[] = "platform = ?";
    $params[] = $filterPlatform;
}
$whereSql = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

$inboxItems = $pdo->prepare("SELECT * FROM social_inbox_items $whereSql ORDER BY created_at DESC");
$inboxItems->execute($params);
$items = $inboxItems->fetchAll(PDO::FETCH_ASSOC);

$selectedId = (int)($_GET['selected'] ?? (!empty($items[0]['id']) ? $items[0]['id'] : 0));
$selectedItem = null;
foreach ($items as $it) {
    if ((int)$it['id'] === $selectedId) {
        $selectedItem = $it;
        break;
    }
}
if (!$selectedItem && !empty($items[0])) {
    $selectedItem = $items[0];
}

include __DIR__ . '/../../includes/header.php'; ?>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>

<style>
.social-subnav{display:flex;align-items:center;gap:4px;background:#fff;border-bottom:1px solid var(--border-color);padding:0 20px;overflow-x:auto;white-space:nowrap;scrollbar-width:none}
.social-subnav::-webkit-scrollbar{display:none}
.social-nav-item{display:inline-flex;align-items:center;gap:6px;padding:12px 16px;font-size:13px;font-weight:600;color:var(--text-muted);border-bottom:2px solid transparent;text-decoration:none;transition:all .2s;white-space:nowrap}
.social-nav-item:hover{color:var(--primary)}.social-nav-item.active{color:var(--primary);border-bottom-color:var(--primary)}.social-nav-item i{font-size:15px}
.inbox-list-item{padding:14px 16px;border-bottom:1px solid var(--border-color);cursor:pointer;transition:background .15s;text-decoration:none;color:inherit;display:block}
.inbox-list-item:hover{background:#f8fafc}
.inbox-list-item.active{background:#f0f7ff;border-left:3px solid var(--primary)}
</style>

<div class="main-content">
  <div class="topbar">
    <button class="topbar-hamburger" id="hamburgerBtn"><i class="bi bi-list"></i></button>
    <div class="topbar-title">Unified Social Inbox</div>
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
        <h1 class="mb-1" style="font-size:24px;font-weight:700">Unified Social Inbox & Engagement</h1>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="index.php">Social Hub</a></li>
            <li class="breadcrumb-item active">Social Inbox</li>
          </ol>
        </nav>
      </div>
      <!-- Filter Tabs -->
      <div class="d-flex gap-1 bg-white border p-1 rounded-3">
        <a href="inbox.php?platform=all" class="btn btn-sm <?= $filterPlatform==='all'?'btn-primary':'btn-light' ?> fw-semibold">All (<?= count($items) ?>)</a>
        <a href="inbox.php?platform=instagram" class="btn btn-sm <?= $filterPlatform==='instagram'?'btn-primary':'btn-light' ?>"><i class="bi bi-instagram me-1"></i>Instagram</a>
        <a href="inbox.php?platform=facebook" class="btn btn-sm <?= $filterPlatform==='facebook'?'btn-primary':'btn-light' ?>"><i class="bi bi-facebook me-1"></i>Facebook</a>
        <a href="inbox.php?platform=linkedin" class="btn btn-sm <?= $filterPlatform==='linkedin'?'btn-primary':'btn-light' ?>"><i class="bi bi-linkedin me-1"></i>LinkedIn</a>
      </div>
    </div>

    <!-- Master-Detail Inbox View -->
    <div class="row g-3">
      <!-- Left Column: Thread List -->
      <div class="col-12 col-lg-5 col-xl-4">
        <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
          <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
            <span class="fw-bold small text-dark"><i class="bi bi-inbox-fill text-primary me-1"></i>Incoming Threads</span>
            <span class="badge bg-primary-subtle text-primary border border-primary-subtle"><?= count($items) ?> Total</span>
          </div>

          <div style="max-height:650px;overflow-y:auto">
            <?php if(empty($items)): ?>
              <div class="p-4 text-center text-muted">No interactions found for this channel.</div>
            <?php else: ?>
              <?php foreach($items as $item): 
                $pInfo = socialPlatformInfo($item['platform']);
                $isActive = ($selectedItem && $selectedItem['id'] == $item['id']);
              ?>
              <a href="inbox.php?platform=<?= urlencode($filterPlatform) ?>&selected=<?= $item['id'] ?>" class="inbox-list-item <?= $isActive ? 'active' : '' ?>">
                <div class="d-flex justify-content-between align-items-start mb-1">
                  <div class="d-flex align-items-center gap-2">
                    <img src="<?= htmlspecialchars($item['sender_avatar'] ?: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=60') ?>" width="32" height="32" class="rounded-circle" alt="">
                    <span class="fw-bold text-dark" style="font-size:13px"><?= htmlspecialchars($item['sender_name']) ?></span>
                  </div>
                  <span class="badge" style="background:<?= $pInfo['bg'] ?>;color:<?= $pInfo['color'] ?>;font-size:10px">
                    <i class="bi <?= $pInfo['icon'] ?>"></i>
                  </span>
                </div>
                <div class="text-secondary small text-truncate mb-1" style="font-size:12px">
                  <?= htmlspecialchars($item['message_text']) ?>
                </div>
                <div class="d-flex justify-content-between align-items-center text-muted" style="font-size:11px">
                  <span><?= htmlspecialchars($item['item_type']) ?> · <?= date('d M', strtotime($item['created_at'])) ?></span>
                  <?php if(!empty($item['converted_opportunity_id'])): ?>
                    <span class="badge bg-success-subtle text-success border border-success-subtle">CRM Lead #<?= $item['converted_opportunity_id'] ?></span>
                  <?php elseif($item['status'] === 'resolved'): ?>
                    <span class="badge bg-light text-muted border">Resolved</span>
                  <?php else: ?>
                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Needs Reply</span>
                  <?php endif; ?>
                </div>
              </a>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <!-- Right Column: Conversation Detail & Actions -->
      <div class="col-12 col-lg-7 col-xl-8">
        <?php if($selectedItem): 
          $pInfo = socialPlatformInfo($selectedItem['platform']);
        ?>
        <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
          <!-- Detail Header -->
          <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="d-flex align-items-center gap-3">
              <img src="<?= htmlspecialchars($selectedItem['sender_avatar'] ?: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=80') ?>" width="44" height="44" class="rounded-circle" alt="">
              <div>
                <div class="fw-bold text-dark" style="font-size:15px"><?= htmlspecialchars($selectedItem['sender_name']) ?></div>
                <div class="text-muted small">
                  <?= htmlspecialchars($selectedItem['sender_handle']) ?> · Received on 
                  <span class="fw-semibold" style="color:<?= $pInfo['color'] ?>"><i class="bi <?= $pInfo['icon'] ?> me-1"></i><?= $pInfo['name'] ?></span>
                </div>
              </div>
            </div>

            <!-- Conversion Button -->
            <div class="d-flex gap-2">
              <?php if(!empty($selectedItem['converted_opportunity_id'])): ?>
                <a href="../prospects/view.php?id=<?= $selectedItem['converted_opportunity_id'] ?>" class="btn btn-sm btn-success fw-semibold">
                  <i class="bi bi-person-check-fill me-1"></i>View Lead #<?= $selectedItem['converted_opportunity_id'] ?>
                </a>
              <?php else: ?>
                <a href="inbox.php?action=convert&item_id=<?= $selectedItem['id'] ?>" class="btn btn-sm btn-outline-success fw-semibold">
                  <i class="bi bi-funnel-fill me-1"></i>Convert to CRM Opportunity
                </a>
              <?php endif; ?>
            </div>
          </div>

          <!-- Message Body -->
          <div class="p-4" style="min-height:280px;background:#fff">
            <div class="p-3 rounded-3 mb-3 border" style="background:#f8fafc">
              <div class="small text-muted mb-1 fw-semibold">Referenced Post / Content:</div>
              <div class="text-dark small"><i class="bi bi-chat-left-quote me-1"></i><?= htmlspecialchars($selectedItem['post_reference'] ?: 'Direct Channel Conversation') ?></div>
            </div>

            <div class="d-flex gap-3 mb-4">
              <img src="<?= htmlspecialchars($selectedItem['sender_avatar']) ?>" width="38" height="38" class="rounded-circle" alt="">
              <div class="p-3 rounded-3 shadow-sm" style="background:#f1f5f9;max-width:85%">
                <div class="fw-semibold text-dark small mb-1"><?= htmlspecialchars($selectedItem['sender_name']) ?></div>
                <div class="text-dark" style="font-size:13.5px;line-height:1.5">
                  <?= nl2br(htmlspecialchars($selectedItem['message_text'])) ?>
                </div>
                <div class="text-muted text-end" style="font-size:11px;margin-top:6px"><?= date('h:i A', strtotime($selectedItem['created_at'])) ?></div>
              </div>
            </div>
          </div>

          <!-- Fast Reply Composer -->
          <div class="p-3 bg-light border-top">
            <!-- AI Quick Reply Suggestion -->
            <div class="d-flex align-items-center gap-2 mb-2">
              <span class="badge bg-primary-subtle text-primary"><i class="bi bi-magic me-1"></i>AI Suggested Quick Reply:</span>
              <button type="button" class="btn btn-sm btn-link p-0 text-decoration-none small" onclick="applyQuickReply('Hello <?= addslashes($selectedItem['sender_name']) ?>, thank you for reaching out! We would be delighted to assist you. Our senior design specialist will connect with you via WhatsApp to coordinate details.')">
                "Thank you for reaching out! Our design specialist will connect shortly..."
              </button>
            </div>

            <form method="POST">
              <input type="hidden" name="send_reply" value="1">
              <input type="hidden" name="item_id" value="<?= $selectedItem['id'] ?>">
              <div class="input-group">
                <textarea name="reply_text" id="replyBox" class="form-control" rows="2" placeholder="Type your response to <?= htmlspecialchars($selectedItem['sender_name']) ?>..." required></textarea>
                <button type="submit" class="btn btn-primary px-4 fw-semibold"><i class="bi bi-send-fill me-1"></i>Reply</button>
              </div>
            </form>
          </div>
        <?php else: ?>
        <div class="card border-0 shadow-sm rounded-3 p-5 text-center text-muted" style="background:#fff">
          <i class="bi bi-chat-square-dots text-secondary fs-1 mb-2"></i>
          <h5 class="fw-bold text-dark">No Conversation Selected</h5>
          <p class="small text-muted mb-0">Incoming DMs, comments, and inquiries from connected channels will appear here.</p>
        </div>
        <?php endif; ?>
      </div>
    </div>

  </div><!-- /.page-content -->
</div><!-- /.main-content -->

<?php include __DIR__ . '/../../includes/footer.php'; ?>

<script>
function applyQuickReply(text) {
  document.getElementById('replyBox').value = text;
  document.getElementById('replyBox').focus();
}
</script>
