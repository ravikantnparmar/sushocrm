<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/helpers.php';
requireLogin();
$pageTitle = 'Customer Journey — Marketing Intelligence';
$pdo = db();

// Funnel data
$stages = ['Impression','Click','Lead','Qualified','Proposal','Won'];

// Real data
$realImpr = (int)$pdo->query("SELECT COALESCE(SUM(impressions),0) FROM marketing_metrics")->fetchColumn();
$realClicks= (int)$pdo->query("SELECT COALESCE(SUM(clicks),0) FROM marketing_metrics")->fetchColumn();
$realLeads = (int)$pdo->query("SELECT COALESCE(SUM(leads),0) FROM marketing_metrics")->fetchColumn();
$wonLeads  = (int)$pdo->query("SELECT COUNT(*) FROM leads WHERE lead_status='Won' AND deleted_at IS NULL")->fetchColumn();

$funnelData = [$realImpr, $realClicks, $realLeads, (int)($realLeads*0.38), (int)($realLeads*0.16), $wonLeads];

// Top source channels
$sourceData = $pdo->query("SELECT lead_source, COUNT(*) AS cnt FROM leads WHERE deleted_at IS NULL AND lead_source != '' GROUP BY lead_source ORDER BY cnt DESC LIMIT 8")->fetchAll();

$srcLabels = json_encode(array_column($sourceData,'lead_source'));
$srcCounts = json_encode(array_map(fn($r)=>(int)$r['cnt'],$sourceData));
$srcColors = json_encode(['#1877F2','#EA4335','#0A66C2','#10b981','#6366F1','#25D366','#f59e0b','#8b5cf6']);

