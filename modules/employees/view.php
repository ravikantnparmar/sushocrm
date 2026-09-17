<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
requireLogin();

$id = (int)($_GET['id'] ?? 0);
$stmt = db()->prepare("SELECT * FROM employees WHERE id = ?");
$stmt->execute([$id]);
$emp = $stmt->fetch();
if (!$emp) {
    setFlash('danger', 'Employee not found.');
    header('Location: ' . BASE_URL . '/modules/employees/index.php');
    exit;
}

// Fetch linked user details
$linkedUser = null;
if (!empty($emp['user_id'])) {
    $stmtUser = db()->prepare("
        SELECT u.*, r.name AS role_name, r.slug AS role_slug 
        FROM users u 
        JOIN roles r ON u.role_id = r.id 
        WHERE u.id = ?
    ");
    $stmtUser->execute([$emp['user_id']]);
    $linkedUser = $stmtUser->fetch();
}

// Fetch reporting manager
$manager = null;
if (!empty($emp['reporting_manager_id'])) {
    $stmtMgr = db()->prepare("SELECT id, name, emp_code, designation, email, phone FROM employees WHERE id = ?");
    $stmtMgr->execute([$emp['reporting_manager_id']]);
    $manager = $stmtMgr->fetch();
}

// Fetch recent activity logs if user exists
$userLogs = [];
if ($linkedUser) {
    $stmtLogs = db()->prepare("SELECT * FROM activity_logs WHERE user_id = ? ORDER BY created_at DESC LIMIT 8");
    $stmtLogs->execute([$linkedUser['id']]);
    $userLogs = $stmtLogs->fetchAll();
}

// Master module catalog with icons and categories
$moduleCatalog = [
    'Sales & CRM' => [
        'prospects'   => ['name' => 'Opportunities', 'icon' => 'bi-funnel-fill', 'color' => '#3b82f6'],
        'customers'   => ['name' => 'Customers', 'icon' => 'bi-people-fill', 'color' => '#0ea5e9'],
        'contacts'    => ['name' => 'Contact', 'icon' => 'bi-person-rolodex', 'color' => '#6366f1'],
        'quotations'  => ['name' => 'Quotations', 'icon' => 'bi-file-earmark-text-fill', 'color' => '#f59e0b'],
        'orders'      => ['name' => 'Orders', 'icon' => 'bi-bag-check-fill', 'color' => '#10b981'],
        'invoices'    => ['name' => 'Invoices', 'icon' => 'bi-receipt', 'color' => '#ef4444'],
    ],
    'Operations & Projects' => [
        'tasks'       => ['name' => 'Tasks', 'icon' => 'bi-check2-square', 'color' => '#10b981'],
        'projects'    => ['name' => 'Projects', 'icon' => 'bi-kanban-fill', 'color' => '#8b5cf6'],
        'products'    => ['name' => 'Products & Catalog', 'icon' => 'bi-box-seam-fill', 'color' => '#3b82f6'],
        'vendors'     => ['name' => 'Vendors', 'icon' => 'bi-truck', 'color' => '#64748b'],
        'purchases'   => ['name' => 'Purchases', 'icon' => 'bi-cart-check-fill', 'color' => '#f97316'],
        'travels'     => ['name' => 'Travel & Visits', 'icon' => 'bi-geo-alt-fill', 'color' => '#ec4899'],
    ],
    'Finance & Accounts' => [
        'payments'    => ['name' => 'Payments', 'icon' => 'bi-cash-coin', 'color' => '#10b981'],
        'receipts'    => ['name' => 'Receipts', 'icon' => 'bi-receipt-cutoff', 'color' => '#06b6d4'],
        'expenses'    => ['name' => 'Expenses', 'icon' => 'bi-credit-card-2-front-fill', 'color' => '#f43f5e'],
        'salary'      => ['name' => 'Salary Management', 'icon' => 'bi-currency-rupee', 'color' => '#eab308'],
    ],
    'HR & Governance' => [
        'employees'   => ['name' => 'Employees Directory', 'icon' => 'bi-person-badge-fill', 'color' => '#6366f1'],
        'attendance'  => ['name' => 'Attendance Tracker', 'icon' => 'bi-calendar-check-fill', 'color' => '#14b8a6'],
        'reports'     => ['name' => 'Analytics & Reports', 'icon' => 'bi-graph-up-arrow', 'color' => '#2563eb'],
        'approvals'   => ['name' => 'System Approvals', 'icon' => 'bi-check-circle-fill', 'color' => '#f59e0b'],
        'settings'    => ['name' => 'System Settings', 'icon' => 'bi-gear-fill', 'color' => '#475569'],
    ],
];

// Helper: user initials
$initials = '';
$nameParts = preg_split('/\s+/', trim($emp['name']));
if (count($nameParts) >= 2) {
    $initials = strtoupper(substr($nameParts[0], 0, 1) . substr($nameParts[1], 0, 1));
} else {
    $initials = strtoupper(substr($emp['name'], 0, 2));
}

// Helper: tenure calculation
$tenureText = 'Newly Joined';
if (!empty($emp['join_date']) && $emp['join_date'] !== '0000-00-00') {
    $joinTs = strtotime($emp['join_date']);
    $diffDays = floor((time() - $joinTs) / (60 * 60 * 24));
    if ($diffDays < 30) {
        $tenureText = max(1, $diffDays) . ' day' . ($diffDays == 1 ? '' : 's');
    } elseif ($diffDays < 365) {
        $months = floor($diffDays / 30);
        $tenureText = $months . ' mo' . ($months == 1 ? '' : 's');
    } else {
        $years = floor($diffDays / 365);
        $remMonths = floor(($diffDays % 365) / 30);
        $tenureText = $years . ' yr' . ($years == 1 ? '' : 's') . ($remMonths > 0 ? ', ' . $remMonths . ' mo' : '');
    }
}

$pageTitle = 'Employee Profile: ' . $emp['name'];
include __DIR__ . '/../../includes/header.php';
?>

<style>
/* ============================================================
   EXECUTIVE EMPLOYEE PROFILE REDESIGN (Aesthetic & Professional)
   ============================================================ */
.emp-profile-wrapper {
  --emp-primary: #4361ee;
  --emp-indigo: #4f46e5;
  --emp-slate: #0f172a;
  --emp-card-bg: #ffffff;
  --emp-border: #e2e8f0;
  --emp-muted: #64748b;
  --emp-soft-bg: #f8fafc;
}

/* Hero Cover */
.emp-hero-cover {
  position: relative;
  background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 45%, #312e81 100%);
  border-radius: 16px;
  padding: 32px 32px 24px;
  color: #ffffff;
  overflow: hidden;
  box-shadow: 0 10px 30px -10px rgba(15, 23, 42, 0.35);
  margin-bottom: 24px;
}
.emp-hero-cover::before {
  content: '';
  position: absolute;
  top: -50%;
  right: -10%;
  width: 450px;
  height: 450px;
  background: radial-gradient(circle, rgba(99, 102, 241, 0.25) 0%, rgba(99, 102, 241, 0) 70%);
  border-radius: 50%;
  pointer-events: none;
}
.emp-hero-cover::after {
  content: '';
  position: absolute;
  bottom: -40%;
  left: 15%;
  width: 350px;
  height: 350px;
  background: radial-gradient(circle, rgba(46, 196, 182, 0.18) 0%, rgba(46, 196, 182, 0) 70%);
  border-radius: 50%;
  pointer-events: none;
}

/* Breadcrumb & Top Action within Cover */
.emp-hero-top {
  position: relative;
  z-index: 2;
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 24px;
  flex-wrap: wrap;
  gap: 12px;
}
.emp-hero-breadcrumb {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 0.82rem;
  color: rgba(255, 255, 255, 0.7);
  margin: 0;
}
.emp-hero-breadcrumb a {
  color: rgba(255, 255, 255, 0.85);
  text-decoration: none;
  transition: color 0.15s ease;
}
.emp-hero-breadcrumb a:hover {
  color: #ffffff;
  text-decoration: underline;
}

/* Main Profile Identity Block */
.emp-identity-row {
  position: relative;
  z-index: 2;
  display: flex;
  align-items: center;
  gap: 24px;
  flex-wrap: wrap;
}
.emp-avatar-box {
  position: relative;
  flex-shrink: 0;
}
.emp-avatar-circle {
  width: 96px;
  height: 96px;
  border-radius: 50%;
  background: linear-gradient(135deg, #6366f1 0%, #4338ca 100%);
  color: #ffffff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 2.2rem;
  font-weight: 700;
  letter-spacing: 1px;
  border: 4px solid rgba(255, 255, 255, 0.95);
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.25);
}
.emp-status-beacon {
  position: absolute;
  bottom: 4px;
  right: 4px;
  width: 18px;
  height: 18px;
  border-radius: 50%;
  border: 3px solid #0f172a;
}
.emp-status-beacon.active {
  background-color: #10b981;
  box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.4);
}
.emp-status-beacon.inactive {
  background-color: #f59e0b;
}
.emp-status-beacon.terminated {
  background-color: #ef4444;
}

