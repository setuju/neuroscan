<div align="center">

# 🔍 NeuroScan

**Accessibility scanner for neurodivergent minds — ADHD, autism, dyslexia.**

[![Live Demo](https://img.shields.io/badge/demo-live-brightgreen)](https://neuro.saturumah.net/)
[![WCAG 2.2 AA](https://img.shields.io/badge/WCAG-2.2%20AA-blue)](https://www.w3.org/TR/WCAG22/)
[![License: AGPL v3](https://img.shields.io/badge/License-AGPL%20v3-blue.svg)](https://www.gnu.org/licenses/agpl-3.0)
[![PHP 8.1+](https://img.shields.io/badge/PHP-8.1%2B-purple)](https://www.php.net/)
[![Benchmark](https://img.shields.io/badge/benchmark-11%2F15%20clean-success)]()

[🌐 Live](https://neuro.saturumah.net/) · [📊 Sample Report](https://neuro.saturumah.net/report.php?id=8ad39167b430a5e9) · [📖 Methodology](https://neuro.saturumah.net/methodology.php) · [🐛 Issues](https://github.com/setuju/neuroscan/issues)

</div>

---

## Why NeuroScan?

**1 in 5 people are neurodivergent.** ADHD, autism, dyslexia, dyscalculia. Existing accessibility tools (WAVE, axe, Lighthouse) catch WCAG violations but miss the psychological barriers these users face:

| Barrier | Who's affected | Example |
|---|---|---|
| 🧠 **Cognitive overload** | ADHD | 100+ links, popups, dense text |
| 📖 **Reading difficulty** | Dyslexia | Line-height < 1.5, serif body text, 40-word sentences |
| 🎬 **Sensory overload** | Autism | Auto-play video, flashing animations, unexpected motion |

**NeuroScan checks all 7 dimensions** in a single 3-second scan — with peer-reviewed research behind every checker.

---

## ✨ What it checks

### 7 specialized checkers

| # | Checker | Detects |
|---|---|---|
| 1 | **WCAG 2.2 AA Basics** | Alt text, form labels, viewport zoom, headings, skip links, error messages |
| 2 | **Cognitive Load (ADHD)** | Link density, cookie banners, dense text blocks (>320 words) |
| 3 | **Reading Level (Dyslexia)** | Flesch-Kincaid, SMOG, sentence length, jargon — **multi-language** (EN / ID / MS) |
| 4 | **Motion Safety (Autism)** | Autoplay, marquee/blink, `prefers-reduced-motion`, vestibular triggers |
| 5 | **Typography & Text Layout** | Serif fonts, line-height < 1.5, justified text, ALL CAPS paragraphs |
| 6 | **Color & Sensory Balance** | Extreme black/white contrast, high-saturation neon, text-over-pattern |
| 7 | **Predictability & Navigation** | Icon-only buttons, `target="_blank"` warnings, `onchange` handlers |

### Every finding includes
- 🚦 **Severity badge** (FAIL / WARN / PASS / SKIP)
- 💡 **Actionable fix hint** — e.g., `Fix: Increase line-height to 1.5 for long articles.`
- 📚 **WCAG reference** — e.g., `WCAG 1.4.12`
- 🎯 **Profile summary** — instant ADHD / Dyslexia / Autism status at the top

---

## 🚀 Try it

### Live (no install)
👉 **https://neuro.saturumah.net/**

Paste a GitHub URL or website → get an actionable report in 3 seconds.

### CLI

    git clone https://github.com/setuju/neuroscan.git
    cd neuroscan
    cp .env.example .env
    ./bin/scan "https://www.w3.org/WAI/cognitive/"

    # JSON output
    ./bin/scan "https://www.w3.org/WAI/cognitive/" --json

### Self-host

    php -S 127.0.0.1:8080 -t public
    # open http://127.0.0.1:8080

Requirements: PHP 8.1+ with `curl`, `sqlite3`, `dom`, `mbstring`. No composer needed — pure PHP, zero runtime dependencies.

---

## 📊 Benchmark: 11 of 15 sites clean

Tested on **15 industry-standard sites** — from accessibility authorities to stress-test targets.

| Site | FAIL | WARN | Status |
|---|---:|---:|---|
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
| `linear.app` | **1** | 4 | 🔴 Mockup button |
| `vercel.com` | **1** | 4 | 🔴 Viewport zoom |
| `kompas.com` | **2** | 8 | 🔴 11 img + 1 button |
| `nytimes.com` | — | — | 🛑 Blocked (DataDome) |

**Interpretation:**
- **11/15 sites** (11 of 14 reachable sites) returned zero FAIL — including accessibility gold standards (W3C, GOV.UK, BBC, USDS, A11Y Project, Deque).
- **3 genuine FAILs:** `vercel.com` (viewport zoom disabled — real WCAG 1.4.4 violation), `kompas.com` (11 images without alt + 1 unnamed button — real WCAG 1.1.1 & 4.1.2 violations), `linear.app` (1 mobile trigger button without accessible name — WCAG 4.1.2).
- **1 blocked:** `nytimes.com` uses DataDome anti-bot — NeuroScan shows a professional error page instead of fake scores.

---

## 🏗️ Architecture

    neuroscan/
    ├── bin/scan                  # CLI entry point
    ├── public/                   # Web app (entry points + assets)
    │   ├── index.php            # Landing
    │   ├── scan.php             # Form + rate limit
    │   ├── report.php           # Report renderer
    │   └── ...
    ├── src/
    │   ├── Core/                # Config, Db, HttpFetcher (SSRF guard)
    │   ├── Checkers/            # 7 specialized checkers
    │   └── Scanner.php          # Orchestrator
    ├── database/schema.sql      # SQLite schema
    └── .github/                 # CI + issue templates

**Stack:** PHP 8.1+, SQLite, vanilla HTML/CSS. Zero build step. Deploys to any shared host in 30 seconds.

---

## 🔬 Methodology

Each checker is grounded in peer-reviewed research:

| Checker | Foundation |
|---|---|
| **Reading Level** | [Flesch-Kincaid (1975)](https://apps.dtic.mil/sti/citations/ADA006655) · [SMOG (McLaughlin 1969)](https://doi.org/10.1080/00221058.1969.11956601) |
| **Typography** | [Rello & Baeza-Yates (2013) ASSETS](https://doi.org/10.1145/2513383.2513447) · [Zorzi et al. (2012) PNAS](https://doi.org/10.1073/pnas.1205566109) |
| **Motion Safety** | [WCAG 2.3.3](https://www.w3.org/WAI/WCAG22/Understanding/animation-from-interactions.html) · [Pavlov (2014) JSEA](https://doi.org/10.4236/jsea.2014.72014) |
| **Cognitive Load** | [Chandler & Sweller (1991)](https://doi.org/10.1207/s1532690xci0804_2) · [Tcherdakoff et al. (2025) CHIWORK](https://discovery.ucl.ac.uk/id/eprint/10209703/) |
| **Autistic Web Users** | [Raymaker et al. (2019) Autism in Adulthood](https://doi.org/10.1089/aut.2018.0020) · [Eraslan et al. (2019) BIT](https://doi.org/10.1080/0144929X.2018.1551933) |

Full references with citations: [`methodology.php`](https://neuro.saturumah.net/methodology.php)

---

## 🛡️ Security

**Security is not an afterthought.** NeuroScan is designed to scan untrusted user input without becoming a weapon.

- 🚫 **SSRF protection** — all user URLs are DNS-resolved and validated against private/reserved IP blocks (`127.0.0.0/8`, `10.0.0.0/8`, `172.16.0.0/12`, `192.168.0.0/16`, `169.254.0.0/16`, `::1`, `fc00::/7`). **Defense in depth:** both `HttpFetcher` and `scan.php` enforce this.
- 🔒 **Content-Security-Policy** — strict `script-src 'self'`, `frame-ancestors 'none'`, `object-src 'none'`
- 🚫 **Sensitive files blocked** — `.env`, `.git/`, `composer.json`, `composer.lock`, `vendor/` all return 403
- 🔐 **No code execution** — target HTML is parsed, never executed. No JS runtime, no shell.
- 🎯 **Path traversal hardened** — job IDs validated against `^[a-f0-9]{16}$` before any file operation

Full policy: [`SECURITY.md`](SECURITY.md)

---

## 🧪 Development

    # Lint all PHP
    find . -name "*.php" -print0 | xargs -0 -n1 php -l

    # Run benchmark (15 sites, ~2 min)
    ./bin/scan "https://www.a11yproject.com/"

**Code style:** PSR-12, `declare(strict_types=1)`, zero external deps.
**Testing:** 15-site benchmark is the regression suite. Any change must keep 11/15 sites at 0 FAIL.

Contributions welcome — see [`CONTRIBUTING.md`](CONTRIBUTING.md).

---

## 📄 License

**AGPL-3.0-or-later** — see [`LICENSE`](LICENSE).

Why AGPL? Because **accessibility tools should be accessible**. If you self-host NeuroScan as a service, share your improvements back.

---

## 👤 Author

**Jack** — [SatuRumah.net](https://saturumah.net) · `Jack[at]SatuRumah[dot]Net`

Built for [Hack4Service: AccessHack 2026](https://hack4service-neurohack.devpost.com/).

---

<div align="center">

### **1 in 5 people are neurodivergent.**
### **Make your site kind to them.**

[🚀 Try NeuroScan](https://neuro.saturumah.net/) · [📖 Read the methodology](https://neuro.saturumah.net/methodology.php)

</div>
