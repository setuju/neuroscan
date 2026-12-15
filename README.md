<div align="center">

<img src="public/assets/favicon.svg" alt="NeuroScan Logo" width="84" height="84">

# 🔍 NeuroScan

**Inclusive accessibility auditing suite for neurodivergent minds — ADHD, autism, and dyslexia.**

[![Live Demo](https://img.shields.io/badge/demo-neuro.saturumah.net-brightgreen)](https://neuro.saturumah.net/)
[![Browser Extension](https://img.shields.io/badge/extension-v0.6.1%20(Firefox%20%7C%20Edge%20%7C%20Chrome)-38bdf8)](https://github.com/setuju/neuroscan-ext)
[![WCAG 2.2 AA](https://img.shields.io/badge/WCAG-2.2%20AA%20%2B%20W3C%20COGA-blue)](https://www.w3.org/TR/WCAG22/)
[![License: AGPL v3](https://img.shields.io/badge/License-AGPL%20v3-blue.svg)](LICENSE)
[![PHP 8.1+](https://img.shields.io/badge/PHP-8.1%2B-purple)](https://www.php.net/)
[![Benchmark](https://img.shields.io/badge/benchmark-11%2F15%20clean-success)](#benchmark-11-of-15-industry-sites-clean)

[🌐 Live Web App](https://neuro.saturumah.net/) · [🧩 Browser Extension v0.6.1](https://github.com/setuju/neuroscan-ext) · [📖 Methodology](https://neuro.saturumah.net/methodology.php) · [📘 How to Use](https://neuro.saturumah.net/how-to-use.php) · [🐛 Issues](https://github.com/setuju/neuroscan/issues)

</div>

---

## 🧠 Why NeuroScan?

**1 in 5 people are neurodivergent** (ADHD, autism, dyslexia, dyscalculia). Traditional accessibility checkers catch missing `alt` attributes, yet overlook the cognitive overload, sensory triggers, and reading friction that make modern websites exhausting or unusable:

| Barrier | Who's Affected | Real-World Example |
| --- | --- | --- |
| 🧠 **Cognitive Overload** | ADHD | 70+ ungrouped links, intrusive modals, >320-word walls of text |
| 📖 **Reading Difficulty** | Dyslexia | Tight `line-height < 1.5`, justified text rivers, dense 40-word sentences |
| 🎬 **Sensory Overload** | Autism / Vestibular | Auto-playing video, infinite CSS loops, ignoring `prefers-reduced-motion` |
| 🧭 **Unpredictable UI** | Autism / Cognitive | Unannounced `target="_blank"` tabs, unlabeled icon-only buttons |

**NeuroScan bridges WCAG 2.2 AA with W3C Cognitive Accessibility (COGA)** — available as a **zero-install Web App**, a **CI/CD CLI Scanner**, and a **Cross-Browser Extension with Chrome DevTools Protocol (`CDP 1.3`)**.

---

## 🌐 The NeuroScan Ecosystem

| Component | Repository / URL | Best For |
| --- | --- | --- |
| **Web Scanner & API** | [neuro.saturumah.net](https://neuro.saturumah.net/) | Instant 3-second audits of public URLs with shareable report links |
| **CLI Scanner** | `./bin/scan` (this repo) | Automated terminal checks & `--json` output in CI/CD pipelines |
| **Browser Extension (`v0.6.1`)** | [setuju/neuroscan-ext](https://github.com/setuju/neuroscan-ext) | Live `getComputedStyle()`, SPAs (React/Vue/Next.js), pages behind logins, and **DevTools `FullAXTree` + `prefers-reduced-motion` emulation** |

---

## ✨ What It Checks (7 Core Checkers + DevTools Engine)

| # | Category | Key Heuristics & Standards |
| --- | --- | --- |
| 1 | **WCAG 2.2 AA Basics** | `lang` attribute, `<title>`, viewport zoom (`WCAG 1.4.4`), `alt` text, form labels, single `<h1>`, accessible button names, skip-to-content link |
| 2 | **Cognitive Load (ADHD)** | Main-area link density (`W3C COGA`), intrusive popups/cookie walls, dense text blocks (>320 words) |
| 3 | **Reading Level (Dyslexia)** | Flesch-Kincaid & SMOG readability scores, average sentence length, jargon & idiom detection (multi-language EN / ID / MS) |
| 4 | **Motion Safety (Autism)** | Autoplay media, `<marquee>`/`<blink>`, infinite animations, vestibular triggers, `prefers-reduced-motion` support (`WCAG 2.3.3`) |
| 5 | **Typography & Text Layout** | Dyslexia-friendly sans-serif fonts, `line-height >= 1.5` (`WCAG 1.4.12`), no justified text (`WCAG 1.4.8`), no ALL CAPS paragraphs |
| 6 | **Color & Sensory Balance** | Extreme pure `#000` on `#FFF` glare (`WCAG 1.4.6`), high-saturation neon backgrounds, text over noisy patterns |
| 7 | **Predictability & Navigation** | Unwarned new-tab links (`WCAG 3.2.5`), icon-only buttons/links without labels (`WCAG 4.1.2`, `2.4.4`), unexpected `onchange` context shifts |
| 8 | **DevTools Engine (Extension)** | Chromium native **`Accessibility.getFullAXTree`** node inspection & live **`Emulation.setEmulatedMedia`** reduced-motion verification |

Every finding includes a **severity badge** (`FAIL` / `WARN` / `PASS` / `SKIP`), a **WCAG / W3C COGA reference**, an **actionable copy-paste code fix**, and an instant **ADHD / Dyslexia / Autism readiness summary**.

---

## 🚀 Quick Start

### 1. Web App (Zero Install)

Open **[https://neuro.saturumah.net/](https://neuro.saturumah.net/)** and paste any public URL—or pass `?url=https://example.com` to pre-fill automatically.

### 2. Browser Extension (`v0.6.1` — Firefox, Edge, Chrome)

Download ready-to-load packages from **[setuju/neuroscan-ext Releases](https://github.com/setuju/neuroscan-ext/releases/tag/v0.6.1)**:

- 🦊 **Firefox:** `neuroscan-firefox-v0.6.1.zip` (`about:debugging` → *Load Temporary Add-on*)
- 🌐 **Microsoft Edge:** `neuroscan-edge-v0.6.1.zip` (`edge://extensions` → *Developer mode* → *Load unpacked*)
- 🧩 **Google Chrome / Brave:** `neuroscan-chrome-v0.6.1.zip` (`chrome://extensions` → *Developer mode* → *Load unpacked*)

### 3. CLI Scanner

```bash
git clone [https://github.com/setuju/neuroscan.git](https://github.com/setuju/neuroscan.git)
cd neuroscan
cp .env.example .env

# Human-readable terminal audit
./bin/scan "[https://www.w3.org/WAI/cognitive/](https://www.w3.org/WAI/cognitive/)"

# Structured JSON output for CI/CD
./bin/scan "[https://www.w3.org/WAI/cognitive/](https://www.w3.org/WAI/cognitive/)" --json
```

### 4. Self-Host Locally

```bash
php -S 127.0.0.1:8080 -t public
# Open [http://127.0.0.1:8080](http://127.0.0.1:8080)
```

**Requirements:** PHP 8.1+ with `curl`, `sqlite3`, `dom`, `mbstring`. Zero Composer dependencies—pure PHP & SQLite.

---

## 📊 Benchmark: 11 of 15 Industry Sites Clean

Tested across **15 real-world websites** (December 2026)—from W3C/GOV.UK accessibility benchmarks to modern SaaS & news portals:

| Site | FAIL | WARN | Status |
| --- | ---: | ---: | --- |
| `gov.uk` | **0** | 2 | 🟢 Clean |
| `w3.org/WAI` | **0** | 2 | 🟢 Clean |
| `bbc.co.uk/accessibility` | **0** | 1 | 🟢 Clean |
| `designsystem.digital.gov` | **0** | 4 | 🟢 Clean |
| `developer.mozilla.org` | **0** | 4 | 🟢 Clean |
| `deque.com` | **0** | 3 | 🟢 Clean |
| `a11yproject.com` | **0** | 4 | 🟢 Clean |
| `smashingmagazine.com` | **0** | 3 | 🟢 Clean |
| `shopify.com` | **0** | 3 | 🟢 Clean |
| `notion.so` | **0** | 3 | 🟢 Clean |
| `wikipedia.org` | **0** | 3 | 🟢 Clean (wiki-aware) |
| `linear.app` | **1** | 4 | 🔴 1 button with no accessible name (`WCAG 4.1.2`) |
| `vercel.com` | **1** | 4 | 🔴 Viewport disables zoom (`WCAG 1.4.4`) |
| `kompas.com` | **2** | 8 | 🔴 11 `<img>` missing `alt` (`WCAG 1.1.1`) + 1 unnamed button (`WCAG 4.1.2`) |
| `nytimes.com` | — | — | 🛑 Bot-protected (graceful `Scan Incomplete` page, no fake scores) |

**Interpretation:**
- **11/15 sites** (11 of 14 reachable sites) returned **0 FAIL**, including accessibility gold standards (W3C, GOV.UK, BBC, USDS, MDN, Deque, A11Y Project).
- **3 genuine FAILs:** `linear.app` (1 button without accessible name), `vercel.com` (viewport zoom disabled), and `kompas.com` (11 images without `alt` + 1 unnamed button).
- **1 bot-protected (`nytimes.com`):** Returns a WAF/anti-bot challenge page—NeuroScan explicitly flags `Scan Incomplete` rather than displaying misleading `0 FAIL` scores (and can still be audited live inside the browser using the **NeuroScan Browser Extension**).

---

## 🏗️ Architecture

```text
neuroscan/
├── bin/scan                     # CLI entry point (text & --json)
├── public/                      # Web application & assets
│   ├── index.php                # Landing page + Browser Extension callout
│   ├── scan.php                 # SSRF-guarded URL submission handler
│   ├── report.php               # Shareable audit report renderer
│   ├── methodology.php          # Peer-reviewed academic citations
│   ├── how-to-use.php           # Web, Extension & CLI guide
│   ├── interpret-results.php    # Severity & DevTools CDP guide
│   ├── privacy.php              # Zero-tracking & extension privacy policy
│   ├── terms.php                # Terms of service
│   └── assets/                  # Unified SVG/PNG favicons & glassmorphic CSS
├── src/
│   ├── Core/                    # Config, Db, HttpFetcher (DNS/IP SSRF guard)
│   ├── Checkers/                # 7 specialized neuro-accessibility checkers
│   └── Scanner.php              # Audit orchestrator
├── database/schema.sql          # SQLite schema
└── .github/                     # CI workflows & issue templates
```

---

## 🔬 Peer-Reviewed Methodology

| Checker | Academic Foundation |
| --- | --- |
| **Reading Level** | [Flesch-Kincaid (1975)](https://apps.dtic.mil/sti/citations/ADA006655) · [SMOG (McLaughlin 1969)](https://doi.org/10.1080/00221058.1969.11956601) |
| **Typography** | [Rello & Baeza-Yates (2013) ASSETS](https://doi.org/10.1145/2513383.2513447) · [Zorzi et al. (2012) PNAS](https://doi.org/10.1073/pnas.1205566109) |
| **Motion Safety** | [WCAG 2.3.3](https://www.w3.org/WAI/WCAG22/Understanding/animation-from-interactions.html) · [Wang & Jiang (2026) ACM](https://doi.org/10.1145/3821402.3830166) |
| **Cognitive Load** | [Chandler & Sweller (1991)](https://doi.org/10.1207/s1532690xci0804_2) · [Tcherdakoff et al. (2025) ACM CHIWORK](https://discovery.ucl.ac.uk/id/eprint/10209703/) |
| **Autistic Web Users** | [Raymaker et al. (2019) Autism in Adulthood](https://doi.org/10.1089/aut.2018.0020) · [Eraslan et al. (2019) BIT](https://doi.org/10.1080/0144929X.2018.1551933) |

Full citations: [`methodology.php`](https://neuro.saturumah.net/methodology.php)

---

## 🛡️ Security & Privacy

- 🚫 **Defense-in-Depth SSRF Guard:** User URLs are DNS-resolved and blocked against private/reserved IPv4 & IPv6 ranges (`127.0.0.0/8`, `10.0.0.0/8`, `172.16.0.0/12`, `192.168.0.0/16`, `169.254.0.0/16`, `::1`, `fc00::/7`) in both `scan.php` and `HttpFetcher`.
- 🔐 **Zero Server-Side Script Execution:** Target HTML is parsed safely without executing third-party JavaScript, tracking cookies, or collecting user IP addresses.
- 🔒 **Strict CSP & Path Hardening:** `script-src 'self'`, `frame-ancestors 'none'`, and strict `^[a-f0-9]{16}$` report ID validation.

Full policy: [`SECURITY.md`](SECURITY.md) · [`privacy.php`](https://neuro.saturumah.net/privacy.php)

---

## 📄 License

**AGPL-3.0-or-later** — see [`LICENSE`](LICENSE).

Accessibility tools should remain open and accessible to everyone.

---

## 👤 Author

**jack** — [SatuRumah.net](https://saturumah.net) · `jack@saturumah.net`

Built for **[Hack4Service: AccessHack 2026](https://hack4service-neurohack.devpost.com/)**.

<div align="center">

### **1 in 5 people are neurodivergent. Make your site kind to them.**

[🚀 Launch Web Scanner](https://neuro.saturumah.net/) · [🧩 Get Browser Extension](https://github.com/setuju/neuroscan-ext) · [📖 Read Methodology](https://neuro.saturumah.net/methodology.php)

</div>

## Video Demo

Watch the full NeuroScan walkthrough (Web Scanner, Microsoft Edge & Firefox Extensions, and Chromium DevTools CDP 1.3 AXTree) on YouTube:

[![NeuroScan — Open-Source Neurodivergent Accessibility Scanner Demo](https://img.youtube.com/vi/y8A15q-zzTc/maxresdefault.jpg)](https://www.youtube.com/watch?v=y8A15q-zzTc)

* **YouTube Video Demo:** [https://www.youtube.com/watch?v=y8A15q-zzTc](https://www.youtube.com/watch?v=y8A15q-zzTc)

## Install & Try NeuroScan

* **Web Scanner (Instant & Free):** [https://neuro.saturumah.net/](https://neuro.saturumah.net/)
* **Microsoft Edge Add-ons (Published v0.6.1):** [Install from Microsoft Edge Add-ons](https://microsoftedge.microsoft.com/addons/detail/neuroscan-%E2%80%94-neurodivergen/jngjjggekhoplbcomalofnoogcmjklaa)
* **Firefox Add-ons / AMO (v0.6.1):** [View on Firefox Add-ons](https://addons.mozilla.org/en-US/addon/neuroscan-neurodivergent/)
