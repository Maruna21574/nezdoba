<?php
require_once __DIR__ . '/inc/config.php';
$pageTitle = t('realizacie.meta.title', 'Realizácie: rodinné domy, základy, zámková dlažba | NEZDOBA');
$pageDesc = t('realizacie.meta.desc', 'Skutočné stavby v Žilinskom kraji: rodinné domy, základové dosky, hrubá stavba, zámková dlažba, exteriéry. Fotogaléria a videá z priebehu prác.');
$pageImage = 'IMG_9509.jpeg';
require __DIR__ . '/inc/header.php';
require __DIR__ . '/inc/parts.php';
page_hero(t('realizacie.hero.eyebrow', 'Realizácie'), t('realizacie.hero.title', 'Výsledky, ktoré vidno'), t('realizacie.hero.lead', 'Skutočné projekty. Skutočná práca. Od prvých výkopov po hotové exteriéry.'), timg('realizacie.hero.img', 'IMG_9509.jpeg'));
?>
<section class="section">
    <div class="container">
        <?php render_gallery($GALLERY, true, $GALLERY_CATS); ?>
    </div>
</section>

<section class="section section--dark">
    <div class="container">
        <?php section_head(t('realizacie.video.eyebrow', 'Realizácia v pohybe'), t('realizacie.video.title', 'Videá z priebehu stavebných prác'), '', true); ?>
        <?php render_videos($VIDEOS); ?>
    </div>
</section>

<?php cta_band(t('realizacie.cta.title', 'Chcete podobný výsledok?'), t('realizacie.cta.text', 'Povedzte nám o svojom projekte – pripravíme postup a orientačnú ponuku.')); require __DIR__ . '/inc/footer.php'; ?>
