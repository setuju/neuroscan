<?php
$error = (string)($_GET['error'] ?? '');
$title = 'Inclusive web audit';
require 'includes/header.php';
?>
<style>
  .ext-banner {
    max-width: 820px;
    margin: 1.75rem auto 0;
    padding: 1.4rem 1.75rem;
    border-radius: 1rem;
    border: 1px solid rgba(56, 189, 248, 0.28);
    text-align: left;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 1.25rem;
  }
  .ext-banner-info { flex: 1 1 380px; }
  .ext-eyebrow {
    font-family: inherit;
    font-size: 0.85rem;
    font-weight: 700;
    letter-spacing: 0.03em;
    color: var(--accent);
    margin-bottom: 0.4rem;
    display: flex;
    align-items: center;
    gap: 0.45rem;
  }
  .ext-banner-info p {
    margin: 0;
    font-family: inherit;
    font-size: 1rem;
    color: var(--fg-muted);
    line-height: 1.65;
    max-width: none;
  }
  .ext-banner-info strong {
    color: var(--fg);
    font-weight: 600;
  }
  .ext-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 0.55rem;
    align-items: center;
  }
  .btn-chip {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.5rem 0.9rem;
    font-family: inherit;
    font-size: 0.92rem;
    font-weight: 600;
    border-radius: 0.6rem;
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.16);
    color: var(--fg);
    text-decoration: none;
    transition: border-color 0.2s, background 0.2s, color 0.2s;
  }
  .btn-chip:hover {
    background: rgba(56, 189, 248, 0.16);
    border-color: var(--accent);
    color: #fff;
  }

  /* Unified Section Header so titles blend harmoniously with cards */
  .section-header {
    text-align: center;
    max-width: 680px;
    margin: 0 auto 2.5rem;
  }
  .section-kicker {
    display: inline-block;
    font-size: 0.8rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: var(--accent);
    background: rgba(56, 189, 248, 0.12);
    border: 1px solid rgba(56, 189, 248, 0.25);
    padding: 0.28rem 0.8rem;
    border-radius: 999px;
    margin-bottom: 0.75rem;
  }
  .section-header .section-title {
    margin-bottom: 0.6rem;
    font-size: 2rem;
    letter-spacing: -0.015em;
    color: #f8fafc;
  }
  .section-lead {
    margin: 0 auto;
    font-size: 1.05rem;
    line-height: 1.65;
    color: var(--fg-muted);
  }

  .steps-card {
    max-width: 820px;
    margin: 0 auto;
    padding: 2.25rem;
    border-radius: 1rem;
  }
  .step-row {
    display: flex;
    align-items: flex-start;
    gap: 1.15rem;
    margin-bottom: 1.4rem;
  }
  .step-num {
    background: rgba(56, 189, 248, 0.16);
    color: var(--accent);
    border: 1px solid rgba(56, 189, 248, 0.32);
    border-radius: 50%;
    width: 2.25rem;
    height: 2.25rem;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    flex-shrink: 0;
  }
  .step-text {
    color: var(--fg-muted);
    font-size: 1rem;
    line-height: 1.65;
    padding-top: 0.15rem;
  }
  .step-text strong {
    color: var(--fg);
  }
  .steps-footer {
    text-align: center;
    padding-top: 1.5rem;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    color: var(--fg-muted);
    font-size: 0.98rem;
    line-height: 1.65;
    margin-top: 1.5rem;
  }
</style>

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

<section class="section" aria-labelledby="heading-check">
  <div class="section-header">
    <span class="section-kicker">8 Audit Layers</span>
    <h2 id="heading-check" class="section-title">What we check</h2>
    <p class="section-lead">
      Every scan combines WCAG 2.2 AA fundamentals with W3C Cognitive Accessibility (COGA) rules to uncover barriers that automated tools often miss.
    </p>
  </div>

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
</section>

<section class="section" aria-labelledby="heading-works">
  <div class="section-header">
    <span class="section-kicker">Simple &amp; Private Workflow</span>
    <h2 id="heading-works" class="section-title">How it works</h2>
    <p class="section-lead">
      Audit public websites on the web or inspect dynamic apps locally inside your browser—with zero third-party tracking.
    </p>
  </div>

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
    <div class="steps-footer" style="display:flex;flex-wrap:wrap;gap:0.75rem;align-items:center;justify-content:space-between;border-bottom:1px solid var(--border, rgba(148,163,184,0.2));padding-bottom:1rem;margin-bottom:1rem;">
      <div>
        <strong style="color: var(--fg);">Browser Extension v0.6.1:</strong>
        <span>Install directly from <a href="https://microsoftedge.microsoft.com/addons/detail/neuroscan-%E2%80%94-neurodivergen/jngjjggekhoplbcomalofnoogcmjklaa" target="_blank" rel="noopener">Microsoft Edge Add-ons</a> or view on <a href="https://addons.mozilla.org/en-US/addon/neuroscan-neurodivergent/" target="_blank" rel="noopener">Firefox Add-ons (AMO)</a>.</span>
      </div>
    </div>
    <div class="steps-footer">
      <strong style="color: var(--fg);">Why different minds matter:</strong> Standard tools miss ADHD, autism, and dyslexia needs. We bridge WCAG 2.2 with W3C COGA.
    </div>
  </div>
</section>
<?php require 'includes/footer.php'; ?>
