<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
requireLogin();
requireRole(['super_admin', 'admin']);

$pageTitle = 'Add Employee';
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Employee Details
    $emp_code          = sanitize($_POST['emp_code'] ?? '');
    if (!$emp_code) $emp_code = 'EMP-' . date('Ymd') . '-' . rand(10, 99);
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
    $password           = $_POST['password'] ?? '';
    $role_id            = (int)($_POST['role_id'] ?? 5);
    $account_status     = isset($_POST['account_status']) ? (int)$_POST['account_status'] : 1;
    $access_rights      = $_POST['access_rights'] ?? ['Read', 'View'];
    $selected_modules   = $_POST['module_access'] ?? array_keys($allModules);
    $branch_access      = $_POST['branch_access'] ?? [];
    $primary_branch     = sanitize($_POST['primary_branch'] ?? $branch);
    $workstation_id     = sanitize($_POST['workstation_id'] ?? '');
    $device_restriction = !empty($_POST['device_restriction']) ? 1 : 0;
    $allowed_ips        = sanitize($_POST['allowed_ips'] ?? '');
    $vpn_access         = !empty($_POST['vpn_access']) ? 1 : 0;

    // Validation
    if (!$name) {
        $errors['name'] = 'Full Name is required.';
    }

    // Check Employee Code uniqueness
    $stmt = db()->prepare("SELECT id FROM employees WHERE emp_code = ?");
    $stmt->execute([$emp_code]);
    if ($stmt->fetch()) {
        $errors['emp_code'] = 'Employee Code already exists.';
    }

    // Check Email uniqueness if provided
    if ($email) {
        $stmt = db()->prepare("SELECT id FROM employees WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors['email'] = 'Employee with this email already exists.';
        }
    }

    // System Access Validation
    if ($enableSystemAccess) {
        if (empty($email)) {
            $errors['email'] = 'Email is required when System Access is enabled.';
        } else {
            $stmt = db()->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $errors['email'] = 'A user account with this email already exists.';
            }
        }

        if (empty($username)) {
            $errors['username'] = 'Username is required when System Access is enabled.';
        } elseif (!preg_match('/^[a-zA-Z0-9._-]{3,50}$/', $username)) {
            $errors['username'] = 'Username must be 3-50 alphanumeric characters, dots, underscores, or hyphens.';
        } else {
            $stmt = db()->prepare("SELECT id FROM users WHERE username = ?");
            $stmt->execute([$username]);
            if ($stmt->fetch()) {
                $errors['username'] = 'Username is already taken.';
            }
        }

        if (empty($password)) {
            $errors['password'] = 'Password is required for new system users.';
        } elseif (strlen($password) < 6) {
            $errors['password'] = 'Password must be at least 6 characters.';
        }
    }

    if (empty($errors)) {
        db()->beginTransaction();
        try {
            $userId = null;
            if ($enableSystemAccess) {
                // If employee is inactive/terminated, user cannot be active
                $finalUserActive = ($status === 'active') ? $account_status : 0;
                $passHash = password_hash($password, PASSWORD_DEFAULT);
                $rightsJson = json_encode(array_values((array)$access_rights));
                $modulesJson = json_encode(array_values((array)$selected_modules));
                $branchAccessJson = json_encode(array_values((array)$branch_access));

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
                logActivity('settings', 'create', "Created system user account: $username ($email)", $userId);
            }

            $stmtEmp = db()->prepare("
                INSERT INTO employees (
                    user_id, emp_code, name, email, phone, designation, department,
                    branch, reporting_manager_id, join_date, salary, salary_type,
                    status, address, emergency_contact, bank_name, bank_account, bank_ifsc
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmtEmp->execute([
                $userId, $emp_code, $name, $email, $phone, $designation, $department,
                $branch, $reporting_mgr_id, $join_date ?: null, $salary, $salary_type,
                $status, $address, $emergency_contact, $bank_name, $bank_account, $bank_ifsc
            ]);
            $empId = (int)db()->lastInsertId();
            logActivity('employees', 'create', "Added employee: $name ($emp_code)" . ($userId ? " with User ID $userId" : ""), $empId);

            db()->commit();
            setFlash('success', "Employee '<strong>" . e($name) . "</strong>' successfully added" . ($userId ? " with System Access (Username: <code>" . e($username) . "</code>)." : "."));
            header('Location: ' . BASE_URL . '/modules/employees/view.php?id=' . $empId);
            exit;
        } catch (Exception $e) {
            db()->rollBack();
            $errors['general'] = 'Database error: ' . $e->getMessage();
        }
    }
}

// Fetch lookups
$roles = db()->query("SELECT id, name, slug FROM roles ORDER BY id ASC")->fetchAll();
$branches = db()->query("SELECT id, code, name, city FROM branches WHERE is_active = 1 ORDER BY name ASC")->fetchAll();
$managers = db()->query("SELECT id, emp_code, name, designation FROM employees WHERE status = 'active' ORDER BY name ASC")->fetchAll();

include __DIR__ . '/../../includes/header.php';
?>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>
<div class="main-content">
<div class="topbar">
  <button class="topbar-hamburger" id="hamburgerBtn"><i class="bi bi-list"></i></button>
  <div class="topbar-title">Add Employee</div>
</div>
<div class="page-content">
<?= flashHtml() ?>
<?php if(isset($errors['general'])): ?><div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i><?= e($errors['general']) ?></div><?php endif; ?>

<div class="page-header">
  <div class="page-header-left">
    <h1>Add Employee</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/modules/dashboard/index.php">Home</a></li>
        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/modules/employees/index.php">Employees</a></li>
        <li class="breadcrumb-item active">Add</li>
      </ol>
    </nav>
  </div>
  <a href="<?= BASE_URL ?>/modules/employees/index.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>

<form method="POST" id="employeeForm" novalidate>
  <div class="row g-4">
    <!-- Left Column: Personal, Employment & System Access Details -->
    <div class="col-lg-8">
      <!-- 1. Personal & Employment Details -->
      <div class="crm-card mb-4">
        <div class="crm-card-body p-4">
          <h5 class="fw-bold mb-3 text-dark"><i class="bi bi-person-vcard text-primary me-2"></i>Personal & Employment Details</h5>
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label fw-semibold">Employee Code</label>
              <input type="text" name="emp_code" class="form-control <?= isset($errors['emp_code'])?'is-invalid':'' ?>" value="<?= e($_POST['emp_code']??'') ?>" placeholder="Auto-generated if blank">
              <?php if(isset($errors['emp_code'])): ?><div class="invalid-feedback"><?= $errors['emp_code'] ?></div><?php endif; ?>
            </div>
            <div class="col-md-5">
              <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
              <input type="text" name="name" id="employeeName" class="form-control <?= isset($errors['name'])?'is-invalid':'' ?>" value="<?= e($_POST['name']??'') ?>" required placeholder="e.g. Ramesh Patel">
              <?php if(isset($errors['name'])): ?><div class="invalid-feedback"><?= $errors['name'] ?></div><?php endif; ?>
            </div>
            <div class="col-md-3">
              <label class="form-label fw-semibold">Employment Status</label>
              <select name="status" id="empStatus" class="form-select">
                <option value="active" <?= ($_POST['status']??'active')==='active'?'selected':'' ?>>Active</option>
                <option value="inactive" <?= ($_POST['status']??'')==='inactive'?'selected':'' ?>>Inactive</option>
                <option value="terminated" <?= ($_POST['status']??'')==='terminated'?'selected':'' ?>>Terminated</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Email Address <span class="text-danger" id="emailReqStar" style="display:none;">*</span></label>
              <input type="email" name="email" id="employeeEmail" class="form-control <?= isset($errors['email'])?'is-invalid':'' ?>" value="<?= e($_POST['email']??'') ?>" placeholder="ramesh@sushobha.com">
              <?php if(isset($errors['email'])): ?><div class="invalid-feedback"><?= $errors['email'] ?></div><?php endif; ?>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Phone Number</label>
              <input type="text" name="phone" class="form-control" value="<?= e($_POST['phone']??'') ?>" placeholder="+91 98765 43210">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Designation</label>
              <input type="text" name="designation" class="form-control" value="<?= e($_POST['designation']??'') ?>" placeholder="e.g. Senior Project Engineer">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Department</label>
              <input type="text" name="department" class="form-control" value="<?= e($_POST['department']??'') ?>" placeholder="e.g. Operations / Sales / IT">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Assigned Branch</label>
              <select name="branch" id="empBranch" class="form-select">
                <option value="">Select Primary Branch</option>
                <?php foreach($branches as $b): ?>
                  <option value="<?= e($b['name']) ?>" <?= ($_POST['branch']??'')===$b['name']?'selected':'' ?>><?= e($b['name']) ?> (<?= e($b['city']?:$b['code']) ?>)</option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Reporting Manager</label>
              <select name="reporting_manager_id" class="form-select">
                <option value="">None (Top Level / Direct)</option>
                <?php foreach($managers as $m): ?>
                  <option value="<?= $m['id'] ?>" <?= ($_POST['reporting_manager_id']??'')==$m['id']?'selected':'' ?>><?= e($m['name']) ?> (<?= e($m['designation']?:$m['emp_code']) ?>)</option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold">Joining Date</label>
              <input type="date" name="join_date" class="form-control" value="<?= e($_POST['join_date']??date('Y-m-d')) ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold">Basic Salary</label>
              <div class="input-group">
                <span class="input-group-text"><?= CURRENCY_SYMBOL ?></span>
                <input type="number" name="salary" class="form-control" value="<?= e($_POST['salary']??'0.00') ?>" step="0.01" min="0">
              </div>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold">Salary Type</label>
              <select name="salary_type" class="form-select">
                <option value="monthly" <?= ($_POST['salary_type']??'monthly')==='monthly'?'selected':'' ?>>Monthly</option>
                <option value="weekly" <?= ($_POST['salary_type']??'')==='weekly'?'selected':'' ?>>Weekly</option>
                <option value="daily" <?= ($_POST['salary_type']??'')==='daily'?'selected':'' ?>>Daily</option>
                <option value="hourly" <?= ($_POST['salary_type']??'')==='hourly'?'selected':'' ?>>Hourly</option>
              </select>
            </div>
          </div>
        </div>
      </div>

      <!-- 2. System Access (User Account & Security) -->
      <div class="crm-card border border-primary border-opacity-25 shadow-sm">
        <div class="crm-card-body p-4">
          <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
            <div>
              <h5 class="fw-bold mb-1 text-primary"><i class="bi bi-shield-lock-fill me-2"></i>System Access & User Account</h5>
              <div class="text-muted small">Manage CRM login credentials, roles, permissions, workstation, and device policies (1 Employee = 1 User).</div>
            </div>
            <div class="form-check form-switch fs-5">
              <input class="form-check-input" type="checkbox" name="enable_system_access" id="enableSystemAccessToggle" value="1" <?= (!empty($_POST['enable_system_access']) || !isset($_POST['name']))?'checked':'' ?>>
            </div>
          </div>

          <div id="systemAccessFields" style="<?= (empty($_POST['enable_system_access']) && isset($_POST['name']))?'display:none;':'' ?>">
            <div class="alert alert-info py-2 px-3 small d-flex align-items-center mb-3">
              <i class="bi bi-info-circle-fill me-2 fs-5"></i>
              <div>Creating this record will immediately provision a linked System User account. Users can log in using either their unique <strong>Username</strong> or <strong>Email ID</strong>.</div>
            </div>

            <!-- Credentials Row -->
            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label class="form-label fw-semibold">Username <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-person"></i></span>
                  <input type="text" name="username" id="usernameInput" class="form-control <?= isset($errors['username'])?'is-invalid':'' ?>" value="<?= e($_POST['username']??'') ?>" placeholder="e.g. ramesh.patel">
                  <button class="btn btn-outline-secondary btn-sm" type="button" id="genUsernameBtn" title="Suggest username from name"><i class="bi bi-magic"></i></button>
                </div>
                <?php if(isset($errors['username'])): ?><div class="text-danger small mt-1"><?= $errors['username'] ?></div><?php endif; ?>
                <div class="form-text small">Unique handle for login (letters, numbers, dots, hyphens).</div>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">Initial Password <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-key"></i></span>
                  <input type="password" name="password" id="passwordInput" class="form-control <?= isset($errors['password'])?'is-invalid':'' ?>" value="<?= e($_POST['password']??'password123') ?>" minlength="6">
                  <button class="btn btn-outline-secondary" type="button" id="togglePwdBtn"><i class="bi bi-eye"></i></button>
                  <button class="btn btn-outline-secondary btn-sm" type="button" id="genPwdBtn" title="Set default password123">Default</button>
                </div>
                <?php if(isset($errors['password'])): ?><div class="text-danger small mt-1"><?= $errors['password'] ?></div><?php endif; ?>
                <div class="form-text small">Default is <code>password123</code>. The employee can change it upon logging in.</div>
              </div>
            </div>

            <!-- Role & Account Status Row -->
            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label class="form-label fw-semibold">System Role <span class="text-danger">*</span></label>
                <select name="role_id" id="roleSelect" class="form-select">
                  <?php foreach($roles as $r): ?>
                    <option value="<?= $r['id'] ?>" <?= ($_POST['role_id']??5)==$r['id']?'selected':'' ?> data-slug="<?= e($r['slug']) ?>"><?= e($r['name']) ?></option>
                  <?php endforeach; ?>
                </select>
                <div class="form-text small">Controls base CRM security level.</div>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Account Status</label>
                <select name="account_status" class="form-select">
                  <option value="1" <?= ($_POST['account_status']??1)==1?'selected':'' ?>>Active (Login Enabled)</option>
                  <option value="0" <?= ($_POST['account_status']??1)==0?'selected':'' ?>>Suspended / Inactive (Login Blocked)</option>
                </select>
                <div class="form-text small">If employee is inactive/terminated, login is automatically blocked.</div>
              </div>
            </div>

            <!-- Access Rights (CRUD) -->
            <div class="mb-3">
              <label class="form-label fw-semibold d-flex justify-content-between">
                <span><i class="bi bi-ui-checks me-1"></i>Action Permissions (Access Rights)</span>
                <span class="small text-muted">Grant specific functional capabilities</span>
              </label>
              <div class="p-3 border rounded bg-light">
                <div class="row g-2">
                  <?php 
                  $currentRights = $_POST['access_rights'] ?? ['Read', 'Write', 'View'];
                  foreach(['Read', 'Write', 'Modify', 'Delete', 'View', 'Approve'] as $r): ?>
                  <div class="col-4 col-md-2">
                    <div class="form-check">
                      <input class="form-check-input perm-check" type="checkbox" name="access_rights[]" value="<?= $r ?>" id="right_<?= $r ?>" <?= in_array($r, $currentRights)?'checked':'' ?>>
                      <label class="form-check-label small fw-semibold" for="right_<?= $r ?>"><?= $r ?></label>
                    </div>
                  </div>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>

            <!-- Granular Module Access -->
            <div class="mb-3">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <label class="form-label fw-semibold mb-0"><i class="bi bi-grid-3x3-gap-fill me-1"></i>Accessible Modules</label>
                <div class="btn-group btn-group-sm">
                  <button type="button" class="btn btn-outline-secondary py-0 px-2" id="selectAllModulesBtn" style="font-size: 0.75rem;">All</button>
                  <button type="button" class="btn btn-outline-secondary py-0 px-2" id="clearAllModulesBtn" style="font-size: 0.75rem;">Clear</button>
                </div>
              </div>
              <div class="p-3 border rounded bg-light" style="max-height: 200px; overflow-y: auto;">
                <div class="row g-2">
                  <?php 
                  $selModules = $_POST['module_access'] ?? array_keys($allModules);
                  foreach($allModules as $modKey => $modLabel): ?>
                  <div class="col-6 col-md-4">
                    <div class="form-check">
                      <input class="form-check-input module-check" type="checkbox" name="module_access[]" value="<?= $modKey ?>" id="mod_<?= $modKey ?>" <?= in_array($modKey, $selModules)?'checked':'' ?>>
                      <label class="form-check-label small" for="mod_<?= $modKey ?>"><?= e($modLabel) ?></label>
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
                <select name="primary_branch" id="primaryBranchSelect" class="form-select">
                  <option value="">Company Head Office</option>
                  <?php foreach($branches as $b): ?>
                    <option value="<?= e($b['name']) ?>" <?= ($_POST['primary_branch']??'')===$b['name']?'selected':'' ?>><?= e($b['name']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Additional Branch Authorizations</label>
                <div class="p-2 border rounded bg-light" style="max-height: 100px; overflow-y: auto;">
                  <?php 
                  $selBranches = $_POST['branch_access'] ?? [];
                  foreach($branches as $b): ?>
                    <div class="form-check form-check-inline">
                      <input class="form-check-input" type="checkbox" name="branch_access[]" value="<?= e($b['name']) ?>" id="br_<?= $b['id'] ?>" <?= in_array($b['name'], $selBranches)?'checked':'' ?>>
                      <label class="form-check-label small" for="br_<?= $b['id'] ?>"><?= e($b['code']) ?></label>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>

            <!-- Workstation, VPN & Security Policy -->
            <div class="p-3 border rounded bg-light-subtle mb-2">
              <h6 class="fw-bold mb-3 text-secondary"><i class="bi bi-display me-1"></i>Workstation & Network Security Restrictions</h6>
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label fw-semibold">Assigned Workstation / Asset Tag</label>
                  <input type="text" name="workstation_id" class="form-control" value="<?= e($_POST['workstation_id']??'') ?>" placeholder="e.g. PC-ENG-04 / LAP-102">
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold">VPN / Remote Access</label>
                  <select name="vpn_access" class="form-select">
                    <option value="1" <?= ($_POST['vpn_access']??1)==1?'selected':'' ?>>Allowed (Can connect remotely / via VPN)</option>
                    <option value="0" <?= ($_POST['vpn_access']??1)==0?'selected':'' ?>>Restricted (Office network only)</option>
                  </select>
                </div>
                <div class="col-12">
                  <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="device_restriction" id="deviceRestrictionCheck" value="1" <?= !empty($_POST['device_restriction'])?'checked':'' ?>>
                    <label class="form-check-label fw-semibold" for="deviceRestrictionCheck">
                      Enforce IP Address Restriction (Block logins from unauthorized IPs)
                    </label>
                  </div>
                  <div id="allowedIpsWrap" style="<?= empty($_POST['device_restriction'])?'display:none;':'' ?>">
                    <textarea name="allowed_ips" class="form-control" rows="2" placeholder="Enter allowed IP addresses separated by commas or new lines (e.g. 192.168.1.100, 103.21.244.2)"><?= e($_POST['allowed_ips']??'') ?></textarea>
                    <div class="form-text small">Logins for this employee will be blocked unless originating from one of these IP addresses.</div>
                  </div>
                </div>
              </div>
            </div>

          </div><!-- /#systemAccessFields -->
        </div>
      </div>
    </div>

    <!-- Right Column: Address, Bank, and Actions -->
    <div class="col-lg-4">
      <div class="crm-card mb-4">
        <div class="crm-card-body p-4">
          <h5 class="fw-bold mb-3"><i class="bi bi-geo-alt-fill text-primary me-2"></i>Address & Contact</h5>
          <div class="mb-3">
            <label class="form-label fw-semibold">Full Residential Address</label>
            <textarea name="address" class="form-control" rows="4" placeholder="Flat / House No, Street, City, State, PIN"><?= e($_POST['address']??'') ?></textarea>
          </div>
          <div class="mb-0">
            <label class="form-label fw-semibold">Emergency Contact</label>
            <input type="text" name="emergency_contact" class="form-control" value="<?= e($_POST['emergency_contact']??'') ?>" placeholder="Name & Phone Number">
          </div>
        </div>
      </div>

      <div class="crm-card mb-4">
        <div class="crm-card-body p-4">
          <h5 class="fw-bold mb-3"><i class="bi bi-bank text-primary me-2"></i>Bank & Payroll Info</h5>
          <div class="mb-3">
            <label class="form-label fw-semibold">Bank Name</label>
            <input type="text" name="bank_name" class="form-control" value="<?= e($_POST['bank_name']??'') ?>" placeholder="e.g. HDFC Bank">
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Bank Account Number</label>
            <input type="text" name="bank_account" class="form-control" value="<?= e($_POST['bank_account']??'') ?>" placeholder="Account number">
          </div>
          <div class="mb-0">
            <label class="form-label fw-semibold">IFSC Code</label>
            <input type="text" name="bank_ifsc" class="form-control" value="<?= e($_POST['bank_ifsc']??'') ?>" placeholder="e.g. HDFC0001234">
          </div>
        </div>
      </div>

      <div class="crm-card">
        <div class="crm-card-body p-4">
          <h5 class="fw-bold mb-3">Save Employee</h5>
          <p class="text-muted small mb-4">
            Saving will validate all employee parameters, create the employee profile, and provision system user credentials if enabled.
          </p>
          <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary btn-lg shadow-sm">
              <i class="bi bi-save me-2"></i>Save Employee
            </button>
            <a href="<?= BASE_URL ?>/modules/employees/index.php" class="btn btn-outline-secondary">
              Cancel
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</form>

</div></div></div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const toggle = document.getElementById('enableSystemAccessToggle');
  const fields = document.getElementById('systemAccessFields');
  const emailReqStar = document.getElementById('emailReqStar');
  const nameInput = document.getElementById('employeeName');
  const usernameInput = document.getElementById('usernameInput');
  const genUserBtn = document.getElementById('genUsernameBtn');
  const pwdInput = document.getElementById('passwordInput');
  const togglePwdBtn = document.getElementById('togglePwdBtn');
  const genPwdBtn = document.getElementById('genPwdBtn');
  const deviceCheck = document.getElementById('deviceRestrictionCheck');
  const allowedIpsWrap = document.getElementById('allowedIpsWrap');
  const selectAllModBtn = document.getElementById('selectAllModulesBtn');
  const clearAllModBtn = document.getElementById('clearAllModulesBtn');
  const branchSelect = document.getElementById('empBranch');
  const primaryBranchSelect = document.getElementById('primaryBranchSelect');

  function updateToggleState() {
    if (toggle.checked) {
      fields.style.display = 'block';
      emailReqStar.style.display = 'inline';
    } else {
      fields.style.display = 'none';
      emailReqStar.style.display = 'none';
    }
  }
  toggle.addEventListener('change', updateToggleState);
  updateToggleState();

  // Auto-generate username from name if blank
  function suggestUsername() {
    const val = nameInput.value.trim().toLowerCase();
    if (!val) return;
    const clean = val.replace(/[^a-z0-9\s]/g, '').trim().split(/\s+/);
    let user = '';
    if (clean.length > 1) {
      user = clean[0] + '.' + clean[clean.length - 1];
    } else if (clean.length === 1) {
      user = clean[0];
    }
    usernameInput.value = user;
  }
  genUserBtn.addEventListener('click', suggestUsername);
  nameInput.addEventListener('blur', function() {
    if (!usernameInput.value) suggestUsername();
  });

  // Toggle password visibility
  togglePwdBtn.addEventListener('click', function() {
    const isPwd = pwdInput.type === 'password';
    pwdInput.type = isPwd ? 'text' : 'password';
    togglePwdBtn.innerHTML = isPwd ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
  });

  // Set default password
  genPwdBtn.addEventListener('click', function() {
    pwdInput.value = 'password123';
  });

  // Toggle IP restriction box
  deviceCheck.addEventListener('change', function() {
    allowedIpsWrap.style.display = this.checked ? 'block' : 'none';
  });

  // Select / Clear modules
  selectAllModBtn.addEventListener('click', function() {
    document.querySelectorAll('.module-check').forEach(cb => cb.checked = true);
  });
  clearAllModBtn.addEventListener('click', function() {
    document.querySelectorAll('.module-check').forEach(cb => cb.checked = false);
  });

  // Sync Branch to Primary Branch
  branchSelect.addEventListener('change', function() {
    if (this.value && primaryBranchSelect) {
      primaryBranchSelect.value = this.value;
    }
  });
});
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
