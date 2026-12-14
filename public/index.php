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

  <div class="glass" style="max-width: 720px; margin: 1.5rem auto 0; padding: 1rem 1.35rem; border-radius: 14px; border: 1px solid rgba(56, 189, 248, 0.25); text-align: left; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem;">
    <div style="flex: 1 1 360px;">
      <div style="font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.06em; color: #38bdf8; font-weight: 700; margin-bottom: 0.25rem;">
        🔬 Browser Extension v0.6.1 · DevTools Mode
      </div>
      <p style="margin: 0; font-size: 0.92rem; color: #cbd5e1; line-height: 1.5;">
        Testing a dynamic web app, a logged-in page, or want <strong>DevTools Accessibility Tree (CDP 1.3)</strong> checks? Run NeuroScan right inside your browser tab.
      </p>
    </div>
    <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; align-items: center;">
      <a href="https://github.com/setuju/neuroscan-ext/releases/download/v0.6.1/neuroscan-firefox-v0.6.1.zip" class="btn" style="padding: 0.45rem 0.85rem; font-size: 0.84rem; background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.14);">🦊 Firefox</a>
      <a href="https://github.com/setuju/neuroscan-ext/releases/download/v0.6.1/neuroscan-edge-v0.6.1.zip" class="btn" style="padding: 0.45rem 0.85rem; font-size: 0.84rem; background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.14);">🌐 Edge</a>
      <a href="https://github.com/setuju/neuroscan-ext/releases/download/v0.6.1/neuroscan-chrome-v0.6.1.zip" class="btn" style="padding: 0.45rem 0.85rem; font-size: 0.84rem; background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.14);">🧩 Chrome</a>
      <a href="https://github.com/setuju/neuroscan-ext" target="_blank" rel="noopener" aria-label="GitHub source code (opens in new tab)" class="btn" style="padding: 0.45rem 0.85rem; font-size: 0.84rem; color: #7dd3fc;">Source ↗</a>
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
  <div class="card glass" style="max-width: 800px; margin: 0 auto; padding: 2.5rem;">
    <div style="display: flex; gap: 1.5rem; margin-bottom: 1.5rem;">
      <div style="background: rgba(56, 189, 248, 0.15); color: #38bdf8; border-radius: 50%; width: 2.5rem; height: 2.5rem; display: flex; align-items: center; justify-content: center; font-weight: bold; flex-shrink: 0;">1</div>
      <div style="color: #f1f5f9; font-size: 1.05rem; margin-top: 0.35rem;"><strong>Scan via Web or Extension:</strong> Paste any public link above, or click the NeuroScan extension on your active tab.</div>
    </div>
    <div style="display: flex; gap: 1.5rem; margin-bottom: 1.5rem;">
      <div style="background: rgba(56, 189, 248, 0.15); color: #38bdf8; border-radius: 50%; width: 2.5rem; height: 2.5rem; display: flex; align-items: center; justify-content: center; font-weight: bold; flex-shrink: 0;">2</div>
      <div style="color: #f1f5f9; font-size: 1.05rem; margin-top: 0.35rem;"><strong>Safe &amp; Private Checks:</strong> Our server never runs third-party scripts, and the extension scans locally with zero tracking.</div>
    </div>
    <div style="display: flex; gap: 1.5rem; margin-bottom: 1.5rem;">
      <div style="background: rgba(56, 189, 248, 0.15); color: #38bdf8; border-radius: 50%; width: 2.5rem; height: 2.5rem; display: flex; align-items: center; justify-content: center; font-weight: bold; flex-shrink: 0;">3</div>
      <div style="color: #f1f5f9; font-size: 1.05rem; margin-top: 0.35rem;"><strong>Fast Multi-Layer Audit:</strong> Runs WCAG 2.2 AA and W3C COGA checks across HTML, live CSS, animations, and DevTools AXTree.</div>
    </div>
    <div style="display: flex; gap: 1.5rem; margin-bottom: 1.5rem;">
      <div style="background: rgba(56, 189, 248, 0.15); color: #38bdf8; border-radius: 50%; width: 2.5rem; height: 2.5rem; display: flex; align-items: center; justify-content: center; font-weight: bold; flex-shrink: 0;">4</div>
      <div style="color: #f1f5f9; font-size: 1.05rem; margin-top: 0.35rem;"><strong>Clear Fixes &amp; JSON:</strong> Get copy-paste code fixes, a shareable report link, or clean JSON output for your workflow.</div>
    </div>
    <div style="text-align: center; padding-top: 1.75rem; border-top: 1px solid rgba(255,255,255,0.1); color: #94a3b8; font-size: 0.98rem; margin-top: 1.75rem;">
      <strong style="color: #f1f5f9;">Why different minds matter:</strong> Standard tools miss ADHD, autism, and dyslexia needs. We bridge WCAG 2.2 with W3C COGA.
    </div>
  </div>
</div>
<?php require 'includes/footer.php'; ?>
