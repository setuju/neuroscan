# Contributing to NeuroScan

Thanks for making the web kinder to neurodivergent minds!

## 🌟 Most valuable contributions

### 🐛 Report a false positive (priority #1)
This is the single most useful contribution. Include:
- **URL scanned** (e.g., `https://www.gov.uk/`)
- **Expected finding** (e.g., "line-height is 1.5")
- **Actual NeuroScan output** (paste the WARN/FAIL)
- **Screenshot** if the message is unclear

### 💡 Propose a new checker
Include:
1. **What barrier** does it detect?
2. **Who is affected?** (ADHD / autism / dyslexia / general)
3. **Research citation** — peer-reviewed paper, WCAG SC, or W3C COGA
4. **Technical approach** — what CSS/HTML signals should we inspect?
5. **Expected false-positive rate** — how many of the 11 clean benchmarks would break?

### 🎨 Improve NeuroScan's own accessibility
If you find a violation on `neuro.saturumah.net` itself — please fix it. Dogfooding is non-negotiable.

## 🛠️ Development workflow

    git clone https://github.com/setuju/neuroscan.git
    cd neuroscan
    cp .env.example .env
    php -S 127.0.0.1:8080 -t public

    # CLI test
    ./bin/scan "https://www.a11yproject.com/"

    # Lint before commit
    find . -name "*.php" -print0 | xargs -0 -n1 php -l

## ✅ PR checklist

- [ ] `php -l` passes on all modified files
- [ ] Tested on 3+ benchmark sites
- [ ] No new false positives on the 11 "clean" benchmarks
- [ ] If adding a checker: `methodology.php` updated with citation
- [ ] If changing a threshold: include before/after benchmark table

## 🎯 Code style

- PHP 8.1+, `declare(strict_types=1)`
- PSR-12 formatting
- **Zero external runtime dependencies** — keep it self-contained
- Comment every regex with the rationale (e.g., `// Matches .hero__title, .masthead__heading (BEM)`)

## 📜 Code of conduct

Be kind. Neurodivergent users are the people we serve — treat them with the same respect you'd show a colleague.
