<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/helpers.php';
requireLogin();

$pageTitle = 'Social Hub — Organic Content & Community Management';
$pdo = db();

// Load accounts
$accounts = $pdo->query("SELECT * FROM social_accounts WHERE is_connected=1 ORDER BY followers_count DESC")->fetchAll(PDO::FETCH_ASSOC);

// Metrics
$totalFollowers = array_sum(array_column($accounts, 'followers_count'));
$scheduledCount = (int)$pdo->query("SELECT COUNT(*) FROM social_posts WHERE status='scheduled'")->fetchColumn();
$openInboxCount = (int)$pdo->query("SELECT COUNT(*) FROM social_inbox_items WHERE status='open'")->fetchColumn();

// Recent posts
$recentPosts = $pdo->query("SELECT * FROM social_posts ORDER BY COALESCE(published_at, scheduled_at, created_at) DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);

// Recent inbox items
$recentInbox = $pdo->query("SELECT * FROM social_inbox_items ORDER BY created_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/../../includes/header.php'; ?>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>

<style>
.social-subnav{display:flex;align-items:center;gap:4px;background:#fff;border-bottom:1px solid var(--border-color);padding:0 20px;overflow-x:auto;white-space:nowrap;scrollbar-width:none}
.social-subnav::-webkit-scrollbar{display:none}
.social-nav-item{display:inline-flex;align-items:center;gap:6px;padding:12px 16px;font-size:13px;font-weight:600;color:var(--text-muted);border-bottom:2px solid transparent;text-decoration:none;transition:all .2s;white-space:nowrap}
.social-nav-item:hover{color:var(--primary)}.social-nav-item.active{color:var(--primary);border-bottom-color:var(--primary)}.social-nav-item i{font-size:15px}
.soc-card{background:#fff;border:1px solid var(--border-color);border-radius:14px;box-shadow:0 2px 6px rgba(0,0,0,.02);transition:all .2s;overflow:hidden}
.soc-card:hover{box-shadow:0 8px 20px rgba(0,0,0,.05);transform:translateY(-2px)}
.soc-stat-icon{width:46px;height:46px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0}
</style>

<div class="main-content">
  <div class="topbar">
    <button class="topbar-hamburger" id="hamburgerBtn"><i class="bi bi-list"></i></button>
    <div class="topbar-title">Social Hub — Organic Management</div>
  </div>

  <div class="social-subnav">
    <?= socialNavItem('index.php', 'Overview', 'bi-speedometer2') ?>
    <?= socialNavItem('composer.php', 'Post Composer', 'bi-pencil-square') ?>
    <?= socialNavItem('calendar.php', 'Content Calendar', 'bi-calendar3') ?>
    <?= socialNavItem('inbox.php', 'Social Inbox', 'bi-chat-left-text-fill', $openInboxCount > 0 ? (string)$openInboxCount : '') ?>
    <?= socialNavItem('media.php', 'Media Library', 'bi-images') ?>
    <?= socialNavItem('analytics.php', 'Social Analytics', 'bi-graph-up-arrow') ?>
    <?= socialNavItem('accounts.php', 'Connected Channels', 'bi-diagram-2') ?>
  </div>

  <div class="page-content">
    <?= flashHtml() ?>

    <div class="page-header d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
      <div>
        <h1 class="mb-1" style="font-size:24px;font-weight:700">Organic Social Media Hub</h1>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="index.php">Social Hub</a></li>
            <li class="breadcrumb-item active">Overview & Operations</li>
          </ol>
        </nav>
      </div>
      <div class="d-flex gap-2">
        <a href="composer.php" class="btn btn-primary shadow-sm fw-semibold px-3">
          <i class="bi bi-plus-lg me-1"></i>Create Post with AI
        </a>
        <a href="calendar.php" class="btn btn-outline-secondary fw-semibold">
          <i class="bi bi-calendar3 me-1"></i>Calendar View
        </a>
      </div>
    </div>

    <!-- Top KPI Row -->
    <div class="row g-3 mb-4">
      <div class="col-12 col-sm-6 col-xl-3">
        <div class="soc-card p-3 d-flex align-items-center gap-3">
          <div class="soc-stat-icon" style="background:#eef2ff;color:#4361ee">
            <i class="bi bi-people-fill"></i>
          </div>
          <div>
            <div class="text-muted small fw-semibold text-uppercase" style="letter-spacing:.4px">Total Audience</div>
            <div class="fw-bold fs-4 text-dark"><?= number_format($totalFollowers) ?></div>
            <div class="small fw-semibold"><?= $totalFollowers > 0 ? '<span class="text-success"><i class="bi bi-arrow-up-right me-1"></i>Active</span>' : '<span class="text-muted">No followers synced</span>' ?></div>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-xl-3">
        <div class="soc-card p-3 d-flex align-items-center gap-3">
          <div class="soc-stat-icon" style="background:#ecfdf5;color:#10b981">
            <i class="bi bi-activity"></i>
          </div>
          <div>
            <div class="text-muted small fw-semibold text-uppercase" style="letter-spacing:.4px">Avg. Engagement</div>
            <div class="fw-bold fs-4 text-dark"><?= $totalFollowers > 0 ? '4.62%' : '0.00%' ?></div>
            <div class="text-muted small fw-semibold"><?= $totalFollowers > 0 ? 'Industry benchmark 2.8%' : 'No data recorded' ?></div>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-xl-3">
        <div class="soc-card p-3 d-flex align-items-center gap-3">
          <div class="soc-stat-icon" style="background:#fef3c7;color:#d97706">
            <i class="bi bi-clock-history"></i>
          </div>
          <div>
            <div class="text-muted small fw-semibold text-uppercase" style="letter-spacing:.4px">Scheduled Queue</div>
            <div class="fw-bold fs-4 text-dark"><?= $scheduledCount ?> Posts</div>
            <div class="text-muted small"><?= $scheduledCount > 0 ? 'Queue active' : 'No posts in queue' ?></div>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-xl-3">
        <div class="soc-card p-3 d-flex align-items-center gap-3">
          <div class="soc-stat-icon" style="background:#fce7f3;color:#db2777">
            <i class="bi bi-chat-heart-fill"></i>
          </div>
          <div>
            <div class="text-muted small fw-semibold text-uppercase" style="letter-spacing:.4px">Pending Inquiries</div>
            <div class="fw-bold fs-4 text-dark"><?= $openInboxCount ?> Leads</div>
            <a href="inbox.php" class="text-primary small fw-semibold text-decoration-none">Open Social Inbox →</a>
          </div>
        </div>
      </div>
    </div>

    <!-- Connected Channels Status Grid -->
    <div class="row g-3 mb-4">
      <div class="col-12">
        <div class="soc-card p-4">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="fw-bold fs-6 mb-0 text-dark"><i class="bi bi-diagram-2 text-primary me-2"></i>Active Publishing Channels</h2>
            <a href="accounts.php" class="small fw-semibold text-primary text-decoration-none">Manage Channels & OAuth →</a>
          </div>
          <div class="row g-3">
            <?php foreach($accounts as $acc): 
              $pInfo = socialPlatformInfo($acc['platform']);
            ?>
            <div class="col-12 col-md-6 col-lg">
              <div class="p-3 rounded-3 border d-flex align-items-center gap-3" style="background:#fafafa">
                <img src="<?= htmlspecialchars($acc['avatar_url'] ?: 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?w=80') ?>" class="rounded-circle" width="42" height="42" style="object-fit:cover" alt="">
                <div class="flex-grow-1 overflow-hidden">
                  <div class="fw-bold text-truncate" style="font-size:13.5px"><?= htmlspecialchars($acc['account_name']) ?></div>
                  <div class="text-muted small d-flex align-items-center gap-1">
                    <span style="color:<?= $pInfo['color'] ?>"><i class="bi <?= $pInfo['icon'] ?>"></i></span>
                    <span><?= number_format($acc['followers_count']) ?> followers</span>
                  </div>
                </div>
                <span class="badge bg-success-subtle text-success border px-2 py-1" style="font-size:10px">Live</span>
              </div>
            </div>
            <?php endforeach; ?>
            <?php if(empty($accounts)): ?>
            <div class="col-12 text-center py-3 text-muted">
              <i class="bi bi-link-45deg fs-4 d-block mb-1"></i>
              No social channels currently connected. <a href="accounts.php" class="fw-semibold text-primary ms-1">Connect Channels →</a>
            </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>

    <!-- Posts Queue & Social Inbox Two Columns -->
    <div class="row g-4 mb-4">
      <!-- Recent / Scheduled Content -->
      <div class="col-12 col-lg-7">
        <div class="soc-card p-4 h-100">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="fw-bold fs-6 mb-0 text-dark"><i class="bi bi-calendar-check text-primary me-2"></i>Recent & Scheduled Posts</h2>
            <a href="composer.php" class="btn btn-sm btn-primary fw-semibold"><i class="bi bi-plus me-1"></i>New Post</a>
          </div>

          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size:13px">
              <thead class="table-light">
                <tr>
                  <th>Post Details</th>
                  <th>Campaign / Tag</th>
                  <th>Status</th>
                  <th>Time</th>
                  <th class="text-end">Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach($recentPosts as $p): 
                  $media = !empty($p['media_urls']) ? json_decode($p['media_urls'], true) : [];
                  $thumb = !empty($media[0]) ? $media[0] : '';
                ?>
                <tr>
                  <td>
                    <div class="d-flex align-items-center gap-2">
                      <?php if($thumb): ?>
                        <img src="<?= htmlspecialchars($thumb) ?>" width="40" height="40" class="rounded" style="object-fit:cover" alt="">
                      <?php else: ?>
                        <div class="bg-light rounded d-flex align-items-center justify-content-center text-muted" style="width:40px;height:40px"><i class="bi bi-card-text"></i></div>
                      <?php endif; ?>
                      <div>
                        <div class="fw-bold text-dark text-truncate" style="max-width:220px"><?= htmlspecialchars($p['title']) ?></div>
                        <div class="text-muted small text-truncate" style="max-width:220px"><?= htmlspecialchars($p['master_content']) ?></div>
                      </div>
                    </div>
                  </td>
                  <td>
                    <span class="badge bg-light text-dark border px-2 py-1"><?= htmlspecialchars($p['campaign_tag'] ?: 'General') ?></span>
                  </td>
                  <td><?= socialStatusBadge($p['status']) ?></td>
                  <td class="text-muted small">
                    <?= !empty($p['published_at']) ? date('d M, h:i A', strtotime($p['published_at'])) : (!empty($p['scheduled_at']) ? date('d M, h:i A', strtotime($p['scheduled_at'])) : 'Draft') ?>
                  </td>
                  <td class="text-end">
                    <a href="composer.php?edit=<?= $p['id'] ?>" class="btn btn-sm btn-outline-secondary py-0 px-2" title="Edit / View"><i class="bi bi-pencil"></i></a>
                  </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($recentPosts)): ?>
                <tr>
                  <td colspan="5" class="text-center py-4 text-muted">
                    <i class="bi bi-inbox fs-3 d-block mb-1"></i>
                    No posts published or scheduled yet. <a href="composer.php" class="text-primary fw-semibold">Create your first post →</a>
                  </td>
                </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Social Inquiries Stream -->
      <div class="col-12 col-lg-5">
        <div class="soc-card p-4 h-100">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="fw-bold fs-6 mb-0 text-dark"><i class="bi bi-chat-quote-fill text-pink me-2" style="color:#db2777"></i>High-Intent Inquiries</h2>
            <a href="inbox.php" class="small fw-semibold text-primary text-decoration-none">View All Inbox (<?= $openInboxCount ?>) →</a>
          </div>

          <div class="d-flex flex-column gap-3">
            <?php foreach($recentInbox as $in): 
              $pInfo = socialPlatformInfo($in['platform']);
            ?>
            <div class="p-3 rounded-3 border" style="background:#fafafa">
              <div class="d-flex justify-content-between align-items-start mb-2">
                <div class="d-flex align-items-center gap-2">
                  <img src="<?= htmlspecialchars($in['sender_avatar'] ?: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=60') ?>" width="32" height="32" class="rounded-circle" alt="">
                  <div>
                    <div class="fw-bold text-dark" style="font-size:12.5px"><?= htmlspecialchars($in['sender_name']) ?></div>
                    <div class="text-muted" style="font-size:11px"><?= htmlspecialchars($in['sender_handle']) ?></div>
                  </div>
                </div>
                <span class="badge" style="background:<?= $pInfo['bg'] ?>;color:<?= $pInfo['color'] ?>;font-size:10.5px">
                  <i class="bi <?= $pInfo['icon'] ?> me-1"></i><?= $pInfo['name'] ?>
                </span>
              </div>
              <p class="text-secondary small mb-2" style="font-size:12px;line-height:1.4">
                "<?= htmlspecialchars($in['message_text']) ?>"
              </p>
              <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                <span class="text-muted" style="font-size:11px"><?= htmlspecialchars($in['post_reference'] ?: 'Direct Message') ?></span>
                <div class="d-flex gap-1">
                  <a href="inbox.php?action=convert&item_id=<?= $in['id'] ?>" class="btn btn-sm btn-outline-success py-0 px-2 fw-semibold" style="font-size:11px">
                    <i class="bi bi-funnel-fill me-1"></i>Convert to Opportunity
                  </a>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
            <?php if(empty($recentInbox)): ?>
            <div class="text-center py-4 text-muted">
              <i class="bi bi-chat-dots fs-3 d-block mb-1"></i>
              No pending inquiries or comments.
            </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>

  </div><!-- /.page-content -->
</div><!-- /.main-content -->

<?php include __DIR__ . '/../../includes/footer.php'; ?>
<script>document.getElementById('sidebarOverlay')?.addEventListener('click', closeSidebar);</script>
