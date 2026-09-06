<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/db.php';

function isLoggedIn(): bool {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function requireLogin(): void {
    if (!isLoggedIn() || currentUser() === null) {
        if (isset($_SESSION['user_id'])) {
            session_unset();
        }
        header('Location: ' . BASE_URL . '/modules/auth/login.php');
        exit;
    }
}

function currentUser(): ?array {
    if (!isLoggedIn()) return null;
    static $user = null;
    if ($user === null) {
        $stmt = db()->prepare("
            SELECT u.*, r.name AS role_name, r.slug AS role_slug, r.permissions,
                   e.id AS employee_id, e.emp_code, e.status AS employee_status, e.branch AS employee_branch, e.reporting_manager_id
            FROM users u 
            JOIN roles r ON u.role_id = r.id 
            LEFT JOIN employees e ON e.user_id = u.id
            WHERE u.id = ?
        ");
        $stmt->execute([$_SESSION['user_id']]);
        $row = $stmt->fetch();
        if ($row && !empty($row['is_active'])) {
            // If employee record is linked, employee must be active
            if ($row['employee_id'] && $row['employee_status'] !== 'active') {
                $user = null;
            } else {
                $user = $row;
            }
        } else {
            $user = null;
        }
    }
    return $user;
}

function currentRole(): string {
    $u = currentUser();
    return $u['role_slug'] ?? 'user';
}

function isSuperAdmin(): bool { return currentRole() === 'super_admin'; }
function isAdmin(): bool      { return in_array(currentRole(), ['super_admin', 'admin']); }

function requireRole(array $roles): void {
    requireLogin();
    if (!in_array(currentRole(), $roles)) {
        setFlash('danger', 'Access restricted to authorized personnel only.');
        header('Location: ' . BASE_URL . '/modules/dashboard/index.php');
        exit;
    }
}

function hasPermission(string $module, string $action = 'view'): bool {
    $user = currentUser();
    if (!$user) return false;
    if (isSuperAdmin()) return true; // Super Admin has full access

    // Check module-level restriction if configured
    if (!empty($user['module_access'])) {
        $allowedModules = json_decode($user['module_access'], true);
        if (is_array($allowedModules) && !empty($allowedModules)) {
            if (!in_array($module, $allowedModules)) {
                return false;
            }
        }
    }

    if (isAdmin()) return true; // Admin has full access if module is allowed
    $permissions = json_decode($user['permissions'] ?? '{}', true);
    return isset($permissions[$module]) && in_array($action, (array)$permissions[$module]);
}

function requirePermission(string $module, string $action = 'view'): void {
    requireLogin();
    if (!hasPermission($module, $action)) {
        setFlash('danger', 'You do not have permission to ' . $action . ' ' . $module . '.');
        header('Location: ' . BASE_URL . '/modules/dashboard/index.php');
        exit;
    }
}

function loginUser(array $user): void {
    session_regenerate_id(true);
    $_SESSION['user_id']    = $user['id'];
    $_SESSION['user_name']  = $user['name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['username']   = $user['username'] ?? '';
    $_SESSION['role_id']    = $user['role_id'];
    $_SESSION['last_activity'] = time();
    $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    // Update last login and IP
    db()->prepare("UPDATE users SET last_login = NOW(), last_login_ip = ?, login_attempts = 0 WHERE id = ?")->execute([$ip, $user['id']]);
}

function logoutUser(): void {
    session_unset();
    session_destroy();
}
