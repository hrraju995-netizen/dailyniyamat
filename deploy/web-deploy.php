<?php
/**
 * Daily Niyamat - Web-based Deployment Runner
 * Access this via: https://dailyniyamat.com/deploy.php
 */

error_reporting(E_ALL);
ini_set('display_errors', '1');
set_time_limit(300);

echo "<pre style='background:#0f172a; color:#4ade80; padding:24px; font-family:monospace; line-height:1.55; border-radius:8px;'>";
echo "=== Starting Daily Niyamat Web Deployment ===\n\n";

$candidates = array_filter([
    getenv('HOME') ?: ($_SERVER['HOME'] ?? null),
    dirname(__DIR__),
    dirname(dirname(__DIR__)),
]);

$repo = null;
foreach ($candidates as $homeDir) {
    $tryRepo = rtrim($homeDir, '/\\') . '/repositories/dailyniyamat';
    if (is_dir($tryRepo)) {
        $repo = $tryRepo;
        break;
    }
}

if (! $repo) {
    echo "Error: Could not locate repositories/dailyniyamat from " . __DIR__ . "\n";
    echo "</pre>";
    exit(1);
}

$script = $repo . '/deploy/cpanel-deploy.sh';

if (function_exists('shell_exec')) {
    echo "Running cpanel-deploy.sh from {$repo}...\n\n";
    $output = shell_exec("HOME=" . escapeshellarg(dirname(dirname($repo))) . " bash " . escapeshellarg($script) . " 2>&1");
    echo htmlspecialchars($output ?: "No output");
} else {
    echo "Notice: shell_exec is disabled on this server.\n";
}

echo "\n\n=== Deployment Finished ===";
echo "</pre>";