.emp-identity-text {
  flex-grow: 1;
}
.emp-name-title {
  font-size: 1.75rem;
  font-weight: 700;
  line-height: 1.2;
  margin: 0 0 6px 0;
  color: #ffffff;
  display: flex;
  align-items: center;
  gap: 12px;
  flex-wrap: wrap;
}
.emp-designation-badge {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  font-size: 0.95rem;
  color: rgba(255, 255, 255, 0.9);
  font-weight: 500;
  margin-bottom: 12px;
}
.emp-meta-pills {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  align-items: center;
}
.emp-pill {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 4px 12px;
  border-radius: 20px;
  font-size: 0.78rem;
  font-weight: 500;
  background: rgba(255, 255, 255, 0.12);
  backdrop-filter: blur(8px);
  border: 1px solid rgba(255, 255, 255, 0.18);
  color: #ffffff;
}
.emp-pill.highlight {
  background: rgba(99, 102, 241, 0.3);
  border-color: rgba(99, 102, 241, 0.5);
}
.emp-pill.status-pill.active {
  background: rgba(16, 185, 129, 0.25);
  border-color: rgba(16, 185, 129, 0.5);
  color: #a7f3d0;
}
.emp-pill.status-pill.inactive {
  background: rgba(245, 158, 11, 0.25);
  border-color: rgba(245, 158, 11, 0.5);
  color: #fde68a;
}
.emp-pill.status-pill.terminated {
  background: rgba(239, 68, 68, 0.25);
  border-color: rgba(239, 68, 68, 0.5);
  color: #fecaca;
}

/* Hero Action Buttons */
.emp-hero-actions {
  display: flex;
  gap: 10px;
  flex-wrap: wrap;
}
.emp-btn-glow {
  background: #ffffff;
  color: #1e1b4b;
  font-weight: 600;
  border: none;
  box-shadow: 0 4px 14px rgba(255, 255, 255, 0.2);
  transition: all 0.2s ease;
}
.emp-btn-glow:hover {
  background: #f8fafc;
  color: #4338ca;
  transform: translateY(-1px);
  box-shadow: 0 6px 18px rgba(255, 255, 255, 0.3);
}
.emp-btn-glass {
  background: rgba(255, 255, 255, 0.12);
  border: 1px solid rgba(255, 255, 255, 0.22);
  color: #ffffff;
  backdrop-filter: blur(8px);
  font-weight: 500;
  transition: all 0.2s ease;
}
.emp-btn-glass:hover {
  background: rgba(255, 255, 255, 0.22);
  border-color: rgba(255, 255, 255, 0.4);
  color: #ffffff;
  transform: translateY(-1px);
}

/* Quick Metrics Strip */
.emp-metrics-strip {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 16px;
  margin-bottom: 24px;
}
.emp-metric-card {
  background: var(--emp-card-bg);
  border-radius: 12px;
  padding: 16px 20px;
  border: 1px solid var(--emp-border);
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
  display: flex;
  align-items: center;
  gap: 16px;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.emp-metric-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
}
.emp-metric-icon {
  width: 48px;
  height: 48px;
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.4rem;
  flex-shrink: 0;
}
.emp-metric-body {
  overflow: hidden;
}
.emp-metric-label {
  font-size: 0.72rem;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.6px;
  color: var(--emp-muted);
  margin-bottom: 2px;
}
.emp-metric-val {
  font-size: 1.05rem;
  font-weight: 700;
  color: #0f172a;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.emp-metric-sub {
  font-size: 0.75rem;
  color: var(--emp-muted);
}

/* Modern Tabbed Navigation */
.emp-nav-pills {
  background: #ffffff;
  padding: 6px;
  border-radius: 12px;
  border: 1px solid var(--emp-border);
  display: inline-flex;
  flex-wrap: wrap;
  gap: 6px;
  margin-bottom: 24px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
}
.emp-nav-pills .nav-link {
  color: #475569;
  font-weight: 600;
  font-size: 0.88rem;
  padding: 9px 18px;
  border-radius: 8px;
  display: flex;
  align-items: center;
  gap: 8px;
  border: none;
  transition: all 0.2s ease;
}
.emp-nav-pills .nav-link:hover {
  color: #0f172a;
  background: #f1f5f9;
}
.emp-nav-pills .nav-link.active {
  background: #4361ee;
  color: #ffffff;
  box-shadow: 0 4px 12px rgba(67, 97, 238, 0.28);
}
.emp-nav-pills .nav-link .badge {
  font-size: 0.7rem;
  font-weight: 600;
  padding: 2px 7px;
  border-radius: 10px;
}
.emp-nav-pills .nav-link.active .badge {
  background: rgba(255, 255, 255, 0.25) !important;
  color: #ffffff !important;
}

/* Executive Card Styles */
.emp-card {
  background: #ffffff;
  border-radius: 14px;
  border: 1px solid var(--emp-border);
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
  margin-bottom: 24px;
  overflow: hidden;
}
.emp-card-header {
  padding: 18px 24px;
  border-bottom: 1px solid var(--emp-border);
  display: flex;
  align-items: center;
  justify-content: space-between;
  background: #ffffff;
}
.emp-card-title {
  font-size: 1.05rem;
  font-weight: 700;
  color: #0f172a;
  margin: 0;
  display: flex;
  align-items: center;
  gap: 10px;
}
.emp-card-body {
  padding: 24px;
}

