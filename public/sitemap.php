<?php
$title = 'Sitemap';
$description = 'Complete sitemap of NeuroScan web pages, documentation, machine-readable endpoints, and open-source repositories.';
require 'includes/header.php';
?>
<div class="page-content glass">
  <h1>Sitemap</h1>
  <p>
    Explore all pages, guides, and machine-readable endpoints available on <strong>NeuroScan</strong>.
  </p>

  <h2>Core Web Application</h2>
  <ul>
    <li><a href="/">Home &amp; Web Accessibility Scanner</a> — Run instant WCAG 2.2 AA and W3C COGA audits on any public URL.</li>
    <li><a href="/versions.php">Versions &amp; Releases</a> — Automated release and package history synced from GitHub.</li>
    <li><a href="/how-to-use.php">How to Use</a> — Step-by-step guide for the Web Scanner, Cross-Browser Extension, and CLI tool.</li>
    <li><a href="/methodology.php">Methodology</a> — Research references, scoring thresholds, and neurodivergent design rationale.</li>
    <li><a href="/interpret-results.php">Interpret Results</a> — How to read Pass, Warning, Fail statuses and Chrome DevTools Accessibility Tree findings.</li>
  </ul>

  <h2>Policies &amp; Governance</h2>
  <ul>
    <li><a href="/privacy.php">Privacy Policy</a> — Zero-tracking guarantee, SSRF protection, and report retention details.</li>
    <li><a href="/terms.php">Terms of Service</a> — Responsible scanning rules and AGPL-3.0 open-source licensing.</li>
    <li><a href="/eula.php">End-User License Agreement (EULA)</a> — Terms governing local extension execution and AGPL-3.0 open-source rights.</li>
    <li><a href="/license.php">Software License (AGPL-3.0)</a> — Full GNU Affero General Public License v3.0 text and source availability details.</li>
  </ul>

  <h2>AI Discovery &amp; Machine-Readable Endpoints</h2>
  <ul>
    <li><a href="/sitemap.xml">XML Sitemap (<code>/sitemap.xml</code>)</a> — Standard XML index for search engines.</li>
    <li><a href="/llms.txt">LLMs Guide (<code>/llms.txt</code>)</a> — Structured Markdown overview for large language models and AI assistants.</li>
    <li><a href="/.well-known/ard.json">Agentic Resource Discovery (<code>/.well-known/ard.json</code>)</a> — Verified ARD manifest for AI agent registries.</li>
    <li><a href="/robots.txt">Robots Policy (<code>/robots.txt</code>)</a> — Crawler directives and sitemap declaration.</li>
  </ul>

  <h2>Open-Source Repositories</h2>
  <ul>
    <li><a href="https://github.com/setuju/neuroscan" target="_blank" rel="noopener" aria-label="NeuroScan Core and Web App on GitHub (opens in new tab)">NeuroScan Core &amp; Web App (GitHub) ↗</a></li>
    <li><a href="https://github.com/setuju/neuroscan-ext" target="_blank" rel="noopener" aria-label="NeuroScan Browser Extension on GitHub (opens in new tab)">NeuroScan Browser Extension (GitHub) ↗</a></li>
  </ul>
</div>
<?php require 'includes/footer.php'; ?>
