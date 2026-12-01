<?php
$pageTitle = 'Realizácie | Fotogaléria stavieb – NEZDOBA';
$pageDesc = 'Skutočné projekty a reálna práca: rodinné domy, základové dosky, exteriéry a interiéry. Prezrite si galériu realizácií a videá z priebehu prác.';
$pageImage = 'IMG_9509.jpeg';
require __DIR__ . '/inc/header.php';
require __DIR__ . '/inc/parts.php';
page_hero('Realizácie', 'Výsledky, ktoré vidno', 'Skutočné projekty. Skutočná práca. Od prvých výkopov po hotové exteriéry.', 'IMG_9509.jpeg');
?>
<section class="section">
    <div class="container">
        <?php render_gallery($GALLERY, true, $GALLERY_CATS); ?>
    </div>
</section>

<section class="section section--dark">
    <div class="container">
        <?php section_head('Realizácia v pohybe', 'Videá z priebehu stavebných prác', '', true); ?>
        <?php render_videos($VIDEOS); ?>
    </div>
</section>

<?php cta_band('Chcete podobný výsledok?', 'Povedzte nám o svojom projekte – pripravíme postup a orientačnú ponuku.'); require __DIR__ . '/inc/footer.php'; ?>