/* Professional Data Tiles Grid */
.emp-data-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
  gap: 16px;
}
.emp-data-tile {
  background: #f8fafc;
  border: 1px solid #e2e8f0;
  border-radius: 10px;
  padding: 14px 16px;
  transition: all 0.15s ease;
  display: flex;
  align-items: flex-start;
  gap: 12px;
}
.emp-data-tile:hover {
  background: #f1f5f9;
  border-color: #cbd5e1;
}
.emp-tile-icon {
  width: 36px;
  height: 36px;
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.1rem;
  flex-shrink: 0;
}
.emp-tile-content {
  flex-grow: 1;
  overflow: hidden;
}
.emp-tile-label {
  font-size: 0.72rem;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  color: #64748b;
  margin-bottom: 3px;
}
.emp-tile-value {
  font-size: 0.93rem;
  font-weight: 600;
  color: #0f172a;
  word-break: break-word;
}
.emp-tile-value.monospace {
  font-family: SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
  letter-spacing: 0.3px;
}

/* Interactive Copy Button */
.btn-copy-chip {
  background: none;
  border: none;
  padding: 0;
  margin-left: 6px;
  color: #94a3b8;
  cursor: pointer;
  font-size: 0.85rem;
  transition: color 0.15s ease;
}
.btn-copy-chip:hover {
  color: #4361ee;
}

/* Module Access Grid & Badges */
.emp-module-cat {
  margin-bottom: 20px;
}
.emp-module-cat-title {
  font-size: 0.82rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.8px;
  color: #64748b;
  margin-bottom: 12px;
  display: flex;
  align-items: center;
  gap: 8px;
}
.emp-module-cat-title::after {
  content: '';
  flex-grow: 1;
  height: 1px;
  background: #e2e8f0;
}
.emp-module-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
  gap: 12px;
}
.emp-module-badge-card {
  border-radius: 10px;
  padding: 12px 14px;
  border: 1px solid #e2e8f0;
  background: #ffffff;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
  transition: all 0.15s ease;
}
.emp-module-badge-card.enabled {
  background: #ffffff;
  border-color: #cbd5e1;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
}
.emp-module-badge-card.disabled {
  background: #f8fafc;
  opacity: 0.6;
  border-style: dashed;
}
.emp-mod-info {
  display: flex;
  align-items: center;
  gap: 10px;
  overflow: hidden;
}
.emp-mod-icon {
  width: 32px;
  height: 32px;
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1rem;
  flex-shrink: 0;
}
.emp-mod-name {
  font-size: 0.85rem;
  font-weight: 600;
  color: #1e293b;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

/* Security Telemetry KPI Tiles */
.emp-telemetry-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
  gap: 14px;
  margin-bottom: 20px;
}
.emp-telem-box {
  background: #f8fafc;
  border: 1px solid #e2e8f0;
  border-radius: 10px;
  padding: 14px 16px;
  text-align: center;
}
.emp-telem-box .telem-label {
  font-size: 0.68rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.6px;
  color: #64748b;
  margin-bottom: 4px;
}
.emp-telem-box .telem-val {
  font-size: 0.95rem;
  font-weight: 700;
  color: #0f172a;
}

/* Manager Card */
.emp-manager-card {
  background: #f8fafc;
  border: 1px solid #e2e8f0;
  border-radius: 12px;
  padding: 16px 20px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 14px;
}
.emp-mgr-profile {
  display: flex;
  align-items: center;
  gap: 14px;
}
.emp-mgr-avatar {
  width: 48px;
  height: 48px;
  border-radius: 50%;
  background: #e0e7ff;
  color: #4338ca;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 700;
  font-size: 1.1rem;
  flex-shrink: 0;
}

/* Print Optimization */
@media print {
  .sidebar, .topbar, .emp-hero-actions, .emp-nav-pills, .btn, .breadcrumb, #sidebarOverlay {
    display: none !important;
  }
  .main-content {
    margin-left: 0 !important;
    padding: 0 !important;
  }
  .emp-hero-cover {
    background: #0f172a !important;
    color: #ffffff !important;
    -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
  }
  .tab-pane {
    display: block !important;
    opacity: 1 !important;
    margin-bottom: 30px;
  }
  .emp-card {
    page-break-inside: avoid;
    border: 1px solid #ccc !important;
  }
}
</style>

<div class="sidebar-overlay" id="sidebarOverlay"></div>
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>

