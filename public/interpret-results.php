<?php
$title = 'Interpret Results';
$description = 'Understand how to read your NeuroScan accessibility report, including FAIL, WARN, PASS, and SKIP statuses.';
require 'includes/header.php';
?>
<div class="page-content glass">
    <h1>How to Interpret Results</h1>

    <h2>Status Levels</h2>
    <ul style="list-style: none; padding: 0;">
      <li style="margin-bottom: 1rem;"><span class="badge badge-fail">FAIL</span> A critical barrier. This will actively prevent or distress neurodivergent users.</li>
      <li style="margin-bottom: 1rem;"><span class="badge badge-warn">WARN</span> An accessibility issue that should be fixed, but may not completely block the user.</li>
      <li style="margin-bottom: 1rem;"><span class="badge badge-pass">PASS</span> The check succeeded.</li>
      <li style="margin-bottom: 1rem;"><span class="badge badge-skip">SKIP</span> The check was not applicable (e.g., no text found to check readability).</li>
    </ul>

    <h2>The "Fix" Hint</h2>
    <p>For every FAIL or WARN, look for the <strong>💡 Fix Hint</strong> box. We don't just tell you what's wrong; we give you the code snippet to fix it.</p>
    <div class="fix-hint">
      <p style="margin: 0; font-size: 0.95rem;">Example: Add <code>aria-label="Search"</code> to your button.</p>
    </div>

    <h2>Reading the Report</h2>
    <p>The report is grouped by the seven checkers. You can scroll through to see which category requires the most attention. We recommend fixing all FAILs first, then addressing WARNs.</p>
  </div>
<?php require 'includes/footer.php'; ?>
