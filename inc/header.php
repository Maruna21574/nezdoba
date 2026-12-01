<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/data.php';
$pageTitle = $pageTitle ?? 'NEZDOBA | Riadená výstavba a koordinácia stavieb';
$pageDesc  = $pageDesc ?? 'Riadená výstavba, koordinácia stavebných prác a organizácia realizácie. NEZDOBA pomáha klientom riadiť stavebné projekty, dodávateľov, harmonogram a rozpočet. Žilinský kraj, riadenie projektov aj v širšom regióne.';
$activePage = $activePage ?? basename($_SERVER['SCRIPT_NAME']);
$ogImage = 'og-image.jpg'; // jednotný značkový obrázok pre zdieľanie (1200x630)
$bodyClass = $bodyClass ?? '';
$canonical = SITE_URL . '/' . ($activePage === 'index.php' ? '' : $activePage);
?><!doctype html>
<html lang="sk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDesc) ?>">
    <meta name="theme-color" content="#202629">
    <link rel="canonical" href="<?= e($canonical) ?>">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="sk_SK">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($pageDesc) ?>">
    <meta property="og:url" content="<?= e($canonical) ?>">
    <meta property="og:image" content="<?= e(SITE_URL . '/assets/img/' . $ogImage) ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="NEZDOBA – Riadená výstavba: od predstavy až po realizáciu">
    <meta property="og:site_name" content="NEZDOBA">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($pageTitle) ?>">
    <meta name="twitter:description" content="<?= e($pageDesc) ?>">
    <meta name="twitter:image" content="<?= e(SITE_URL . '/assets/img/' . $ogImage) ?>">
    <link rel="icon" type="image/png" href="assets/img/nezdoba-logo.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset('css/main.css')) ?>">
    <script type="application/ld+json">
    <?= json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'GeneralContractor',
        'name' => 'NEZDOBA – Riadená výstavba',
        'legalName' => $CONTACT['company'],
        'url' => SITE_URL,
        'image' => SITE_URL . '/assets/img/nezdoba-logo.png',
        'email' => $CONTACT['email'],
        'vatID' => null,
        'taxID' => $CONTACT['ico'],
        'address' => ['@type' => 'PostalAddress', 'addressLocality' => $CONTACT['city'], 'addressCountry' => 'SK'],
        'areaServed' => ['Žilinský kraj', 'Slovensko'],
        'description' => 'Riadená výstavba, koordinácia stavebných prác a organizácia realizácie.',
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>
    </script>
</head>
<body class="<?= e($bodyClass) ?>">
<a class="skip" href="#obsah">Preskočiť na obsah</a>

<header class="site-header" id="top">
    <div class="container header-inner">
        <a class="brand" href="index.php" aria-label="NEZDOBA – Riadená výstavba, domov">
            <img src="assets/img/nezdoba-logo.png" alt="NEZDOBA | Riadená výstavba" width="120" height="76">
        </a>
        <nav class="nav" id="nav" aria-label="Hlavná navigácia">
            <?php foreach ($NAV as $href => $label): ?>
                <a href="<?= e($href) ?>" <?= $activePage === $href ? 'class="is-active" aria-current="page"' : '' ?>><?= e($label) ?></a>
            <?php endforeach; ?>
            <a class="btn btn--primary nav-cta" href="kontakt.php#formular">Dohodnúť konzultáciu</a>
        </nav>
        <button class="burger" id="burger" aria-label="Menu" aria-expanded="false" aria-controls="nav"><span></span><span></span><span></span></button>
    </div>
</header>

<main id="obsah">