<div class="main-content">
  <div class="topbar">
    <button class="topbar-hamburger" id="hamburgerBtn"><i class="bi bi-list"></i></button>
    <div class="topbar-title">Employee Management</div>
  </div>

  <div class="page-content emp-profile-wrapper">
    <?= flashHtml() ?>

    <!-- 1. EXECUTIVE COVER HERO BANNER -->
    <div class="emp-hero-cover">
      <!-- Breadcrumbs & Quick Back -->
      <div class="emp-hero-top">
        <ul class="emp-hero-breadcrumb">
          <li><a href="<?= BASE_URL ?>/modules/dashboard/index.php"><i class="bi bi-house-door me-1"></i>Home</a></li>
          <li><i class="bi bi-chevron-right" style="font-size:0.65rem;"></i></li>
          <li><a href="<?= BASE_URL ?>/modules/employees/index.php">Employees Directory</a></li>
          <li><i class="bi bi-chevron-right" style="font-size:0.65rem;"></i></li>
          <li class="text-white fw-semibold"><?= e($emp['name']) ?></li>
        </ul>

        <div class="d-flex align-items-center gap-2">
          <a href="<?= BASE_URL ?>/modules/employees/index.php" class="btn btn-sm emp-btn-glass">
            <i class="bi bi-arrow-left me-1"></i>All Employees
          </a>
          <?php if(isAdmin()): ?>
            <a href="<?= BASE_URL ?>/modules/employees/edit.php?id=<?= $id ?>" class="btn btn-sm emp-btn-glow">
              <i class="bi bi-pencil-square me-1"></i>Edit Profile
            </a>
          <?php endif; ?>
        </div>
      </div>

      <!-- Identity Header: Avatar, Name, Designation & Action Bar -->
      <div class="emp-identity-row">
        <!-- Avatar with Active Beacon -->
        <div class="emp-avatar-box">
          <div class="emp-avatar-circle">
            <?= $initials ?>
          </div>
          <div class="emp-status-beacon <?= e($emp['status']) ?>" title="Status: <?= ucfirst($emp['status']) ?>"></div>
        </div>

        <!-- Identity Details -->
        <div class="emp-identity-text">
          <h1 class="emp-name-title">
            <?= e($emp['name']) ?>
            <?php if ($linkedUser && in_array($linkedUser['role_slug'], ['super_admin', 'admin'])): ?>
              <span class="badge bg-warning text-dark fs-6 rounded-pill px-3 py-1 shadow-sm">
                <i class="bi bi-shield-fill-check me-1"></i><?= e($linkedUser['role_name']) ?>
              </span>
            <?php endif; ?>
          </h1>

          <div class="emp-designation-badge">
            <i class="bi bi-briefcase-fill text-info"></i>
            <span><?= e($emp['designation'] ?: 'Team Member') ?></span>
            <span class="opacity-50 mx-1">•</span>
            <span class="opacity-90"><?= e($emp['department'] ?: 'General Department') ?></span>
          </div>

          <!-- Metadata Chips -->
          <div class="emp-meta-pills">
            <span class="emp-pill highlight" title="Click to copy Employee Code">
              <i class="bi bi-hash"></i>
              <span id="empCodeVal"><?= e($emp['emp_code']) ?></span>
              <button class="btn-copy-chip text-white" onclick="copyToClipboard('<?= e($emp['emp_code']) ?>', this)" title="Copy Code">
                <i class="bi bi-copy"></i>
              </button>
            </span>

            <span class="emp-pill">
              <i class="bi bi-geo-alt-fill text-warning"></i>
              <?= e($emp['branch'] ?: 'Head Office') ?>
            </span>

            <span class="emp-pill status-pill <?= e($emp['status']) ?>">
              <i class="bi bi-circle-fill" style="font-size:0.55rem;"></i>
              <?= ucfirst(e($emp['status'])) ?> Employee
            </span>

            <?php if($linkedUser): ?>
              <span class="emp-pill">
                <i class="bi bi-person-check-fill text-success"></i>
                Portal User: <strong class="ms-1"><?= e($linkedUser['username']) ?></strong>
              </span>
            <?php endif; ?>
          </div>
        </div>

        <!-- Right Action Quick Buttons -->
        <div class="emp-hero-actions ms-auto">
          <?php if($emp['email']): ?>
            <a href="mailto:<?= e($emp['email']) ?>" class="btn btn-sm emp-btn-glass" title="Send Email">
              <i class="bi bi-envelope-fill me-1"></i>Email
            </a>
          <?php endif; ?>
          <?php if($emp['phone']): ?>
            <a href="tel:<?= e($emp['phone']) ?>" class="btn btn-sm emp-btn-glass" title="Call Phone">
              <i class="bi bi-telephone-fill me-1"></i>Call
            </a>
          <?php endif; ?>
          <button type="button" class="btn btn-sm emp-btn-glass" onclick="window.print()" title="Print Executive Profile">
            <i class="bi bi-printer-fill me-1"></i>Print
          </button>
        </div>
      </div>
    </div>

    <!-- 2. QUICK METRIC STATS STRIP -->
    <div class="emp-metrics-strip">
      <!-- Role & Authority -->
      <div class="emp-metric-card">
        <div class="emp-metric-icon bg-primary bg-opacity-10 text-primary">
          <i class="bi bi-shield-shaded"></i>
        </div>
        <div class="emp-metric-body">
          <div class="emp-metric-label">Access Clearance</div>
          <div class="emp-metric-val">
            <?= $linkedUser ? e($linkedUser['role_name']) : 'No System Access' ?>
          </div>
          <div class="emp-metric-sub">
            <?= $linkedUser ? (count(json_decode($linkedUser['module_access'] ?? '[]', true) ?: array_keys($allModules ?? []))) . ' Modules Enabled' : 'Staff Only' ?>
          </div>
        </div>
      </div>

      <!-- Tenure & Joining -->
      <div class="emp-metric-card">
        <div class="emp-metric-icon bg-info bg-opacity-10 text-info">
          <i class="bi bi-calendar2-check-fill"></i>
        </div>
        <div class="emp-metric-body">
          <div class="emp-metric-label">Date of Joining</div>
          <div class="emp-metric-val">
            <?= !empty($emp['join_date']) && $emp['join_date'] !== '0000-00-00' ? formatDate($emp['join_date']) : 'Not Specified' ?>
          </div>
          <div class="emp-metric-sub">
            Tenure: <strong><?= $tenureText ?></strong>
          </div>
        </div>
      </div>

      <!-- Compensation Structure -->
      <div class="emp-metric-card">
        <div class="emp-metric-icon bg-success bg-opacity-10 text-success">
          <i class="bi bi-cash-stack"></i>
        </div>
        <div class="emp-metric-body">
          <div class="emp-metric-label">Base Compensation</div>
          <div class="emp-metric-val">
            <?= (float)$emp['salary'] > 0 ? formatCurrency($emp['salary']) : 'Undisclosed' ?>
          </div>
          <div class="emp-metric-sub">
            <?= (float)$emp['salary'] > 0 ? 'Frequency: ' . ucfirst($emp['salary_type'] ?? 'monthly') : 'Confidential' ?>
          </div>
        </div>
      </div>

      <!-- Account Security -->
      <div class="emp-metric-card">
        <div class="emp-metric-icon bg-warning bg-opacity-10 text-warning">
          <i class="bi bi-key-fill"></i>
        </div>
        <div class="emp-metric-body">
          <div class="emp-metric-label">Authentication Status</div>
          <div class="emp-metric-val">
            <?php if (!$linkedUser): ?>
              <span class="text-muted">Unprovisioned</span>
            <?php elseif ($emp['status'] !== 'active'): ?>
              <span class="text-danger">Suspended</span>
            <?php elseif ($linkedUser['is_active']): ?>
              <span class="text-success"><i class="bi bi-check2-circle me-1"></i>Active</span>
            <?php else: ?>
              <span class="text-warning">Disabled</span>
            <?php endif; ?>
          </div>
          <div class="emp-metric-sub">
            <?= $linkedUser && $linkedUser['last_login'] ? 'Last: ' . date('d M, H:i', strtotime($linkedUser['last_login'])) : 'No recent login' ?>
          </div>
        </div>
      </div>
    </div>

    <!-- 3. INTERACTIVE TABBED NAVIGATION -->
    <ul class="nav emp-nav-pills" id="empProfileTabs" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active" id="tab-overview" data-bs-toggle="pill" data-bs-target="#pane-overview" type="button" role="tab">
          <i class="bi bi-person-vcard"></i> Overview & Career Details
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="tab-security" data-bs-toggle="pill" data-bs-target="#pane-security" type="button" role="tab">
          <i class="bi bi-shield-lock-fill"></i> System Access & Security
          <?php if($linkedUser): ?>
            <span class="badge bg-success ms-1">Active</span>
          <?php endif; ?>
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="tab-compensation" data-bs-toggle="pill" data-bs-target="#pane-compensation" type="button" role="tab">
          <i class="bi bi-credit-card-2-front"></i> Compensation & Banking
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="tab-audit" data-bs-toggle="pill" data-bs-target="#pane-audit" type="button" role="tab">
          <i class="bi bi-clock-history"></i> Activity & Security Audit
          <?php if(!empty($userLogs)): ?>
            <span class="badge bg-secondary ms-1"><?= count($userLogs) ?></span>
          <?php endif; ?>
        </button>
      </li>
    </ul>

    <!-- 4. TAB CONTENTS -->
    <div class="tab-content" id="empProfileTabContent">

      <!-- TAB 1: OVERVIEW & CAREER DETAILS -->
      <div class="tab-pane fade show active" id="pane-overview" role="tabpanel">
        <div class="row g-4">
          <!-- Left Column: Employment Specifications -->
          <div class="col-lg-7">
            <!-- Employment Details Card -->
            <div class="emp-card">
              <div class="emp-card-header">
                <h5 class="emp-card-title">
                  <i class="bi bi-briefcase text-primary"></i> Employment Specifications
                </h5>
                <span class="badge bg-light text-secondary border">Corporate ID: <?= e($emp['emp_code']) ?></span>
              </div>
              <div class="emp-card-body">
                <div class="emp-data-grid">
                  <!-- Employee Code -->
                  <div class="emp-data-tile">
                    <div class="emp-tile-icon bg-primary bg-opacity-10 text-primary">
                      <i class="bi bi-hash"></i>
                    </div>
                    <div class="emp-tile-content">
                      <div class="emp-tile-label">Employee Code</div>
                      <div class="emp-tile-value monospace">
                        <?= e($emp['emp_code']) ?>
                        <button class="btn-copy-chip" onclick="copyToClipboard('<?= e($emp['emp_code']) ?>', this)" title="Copy Code">
                          <i class="bi bi-copy"></i>
                        </button>
                      </div>
                    </div>
                  </div>

                  <!-- Designation -->
                  <div class="emp-data-tile">
                    <div class="emp-tile-icon bg-info bg-opacity-10 text-info">
                      <i class="bi bi-award"></i>
                    </div>
                    <div class="emp-tile-content">
                      <div class="emp-tile-label">Designation</div>
                      <div class="emp-tile-value"><?= e($emp['designation'] ?: '—') ?></div>
                    </div>
                  </div>

                  <!-- Department -->
                  <div class="emp-data-tile">
                    <div class="emp-tile-icon bg-purple bg-opacity-10 text-indigo" style="background:#f3e8ff; color:#7e22ce;">
                      <i class="bi bi-diagram-3"></i>
                    </div>
                    <div class="emp-tile-content">
                      <div class="emp-tile-label">Department</div>
                      <div class="emp-tile-value"><?= e($emp['department'] ?: '—') ?></div>
                    </div>
                  </div>

                  <!-- Assigned Branch -->
                  <div class="emp-data-tile">
                    <div class="emp-tile-icon bg-warning bg-opacity-10 text-warning">
                      <i class="bi bi-building"></i>
                    </div>
                    <div class="emp-tile-content">
                      <div class="emp-tile-label">Assigned Branch</div>
                      <div class="emp-tile-value"><?= e($emp['branch'] ?: 'Head Office (Primary)') ?></div>
                    </div>
                  </div>

                  <!-- Date of Joining -->
                  <div class="emp-data-tile">
                    <div class="emp-tile-icon bg-success bg-opacity-10 text-success">
                      <i class="bi bi-calendar-check"></i>
                    </div>
                    <div class="emp-tile-content">
                      <div class="emp-tile-label">Joining Date</div>
                      <div class="emp-tile-value"><?= !empty($emp['join_date']) && $emp['join_date'] !== '0000-00-00' ? formatDate($emp['join_date']) : '—' ?></div>
                    </div>
                  </div>

                  <!-- Employment Status -->
                  <div class="emp-data-tile">
                    <div class="emp-tile-icon bg-secondary bg-opacity-10 text-secondary">
                      <i class="bi bi-activity"></i>
                    </div>
                    <div class="emp-tile-content">
                      <div class="emp-tile-label">Status</div>
                      <div class="emp-tile-value"><?= statusBadge($emp['status']) ?></div>
                    </div>
                  </div>
                </div>

                <!-- Reporting Hierarchy Section -->
                <div class="mt-4 pt-3 border-top">
                  <div class="emp-tile-label mb-2">Organizational Reporting Line</div>
                  <?php if($manager): ?>
                    <div class="emp-manager-card">
                      <div class="emp-mgr-profile">
                        <div class="emp-mgr-avatar">
                          <?= strtoupper(substr($manager['name'], 0, 2)) ?>
                        </div>
                        <div>
                          <div class="fw-bold text-dark fs-6"><?= e($manager['name']) ?></div>
                          <div class="text-muted small">
                            <?= e($manager['designation'] ?: 'Reporting Manager') ?> 
                            <span class="badge bg-light text-primary border font-monospace ms-1"><?= e($manager['emp_code']) ?></span>
                          </div>
                          <?php if($manager['email']): ?>
                            <div class="text-muted small mt-1"><i class="bi bi-envelope me-1"></i><?= e($manager['email']) ?></div>
                          <?php endif; ?>
                        </div>
                      </div>
                      <a href="<?= BASE_URL ?>/modules/employees/view.php?id=<?= $manager['id'] ?>" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-person me-1"></i>View Manager Profile
                      </a>
                    </div>
                  <?php else: ?>
                    <div class="p-3 bg-light rounded d-flex align-items-center gap-3 border">
                      <div class="text-primary fs-3"><i class="bi bi-star-fill text-warning"></i></div>
                      <div>
                        <div class="fw-bold text-dark">Top-Level Executive / Direct Management</div>
                        <div class="text-muted small">This role reports directly to Company Leadership or Executive Board.</div>
                      </div>
                    </div>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </div>

          <!-- Right Column: Contact & Residential Details -->
          <div class="col-lg-5">
            <div class="emp-card">
              <div class="emp-card-header">
                <h5 class="emp-card-title">
                  <i class="bi bi-person-lines-fill text-success"></i> Contact & Residential
                </h5>
              </div>
              <div class="emp-card-body">
                <!-- Direct Communication -->
                <div class="mb-4">
                  <div class="emp-tile-label mb-2">Direct Communication</div>
                  <div class="d-flex flex-column gap-3">
                    <!-- Email -->
                    <div class="emp-data-tile">
                      <div class="emp-tile-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-envelope-at-fill"></i>
                      </div>
                      <div class="emp-tile-content">
                        <div class="emp-tile-label">Corporate Email Address</div>
                        <div class="emp-tile-value">
                          <?php if($emp['email']): ?>
                            <a href="mailto:<?= e($emp['email']) ?>" class="text-primary text-decoration-none fw-semibold">
                              <?= e($emp['email']) ?>
                            </a>
                            <button class="btn-copy-chip" onclick="copyToClipboard('<?= e($emp['email']) ?>', this)" title="Copy Email">
                              <i class="bi bi-copy"></i>
                            </button>
                          <?php else: ?>
                            <span class="text-muted">Not Provided</span>
                          <?php endif; ?>
                        </div>
                      </div>
                    </div>

                    <!-- Phone -->
                    <div class="emp-data-tile">
                      <div class="emp-tile-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-telephone-inbound-fill"></i>
                      </div>
                      <div class="emp-tile-content">
                        <div class="emp-tile-label">Primary Mobile / Phone</div>
                        <div class="emp-tile-value">
                          <?php if($emp['phone']): ?>
                            <a href="tel:<?= e($emp['phone']) ?>" class="text-dark text-decoration-none fw-semibold font-monospace">
                              <?= e($emp['phone']) ?>
                            </a>
                            <button class="btn-copy-chip" onclick="copyToClipboard('<?= e($emp['phone']) ?>', this)" title="Copy Phone">
                              <i class="bi bi-copy"></i>
                            </button>
                          <?php else: ?>
                            <span class="text-muted">Not Provided</span>
                          <?php endif; ?>
                        </div>
                      </div>
                    </div>

                    <!-- Emergency Contact -->
                    <div class="emp-data-tile">
                      <div class="emp-tile-icon bg-danger bg-opacity-10 text-danger">
                        <i class="bi bi-heart-pulse-fill"></i>
                      </div>
                      <div class="emp-tile-content">
                        <div class="emp-tile-label">Emergency Contact</div>
                        <div class="emp-tile-value font-monospace">
                          <?= e($emp['emergency_contact'] ?: 'None Specified') ?>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Residential Address -->
                <div class="pt-3 border-top">
                  <div class="emp-tile-label mb-2">Residential Address</div>
                  <div class="p-3 bg-light rounded border">
                    <div class="d-flex align-items-start gap-2">
                      <i class="bi bi-geo-alt-fill text-danger fs-5 mt-1"></i>
                      <div>
                        <?php if(!empty($emp['address'])): ?>
                          <div class="fw-semibold text-dark lh-base"><?= nl2br(e($emp['address'])) ?></div>
                        <?php else: ?>
                          <span class="text-muted fst-italic">No residential address recorded on file.</span>
                        <?php endif; ?>
                      </div>
                    </div>
                  </div>
                </div>

              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- TAB 2: SYSTEM ACCESS & SECURITY -->
      <div class="tab-pane fade" id="pane-security" role="tabpanel">
        <?php if($linkedUser): ?>
          <div class="row g-4">
            <!-- User Account Credentials & Role Overview -->
            <div class="col-lg-12">
              <div class="emp-card">
                <div class="emp-card-header">
                  <h5 class="emp-card-title">
                    <i class="bi bi-shield-lock-fill text-primary"></i> System User Account & Credentials
                  </h5>
                  <?php if(isAdmin()): ?>
                    <a href="<?= BASE_URL ?>/modules/employees/edit.php?id=<?= $id ?>#system-access" class="btn btn-sm btn-outline-primary">
                      <i class="bi bi-gear me-1"></i>Configure Credentials & Permissions
                    </a>
                  <?php endif; ?>
                </div>
                <div class="emp-card-body">
                  <div class="row g-4 mb-4">
                    <div class="col-md-3 col-sm-6">
                      <div class="emp-data-tile">
                        <div class="emp-tile-icon bg-primary bg-opacity-10 text-primary">
                          <i class="bi bi-person-badge-fill"></i>
                        </div>
                        <div class="emp-tile-content">
                          <div class="emp-tile-label">Username</div>
                          <div class="emp-tile-value monospace text-primary">
                            <?= e($linkedUser['username']) ?>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="col-md-3 col-sm-6">
                      <div class="emp-data-tile">
                        <div class="emp-tile-icon bg-indigo bg-opacity-10 text-indigo" style="background:#e0e7ff; color:#4338ca;">
                          <i class="bi bi-shield-check"></i>
                        </div>
                        <div class="emp-tile-content">
                          <div class="emp-tile-label">Assigned Role</div>
                          <div class="emp-tile-value">
                            <span class="badge <?= in_array($linkedUser['role_slug'], ['super_admin','admin']) ? 'bg-danger' : 'bg-primary' ?> px-2 py-1">
                              <?= e($linkedUser['role_name']) ?>
                            </span>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="col-md-3 col-sm-6">
                      <div class="emp-data-tile">
                        <div class="emp-tile-icon bg-success bg-opacity-10 text-success">
                          <i class="bi bi-toggle-on"></i>
                        </div>
                        <div class="emp-tile-content">
                          <div class="emp-tile-label">Account Status</div>
                          <div class="emp-tile-value">
                            <?php if($emp['status'] !== 'active'): ?>
                              <span class="badge bg-danger"><i class="bi bi-slash-circle me-1"></i>Disabled (Employee <?= ucfirst($emp['status']) ?>)</span>
                            <?php elseif($linkedUser['is_active']): ?>
                              <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Active & Enabled</span>
                            <?php else: ?>
                              <span class="badge bg-warning text-dark"><i class="bi bi-pause-circle me-1"></i>Suspended</span>
                            <?php endif; ?>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="col-md-3 col-sm-6">
                      <div class="emp-data-tile">
                        <div class="emp-tile-icon bg-secondary bg-opacity-10 text-secondary">
                          <i class="bi bi-envelope-check"></i>
                        </div>
                        <div class="emp-tile-content">
                          <div class="emp-tile-label">Authentication Email</div>
                          <div class="emp-tile-value text-truncate"><?= e($linkedUser['email']) ?></div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <!-- Granular Action Rights (CRUD) -->
                  <div class="p-3 bg-light rounded border mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                      <div class="emp-tile-label text-dark mb-0"><i class="bi bi-sliders me-1"></i>Functional Action Permissions (CRUD Rights)</div>
                      <span class="small text-muted">Defines execution capability on permitted resources</span>
                    </div>
                    <div class="d-flex flex-wrap gap-2 pt-1">
                      <?php 
                      $allPossibleRights = ['Read', 'Write', 'Modify', 'Delete', 'View', 'Approve'];
                      $activeRights = json_decode($linkedUser['access_rights'] ?? '["Read","View"]', true) ?: ['Read', 'View'];
                      foreach($allPossibleRights as $r): 
                        $hasRight = in_array($r, $activeRights);
                      ?>
                        <span class="badge <?= $hasRight ? 'bg-primary' : 'bg-white text-muted border border-dashed' ?> px-3 py-2 fs-7 d-inline-flex align-items-center gap-1">
                          <i class="bi <?= $hasRight ? 'bi-check2-circle' : 'bi-dash-circle' ?>"></i>
                          <?= e($r) ?>
                        </span>
                      <?php endforeach; ?>
                    </div>
                  </div>

                  <!-- Categorized Module Access Matrix -->
                  <div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                      <div>
                        <h6 class="fw-bold text-dark mb-1"><i class="bi bi-grid-fill text-primary me-2"></i>Module Access Matrix</h6>
                        <div class="text-muted small">Granular system modules provisioned for this employee.</div>
                      </div>
                      <?php 
                      $userModuleAccess = json_decode($linkedUser['module_access'] ?? '[]', true);
                      $isFullAccess = empty($userModuleAccess) || in_array($linkedUser['role_slug'], ['super_admin']);
                      ?>
                      <div>
                        <?php if($isFullAccess): ?>
                          <span class="badge bg-success-subtle text-success border border-success px-3 py-2">
                            <i class="bi bi-unlock-fill me-1"></i>Unrestricted Full Access
                          </span>
                        <?php else: ?>
                          <span class="badge bg-primary-subtle text-primary border border-primary px-3 py-2">
                            <?= count($userModuleAccess) ?> Modules Provisioned
                          </span>
                        <?php endif; ?>
                      </div>
                    </div>

                    <!-- Category Groups -->
                    <?php foreach($moduleCatalog as $catTitle => $modules): ?>
                      <div class="emp-module-cat">
                        <div class="emp-module-cat-title">
                          <?= e($catTitle) ?>
                        </div>
                        <div class="emp-module-grid">
                          <?php foreach($modules as $slug => $meta): 
                            $isEnabled = $isFullAccess || in_array($slug, (array)$userModuleAccess);
                          ?>
                            <div class="emp-module-badge-card <?= $isEnabled ? 'enabled' : 'disabled' ?>">
                              <div class="emp-mod-info">
                                <div class="emp-mod-icon" style="background: <?= $isEnabled ? $meta['color'].'15' : '#f1f5f9' ?>; color: <?= $isEnabled ? $meta['color'] : '#94a3b8' ?>;">
                                  <i class="bi <?= $meta['icon'] ?>"></i>
                                </div>
                                <span class="emp-mod-name"><?= e($meta['name']) ?></span>
                              </div>
                              <div>
                                <?php if($isEnabled): ?>
                                  <i class="bi bi-check-circle-fill text-success fs-6" title="Access Granted"></i>
                                <?php else: ?>
                                  <i class="bi bi-slash-circle text-muted fs-6" title="Restricted"></i>
                                <?php endif; ?>
                              </div>
                            </div>
                          <?php endforeach; ?>
                        </div>
                      </div>
                    <?php endforeach; ?>
                  </div>

                  <!-- Workstation & Network Policies -->
                  <div class="mt-4 pt-4 border-top">
                    <h6 class="fw-bold text-dark mb-3"><i class="bi bi-hdd-network-fill text-info me-2"></i>Workstation & Network Policies</h6>
                    <div class="row g-3">
                      <div class="col-md-4">
                        <div class="p-3 bg-light rounded border">
                          <div class="emp-tile-label">Assigned Workstation</div>
                          <div class="fw-bold text-dark font-monospace"><?= e($linkedUser['workstation_id'] ?: 'Any Standard Workstation') ?></div>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="p-3 bg-light rounded border">
                          <div class="emp-tile-label">VPN / Remote Access</div>
                          <div>
                            <?php if(!empty($linkedUser['vpn_access'])): ?>
                              <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1"><i class="bi bi-shield-check me-1"></i>Allowed Remotely</span>
                            <?php else: ?>
                              <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1"><i class="bi bi-building-lock me-1"></i>Office LAN Only</span>
                            <?php endif; ?>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="p-3 bg-light rounded border">
                          <div class="emp-tile-label">IP Whitelisting</div>
                          <div>
                            <?php if(!empty($linkedUser['device_restriction'])): ?>
                              <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1"><i class="bi bi-geo-alt-fill me-1"></i>IP Restrict Active</span>
                            <?php else: ?>
                              <span class="badge bg-light text-secondary border px-2 py-1">Standard / Dynamic</span>
                            <?php endif; ?>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                </div>
              </div>
            </div>
          </div>
        <?php else: ?>
          <!-- Empty State: No User Account -->
          <div class="emp-card text-center py-5">
            <div class="emp-card-body">
              <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-secondary bg-opacity-10 text-secondary fs-1 mb-3" style="width:80px;height:80px;">
                <i class="bi bi-person-lock"></i>
              </div>
              <h5 class="fw-bold text-dark">No CRM User Account Provisioned</h5>
              <p class="text-muted mx-auto mb-4" style="max-width: 500px;">
                This employee record currently has no associated CRM login credentials. They cannot authenticate into the system or access client modules.
              </p>
              <?php if(isAdmin()): ?>
                <a href="<?= BASE_URL ?>/modules/employees/edit.php?id=<?= $id ?>#system-access" class="btn btn-primary px-4">
                  <i class="bi bi-plus-lg me-1"></i>Provision System User Credentials
                </a>
              <?php endif; ?>
            </div>
          </div>
        <?php endif; ?>
      </div>

      <!-- TAB 3: COMPENSATION & BANKING -->
      <div class="tab-pane fade" id="pane-compensation" role="tabpanel">
        <div class="row g-4">
          <!-- Left: Salary Structure -->
          <div class="col-lg-6">
            <div class="emp-card h-100">
              <div class="emp-card-header">
                <h5 class="emp-card-title">
                  <i class="bi bi-cash-stack text-success"></i> Remuneration & Payroll Structure
                </h5>
                <span class="badge bg-light text-dark border">Currency: <?= defined('CURRENCY_CODE') ? CURRENCY_CODE : 'INR' ?></span>
              </div>
              <div class="emp-card-body">
                <?php if((float)$emp['salary'] > 0): ?>
                  <div class="p-4 rounded-3 text-center mb-4" style="background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); border: 1px solid #bbf7d0;">
                    <div class="text-success text-uppercase fw-bold small mb-1" style="letter-spacing: 0.8px;">Base Compensation Rate</div>
                    <div class="display-6 fw-bold text-success mb-1">
                      <?= formatCurrency($emp['salary']) ?>
                    </div>
                    <div class="text-muted fw-semibold">
                      Calculated on a <strong><?= ucfirst($emp['salary_type'] ?? 'monthly') ?></strong> disbursement basis
                    </div>
                  </div>

                  <div class="emp-data-grid">
                    <div class="emp-data-tile">
                      <div class="emp-tile-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-clock-history"></i>
                      </div>
                      <div class="emp-tile-content">
                        <div class="emp-tile-label">Disbursement Cycle</div>
                        <div class="emp-tile-value"><?= ucfirst($emp['salary_type'] ?? 'monthly') ?></div>
                      </div>
                    </div>

                    <div class="emp-data-tile">
                      <div class="emp-tile-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-graph-up"></i>
                      </div>
                      <div class="emp-tile-content">
                        <div class="emp-tile-label">Annualized Est.</div>
                        <div class="emp-tile-value">
                          <?php 
                          $freq = $emp['salary_type'] ?? 'monthly';
                          $annual = (float)$emp['salary'];
                          if ($freq === 'monthly') $annual *= 12;
                          elseif ($freq === 'weekly') $annual *= 52;
                          elseif ($freq === 'daily') $annual *= 260;
                          elseif ($freq === 'hourly') $annual *= 2080;
                          echo formatCurrency($annual);
                          ?>
                        </div>
                      </div>
                    </div>
                  </div>
                <?php else: ?>
                  <div class="p-4 bg-light rounded text-center border mb-3">
                    <i class="bi bi-shield-lock fs-2 text-muted mb-2 d-block"></i>
                    <h6 class="fw-bold text-dark mb-1">Executive Discretion / Undisclosed</h6>
                    <p class="text-muted small mb-3">No base compensation rate is entered on this profile record.</p>
                    <?php if(isAdmin()): ?>
                      <a href="<?= BASE_URL ?>/modules/employees/edit.php?id=<?= $id ?>" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-pencil me-1"></i>Configure Remuneration
                      </a>
                    <?php endif; ?>
                  </div>
                <?php endif; ?>
              </div>
            </div>
          </div>

          <!-- Right: Banking Information -->
          <div class="col-lg-6">
            <div class="emp-card h-100">
              <div class="emp-card-header">
                <h5 class="emp-card-title">
                  <i class="bi bi-bank2 text-primary"></i> Bank Account & Payout Details
                </h5>
              </div>
              <div class="emp-card-body">
                <div class="d-flex flex-column gap-3">
                  <!-- Bank Name -->
                  <div class="emp-data-tile">
                    <div class="emp-tile-icon bg-primary bg-opacity-10 text-primary">
                      <i class="bi bi-building-check"></i>
                    </div>
                    <div class="emp-tile-content">
                      <div class="emp-tile-label">Bank Institution</div>
                      <div class="emp-tile-value"><?= e($emp['bank_name'] ?: 'Not Specified') ?></div>
                    </div>
                  </div>

                  <!-- Account Number with Mask / Reveal -->
                  <div class="emp-data-tile">
                    <div class="emp-tile-icon bg-info bg-opacity-10 text-info">
                      <i class="bi bi-credit-card-2-front-fill"></i>
                    </div>
                    <div class="emp-tile-content">
                      <div class="emp-tile-label">Account Number</div>
                      <div class="emp-tile-value monospace d-flex align-items-center justify-content-between">
                        <?php if(!empty($emp['bank_account'])): ?>
                          <span id="bankAcctDisplay" data-raw="<?= e($emp['bank_account']) ?>" data-masked="<?= '•••• •••• •••• ' . substr($emp['bank_account'], -4) ?>">
                            <?= '•••• •••• •••• ' . substr($emp['bank_account'], -4) ?>
                          </span>
                          <div>
                            <button type="button" class="btn btn-sm btn-light border py-0 px-2" id="toggleMaskBtn" onclick="toggleAccountMask()" title="Show/Hide">
                              <i class="bi bi-eye" id="toggleMaskIcon"></i>
                            </button>
                            <button class="btn-copy-chip ms-2" onclick="copyToClipboard('<?= e($emp['bank_account']) ?>', this)" title="Copy Account">
                              <i class="bi bi-copy"></i>
                            </button>
                          </div>
                        <?php else: ?>
                          <span class="text-muted">Not Provided</span>
                        <?php endif; ?>
                      </div>
                    </div>
                  </div>

                  <!-- IFSC Code -->
                  <div class="emp-data-tile">
                    <div class="emp-tile-icon bg-warning bg-opacity-10 text-warning">
                      <i class="bi bi-upc-scan"></i>
                    </div>
                    <div class="emp-tile-content">
                      <div class="emp-tile-label">IFSC Code / Branch Identifier</div>
                      <div class="emp-tile-value monospace">
                        <?= e($emp['bank_ifsc'] ?: 'Not Specified') ?>
                        <?php if(!empty($emp['bank_ifsc'])): ?>
                          <button class="btn-copy-chip" onclick="copyToClipboard('<?= e($emp['bank_ifsc']) ?>', this)" title="Copy IFSC">
                            <i class="bi bi-copy"></i>
                          </button>
                        <?php endif; ?>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="mt-4 p-3 bg-light rounded small text-muted border">
                  <i class="bi bi-shield-check text-success me-1"></i>
                  Bank account credentials are used exclusively for automated direct payroll generation and invoice disbursements.
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- TAB 4: SECURITY AUDIT & ACTIVITY LOGS -->
      <div class="tab-pane fade" id="pane-audit" role="tabpanel">
        <div class="emp-card">
          <div class="emp-card-header">
            <h5 class="emp-card-title">
              <i class="bi bi-shield-check text-info"></i> Security Telemetry & Access History
            </h5>
            <span class="badge bg-light text-muted border">Real-time Telemetry</span>
          </div>
          <div class="emp-card-body">
            <!-- Telemetry Metrics -->
            <?php if($linkedUser): ?>
              <div class="emp-telemetry-grid">
                <div class="emp-telem-box">
                  <div class="telem-label">Last Successful Login</div>
                  <div class="telem-val">
                    <?= $linkedUser['last_login'] ? formatDate($linkedUser['last_login']) . ' ' . date('H:i', strtotime($linkedUser['last_login'])) : 'Never' ?>
                  </div>
                </div>

                <div class="emp-telem-box">
                  <div class="telem-label">Origin IP Address</div>
                  <div class="telem-val font-monospace">
                    <?= e($linkedUser['last_login_ip'] ?: '127.0.0.1') ?>
                  </div>
                </div>

                <div class="emp-telem-box">
                  <div class="telem-label">Failed Password Attempts</div>
                  <div class="telem-val <?= ($linkedUser['login_attempts'] ?? 0) > 0 ? 'text-danger' : 'text-success' ?>">
                    <?= (int)($linkedUser['login_attempts'] ?? 0) ?>
                  </div>
                </div>

                <div class="emp-telem-box">
                  <div class="telem-label">Account Lock Status</div>
                  <div class="telem-val <?= !empty($linkedUser['locked_until']) && strtotime($linkedUser['locked_until']) > time() ? 'text-danger' : 'text-success' ?>">
                    <?= !empty($linkedUser['locked_until']) && strtotime($linkedUser['locked_until']) > time() ? 'Locked Out' : 'Normal / Unlocked' ?>
                  </div>
                </div>
              </div>
            <?php endif; ?>

            <!-- Activity Logs Table -->
            <div>
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-clock-history me-1"></i>Recent User Activity Audit Trail</h6>
                <span class="text-muted small">Showing recent actions executed by this identity</span>
              </div>

              <?php if(!empty($userLogs)): ?>
                <div class="table-responsive">
                  <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                      <tr>
                        <th style="width: 180px;">Timestamp</th>
                        <th style="width: 130px;">Action</th>
                        <th>Description & Details</th>
                        <th style="width: 130px;">IP Address</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php foreach($userLogs as $l): ?>
                        <tr>
                          <td class="small text-muted">
                            <i class="bi bi-calendar3 me-1"></i><?= formatDateTime($l['created_at']) ?>
                          </td>
                          <td>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 font-monospace">
                              <?= e($l['action']) ?>
                            </span>
                          </td>
                          <td class="small fw-medium text-dark">
                            <?= e($l['description']) ?>
                          </td>
                          <td class="small font-monospace text-muted">
                            <?= e($l['ip_address'] ?: '—') ?>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>
              <?php else: ?>
                <div class="p-4 bg-light rounded text-center border">
                  <i class="bi bi-journal-text fs-2 text-muted mb-2 d-block"></i>
                  <div class="fw-semibold text-dark">No Activity Logs Found</div>
                  <div class="text-muted small">No recent transaction or session logs recorded for this employee profile yet.</div>
                </div>
              <?php endif; ?>
            </div>

          </div>
        </div>
      </div>

    </div><!-- /.tab-content -->

  </div><!-- /.page-content -->
