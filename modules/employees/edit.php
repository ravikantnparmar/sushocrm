<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
requireLogin();
requireRole(['super_admin', 'admin']);

$id = (int)($_GET['id'] ?? 0);
$stmt = db()->prepare("SELECT * FROM employees WHERE id = ?");
$stmt->execute([$id]);
$emp = $stmt->fetch();
if (!$emp) {
    setFlash('danger', 'Employee record not found.');
    header('Location: ' . BASE_URL . '/modules/employees/index.php');
    exit;
}

// Fetch linked user if present
$linkedUser = null;
if (!empty($emp['user_id'])) {
    $stmtUser = db()->prepare("SELECT * FROM users WHERE id = ?");
    $stmtUser->execute([$emp['user_id']]);
    $linkedUser = $stmtUser->fetch();
}

$pageTitle = 'Edit Employee: ' . $emp['name'];
$errors = [];

// Available modules for granular access control
$allModules = [
    'prospects'   => 'Opportunities',
    'customers'   => 'Customers',
    'contacts'    => 'Contact',
    'quotations'  => 'Quotations',
    'orders'      => 'Orders',
    'invoices'    => 'Invoices',
    'products'    => 'Products & Services',
    'vendors'     => 'Vendors',
    'purchases'   => 'Purchases',
    'tasks'       => 'Tasks',
    'projects'    => 'Projects',
    'travels'     => 'Travel & Visits',
    'payments'    => 'Payments',
    'receipts'    => 'Receipts',
    'expenses'    => 'Expenses',
    'employees'   => 'Employees',
    'attendance'  => 'Attendance',
    'salary'      => 'Salary Management',
    'social'      => 'Social Hub (Organic Content)',
    'marketing'   => 'Campaign Hub (Paid Ads)',
    'reports'     => 'Analytics & Reports',
    'approvals'   => 'Approvals',
    'settings'    => 'System Settings'
];

// Handle specific actions: Password Reset and Account Unlock
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'reset_password' && $linkedUser) {
        $customPassword = trim($_POST['new_password'] ?? '');
        $passToSet = !empty($customPassword) ? $customPassword : 'password123';
        if (strlen($passToSet) < 6) {
            setFlash('danger', 'Password must be at least 6 characters.');
        } else {
            $passHash = password_hash($passToSet, PASSWORD_DEFAULT);
            db()->prepare("UPDATE users SET password = ?, login_attempts = 0, locked_until = NULL WHERE id = ?")->execute([$passHash, $linkedUser['id']]);
            logActivity('settings', 'update', "Reset password for user: {$linkedUser['username']} (Emp: {$emp['emp_code']})", $linkedUser['id']);
            setFlash('success', "Password successfully reset for '<strong>" . e($linkedUser['username']) . "</strong>' (" . ($customPassword ? 'Custom password set' : 'Default: password123') . ").");
        }
        header('Location: ' . BASE_URL . '/modules/employees/edit.php?id=' . $id . '#system-access');
        exit;
    }

    if ($_POST['action'] === 'unlock_account' && $linkedUser) {
        db()->prepare("UPDATE users SET login_attempts = 0, locked_until = NULL WHERE id = ?")->execute([$linkedUser['id']]);
        logActivity('settings', 'update', "Unlocked account for user: {$linkedUser['username']} (Emp: {$emp['emp_code']})", $linkedUser['id']);
        setFlash('success', "Account unlocked successfully. Login attempts reset to 0.");
        header('Location: ' . BASE_URL . '/modules/employees/edit.php?id=' . $id . '#system-access');
        exit;
    }
}

