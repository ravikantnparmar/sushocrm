<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/helpers.php';
requireLogin();
$pageTitle = 'Marketing Reports — Marketing Intelligence';
$pdo = db();

// Quick export: demo mode check
$hasData = (int)$pdo->query("SELECT COUNT(*) FROM marketing_campaigns WHERE deleted_at IS NULL")->fetchColumn() > 0;

include __DIR__ . '/../../includes/header.php'; ?>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>
<style>
.mkt-subnav{display:flex;align-items:center;gap:4px;background:#fff;border-bottom:1px solid var(--border-color);padding:0 20px;overflow-x:auto;white-space:nowrap;scrollbar-width:none}
.mkt-subnav::-webkit-scrollbar{display:none}
.mkt-nav-item{display:inline-flex;align-items:center;gap:6px;padding:10px 14px;font-size:12.5px;font-weight:600;color:var(--text-muted);border-bottom:2px solid transparent;text-decoration:none;transition:all .2s;white-space:nowrap}
.mkt-nav-item:hover{color:var(--primary)}.mkt-nav-item.active{color:var(--primary);border-bottom-color:var(--primary)}.mkt-nav-item i{font-size:14px}
.report-card{background:#fff;border:1px solid var(--border-color);border-radius:12px;padding:20px;transition:all .25s;cursor:pointer;position:relative;overflow:hidden}
.report-card::before{content:'';position:absolute;top:0;left:0;bottom:0;width:4px;background:var(--rc-color,#4361ee)}
.report-card:hover{transform:translateY(-2px);box-shadow:0 8px 20px rgba(0,0,0,.08)}
</style>
<div class="main-content">
  <div class="topbar">
    <button class="topbar-hamburger" id="hamburgerBtn"><i class="bi bi-list"></i></button>
    <div class="topbar-title">Marketing Reports</div>
  </div>
  <?= mktSubNav() ?>
  <div class="page-content">
    <?= flashHtml() ?>
    <div class="page-header">
      <div class="page-header-left">
        <h1>Marketing Reports</h1>
        <nav aria-label="breadcrumb"><ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Marketing</a></li>
          <li class="breadcrumb-item active">Reports</li>
        </ol></nav>
      </div>
    </div>

    <!-- Quick Report Builder -->
    <div class="crm-card mb-4">
      <div class="crm-card-header"><h2 class="crm-card-title"><i class="bi bi-sliders text-primary me-2"></i>Quick Report Builder</h2></div>
      <div class="crm-card-body">
        <form method="GET" action="performance.php" class="row g-3 align-items-end">
          <div class="col-md-3">
            <label class="form-label fw-semibold">Report Type</label>
            <select name="report_type" class="form-select">
              <option value="performance">Campaign Performance</option>
              <option value="attribution">Lead Attribution</option>
              <option value="budget">Budget & ROI</option>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label fw-semibold">Date From</label>
            <input type="date" name="from" class="form-control" value="<?= date('Y-m-01') ?>">
          </div>
          <div class="col-md-3">
            <label class="form-label fw-semibold">Date To</label>
            <input type="date" name="to" class="form-control" value="<?= date('Y-m-d') ?>">
          </div>
          <div class="col-md-3">
            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-play-fill me-1"></i>Generate Report</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Pre-built Report Cards -->
    <h2 style="font-size:16px;font-weight:700;margin-bottom:16px">Pre-Built Reports</h2>
    <div class="row g-3 mb-4">
      <?php
      $reports = [
        ['color'=>'#4361ee','icon'=>'bi-speedometer2','title'=>'Executive Summary','desc'=>'High-level KPI overview with ROAS, total spend, revenue, and leads. Perfect for management presentation.','link'=>'index.php','tag'=>'Dashboard'],
        ['color'=>'#10b981','icon'=>'bi-graph-up-arrow','title'=>'Campaign Performance Report','desc'=>'Detailed breakdown of all campaigns with impressions, CTR, CPC, CPL, and ROAS side by side.','link'=>'performance.php','tag'=>'Analytics'],
        ['color'=>'#8b5cf6','icon'=>'bi-diagram-3-fill','title'=>'Lead Attribution Report','desc'=>'Shows exactly which campaigns generated your CRM leads and how much revenue they brought in.','link'=>'attribution.php','tag'=>'Attribution'],
        ['color'=>'#f59e0b','icon'=>'bi-funnel-fill','title'=>'Conversion Funnel Report','desc'=>'Complete customer journey from ad impression to won deal. Identify drop-off points in your funnel.','link'=>'journey.php','tag'=>'Funnel'],
        ['color'=>'#ef4444','icon'=>'bi-wallet2','title'=>'Budget Utilization Report','desc'=>'Budget vs actual spend per platform and campaign. Track overspend and budget remaining.','link'=>'budget.php','tag'=>'Finance'],
        ['color'=>'#06b6d4','icon'=>'bi-people-fill','title'=>'Audience Insights Report','desc'=>'Performance breakdown by audience segment and targeting. Find your highest-converting audiences.','link'=>'audiences.php','tag'=>'Audience'],
      ];
      foreach($reports as $r): ?>
      <div class="col-12 col-md-6 col-xl-4">
        <a href="<?= BASE_URL ?>/modules/marketing/<?= $r['link'] ?>" class="text-decoration-none">
          <div class="report-card" style="--rc-color:<?= $r['color'] ?>">
            <div class="d-flex align-items-start gap-3">
              <div style="width:42px;height:42px;border-radius:10px;background:<?= $r['color'] ?>22;color:<?= $r['color'] ?>;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0">
                <i class="bi <?= $r['icon'] ?>"></i>
              </div>
              <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                  <div class="fw-bold" style="font-size:14px;color:#1e2033"><?= $r['title'] ?></div>
                  <span class="badge bg-light text-dark" style="font-size:9px"><?= $r['tag'] ?></span>
                </div>
                <div style="font-size:12px;color:#64748b;line-height:1.4"><?= $r['desc'] ?></div>
              </div>
            </div>
          </div>
        </a>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Export Section -->
    <div class="crm-card" style="background:linear-gradient(135deg,#1e293b,#334155);color:#fff;border:none">
      <div class="crm-card-body">
        <div class="row align-items-center">
          <div class="col-md-8">
            <h2 style="color:#fff;font-size:16px;margin-bottom:4px"><i class="bi bi-download me-2"></i>Export & Schedule Reports</h2>
            <p style="color:#94a3b8;font-size:12px;margin:0">Download detailed CSV/PDF reports or schedule automated weekly/monthly email delivery to management.</p>
          </div>
          <div class="col-md-4 text-md-end mt-3 mt-md-0">
            <div class="d-flex gap-2 justify-content-md-end flex-wrap">
              <button class="btn btn-sm" style="background:#4361ee;color:#fff;border:none" onclick="alert('CSV export will be available after real campaign data is added.')">
                <i class="bi bi-filetype-csv me-1"></i>Export CSV
              </button>
              <button class="btn btn-sm" style="background:#ef4444;color:#fff;border:none" onclick="window.print()">
                <i class="bi bi-printer me-1"></i>Print / PDF
              </button>
              <button class="btn btn-sm" style="background:rgba(255,255,255,.1);color:#fff;border:1px solid rgba(255,255,255,.2)" disabled>
                <i class="bi bi-envelope me-1"></i>Schedule <span style="font-size:9px">(Soon)</span>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/main.js?v=<?= time() ?>"></script>
<script>document.getElementById('sidebarOverlay')?.addEventListener('click', closeSidebar);</script>
</body></html>
