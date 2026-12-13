<?php
declare(strict_types=1);

spl_autoload_register(function ($class) {
    if (strpos($class, 'NeuroScan\\') !== 0) return;
    $file = __DIR__ . '/../src/' . str_replace('\\', '/', substr($class, 9)) . '.php';
    if (file_exists($file)) require $file;
});

$id = (string)($_GET['id'] ?? '');
if (!preg_match('/^[a-f0-9]{16}$/', $id)) { http_response_code(400); exit('Invalid job ID'); }

$config = new NeuroScan\Core\Config(__DIR__ . '/../.env');
$db = new NeuroScan\Core\Db(__DIR__ . '/../storage/neuroscan.sqlite');

$jobs = $db->query("SELECT * FROM jobs WHERE id = ?", [$id]);
if (empty($jobs)) { http_response_code(404); exit('Job not found'); }
$job = $jobs[0];

$url = $job['url'] ?? 'Unknown URL';
$summary = [
    'fails' => (int)($job['total_fails'] ?? 0),
    'warns' => (int)($job['total_warns'] ?? 0),
    'passes' => (int)($job['total_passes'] ?? 0),
    'skips' => (int)($job['total_skips'] ?? 0)
];
$report = json_decode((string)$job['report_json'], true);
$results = $report['results'] ?? [];
$scanError = $report['meta']['error'] ?? null;
$scanStatus = $report['summary']['status'] ?? '';

// Render error page if scan was blocked or failed
if ($scanError !== null || $scanStatus === 'ERROR' || empty($results)) {
    $title = 'Scan Incomplete';
    require 'includes/header.php';
    ?>
    <div class="container" style="padding: 4rem 1.5rem;">
      <div class="glass page-content" style="max-width: 700px; margin: 0 auto; text-align: center;">
        <h1 style="color: var(--warning); margin-bottom: 1rem;">⚠️ Scan Incomplete</h1>
        <p style="font-size: 1.15rem; color: #f1f5f9; margin-bottom: 2rem;">
          <?= htmlspecialchars($scanError ?? 'The target website returned an empty, blocked, or unparseable response.') ?>
        </p>
        <p style="color: #94a3b8; margin-bottom: 2rem;">
          Target: <strong style="color: #38bdf8;"><?= htmlspecialchars($url) ?></strong>
        </p>
        <div style="background: rgba(245, 158, 11, 0.1); border-left: 4px solid var(--warning); padding: 1.25rem; text-align: left; margin-bottom: 2rem; border-radius: 0.5rem;">
          <strong style="color: #f1f5f9;">Why did this happen?</strong>
          <ul style="color: #cbd5e1; margin: 0.75rem 0 0 1.5rem; line-height: 1.8;">
            <li>The website uses <strong>Cloudflare / WAF bot protection</strong> (challenge page)</li>
            <li>The website returned a <strong>CAPTCHA</strong> or anti-bot soft-block page</li>
            <li>The domain is <strong>dead, expired, or unreachable</strong></li>
            <li>The website blocks automated user-agents</li>
          </ul>
        </div>
        <a href="/" class="btn btn-primary">Try another URL</a>
      </div>
    </div>
    <?php
    require 'includes/footer.php';
    exit;
}

// Logika Profil
$profileSummary = [
    'ADHD' => ['fails' => 0, 'warns' => 0],
    'Dyslexia' => ['fails' => 0, 'warns' => 0],
    'Autism' => ['fails' => 0, 'warns' => 0],
];
$profileMap = [
    'Cognitive Load (ADHD-friendly)' => 'ADHD',
    'Reading Level (Dyslexia-friendly)' => 'Dyslexia',
    'Typography & Text Layout' => 'Dyslexia',
    'Motion Safety (Autism/Sensory)' => 'Autism',
    'Color & Sensory Balance' => 'Autism',
    'Predictability & Navigation' => 'Autism',
];
foreach ($results as $checkerName => $checks) {
    $profile = $profileMap[$checkerName] ?? null;
    if ($profile) {
        foreach ($checks as $c) {
            if ($c['status'] === 'FAIL') $profileSummary[$profile]['fails']++;
            if ($c['status'] === 'WARN') $profileSummary[$profile]['warns']++;
        }
    }
}

$profileStatus = [];
foreach ($profileSummary as $p => $data) {
    if ($data['fails'] > 0) {
        $profileStatus[$p] = ['label' => 'Needs Work', 'class' => 'danger', 'detail' => "({$data['fails']} Fail)"];
    } elseif ($data['warns'] > 0) {
        $profileStatus[$p] = ['label' => 'Moderate', 'class' => 'warning', 'detail' => "({$data['warns']} Warn)"];
    } else {
        $profileStatus[$p] = ['label' => 'Good', 'class' => 'success', 'detail' => ''];
    }
}

