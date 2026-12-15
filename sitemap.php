<?php
/** Dynamická mapa stránok (sitemap.xml cez .htaccess): stránky, články z Poradne a fotky z galérie – vždy aktuálne. */
require_once __DIR__ . '/inc/config.php';
require_once __DIR__ . '/inc/data.php';
require_once __DIR__ . '/inc/articles.php';
header('Content-Type: application/xml; charset=utf-8');
header('X-Robots-Tag: noindex');

$content = (int)@filemtime(store_file());
$pages = [
    ['', 'index.php', '1.0', 'weekly'], ['sluzby.php', 'sluzby.php', '0.9', 'monthly'], ['realizacie.php', 'realizacie.php', '0.9', 'weekly'],
    ['cennik.php', 'cennik.php', '0.8', 'monthly'], ['o-nas.php', 'o-nas.php', '0.7', 'monthly'], ['poradna.php', 'poradna.php', '0.8', 'weekly'],
    ['kontakt.php', 'kontakt.php', '0.8', 'monthly'], ['ochrana-osobnych-udajov.php', 'ochrana-osobnych-udajov.php', '0.2', 'yearly'], ['cookies.php', 'cookies.php', '0.2', 'yearly'],
];
$x = fn($s) => htmlspecialchars((string)$s, ENT_XML1 | ENT_QUOTES, 'UTF-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";
foreach ($pages as [$path, $file, $prio, $freq]) {
    $mt = max((int)filemtime(__DIR__ . '/' . $file), in_array($file, ['ochrana-osobnych-udajov.php', 'cookies.php'], true) ? 0 : $content);
    echo "<url><loc>" . $x(SITE_URL . '/' . $path) . "</loc><lastmod>" . date('Y-m-d', $mt) . "</lastmod><changefreq>$freq</changefreq><priority>$prio</priority>";
    if ($file === 'realizacie.php') {
        foreach ($GALLERY as $g) {
            if (!is_file(__DIR__ . '/assets/img/' . $g['img'])) continue;
            echo '<image:image><image:loc>' . $x(SITE_URL . '/assets/img/' . $g['img']) . '</image:loc><image:title>' . $x($g['title']) . '</image:title><image:caption>' . $x($g['text']) . '</image:caption></image:image>';
        }
    }
    echo "</url>\n";
}
foreach ($ARTICLES as $a) {
    $d = preg_match('/^\d{4}-\d{2}-\d{2}$/', $a['date']) ? $a['date'] : date('Y-m-d');
    echo "<url><loc>" . $x(SITE_URL . '/clanok.php?s=' . $a['slug']) . "</loc><lastmod>$d</lastmod><changefreq>monthly</changefreq><priority>0.7</priority>";
    echo '<image:image><image:loc>' . $x(SITE_URL . '/assets/img/' . $a['img']) . '</image:loc><image:title>' . $x($a['title']) . '</image:title></image:image></url>' . "\n";
}
echo "</urlset>\n";
