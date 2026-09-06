<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
requireLogin();
requireRole(['super_admin', 'admin']);

$pageTitle = 'Manage System Users';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add') {
        // Disallow standalone user creation
        setFlash('warning', 'Standalone user creation is disabled. Please create system users exclusively through Employee records.');
        header('Location: ' . BASE_URL . '/modules/employees/create.php');
        exit;
    } elseif ($_POST['action'] === 'reset_password') {
        $id = (int)$_POST['id'];
        $customPass = trim($_POST['new_password'] ?? '');
        $passToSet = !empty($customPass) ? $customPass : 'password123';
        if (strlen($passToSet) < 6) {
            setFlash('danger', 'Password must be at least 6 characters.');
        } else {
            $newPass = password_hash($passToSet, PASSWORD_DEFAULT);
            db()->prepare("UPDATE users SET password = ?, login_attempts = 0, locked_until = NULL WHERE id = ?")->execute([$newPass, $id]);
            setFlash('success', 'Password reset successfully' . ($customPass ? ' (Custom password set).' : ' to default: password123'));
            logActivity('settings', 'update', "Reset password for user ID: $id", $id);
        }
    } elseif ($_POST['action'] === 'unlock_account') {
        $id = (int)$_POST['id'];
        db()->prepare("UPDATE users SET login_attempts = 0, locked_until = NULL WHERE id = ?")->execute([$id]);
        logActivity('settings', 'update', "Unlocked account for user ID: $id", $id);
        setFlash('success', 'User account unlocked successfully.');
    } elseif ($_POST['action'] === 'create_missing_employee') {
        // Safe helper if an unlinked user is found
        $userId = (int)$_POST['user_id'];
        $uStmt = db()->prepare("SELECT * FROM users WHERE id = ?");
        $uStmt->execute([$userId]);
        $u = $uStmt->fetch();
        if ($u) {
            $empCode = 'EMP-' . str_pad($userId, 4, '0', STR_PAD_LEFT);
            $cCheck = db()->prepare("SELECT id FROM employees WHERE emp_code = ?");
            $cCheck->execute([$empCode]);
            if ($cCheck->fetch()) {
                $empCode = 'EMP-' . date('Y') . '-' . str_pad($userId, 3, '0', STR_PAD_LEFT);
            }
            $insEmp = db()->prepare("
                INSERT INTO employees (user_id, emp_code, name, email, phone, designation, department, join_date, status)
                VALUES (?, ?, ?, ?, ?, 'Administrator', 'Management', CURRENT_DATE, 'active')
            ");
            $insEmp->execute([$userId, $empCode, $u['name'], $u['email'], $u['phone']]);
            $newEmpId = db()->lastInsertId();
            logActivity('employees', 'create', "Created employee record for existing user ID $userId", $newEmpId);
            setFlash('success', "Linked Employee record created (Code: $empCode).");
        }
    } elseif ($_POST['action'] === 'delete') {
        $id = (int)$_POST['id'];
        if ($id === (int)$_SESSION['user_id']) {
            setFlash('danger', 'You cannot delete yourself.');
        } else {
            // Check if linked to an employee
            $empCheck = db()->prepare("SELECT id, name FROM employees WHERE user_id = ?");
            $empCheck->execute([$id]);
            $linkedEmp = $empCheck->fetch();

            if ($linkedEmp) {
                setFlash('danger', "User is linked to employee '{$linkedEmp['name']}'. Please delete or deactivate the user directly from Employee Management.");
            } else {
                try {
                    db()->prepare("DELETE FROM users WHERE id = ?")->execute([$id]);
                    logActivity('settings', 'delete', "Deleted unlinked user ID: $id", $id);
                    setFlash('success', 'User deleted successfully.');
                } catch (Exception $e) {
                    db()->prepare("UPDATE users SET is_active = 0 WHERE id = ?")->execute([$id]);
                    setFlash('warning', 'User could not be deleted due to historical transaction records (invoices/logs). The account has been deactivated instead.');
                }
            }
        }
    }
    header('Location: ' . BASE_URL . '/modules/settings/users.php');
    exit;
}

