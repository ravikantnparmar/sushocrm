<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
requireLogin();

$pageTitle = 'Employees';
$search = sanitize($_GET['search'] ?? '');
$status = sanitize($_GET['status'] ?? '');
$access = sanitize($_GET['access'] ?? '');
$page   = max(1,(int)($_GET['page'] ?? 1));
$per    = RECORDS_PER_PAGE;

$where = ['1=1']; $params = [];
if (!isAdmin()) {
    // Non-admins only see their own employee record matching their user_id or email
    $where[] = '(e.user_id = ? OR e.email = ?)';
    $params[] = $_SESSION['user_id'];
    $params[] = $_SESSION['user_email'];
}
if ($search) {
    $where[] = '(e.name LIKE ? OR e.emp_code LIKE ? OR e.email LIKE ? OR e.phone LIKE ? OR u.username LIKE ?)';
    $params = array_merge($params, ["%$search%","%$search%","%$search%","%$search%","%$search%"]);
}
if ($status) {
    $where[] = 'e.status = ?';
    $params[] = $status;
}
if ($access === 'with_login') {
    $where[] = 'e.user_id IS NOT NULL';
} elseif ($access === 'no_login') {
    $where[] = 'e.user_id IS NULL';
}
$whereStr = implode(' AND ', $where);

$countSql = "SELECT COUNT(*) FROM employees e LEFT JOIN users u ON e.user_id = u.id WHERE $whereStr";
$total = db()->prepare($countSql);
$total->execute($params);
$totalCount = $total->fetchColumn();

$pag = paginate($totalCount, $per, $page, BASE_URL.'/modules/employees/index.php?search='.urlencode($search).'&status='.urlencode($status).'&access='.urlencode($access));

$sql = "
    SELECT e.*, u.id AS system_user_id, u.username, u.is_active AS user_is_active, u.workstation_id,
           r.name AS role_name, r.slug AS role_slug,
           m.name AS manager_name
    FROM employees e
    LEFT JOIN users u ON e.user_id = u.id
    LEFT JOIN roles r ON u.role_id = r.id
    LEFT JOIN employees m ON e.reporting_manager_id = m.id
    WHERE $whereStr
    ORDER BY e.created_at DESC
    LIMIT $per OFFSET {$pag['offset']}
";
$stmt = db()->prepare($sql);
$stmt->execute($params);
$employees = $stmt->fetchAll();

include __DIR__ . '/../../includes/header.php';
?>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>
<div class="main-content">
<div class="topbar">
  <button class="topbar-hamburger" id="hamburgerBtn"><i class="bi bi-list"></i></button>
  <div class="topbar-title">Employees</div>
</div>
<div class="page-content">
<?= flashHtml() ?>
<div class="page-header">
  <div class="page-header-left">
    <h1>Employees</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/modules/dashboard/index.php">Home</a></li>
        <li class="breadcrumb-item active">Employees</li>
      </ol>
    </nav>
  </div>
  <?php if(isAdmin()): ?>
    <a href="<?= BASE_URL ?>/modules/employees/create.php" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Employee</a>
  <?php endif; ?>
</div>

