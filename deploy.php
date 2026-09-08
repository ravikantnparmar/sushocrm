<?php
/**
 * Git Pull Deployment Script for Hostinger
 * ==========================================
 * PURPOSE: Force-pull latest code from GitHub to this server
 * SECURITY: Protected by secret token — DO NOT leave unprotected
 *
 * USAGE (via browser or curl):
 *   https://studioanecdote.co/deploy.php?token=SushoCRM_Deploy_2026
 *
 * AFTER USE: Delete this file or set DEPLOY_TOKEN to a strong random string
 */

define('DEPLOY_TOKEN', 'SushoCRM_Deploy_2026');
define('REPO_DIR', __DIR__);  // The directory where git pull should run

// ─── Auth ────────────────────────────────────────────────────────────────────
$token = $_GET['token'] ?? $_POST['token'] ?? '';
if (!hash_equals(DEPLOY_TOKEN, $token)) {
    http_response_code(403);
    die(json_encode(['error' => 'Forbidden — invalid token']));
}

// ─── Execute git pull ─────────────────────────────────────────────────────────
header('Content-Type: text/plain');
echo "=== SushoCRM Deployment Pull ===\n";
echo "Time: " . date('Y-m-d H:i:s T') . "\n";
echo "Directory: " . REPO_DIR . "\n\n";

// Change to project directory and pull
chdir(REPO_DIR);

$commands = [
    'git config --global --add safe.directory ' . escapeshellarg(REPO_DIR),
    'git remote set-url origin https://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@github.com/ravikantnparmar/sushocrm.git',
    'git fetch origin main',
    'git reset --hard origin/main',
    'git clean -fd',
    'git remote set-url origin https://github.com/ravikantnparmar/sushocrm.git',
];

foreach ($commands as $cmd) {
    // Mask token in output
    $displayCmd = preg_replace('/ghp_[a-zA-Z0-9]+@/', '***@', $cmd);
    echo "$ $displayCmd\n";
    $output = [];
    $returnCode = 0;
    exec($cmd . ' 2>&1', $output, $returnCode);
    foreach ($output as $line) {
        $cleanLine = preg_replace('/ghp_[a-zA-Z0-9]+@/', '***@', $line);
        echo "  $cleanLine\n";
    }
    echo "  [exit: $returnCode]\n\n";
    if ($returnCode !== 0 && strpos($cmd, 'safe.directory') === false) {
        echo "ERROR: Command failed!\n";
    }
}

echo "\n=== Database Sync ===\n";
require_once REPO_DIR . '/config/db.php';
try {
    $pdo = db();
    $delStatuses = $pdo->exec("DELETE FROM `lead_statuses` WHERE `status_name` IN ('Warm Lead', 'Cold Lead', 'Hot Lead', 'Lost Lead')");
    $delProds = $pdo->exec("DELETE FROM `interested_products` WHERE `product_name` IN (
        'Partition Systems', 'Shower Enclosures', 'Flush Doors', 'Illuminated Walls', 
        'Glass Surface', 'Decorative Panels', 'Office Partitions', 'Sliding Doors', 
        'Cladding Panels', 'Handrails & Balustrades'
    )");
    $pdo->exec("INSERT INTO `interested_products` (`id`, `product_name`, `sort_order`, `is_active`) VALUES 
        (4, 'Cabinets & Storage Solutions', 4, 1),
        (5, 'Wooden Cabinet', 5, 1),
        (6, 'Mirror', 6, 1),
        (7, 'LED Mirrors', 7, 1),
        (8, 'Modular Kitchen', 8, 1),
        (9, 'Wardrobe', 9, 1),
        (10, 'Vanity Units', 10, 1)
        ON DUPLICATE KEY UPDATE `product_name` = VALUES(`product_name`), `is_active` = VALUES(`is_active`), `sort_order` = VALUES(`sort_order`)");

    echo "Deleted lead statuses: $delStatuses\n";
    echo "Deleted interested products: $delProds\n";
    $activeProds = $pdo->query("SELECT product_name FROM interested_products WHERE is_active = 1 ORDER BY sort_order ASC")->fetchAll(PDO::FETCH_COLUMN);
    echo "Active interested products: " . implode(', ', $activeProds) . "\n";
} catch (Exception $e) {
    echo "Database sync error: " . $e->getMessage() . "\n";
}

echo "\n=== Done ===\n";
echo "Latest commit: ";
echo shell_exec('git log --oneline -1 2>&1');

