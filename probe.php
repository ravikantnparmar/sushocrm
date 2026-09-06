<?php
// Deployment probe — returns JSON status to verify Hostinger deployment
header('Content-Type: application/json');
echo json_encode([
    'status'      => 'OK',
    'deployed_at' => date('Y-m-d H:i:s T'),
    'php_version' => PHP_VERSION,
    'server'      => $_SERVER['HTTP_HOST'] ?? 'unknown',
    'sync_time'   => '2026-09-06 22:25:00 IST',
]);
