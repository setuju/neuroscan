<?php
declare(strict_types=1);

$title = 'Versions & Releases';
$description = 'Automated release and tag history for NeuroScan synced from GitHub.';
require 'includes/header.php';

$owner = 'setuju';
$repo  = 'neuroscan-ext';

$cacheDir = __DIR__ . '/../storage/cache';
if (!is_dir($cacheDir) && !@mkdir($cacheDir, 0750, true)) {
    $cacheDir = sys_get_temp_dir();
}
$cacheFile = rtrim($cacheDir, '/') . "/neuroscan_gh_{$owner}_{$repo}.json";
$cacheTtl  = 900; // 15 menit

function safe_https_url(string $url, string $fallback): string {
    $trimmed = trim($url);
    if ($trimmed === '' || !filter_var($trimmed, FILTER_VALIDATE_URL)) {
        return $fallback;
    }
    $parts = parse_url($trimmed);
    $scheme = strtolower((string)($parts['scheme'] ?? ''));
    if ($scheme !== 'https') {
        return $fallback;
    }
    return $trimmed;
}

function fetch_github_api_json(string $url): ?array {
    $headers = [
        'User-Agent: NeuroScan-Version-Sync/1.0 (+https://neuro.saturumah.net)',
        'Accept: application/vnd.github+json',
        'X-GitHub-Api-Version: 2022-11-28',
    ];

    $raw = false;
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        if ($ch !== false) {
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => false,
                CURLOPT_CONNECTTIMEOUT => 5,
                CURLOPT_TIMEOUT        => 8,
                CURLOPT_HTTPHEADER     => $headers,
            ]);
            $res = curl_exec($ch);
            $status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            if (is_string($res) && $status >= 200 && $status < 300) {
                $raw = $res;
            }
        }
    }

    if ($raw === false && (bool)ini_get('allow_url_fopen')) {
        $ctx = stream_context_create([
            'http' => [
                'method'           => 'GET',
                'timeout'          => 8,
                'follow_location'  => 0,
                'header'           => implode("\r\n", $headers) . "\r\n",
            ],
        ]);
        $res = @file_get_contents($url, false, $ctx);
        if (is_string($res) && $res !== '') {
            $raw = $res;
        }
    }

    if (!is_string($raw) || $raw === '') {
        return null;
    }

    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : null;
}

$releases = null;
if (is_file($cacheFile) && (time() - filemtime($cacheFile)) < $cacheTtl) {
    $cachedRaw = @file_get_contents($cacheFile);
    if (is_string($cachedRaw) && $cachedRaw !== '') {
        $cached = json_decode($cachedRaw, true);
        if (is_array($cached)) {
            $releases = $cached;
        }
    }
}

if ($releases === null) {
    $apiReleases = fetch_github_api_json("https://api.github.com/repos/{$owner}/{$repo}/releases?per_page=15");
    if (is_array($apiReleases) && count($apiReleases) > 0) {
        $releases = $apiReleases;
        @file_put_contents($cacheFile, json_encode($releases, JSON_UNESCAPED_SLASHES), LOCK_EX);
    } else {
        $apiTags = fetch_github_api_json("https://api.github.com/repos/{$owner}/{$repo}/tags?per_page=15");
        if (is_array($apiTags)) {
            $releases = array_map(static function (array $t) use ($owner, $repo): array {
                $tag = (string)($t['name'] ?? '');
                $sha = substr((string)($t['commit']['sha'] ?? ''), 0, 7);
                return [
                    'tag_name'     => $tag,
                    'name'         => $tag,
                    'published_at' => '',
                    'html_url'     => "https://github.com/{$owner}/{$repo}/releases/tag/" . rawurlencode($tag),
                    'body'         => $sha !== '' ? "Tagged commit {$sha}" : '',
                    'assets'       => [],
                ];
            }, $apiTags);
            @file_put_contents($cacheFile, json_encode($releases, JSON_UNESCAPED_SLASHES), LOCK_EX);
        } elseif (is_file($cacheFile)) {
            $staleRaw = @file_get_contents($cacheFile);
            $stale = is_string($staleRaw) ? json_decode($staleRaw, true) : null;
            $releases = is_array($stale) ? $stale : [];
        } else {
            $releases = [];
        }
    }
}

$repoBaseUrl = "https://github.com/{$owner}/{$repo}";
$releasesPageUrl = "{$repoBaseUrl}/releases";
?>
<div class="page-content glass">
  <h1>Versions &amp; Releases</h1>
  <p style="color: var(--fg-muted); margin-bottom: 2rem; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 1rem;">
    Automatically synced from <a href="<?= htmlspecialchars($repoBaseUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" aria-label="GitHub repository (opens in new tab)" style="color: var(--accent);">github.com/<?= htmlspecialchars($owner . '/' . $repo, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></a> &middot; Cached every 15 minutes.
  </p>

  <?php if (empty($releases)): ?>
    <p style="color: var(--fg-muted);">
      Release information could not be fetched right now. View releases directly on
      <a href="<?= htmlspecialchars($releasesPageUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" aria-label="GitHub Releases (opens in new tab)" style="color: var(--accent);">GitHub Releases</a>.
    </p>
  <?php else: ?>
    <ul>
      <?php foreach ($releases as $rel): ?>
        <?php
          if (!is_array($rel)) {
              continue;
          }
          $tagName = (string)($rel['tag_name'] ?? $rel['name'] ?? 'Release');
          $relName = (string)($rel['name'] ?? $tagName);
          $relUrl  = safe_https_url((string)($rel['html_url'] ?? ''), $releasesPageUrl);
          $pubAt   = '';
          if (!empty($rel['published_at'])) {
              $ts = strtotime((string)$rel['published_at']);
              if ($ts !== false) {
                  $pubAt = gmdate('Y-m-d', $ts);
              }
          }
          $noteText = trim((string)($rel['body'] ?? ''));
          $assets   = is_array($rel['assets'] ?? null) ? $rel['assets'] : [];
        ?>
        <li style="margin-bottom: 1.5rem;">
          <strong>
            <a href="<?= htmlspecialchars($relUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= htmlspecialchars($relName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?> release on GitHub (opens in new tab)" style="color: var(--accent);">
              <?= htmlspecialchars($relName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
            </a>
          </strong>
          <code><?= htmlspecialchars($tagName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></code>
          <?php if ($pubAt !== ''): ?>
            <span style="color: var(--fg-muted);"> &mdash; <?= htmlspecialchars($pubAt, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
          <?php endif; ?>

          <?php if ($noteText !== ''): ?>
            <p style="color: var(--fg-muted); margin: 0.45rem 0 0; font-size: 0.92rem; white-space: pre-line;">
              <?= htmlspecialchars(mb_strimwidth($noteText, 0, 500, '...'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
            </p>
          <?php endif; ?>

          <?php if (!empty($assets)): ?>
            <ul style="margin-top: 0.5rem;">
              <?php foreach ($assets as $asset): ?>
                <?php
                  if (!is_array($asset)) {
                      continue;
                  }
                  $assetName = (string)($asset['name'] ?? 'archive.zip');
                  $assetUrl  = safe_https_url((string)($asset['browser_download_url'] ?? ''), $relUrl);
                ?>
                <li>
                  <a href="<?= htmlspecialchars($assetUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" aria-label="Download <?= htmlspecialchars($assetName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?> (opens in new tab)" style="color: var(--fg-muted);">
                    <?= htmlspecialchars($assetName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                  </a>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</div>
<?php require 'includes/footer.php'; ?>
