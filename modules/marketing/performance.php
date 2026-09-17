<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/helpers.php';
requireLogin();

$pageTitle = 'Campaign Performance — Marketing Intelligence';
$pdo = db();

$dateFrom = sanitize($_GET['from'] ?? date('Y-m-01'));
$dateTo   = sanitize($_GET['to']   ?? date('Y-m-d'));
$platform = sanitize($_GET['platform'] ?? '');

// Platform filter join
$platformJoin = $platform ? "AND p.slug = '$platform'" : '';

// Aggregate by campaign for the period
$campaigns = $pdo->query("
    SELECT c.id, c.name, c.campaign_code, c.status, p.name AS platform_name, p.slug, p.color,
           COALESCE(SUM(m.spend),0) AS spend,
           COALESCE(SUM(m.impressions),0) AS impressions,
           COALESCE(SUM(m.clicks),0) AS clicks,
           COALESCE(SUM(m.leads),0) AS leads,
           COALESCE(SUM(m.conversion_value),0) AS revenue,
           COALESCE(SUM(m.conversions),0) AS conversions
    FROM marketing_campaigns c
    JOIN marketing_platforms p ON p.id=c.platform_id $platformJoin
    LEFT JOIN marketing_metrics m ON m.campaign_id=c.id AND m.metric_date BETWEEN '$dateFrom' AND '$dateTo'
    WHERE c.deleted_at IS NULL
    GROUP BY c.id ORDER BY revenue DESC, leads DESC LIMIT 20
")->fetchAll();

// Overall trend in period
$trend = $pdo->query("
    SELECT metric_date AS d,
           SUM(spend) AS spend, SUM(clicks) AS clicks,
           SUM(leads) AS leads, SUM(conversion_value) AS revenue
    FROM marketing_metrics
    WHERE metric_date BETWEEN '$dateFrom' AND '$dateTo'
    GROUP BY metric_date ORDER BY metric_date
")->fetchAll();

// Platform comparison
$byPlatform = $pdo->query("
    SELECT p.name, p.slug, p.color,
           COALESCE(SUM(m.spend),0) AS spend,
           COALESCE(SUM(m.impressions),0) AS impressions,
           COALESCE(SUM(m.clicks),0) AS clicks,
           COALESCE(SUM(m.leads),0) AS leads,
           COALESCE(SUM(m.conversion_value),0) AS revenue
    FROM marketing_platforms p
    LEFT JOIN marketing_campaigns c ON c.platform_id=p.id AND c.deleted_at IS NULL
    LEFT JOIN marketing_metrics m ON m.campaign_id=c.id AND m.metric_date BETWEEN '$dateFrom' AND '$dateTo'
    WHERE p.is_active=1
    GROUP BY p.id HAVING spend>0 ORDER BY spend DESC
")->fetchAll();

$platforms = $pdo->query("SELECT * FROM marketing_platforms WHERE is_active=1 ORDER BY sort_order")->fetchAll();



$tDates   = json_encode(array_column($trend,'d'));
$tSpend   = json_encode(array_map(fn($r)=>(float)$r['spend'],$trend));
$tLeads   = json_encode(array_map(fn($r)=>(int)$r['leads'],$trend));
$tRevenue = json_encode(array_map(fn($r)=>(float)$r['revenue'],$trend));

$pNames  = json_encode(array_column($byPlatform,'name'));
$pSpends = json_encode(array_map(fn($r)=>(float)$r['spend'],$byPlatform));
$pRevs   = json_encode(array_map(fn($r)=>(float)$r['revenue'],$byPlatform));
$pColors = json_encode(array_column($byPlatform,'color'));

$statusColors = ['active'=>'success','paused'=>'warning','completed'=>'info','draft'=>'secondary','archived'=>'dark'];

include __DIR__ . '/../../includes/header.php'; ?>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>

<style>
.mkt-subnav{display:flex;align-items:center;gap:4px;background:#fff;border-bottom:1px solid var(--border-color);padding:0 20px;overflow-x:auto;white-space:nowrap;scrollbar-width:none}
.mkt-subnav::-webkit-scrollbar{display:none}
.mkt-nav-item{display:inline-flex;align-items:center;gap:6px;padding:10px 14px;font-size:12.5px;font-weight:600;color:var(--text-muted);border-bottom:2px solid transparent;text-decoration:none;transition:all .2s;white-space:nowrap}
.mkt-nav-item:hover{color:var(--primary)}.mkt-nav-item.active{color:var(--primary);border-bottom-color:var(--primary)}.mkt-nav-item i{font-size:14px}
</style>

<div class="main-content">
  <div class="topbar">
    <button class="topbar-hamburger" id="hamburgerBtn"><i class="bi bi-list"></i></button>
    <div class="topbar-title">Campaign Performance</div>
  </div>

  <?= mktSubNav() ?>

  <div class="page-content">
    <?= flashHtml() ?>
    <div class="page-header align-items-center">
      <div class="page-header-left">
        <h1>Campaign Performance</h1>
        <nav aria-label="breadcrumb"><ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Marketing</a></li>
          <li class="breadcrumb-item active">Performance</li>
        </ol></nav>
      </div>
      <!-- Date filter -->
      <form method="GET" class="d-flex gap-2 align-items-center">
        <input type="date" name="from" class="form-control form-control-sm" value="<?= e($dateFrom) ?>" style="width:140px">
        <span class="text-muted small">to</span>
        <input type="date" name="to" class="form-control form-control-sm" value="<?= e($dateTo) ?>" style="width:140px">
        <select name="platform" class="form-select form-select-sm" style="width:150px">
          <option value="">All Platforms</option>
          <?php foreach($platforms as $pl): ?>
          <option value="<?= e($pl['slug']) ?>" <?= $platform===$pl['slug']?'selected':'' ?>><?= e($pl['name']) ?></option>
          <?php endforeach; ?>
        </select>
        <button class="btn btn-sm btn-primary">Apply</button>
      </form>
    </div>

    <!-- Trend Charts Row -->
    <div class="row g-3 mb-4">
      <div class="col-12 col-lg-8">
        <div class="crm-card h-100">
          <div class="crm-card-header">
            <h2 class="crm-card-title"><i class="bi bi-graph-up text-primary me-2"></i>Daily Trends</h2>
          </div>
          <div class="crm-card-body">
            <div class="chart-container" style="height:280px"><canvas id="trendChart"></canvas></div>
          </div>
        </div>
      </div>
      <div class="col-12 col-lg-4">
        <div class="crm-card h-100">
          <div class="crm-card-header">
            <h2 class="crm-card-title"><i class="bi bi-bar-chart-fill text-info me-2"></i>Platform Comparison</h2>
          </div>
          <div class="crm-card-body">
            <div class="chart-container" style="height:280px"><canvas id="platformChart"></canvas></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Campaign Comparison Table -->
    <div class="crm-card">
      <div class="crm-card-header">
        <h2 class="crm-card-title"><i class="bi bi-table text-secondary me-2"></i>Campaign Performance Breakdown</h2>
      </div>
      <div class="table-responsive">
        <table class="table crm-table table-hover mb-0">
          <thead><tr>
            <th>Campaign</th><th>Platform</th>
            <th><abbr title="Total Ad Spend">Spend</abbr></th>
            <th><abbr title="Total Impressions">Impr.</abbr></th>
            <th><abbr title="Clicks">Clicks</abbr></th>
            <th><abbr title="Click Through Rate">CTR</abbr></th>
            <th><abbr title="Cost Per Click">CPC</abbr></th>
            <th><abbr title="Leads Generated">Leads</abbr></th>
            <th><abbr title="Cost Per Lead">CPL</abbr></th>
            <th><abbr title="Attributed Revenue">Revenue</abbr></th>
            <th><abbr title="Return on Ad Spend">ROAS</abbr></th>
          </tr></thead>
          <tbody>
          <?php foreach($campaigns as $c):
            $pi   = $platformIcons[$c['slug']] ?? $platformIcons['other'];
            $roas = mktROAS((float)$c['revenue'],(float)$c['spend']);
            $ctr  = mktCTR((int)$c['clicks'],(int)$c['impressions']);
            $cpc  = mktCPC((float)$c['spend'],(int)$c['clicks']);
            $cpl  = mktCPL((float)$c['spend'],(int)$c['leads']);
            $sc   = $statusColors[$c['status']] ?? 'secondary';
          ?>
          <tr>
            <td>
              <div class="fw-semibold small"><a href="campaign_view.php?id=<?= $c['id'] ?>" class="text-dark"><?= e($c['name']) ?></a></div>
              <span class="badge bg-<?= $sc ?>" style="font-size:9px"><?= ucfirst($c['status']) ?></span>
            </td>
            <td><span style="color:<?= $pi['color'] ?>;font-size:13px;font-weight:600"><i class="bi <?= $pi['icon'] ?>"></i></span></td>
            <td class="small fw-semibold"><?= formatCurrency((float)$c['spend']) ?></td>
            <td class="small"><?= mktFormatNum((float)$c['impressions']) ?></td>
            <td class="small"><?= mktFormatNum((float)$c['clicks']) ?></td>
            <td class="small"><span class="badge bg-light text-dark border"><?= $ctr ?>%</span></td>
            <td class="small"><?= formatCurrency($cpc) ?></td>
            <td class="small fw-semibold"><?= number_format((int)$c['leads']) ?></td>
            <td class="small"><?= formatCurrency($cpl) ?></td>
            <td class="small fw-semibold text-success"><?= formatCurrency((float)$c['revenue']) ?></td>
            <td><span class="badge bg-<?= $roas >= 3 ? 'success' : ($roas >= 1 ? 'warning' : 'danger') ?>"><?= $roas ?>x</span></td>
          </tr>
          <?php endforeach; ?>
          <?php if(empty($campaigns)): ?>
          <tr><td colspan="11" class="text-center py-5 text-muted">
            <i class="bi bi-graph-up text-secondary fs-3 d-block mb-2"></i>
            No campaign performance metrics found for this period.
          </td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/main.js?v=<?= time() ?>"></script>
<script>
new Chart(document.getElementById('trendChart').getContext('2d'), {
  data: {
    labels: <?= $tDates ?>,
    datasets: [
      { type:'bar',  label:'Spend',   data: <?= $tSpend ?>,   backgroundColor:'rgba(239,68,68,.12)', borderColor:'#ef4444', borderWidth:2, borderRadius:3 },
      { type:'line', label:'Revenue', data: <?= $tRevenue ?>, borderColor:'#10b981', backgroundColor:'rgba(16,185,129,.07)', fill:true, tension:.4, pointRadius:2 },
      { type:'line', label:'Leads',   data: <?= $tLeads ?>,   borderColor:'#8b5cf6', backgroundColor:'transparent', tension:.4, pointRadius:2, yAxisID:'y2' },
    ]
  },
  options: {
    responsive:true, maintainAspectRatio:false,
    plugins:{ legend:{ position:'top', labels:{ boxWidth:12, font:{ size:11 } } } },
    scales:{
      y:{ beginAtZero:true, grid:{ color:'rgba(0,0,0,.04)' }, ticks:{ callback: v=>'₹'+(v>=100000?(v/100000)+'L':v>=1000?(v/1000)+'k':v) } },
      y2:{ position:'right', beginAtZero:true, grid:{ display:false }, ticks:{ color:'#8b5cf6' } },
      x:{ grid:{ display:false } }
    }
  }
});

new Chart(document.getElementById('platformChart').getContext('2d'), {
  type:'bar',
  data:{
    labels: <?= $pNames ?>,
    datasets:[
      { label:'Spend',   data: <?= $pSpends ?>, backgroundColor: <?= $pColors ?>.map(c=>c+'33'), borderColor: <?= $pColors ?>, borderWidth:2, borderRadius:4 },
      { label:'Revenue', data: <?= $pRevs ?>,   backgroundColor: <?= $pColors ?>.map(c=>c+'88'), borderColor: <?= $pColors ?>, borderWidth:2, borderRadius:4 },
    ]
  },
  options:{
    responsive:true, maintainAspectRatio:false,
    plugins:{ legend:{ position:'bottom', labels:{ boxWidth:10, font:{ size:10 } } } },
    scales:{ y:{ beginAtZero:true, ticks:{ callback: v=>'₹'+(v>=100000?(v/100000)+'L':v>=1000?(v/1000)+'k':v) } }, x:{ grid:{ display:false } } }
  }
});
document.getElementById('sidebarOverlay')?.addEventListener('click', closeSidebar);
</script>
</body></html>
