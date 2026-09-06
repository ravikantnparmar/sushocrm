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
    'git fetch origin',
    'git reset --hard origin/main',
    'git clean -fd',
];

foreach ($commands as $cmd) {
    echo "$ $cmd\n";
    $output = [];
    $returnCode = 0;
    exec($cmd . ' 2>&1', $output, $returnCode);
    foreach ($output as $line) {
        echo "  $line\n";
    }
    echo "  [exit: $returnCode]\n\n";
    if ($returnCode !== 0 && strpos($cmd, 'safe.directory') === false) {
        echo "ERROR: Command failed!\n";
    }
}

echo "\n=== Done ===\n";
echo "Latest commit: ";
echo shell_exec('git log --oneline -1 2>&1');
