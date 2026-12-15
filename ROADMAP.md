# NeuroScan Roadmap

This roadmap tracks planned milestones after the core engine (`v0.5.0` benchmark & 8-layer audit foundation) and cross-browser extension (`v0.6.1` with Chromium CDP 1.3 `AXTree` & `prefers-reduced-motion` emulation).

## Current Baseline (December 2026)
- **Core Engine & Web (`neuroscan`):** 8 audit layers (WCAG 2.2 AA, ADHD Cognitive Load, Dyslexia Readability for EN/ID/MS, Autism Motion Safety, Typography, Color/Sensory Balance, Predictability/Navigation, and DevTools CDP 1.3 integration), SSRF protection, zero-telemetry stance, and `100/100` PageSpeed/Lighthouse validation.
- **Browser Extension (`neuroscan-ext` `v0.6.1`):** Published on Microsoft Edge Add-ons and submitted to Firefox Add-ons (AMO), with local DOM/computed-style checks and live CDP `Accessibility.getFullAXTree` inspection.

---

## Milestone 1: `v0.7.0` — Automated CI/CD & GitHub Code Scanning (SARIF)
- **CLI SARIF 2.1.0 Formatter:** Add `--format=sarif` (alongside existing CLI/JSON output) mapping `FAIL` findings to `error` and `WARN` findings to `warning` with rule IDs, WCAG/COGA references, and remediation hints.
- **GitHub Action (`action.yml`):** Provide a lightweight GitHub Action to scan target URLs or static HTML artifacts in CI workflows and publish `neuroscan.sarif` to GitHub Code Scanning / PR annotations.
- **CI Regression Gate:** Extend `.github/workflows` matrix checks to validate SARIF schema structure and benchmark invariants.

## Milestone 2: `v0.8.0` — CMS & Framework Heuristics
- **WordPress & Gutenberg Rules:** Detect dense link clusters in query/navigation blocks, missing accessible labels on theme controls, and long unsegmented prose blocks in `wp-block-*` structures.
- **Component Library & SPA Heuristics:** Flag non-native interactive elements (such as `<div role="button">` without keyboard support), focus/modal traps, and icon-only controls lacking visible/accessible labels.
- **Actionable Fix Snippets:** Pair framework-specific findings with copy-paste HTML, CSS, or ARIA remediation examples.

## Milestone 3: `v0.9.0` — Broader Multilingual Readability & Chrome Web Store
- **Multilingual Readability (`ES`, `JA`, `DE`):** Expand localized UI strings and readability scoring beyond English (`en`), Indonesian (`id`), and Malay (`ms`) to Spanish (`es`), Japanese (`ja` — character density, kanji ratio, and sentence boundary segmentation), and German (`de` — compound word calibration).
- **Chrome Web Store Listing:** Publish the Chromium Manifest V3 package on the Chrome Web Store with clear privacy disclosures matching `neuroscan-ext` `v0.6.1`.
