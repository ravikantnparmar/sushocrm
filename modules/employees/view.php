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
    $stmtMgr = db()->prepare("SELECT id, name, emp_code, designation FROM employees WHERE id = ?");
    $stmtMgr->execute([$emp['reporting_manager_id']]);
    $manager = $stmtMgr->fetch();
}

// Fetch recent activity logs if user exists
$userLogs = [];
if ($linkedUser) {
    $stmtLogs = db()->prepare("SELECT * FROM activity_logs WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
    $stmtLogs->execute([$linkedUser['id']]);
    $userLogs = $stmtLogs->fetchAll();
}

$pageTitle = 'Employee Profile: ' . $emp['name'];
include __DIR__ . '/../../includes/header.php';
?>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>
<div class="main-content">
<div class="topbar">
  <button class="topbar-hamburger" id="hamburgerBtn"><i class="bi bi-list"></i></button>
  <div class="topbar-title">Employee Profile</div>
</div>
<div class="page-content">
<?= flashHtml() ?>
<div class="page-header">
  <div class="page-header-left">
    <h1><?= e($emp['name']) ?></h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/modules/dashboard/index.php">Home</a></li>
        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/modules/employees/index.php">Employees</a></li>
        <li class="breadcrumb-item active">Profile</li>
      </ol>
    </nav>
  </div>
  <div class="d-flex align-items-center gap-2">
    <div><?= statusBadge($emp['status']) ?></div>
    <?php if(isAdmin()): ?>
      <a href="<?= BASE_URL ?>/modules/employees/edit.php?id=<?= $id ?>" class="btn btn-primary"><i class="bi bi-pencil me-1"></i>Edit Profile</a>
    <?php endif; ?>
    <a href="<?= BASE_URL ?>/modules/employees/index.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
  </div>
</div>

<div class="row g-4">
  <!-- Left Column: Identity & Employment Card -->
  <div class="col-lg-4">
    <div class="crm-card text-center py-4 mb-4">
      <div class="mb-3">
        <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10 text-primary fs-1 fw-bold shadow-sm" style="width:100px;height:100px;">
          <?= strtoupper(substr($emp['name'],0,2)) ?>
        </div>
      </div>
      <h4 class="fw-bold mb-1"><?= e($emp['name']) ?></h4>
      <div class="text-muted mb-2"><?= e($emp['designation'] ?: 'Staff') ?></div>
      <div class="mb-3"><?= statusBadge($emp['status']) ?></div>

      <div class="d-flex justify-content-center gap-2 mb-4">
        <?php if($emp['email']): ?>
          <a href="mailto:<?= e($emp['email']) ?>" class="btn btn-outline-primary btn-sm btn-icon rounded-circle" title="Email"><i class="bi bi-envelope"></i></a>
        <?php endif; ?>
        <?php if($emp['phone']): ?>
          <a href="tel:<?= e($emp['phone']) ?>" class="btn btn-outline-primary btn-sm btn-icon rounded-circle" title="Call"><i class="bi bi-telephone"></i></a>
        <?php endif; ?>
      </div>

      <div class="px-4 text-start border-top pt-3">
        <div class="mb-2">
          <small class="text-muted text-uppercase fw-semibold d-block" style="font-size: 0.7rem;">Employee Code</small>
          <span class="fw-semibold text-primary font-monospace"><?= e($emp['emp_code']) ?></span>
        </div>
        <div class="mb-2">
          <small class="text-muted text-uppercase fw-semibold d-block" style="font-size: 0.7rem;">Department</small>
          <span><?= e($emp['department'] ?: '—') ?></span>
        </div>
        <div class="mb-2">
          <small class="text-muted text-uppercase fw-semibold d-block" style="font-size: 0.7rem;">Branch</small>
          <span><?= e($emp['branch'] ?: 'Head Office') ?></span>
        </div>
        <div class="mb-2">
          <small class="text-muted text-uppercase fw-semibold d-block" style="font-size: 0.7rem;">Reporting Manager</small>
          <span>
            <?php if($manager): ?>
              <a href="<?= BASE_URL ?>/modules/employees/view.php?id=<?= $manager['id'] ?>" class="text-decoration-none fw-semibold">
                <i class="bi bi-person me-1"></i><?= e($manager['name']) ?>
              </a>
              <small class="text-muted">(<?= e($manager['designation'] ?: $manager['emp_code']) ?>)</small>
            <?php else: ?>
              <span class="text-muted">None (Direct)</span>
            <?php endif; ?>
          </span>
        </div>
        <div class="mb-0">
          <small class="text-muted text-uppercase fw-semibold d-block" style="font-size: 0.7rem;">Joining Date</small>
          <span><?= $emp['join_date'] ? formatDate($emp['join_date']) : '—' ?></span>
        </div>
      </div>
    </div>

    <!-- Financial Card -->
    <div class="crm-card">
      <div class="crm-card-body p-4">
        <h5 class="fw-bold mb-3 border-bottom pb-2 text-dark"><i class="bi bi-cash-stack me-2 text-primary"></i>Compensation & Bank</h5>
        <div class="mb-3">
          <div class="text-muted small">Basic Salary</div>
          <div class="fw-bold text-dark fs-5"><?= formatCurrency($emp['salary']) ?> <small class="text-muted fs-6 fw-normal">/ <?= ucfirst($emp['salary_type'] ?? 'monthly') ?></small></div>
        </div>
        <div class="mb-2">
          <div class="text-muted small">Bank Name</div>
          <div class="fw-semibold"><?= e($emp['bank_name'] ?: '—') ?></div>
        </div>
        <div class="mb-2">
          <div class="text-muted small">Account Number</div>
          <div class="fw-semibold font-monospace"><?= e($emp['bank_account'] ?: '—') ?></div>
        </div>
        <div class="mb-0">
          <div class="text-muted small">IFSC Code</div>
          <div class="fw-semibold font-monospace"><?= e($emp['bank_ifsc'] ?: '—') ?></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Right Column: System Access & Security Suite + Contact Details -->
  <div class="col-lg-8">
    <!-- 1. System Access & Security Suite -->
    <div class="crm-card mb-4 border border-primary border-opacity-25 shadow-sm">
      <div class="crm-card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-3">
          <div>
            <h5 class="fw-bold mb-1 text-primary"><i class="bi bi-shield-lock-fill me-2"></i>System Access & User Account</h5>
            <span class="small text-muted">Exclusively provisioned and managed from this employee record.</span>
          </div>
          <?php if(isAdmin()): ?>
            <a href="<?= BASE_URL ?>/modules/employees/edit.php?id=<?= $id ?>#system-access" class="btn btn-sm btn-outline-primary">
              <i class="bi bi-gear-fill me-1"></i>Configure Access
            </a>
          <?php endif; ?>
        </div>

        <?php if($linkedUser): ?>
          <div class="row g-3 mb-4">
            <div class="col-sm-6 col-md-4">
              <div class="text-muted small">Username</div>
              <div class="fw-bold text-dark font-monospace fs-6">
                <i class="bi bi-person-badge text-primary me-1"></i><?= e($linkedUser['username']) ?>
              </div>
            </div>
            <div class="col-sm-6 col-md-4">
              <div class="text-muted small">System Role</div>
              <div>
                <span class="badge <?= in_array($linkedUser['role_slug'], ['super_admin','admin']) ? 'bg-danger' : 'bg-primary' ?> fs-6">
                  <?= e($linkedUser['role_name']) ?>
                </span>
              </div>
            </div>
            <div class="col-sm-6 col-md-4">
              <div class="text-muted small">Login Access Status</div>
              <div>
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

          <!-- Permissions & Modules -->
          <div class="row g-3 mb-4">
            <div class="col-md-6">
              <div class="text-muted small mb-2 fw-semibold">Action Permissions (Access Rights)</div>
              <div>
                <?php 
                $rights = json_decode($linkedUser['access_rights'] ?? '["Read","View"]', true);
                if(is_array($rights)):
                  foreach($rights as $r): ?>
                    <span class="badge bg-light text-dark border me-1 mb-1"><?= e($r) ?></span>
                  <?php endforeach;
                endif; ?>
              </div>
            </div>
            <div class="col-md-6">
              <div class="text-muted small mb-2 fw-semibold">Accessible Modules</div>
              <div style="max-height: 80px; overflow-y: auto;">
                <?php 
                $mods = json_decode($linkedUser['module_access'] ?? '[]', true);
                if(empty($mods)): ?>
                  <span class="badge bg-success-subtle text-success border border-success-subtle">All Standard Modules</span>
                <?php else:
                  foreach($mods as $m): ?>
                    <span class="badge bg-light text-secondary border me-1 mb-1" style="font-size: 0.7rem;"><?= e(ucfirst($m)) ?></span>
                  <?php endforeach;
                endif; ?>
              </div>
            </div>
          </div>

          <!-- Workstation, Branch & Security Policies -->
          <div class="p-3 bg-light rounded mb-4">
            <h6 class="fw-bold mb-3 text-secondary" style="font-size: 0.85rem;"><i class="bi bi-display me-1"></i>Workstation & Network Policies</h6>
            <div class="row g-3">
              <div class="col-sm-6 col-md-4">
                <div class="text-muted small">Assigned Workstation</div>
                <div class="fw-semibold font-monospace"><?= e($linkedUser['workstation_id'] ?: 'Not Assigned') ?></div>
              </div>
              <div class="col-sm-6 col-md-4">
                <div class="text-muted small">VPN / Remote Access</div>
                <div>
                  <?php if($linkedUser['vpn_access']): ?>
                    <span class="badge bg-success-subtle text-success"><i class="bi bi-wifi me-1"></i>Allowed</span>
                  <?php else: ?>
                    <span class="badge bg-danger-subtle text-danger"><i class="bi bi-shield-x me-1"></i>Restricted to Office</span>
                  <?php endif; ?>
                </div>
              </div>
              <div class="col-sm-6 col-md-4">
                <div class="text-muted small">Device / IP Restriction</div>
                <div>
                  <?php if($linkedUser['device_restriction']): ?>
                    <span class="badge bg-warning-subtle text-warning-emphasis"><i class="bi bi-geo-fill me-1"></i>IP Restrict Active</span>
                  <?php else: ?>
                    <span class="badge bg-secondary-subtle text-secondary">Standard (Unrestricted)</span>
                  <?php endif; ?>
                </div>
              </div>
              <?php if($linkedUser['device_restriction'] && !empty($linkedUser['allowed_ips'])): ?>
                <div class="col-12 mt-2">
                  <div class="text-muted small">Allowed IP Whitelist:</div>
                  <code class="small d-block bg-white p-2 rounded border"><?= nl2br(e($linkedUser['allowed_ips'])) ?></code>
                </div>
              <?php endif; ?>
            </div>
          </div>

          <!-- Telemetry & Login Audit -->
          <div class="border-top pt-3">
            <h6 class="fw-bold mb-3 text-dark"><i class="bi bi-clock-history text-info me-1"></i>Login Audit & Security Telemetry</h6>
            <div class="row g-2 mb-3">
              <div class="col-sm-6 col-md-3">
                <div class="p-2 border rounded text-center bg-white">
                  <small class="text-muted d-block" style="font-size: 0.65rem;">LAST LOGIN</small>
                  <span class="fw-semibold small"><?= $linkedUser['last_login'] ? formatDate($linkedUser['last_login']) . ' ' . date('H:i', strtotime($linkedUser['last_login'])) : 'Never' ?></span>
                </div>
              </div>
              <div class="col-sm-6 col-md-3">
                <div class="p-2 border rounded text-center bg-white">
                  <small class="text-muted d-block" style="font-size: 0.65rem;">LAST LOGIN IP</small>
                  <span class="fw-semibold small font-monospace"><?= e($linkedUser['last_login_ip'] ?: '—') ?></span>
                </div>
              </div>
              <div class="col-sm-6 col-md-3">
                <div class="p-2 border rounded text-center bg-white">
                  <small class="text-muted d-block" style="font-size: 0.65rem;">FAILED ATTEMPTS</small>
                  <span class="fw-semibold small <?= ($linkedUser['login_attempts'] ?? 0) > 0 ? 'text-danger' : 'text-success' ?>">
                    <?= (int)($linkedUser['login_attempts'] ?? 0) ?>
                  </span>
                </div>
              </div>
              <div class="col-sm-6 col-md-3">
                <div class="p-2 border rounded text-center bg-white">
                  <small class="text-muted d-block" style="font-size: 0.65rem;">LOCK STATUS</small>
                  <span class="fw-semibold small <?= !empty($linkedUser['locked_until']) && strtotime($linkedUser['locked_until']) > time() ? 'text-danger' : 'text-success' ?>">
                    <?= !empty($linkedUser['locked_until']) && strtotime($linkedUser['locked_until']) > time() ? 'Locked' : 'Normal' ?>
                  </span>
                </div>
              </div>
            </div>

            <?php if(!empty($userLogs)): ?>
              <small class="text-muted fw-semibold d-block mb-1">Recent Activity Logs:</small>
              <div class="table-responsive">
                <table class="table table-sm table-borderless small mb-0">
                  <tbody>
                    <?php foreach($userLogs as $l): ?>
                      <tr>
                        <td class="text-muted" style="width: 130px;"><?= formatDate($l['created_at']) ?></td>
                        <td><span class="badge bg-light text-dark border"><?= e($l['action']) ?></span> <?= e($l['description']) ?></td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            <?php endif; ?>
          </div>

        <?php else: ?>
          <div class="text-center py-4">
            <i class="bi bi-person-slash text-muted fs-1 mb-2 d-block"></i>
            <h6 class="fw-bold text-muted">No System User Account Provisioned</h6>
            <p class="text-muted small mb-3">This employee does not currently have CRM login access.</p>
            <?php if(isAdmin()): ?>
              <a href="<?= BASE_URL ?>/modules/employees/edit.php?id=<?= $id ?>#system-access" class="btn btn-sm btn-primary">
                <i class="bi bi-plus-lg me-1"></i>Provision System User Credentials
              </a>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- 2. Contact & Address Details -->
    <div class="crm-card">
      <div class="crm-card-body p-4">
        <h5 class="fw-bold mb-4 border-bottom pb-2"><i class="bi bi-person-lines-fill me-2 text-primary"></i>Contact & Residential Information</h5>
        <div class="row mb-4">
          <div class="col-sm-6 mb-3">
            <div class="text-muted small">Email Address</div>
            <div class="fw-semibold"><?= e($emp['email'] ?: '—') ?></div>
          </div>
          <div class="col-sm-6 mb-3">
            <div class="text-muted small">Phone Number</div>
            <div class="fw-semibold"><?= e($emp['phone'] ?: '—') ?></div>
          </div>
          <div class="col-sm-12">
            <div class="text-muted small">Emergency Contact</div>
            <div class="fw-semibold"><?= e($emp['emergency_contact'] ?: '—') ?></div>
          </div>
        </div>

        <h5 class="fw-bold mb-4 border-bottom pb-2"><i class="bi bi-geo-alt-fill me-2 text-primary"></i>Address</h5>
        <div class="row">
          <div class="col-12">
            <div class="text-muted small">Full Residential Address</div>
            <div class="fw-semibold"><?= nl2br(e($emp['address'] ?: '—')) ?></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

</div></div></div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