$users = db()->query("
    SELECT u.*, r.name AS role_name, r.slug AS role_slug,
           e.id AS employee_id, e.emp_code, e.name AS employee_name, e.department, e.status AS employee_status, e.branch
    FROM users u 
    JOIN roles r ON u.role_id = r.id 
    LEFT JOIN employees e ON e.user_id = u.id
    ORDER BY u.name ASC
")->fetchAll();

include __DIR__ . '/../../includes/header.php';
?>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>
<div class="main-content">
<div class="topbar">
  <button class="topbar-hamburger" id="hamburgerBtn"><i class="bi bi-list"></i></button>
  <div class="topbar-title">Manage Users</div>
</div>
<div class="page-content">
<?= flashHtml() ?>

<!-- Centralized Architecture Callout -->
<div class="alert alert-primary d-flex align-items-center justify-content-between flex-wrap gap-3 py-3 px-4 rounded-3 border-0 shadow-sm mb-4">
  <div class="d-flex align-items-center">
    <i class="bi bi-shield-check fs-2 me-3 text-primary"></i>
    <div>
      <h6 class="fw-bold mb-1">Centralized Identity & Access Management</h6>
      <div class="small text-muted">
        All System Users are now managed exclusively through <strong>Employee records</strong> (1 Employee = 1 System User). Standalone user creation is disabled to guarantee HR and access data integrity.
      </div>
    </div>
  </div>
  <a href="<?= BASE_URL ?>/modules/employees/create.php" class="btn btn-primary btn-sm px-3 shadow-sm text-nowrap">
    <i class="bi bi-person-plus-fill me-1"></i>Add Employee (with System Access)
  </a>
</div>

<div class="page-header">
  <div class="page-header-left">
    <h1>System Users</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/modules/dashboard/index.php">Home</a></li>
        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/modules/settings/index.php">Settings</a></li>
        <li class="breadcrumb-item active">Users</li>
      </ol>
    </nav>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= BASE_URL ?>/modules/employees/index.php" class="btn btn-outline-secondary">
      <i class="bi bi-people-fill me-1"></i>View All Employees
    </a>
    <a href="<?= BASE_URL ?>/modules/employees/create.php" class="btn btn-primary">
      <i class="bi bi-plus-lg me-1"></i>New Employee & User
    </a>
  </div>
</div>

<div class="table-wrapper">
  <div class="table-responsive">
    <table class="table crm-table align-middle mb-0">
      <thead>
        <tr>
          <th>User / Username</th>
          <th>Linked Employee</th>
          <th>Role</th>
          <th>Rights & Modules</th>
          <th>Workstation / Device</th>
          <th>Account Status</th>
          <th>Last Login</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($users as $u): ?>
        <tr>
          <td>
            <div class="fw-bold text-dark"><?= e($u['name']) ?></div>
            <div class="small font-monospace text-primary"><i class="bi bi-at"></i><?= e($u['username'] ?: '—') ?></div>
            <div class="small text-muted"><?= e($u['email']) ?></div>
          </td>
          <td>
            <?php if($u['employee_id']): ?>
              <a href="<?= BASE_URL ?>/modules/employees/view.php?id=<?= $u['employee_id'] ?>" class="fw-semibold text-decoration-none">
                <span class="badge bg-light text-primary border font-monospace me-1"><?= e($u['emp_code']) ?></span>
                <?= e($u['employee_name']) ?>
              </a>
              <div class="small text-muted"><?= e($u['department'] ?: 'General') ?> &bull; <?= e($u['branch'] ?: 'Head Office') ?></div>
            <?php else: ?>
              <span class="badge bg-warning-subtle text-warning-emphasis mb-1">Not Linked</span>
              <form method="POST" class="d-inline">
                <input type="hidden" name="action" value="create_missing_employee">
                <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                <button type="submit" class="btn btn-sm btn-link p-0 text-decoration-none d-block small" title="Create Employee record">
                  + Create Profile
                </button>
              </form>
            <?php endif; ?>
          </td>
          <td>
            <span class="badge <?= in_array($u['role_slug']??'', ['super_admin','admin']) ? 'bg-danger' : 'bg-secondary' ?>">
              <?= e($u['role_name']) ?>
            </span>
          </td>
          <td>
            <?php 
            $rightsArr = json_decode($u['access_rights'] ?? '["Read","View"]', true);
            if(is_array($rightsArr)):
              foreach(array_slice($rightsArr, 0, 3) as $r): ?>
                <span class="badge bg-light text-dark border me-1" style="font-size: 0.65rem;"><?= e($r) ?></span>
              <?php endforeach;
              if(count($rightsArr) > 3): ?>
                <span class="badge bg-light text-muted border" style="font-size: 0.65rem;">+<?= count($rightsArr) - 3 ?></span>
              <?php endif;
            endif; ?>
          </td>
          <td>
            <?php if($u['workstation_id']): ?>
              <div class="small font-monospace fw-semibold"><i class="bi bi-display me-1 text-muted"></i><?= e($u['workstation_id']) ?></div>
            <?php endif; ?>
            <?php if($u['device_restriction']): ?>
              <span class="badge bg-warning-subtle text-warning-emphasis" style="font-size: 0.65rem;"><i class="bi bi-shield-lock me-1"></i>IP Restrict</span>
            <?php else: ?>
              <span class="text-muted small">Standard</span>
            <?php endif; ?>
          </td>
          <td>
            <?php if($u['employee_id'] && $u['employee_status'] !== 'active'): ?>
              <span class="badge bg-danger"><i class="bi bi-slash-circle me-1"></i>Disabled (Emp <?= ucfirst($u['employee_status']) ?>)</span>
            <?php elseif($u['is_active']): ?>
              <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Active</span>
            <?php else: ?>
              <span class="badge bg-warning text-dark"><i class="bi bi-pause-circle me-1"></i>Suspended</span>
            <?php endif; ?>
            <?php if(!empty($u['locked_until']) && strtotime($u['locked_until']) > time()): ?>
              <div class="badge bg-danger mt-1">Locked</div>
            <?php endif; ?>
          </td>
          <td>
            <div class="small"><?= $u['last_login'] ? formatDate($u['last_login']) . ' ' . date('H:i', strtotime($u['last_login'])) : 'Never' ?></div>
            <?php if($u['last_login_ip']): ?>
              <div class="small text-muted font-monospace"><?= e($u['last_login_ip']) ?></div>
            <?php endif; ?>
          </td>
          <td>
            <div class="d-flex gap-1">
              <?php if($u['employee_id']): ?>
                <a href="<?= BASE_URL ?>/modules/employees/edit.php?id=<?= $u['employee_id'] ?>#system-access" class="btn btn-sm btn-icon btn-outline-primary" title="Configure System Access in Employee Record">
                  <i class="bi bi-pencil"></i>
                </a>
              <?php endif; ?>

              <!-- Reset Password Trigger -->
              <button type="button" class="btn btn-sm btn-icon btn-outline-warning" data-bs-toggle="modal" data-bs-target="#resetPassModal<?= $u['id'] ?>" title="Reset Password">
                <i class="bi bi-key"></i>
              </button>

              <!-- Unlock Account if locked -->
              <?php if(!empty($u['locked_until']) && strtotime($u['locked_until']) > time()): ?>
                <form method="POST" class="d-inline" onsubmit="return confirm('Unlock user account?');">
                  <input type="hidden" name="action" value="unlock_account">
                  <input type="hidden" name="id" value="<?= $u['id'] ?>">
                  <button class="btn btn-sm btn-icon btn-outline-danger" title="Unlock Account"><i class="bi bi-unlock"></i></button>
                </form>
              <?php endif; ?>

              <?php if(!$u['employee_id'] && $u['id'] !== (int)$_SESSION['user_id']): ?>
                <form method="POST" class="d-inline" onsubmit="return confirm('Delete unlinked user?');">
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?= $u['id'] ?>">
                  <button class="btn btn-sm btn-icon btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                </form>
              <?php endif; ?>
            </div>
          </td>
        </tr>

        <!-- Reset Password Modal for User -->
        <div class="modal fade" id="resetPassModal<?= $u['id'] ?>" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
              <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="bi bi-key-fill text-warning me-2"></i>Reset Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <form method="POST">
                <input type="hidden" name="action" value="reset_password">
                <input type="hidden" name="id" value="<?= $u['id'] ?>">
                <div class="modal-body">
                  <p class="text-muted mb-3">
                    Resetting password for <strong><?= e($u['name']) ?></strong> (<code><?= e($u['username']) ?></code> / <code><?= e($u['email']) ?></code>).
                  </p>
                  <div class="mb-3">
                    <label class="form-label fw-semibold">New Password (leave blank for default: <code>password123</code>)</label>
                    <input type="password" name="new_password" class="form-control" placeholder="Default: password123">
                  </div>
                  <div class="alert alert-info py-2 small mb-0">
                    <i class="bi bi-info-circle me-1"></i>Resetting password will also clear any failed login lockouts for this user.
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                  <button type="submit" class="btn btn-warning"><i class="bi bi-check-lg me-1"></i>Confirm Reset</button>
                </div>
              </form>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

</div></div></div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