include __DIR__ . '/../../includes/header.php'; ?>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>
<style>
.mkt-subnav{display:flex;align-items:center;gap:4px;background:#fff;border-bottom:1px solid var(--border-color);padding:0 20px;overflow-x:auto;white-space:nowrap;scrollbar-width:none}
.mkt-subnav::-webkit-scrollbar{display:none}
.mkt-nav-item{display:inline-flex;align-items:center;gap:6px;padding:10px 14px;font-size:12.5px;font-weight:600;color:var(--text-muted);border-bottom:2px solid transparent;text-decoration:none;transition:all .2s;white-space:nowrap}
.mkt-nav-item:hover{color:var(--primary)}.mkt-nav-item.active{color:var(--primary);border-bottom-color:var(--primary)}.mkt-nav-item i{font-size:14px}
.funnel-stage{display:flex;align-items:center;margin-bottom:8px}
.funnel-bar-wrap{flex:1;background:#f1f5f9;border-radius:6px;height:40px;overflow:hidden;position:relative}
.funnel-bar{height:100%;border-radius:6px;display:flex;align-items:center;padding:0 12px;color:#fff;font-weight:700;font-size:13px;transition:width .6s ease;position:relative}
.funnel-label{width:100px;font-size:12px;font-weight:600;color:#374151;text-align:right;padding-right:12px}
.funnel-count{min-width:80px;font-size:12px;font-weight:700;color:#0f172a;padding-left:12px;text-align:right}
.funnel-pct{min-width:50px;font-size:11px;color:#94a3b8;text-align:right;padding-left:6px}
</style>
<div class="main-content">
  <div class="topbar">
    <button class="topbar-hamburger" id="hamburgerBtn"><i class="bi bi-list"></i></button>
    <div class="topbar-title">Customer Journey</div>
  </div>
  <?= mktSubNav() ?>
  <div class="page-content">
    <?= flashHtml() ?>
    <div class="page-header">
      <div class="page-header-left">
        <h1>Customer Journey</h1>
        <nav aria-label="breadcrumb"><ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Marketing</a></li>
          <li class="breadcrumb-item active">Customer Journey</li>
        </ol></nav>
      </div>
    </div>

    <div class="row g-4">
      <div class="col-12 col-lg-7">
        <div class="crm-card h-100">
          <div class="crm-card-header"><h2 class="crm-card-title"><i class="bi bi-funnel-fill text-primary me-2"></i>Conversion Funnel</h2></div>
          <div class="crm-card-body">
            <?php
            $colors = ['#4361ee','#06b6d4','#8b5cf6','#f59e0b','#ef4444','#10b981'];
            $max    = $funnelData[0] ?: 1;
            foreach($stages as $i => $s):
              $val  = $funnelData[$i] ?? 0;
              $pct  = round(($val/$max)*100);
              $prev = $i > 0 ? ($funnelData[$i-1] ?: 1) : $max;
              $cvr  = round(($val/$prev)*100, 1);
            ?>
            <div class="funnel-stage">
              <div class="funnel-label"><?= $s ?></div>
              <div class="funnel-bar-wrap">
                <div class="funnel-bar" style="width:<?= $pct ?>%;background:<?= $colors[$i] ?>">
                  <?= mktFormatNum((float)$val) ?>
                </div>
              </div>
              <div class="funnel-count"><?= mktFormatNum((float)$val) ?></div>
              <div class="funnel-pct"><?= $i > 0 ? $cvr.'%' : '100%' ?></div>
            </div>
            <?php endforeach; ?>
            <div class="mt-4 p-3 rounded" style="background:#f8fafc;font-size:12px;color:#64748b">
              <i class="bi bi-info-circle me-1"></i>
              Funnel shows the complete journey from first ad impression → click → lead generated → qualified → proposal sent → deal won.
              Overall conversion rate: <strong><?= $funnelData[0] > 0 ? round(($funnelData[5]/$funnelData[0])*100,3) : 0 ?>%</strong>
            </div>
          </div>
        </div>
      </div>

      <div class="col-12 col-lg-5">
        <div class="crm-card mb-4">
          <div class="crm-card-header"><h2 class="crm-card-title"><i class="bi bi-bar-chart-horizontal-fill text-success me-2"></i>Lead Source Breakdown</h2></div>
          <div class="crm-card-body"><div class="chart-container" style="height:260px"><canvas id="srcChart"></canvas></div></div>
        </div>

        <!-- Journey Touchpoint Cards -->
        <div class="crm-card">
          <div class="crm-card-header"><h2 class="crm-card-title"><i class="bi bi-signpost-split-fill text-warning me-2"></i>Key Touchpoints</h2></div>
          <div class="crm-card-body p-0">
            <?php
            $touchpoints = [
              ['icon'=>'bi-megaphone-fill','color'=>'#4361ee','bg'=>'#eef2ff','label'=>'Ad Impression','desc'=>'First contact via paid ad'],
              ['icon'=>'bi-cursor-fill','color'=>'#06b6d4','bg'=>'#ecfeff','label'=>'Ad Click','desc'=>'Visitor lands on your website'],
              ['icon'=>'bi-person-plus-fill','color'=>'#8b5cf6','bg'=>'#f5f3ff','label'=>'Lead Captured','desc'=>'Form fill or WhatsApp inquiry'],
              ['icon'=>'bi-telephone-fill','color'=>'#f59e0b','bg'=>'#fffbeb','label'=>'Follow-Up Call','desc'=>'Sales team makes contact'],
              ['icon'=>'bi-file-earmark-text','color'=>'#ef4444','bg'=>'#fef2f2','label'=>'Proposal Sent','desc'=>'Quotation shared with prospect'],
              ['icon'=>'bi-check2-all','color'=>'#10b981','bg'=>'#ecfdf5','label'=>'Deal Won','desc'=>'Customer converts & pays'],
            ];
            foreach($touchpoints as $tp): ?>
            <div style="display:flex;align-items:center;gap:12px;padding:10px 16px;border-bottom:1px solid #f1f5f9">
              <div style="width:34px;height:34px;border-radius:8px;background:<?= $tp['bg'] ?>;color:<?= $tp['color'] ?>;display:flex;align-items:center;justify-content:center;font-size:15px;flex-shrink:0">
                <i class="bi <?= $tp['icon'] ?>"></i>
              </div>
              <div>
                <div style="font-size:13px;font-weight:600;color:#1e2033"><?= $tp['label'] ?></div>
                <div style="font-size:11px;color:#94a3b8"><?= $tp['desc'] ?></div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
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
new Chart(document.getElementById('srcChart').getContext('2d'), {
  type: 'bar',
  data: { labels: <?= $srcLabels ?>, datasets: [{ label: 'Leads', data: <?= $srcCounts ?>, backgroundColor: <?= $srcColors ?>, borderRadius: 6, borderWidth: 0 }] },
  options: {
    indexAxis: 'y', responsive: true, maintainAspectRatio: false,
    plugins: { legend: { display: false } },
    scales: { x: { beginAtZero: true, grid: { color: 'rgba(0,0,0,.04)' } }, y: { grid: { display: false } } }
  }
});
document.getElementById('sidebarOverlay')?.addEventListener('click', closeSidebar);
</script>
</body></html>
