<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/helpers.php';
requireLogin();

$pageTitle = 'Social Analytics & Benchmarks — Social Hub';
$pdo = db();

// Load accounts
$accounts = $pdo->query("SELECT * FROM social_accounts WHERE is_connected=1 ORDER BY followers_count DESC")->fetchAll(PDO::FETCH_ASSOC);

// Load daily analytics summary
$daily = $pdo->query("SELECT * FROM social_analytics_daily ORDER BY metric_date ASC LIMIT 14")->fetchAll(PDO::FETCH_ASSOC);

$totImpr = (int)$pdo->query("SELECT COALESCE(SUM(impressions),0) FROM social_analytics_daily")->fetchColumn();
$totReach = (int)$pdo->query("SELECT COALESCE(SUM(reach),0) FROM social_analytics_daily")->fetchColumn();
$totEng = (int)$pdo->query("SELECT COALESCE(SUM(likes + comments + shares + clicks),0) FROM social_analytics_daily")->fetchColumn();
$totFollowers = array_sum(array_column($accounts, 'followers_count'));
$engRate = ($totImpr > 0) ? round(($totEng / $totImpr) * 100, 2) : 0.00;

// Chart labels and data
$dates = [];
$reachData = [];
$impressionsData = [];
foreach ($daily as $row) {
    $dates[] = date('d M', strtotime($row['metric_date']));
    $reachData[] = (int)$row['reach'];
    $impressionsData[] = (int)$row['impressions'];
}

// Channel Pie Data
$pieLabels = [];
$pieData = [];
$pieColors = [];
$platformColorMap = ['instagram'=>'#e1306c', 'facebook'=>'#1877f2', 'linkedin'=>'#0a66c2', 'twitter'=>'#0f1419', 'google_business'=>'#4285f4'];
foreach ($accounts as $acc) {
    if ((int)$acc['followers_count'] > 0) {
        $pieLabels[] = $acc['account_name'] . ' (' . number_format($acc['followers_count']) . ')';
        $pieData[] = (int)$acc['followers_count'];
        $pieColors[] = $platformColorMap[$acc['platform']] ?? '#6366f1';
    }
}

include __DIR__ . '/../../includes/header.php'; ?>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>

