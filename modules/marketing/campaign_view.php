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
if (!$id) { header('Location: campaigns.php'); exit; }

$s = $pdo->prepare("SELECT c.*, p.name AS platform_name, p.slug AS platform_slug, p.color AS platform_color FROM marketing_campaigns c JOIN marketing_platforms p ON p.id=c.platform_id WHERE c.id=? AND c.deleted_at IS NULL");
$s->execute([$id]);
$campaign = $s->fetch();

if (!$campaign) {
    setFlash('warning', 'Campaign not found or has been removed.');
    header('Location: campaigns.php');
    exit;
}

$pageTitle = e($campaign['name']) . ' — Marketing Intelligence';

// Metrics last 30 days by day
$dm = $pdo->prepare("SELECT metric_date, SUM(spend) AS spend, SUM(impressions) AS impressions, SUM(clicks) AS clicks, SUM(leads) AS leads, SUM(conversion_value) AS revenue FROM marketing_metrics WHERE campaign_id=? AND metric_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY) GROUP BY metric_date ORDER BY metric_date ASC");
$dm->execute([$id]);
$dailyMetrics = $dm->fetchAll();

// Totals
$tt = $pdo->prepare("SELECT COALESCE(SUM(spend),0) AS spend, COALESCE(SUM(impressions),0) AS impressions, COALESCE(SUM(clicks),0) AS clicks, COALESCE(SUM(leads),0) AS leads, COALESCE(SUM(conversion_value),0) AS revenue, COALESCE(SUM(conversions),0) AS conversions FROM marketing_metrics WHERE campaign_id=?");
$tt->execute([$id]);
$totals = $tt->fetch();

// Ad sets
$sq = $pdo->prepare("SELECT a.*, (SELECT COALESCE(SUM(m2.spend),0) FROM marketing_metrics m2 WHERE m2.adset_id=a.id) AS spend FROM marketing_adsets a WHERE a.campaign_id=? ORDER BY a.id DESC");
$sq->execute([$id]);
$adsets = $sq->fetchAll();

// Demo metrics if no real data exists


$chartDates   = json_encode(array_column($dailyMetrics,'metric_date'));
$chartSpend   = json_encode(array_map(fn($r)=>(float)$r['spend'], $dailyMetrics));
$chartClicks  = json_encode(array_map(fn($r)=>(int)$r['clicks'], $dailyMetrics));
$chartLeads   = json_encode(array_map(fn($r)=>(int)$r['leads'], $dailyMetrics));
$chartRevenue = json_encode(array_map(fn($r)=>(float)$r['revenue'], $dailyMetrics));

$pi   = $platformIcons[$campaign['platform_slug']] ?? $platformIcons['other'];
$roas = mktROAS((float)$totals['revenue'],(float)$totals['spend']);
$ctr  = mktCTR((int)$totals['clicks'],(int)$totals['impressions']);
$cpl  = mktCPL((float)$totals['spend'],(int)$totals['leads']);
$sc   = $campaignStatusColors[$campaign['status']] ?? 'secondary';
$pct_spent = $campaign['budget_total'] > 0 ? round(($totals['spend']/$campaign['budget_total'])*100,1) : 0;

include __DIR__ . '/../../includes/header.php'; ?>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>

