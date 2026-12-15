<?php
require_once __DIR__ . '/inc/config.php';
require_once __DIR__ . '/inc/checklist_handler.php';
handle_checklist_post($CONTACT);

if (empty($_SESSION['dl_ok']) || time() - $_SESSION['dl_ok'] > 3600) {
    header('Location: poradna.php#checklist'); exit;
}
$pageTitle = 'Checklist na stiahnutie | NEZDOBA';
$pageDesc = 'Ďakujeme. Váš checklist pred začiatkom stavby je pripravený na stiahnutie.';
$bodyClass = 'page-kontakt';
$robots = 'noindex, nofollow';
require __DIR__ . '/inc/header.php';
require __DIR__ . '/inc/parts.php';
page_hero('Poradňa', 'Ďakujeme, checklist je váš', 'Stiahnite si ho a prejdite zoznam pred začiatkom stavby.', 'IMG_2601.jpeg');
?>
<section class="section">
    <div class="container container--narrow">
        <div class="thanks reveal">
            <span class="thanks__icon"><?= icon('check') ?></span>
            <h2>Hotovo – checklist je pripravený</h2>
            <p>Kliknutím nižšie si stiahnete PDF. Odporúčame ho vytlačiť a odškrtávať si položky.</p>
            <a class="btn btn--primary btn--lg" href="checklist-pdf.php">Stiahnuť checklist (PDF) <?= icon('arrow') ?></a>
            <p class="thanks__next">Nie ste si istí, čo ďalej? <a href="kontakt.php#formular">Rezervujte si nezáväzný call</a> alebo <a href="poradna.php">čítajte ďalšie články</a>.</p>
        </div>
    </div>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