</div><!-- /.main-content -->

<!-- Interactive Scripts for Copy & Mask -->
<script>
function copyToClipboard(text, btnElement) {
  if (!text) return;
  navigator.clipboard.writeText(text).then(function() {
    const originalHtml = btnElement.innerHTML;
    btnElement.innerHTML = '<i class="bi bi-check-lg text-success"></i>';
    btnElement.setAttribute('title', 'Copied!');
    setTimeout(() => {
      btnElement.innerHTML = originalHtml;
    }, 1500);
  }).catch(function() {
    // fallback
    const tempInput = document.createElement('input');
    tempInput.value = text;
    document.body.appendChild(tempInput);
    tempInput.select();
    document.execCommand('copy');
    document.body.removeChild(tempInput);
  });
}

let isAcctMasked = true;
function toggleAccountMask() {
  const display = document.getElementById('bankAcctDisplay');
  const icon = document.getElementById('toggleMaskIcon');
  if (!display) return;
  
  if (isAcctMasked) {
    display.textContent = display.getAttribute('data-raw');
    if(icon) {
      icon.classList.remove('bi-eye');
      icon.classList.add('bi-eye-slash');
    }
    isAcctMasked = false;
  } else {
    display.textContent = display.getAttribute('data-masked');
    if(icon) {
      icon.classList.remove('bi-eye-slash');
      icon.classList.add('bi-eye');
    }
    isAcctMasked = true;
  }
}
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
