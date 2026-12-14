<?php
$title = 'Privacy Policy';
$description = 'NeuroScan Privacy Policy.';
require 'includes/header.php';
?>
<div class="page-content glass">
    <h1>Privacy Policy</h1>
    <p style="color: var(--fg-muted); margin-bottom: 2rem; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 1rem;"><em>Last updated: December 2026</em></p>

    <h2>1. Web Service Data We Collect</h2>
    <ul>
      <li><strong>URL Scanned:</strong> When you submit a URL on <code>neuro.saturumah.net</code>, we store the requested URL to generate your accessibility report.</li>
      <li><strong>Report Data:</strong> The accessibility analysis results are stored so you can view and share the generated report link.</li>
    </ul>

    <h2>2. Data We DO NOT Collect</h2>
    <ul>
      <li>We do not collect your name, email address, IP address, or personal identity (unless you voluntarily contact us).</li>
      <li>We do not execute third-party JavaScript on our servers when scanning sites (protecting site and visitor privacy).</li>
      <li>We do not use tracking cookies, analytics trackers, or sell any data to third parties.</li>
    </ul>

    <h2>3. Data Retention</h2>
    <p>Generated web scan reports may be purged periodically to save server space.</p>

    <h2>4. NeuroScan Browser Extension (Firefox, Chrome, Edge)</h2>
    <ul>
      <li><strong>100% Local Processing:</strong> The NeuroScan Browser Extension performs all DOM, computed CSS, Web Animations API, and Chrome DevTools Protocol (CDP) audits strictly locally inside your browser.</li>
      <li><strong>Zero Telemetry or Data Collection:</strong> The extension does not collect, log, transmit, or store your browsing history, IP address, or scanned webpage content on any external server.</li>
      <li><strong>Optional Web Report Redirect:</strong> External navigation occurs only if you explicitly click <em>"Open Full Web Report"</em>, which opens <code>neuro.saturumah.net</code> in a new tab with the active URL pre-filled.</li>
    </ul>

    <h2>5. Contact</h2>
    <p>For privacy questions, visit our <a href="https://saturumah.net/en/contact/">Contact Page</a> or email <a href="mailto:jack@saturumah.net">jack@saturumah.net</a>.</p>
  </div>
<?php require 'includes/footer.php'; ?>
