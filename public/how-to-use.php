<?php
$title = 'How to Use';
$description = 'Learn how to use NeuroScan via Web Scanner, Cross-Browser Extension (Firefox, Edge, Chrome), or CLI.';
require 'includes/header.php';
?>
<div class="page-content glass">
    <h1>How to Use NeuroScan</h1>

    <h2>Option 1: Web Scanner (Instant &amp; Shareable)</h2>
    <ol>
      <li style="margin-bottom: 0.6rem;">Go to the <a href="/">homepage</a> and enter the URL of any public website (e.g., <code>https://example.com</code>).</li>
      <li style="margin-bottom: 0.6rem;">Click <strong>Scan now</strong>. NeuroScan fetches the page source without executing third-party scripts and runs all 7 neuro-accessibility checkers in ~3 seconds.</li>
      <li style="margin-bottom: 0.6rem;">Review your <strong>FAIL</strong> (critical barriers), <strong>WARN</strong> (recommended improvements), and <strong>PASS</strong> items, complete with copy-paste code fixes and a shareable report URL.</li>
    </ol>

    <h2>Option 2: Browser Extension (DevTools Precision)</h2>
    <p>For JavaScript-heavy web apps (SPAs), authenticated pages behind logins, or engine-level DevTools verification, run NeuroScan directly inside your browser:</p>
    <ul>
      <li style="margin-bottom: 0.6rem;"><strong>Install from Official Add-on Stores:</strong> Get NeuroScan directly on <a href="https://microsoftedge.microsoft.com/addons/detail/neuroscan-%E2%80%94-neurodivergen/jngjjggekhoplbcomalofnoogcmjklaa" target="_blank" rel="noopener" aria-label="Microsoft Edge Add-ons (opens in new tab)">Microsoft Edge Add-ons</a> (Published) or <a href="https://addons.mozilla.org/en-US/addon/neuroscan-neurodivergent/" target="_blank" rel="noopener" aria-label="Firefox Add-ons AMO (opens in new tab)">Firefox Add-ons (AMO)</a>.</li>
      <li style="margin-bottom: 0.6rem;"><strong>Manual / Browser (.zip) Package:</strong> Download the latest Firefox, Edge, or Chrome package from <a href="/versions.php">Versions &amp; Releases</a> or <a href="https://github.com/setuju/neuroscan-ext" target="_blank" rel="noopener" aria-label="github.com/setuju/neuroscan-ext on GitHub (opens in new tab)">github.com/setuju/neuroscan-ext</a>.</li>
      <li style="margin-bottom: 0.6rem;"><strong>Quick Scan Tab (All Browsers):</strong> Audits live <code>window.getComputedStyle()</code> values, heading hierarchy, reading level, and active <code>document.getAnimations()</code> loops locally in milliseconds.</li>
      <li style="margin-bottom: 0.6rem;"><strong>🔬 DevTools Audit (Chrome &amp; Edge):</strong> Attaches Chrome DevTools Protocol (<code>CDP 1.3</code>) to inspect Chromium's native <strong>Full Accessibility Tree (<code>AXTree</code>)</strong> and live-emulate <code>prefers-reduced-motion: reduce</code>.</li>
      <li style="margin-bottom: 0.6rem;"><strong>Open Full Web Report ↗:</strong> Click inside the extension popup to launch <code>neuro.saturumah.net</code> with your active tab URL automatically pre-filled.</li>
    </ul>

    <h2>Option 3: CLI Scanner (CI/CD &amp; Automation)</h2>
    <p>Run NeuroScan from your terminal or automated pipeline using the open-source repository (<a href="https://github.com/setuju/neuroscan" target="_blank" rel="noopener" aria-label="github.com/setuju/neuroscan on GitHub (opens in new tab)">github.com/setuju/neuroscan</a>):</p>
    <div class="fix-hint">
      <code style="font-size: 0.92rem;">php bin/scan https://example.com --json</code>
    </div>

        <h2>Video Walkthrough</h2>
    <p>Prefer a quick visual overview? Watch our 2-minute walkthrough covering the Web Scanner, Microsoft Edge &amp; Firefox extensions, and Chromium DevTools <code>CDP 1.3</code> Accessibility Tree auditing:</p>
    <div class="fix-hint" style="margin-bottom: 1.5rem;">
      <a href="https://www.youtube.com/watch?v=y8A15q-zzTc" target="_blank" rel="noopener noreferrer" aria-label="Watch NeuroScan Video Demo on YouTube (opens in new tab)" style="font-weight: 700;">&#9654; Watch NeuroScan Video Demo on YouTube &nearr;</a>
    </div>

    <h2>Who is this for?</h2>
    <ul>
      <li><strong>Developers &amp; Designers:</strong> Catch cognitive, sensory, and WCAG 2.2 barriers before launch.</li>
      <li><strong>Content Creators:</strong> Verify if your writing is clear and accessible to dyslexic readers.</li>
      <li><strong>QA Engineers &amp; Agencies:</strong> Combine automated CLI JSON checks with live DevTools Accessibility Tree audits.</li>
    </ul>
  </div>
<?php require 'includes/footer.php'; ?>
