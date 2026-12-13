<?php
declare(strict_types=1);

spl_autoload_register(function ($class) {
    if (strpos($class, 'NeuroScan\\') !== 0) return;
    $file = __DIR__ . '/../src/' . str_replace('\\', '/', substr($class, 9)) . '.php';
    if (file_exists($file)) require $file;
});

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /');
    exit;
}

$url = trim((string)($_POST['url'] ?? ''));
if (!filter_var($url, FILTER_VALIDATE_URL) || !preg_match('#^https?://#i', $url)) {
    header('Location: /?error=' . urlencode('Invalid URL. Must start with http:// or https://'));
    exit;
}

// ─── SSRF Defense in Depth ────────────────────────────
$host = strtolower(parse_url($url, PHP_URL_HOST) ?? '');
$blockedNames = ['localhost', 'localhost.localdomain', 'metadata.google.internal', 'metadata'];
if ($host === '' || in_array($host, $blockedNames, true)) {
    header('Location: /?error=' . urlencode('Blocked: internal hostname'));
    exit;
}
// Resolve host and reject if any IP is private/reserved
$ips = filter_var($host, FILTER_VALIDATE_IP) ? [$host] : (gethostbynamel($host) ?: []);
if (empty($ips)) {
    header('Location: /?error=' . urlencode('DNS resolution failed for target host'));
    exit;
}
foreach ($ips as $ip) {
    if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
        header('Location: /?error=' . urlencode('Blocked: target resolves to private/reserved IP address'));
        exit;
    }
}

$config = new NeuroScan\Core\Config(__DIR__ . '/../.env');
$db = new NeuroScan\Core\Db(__DIR__ . '/../storage/neuroscan.sqlite');

// Rate limit: 3 per hour per IP
$ip = $_SERVER['HTTP_CF_CONNECTING_IP'] ?? $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
$row = $db->query("SELECT count, window_start FROM rate_limits WHERE ip_address = ? AND action = 'scan'", [$ip]);
if (!empty($row)) {
    $last = strtotime($row[0]['window_start']);
    $count = (int)$row[0]['count'];
    if (time() - $last < 3600 && $count >= 3) {
        header('Location: /?error=' . urlencode('Rate limit: 3 scans per hour. Please try again later.'));
        exit;
    }
    if (time() - $last < 3600) {
        $db->execute("UPDATE rate_limits SET count = count + 1 WHERE ip_address = ? AND action = 'scan'", [$ip]);
    } else {
        $db->execute("REPLACE INTO rate_limits (ip_address, action, count, window_start) VALUES (?, 'scan', 1, datetime('now'))", [$ip]);
    }
} else {
    $db->execute("INSERT INTO rate_limits (ip_address, action, count, window_start) VALUES (?, 'scan', 1, datetime('now'))", [$ip]);
}

// Create job
$id = bin2hex(random_bytes(8));
$db->execute(
    "INSERT INTO jobs (id, url, status, ip_address) VALUES (?, ?, 'pending', ?)",
    [$id, $url, $ip]
);

header('Location: /scan-view.php?id=' . $id);
exit;
