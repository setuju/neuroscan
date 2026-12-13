<?php
declare(strict_types=1);

spl_autoload_register(function ($class) {
    if (strpos($class, 'NeuroScan\\') !== 0) return;
    $file = __DIR__ . '/../src/' . str_replace('\\', '/', substr($class, 9)) . '.php';
    if (file_exists($file)) require $file;
});

$id = (string)($_GET['id'] ?? '');
if (!preg_match('/^[a-f0-9]{16}$/', $id)) {
    http_response_code(400);
    exit('Invalid job ID');
}

$config = new NeuroScan\Core\Config(__DIR__ . '/../.env');
$db = new NeuroScan\Core\Db(__DIR__ . '/../storage/neuroscan.sqlite');

$jobs = $db->query("SELECT * FROM jobs WHERE id = ?", [$id]);
if (empty($jobs)) {
    http_response_code(404);
    exit('Job not found');
}
$job = $jobs[0];

// Trigger scan if pending
if ($job['status'] === 'pending') {
    $db->execute("UPDATE jobs SET status = 'running', started_at = datetime('now') WHERE id = ? AND status = 'pending'", [$id]);

    // Synchronous scan (fast, ~3 sec)
    ignore_user_abort(true);
    set_time_limit(60);

    try {
        $scanner = new NeuroScan\Scanner($config);
        $result = $scanner->scan($job['url']);

        $db->execute(
            "UPDATE jobs SET status = 'done', completed_at = datetime('now'),
             total_fails = ?, total_warns = ?, total_passes = ?, total_skips = ?,
             duration_sec = ?, report_json = ?
             WHERE id = ?",
            [
                $result['summary']['fails'],
                $result['summary']['warns'],
                $result['summary']['passes'],
                $result['summary']['skips'],
                $result['meta']['duration_sec'] ?? 0,
                json_encode($result, JSON_INVALID_UTF8_SUBSTITUTE | JSON_UNESCAPED_SLASHES),
                $id,
            ]
        );
    } catch (Throwable $e) {
        $db->execute(
            "UPDATE jobs SET status = 'error', completed_at = datetime('now'), error_message = ? WHERE id = ?",
            [substr($e->getMessage(), 0, 500), $id]
        );
    }

    // Refresh
    header('Location: /report.php?id=' . $id);
    exit;
}

header('Location: /report.php?id=' . $id);
exit;
