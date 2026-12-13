# NeuroScan

**Is your website kind to neurodivergent minds?**

NeuroScan is an accessibility scanner built for **neurodiversity-first** analysis.
It goes beyond WCAG basics to check for:

- 🧠 **Cognitive load** — too many interactive elements, overwhelming layout
- 📖 **Reading level** — Dyslexia-friendly Flesch-Kincaid scoring
- 🎬 **Motion** — animations without `prefers-reduced-motion`
- ♿ **WCAG 2.2 AA** — alt text, labels, lang, viewport
- ⏱️ **Time pressure** — countdown timers without pause
- 🎯 **Focus indicators** — keyboard navigation without visible focus

## Target Audience

- Organizations serving neurodivergent individuals
- Schools and educational platforms
- Public service websites
- Anyone who cares about inclusive design

## Why Neurodiversity?

15-20% of the world's population is neurodivergent (ADHD, autism, dyslexia, dyscalculia, Tourette's).
Existing tools (WAVE, axe, Lighthouse) focus on WCAG general — none specialize in neurodiversity-specific barriers.

## Tech Stack

- **Backend:** PHP 8.1+ (no dependencies, self-contained autoloader)
- **Database:** SQLite (serverless)
- **Frontend:** Vanilla HTML/CSS/JS (accessible by design)
- **Deploy:** Shared hosting (Rumahweb) + Cloudflare

## Status

**Hackathon submission** — Hack4Service: AccessHack (Dec 2026)

## License

AGPL-3.0-or-later — Free software, aligned with accessibility mission.

## Links

- **Live:** https://neuro.saturumah.net (coming soon)
- **Hackathon:** https://hack4service-neurohack.devpost.com/
