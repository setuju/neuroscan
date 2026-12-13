<?php
$title = 'Privacy Policy';
$description = 'NeuroScan Privacy Policy.';
require 'includes/header.php';
?>
<div class="page-content glass">
    <h1>Privacy Policy</h1>
    <p style="color: var(--fg-muted); margin-bottom: 2rem; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 1rem;"><em>Last updated: December 2026</em></p>

    <h2>1. Data We Collect</h2>
    <ul>
      <li><strong>URL Scanned:</strong> We store the URL you scan to generate the report.</li>
      <li><strong>IP Address:</strong> We temporarily store your IP address for rate-limiting (3 scans/hour).</li>
      <li><strong>Report Data:</strong> The HTML analysis results are stored to serve the report.</li>
    </ul>

    <h2>2. Data We DO NOT Collect</h2>
    <ul>
      <li>We do not collect your name, email, or personal identity (unless you contact us).</li>
      <li>We do not execute JavaScript on scanned sites (protecting their privacy).</li>
      <li>We do not sell any data to third parties.</li>
    </ul>

    <h2>3. Data Retention</h2>
    <p>Scan data (reports) may be purged periodically to save server space. IP addresses for rate-limiting are reset hourly.</p>

    <h2>4. Contact</h2>
    <p>For privacy questions, visit our <a href="https://saturumah.net/en/contact/">Contact Page</a>.</p>
  </div>
<?php require 'includes/footer.php'; ?>
