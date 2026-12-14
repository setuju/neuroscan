<?php
$title = $title ?? 'NeuroScan';
$description = $description ?? 'NeuroScan is a free accessibility scanner for neurodivergent minds. It checks websites for ADHD, autism, and dyslexia barriers.';
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$canonical = 'https://neuro.saturumah.net' . $path;
$isHome = ($path === '/' || $path === '/index.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($title) ?> — NeuroScan</title>
<meta name="description" content="<?= htmlspecialchars($description) ?>">
<link rel="canonical" href="<?= htmlspecialchars($canonical) ?>">
<meta property="og:title" content="<?= htmlspecialchars($title) ?> — NeuroScan">
<meta property="og:description" content="<?= htmlspecialchars($description) ?>">
<meta property="og:type" content="website">
<meta property="og:url" content="<?= htmlspecialchars($canonical) ?>">
<meta property="og:site_name" content="NeuroScan">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= htmlspecialchars($title) ?> — NeuroScan">
<meta name="twitter:description" content="<?= htmlspecialchars($description) ?>">
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebSite",
  "name": "NeuroScan",
  "url": "https://neuro.saturumah.net/",
  "description": "Free accessibility scanner for neurodivergent minds (ADHD, autism, dyslexia)."
}
</script>
<link rel="icon" href="/favicon.ico?v=3" sizes="any">
<link rel="icon" type="image/svg+xml" href="/assets/favicon.svg?v=3">
<link rel="icon" type="image/png" sizes="32x32" href="/assets/favicon-32x32.png?v=3">
<link rel="apple-touch-icon" sizes="180x180" href="/assets/apple-touch-icon.png?v=3">
<link rel="sitemap" type="application/xml" title="Sitemap" href="/sitemap.xml">
<link rel="stylesheet" href="/assets/style.css?v=4">
<style>
  body {
    background-image:
      radial-gradient(ellipse 60% 50% at 20% 25%, rgba(99, 102, 241, 0.14) 0%, transparent 70%),
      radial-gradient(ellipse 50% 60% at 80% 75%, rgba(56, 189, 248, 0.12) 0%, transparent 70%);
  }
  .skip-link {
    position: fixed !important;
    top: 0 !important;
    left: 50% !important;
    transform: translate(-50%, -100%) !important;
    background: #fbbf24 !important;
    color: #000 !important;
    padding: 0.85rem 1.75rem !important;
    z-index: 99999 !important;
    font-weight: 700 !important;
    text-decoration: none !important;
    border-radius: 0 0 0.65rem 0.65rem !important;
    transition: transform 0.2s ease-in-out !important;
  }
  .skip-link:focus {
    transform: translate(-50%, 0) !important;
  }
  .site-header {
    position: sticky;
    top: 0;
    z-index: 50;
    background: rgba(15, 23, 42, 0.82);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
  }
  .site-header .header-inner {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.9rem 0;
    gap: 1rem;
    flex-wrap: wrap;
  }
  .brand-lockup {
    display: inline-flex;
    align-items: center;
    gap: 0.65rem;
    font-size: 1.35rem;
    font-weight: 800;
    letter-spacing: -0.02em;
    color: #fff;
    text-decoration: none;
  }
  .brand-lockup span { color: var(--accent); }
  .brand-lockup:hover { opacity: 0.92; }
  .main-nav {
    display: flex;
    align-items: center;
    gap: 0.35rem;
    flex-wrap: wrap;
  }
  .main-nav a {
    color: #cbd5e1;
    text-decoration: none;
    font-size: 0.95rem;
    font-weight: 500;
    padding: 0.45rem 0.85rem;
    border-radius: 0.55rem;
    transition: background 0.2s, color 0.2s;
  }
  .main-nav a:hover {
    background: rgba(255, 255, 255, 0.07);
    color: #fff;
  }
  .main-nav a[aria-current="page"] {
    background: rgba(56, 189, 248, 0.14);
    color: var(--accent);
    font-weight: 600;
  }
  .main-nav .nav-ext {
    margin-left: 0.35rem;
    border: 1px solid rgba(56, 189, 248, 0.3);
    background: rgba(56, 189, 248, 0.08);
    color: #e0f2fe;
    font-weight: 600;
  }
  .main-nav .nav-ext:hover {
    background: rgba(56, 189, 248, 0.18);
    border-color: var(--accent);
  }
  .breadcrumb {
    font-size: 0.9rem;
    color: var(--fg-muted);
    margin-bottom: 1.75rem;
  }
  .breadcrumb a { color: var(--accent); text-decoration: none; }
  .breadcrumb a:hover { text-decoration: underline; }
</style>
</head>

<body>
<a href="#main" class="skip-link">Skip to main content</a>
<header class="site-header">
  <div class="container header-inner">
    <a href="/" class="brand-lockup">
      <svg width="28" height="28" viewBox="0 0 32 32" fill="none" aria-hidden="true">
        <rect width="32" height="32" rx="8" fill="#0f172a"/>
        <circle cx="16" cy="16" r="10.5" stroke="#38bdf8" stroke-width="3.5"/>
        <circle cx="16" cy="16" r="4" fill="#f8fafc"/>
      </svg>
      <div>Neuro<span>Scan</span></div>
    </a>
    <nav class="main-nav" aria-label="Main">
      <a href="/how-to-use.php"<?= ($path === '/how-to-use.php') ? ' aria-current="page"' : '' ?>>How to use</a>
      <a href="/methodology.php"<?= ($path === '/methodology.php') ? ' aria-current="page"' : '' ?>>Methodology</a>
      <a href="/interpret-results.php"<?= ($path === '/interpret-results.php') ? ' aria-current="page"' : '' ?>>Interpret Results</a>
      <a href="https://github.com/setuju/neuroscan-ext" target="_blank" rel="noopener" aria-label="Browser Extension on GitHub (opens in new tab)" class="nav-ext">Extension v0.6.1 ↗</a>
    </nav>
  </div>
</header>
<main id="main" class="container">

<?php if (!$isHome): ?>
<nav class="breadcrumb" aria-label="Breadcrumb">
  <a href="/">Home</a> &rsaquo; <span><?= htmlspecialchars($title) ?></span>
</nav>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {"@type": "ListItem", "position": 1, "name": "Home", "item": "https://neuro.saturumah.net/"},
    {"@type": "ListItem", "position": 2, "name": "<?= htmlspecialchars($title) ?>", "item": "<?= htmlspecialchars($canonical) ?>"}
  ]
}
</script>
<?php endif; ?>
