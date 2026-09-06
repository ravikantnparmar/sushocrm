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
    setFlash('danger', 'Employee not found.');
    header('Location: ' . BASE_URL . '/modules/employees/index.php');
    exit;
}

// Prevent self-deletion
if (!empty($emp['user_id']) && (int)$emp['user_id'] === (int)$_SESSION['user_id']) {
    setFlash('danger', 'You cannot delete your own employee record / user account.');
    header('Location: ' . BASE_URL . '/modules/employees/index.php');
    exit;
}

db()->beginTransaction();
try {
    $userId = $emp['user_id'];
    if (!empty($userId)) {
        // Immediately disable user login to prevent orphaned active credentials
        db()->prepare("UPDATE users SET is_active = 0 WHERE id = ?")->execute([$userId]);
    }

    // Delete employee record (attendance and salary slips cascade)
    db()->prepare("DELETE FROM employees WHERE id = ?")->execute([$id]);

    // If user account exists, attempt clean deletion if no foreign constraints prevent it
    if (!empty($userId)) {
        try {
            db()->prepare("DELETE FROM users WHERE id = ?")->execute([$userId]);
            logActivity('settings', 'delete', "Deleted user account ID: $userId (Emp: {$emp['name']})", $userId);
        } catch (Exception $e) {
            // If historical records (invoices, leads, activity logs) reference this user, keep deactivated
            logActivity('settings', 'update', "Deactivated user account ID: $userId due to employee deletion", $userId);
        }
    }

    logActivity('employees', 'delete', "Deleted employee: {$emp['name']} ({$emp['emp_code']})", $id);
    db()->commit();
    setFlash('success', "Employee '{$emp['name']}' deleted successfully.");
} catch (Exception $e) {
    db()->rollBack();
    setFlash('danger', 'Failed to delete employee: ' . $e->getMessage());
}

header('Location: ' . BASE_URL . '/modules/employees/index.php');
exit;