$title = 'Accessibility Report';
require 'includes/header.php';
?>
<div class="container" style="padding-top: 2rem; padding-bottom: 4rem;">
  <div class="glass page-content" style="max-width: 100%;">
    <h1 style="margin-bottom: 0.5rem;">Accessibility Report</h1>
    <p style="font-size: 1.1rem; color: #94a3b8; margin-bottom: 2rem;">URL: <strong style="color: #38bdf8;"><?= htmlspecialchars($url) ?></strong></p>

    <!-- Profile Summaries -->
    <div class="cards-grid" style="max-width: none; grid-template-columns: repeat(3, 1fr); margin-bottom: 3rem;">
      <?php 
      $profileTooltips = [
          'ADHD' => 'Calculated from: Cognitive Load (ADHD)',
          'Dyslexia' => 'Calculated from: Reading Level, Typography & Text Layout',
          'Autism' => 'Calculated from: Motion Safety, Color & Sensory Balance, Predictability & Navigation'
      ];
      foreach (['ADHD' => 'ADHD-Friendly', 'Dyslexia' => 'Dyslexia-Friendly', 'Autism' => 'Autism-Friendly'] as $key => $label): 
      ?>
        <div class="card glass" style="text-align: center; padding: 1.5rem;" title="<?= $profileTooltips[$key] ?>">
          <h3 style="margin-top: 0; color: var(--accent); cursor: help;"><?= $label ?> <button type="button" aria-label="Details for <?= $label ?>" style="background:none; border:none; color:var(--accent); font-size:0.8rem; cursor:help; padding:0; vertical-align:middle;">ⓘ</button></h3>
          <div style="font-size: 2rem; font-weight: bold; color: var(--<?= $profileStatus[$key]['class'] ?>);"><?= $profileStatus[$key]['label'] ?></div>
          <div style="color: #94a3b8;"><?= $profileStatus[$key]['detail'] ?></div>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Overall Summary -->
    <div class="cards-grid" style="max-width: none; grid-template-columns: repeat(4, 1fr); margin-bottom: 3rem;">
      <div class="card glass" style="text-align: center; padding: 1rem;">
        <div style="font-size: 2rem; font-weight: bold; color: var(--danger);"><?= $summary['fails'] ?></div>
        <div style="color: #94a3b8;">Fail</div>
      </div>
      <div class="card glass" style="text-align: center; padding: 1rem;">
        <div style="font-size: 2rem; font-weight: bold; color: var(--warning);"><?= $summary['warns'] ?></div>
        <div style="color: #94a3b8;">Warning</div>
      </div>
      <div class="card glass" style="text-align: center; padding: 1rem;">
        <div style="font-size: 2rem; font-weight: bold; color: var(--success);"><?= $summary['passes'] ?></div>
        <div style="color: #94a3b8;">Pass</div>
      </div>
      <div class="card glass" style="text-align: center; padding: 1rem;">
        <div style="font-size: 2rem; font-weight: bold; color: #94a3b8;"><?= $summary['skips'] ?></div>
        <div style="color: #94a3b8;">Skip</div>
      </div>
    </div>

    <!-- Findings -->
    <?php foreach ($results as $checkerName => $checks): ?>
      <?php
      $checkerFails = count(array_filter($checks, fn($c) => $c['status'] === 'FAIL'));
      $checkerWarns = count(array_filter($checks, fn($c) => $c['status'] === 'WARN'));
      $checkerPasses = count(array_filter($checks, fn($c) => $c['status'] === 'PASS'));
      $checkerSkips = count(array_filter($checks, fn($c) => $c['status'] === 'SKIP'));
      ?>
      <h2 style="margin-top: 3rem; color: #f1f5f9;"><?= htmlspecialchars($checkerName) ?></h2>
      <div style="margin-bottom: 1.5rem; display: flex; gap: 0.5rem;">
        <span class="badge badge-fail"><?= $checkerFails ?> FAIL</span>
        <span class="badge badge-warn"><?= $checkerWarns ?> WARN</span>
        <span class="badge badge-pass"><?= $checkerPasses ?> PASS</span>
        <?php if ($checkerSkips > 0): ?>
          <span class="badge badge-skip"><?= $checkerSkips ?> SKIP</span>
        <?php endif; ?>
      </div>

      <?php foreach ($checks as $c): ?>
        <?php
        $st = $c['status'];
        if ($st === 'INFO') continue; // Tampilkan SKIP, sembunyikan INFO
        $badge = match($st) {
            'FAIL' => 'badge-fail',
            'WARN' => 'badge-warn',
            'PASS' => 'badge-pass',
            default => 'badge-skip',
        };
        ?>
        <?php $isSkip = ($st === 'SKIP'); ?>
        <div class="card glass" style="margin-bottom: 1rem; padding: 1.5rem; <?= $isSkip ? 'opacity: 0.6; border-style: dashed;' : '' ?>">
          <div style="display: flex; align-items: flex-start; gap: 1rem; margin-bottom: 0.5rem;">
            <span class="badge <?= $badge ?>"><?= $st ?></span>
            <h4 style="margin: 0; font-size: 1.1rem; color: #f1f5f9;">
              <?= htmlspecialchars($c['message']) ?>
              <?php if (!empty($c['wcag'])): ?><span class="wcag-tag"><?= htmlspecialchars($c['wcag']) ?></span><?php endif; ?>
            </h4>
          </div>
          <?php if (!empty($c['details']['list'])): ?>
            <ul style="margin-top: 1rem; padding-left: 1.5rem; color: #94a3b8;">
              <?php foreach (array_slice($c['details']['list'], 0, 10) as $item): ?>
                <li><?= htmlspecialchars($item) ?></li>
              <?php endforeach; ?>
              <?php if (($c['details']['total'] ?? 0) > 10): ?><li>... and <?= ($c['details']['total'] - 10) ?> more</li><?php endif; ?>
            </ul>
          <?php endif; ?>
          <?php if (!empty($c['fix'])): ?>
            <div style="margin-top: 1rem; padding: 1rem; background: rgba(56, 189, 248, 0.1); border-left: 3px solid #38bdf8; border-radius: 0.5rem;">
              <strong style="color: #38bdf8;">💡 Fix:</strong> <?= htmlspecialchars($c['fix']) ?>
            </div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    <?php endforeach; ?>

    <div style="text-align: center; margin-top: 4rem;">
      <a href="/" class="btn btn-primary">Scan another URL</a>
    </div>
  </div>
</div>
<?php require 'includes/footer.php'; ?>
