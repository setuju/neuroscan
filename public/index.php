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
    <input type="url" id="url-input" name="url" required placeholder="https://example.com" autocomplete="url">
    <button type="submit" class="btn btn-primary">Scan now</button>
  </form>
</div>

<div class="section">
  <h2 class="section-title">What we check</h2>
  <div class="cards-grid">
    <div class="card glass">
      <div class="card-icon">♿</div>
      <h3>WCAG 2.2 Basics</h3>
      <p>Checks for missing alt text, form labels, page language, and skip links. Ensures your site meets WCAG 2.2 standards so screen readers can navigate properly.</p>
    </div>
    <div class="card glass">
      <div class="card-icon">🧠</div>
      <h3>Cognitive Load (ADHD)</h3>
      <p>Finds too many links, confusing menus, and annoying popups. Reduces brain overload by checking for dense text blocks, too many buttons, and distracting modals.</p>
    </div>
    <div class="card glass">
      <div class="card-icon">📖</div>
      <h3>Reading Level (Dyslexia)</h3>
      <p>Checks if the text is too long or uses hard words. Analyzes readability scores, sentence length, and complex jargon so everyone can read easily.</p>
    </div>
    <div class="card glass">
      <div class="card-icon">🎬</div>
      <h3>Motion Safety (Autism)</h3>
      <p>Finds auto-play videos and flashing motion that cause sensory issues. We detect auto-playing media, flashing elements, and ensure your site respects the <code>prefers-reduced-motion</code> setting.</p>
    </div>
  </div>
</div>

<div class="section">
  <h2 class="section-title">How it works</h2>
  <div class="card glass" style="max-width: 800px; margin: 0 auto; padding: 2.5rem;">
    <div style="display: flex; gap: 1.5rem; margin-bottom: 1.5rem;">
      <div style="background: rgba(56, 189, 248, 0.15); color: #38bdf8; border-radius: 50%; width: 2.5rem; height: 2.5rem; display: flex; align-items: center; justify-content: center; font-weight: bold; flex-shrink: 0;">1</div>
      <div style="color: #f1f5f9; font-size: 1.1rem; margin-top: 0.4rem;">Paste a link to any public website.</div>
    </div>
    <div style="display: flex; gap: 1.5rem; margin-bottom: 1.5rem;">
      <div style="background: rgba(56, 189, 248, 0.15); color: #38bdf8; border-radius: 50%; width: 2.5rem; height: 2.5rem; display: flex; align-items: center; justify-content: center; font-weight: bold; flex-shrink: 0;">2</div>
      <div style="color: #f1f5f9; font-size: 1.1rem; margin-top: 0.4rem;">We read the page code. We do not run scripts.</div>
    </div>
    <div style="display: flex; gap: 1.5rem; margin-bottom: 1.5rem;">
      <div style="background: rgba(56, 189, 248, 0.15); color: #38bdf8; border-radius: 50%; width: 2.5rem; height: 2.5rem; display: flex; align-items: center; justify-content: center; font-weight: bold; flex-shrink: 0;">3</div>
      <div style="color: #f1f5f9; font-size: 1.1rem; margin-top: 0.4rem;">7 checks run in 3 seconds.</div>
    </div>
    <div style="display: flex; gap: 1.5rem; margin-bottom: 1.5rem;">
      <div style="background: rgba(56, 189, 248, 0.15); color: #38bdf8; border-radius: 50%; width: 2.5rem; height: 2.5rem; display: flex; align-items: center; justify-content: center; font-weight: bold; flex-shrink: 0;">4</div>
      <div style="color: #f1f5f9; font-size: 1.1rem; margin-top: 0.4rem;">Get a clear report with easy fixes.</div>
    </div>
    <div style="text-align: center; padding-top: 2rem; border-top: 1px solid rgba(255,255,255,0.1); color: #94a3b8; font-size: 1rem; margin-top: 2rem;">
      <strong style="color: #f1f5f9;">Why neurodiversity?</strong> Other tools miss ADHD, autism, and dyslexia needs. We focus on them.
    </div>
  </div>
</div>
<?php require 'includes/footer.php'; ?>
