<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/helpers.php';
requireLogin();
$pageTitle = 'Budget & ROI — Marketing Intelligence';
$pdo = db();

// Real data
$totals = $pdo->query("SELECT COALESCE(SUM(budget_total),0) AS budget, COALESCE(SUM(spend),0) AS spend, COALESCE(SUM(conversion_value),0) AS revenue FROM marketing_campaigns c LEFT JOIN (SELECT campaign_id, SUM(spend) AS spend, SUM(conversion_value) AS conversion_value FROM marketing_metrics GROUP BY campaign_id) m ON m.campaign_id=c.id WHERE c.deleted_at IS NULL")->fetch();

$byPlatform = $pdo->query("SELECT p.name, p.slug, p.color, COALESCE(SUM(c.budget_total),0) AS budget, COALESCE(SUM(m.spend),0) AS spend, COALESCE(SUM(m.conversion_value),0) AS revenue FROM marketing_platforms p LEFT JOIN marketing_campaigns c ON c.platform_id=p.id AND c.deleted_at IS NULL LEFT JOIN marketing_metrics m ON m.campaign_id=c.id WHERE p.is_active=1 GROUP BY p.id HAVING budget>0 OR spend>0 ORDER BY spend DESC")->fetchAll();



$totalBudget  = (float)$totals['budget'];
$totalSpend   = (float)$totals['spend'];
$totalRevenue = (float)$totals['revenue'];
$overallROAS  = mktROAS($totalRevenue, $totalSpend);
$budgetUtil   = $totalBudget > 0 ? round(($totalSpend/$totalBudget)*100,1) : 0;
$remaining    = max(0, $totalBudget - $totalSpend);
$profit       = $totalRevenue - $totalSpend;

$pNames  = json_encode(array_column($byPlatform,'name'));
$pBudget = json_encode(array_map(fn($r)=>(float)$r['budget'],$byPlatform));
$pSpend  = json_encode(array_map(fn($r)=>(float)$r['spend'],$byPlatform));
$pRevs   = json_encode(array_map(fn($r)=>(float)$r['revenue'],$byPlatform));
$pColors = json_encode(array_column($byPlatform,'color'));

