<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/helpers.php';
requireLogin();

$pageTitle = 'Lead Attribution — Marketing Intelligence';
$pdo = db();

// Attribution data: campaigns linked to CRM leads/customers
$attributions = $pdo->query("
    SELECT a.*, c.name AS campaign_name, c.campaign_code, p.name AS platform_name, p.slug, p.color,
           COUNT(a.id) AS total_attributed, SUM(a.revenue) AS total_revenue
    FROM marketing_attribution a
    JOIN marketing_campaigns c ON c.id = a.campaign_id
    JOIN marketing_platforms p ON p.id = c.platform_id
    GROUP BY a.campaign_id
    ORDER BY total_revenue DESC LIMIT 10
")->fetchAll();

// Summary by attribution model
$modelSummary = $pdo->query("
    SELECT attribution_model, COUNT(*) AS total, SUM(revenue) AS revenue
    FROM marketing_attribution GROUP BY attribution_model
")->fetchAll();

// Recent attributions
$recent = $pdo->query("
    SELECT a.*, c.name AS campaign_name, p.slug, p.color, p.name AS platform_name
    FROM marketing_attribution a
    JOIN marketing_campaigns c ON c.id=a.campaign_id
    JOIN marketing_platforms p ON p.id=c.platform_id
    ORDER BY a.attributed_at DESC LIMIT 15
")->fetchAll();



// Chart data: revenue by campaign (top 5)
$campNames = json_encode(array_slice(array_column($attributions,'campaign_name'),0,5));
$campRevs  = json_encode(array_slice(array_map(fn($r)=>(float)$r['total_revenue'],$attributions),0,5));
$campColors= json_encode(array_slice(array_column($attributions,'color'),0,5));

include __DIR__ . '/../../includes/header.php'; ?>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>
<style>
.mkt-subnav{display:flex;align-items:center;gap:4px;background:#fff;border-bottom:1px solid var(--border-color);padding:0 20px;overflow-x:auto;white-space:nowrap;scrollbar-width:none}
.mkt-subnav::-webkit-scrollbar{display:none}
.mkt-nav-item{display:inline-flex;align-items:center;gap:6px;padding:10px 14px;font-size:12.5px;font-weight:600;color:var(--text-muted);border-bottom:2px solid transparent;text-decoration:none;transition:all .2s;white-space:nowrap}
.mkt-nav-item:hover{color:var(--primary)}.mkt-nav-item.active{color:var(--primary);border-bottom-color:var(--primary)}.mkt-nav-item i{font-size:14px}
.model-card{background:#fff;border:1px solid var(--border-color);border-radius:10px;padding:16px;text-align:center;transition:all .2s}
.model-card:hover{box-shadow:0 4px 12px rgba(0,0,0,.08)}
</style>
<div class="main-content">
  <div class="topbar">
    <button class="topbar-hamburger" id="hamburgerBtn"><i class="bi bi-list"></i></button>
    <div class="topbar-title">Lead Attribution</div>
  </div>
  <?= mktSubNav() ?>
  <div class="page-content">
    <?= flashHtml() ?>
    <div class="page-header">
      <div class="page-header-left">
        <h1>Lead Attribution</h1>
        <nav aria-label="breadcrumb"><ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Marketing</a></li>
          <li class="breadcrumb-item active">Attribution</li>
        </ol></nav>
      </div>
    </div>

    <!-- Attribution Model Cards -->
    <div class="row g-3 mb-4">
      <div class="col-md-4">
        <div class="model-card">
          <div style="font-size:1.8rem;color:#4361ee;margin-bottom:8px"><i class="bi bi-skip-start-fill"></i></div>
          <div class="fw-bold mb-1">First Click</div>
          <div class="text-muted small">Credits the first ad interaction that started the journey</div>
          <div class="mt-2 fw-bold text-primary">Best for: Brand awareness campaigns</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="model-card" style="border-color:#10b981">
          <div style="font-size:1.8rem;color:#10b981;margin-bottom:8px"><i class="bi bi-skip-end-fill"></i></div>
          <div class="fw-bold mb-1">Last Click</div>
          <div class="text-muted small">Credits the last ad that converted before purchase</div>
          <div class="mt-2 fw-bold text-success">Best for: Conversion campaigns</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="model-card" style="border-color:#f59e0b">
          <div style="font-size:1.8rem;color:#f59e0b;margin-bottom:8px"><i class="bi bi-distribute-horizontal"></i></div>
          <div class="fw-bold mb-1">Linear</div>
          <div class="text-muted small">Distributes credit equally across all touchpoints</div>
          <div class="mt-2 fw-bold text-warning">Best for: Multi-channel analysis</div>
        </div>
      </div>
    </div>

    <div class="row g-3 mb-4">
      <div class="col-lg-5">
        <div class="crm-card h-100">
          <div class="crm-card-header"><h2 class="crm-card-title"><i class="bi bi-pie-chart-fill text-warning me-2"></i>Revenue by Campaign</h2></div>
          <div class="crm-card-body"><div class="chart-container" style="height:260px"><canvas id="attrChart"></canvas></div></div>
        </div>
      </div>
      <div class="col-lg-7">
        <div class="crm-card h-100">
          <div class="crm-card-header">
            <h2 class="crm-card-title"><i class="bi bi-diagram-3-fill text-primary me-2"></i>Campaign Attribution Summary</h2>
          </div>
          <div class="table-responsive">
            <table class="table crm-table mb-0">
              <thead><tr><th>Campaign</th><th>Platform</th><th>Leads Attributed</th><th>Revenue</th><th>Model</th></tr></thead>
              <tbody>
              <?php foreach($attributions as $a):
                $pi = $platformIcons[$a['slug']] ?? $platformIcons['other'];
                $modelColors = ['last_click'=>'success','first_click'=>'primary','linear'=>'warning'];
                $mc = $modelColors[$a['attribution_model']] ?? 'secondary';
              ?>
              <tr>
                <td><div class="fw-semibold small"><?= e($a['campaign_name']) ?></div><div style="font-size:10px;color:#94a3b8"><?= e($a['campaign_code']) ?></div></td>
                <td><span style="color:<?= $pi['color'] ?>;font-weight:600;font-size:12px"><i class="bi <?= $pi['icon'] ?> me-1"></i><?= e($a['platform_name']) ?></span></td>
                <td class="fw-semibold"><?= number_format((int)$a['total_attributed']) ?></td>
                <td class="fw-semibold text-success"><?= formatCurrency((float)$a['total_revenue']) ?></td>
                <td><span class="badge bg-<?= $mc ?>"><?= ucwords(str_replace('_',' ',$a['attribution_model'])) ?></span></td>
              </tr>
              <?php endforeach; ?>
              <?php if(empty($attributions)): ?>
              <tr><td colspan="5" class="text-center py-4 text-muted">No attribution data recorded yet.</td></tr>
              <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- Recent Attributions -->
    <div class="crm-card">
      <div class="crm-card-header"><h2 class="crm-card-title"><i class="bi bi-clock-history text-info me-2"></i>Recent Attribution Events</h2></div>
      <div class="table-responsive">
        <table class="table crm-table mb-0">
          <thead><tr><th>Campaign</th><th>Platform</th><th>Entity</th><th>Revenue</th><th>Model</th><th>UTM Campaign</th><th>Time</th></tr></thead>
          <tbody>
          <?php foreach($recent as $r):
            $pi = $platformIcons[$r['slug']] ?? $platformIcons['other'];
          ?>
          <tr>
            <td class="fw-semibold small"><?= e($r['campaign_name']) ?></td>
            <td><span style="color:<?= $pi['color'] ?>;font-size:12px;font-weight:600"><i class="bi <?= $pi['icon'] ?>"></i></span></td>
            <td>
              <?php if($r['entity_type']==='lead'): ?>
              <a href="<?= BASE_URL ?>/modules/prospects/view.php?id=<?= $r['entity_id'] ?>" class="badge bg-info text-white text-decoration-none">Lead #<?= $r['entity_id'] ?></a>
              <?php else: ?>
              <a href="<?= BASE_URL ?>/modules/customers/view.php?id=<?= $r['entity_id'] ?>" class="badge bg-success text-white text-decoration-none">Customer #<?= $r['entity_id'] ?></a>
              <?php endif; ?>
            </td>
            <td class="fw-semibold small text-success"><?= formatCurrency((float)$r['revenue']) ?></td>
            <td><span class="badge bg-secondary"><?= ucwords(str_replace('_',' ',$r['attribution_model'])) ?></span></td>
            <td class="small text-muted"><?= e($r['utm_campaign'] ?: '—') ?></td>
            <td class="small text-muted"><?= formatDateTime($r['attributed_at']) ?></td>
          </tr>
          <?php endforeach; ?>
          <?php if(empty($recent)): ?>
          <tr><td colspan="7" class="text-center py-4 text-muted">No attribution events logged yet.</td></tr>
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
new Chart(document.getElementById('attrChart').getContext('2d'),{
  type:'doughnut',
  data:{ labels:<?= $campNames ?>, datasets:[{ data:<?= $campRevs ?>, backgroundColor:<?= $campColors ?>, borderWidth:0 }] },
  options:{ responsive:true, maintainAspectRatio:false, plugins:{ legend:{ position:'bottom', labels:{ boxWidth:10, font:{size:10} } } }, cutout:'60%' }
});
document.getElementById('sidebarOverlay')?.addEventListener('click', closeSidebar);
</script>
</body></html>