<style>
.mkt-subnav{display:flex;align-items:center;gap:4px;background:#fff;border-bottom:1px solid var(--border-color);padding:0 20px;overflow-x:auto;white-space:nowrap;scrollbar-width:none}
.mkt-subnav::-webkit-scrollbar{display:none}
.mkt-nav-item{display:inline-flex;align-items:center;gap:6px;padding:10px 14px;font-size:12.5px;font-weight:600;color:var(--text-muted);border-bottom:2px solid transparent;text-decoration:none;transition:all .2s;white-space:nowrap}
.mkt-nav-item:hover{color:var(--primary)}.mkt-nav-item.active{color:var(--primary);border-bottom-color:var(--primary)}.mkt-nav-item i{font-size:14px}
.camp-kpi{background:#fff;border:1px solid var(--border-color);border-radius:10px;padding:14px 16px;text-align:center}
.camp-kpi-val{font-size:20px;font-weight:800;color:#0f172a}
.camp-kpi-lbl{font-size:10px;text-transform:uppercase;letter-spacing:.5px;color:#64748b;font-weight:600}
.metric-tab{display:inline-flex;gap:4px;background:#f1f5f9;border-radius:8px;padding:4px}
.metric-tab button{border:none;background:none;padding:5px 12px;border-radius:6px;font-size:12px;font-weight:600;cursor:pointer;color:#64748b;transition:all .2s}
.metric-tab button.active{background:#fff;color:#0f172a;box-shadow:0 1px 4px rgba(0,0,0,.1)}
</style>

<div class="main-content">
  <div class="topbar">
    <button class="topbar-hamburger" id="hamburgerBtn"><i class="bi bi-list"></i></button>
    <div class="topbar-title"><?= e($campaign['name']) ?></div>
    <div class="topbar-right d-flex gap-2">
      <a href="campaign_studio.php?id=<?= $id ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil me-1"></i>Edit in Studio</a>
      <a href="campaigns.php" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
    </div>
  </div>

  <?= mktSubNav() ?>

  <div class="page-content">

    <!-- Campaign Header Card -->
    <div class="crm-card mb-4">
      <div class="crm-card-body">
        <div class="d-flex align-items-start gap-4 flex-wrap">
          <div style="width:52px;height:52px;border-radius:12px;background:<?= $pi['bg'] ?>;color:<?= $pi['color'] ?>;display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0">
            <i class="bi <?= $pi['icon'] ?>"></i>
          </div>
          <div class="flex-grow-1">
            <div class="d-flex align-items-center gap-2 mb-1">
              <h2 class="mb-0 fw-bold"><?= e($campaign['name']) ?></h2>
              <span class="badge bg-<?= $sc ?>"><?= ucfirst($campaign['status']) ?></span>
            </div>
            <div class="d-flex gap-3 flex-wrap" style="font-size:12px;color:#64748b">
              <span><i class="bi <?= $pi['icon'] ?> me-1" style="color:<?= $pi['color'] ?>"></i><?= e($campaign['platform_name']) ?></span>
              <span><i class="bi bi-tag me-1"></i><?= e($campaign['objective'] ?: 'No Objective') ?></span>
              <span><i class="bi bi-calendar me-1"></i><?= $campaign['start_date'] ? formatDate($campaign['start_date']) : 'No start' ?> — <?= $campaign['end_date'] ? formatDate($campaign['end_date']) : 'Ongoing' ?></span>
              <span><i class="bi bi-upc me-1"></i><?= e($campaign['campaign_code']) ?></span>
            </div>
            <!-- Budget progress -->
            <div class="mt-2">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <small class="text-muted">Budget Used: <?= formatCurrency((float)$totals['spend']) ?> of <?= formatCurrency((float)$campaign['budget_total']) ?></small>
                <small class="fw-semibold"><?= $pct_spent ?>%</small>
              </div>
              <div class="progress" style="height:6px;border-radius:4px">
                <div class="progress-bar <?= $pct_spent > 90 ? 'bg-danger' : ($pct_spent > 70 ? 'bg-warning' : 'bg-success') ?>" style="width:<?= min($pct_spent,100) ?>%"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- KPI Row -->
    <div class="row g-3 mb-4">
      <?php $kpis = [
        ['label'=>'Total Spend','val'=>formatCurrency((float)$totals['spend']),'icon'=>'bi-currency-rupee','color'=>'#4361ee'],
        ['label'=>'Impressions','val'=>mktFormatNum((float)$totals['impressions']),'icon'=>'bi-eye','color'=>'#f59e0b'],
        ['label'=>'Clicks','val'=>mktFormatNum((float)$totals['clicks']),'icon'=>'bi-cursor','color'=>'#06b6d4'],
        ['label'=>'CTR','val'=>$ctr.'%','icon'=>'bi-percent','color'=>'#8b5cf6'],
        ['label'=>'Leads','val'=>number_format((int)$totals['leads']),'icon'=>'bi-person-plus','color'=>'#10b981'],
        ['label'=>'CPL','val'=>formatCurrency($cpl),'icon'=>'bi-tag','color'=>'#ef4444'],
        ['label'=>'Revenue','val'=>formatCurrency((float)$totals['revenue']),'icon'=>'bi-graph-up','color'=>'#10b981'],
        ['label'=>'ROAS','val'=>$roas.'x','icon'=>'bi-bar-chart','color'=>'#0a66c2'],
      ]; ?>
      <?php foreach($kpis as $k): ?>
      <div class="col-6 col-md-3 col-lg-3">
        <div class="camp-kpi">
          <div style="color:<?= $k['color'] ?>;font-size:18px;margin-bottom:4px"><i class="bi <?= $k['icon'] ?>"></i></div>
          <div class="camp-kpi-val"><?= $k['val'] ?></div>
          <div class="camp-kpi-lbl"><?= $k['label'] ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Charts -->
    <div class="row g-3 mb-4">
      <div class="col-12">
        <div class="crm-card">
          <div class="crm-card-header">
            <h2 class="crm-card-title"><i class="bi bi-graph-up-arrow text-primary me-2"></i>30-Day Performance Trend</h2>
            <div class="metric-tab">
              <button class="active" onclick="switchMetric('spend',this)">Spend</button>
              <button onclick="switchMetric('clicks',this)">Clicks</button>
              <button onclick="switchMetric('leads',this)">Leads</button>
              <button onclick="switchMetric('revenue',this)">Revenue</button>
            </div>
          </div>
          <div class="crm-card-body">
            <div class="chart-container" style="height:280px"><canvas id="perfChart"></canvas></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Ad Sets -->
    <div class="crm-card mb-4">
      <div class="crm-card-header">
        <h2 class="crm-card-title"><i class="bi bi-layers-fill text-info me-2"></i>Ad Sets</h2>
        <span class="text-muted small"><?= count($adsets) ?> ad sets</span>
      </div>
      <?php if(empty($adsets)): ?>
      <div class="crm-card-body text-center text-muted py-4">
        <i class="bi bi-layers" style="font-size:2rem;opacity:.3;display:block;margin-bottom:8px"></i>
        No ad sets yet. Add performance data via <a href="sync.php?campaign_id=<?= $id ?>">manual sync</a> or connect your platform API.
      </div>
      <?php else: ?>
      <div class="table-responsive">
        <table class="table crm-table mb-0">
          <thead><tr><th>Ad Set</th><th>Status</th><th>Budget</th><th>Spend</th><th>Actions</th></tr></thead>
          <tbody>
          <?php foreach($adsets as $a): ?>
          <tr>
            <td class="fw-semibold small"><?= e($a['name']) ?></td>
            <td><span class="badge bg-<?= $a['status']==='active'?'success':'warning' ?>"><?= ucfirst($a['status']) ?></span></td>
            <td class="small"><?= formatCurrency((float)$a['budget']) ?></td>
            <td class="small"><?= formatCurrency((float)$a['spend']) ?></td>
            <td><a href="#" class="btn btn-icon btn-sm btn-outline-info"><i class="bi bi-eye"></i></a></td>
          </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php endif; ?>
    </div>

    <!-- Notes -->
    <?php if($campaign['notes']): ?>
    <div class="crm-card">
      <div class="crm-card-header"><h2 class="crm-card-title"><i class="bi bi-journal-text me-2 text-secondary"></i>Notes</h2></div>
      <div class="crm-card-body"><p class="mb-0" style="white-space:pre-line"><?= e($campaign['notes']) ?></p></div>
    </div>
    <?php endif; ?>

  </div>
</div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/main.js?v=<?= time() ?>"></script>
<script>
const perfData = {
  spend:   <?= $chartSpend ?>,
  clicks:  <?= $chartClicks ?>,
  leads:   <?= $chartLeads ?>,
  revenue: <?= $chartRevenue ?>,
};
const perfColors = { spend:'#ef4444', clicks:'#06b6d4', leads:'#8b5cf6', revenue:'#10b981' };
const perfLabels = <?= $chartDates ?>;
let activeMetric = 'spend';

const perfCtx = document.getElementById('perfChart').getContext('2d');
const perfChart = new Chart(perfCtx, {
  type: 'line',
  data: {
    labels: perfLabels,
    datasets: [{ label: 'Spend', data: perfData.spend, borderColor: '#ef4444', backgroundColor: 'rgba(239,68,68,.08)', fill: true, tension: .4, pointRadius: 3 }]
  },
  options: {
    responsive: true, maintainAspectRatio: false,
    plugins: { legend: { display: false } },
    scales: {
      y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,.04)' },
           ticks: { callback: v => v >= 100000 ? '₹'+(v/100000)+'L' : v >= 1000 ? '₹'+(v/1000)+'k' : v } },
      x: { grid: { display: false } }
    }
  }
});

function switchMetric(metric, btn) {
  document.querySelectorAll('.metric-tab button').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  activeMetric = metric;
  perfChart.data.datasets[0].data = perfData[metric];
  perfChart.data.datasets[0].borderColor = perfColors[metric];
  perfChart.data.datasets[0].backgroundColor = perfColors[metric].replace('#','rgba(').replace(/(.{2})(.{2})(.{2})/,'$1,$2,$3').replace('rgba(','rgba(') + ',.08)';
  // simpler approach:
  const hex = perfColors[metric];
  const r = parseInt(hex.slice(1,3),16), g = parseInt(hex.slice(3,5),16), b = parseInt(hex.slice(5,7),16);
  perfChart.data.datasets[0].borderColor = `rgb(${r},${g},${b})`;
  perfChart.data.datasets[0].backgroundColor = `rgba(${r},${g},${b},.08)`;
  perfChart.data.datasets[0].label = metric.charAt(0).toUpperCase()+metric.slice(1);
  perfChart.update();
}
document.getElementById('sidebarOverlay')?.addEventListener('click', closeSidebar);
</script>
</body></html>
