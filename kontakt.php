<?php
require_once __DIR__ . '/inc/config.php';
require_once __DIR__ . '/inc/contact_handler.php';
handle_contact_post($CONTACT, $CALC);

$bodyClass = 'page-kontakt';
$pageTitle = 'Kontakt a nezáväzná konzultácia – NEZDOBA';
$pageDesc = 'Dohodnite si nezáväznú konzultáciu za 0 €. Napíšte nám o svojom stavebnom projekte, ozveme sa do 1 pracovného dňa.';
require __DIR__ . '/inc/header.php';
require __DIR__ . '/inc/parts.php';
page_hero('Kontakt', 'Poďme sa porozprávať o vašej stavbe', 'Rezervujte si nezáväzný call. Úvodná konzultácia je za 0 €.', 'IMG_0407.jpeg');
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
            <h3>Kontaktné údaje</h3>
            <ul>
                <li><?= icon('mail') ?><div><small>E-mail</small><a href="mailto:<?= e($CONTACT['email']) ?>"><?= e($CONTACT['email']) ?></a></div></li>
                <?php if ($CONTACT['phone']): ?>
                    <li><?= icon('phone') ?><div><small>Telefón</small><a href="tel:<?= e(preg_replace('/\s+/', '', $CONTACT['phone'])) ?>"><?= e($CONTACT['phone']) ?></a></div></li>
                <?php endif; ?>
                <li><?= icon('pin') ?><div><small>Pôsobnosť</small><span>Žilinský kraj, riadenie projektov aj v širšom regióne</span></div></li>
            </ul>
            <div class="contact-info__firm"><?= e($CONTACT['company']) ?><br>IČO: <?= e($CONTACT['ico']) ?></div>
            <h4>Čo sa stane po odoslaní?</h4>
            <ol class="mini-steps">
                <li>Ozveme sa vám do 1 pracovného dňa.</li>
                <li>Prejdeme zámer na nezáväznom calle (0 €).</li>
                <li>Pripravíme postup a ponuku podľa projektu.</li>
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
