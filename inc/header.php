<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/data.php';
require_once __DIR__ . '/seo.php';
$pageTitle = $pageTitle ?? t('global.meta.title', 'Riadenie výstavby a stavieb – Martin, Žilina | NEZDOBA');
$pageDesc  = $pageDesc ?? t('global.meta.desc', 'Riadenie výstavby rodinných domov v Martine, Žiline a Žilinskom kraji: koordinácia dodávateľov, harmonogram, rozpočet a kontrola stavby. Konzultácia 0 €.');
$activePage = $activePage ?? basename($_SERVER['SCRIPT_NAME']);
$ogUrl = SITE_URL . '/' . ltrim(slot('og-image', 'assets/img/og-image.jpg'), '/'); // jednotný značkový obrázok pre zdieľanie (1200x630)
$logoPath = slot('logo', 'assets/img/nezdoba-logo.png');
$bodyClass = $bodyClass ?? '';
$canonical = SITE_URL . '/' . ($canonicalPath ?? ($activePage === 'index.php' ? '' : $activePage));
$robots = $robots ?? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
?><!doctype html>
<html lang="sk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDesc) ?>">
    <meta name="theme-color" content="#202629">
    <link rel="canonical" href="<?= e($canonical) ?>">
    <meta name="robots" content="<?= e($robots) ?>">
    <meta name="author" content="NEZDOBA">
    <meta name="geo.region" content="SK-ZA">
    <meta name="geo.placename" content="<?= e($CONTACT['city']) ?>">
    <meta name="geo.position" content="49.0665;18.9214">
    <meta name="ICBM" content="49.0665, 18.9214">
    <link rel="alternate" hreflang="sk" href="<?= e($canonical) ?>">
    <link rel="alternate" hreflang="x-default" href="<?= e($canonical) ?>">
    <link rel="alternate" type="text/plain" href="<?= e(SITE_URL) ?>/llms.txt" title="Zhrnutie webu pre AI asistentov">
<?php if (!empty($CONTACT['gsc'])): ?>    <meta name="google-site-verification" content="<?= e($CONTACT['gsc']) ?>">
<?php endif; if (!empty($CONTACT['bing'])): ?>    <meta name="msvalidate.01" content="<?= e($CONTACT['bing']) ?>">
<?php endif; ?>
    <meta property="og:type" content="website">
    <meta property="og:locale" content="sk_SK">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($pageDesc) ?>">
    <meta property="og:url" content="<?= e($canonical) ?>">
    <meta property="og:image" content="<?= e($ogUrl) ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="NEZDOBA – Riadená výstavba: od predstavy až po realizáciu">
    <meta property="og:site_name" content="NEZDOBA">
    <meta property="og:locale:alternate" content="cs_CZ">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($pageTitle) ?>">
    <meta name="twitter:description" content="<?= e($pageDesc) ?>">
    <meta name="twitter:image" content="<?= e($ogUrl) ?>">
    <link rel="icon" href="favicon.ico" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= e(asset('img/favicon-32.png')) ?>">
    <link rel="apple-touch-icon" href="<?= e(asset('img/apple-touch-icon.png')) ?>">
    <link rel="manifest" href="site.webmanifest">
    <link rel="preload" href="assets/fonts/manrope-latin-ext-400.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="assets/fonts/manrope-latin-400.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= e(asset('fonts/fonts.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/main.css')) ?>">
    <script type="application/ld+json"><?= seo_json(seo_graph($canonical, $pageTitle, $pageDesc, $CONTACT, SITE_URL . '/' . ltrim($logoPath, '/'), $ogUrl)) ?></script>
</head>
<body class="<?= e($bodyClass) ?>">
<a class="skip" href="#obsah">Preskočiť na obsah</a>

<header class="site-header" id="top">
    <div class="container header-inner">
        <a class="brand" href="index.php" aria-label="NEZDOBA – Riadená výstavba, domov">
            <img src="<?= e($logoPath) ?>" alt="NEZDOBA | Riadená výstavba" width="120" height="76">
        </a>
        <nav class="nav" id="nav" aria-label="Hlavná navigácia">
            <?php foreach ($NAV as $href => $label): ?>
                <a href="<?= e($href) ?>" <?= $activePage === $href ? 'class="is-active" aria-current="page"' : '' ?>><?= e($label) ?></a>
            <?php endforeach; ?>
            <a class="btn btn--primary nav-cta" href="kontakt.php#formular"><?= e(t('global.nav.cta', 'Dohodnúť konzultáciu')) ?></a>
        </nav>
        <button class="burger" id="burger" aria-label="Menu" aria-expanded="false" aria-controls="nav"><span></span><span></span><span></span></button>
    </div>
</header>

<main id="obsah">
