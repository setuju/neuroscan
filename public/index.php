<?php
declare(strict_types=1);
$error = (string)($_GET['error'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>NeuroScan — Accessibility for neurodivergent minds</title>
<meta name="description" content="Scan websites for accessibility barriers that impact neurodivergent users — ADHD, autism, dyslexia, and more. Free, no signup.">
<link rel="stylesheet" href="/assets/style.css">
</head>
<body>

<a href="#main" class="skip-link">Skip to main content</a>

<header>
  <div class="container header-inner">
    <a href="/" class="brand">Neuro<span class="brand-accent">Scan</span></a>
    <nav aria-label="Main navigation">
      <a href="#features">Features</a>
      <a href="#how">How it works</a>
    </nav>
  </div>
</header>

<main id="main">
  <section class="hero">
    <div class="container">
      <h1 class="hero-title">Is your website kind to neurodivergent minds?</h1>
      <p class="hero-sub">
        15-20% of people are neurodivergent — ADHD, autism, dyslexia, dyscalculia.
        Most websites ignore their needs. NeuroScan finds the barriers in seconds.
      </p>

      <?php if ($error !== ''): ?>
        <div class="alert alert-error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES) ?></div>
      <?php endif; ?>

      <form method="post" action="/scan.php" class="scan-form" autocomplete="off">
        <label for="url-input" style="position:absolute;left:-9999px;">Website URL</label>
        <input type="url" id="url-input" name="url" required
               placeholder="https://example.com"
               pattern="https?://.+"
               autocomplete="url"
               spellcheck="false"
               autofocus>
        <button type="submit" class="btn btn-primary btn-large">Scan now</button>
      </form>
      <p class="form-note">Free. No signup. Rate limit: 3 scans per hour.</p>
    </div>
  </section>

  <section id="features" class="container">
    <h2>What we check</h2>
    <p>Four specialized checkers, each targeting a different aspect of neurodivergent experience.</p>
    <div class="grid">
      <div class="card">
        <div class="card-icon">♿</div>
        <h3>WCAG 2.1 AA Basics</h3>
        <p>Alt text, labels, lang, viewport, buttons, skip links. The foundational accessibility checks.</p>
      </div>
      <div class="card">
        <div class="card-icon">🧠</div>
        <h3>Cognitive Load (ADHD)</h3>
        <p>Too many links, nested navigation, auto-carousels, popup fatigue. Reduces overwhelm.</p>
      </div>
      <div class="card">
        <div class="card-icon">📖</div>
        <h3>Reading Level (Dyslexia)</h3>
        <p>Flesch-Kincaid score, sentence length, jargon detection. Easier to read.</p>
      </div>
      <div class="card">
        <div class="card-icon">🎬</div>
        <h3>Motion Safety (Autism)</h3>
        <p>Autoplay videos, flashing, prefers-reduced-motion support. Sensory safety.</p>
      </div>
    </div>
  </section>

  <section id="how" class="container container-narrow">
    <h2>How it works</h2>
    <ol style="font-size:1.1rem;line-height:2;">
      <li>Paste your website URL</li>
      <li>We fetch the page (HTML only, no JavaScript execution)</li>
      <li>4 checkers run in parallel (~3 seconds)</li>
      <li>Get a detailed report with fix suggestions</li>
    </ol>
    <p style="margin-top:2rem;">
      <strong>Why neurodiversity?</strong> Existing tools focus on WCAG general.
      Nobody specializes in barriers that impact ADHD, autism, and dyslexia specifically.
      We do.
    </p>
  </section>
</main>

<footer>
  <div class="container">
    <p>NeuroScan — Built for Hack4Service: AccessHack 2026. AGPL-3.0.</p>
    <p><a href="https://github.com/setuju/neuroscan">View source</a></p>
  </div>
</footer>

</body>
</html>