<div class="table-wrapper">
  <div class="table-toolbar">
    <form method="GET" class="d-flex gap-2 flex-wrap">
      <div class="table-search">
        <i class="bi bi-search"></i>
        <input type="text" name="search" placeholder="Search name, code, email, username..." value="<?= e($search) ?>">
      </div>
      <select name="status" class="form-select form-select-sm" style="width:130px">
        <option value="">All Status</option>
        <option value="active" <?= $status==='active'?'selected':'' ?>>Active</option>
        <option value="inactive" <?= $status==='inactive'?'selected':'' ?>>Inactive</option>
        <option value="terminated" <?= $status==='terminated'?'selected':'' ?>>Terminated</option>
      </select>
      <select name="access" class="form-select form-select-sm" style="width:145px">
        <option value="">All System Access</option>
        <option value="with_login" <?= $access==='with_login'?'selected':'' ?>>With Login</option>
        <option value="no_login" <?= $access==='no_login'?'selected':'' ?>>No Login</option>
      </select>
      <button class="btn btn-sm btn-primary" type="submit"><i class="bi bi-search"></i></button>
      <?php if($search||$status||$access): ?><a href="<?= BASE_URL ?>/modules/employees/index.php" class="btn btn-sm btn-outline-secondary">Clear</a><?php endif; ?>
    </form>
    <span class="text-muted small align-self-center"><?= number_format($totalCount) ?> records</span>
  </div>
  <div class="table-responsive">
    <table class="table crm-table align-middle mb-0">
      <thead>
        <tr>
          <th>EMP Code</th>
          <th>Employee Details</th>
          <th>Department & Branch</th>
          <th>System User & Role</th>
          <th>Reporting Manager</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if(empty($employees)): ?>
          <tr><td colspan="7"><div class="empty-state"><i class="bi bi-people"></i><p>No employees found</p><a href="<?= BASE_URL ?>/modules/employees/create.php" class="btn btn-primary btn-sm">Add First Employee</a></div></td></tr>
        <?php else: foreach($employees as $emp): ?>
        <tr>
          <td>
            <span class="fw-bold text-primary font-monospace"><?= e($emp['emp_code']) ?></span>
            <div class="text-muted small"><?= $emp['join_date'] ? formatDate($emp['join_date']) : '' ?></div>
          </td>
          <td>
            <a href="<?= BASE_URL ?>/modules/employees/view.php?id=<?= $emp['id'] ?>" class="fw-semibold text-dark text-decoration-none d-block">
              <?= e($emp['name']) ?>
            </a>
            <div class="small text-muted">
              <?php if($emp['email']): ?><span><i class="bi bi-envelope me-1"></i><?= e($emp['email']) ?></span><?php endif; ?>
              <?php if($emp['phone']): ?><span class="ms-2"><i class="bi bi-telephone me-1"></i><?= e($emp['phone']) ?></span><?php endif; ?>
            </div>
          </td>
          <td>
            <div class="fw-semibold text-dark"><?= e($emp['designation'] ?: '—') ?></div>
            <div class="small text-muted"><?= e($emp['department'] ?: 'General') ?> &bull; <?= e($emp['branch'] ?: 'Head Office') ?></div>
          </td>
          <td>
            <?php if(!empty($emp['system_user_id'])): ?>
              <div class="d-flex align-items-center gap-1 mb-1">
                <span class="badge <?= in_array($emp['role_slug']??'', ['super_admin','admin']) ? 'bg-danger' : 'bg-primary' ?>">
                  <?= e($emp['role_name'] ?: 'User') ?>
                </span>
                <?php if($emp['status'] !== 'active'): ?>
                  <span class="badge bg-danger-subtle text-danger border border-danger-subtle" title="Login blocked due to employee status">Disabled</span>
                <?php elseif(!$emp['user_is_active']): ?>
                  <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Suspended</span>
                <?php else: ?>
                  <span class="badge bg-success-subtle text-success border border-success-subtle">Active</span>
                <?php endif; ?>
              </div>
              <div class="small font-monospace text-muted">
                <i class="bi bi-person-fill me-1"></i><?= e($emp['username']) ?>
                <?php if($emp['workstation_id']): ?><span class="ms-1 badge bg-light text-secondary border"><?= e($emp['workstation_id']) ?></span><?php endif; ?>
              </div>
            <?php else: ?>
              <span class="badge bg-light text-muted border">No Login Access</span>
            <?php endif; ?>
          </td>
          <td>
            <?php if($emp['manager_name']): ?>
              <span class="fw-semibold small text-dark"><i class="bi bi-person me-1 text-muted"></i><?= e($emp['manager_name']) ?></span>
            <?php else: ?>
              <span class="text-muted small">Direct / None</span>
            <?php endif; ?>
          </td>
          <td><?= statusBadge($emp['status']) ?></td>
          <td>
            <div class="d-flex gap-1">
              <a href="<?= BASE_URL ?>/modules/employees/view.php?id=<?= $emp['id'] ?>" class="btn btn-icon btn-sm btn-outline-info" title="View Profile"><i class="bi bi-eye"></i></a>
              <?php if(isAdmin()): ?>
                <a href="<?= BASE_URL ?>/modules/employees/edit.php?id=<?= $emp['id'] ?>" class="btn btn-icon btn-sm btn-outline-primary" title="Edit Employee & System Access"><i class="bi bi-pencil"></i></a>
                <a href="<?= BASE_URL ?>/modules/employees/delete.php?id=<?= $emp['id'] ?>" class="btn btn-icon btn-sm btn-outline-danger" data-confirm="Delete employee <?= e($emp['name']) ?>?" title="Delete"><i class="bi bi-trash"></i></a>
              <?php endif; ?>
            </div>
          </td>
        </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
  <?php if($pag['total_pages']>1): ?>
  <div class="d-flex justify-content-between align-items-center px-4 py-3 border-top">
    <small class="text-muted">Showing <?= $pag['offset']+1 ?>–<?= min($pag['offset']+$per,$totalCount) ?> of <?= $totalCount ?></small>
    <?= paginationHtml($pag) ?>
  </div>
  <?php endif; ?>
</div>
</div></div></div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