// Handle Full Employee & System Access Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['action'])) {
    // 1. Employee Details
    $emp_code          = sanitize($_POST['emp_code'] ?? '');
    $name              = sanitize($_POST['name'] ?? '');
    $email             = sanitize(strtolower($_POST['email'] ?? ''));
    $phone             = sanitize($_POST['phone'] ?? '');
    $designation       = sanitize($_POST['designation'] ?? '');
    $department        = sanitize($_POST['department'] ?? '');
    $branch            = sanitize($_POST['branch'] ?? '');
    $reporting_mgr_id  = !empty($_POST['reporting_manager_id']) ? (int)$_POST['reporting_manager_id'] : null;
    $join_date         = sanitize($_POST['join_date'] ?? '');
    $salary            = (float)($_POST['salary'] ?? 0);
    $salary_type       = sanitize($_POST['salary_type'] ?? 'monthly');
    $status            = sanitize($_POST['status'] ?? 'active');
    $address           = sanitize($_POST['address'] ?? '');
    $emergency_contact = sanitize($_POST['emergency_contact'] ?? '');
    $bank_name         = sanitize($_POST['bank_name'] ?? '');
    $bank_account      = sanitize($_POST['bank_account'] ?? '');
    $bank_ifsc         = sanitize($_POST['bank_ifsc'] ?? '');

    // 2. System Access Details
    $enableSystemAccess = !empty($_POST['enable_system_access']);
    $username           = sanitize(strtolower($_POST['username'] ?? ''));
    $new_password       = $_POST['new_password'] ?? '';
    $role_id            = (int)($_POST['role_id'] ?? 5);
    $account_status     = isset($_POST['account_status']) ? (int)$_POST['account_status'] : 1;
    $access_rights      = $_POST['access_rights'] ?? ['Read', 'View'];
    $selected_modules   = $_POST['module_access'] ?? [];
    $branch_access      = $_POST['branch_access'] ?? [];
    $primary_branch     = sanitize($_POST['primary_branch'] ?? $branch);
    $workstation_id     = sanitize($_POST['workstation_id'] ?? '');
    $device_restriction = !empty($_POST['device_restriction']) ? 1 : 0;
    $allowed_ips        = sanitize($_POST['allowed_ips'] ?? '');
    $vpn_access         = !empty($_POST['vpn_access']) ? 1 : 0;

    // Prevent employee being their own manager
    if ($reporting_mgr_id === $id) {
        $reporting_mgr_id = null;
    }

    if (!$name) $errors['name'] = 'Full Name is required.';
    if (!$emp_code) $errors['emp_code'] = 'Employee Code is required.';

    // Check Employee Code uniqueness
    $stmt = db()->prepare("SELECT id FROM employees WHERE emp_code = ? AND id != ?");
    $stmt->execute([$emp_code, $id]);
    if ($stmt->fetch()) {
        $errors['emp_code'] = 'Employee Code already exists.';
    }

    // Check Email uniqueness in employees
    if ($email) {
        $stmt = db()->prepare("SELECT id FROM employees WHERE email = ? AND id != ?");
        $stmt->execute([$email, $id]);
        if ($stmt->fetch()) {
            $errors['email'] = 'Email is already used by another employee.';
        }
    }

    // System Access Validation
    $userId = $linkedUser ? (int)$linkedUser['id'] : null;
    if ($enableSystemAccess) {
        if (empty($email)) {
            $errors['email'] = 'Email is required when System Access is enabled.';
        } else {
            $stmt = db()->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $stmt->execute([$email, $userId ?: 0]);
            if ($stmt->fetch()) {
                $errors['email'] = 'A user account with this email already exists.';
            }
        }

        if (empty($username)) {
            $errors['username'] = 'Username is required when System Access is enabled.';
        } elseif (!preg_match('/^[a-zA-Z0-9._-]{3,50}$/', $username)) {
            $errors['username'] = 'Username must be 3-50 alphanumeric characters, dots, underscores, or hyphens.';
        } else {
            $stmt = db()->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
            $stmt->execute([$username, $userId ?: 0]);
            if ($stmt->fetch()) {
                $errors['username'] = 'Username is already taken by another user.';
            }
        }

        if (!$userId && empty($new_password)) {
            $errors['new_password'] = 'Password is required to create a new user account.';
        } elseif (!empty($new_password) && strlen($new_password) < 6) {
            $errors['new_password'] = 'Password must be at least 6 characters.';
        }
    }

    if (empty($errors)) {
        db()->beginTransaction();
        try {
            $rightsJson = json_encode(array_values((array)$access_rights));
            $modulesJson = json_encode(array_values((array)$selected_modules));
            $branchAccessJson = json_encode(array_values((array)$branch_access));

            // Determine user is_active status:
            // CRITICAL BUSINESS RULE: If employee is inactive or terminated, login MUST be disabled (is_active = 0)
            if ($status !== 'active') {
                $finalUserActive = 0;
            } else {
                $finalUserActive = $enableSystemAccess ? $account_status : 0;
            }

            if ($linkedUser) {
                // Existing user record update
                if ($enableSystemAccess) {
                    $updSql = "UPDATE users SET username = ?, name = ?, email = ?, role_id = ?, is_active = ?, access_rights = ?, module_access = ?, branch_access = ?, primary_branch = ?, workstation_id = ?, device_restriction = ?, allowed_ips = ?, vpn_access = ?";
                    $updParams = [
                        $username, $name, $email, $role_id, $finalUserActive,
                        $rightsJson, $modulesJson, $branchAccessJson, $primary_branch,
                        $workstation_id, $device_restriction, $allowed_ips, $vpn_access
                    ];

                    if (!empty($new_password)) {
                        $updSql .= ", password = ?";
                        $updParams[] = password_hash($new_password, PASSWORD_DEFAULT);
                    }
                    $updSql .= " WHERE id = ?";
                    $updParams[] = $linkedUser['id'];

                    db()->prepare($updSql)->execute($updParams);
                    logActivity('settings', 'update', "Updated system user credentials & permissions for: $username ($email)", $linkedUser['id']);
                } else {
                    // System access turned OFF: disable user login
                    db()->prepare("UPDATE users SET is_active = 0 WHERE id = ?")->execute([$linkedUser['id']]);
                    logActivity('settings', 'update', "Disabled system access for user ID: {$linkedUser['id']}", $linkedUser['id']);
                }
            } elseif ($enableSystemAccess) {
                // Newly provisioning a user account for an existing employee
                $passHash = password_hash($new_password ?: 'password123', PASSWORD_DEFAULT);
                $stmtUser = db()->prepare("
                    INSERT INTO users (
                        username, name, email, password, role_id, is_active,
                        access_rights, module_access, branch_access, primary_branch,
                        workstation_id, device_restriction, allowed_ips, vpn_access
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $stmtUser->execute([
                    $username, $name, $email, $passHash, $role_id, $finalUserActive,
                    $rightsJson, $modulesJson, $branchAccessJson, $primary_branch,
                    $workstation_id, $device_restriction, $allowed_ips, $vpn_access
                ]);
                $userId = (int)db()->lastInsertId();
                logActivity('settings', 'create', "Provisioned system user account: $username ($email)", $userId);
            }

            // Update employee record
            $stmtEmp = db()->prepare("
                UPDATE employees SET
                    user_id = ?, emp_code = ?, name = ?, email = ?, phone = ?,
                    designation = ?, department = ?, branch = ?, reporting_manager_id = ?,
                    join_date = ?, salary = ?, salary_type = ?, status = ?, address = ?,
                    emergency_contact = ?, bank_name = ?, bank_account = ?, bank_ifsc = ?
                WHERE id = ?
            ");
            $stmtEmp->execute([
                $userId, $emp_code, $name, $email, $phone,
                $designation, $department, $branch, $reporting_mgr_id,
                $join_date ?: null, $salary, $salary_type, $status, $address,
                $emergency_contact, $bank_name, $bank_account, $bank_ifsc,
                $id
            ]);
            logActivity('employees', 'update', "Updated employee record: $name ($emp_code)", $id);

            db()->commit();
            setFlash('success', "Employee '<strong>" . e($name) . "</strong>' updated successfully" . ($status !== 'active' ? ' (User login automatically disabled due to ' . e($status) . ' status).' : '.'));
            header('Location: ' . BASE_URL . '/modules/employees/view.php?id=' . $id);
            exit;
        } catch (Exception $e) {
            db()->rollBack();
            $errors['general'] = 'Database update failed: ' . $e->getMessage();
        }
    }
}

// Fetch lookups
$roles = db()->query("SELECT id, name, slug FROM roles ORDER BY id ASC")->fetchAll();
$branches = db()->query("SELECT id, code, name, city FROM branches WHERE is_active = 1 ORDER BY name ASC")->fetchAll();
$managers = db()->prepare("SELECT id, emp_code, name, designation FROM employees WHERE status = 'active' AND id != ? ORDER BY name ASC");
$managers->execute([$id]);
$managersList = $managers->fetchAll();

// Fetch recent activity logs for this user if user exists
$userLogs = [];
if ($linkedUser) {
    $stmtLogs = db()->prepare("SELECT * FROM activity_logs WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
    $stmtLogs->execute([$linkedUser['id']]);
    $userLogs = $stmtLogs->fetchAll();
}

// Prepopulate variables
$empStatus       = $_POST['status'] ?? $emp['status'];
$hasUserAccount  = (bool)$linkedUser;
$userActiveState = $linkedUser ? (int)$linkedUser['is_active'] : 1;
$userRole        = $linkedUser ? (int)$linkedUser['role_id'] : 5;
$userName        = $linkedUser ? ($linkedUser['username'] ?? '') : '';
$userRights      = $linkedUser ? (json_decode($linkedUser['access_rights'] ?? '["Read","View"]', true) ?: ['Read', 'View']) : ['Read', 'View'];
$userModules     = $linkedUser ? (json_decode($linkedUser['module_access'] ?? '[]', true) ?: array_keys($allModules)) : array_keys($allModules);
$userBranches    = $linkedUser ? (json_decode($linkedUser['branch_access'] ?? '[]', true) ?: []) : [];
$userPrimaryBr   = $linkedUser ? ($linkedUser['primary_branch'] ?? $emp['branch']) : $emp['branch'];
$workstationId   = $linkedUser ? ($linkedUser['workstation_id'] ?? '') : '';
$deviceRestrict  = $linkedUser ? (int)($linkedUser['device_restriction'] ?? 0) : 0;
$allowedIps      = $linkedUser ? ($linkedUser['allowed_ips'] ?? '') : '';
$vpnAccess       = $linkedUser ? (int)($linkedUser['vpn_access'] ?? 1) : 1;

include __DIR__ . '/../../includes/header.php';
?>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>
<div class="main-content">
<div class="topbar">
  <button class="topbar-hamburger" id="hamburgerBtn"><i class="bi bi-list"></i></button>
  <div class="topbar-title">Edit Employee</div>
</div>
<div class="page-content">
<?= flashHtml() ?>
<?php if(isset($errors['general'])): ?><div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i><?= e($errors['general']) ?></div><?php endif; ?>

<style>
.emp-edit-wrapper .crm-card {
  border: 1px solid #e2e8f0;
  border-radius: 14px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.04);
  background: #ffffff;
  overflow: hidden;
  transition: box-shadow 0.2s ease;
}
.emp-edit-wrapper .crm-card:hover {
  box-shadow: 0 4px 12px rgba(0,0,0,0.06);
}
.emp-edit-wrapper .form-label {
  font-size: 0.82rem;
  font-weight: 600;
  color: #334155;
  margin-bottom: 5px;
}
.emp-edit-wrapper .form-control, 
.emp-edit-wrapper .form-select {
  border: 1px solid #cbd5e1;
  border-radius: 8px;
  font-size: 0.9rem;
  padding: 8px 12px;
  transition: all 0.15s ease;
}
.emp-edit-wrapper .form-control:focus, 
.emp-edit-wrapper .form-select:focus {
  border-color: #4361ee;
  box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.15);
}
.emp-edit-wrapper .input-group-text {
  background: #f8fafc;
  border-color: #cbd5e1;
  color: #64748b;
  border-radius: 8px 0 0 8px;
}
.emp-edit-header-bar {
  background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 60%, #312e81 100%);
  border-radius: 14px;
  padding: 20px 24px;
  color: #ffffff;
  margin-bottom: 24px;
  box-shadow: 0 4px 16px rgba(15, 23, 42, 0.15);
}
.emp-edit-header-bar h1 {
  color: #ffffff;
  font-size: 1.45rem;
  font-weight: 700;
  margin: 0 0 4px 0;
}
.emp-edit-header-bar .breadcrumb {
  margin: 0;
  font-size: 0.82rem;
}
.emp-edit-header-bar .breadcrumb a {
  color: rgba(255, 255, 255, 0.75);
  text-decoration: none;
}
.emp-edit-header-bar .breadcrumb a:hover {
  color: #ffffff;
}
.emp-edit-header-bar .breadcrumb-item.active {
  color: rgba(255, 255, 255, 0.95);
  font-weight: 600;
}
.emp-edit-header-bar .breadcrumb-item + .breadcrumb-item::before {
  color: rgba(255, 255, 255, 0.4);
}
</style>

<div class="page-header emp-edit-header-bar d-flex justify-content-between align-items-center flex-wrap gap-3">
  <div class="page-header-left">
    <h1><i class="bi bi-person-gear me-2 text-info"></i>Edit Employee: <?= e($emp['name']) ?></h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/modules/dashboard/index.php">Home</a></li>
        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/modules/employees/index.php">Employees</a></li>
        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/modules/employees/view.php?id=<?= $id ?>"><?= e($emp['name']) ?></a></li>
        <li class="breadcrumb-item active">Edit</li>
      </ol>
    </nav>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= BASE_URL ?>/modules/employees/view.php?id=<?= $id ?>" class="btn btn-sm btn-light fw-semibold"><i class="bi bi-eye me-1"></i>View Profile</a>
    <a href="<?= BASE_URL ?>/modules/employees/index.php" class="btn btn-sm btn-outline-light"><i class="bi bi-arrow-left me-1"></i>Directory</a>
  </div>
</div>

<div class="emp-edit-wrapper">

<form method="POST" id="editEmployeeForm" novalidate>
  <div class="row g-4">
    <!-- Left Column: Personal, Employment & System Access -->
    <div class="col-lg-8">
      <!-- 1. Personal & Employment Details -->
      <div class="crm-card mb-4">
        <div class="crm-card-body p-4">
          <h5 class="fw-bold mb-3 text-dark"><i class="bi bi-person-vcard text-primary me-2"></i>Personal & Employment Details</h5>
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label fw-semibold">Employee Code <span class="text-danger">*</span></label>
              <input type="text" name="emp_code" class="form-control <?= isset($errors['emp_code'])?'is-invalid':'' ?>" value="<?= e($_POST['emp_code']??$emp['emp_code']) ?>" required>
              <?php if(isset($errors['emp_code'])): ?><div class="invalid-feedback"><?= $errors['emp_code'] ?></div><?php endif; ?>
            </div>
            <div class="col-md-5">
              <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
              <input type="text" name="name" class="form-control <?= isset($errors['name'])?'is-invalid':'' ?>" value="<?= e($_POST['name']??$emp['name']) ?>" required>
              <?php if(isset($errors['name'])): ?><div class="invalid-feedback"><?= $errors['name'] ?></div><?php endif; ?>
            </div>
            <div class="col-md-3">
              <label class="form-label fw-semibold">Employment Status</label>
              <select name="status" id="empStatusSelect" class="form-select">
                <option value="active" <?= $empStatus==='active'?'selected':'' ?>>Active</option>
                <option value="inactive" <?= $empStatus==='inactive'?'selected':'' ?>>Inactive</option>
                <option value="terminated" <?= $empStatus==='terminated'?'selected':'' ?>>Terminated</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Email Address</label>
              <input type="email" name="email" class="form-control <?= isset($errors['email'])?'is-invalid':'' ?>" value="<?= e($_POST['email']??$emp['email']) ?>">
              <?php if(isset($errors['email'])): ?><div class="invalid-feedback"><?= $errors['email'] ?></div><?php endif; ?>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Phone Number</label>
              <input type="text" name="phone" class="form-control" value="<?= e($_POST['phone']??$emp['phone']) ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Designation</label>
              <input type="text" name="designation" class="form-control" value="<?= e($_POST['designation']??$emp['designation']) ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Department</label>
              <input type="text" name="department" class="form-control" value="<?= e($_POST['department']??$emp['department']) ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Assigned Branch</label>
              <select name="branch" class="form-select">
                <option value="">Select Primary Branch</option>
                <?php foreach($branches as $b): ?>
                  <option value="<?= e($b['name']) ?>" <?= (($_POST['branch']??$emp['branch'])===$b['name'])?'selected':'' ?>><?= e($b['name']) ?> (<?= e($b['city']?:$b['code']) ?>)</option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Reporting Manager</label>
              <select name="reporting_manager_id" class="form-select">
                <option value="">None (Top Level / Direct)</option>
                <?php foreach($managersList as $m): ?>
                  <option value="<?= $m['id'] ?>" <?= (($_POST['reporting_manager_id']??$emp['reporting_manager_id'])==$m['id'])?'selected':'' ?>><?= e($m['name']) ?> (<?= e($m['designation']?:$m['emp_code']) ?>)</option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold">Joining Date</label>
              <input type="date" name="join_date" class="form-control" value="<?= e($_POST['join_date']??$emp['join_date']) ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold">Basic Salary</label>
              <div class="input-group">
                <span class="input-group-text"><?= CURRENCY_SYMBOL ?></span>
                <input type="number" name="salary" class="form-control" value="<?= e($_POST['salary']??$emp['salary']) ?>" step="0.01" min="0">
              </div>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold">Salary Type</label>
              <select name="salary_type" class="form-select">
                <option value="monthly" <?= (($_POST['salary_type']??$emp['salary_type'])==='monthly')?'selected':'' ?>>Monthly</option>
                <option value="weekly" <?= (($_POST['salary_type']??$emp['salary_type'])==='weekly')?'selected':'' ?>>Weekly</option>
                <option value="daily" <?= (($_POST['salary_type']??$emp['salary_type'])==='daily')?'selected':'' ?>>Daily</option>
                <option value="hourly" <?= (($_POST['salary_type']??$emp['salary_type'])==='hourly')?'selected':'' ?>>Hourly</option>
              </select>
            </div>
          </div>
        </div>
      </div>

      <!-- 2. System Access & Security Suite -->
      <div class="crm-card border border-primary border-opacity-25 shadow-sm mb-4" id="system-access">
        <div class="crm-card-body p-4">
          <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
            <div>
              <div class="d-flex align-items-center gap-2">
                <h5 class="fw-bold mb-0 text-primary"><i class="bi bi-shield-lock-fill me-2"></i>System Access & User Credentials</h5>
                <?php if($hasUserAccount): ?>
                  <span class="badge <?= $linkedUser['is_active'] && $empStatus==='active' ? 'bg-success' : 'bg-danger' ?>">
                    <?= $linkedUser['is_active'] && $empStatus==='active' ? 'Login Active' : 'Login Disabled' ?>
                  </span>
                <?php else: ?>
                  <span class="badge bg-secondary">No Account Provisioned</span>
                <?php endif; ?>
              </div>
              <div class="text-muted small mt-1">Exclusively manage CRM login credentials, password reset, security policies, and login audit.</div>
            </div>
            <div class="form-check form-switch fs-5">
              <input class="form-check-input" type="checkbox" name="enable_system_access" id="enableSystemAccessToggle" value="1" <?= ($hasUserAccount || !empty($_POST['enable_system_access']))?'checked':'' ?>>
            </div>
          </div>

          <div id="systemAccessFields" style="<?= (!$hasUserAccount && empty($_POST['enable_system_access']))?'display:none;':'' ?>">
            <?php if($empStatus !== 'active'): ?>
              <div class="alert alert-warning py-2 px-3 small d-flex align-items-center mb-3">
                <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                <div>Notice: Employee status is currently <strong><?= strtoupper(e($empStatus)) ?></strong>. Login access is strictly disabled while employee is inactive or terminated.</div>
              </div>
            <?php endif; ?>

            <!-- Credentials Row -->
            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label class="form-label fw-semibold">Username <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-person"></i></span>
                  <input type="text" name="username" class="form-control <?= isset($errors['username'])?'is-invalid':'' ?>" value="<?= e($_POST['username']??$userName) ?>" required>
                </div>
                <?php if(isset($errors['username'])): ?><div class="text-danger small mt-1"><?= $errors['username'] ?></div><?php endif; ?>
                <div class="form-text small">Unique username used to log in.</div>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">
                  Change Password <?= !$hasUserAccount ? '<span class="text-danger">*</span>' : '<span class="text-muted fw-normal">(leave blank to keep current)</span>' ?>
                </label>
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-key"></i></span>
                  <input type="password" name="new_password" id="newPwdInput" class="form-control <?= isset($errors['new_password'])?'is-invalid':'' ?>" placeholder="<?= $hasUserAccount ? 'Enter to change password' : 'Create login password' ?>">
                  <button class="btn btn-outline-secondary" type="button" id="toggleEditPwdBtn"><i class="bi bi-eye"></i></button>
                  <?php if($hasUserAccount): ?>
                    <button class="btn btn-outline-warning" type="button" data-bs-toggle="modal" data-bs-target="#resetPasswordModal" title="Reset Password to default"><i class="bi bi-arrow-counterclockwise me-1"></i>Reset</button>
                  <?php endif; ?>
                </div>
                <?php if(isset($errors['new_password'])): ?><div class="text-danger small mt-1"><?= $errors['new_password'] ?></div><?php endif; ?>
                <div class="form-text small">Minimum 6 characters.</div>
              </div>
            </div>

            <!-- Role & Account Status Row -->
            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label class="form-label fw-semibold">System Role <span class="text-danger">*</span></label>
                <select name="role_id" class="form-select">
                  <?php foreach($roles as $r): ?>
                    <option value="<?= $r['id'] ?>" <?= (($_POST['role_id']??$userRole)==$r['id'])?'selected':'' ?>><?= e($r['name']) ?></option>
                  <?php endforeach; ?>
                </select>
                <div class="form-text small">Base CRM role and menu access level.</div>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">Account Login Status</label>
                <select name="account_status" class="form-select" <?= $empStatus!=='active'?'disabled':'' ?>>
                  <option value="1" <?= (($_POST['account_status']??$userActiveState)==1)?'selected':'' ?>>Active (Login Enabled)</option>
                  <option value="0" <?= (($_POST['account_status']??$userActiveState)==0)?'selected':'' ?>>Suspended / Inactive (Login Blocked)</option>
                </select>
                <?php if($empStatus!=='active'): ?>
                  <input type="hidden" name="account_status" value="0">
                  <div class="form-text small text-danger">Locked to Inactive because employee status is <?= e($empStatus) ?>.</div>
                <?php else: ?>
                  <div class="form-text small">Controls whether this user account can authenticate.</div>
                <?php endif; ?>
              </div>
            </div>

            <!-- Access Rights (CRUD) -->
            <div class="mb-3">
              <label class="form-label fw-semibold d-flex justify-content-between">
                <span><i class="bi bi-ui-checks me-1"></i>Action Permissions (Access Rights)</span>
                <span class="small text-muted">Functional capabilities granted</span>
              </label>
              <div class="p-3 border rounded bg-light">
                <div class="row g-2">
                  <?php 
                  $currentRights = $_POST['access_rights'] ?? $userRights;
                  foreach(['Read', 'Write', 'Modify', 'Delete', 'View', 'Approve'] as $r): ?>
                  <div class="col-4 col-md-2">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" name="access_rights[]" value="<?= $r ?>" id="edit_right_<?= $r ?>" <?= in_array($r, $currentRights)?'checked':'' ?>>
                      <label class="form-check-label small fw-semibold" for="edit_right_<?= $r ?>"><?= $r ?></label>
                    </div>
                  </div>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>

            <!-- Granular Module Access -->
            <div class="mb-3">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <label class="form-label fw-semibold mb-0"><i class="bi bi-grid-3x3-gap-fill me-1"></i>Authorized Modules</label>
                <div class="btn-group btn-group-sm">
                  <button type="button" class="btn btn-outline-secondary py-0 px-2" id="selectAllModBtn" style="font-size: 0.75rem;">All</button>
                  <button type="button" class="btn btn-outline-secondary py-0 px-2" id="clearAllModBtn" style="font-size: 0.75rem;">Clear</button>
                </div>
              </div>
              <div class="p-3 border rounded bg-light" style="max-height: 200px; overflow-y: auto;">
                <div class="row g-2">
                  <?php 
                  $selModules = $_POST['module_access'] ?? $userModules;
                  foreach($allModules as $modKey => $modLabel): ?>
                  <div class="col-6 col-md-4">
                    <div class="form-check">
                      <input class="form-check-input edit-module-check" type="checkbox" name="module_access[]" value="<?= $modKey ?>" id="edit_mod_<?= $modKey ?>" <?= in_array($modKey, $selModules)?'checked':'' ?>>
                      <label class="form-check-label small" for="edit_mod_<?= $modKey ?>"><?= e($modLabel) ?></label>
                    </div>
                  </div>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>

            <!-- Branch Access & Primary Branch -->
            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label class="form-label fw-semibold">Primary Branch Access</label>
                <select name="primary_branch" class="form-select">
                  <option value="">Company Head Office</option>
                  <?php foreach($branches as $b): ?>
                    <option value="<?= e($b['name']) ?>" <?= (($_POST['primary_branch']??$userPrimaryBr)===$b['name'])?'selected':'' ?>><?= e($b['name']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Additional Branch Authorizations</label>
                <div class="p-2 border rounded bg-light" style="max-height: 100px; overflow-y: auto;">
                  <?php 
                  $selBranches = $_POST['branch_access'] ?? $userBranches;
                  foreach($branches as $b): ?>
                    <div class="form-check form-check-inline">
                      <input class="form-check-input" type="checkbox" name="branch_access[]" value="<?= e($b['name']) ?>" id="edit_br_<?= $b['id'] ?>" <?= in_array($b['name'], $selBranches)?'checked':'' ?>>
                      <label class="form-check-label small" for="edit_br_<?= $b['id'] ?>"><?= e($b['code']) ?></label>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>

            <!-- Workstation, VPN & Security Policy -->
            <div class="p-3 border rounded bg-light-subtle">
              <h6 class="fw-bold mb-3 text-secondary"><i class="bi bi-display me-1"></i>Workstation & Network Security Restrictions</h6>
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label fw-semibold">Assigned Workstation / Asset Tag</label>
                  <input type="text" name="workstation_id" class="form-control" value="<?= e($_POST['workstation_id']??$workstationId) ?>" placeholder="e.g. PC-ENG-04 / LAP-102">
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold">VPN / Remote Access</label>
                  <select name="vpn_access" class="form-select">
                    <option value="1" <?= (($_POST['vpn_access']??$vpnAccess)==1)?'selected':'' ?>>Allowed (Can connect remotely / via VPN)</option>
                    <option value="0" <?= (($_POST['vpn_access']??$vpnAccess)==0)?'selected':'' ?>>Restricted (Office network only)</option>
                  </select>
                </div>
                <div class="col-12">
                  <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="device_restriction" id="editDeviceCheck" value="1" <?= (!empty($_POST['device_restriction']) || $deviceRestrict)?'checked':'' ?>>
                    <label class="form-check-label fw-semibold" for="editDeviceCheck">
                      Enforce IP Address Restriction (Block logins from unauthorized IPs)
                    </label>
                  </div>
                  <div id="editAllowedIpsWrap" style="<?= (empty($_POST['device_restriction']) && !$deviceRestrict)?'display:none;':'' ?>">
                    <textarea name="allowed_ips" class="form-control" rows="2" placeholder="Allowed IP addresses separated by commas or new lines"><?= e($_POST['allowed_ips']??$allowedIps) ?></textarea>
                    <div class="form-text small">Logins for this employee will be blocked unless originating from one of these IP addresses.</div>
                  </div>
                </div>
              </div>
            </div>

          </div><!-- /#systemAccessFields -->
        </div>
      </div>

      <!-- 3. Login Audit & Security Telemetry (If user exists) -->
      <?php if($linkedUser): ?>
      <div class="crm-card border-0 shadow-sm mb-4">
        <div class="crm-card-body p-4">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-clock-history text-info me-2"></i>Login Audit & Account Health</h5>
            <?php if(!empty($linkedUser['locked_until']) && strtotime($linkedUser['locked_until']) > time()): ?>
              <form method="POST" class="d-inline" onsubmit="return confirm('Unlock this account immediately?');">
                <input type="hidden" name="action" value="unlock_account">
                <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-unlock me-1"></i>Account Locked - Click to Unlock</button>
              </form>
            <?php endif; ?>
          </div>
          <div class="row g-3 mb-3">
            <div class="col-sm-6 col-md-3">
              <div class="p-3 bg-light rounded text-center">
                <small class="text-muted text-uppercase d-block mb-1" style="font-size: 0.7rem;">Last Login</small>
                <span class="fw-bold"><?= $linkedUser['last_login'] ? formatDate($linkedUser['last_login']) . ' ' . date('H:i', strtotime($linkedUser['last_login'])) : 'Never' ?></span>
              </div>
            </div>
            <div class="col-sm-6 col-md-3">
              <div class="p-3 bg-light rounded text-center">
                <small class="text-muted text-uppercase d-block mb-1" style="font-size: 0.7rem;">Last Login IP</small>
                <span class="fw-bold font-monospace"><?= e($linkedUser['last_login_ip'] ?: '—') ?></span>
              </div>
            </div>
            <div class="col-sm-6 col-md-3">
              <div class="p-3 bg-light rounded text-center">
                <small class="text-muted text-uppercase d-block mb-1" style="font-size: 0.7rem;">Failed Attempts</small>
                <span class="fw-bold <?= ($linkedUser['login_attempts'] ?? 0) > 0 ? 'text-danger' : 'text-success' ?>">
                  <?= (int)($linkedUser['login_attempts'] ?? 0) ?>
                </span>
              </div>
            </div>
            <div class="col-sm-6 col-md-3">
              <div class="p-3 bg-light rounded text-center">
                <small class="text-muted text-uppercase d-block mb-1" style="font-size: 0.7rem;">Lockout Status</small>
                <span class="fw-bold <?= !empty($linkedUser['locked_until']) && strtotime($linkedUser['locked_until']) > time() ? 'text-danger' : 'text-success' ?>">
                  <?= !empty($linkedUser['locked_until']) && strtotime($linkedUser['locked_until']) > time() ? 'Locked until ' . date('H:i', strtotime($linkedUser['locked_until'])) : 'Unlocked' ?>
                </span>
              </div>
            </div>
          </div>

          <?php if(!empty($userLogs)): ?>
            <h6 class="fw-bold mb-2 small text-muted text-uppercase">Recent Security Events</h6>
            <div class="table-responsive">
              <table class="table table-sm table-borderless small mb-0">
                <tbody>
                  <?php foreach($userLogs as $l): ?>
                    <tr>
                      <td class="text-muted" style="width: 140px;"><?= formatDate($l['created_at']) ?> <?= date('H:i', strtotime($l['created_at'])) ?></td>
                      <td><span class="badge bg-light text-dark border me-1"><?= e($l['action']) ?></span> <?= e($l['description']) ?></td>
                      <td class="text-end text-muted font-monospace"><?= e($l['ip_address'] ?: '') ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>
      </div>
      <?php endif; ?>
    </div>

    <!-- Right Column: Address, Bank, and Actions -->
    <div class="col-lg-4">
      <div class="crm-card mb-4">
        <div class="crm-card-body p-4">
          <h5 class="fw-bold mb-3"><i class="bi bi-geo-alt-fill text-primary me-2"></i>Address Details</h5>
          <div class="mb-3">
            <label class="form-label fw-semibold">Full Residential Address</label>
            <textarea name="address" class="form-control" rows="4"><?= e($_POST['address']??$emp['address']) ?></textarea>
          </div>
          <div class="mb-0">
            <label class="form-label fw-semibold">Emergency Contact</label>
            <input type="text" name="emergency_contact" class="form-control" value="<?= e($_POST['emergency_contact']??$emp['emergency_contact']) ?>">
          </div>
        </div>
      </div>

      <div class="crm-card mb-4">
        <div class="crm-card-body p-4">
          <h5 class="fw-bold mb-3"><i class="bi bi-bank text-primary me-2"></i>Bank & Payroll Info</h5>
          <div class="mb-3">
            <label class="form-label fw-semibold">Bank Name</label>
            <input type="text" name="bank_name" class="form-control" value="<?= e($_POST['bank_name']??$emp['bank_name']) ?>">
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Bank Account Number</label>
            <input type="text" name="bank_account" class="form-control" value="<?= e($_POST['bank_account']??$emp['bank_account']) ?>">
          </div>
          <div class="mb-0">
            <label class="form-label fw-semibold">IFSC Code</label>
            <input type="text" name="bank_ifsc" class="form-control" value="<?= e($_POST['bank_ifsc']??$emp['bank_ifsc']) ?>">
          </div>
        </div>
      </div>

      <div class="crm-card">
        <div class="crm-card-body p-4">
          <h5 class="fw-bold mb-3">Save Changes</h5>
          <p class="text-muted small mb-4">
            Saving will update the employee record and synchronize all linked system access credentials, role permissions, and security parameters.
          </p>
          <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary btn-lg shadow-sm">
              <i class="bi bi-save me-2"></i>Update Employee
            </button>
            <a href="<?= BASE_URL ?>/modules/employees/view.php?id=<?= $id ?>" class="btn btn-outline-secondary">
              Cancel
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</form>

<?php if($linkedUser): ?>
<!-- Reset Password Modal -->
<div class="modal fade" id="resetPasswordModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header">
        <h5 class="modal-title fw-bold"><i class="bi bi-key-fill text-warning me-2"></i>Reset Password: <?= e($linkedUser['username']) ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form method="POST">
        <input type="hidden" name="action" value="reset_password">
        <div class="modal-body">
          <p class="text-muted mb-3">
            You are about to reset the login password for <strong><?= e($linkedUser['name']) ?></strong> (<code><?= e($linkedUser['username']) ?></code>).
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
<?php endif; ?>

</div></div></div></div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const toggle = document.getElementById('enableSystemAccessToggle');
  const fields = document.getElementById('systemAccessFields');
  const editDeviceCheck = document.getElementById('editDeviceCheck');
  const editAllowedIpsWrap = document.getElementById('editAllowedIpsWrap');
  const toggleEditPwdBtn = document.getElementById('toggleEditPwdBtn');
  const newPwdInput = document.getElementById('newPwdInput');
  const selectAllModBtn = document.getElementById('selectAllModBtn');
  const clearAllModBtn = document.getElementById('clearAllModBtn');

  if (toggle && fields) {
    toggle.addEventListener('change', function() {
      fields.style.display = this.checked ? 'block' : 'none';
    });
  }

  if (editDeviceCheck && editAllowedIpsWrap) {
    editDeviceCheck.addEventListener('change', function() {
      editAllowedIpsWrap.style.display = this.checked ? 'block' : 'none';
    });
  }

  if (toggleEditPwdBtn && newPwdInput) {
    toggleEditPwdBtn.addEventListener('click', function() {
      const isPwd = newPwdInput.type === 'password';
      newPwdInput.type = isPwd ? 'text' : 'password';
      this.innerHTML = isPwd ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
    });
  }

  if (selectAllModBtn && clearAllModBtn) {
    selectAllModBtn.addEventListener('click', function() {
      document.querySelectorAll('.edit-module-check').forEach(cb => cb.checked = true);
    });
    clearAllModBtn.addEventListener('click', function() {
      document.querySelectorAll('.edit-module-check').forEach(cb => cb.checked = false);
    });
  }
});
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
