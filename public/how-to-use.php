<?php
$title = 'How to Use';
$description = 'Learn how to use NeuroScan to scan websites for neurodivergent accessibility issues in just 3 seconds.';
require 'includes/header.php';
?>
<div class="page-content glass">
    <h1>How to Use NeuroScan</h1>

    <h2>Step 1: Paste a URL</h2>
    <p>Go to the <a href="/">homepage</a> and enter the URL of any public website (e.g., <code>https://example.com</code>).</p>

    <h2>Step 2: Wait 3 Seconds</h2>
    <p>NeuroScan fetches the HTML, runs it through our 7 checkers, and generates a report. No JavaScript is executed; we only analyze the raw source code.</p>

    <h2>Step 3: Review the Report</h2>
    <p>Your report will show the total number of Failures (critical barriers), Warnings (improvements suggested), and Passes.</p>

    <h2>Who is this for?</h2>
    <ul>
      <li><strong>Developers & Designers:</strong> Catch accessibility issues before launch.</li>
      <li><strong>Content Creators:</strong> Verify if your writing is accessible to dyslexic readers.</li>
      <li><strong>Agencies:</strong> Provide neuro-inclusive audits to your clients.</li>
    </ul>
  </div>
<?php require 'includes/footer.php'; ?>