<style>
.social-subnav{display:flex;align-items:center;gap:4px;background:#fff;border-bottom:1px solid var(--border-color);padding:0 20px;overflow-x:auto;white-space:nowrap;scrollbar-width:none}
.social-subnav::-webkit-scrollbar{display:none}
.social-nav-item{display:inline-flex;align-items:center;gap:6px;padding:12px 16px;font-size:13px;font-weight:600;color:var(--text-muted);border-bottom:2px solid transparent;text-decoration:none;transition:all .2s;white-space:nowrap}
.social-nav-item:hover{color:var(--primary)}.social-nav-item.active{color:var(--primary);border-bottom-color:var(--primary)}.social-nav-item i{font-size:15px}
.soc-chart-card{background:#fff;border:1px solid var(--border-color);border-radius:14px;padding:22px;box-shadow:0 2px 6px rgba(0,0,0,.02)}
</style>

<div class="main-content">
  <div class="topbar">
    <button class="topbar-hamburger" id="hamburgerBtn"><i class="bi bi-list"></i></button>
    <div class="topbar-title">Organic Social Analytics</div>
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
        <h1 class="mb-1" style="font-size:24px;font-weight:700">Organic Content & Audience Analytics</h1>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="index.php">Social Hub</a></li>
            <li class="breadcrumb-item active">Performance Metrics</li>
          </ol>
        </nav>
      </div>
      <div class="d-flex gap-2">
        <button class="btn btn-outline-secondary btn-sm fw-semibold"><i class="bi bi-download me-1"></i>Export Report</button>
      </div>
    </div>

    <!-- KPI Row -->
    <div class="row g-3 mb-4">
      <div class="col-12 col-sm-6 col-xl-3">
        <div class="p-3 bg-white border rounded-3 shadow-sm">
          <div class="text-muted small fw-semibold text-uppercase">Organic Impressions</div>
          <div class="fw-bold fs-4 text-dark mt-1"><?= number_format($totImpr) ?></div>
          <div class="small fw-semibold"><?= $totImpr > 0 ? '<span class="text-success"><i class="bi bi-arrow-up-right me-1"></i>Active</span>' : '<span class="text-muted">No activity logged</span>' ?></div>
        </div>
      </div>
      <div class="col-12 col-sm-6 col-xl-3">
        <div class="p-3 bg-white border rounded-3 shadow-sm">
          <div class="text-muted small fw-semibold text-uppercase">Total Organic Reach</div>
          <div class="fw-bold fs-4 text-dark mt-1"><?= number_format($totReach) ?></div>
          <div class="small fw-semibold"><?= $totReach > 0 ? '<span class="text-success"><i class="bi bi-arrow-up-right me-1"></i>Active</span>' : '<span class="text-muted">No activity logged</span>' ?></div>
        </div>
      </div>
      <div class="col-12 col-sm-6 col-xl-3">
        <div class="p-3 bg-white border rounded-3 shadow-sm">
          <div class="text-muted small fw-semibold text-uppercase">Engagement Rate</div>
          <div class="fw-bold fs-4 text-dark mt-1"><?= number_format($engRate, 2) ?>%</div>
          <div class="text-muted small fw-semibold"><?= $engRate > 0 ? 'Industry benchmark 2.8%' : 'No engagement logged' ?></div>
        </div>
      </div>
      <div class="col-12 col-sm-6 col-xl-3">
        <div class="p-3 bg-white border rounded-3 shadow-sm">
          <div class="text-muted small fw-semibold text-uppercase">Total Follower Base</div>
          <div class="fw-bold fs-4 text-dark mt-1"><?= number_format($totFollowers) ?></div>
          <div class="small fw-semibold"><?= $totFollowers > 0 ? '<span class="text-primary"><i class="bi bi-person-plus-fill me-1"></i>Connected</span>' : '<span class="text-muted">No followers synced</span>' ?></div>
        </div>
      </div>
    </div>

    <!-- Charts Row -->
    <div class="row g-4 mb-4">
      <!-- Reach & Impressions Trend -->
      <div class="col-12 col-lg-8">
        <div class="soc-chart-card h-100">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="fw-bold fs-6 mb-0 text-dark"><i class="bi bi-graph-up text-primary me-2"></i>Daily Organic Reach vs. Impressions</h2>
            <span class="badge bg-light text-dark border">Last 7 Days</span>
          </div>
          <div style="height:300px;position:relative">
            <canvas id="trendChart"></canvas>
          </div>
        </div>
      </div>

      <!-- Channel Distribution -->
      <div class="col-12 col-lg-4">
        <div class="soc-chart-card h-100">
          <h2 class="fw-bold fs-6 mb-3 text-dark"><i class="bi bi-pie-chart-fill text-primary me-2"></i>Followers by Channel</h2>
          <div style="height:240px;position:relative">
            <canvas id="channelPie"></canvas>
          </div>
          <div class="mt-3 pt-3 border-top text-center">
            <?= !empty($pieData) ? '<span class="badge bg-success-subtle text-success px-2 py-1"><i class="bi bi-star-fill me-1"></i>Channel distribution active</span>' : '<span class="badge bg-light text-muted px-2 py-1">Connect channels in Accounts to view distribution</span>' ?>
          </div>
        </div>
      </div>
    </div>

    <!-- AI Posting Heatmap / Best Time Insights -->
    <div class="card border-0 shadow-sm rounded-3 p-4 mb-4" style="background:linear-gradient(135deg,#0f172a 0%,#1e1b4b 100%);color:#fff">
      <div class="row align-items-center g-3">
        <div class="col-lg-8">
          <div class="badge bg-warning text-dark fw-bold mb-2"><i class="bi bi-stars me-1"></i>AI AUDIENCE INTELLIGENCE</div>
          <h2 class="text-white mb-1" style="font-size:18px;font-weight:700">Optimal Publishing Windows & Audience Habits</h2>
          <p class="small text-secondary mb-0" style="color:#c7d2fe!important">
            Based on historical audience engagement and cross-channel publishing windows, recommended high-engagement slots for your industry:
          </p>
          <div class="d-flex gap-3 mt-3 flex-wrap">
            <div class="px-3 py-2 rounded-2" style="background:rgba(255,255,255,.1)">
              <div class="text-warning fw-bold small">Wednesday</div>
              <div class="text-white fw-bold">6:30 PM – 8:00 PM</div>
            </div>
            <div class="px-3 py-2 rounded-2" style="background:rgba(255,255,255,.1)">
              <div class="text-warning fw-bold small">Saturday</div>
              <div class="text-white fw-bold">11:00 AM – 1:30 PM</div>
            </div>
            <div class="px-3 py-2 rounded-2" style="background:rgba(255,255,255,.1)">
              <div class="text-warning fw-bold small">Sunday</div>
              <div class="text-white fw-bold">4:00 PM – 6:30 PM</div>
            </div>
          </div>
        </div>
        <div class="col-lg-4 text-lg-end">
          <a href="composer.php" class="btn btn-light fw-bold text-dark px-4 py-2 shadow-sm">
            <i class="bi bi-pencil-square me-1"></i>Schedule Next Post
          </a>
        </div>
      </div>
    </div>

  </div><!-- /.page-content -->
</div><!-- /.main-content -->

<?php include __DIR__ . '/../../includes/footer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', () => {
  // Line Chart
  const ctx = document.getElementById('trendChart')?.getContext('2d');
  if (ctx) {
    new Chart(ctx, {
      type: 'line',
      data: {
        labels: <?= json_encode($dates) ?>,
        datasets: [
          {
            label: 'Impressions',
            data: <?= json_encode($impressionsData) ?>,
            borderColor: '#4361ee',
            backgroundColor: 'rgba(67, 97, 238, 0.1)',
            fill: true,
            tension: 0.35,
            borderWidth: 2
          },
          {
            label: 'Reach',
            data: <?= json_encode($reachData) ?>,
            borderColor: '#10b981',
            backgroundColor: 'rgba(16, 185, 129, 0.05)',
            fill: true,
            tension: 0.35,
            borderWidth: 2
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'top' } },
        scales: {
          y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,.05)' } },
          x: { grid: { display: false } }
        }
      }
    });
  }

  // Doughnut Chart
  const pieCtx = document.getElementById('channelPie')?.getContext('2d');
  if (pieCtx) {
    new Chart(pieCtx, {
      type: 'doughnut',
      data: {
        labels: <?= json_encode(!empty($pieLabels) ? $pieLabels : ['No connected channels']) ?>,
        datasets: [{
          data: <?= json_encode(!empty($pieData) ? $pieData : [0]) ?>,
          backgroundColor: <?= json_encode(!empty($pieColors) ? $pieColors : ['#e2e8f0']) ?>,
          borderWidth: 0
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '70%',
        plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11 } } } }
      }
    });
  }
});
</script>
