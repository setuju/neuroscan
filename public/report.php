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

if ($job['status'] === 'error') {
    $errorMsg = $job['error_message'] ?? 'Unknown error';
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><title>Scan Error</title>';
    echo '<link rel="stylesheet" href="/assets/style.css"></head><body>';
    echo '<main class="container"><h1>Scan failed</h1>';
    echo '<div class="alert alert-error">' . htmlspecialchars($errorMsg) . '</div>';
    echo '<p><a href="/">Try another URL</a></p></main></body></html>';
    exit;
}

if ($job['status'] !== 'done') {
    header('Location: /scan-view.php?id=' . $id);
    exit;
}

$report = json_decode((string)$job['report_json'], true);
if (!is_array($report)) {
    http_response_code(500);
    exit('Report corrupted');
}

$e = fn($s) => htmlspecialchars((string)$s, ENT_QUOTES | ENT_HTML5, 'UTF-8');
$url = $job['url'];
$summary = $report['summary'];
$results = $report['results'];
$meta = $report['meta'];

// Status emoji
$statusLabel = $summary['status'] === 'FAIL' ? 'Action needed' : ($summary['status'] === 'WARN' ? 'Improvements suggested' : 'Looks good!');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Report: <?= $e($url) ?> — NeuroScan</title>
<link rel="stylesheet" href="/assets/style.css">
</head>
<body>

<a href="#main" class="skip-link">Skip to main content</a>

<header>
  <div class="container header-inner">
    <a href="/" class="brand">Neuro<span class="brand-accent">Scan</span></a>
    <nav aria-label="Main"><a href="/">New scan</a></nav>
  </div>
</header>

<main id="main" class="container">
  <h1>Accessibility Report</h1>
  <p style="font-size:1.1rem;">
    <strong>URL:</strong> <a href="<?= $e($url) ?>" rel="noopener noreferrer"><?= $e($url) ?></a><br>
    <strong>Status:</strong> <?= $e($statusLabel) ?><br>
    <strong>Scanned:</strong> <?= $e($meta['timestamp'] ?? '') ?> (<?= number_format($meta['duration_sec'] ?? 0, 2) ?>s)
  </p>

  <div class="grid" style="grid-template-columns: repeat(4, 1fr);">
    <div class="card" style="text-align:center;">
      <div style="font-size:2rem;color:var(--danger);font-weight:800;"><?= $summary['fails'] ?></div>
      <div>Fail</div>
    </div>
    <div class="card" style="text-align:center;">
      <div style="font-size:2rem;color:var(--warning);font-weight:800;"><?= $summary['warns'] ?></div>
      <div>Warning</div>
    </div>
    <div class="card" style="text-align:center;">
      <div style="font-size:2rem;color:var(--success);font-weight:800;"><?= $summary['passes'] ?></div>
      <div>Pass</div>
    </div>
    <div class="card" style="text-align:center;">
      <div style="font-size:2rem;color:var(--fg-muted);font-weight:800;"><?= $summary['skips'] ?></div>
      <div>Skip</div>
    </div>
  </div>

  <?php foreach ($results as $checkerName => $checks): ?>
    <?php
    $checkerFails = count(array_filter($checks, fn($c) => $c['status'] === 'FAIL'));
    $checkerWarns = count(array_filter($checks, fn($c) => $c['status'] === 'WARN'));
    $checkerPasses = count(array_filter($checks, fn($c) => $c['status'] === 'PASS'));
    ?>
    <h2><?= $e($checkerName) ?></h2>
    <p style="color:var(--fg-muted);">
      <span class="badge badge-fail"><?= $checkerFails ?> FAIL</span>
      <span class="badge badge-warn"><?= $checkerWarns ?> WARN</span>
      <span class="badge badge-pass"><?= $checkerPasses ?> PASS</span>
    </p>

    <?php foreach ($checks as $c): ?>
      <?php
      $st = $c['status'];
      if ($st === 'INFO' || $st === 'SKIP') continue;
      $badge = match($st) {
          'FAIL' => 'badge-fail',
          'WARN' => 'badge-warn',
          'PASS' => 'badge-pass',
          default => 'badge-skip',
      };
      ?>
      <div class="result-block">
        <h4>
          <span class="badge <?= $badge ?>"><?= $e($st) ?></span>
          <?= $e($c['message']) ?>
          <?php if (!empty($c['wcag'])): ?>
            <span class="wcag-tag"><?= $e($c['wcag']) ?></span>
          <?php endif; ?>
        </h4>
        <?php if (!empty($c['details']['list'])): ?>
          <ul class="result-list">
            <?php foreach (array_slice($c['details']['list'], 0, 10) as $item): ?>
              <li><?= $e($item) ?></li>
            <?php endforeach; ?>
            <?php if (($c['details']['total'] ?? 0) > 10): ?>
              <li>... and <?= ($c['details']['total'] - 10) ?> more</li>
            <?php endif; ?>
          </ul>
        <?php endif; ?>
        <?php if (!empty($c['fix'])): ?>
          <div class="fix-hint"><strong>💡 Fix:</strong> <?= $e($c['fix']) ?></div>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  <?php endforeach; ?>

  <p style="margin-top:3rem;text-align:center;">
    <a href="/" class="btn btn-primary">Scan another URL</a>
  </p>
</main>

<footer>
  <div class="container">
    <p>NeuroScan — Free accessibility scanner. AGPL-3.0.</p>
    <p><a href="https://github.com/setuju/neuroscan">Source code</a> · <a href="https://hack4service-neurohack.devpost.com/">Hack4Service 2026</a></p>
  </div>
</footer>

</body>
</html>
