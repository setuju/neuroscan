<style>
  .site-footer {
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    padding: 3.5rem 0 2.5rem;
    margin-top: 5rem;
    background: rgba(9, 14, 26, 0.65);
    font-family: var(--font, system-ui, -apple-system, sans-serif);
    color: #94a3b8;
  }
  .footer-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 2.25rem;
    padding-bottom: 2.5rem;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
  }
  @media (min-width: 768px) {
    .footer-grid {
      grid-template-columns: 1.5fr 1fr 1fr;
    }
  }
  .footer-brand {
    display: inline-flex;
    align-items: center;
    gap: 0.6rem;
    font-size: 1.25rem;
    font-weight: 800;
    color: #fff;
    text-decoration: none;
    margin-bottom: 0.75rem;
  }
  .footer-brand span { color: var(--accent, #38bdf8); }
  .footer-desc {
    font-size: 0.95rem;
    line-height: 1.65;
    color: #94a3b8;
    max-width: 42ch;
    margin: 0;
  }
  .footer-heading {
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.07em;
    color: #e2e8f0;
    font-weight: 700;
    margin: 0 0 0.9rem;
  }
  .footer-links {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 0.55rem;
  }
  .footer-links a {
    color: #94a3b8;
    text-decoration: none;
    font-size: 0.95rem;
    transition: color 0.2s;
  }
  .footer-links a:hover {
    color: var(--accent, #38bdf8);
    text-decoration: underline;
    text-underline-offset: 3px;
  }
  .footer-bottom {
    padding-top: 1.75rem;
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
    gap: 1rem;
    font-size: 0.88rem;
    color: #94a3b8;
  }
  .footer-bottom a {
    color: var(--accent, #38bdf8);
    text-decoration: none;
  }
  .footer-bottom a:hover {
    text-decoration: underline;
  }
</style>
</main>
<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <a href="/" class="footer-brand">
          <svg width="24" height="24" viewBox="0 0 32 32" fill="none" aria-hidden="true">
            <rect width="32" height="32" rx="8" fill="#0f172a"/>
            <circle cx="16" cy="16" r="10.5" stroke="#38bdf8" stroke-width="3.5"/>
            <circle cx="16" cy="16" r="4" fill="#f8fafc"/>
          </svg>
          <div>Neuro<span>Scan</span></div>
        </a>
        <p class="footer-desc">
          Inclusive web accessibility auditing built for neurodivergent minds (ADHD, autism, dyslexia), bridging WCAG 2.2 AA and W3C COGA.
        </p>
      </div>

      <div>
        <h2 class="footer-heading">Documentation</h2>
        <ul class="footer-links">
          <li><a href="/">Home &amp; Scanner</a></li>
          <li><a href="/how-to-use.php">How to Use</a></li>
          <li><a href="/methodology.php">Methodology</a></li>
          <li><a href="/interpret-results.php">Interpret Results</a></li>
          <li><a href="/sitemap.php">Sitemap</a></li>
          <li><a href="/versions.php">Versions</a></li>
        </ul>
      </div>

      <div>
        <h2 class="footer-heading">Project &amp; Legal</h2>
        <ul class="footer-links">
          <li><a href="/privacy.php">Privacy Policy</a></li>
          <li><a href="/terms.php">Terms of Service</a></li>
          <li><a href="/eula.php">EULA</a></li>
          <li><a href="/license.php">License (AGPL-3.0)</a></li>
          <li><a href="/sitemap.xml">XML Sitemap</a></li>
          <li><a href="/llms.txt">llms.txt</a></li>
          <li><a href="https://saturumah.net/en/contact/" target="_blank" rel="noopener" aria-label="Contact Satu Rumah Network (opens in new tab)">Contact ↗</a></li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      <div>
        <a href="https://neuro.saturumah.net/">NeuroScan</a> &mdash; Built for Hack4Service: AccessHack 2026 &middot; Open Source (AGPL-3.0)
      </div>
      <div>
        Powered by <a href="https://saturumah.net/" target="_blank" rel="noopener" aria-label="Satu Rumah Network (opens in new tab)">Satu Rumah Network ↗</a>
      </div>
    </div>
  </div>
</footer>
</body>
</html>
