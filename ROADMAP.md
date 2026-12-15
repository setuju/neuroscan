# NeuroScan Roadmap

This roadmap tracks planned milestones after the core engine (`v0.5.0` benchmark & 8-layer audit foundation) and cross-browser extension (`v0.6.1` with Chromium CDP 1.3 `AXTree` & `prefers-reduced-motion` emulation).

## Current Baseline (December 2026)
- **Core Engine & Web (`neuroscan`):** 8 audit layers (WCAG 2.2 AA, ADHD Cognitive Load, Dyslexia Readability for EN/ID/MS, Autism Motion Safety, Typography, Color/Sensory Balance, Predictability/Navigation, and DevTools CDP 1.3 integration), SSRF protection, zero-telemetry stance, and `100/100` PageSpeed/Lighthouse validation.
- **Browser Extension (`neuroscan-ext` `v0.6.1`):** Published on Microsoft Edge Add-ons and submitted to Firefox Add-ons (AMO), with local DOM/computed-style checks and live CDP `Accessibility.getFullAXTree` inspection.

---

## Milestone 1: `v0.7.0` — Automated CI/CD & GitHub Code Scanning (SARIF)
- **CLI SARIF 2.1.0 Formatter:** Add `--format=sarif` / `--sarif` (alongside existing CLI/JSON output) mapping `FAIL` findings to `error` and `WARN` findings to `warning` with rule IDs, WCAG/COGA references, and remediation hints.
- **GitHub Action (`action.yml`):** Provide a composite GitHub Action to scan target URLs or static HTML artifacts in CI workflows and emit a SARIF report for GitHub Code Scanning / PR annotations.
- **CI Regression Gate:** Extend `.github/workflows/ci.yml` to validate SARIF 2.1.0 structure in automated runs.

## Milestone 2: `v0.8.0` — CMS & Framework Heuristics
- **WordPress & Gutenberg Rules:** Detect dense link clusters in `wp-block-*` blocks and long unsegmented prose blocks (>260 words without headings/lists).
- **Component Library & SPA Heuristics:** Flag non-native interactive elements (`role="button"` or `role="link"` on `<div>`/`<span>` lacking keyboard `tabindex` or accessible labels).
- **Actionable Fix Snippets:** Pair framework-specific findings with concrete HTML, CSS, or ARIA remediation advice.

## Milestone 3: `v0.9.0` — Broader Multilingual Readability & Chrome Web Store
- **Multilingual Readability (`ES`, `JA`, `DE` + Indonesian Parity):** Expand readability formulas and localized guidance across English (`en`), Indonesian (`id`), Malay (`ms`), Spanish (`es`), Japanese (`ja`), and German (`de`).
- **Chrome Web Store Listing:** Publish the Chromium Manifest V3 build on the Chrome Web Store alongside Microsoft Edge Add-ons and Firefox Add-ons (AMO).

## Milestone 4: Post-Build Polish, Add-on Sync & Devpost Update
- **Firefox & Edge Add-ons Sync:** Update listing descriptions, screenshots, and release notes on Microsoft Edge Add-ons and Firefox Add-ons (AMO) once `v0.7.0`–`v0.9.0` features land.
- **Devpost Project Update:** Refresh the Devpost submission write-up, gallery/roadmap notes, and demo links to reflect the completed milestones.