include __DIR__ . '/../../includes/header.php'; ?>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>
<style>
.mkt-subnav{display:flex;align-items:center;gap:4px;background:#fff;border-bottom:1px solid var(--border-color);padding:0 20px;overflow-x:auto;white-space:nowrap;scrollbar-width:none}
.mkt-subnav::-webkit-scrollbar{display:none}
.mkt-nav-item{display:inline-flex;align-items:center;gap:6px;padding:10px 14px;font-size:12.5px;font-weight:600;color:var(--text-muted);border-bottom:2px solid transparent;text-decoration:none;transition:all .2s;white-space:nowrap}
.mkt-nav-item:hover{color:var(--primary)}.mkt-nav-item.active{color:var(--primary);border-bottom-color:var(--primary)}.mkt-nav-item i{font-size:14px}
.roi-big{font-size:32px;font-weight:900;line-height:1}
.budget-meter{height:16px;border-radius:8px;background:#f1f5f9;overflow:hidden}
.budget-meter-fill{height:100%;border-radius:8px;transition:width .6s ease}
</style>
<div class="main-content">
  <div class="topbar">
    <button class="topbar-hamburger" id="hamburgerBtn"><i class="bi bi-list"></i></button>
    <div class="topbar-title">Budget & ROI</div>
  </div>
  <?= mktSubNav() ?>
  <div class="page-content">
    <?= flashHtml() ?>
    <div class="page-header">
      <div class="page-header-left">
        <h1>Budget & ROI Analysis</h1>
        <nav aria-label="breadcrumb"><ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Marketing</a></li>
          <li class="breadcrumb-item active">Budget & ROI</li>
        </ol></nav>
      </div>
    </div>

    <!-- Overall Summary Row -->
    <div class="row g-3 mb-4">
      <div class="col-md-3">
        <div class="crm-card text-center">
          <div class="crm-card-body">
            <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#64748b;margin-bottom:6px">Total Budget</div>
            <div class="roi-big text-primary"><?= formatCurrency($totalBudget) ?></div>
            <div style="font-size:11px;color:#94a3b8;margin-top:4px">Allocated across all campaigns</div>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="crm-card text-center">
          <div class="crm-card-body">
            <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#64748b;margin-bottom:6px">Total Spend</div>
            <div class="roi-big text-danger"><?= formatCurrency($totalSpend) ?></div>
            <div style="font-size:11px;color:#94a3b8;margin-top:4px"><?= $budgetUtil ?>% of budget used</div>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="crm-card text-center">
          <div class="crm-card-body">
            <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#64748b;margin-bottom:6px">Attributed Revenue</div>
            <div class="roi-big text-success"><?= formatCurrency($totalRevenue) ?></div>
            <div style="font-size:11px;color:#94a3b8;margin-top:4px">Marketing-driven revenue</div>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="crm-card text-center" style="background:linear-gradient(135deg,#4361ee,#7c3aed);color:#fff;border:none">
          <div class="crm-card-body">
            <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:rgba(255,255,255,.7);margin-bottom:6px">Overall ROAS</div>
            <div class="roi-big" style="color:#fff"><?= $overallROAS ?>x</div>
            <div style="font-size:11px;color:rgba(255,255,255,.6);margin-top:4px"><?= $overallROAS >= 3 ? '🎉 Excellent performance!' : ($overallROAS >= 1 ? '📈 Breaking even' : '⚠️ Below target') ?></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Budget Utilization Bar -->
    <div class="crm-card mb-4">
      <div class="crm-card-header">
        <h2 class="crm-card-title"><i class="bi bi-wallet2 text-primary me-2"></i>Overall Budget Utilization</h2>
        <span class="badge bg-<?= $budgetUtil > 90 ? 'danger' : ($budgetUtil > 70 ? 'warning' : 'success') ?>"><?= $budgetUtil ?>% Used</span>
      </div>
      <div class="crm-card-body">
        <div class="budget-meter mb-2">
          <div class="budget-meter-fill" style="width:<?= min($budgetUtil,100) ?>%;background:<?= $budgetUtil > 90 ? '#ef4444' : ($budgetUtil > 70 ? '#f59e0b' : '#10b981') ?>"></div>
        </div>
        <div class="d-flex justify-content-between small text-muted">
          <span>Spent: <?= formatCurrency($totalSpend) ?></span>
          <span>Remaining: <?= formatCurrency($remaining) ?></span>
          <span>Total Budget: <?= formatCurrency($totalBudget) ?></span>
        </div>
      </div>
    </div>

    <!-- Charts + Platform Table -->
    <div class="row g-3 mb-4">
      <div class="col-12 col-lg-7">
        <div class="crm-card h-100">
          <div class="crm-card-header"><h2 class="crm-card-title"><i class="bi bi-bar-chart-fill text-success me-2"></i>Budget vs Spend vs Revenue by Platform</h2></div>
          <div class="crm-card-body"><div class="chart-container" style="height:300px"><canvas id="budgetChart"></canvas></div></div>
        </div>
      </div>
      <div class="col-12 col-lg-5">
        <div class="crm-card h-100">
          <div class="crm-card-header"><h2 class="crm-card-title"><i class="bi bi-table text-secondary me-2"></i>Platform ROI Breakdown</h2></div>
          <div class="crm-card-body p-0">
            <table class="table crm-table mb-0">
              <thead><tr><th>Platform</th><th>Spend</th><th>Revenue</th><th>ROAS</th></tr></thead>
              <tbody>
              <?php foreach($byPlatform as $p):
                $roas = mktROAS((float)$p['revenue'],(float)$p['spend']);
                $pi   = $platformIcons[$p['slug']] ?? $platformIcons['other'];
              ?>
              <tr>
                <td><span style="color:<?= $pi['color'] ?>;font-weight:600;font-size:12px"><i class="bi <?= $pi['icon'] ?> me-1"></i><?= e($p['name']) ?></span></td>
                <td class="small"><?= formatCurrency((float)$p['spend']) ?></td>
                <td class="small text-success fw-semibold"><?= formatCurrency((float)$p['revenue']) ?></td>
                <td><span class="badge bg-<?= $roas >= 3 ? 'success' : ($roas >= 1 ? 'warning' : 'danger') ?>"><?= $roas ?>x</span></td>
              </tr>
              <?php endforeach; ?>
              <?php if(empty($byPlatform)): ?>
              <tr><td colspan="4" class="text-center py-4 text-muted">No platform budget data yet.</td></tr>
              <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- ROI Summary -->
    <div class="crm-card" style="background:linear-gradient(135deg,#ecfdf5,#d1fae5);border-color:#a7f3d0">
      <div class="crm-card-body text-center py-3">
        <div style="font-size:13px;font-weight:600;color:#065f46;margin-bottom:4px">Marketing Profit (Revenue − Spend)</div>
        <div style="font-size:2.2rem;font-weight:900;color:<?= $profit >= 0 ? '#059669' : '#ef4444' ?>"><?= formatCurrency($profit) ?></div>
        <div style="font-size:12px;color:#6b7280;margin-top:4px">
          For every ₹1 spent on marketing, you earned ₹<?= $overallROAS ?>
        </div>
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
new Chart(document.getElementById('budgetChart').getContext('2d'), {
  type:'bar',
  data:{
    labels: <?= $pNames ?>,
    datasets:[
      { label:'Budget',  data: <?= $pBudget ?>, backgroundColor:'rgba(67,97,238,.15)', borderColor:'#4361ee', borderWidth:2, borderRadius:4 },
      { label:'Spend',   data: <?= $pSpend  ?>, backgroundColor:'rgba(239,68,68,.3)',  borderColor:'#ef4444', borderWidth:2, borderRadius:4 },
      { label:'Revenue', data: <?= $pRevs   ?>, backgroundColor:'rgba(16,185,129,.3)', borderColor:'#10b981', borderWidth:2, borderRadius:4 },
    ]
  },
  options:{
    responsive:true, maintainAspectRatio:false,
    plugins:{ legend:{ position:'top', labels:{ boxWidth:12, font:{size:11} } } },
    scales:{
      y:{ beginAtZero:true, ticks:{ callback: v=>'₹'+(v>=100000?(v/100000)+'L':v>=1000?(v/1000)+'k':v) } },
      x:{ grid:{ display:false } }
    }
  }
});
document.getElementById('sidebarOverlay')?.addEventListener('click', closeSidebar);
</script>
</body></html>
