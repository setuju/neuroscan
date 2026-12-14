# Changelog

All notable changes to NeuroScan are documented here. Format: [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) · [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [0.5.0] — 2026-12-14

**Zero false positives on 11 of 15 benchmark sites (11 of 14 reachable sites).**

### Benchmark

| Site | FAIL | WARN | Verdict |
|---|---:|---:|---|
| `gov.uk` | 0 | 2 | Clean |
| `w3.org/WAI` | 0 | 2 | Clean |
| `bbc.co.uk/accessibility` | 0 | 1 | Clean |
| `designsystem.digital.gov` | 0 | 4 | Clean |
| `developer.mozilla.org` | 0 | 4 | Clean |
| `deque.com` | 0 | 3 | Clean |
| `a11yproject.com` | 0 | 4 | Clean |
| `smashingmagazine.com` | 0 | 3 | Clean |
| `shopify.com` | 0 | 3 | Clean |
| `notion.so` | 0 | 3 | Clean |
| `wikipedia.org` | 0 | 3 | Clean (wiki-aware) |
| `linear.app` | 1 | 4 | Mockup button (minor) |
| `vercel.com` | 1 | 4 | Viewport zoom (true positive) |
| `kompas.com` | 2 | 8 | 11 img + 1 button (true positive) |
| `nytimes.com` | — | — | Blocked by DataDome |

### Added
- **AbstractChecker** — shared helpers: `createXPath()`, `isHidden()` (full ancestor traversal), `collectCss()` (cURL-based external CSS fetch)
- **TypographyChecker** — CSS variable resolver (`var(--x)` → fallback), BEM tokenizer (`.app-hero__title` → `['app','hero','title']`), `@media print` stripping, cascade priority (`p` > `body` > `html` > `.class`)
- **ColorSensoryChecker** — block-scoped black/white contrast check, layout-scoped HSL/RGB saturation check, legacy `<body bgcolor>` / `<body background>` parsing
- **PredictabilityChecker** — icon-only buttons/links (with `aria-label`/`title` awareness), `target="_blank"` warnings, `onchange` handlers
- **MotionChecker** — muted autoplay distinction, conditional `prefers-reduced-motion` check (only warns if `@keyframes` or non-trivial `animation` exists)
- **CognitiveLoadChecker** — wiki-aware link density thresholds (WARN not FAIL for `.mw-parser-output`), leaf-node dense text detection (excludes `<table>`, `.infobox`, `.navbox`)
- **WcagChecker** — SVG `<title>` accessible name support, `<area>` alt check, external CSS border detection
- **ReadingLevelChecker** — multi-language Flesch calibration (ID/MS detection via `<html lang>` + vocabulary heuristic), SMOG polysyllable (ID: 4+ syllables), reference/infobox/navbox exclusion
- **HttpFetcher** — bot UA (`NeuroScan/1.0 (+URL)`), cURL with gzip/brotli auto-decode, SSRF guard
- **Scanner** — bot-block detection (Cloudflare, DataDome, CAPTCHA) → professional error page
- **CI** — GitHub Actions matrix (PHP 8.1–8.4) + self-scan dogfooding job

### Fixed
- `sans-serif` detected as `serif` (substring match)
- `@media print { body { font-family: Georgia, serif } }` leaking into body typography
- `line-height: var(--x)` falling back to `html { line-height: 1.15 }` (normalize.css)
- `<button>` without text but with `<svg><title>` or child `aria-label`
- Dense text block counting `<section>` grid wrappers (20 cards × 15 words ≠ 300-word paragraph)
- `text-align: justify` from unused utility class (`.text-justify`)
- Cross-rule false positives in `ColorSensoryChecker` and micro-transition false positives in `MotionChecker`
- False block: Wikipedia/W3C due to bare cURL UA
- `nytimes.com` blocked: DataDome requires headless browser; now shown as "Scan Incomplete" instead of "Good"

### Security
- **SSRF:** DNS resolution + private IP block in `HttpFetcher` and `scan.php`
- **CSP:** `script-src 'self'; frame-ancestors 'none'`
- **Sensitive files:** `.env`, `.git/`, `composer.json`, `vendor/` → 403

## [0.4.0] — 2026-12-13

### Added
- Landing page (glassmorphism), form handler, report renderer
- 4 checkers: WCAG, Cognitive Load, Reading Level, Motion
- SQLite (jobs + rate limits)
- AGPL-3.0 license

## [0.3.0] — 2026-12-13
- Initial CLI scanner + basic report

## [0.1.0] — 2026-12-12
- Bootstrap: Config, Db, HttpFetcher, WcagChecker
