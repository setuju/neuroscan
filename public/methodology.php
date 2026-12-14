<?php
$title = 'Methodology';
$description = 'How NeuroScan checks for neuro-inclusive design. Learn about our WCAG, ADHD, Dyslexia, Autism, and DevTools CDP detection methods.';
require 'includes/header.php';
?>
<div class="page-content glass">
  <h1>Methodology</h1>
  <p style="font-size: 1.2rem; color: var(--fg-muted); margin-bottom: 2rem; padding-bottom: 1rem; border-bottom: 1px solid rgba(255,255,255,0.1);">How NeuroScan checks for neuro-inclusive design.</p>

  <h2>1. Our Approach</h2>
  <p>NeuroScan is built on the principle that traditional WCAG compliance is necessary but not sufficient. Standard accessibility tools check for missing alt tags and color contrast, but they miss the psychological and cognitive barriers faced by neurodivergent users.</p>
  <p>Our suite combines standard WCAG 2.2 AA checks with custom heuristics derived from <strong>empirical HCI research</strong> and the <strong>W3C COGA</strong> guidelines, designed specifically for ADHD, Autism, and Dyslexia—available via both server-side static analysis and live in-browser DevTools inspection.</p>

  <h2 style="margin-top: 4rem; margin-bottom: 2rem;">2. The Checkers &amp; DevTools Engine</h2>

  <div class="cards-grid" style="margin-bottom: 4rem;">

    <!-- Card 1 -->
    <div class="card glass">
      <h3 style="margin-top:0;">1. WCAG 2.2 AA Basics</h3>
      <p>We inspect foundational accessibility markers: language tags, viewport zoom rules, form labels, alternative text, heading hierarchy, skip-to-content links, and accessible button names.</p>
      <p style="font-size: 0.85rem; color: #94a3b8; margin-top: auto; padding-top: 1rem;"><em>Reference:</em> <a href="https://doi.org/10.1145/3677846.3677854" target="_blank">Aljedaani et al. (2024). ACM.</a></p>
    </div>

    <!-- Card 2 -->
    <div class="card glass">
      <h3 style="margin-top:0;">2. Cognitive Load (ADHD)</h3>
      <p>ADHD is characterized by working memory deficits and attention dysregulation. We measure link density, form complexity, intrusive elements (modals), and detect <strong>Dense Text Blocks</strong> (>300 words without visual breaks) because sustained attention requires visual rest.</p>
      <p style="font-size: 0.85rem; color: #94a3b8; margin-top: auto; padding-top: 1rem;"><em>References:</em> <a href="https://discovery.ucl.ac.uk/id/eprint/10209703/" target="_blank">Tcherdakoff et al. (2025). ACM CHIWORK.</a> | <a href="https://ieeexplore.ieee.org/document/11395058" target="_blank">IEEE (2025).</a></p>
    </div>

    <!-- Card 3 -->
    <div class="card glass">
      <h3 style="margin-top:0;">3. Reading Level (Dyslexia & ASD)</h3>
      <p>We extract visible text and calculate both the Flesch-Kincaid readability score and the <strong>SMOG Index</strong>. We also detect the longest sentence (>35 words), jargon density, and <strong>idioms</strong> (which confuse literal thinkers).</p>
      <p style="font-size: 0.85rem; color: #94a3b8; margin-top: auto; padding-top: 1rem;"><em>References:</em> <a href="https://www.semanticscholar.org/reader/497277a060db151846d7c270b7e159009ae7a981" target="_blank">IJACSA (2025).</a> | <a href="https://doi.org/10.1089/aut.2018.0020" target="_blank">Raymaker et al. (2019). Autism in Adulthood.</a></p>
    </div>

    <!-- Card 4 -->
    <div class="card glass">
      <h3 style="margin-top:0;">4. Motion Safety (Autism / Sensory)</h3>
      <p>Autistic users often experience sensory overload. We scan for auto-playing media, <code>&lt;marquee&gt;</code> tags, infinite CSS/Web Animations, and ensure the site respects <code>prefers-reduced-motion</code>. We also detect <strong>Vestibular Triggers</strong> (scale, rotate, perspective) that cause motion sickness.</p>
      <p style="font-size: 0.85rem; color: #94a3b8; margin-top: auto; padding-top: 1rem;"><em>Reference:</em> <a href="https://doi.org/10.1145/3821402.3830166" target="_blank">Wang &amp; Jiang (2026). ACM.</a></p>
    </div>

    <!-- Card 5 -->
    <div class="card glass">
      <h3 style="margin-top:0;">5. Typography & Text Layout</h3>
      <p>Based on eye-tracking studies, we check for sans-serif fonts, minimum font sizes (16px), line-height (≥1.5), letter-spacing (≥0.12em), left-aligned text (no justify), and the absence of ALL CAPS paragraphs.</p>
      <p style="font-size: 0.85rem; color: #94a3b8; margin-top: auto; padding-top: 1rem;"><em>References:</em> <a href="https://doi.org/10.1145/2513383.2513447" target="_blank">Rello &amp; Baeza-Yates (2013). ASSETS.</a> | <a href="https://doi.org/10.1073/pnas.1205566109" target="_blank">Zorzi et al. (2012). PNAS.</a></p>
    </div>

    <!-- Card 6 -->
    <div class="card glass">
      <h3 style="margin-top:0;">6. Color & Sensory Balance</h3>
      <p>Individuals with ASD often have hypersensitive visual processing. We warn against pure black-on-white contrast (glare), high-saturation backgrounds (neon colors), and patterns/images behind text.</p>
      <p style="font-size: 0.85rem; color: #94a3b8; margin-top: auto; padding-top: 1rem;"><em>References:</em> <a href="https://www.nature.com/articles/nrn.2017.112" target="_blank">Robertson &amp; Baron-Cohen (2017). Nature Reviews Neuroscience.</a> | <a href="https://www.bdadyslexia.org.uk/" target="_blank">British Dyslexia Association (2023).</a></p>
    </div>

    <!-- Card 7 -->
    <div class="card glass">
      <h3 style="margin-top:0;">7. Predictability & Navigation</h3>
      <p>We scan for unexpected context changes (<code>onchange</code> handlers), links opening in new tabs without warning, and icon-only buttons or links lacking text labels. Consistency is critical for autistic users.</p>
      <p style="font-size: 0.85rem; color: #94a3b8; margin-top: auto; padding-top: 1rem;"><em>Reference:</em> <a href="https://doi.org/10.1080/0144929X.2018.1551933" target="_blank">Eraslan et al. (2019). Behaviour &amp; Information Technology.</a></p>
    </div>

    <!-- Card 8 -->
    <div class="card glass">
      <h3 style="margin-top:0;">8. DevTools Engine (CDP 1.3)</h3>
      <p>In the <strong>NeuroScan Browser Extension</strong>, we inspect live <code>getComputedStyle()</code>, running <code>document.getAnimations()</code>, Chromium's native <strong>Full Accessibility Tree (<code>Accessibility.getFullAXTree</code>)</strong>, and live-emulate <code>prefers-reduced-motion: reduce</code>.</p>
      <p style="font-size: 0.85rem; color: #94a3b8; margin-top: auto; padding-top: 1rem;"><em>Standard:</em> <a href="https://www.w3.org/WAI/ARIA/apg/" target="_blank">W3C WAI-ARIA &amp; Chrome DevTools Protocol</a></p>
    </div>

  </div>

  <h2>3. Static vs. In-Browser Precision &amp; Limitations</h2>
  <p><strong>Automated tools cannot replace human judgment.</strong> The server-side web scanner parses initial static HTML without executing JavaScript—which is fast and privacy-preserving, but may miss client-rendered elements on React, Vue, or Next.js applications.</p>
  <p>To overcome this limitation, use the <a href="https://github.com/setuju/neuroscan-ext" target="_blank" rel="noopener">NeuroScan Browser Extension (v0.6.1)</a> to audit the live rendered DOM, computed CSS, and native DevTools Accessibility Tree directly inside your browser. NeuroScan serves as a starting point for deeper manual testing with neurodivergent users.</p>
</div>
<?php require 'includes/footer.php'; ?>
