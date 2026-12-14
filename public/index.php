<?php
$error = (string)($_GET['error'] ?? '');
$title = 'Inclusive web audit';
require 'includes/header.php';
?>
<div class="hero">
  <h1 class="hero-title">Is your site kind to <span style="color:var(--accent);">different minds?</span></h1>
  <p class="hero-sub">
    1 in 5 people have different brains (ADHD, autism, dyslexia).
    Many sites are hard for them to use. NeuroScan finds these problems fast.
  </p>
  <?php if ($error !== ''): ?>
    <div class="alert alert-error" style="max-width: 600px; margin: 0 auto 1rem;"><?= htmlspecialchars($error, ENT_QUOTES) ?></div>
  <?php endif; ?>

  <form method="post" action="/scan.php" class="scan-form glass">
    <label for="url-input" class="sr-only">Website URL</label>
    <?php $prefillUrl = (isset($_GET['url']) && is_string($_GET['url']) && preg_match('#^https?://#i', trim($_GET['url']))) ? trim($_GET['url']) : ''; ?>
    <input type="url" id="url-input" name="url" value="<?= htmlspecialchars($prefillUrl, ENT_QUOTES, 'UTF-8') ?>" required placeholder="https://example.com" autocomplete="url">
    <button type="submit" class="btn btn-primary">Scan now</button>
  </form>

  <div class="ext-banner glass">
    <div class="ext-banner-info">
      <div class="ext-eyebrow">🔬 Browser Extension v0.6.1 · DevTools Mode</div>
      <p>
        Testing a live web app, a logged-in page, or want <strong>DevTools Accessibility Tree (CDP 1.3)</strong> checks? Run NeuroScan right inside your browser tab.
      </p>
    </div>
    <div class="ext-actions">
      <a href="https://github.com/setuju/neuroscan-ext/releases/download/v0.6.1/neuroscan-firefox-v0.6.1.zip" class="btn-chip">🦊 Firefox</a>
      <a href="https://github.com/setuju/neuroscan-ext/releases/download/v0.6.1/neuroscan-edge-v0.6.1.zip" class="btn-chip">🌐 Edge</a>
      <a href="https://github.com/setuju/neuroscan-ext/releases/download/v0.6.1/neuroscan-chrome-v0.6.1.zip" class="btn-chip">🧩 Chrome</a>
      <a href="https://github.com/setuju/neuroscan-ext" target="_blank" rel="noopener" aria-label="GitHub source code (opens in new tab)" class="btn-chip">Source ↗</a>
    </div>
  </div>
</div>

<div class="section">
  <h2 class="section-title">What we check</h2>
  <div class="cards-grid">
    <div class="card glass">
      <div class="card-icon">♿</div>
      <h3>WCAG 2.2 AA Basics</h3>
      <p>Checks for missing alt text, form labels, clear headings, page language, and skip links so screen readers work well.</p>
    </div>
    <div class="card glass">
      <div class="card-icon">🧠</div>
      <h3>Cognitive Load (ADHD)</h3>
      <p>Finds pages with too many links, long walls of text, and messy menus that tire out the brain fast.</p>
    </div>
    <div class="card glass">
      <div class="card-icon">📖</div>
      <h3>Reading Level (Dyslexia)</h3>
      <p>Checks reading ease, sentence length, and hard words so your text stays clear and easy to read.</p>
    </div>
    <div class="card glass">
      <div class="card-icon">🎬</div>
      <h3>Motion Safety (Autism)</h3>
      <p>Finds auto-play videos and looping motion, and checks if the page respects <code>prefers-reduced-motion</code>.</p>
    </div>
    <div class="card glass">
      <div class="card-icon">🔤</div>
      <h3>Typography &amp; Text Layout</h3>
      <p>Checks line spacing (&ge; 1.5), clean sans-serif fonts, and text alignment so lines are easy to track.</p>
    </div>
    <div class="card glass">
      <div class="card-icon">🎨</div>
      <h3>Color &amp; Sensory Balance</h3>
      <p>Flags harsh pure black-on-white glare (<code>#000</code> on <code>#FFF</code>) that can strain sensitive eyes.</p>
    </div>
    <div class="card glass">
      <div class="card-icon">🧭</div>
      <h3>Predictability &amp; Navigation</h3>
      <p>Finds links that open in a new tab without warning and icon buttons that lack clear text labels.</p>
    </div>
    <div class="card glass">
      <div class="card-icon">🔬</div>
      <h3>DevTools Engine (Extension)</h3>
      <p>Reads the browser Accessibility Tree (<code>AXTree</code>) and tests reduced motion live inside your active tab.</p>
    </div>
  </div>
</div>

<div class="section">
  <h2 class="section-title">How it works</h2>
  <div class="steps-card glass">
    <div class="step-row">
      <div class="step-num">1</div>
      <div class="step-text"><strong>Scan via Web or Extension:</strong> Paste any public link above, or click the NeuroScan icon on your active tab.</div>
    </div>
    <div class="step-row">
      <div class="step-num">2</div>
      <div class="step-text"><strong>Safe &amp; Private Checks:</strong> Our server never runs third-party scripts, and the extension scans locally with zero tracking.</div>
    </div>
    <div class="step-row">
      <div class="step-num">3</div>
      <div class="step-text"><strong>Fast Multi-Layer Audit:</strong> Runs WCAG 2.2 AA and W3C COGA checks across HTML, live CSS, animations, and DevTools AXTree.</div>
    </div>
    <div class="step-row">
      <div class="step-num">4</div>
      <div class="step-text"><strong>Clear Fixes &amp; JSON:</strong> Get copy-paste code fixes, a shareable report link, or clean JSON output for your workflow.</div>
    </div>
    <div class="steps-footer">
      <strong style="color: var(--fg);">Why different minds matter:</strong> Standard tools miss ADHD, autism, and dyslexia needs. We bridge WCAG 2.2 with W3C COGA.
    </div>
  </div>
</div>
<?php require 'includes/footer.php'; ?>
