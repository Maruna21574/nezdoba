<?php
http_response_code(404);
require_once __DIR__ . '/inc/config.php';
$robots = 'noindex, follow';
$pageTitle = 'Stránka sa nenašla | NEZDOBA';
$pageDesc = 'Požadovaná stránka neexistuje.';
$canonicalPath = '404.php';
require __DIR__ . '/inc/header.php';
require __DIR__ . '/inc/parts.php';
page_hero('Chyba 404', 'Túto stránku sme nenašli', 'Odkaz mohol zastarať alebo ste sa pomýlili v adrese. Vyberte si, kam ďalej.', 'IMG_0407.jpeg');
?>
<section class="section">
    <div class="container container--narrow center-cta">
        <p class="lead">Najčastejšie hľadané stránky:</p>
        <p>
            <a class="btn btn--primary btn--lg" href="index.php">Domov</a>
            <a class="btn btn--dark btn--lg" href="sluzby.php">Služby</a>
            <a class="btn btn--dark btn--lg" href="realizacie.php">Realizácie</a>
            <a class="btn btn--dark btn--lg" href="kontakt.php#formular">Kontakt</a>
        </p>
    </div>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
