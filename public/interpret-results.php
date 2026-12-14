<?php
$title = 'Interpret Results';
$description = 'Understand how to read your NeuroScan accessibility report, including FAIL, WARN, PASS, SKIP, and DevTools CDP findings.';
require 'includes/header.php';
?>
<div class="page-content glass">
    <h1>How to Interpret Results</h1>

    <h2>Status Levels</h2>
    <ul style="list-style: none; padding: 0;">
      <li style="margin-bottom: 1rem;"><span class="badge badge-fail">FAIL</span> A critical barrier that can actively block, overwhelm, or distress neurodivergent users.</li>
      <li style="margin-bottom: 1rem;"><span class="badge badge-warn">WARN</span> A cognitive or sensory usability issue that should be improved, even if it does not completely block access.</li>
      <li style="margin-bottom: 1rem;"><span class="badge badge-pass">PASS</span> The accessibility check succeeded.</li>
      <li style="margin-bottom: 1rem;"><span class="badge badge-skip">SKIP</span> The check was not applicable (for example, insufficient paragraph text to compute reading level).</li>
    </ul>

    <h2>The "Fix" Hint</h2>
    <p>For every <strong>FAIL</strong> or <strong>WARN</strong>, look for the <strong>💡 Fix Hint</strong> box. NeuroScan provides concrete code or CSS adjustments you can apply immediately.</p>
    <div class="fix-hint">
      <p style="margin: 0; font-size: 0.95rem;">Example: Add <code>aria-label="Search"</code> to icon-only buttons or set <code>line-height: 1.5;</code> on body text.</p>
    </div>

    <h2>Web Report vs. Browser Extension Engines</h2>
    <ul>
      <li style="margin-bottom: 0.75rem;"><strong>Web Scanner (<code>neuro.saturumah.net</code>):</strong> Evaluates initial server-delivered HTML and CSS across 7 core checkers, generating a shareable report URL.</li>
      <li style="margin-bottom: 0.75rem;"><strong>Quick Scan Tab (Firefox, Chrome, Edge):</strong> Evaluates live client-rendered DOM, final <code>window.getComputedStyle()</code> values, and active <code>document.getAnimations()</code> loops directly inside your active browser tab.</li>
      <li style="margin-bottom: 0.75rem;"><strong>DevTools Audit Engine (<code>chrome-devtools-cdp-1.3</code>):</strong> Available in Chrome and Edge; attaches Chrome DevTools Protocol to inspect Chromium's native <strong>Full Accessibility Tree (<code>Accessibility.getFullAXTree</code>)</strong> and live-emulate <code>prefers-reduced-motion: reduce</code>.</li>
    </ul>

    <h2>Reading &amp; Exporting the Report</h2>
    <p>Findings are grouped by audit category. Address all <strong>FAIL</strong> items first, followed by <strong>WARN</strong> items. Both the web report and the browser extension allow you to copy or export structured <strong>JSON</strong> results for CI/CD pipelines and issue trackers.</p>
  </div>
<?php require 'includes/footer.php'; ?>
