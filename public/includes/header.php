<?php
$title = $title ?? 'NeuroScan';
$description = $description ?? 'NeuroScan is a free accessibility scanner for neurodivergent minds. It checks websites for ADHD, autism, and dyslexia barriers.';
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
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
<link rel="stylesheet" href="/assets/style.css?v=2">
<style>body{background-image:radial-gradient(ellipse 60% 50% at 20% 30%, rgba(99,102,241,0.15) 0%, transparent 70%),radial-gradient(ellipse 50% 60% at 80% 70%, rgba(236,72,153,0.15) 0%, transparent 70%);}</style>

<style>
    /* Skip Link — 100% Tersembunyi, muncul saat di-Tab */
    .skip-link {
        position: fixed !important;
        top: 0 !important;
        left: 50% !important;
        transform: translate(-50%, -100%) !important;
        background: #fbbf24 !important;
        color: #000 !important;
        padding: 1rem 2rem !important;
        z-index: 99999 !important;
        font-weight: bold !important;
        text-decoration: none !important;
        border-radius: 0 0 8px 8px !important;
        transition: transform 0.2s ease-in-out !important;
    }
    .skip-link:focus {
        transform: translate(-50%, 0) !important;
    }
</style>
</head>

<body>
<a href="#main" class="skip-link">Skip to main content</a>
<header class="glass">
  <div class="container header-inner">
    <a href="/" class="brand">Neuro<span>Scan</span></a>
    <nav class="nav-links" aria-label="Main">
      <a href="/how-to-use.php">How to use</a>
      <a href="/methodology.php">Methodology</a>
    </nav>
  </div>
</header>
<main id="main" class="container">

<?php if (!$isHome): ?>
<nav class="breadcrumb" aria-label="Breadcrumb">
  <a href="/">Home</a> / <span><?= htmlspecialchars($title) ?></span>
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
