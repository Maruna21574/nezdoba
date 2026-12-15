<?php
require_once __DIR__ . '/inc/config.php';
require_once __DIR__ . '/inc/contact_handler.php';
handle_contact_post($CONTACT, $CALC);

$bodyClass = 'page-kontakt';
$pageTitle = t('kontakt.meta.title', 'Kontakt – nezáväzná konzultácia o stavbe | NEZDOBA Martin');
$pageDesc = t('kontakt.meta.desc', 'Nezáväzná konzultácia za 0 €. Napíšte nám o stavbe domu alebo rekonštrukcii v Martine, Žiline či Žilinskom kraji – ozveme sa do 1 pracovného dňa.');
require __DIR__ . '/inc/header.php';
require __DIR__ . '/inc/parts.php';
page_hero(t('kontakt.hero.eyebrow', 'Kontakt'), t('kontakt.hero.title', 'Poďme sa porozprávať o vašej stavbe'), t('kontakt.hero.lead', 'Rezervujte si nezáväzný call. Úvodná konzultácia je za 0 €.'), timg('kontakt.hero.img', 'IMG_0407.jpeg'));
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<section class="section" id="formular">
    <div class="container contact-grid">
        <div class="reveal">
            <?php if ($flash): ?>
                <div class="flash <?= $flash['ok'] ? 'flash--ok' : 'flash--err' ?>" role="alert" tabindex="-1"><?= e($flash['msg']) ?></div>
            <?php endif; ?>
            <div class="form-card"><?php render_contact_form(false, ['message' => mb_substr(trim((string)($_GET['q'] ?? '')), 0, 600)]); ?></div>
        </div>
        <aside class="contact-info reveal">
            <h3><?= e(t('kontakt.info.title', 'Kontaktné údaje')) ?></h3>
            <ul>
                <li><?= icon('mail') ?><div><small>E-mail</small><a href="mailto:<?= e($CONTACT['email']) ?>"><?= e($CONTACT['email']) ?></a></div></li>
                <?php if ($CONTACT['phone']): ?>
                    <li><?= icon('phone') ?><div><small>Telefón</small><a href="tel:<?= e(preg_replace('/\s+/', '', $CONTACT['phone'])) ?>"><?= e($CONTACT['phone']) ?></a></div></li>
                <?php endif; ?>
                <li><?= icon('pin') ?><div><small>Pôsobnosť</small><span><?= e(t('kontakt.info.region', 'Žilinský kraj, riadenie projektov aj v širšom regióne')) ?></span></div></li>
            </ul>
            <div class="contact-info__firm"><?= e($CONTACT['company']) ?><br>IČO: <?= e($CONTACT['ico']) ?></div>
            <h4><?= e(t('kontakt.next.title', 'Čo sa stane po odoslaní?')) ?></h4>
            <ol class="mini-steps">
                <li><?= e(t('kontakt.next.1', 'Ozveme sa vám do 1 pracovného dňa.')) ?></li>
                <li><?= e(t('kontakt.next.2', 'Prejdeme zámer na nezáväznom calle (0 €).')) ?></li>
                <li><?= e(t('kontakt.next.3', 'Pripravíme postup a ponuku podľa projektu.')) ?></li>
            </ol>
        </aside>
    </div>
</section>
<section class="section section--paper">
    <div class="container">
        <?php render_firm($CONTACT, 'mailto:' . $CONTACT['email'], 'Napísať e-mail'); ?>
    </div>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
