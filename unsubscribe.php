<?php
require_once __DIR__ . '/inc/config.php';
require_once __DIR__ . '/inc/mailer.php';
$token = (string)($_REQUEST['t'] ?? '');
$email = read_token($token, 'unsub');
$done = false;
// odhlásenie sa vykoná až po potvrdení (POST), aby ho omylom nespustil antivírus či náhľad odkazu v e-maile
if ($email && ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    subscriber_remove($email);
    $done = true;
}
$robots = 'noindex, nofollow';
$pageTitle = 'Odhlásenie z odberu | NEZDOBA';
$pageDesc = 'Odhlásenie z odberu tipov k stavbe.';
$bodyClass = 'page-kontakt';
require __DIR__ . '/inc/header.php';
require __DIR__ . '/inc/parts.php';
page_hero('Odber tipov', 'Odhlásenie z odberu', 'Škoda, že odchádzate. Odhlásenie vám potvrdíme hneď.', 'IMG_2601.jpeg');
?>
<section class="section">
    <div class="container container--narrow">
        <div class="thanks reveal">
            <?php if ($done): ?>
                <span class="thanks__icon"><?= icon('check') ?></span>
                <h2>Hotovo, e-mail sme odstránili</h2>
                <p>Už vám nebudeme posielať tipy k stavbe. Ak ste sa odhlásili omylom, stiahnuť si checklist a prihlásiť sa môžete znova v <a href="poradna.php#checklist">Poradni</a>.</p>
            <?php elseif ($email): ?>
                <h2>Naozaj sa chcete odhlásiť?</h2>
                <p>Z odberu tipov odstránime adresu <strong><?= e($email) ?></strong>.</p>
                <form method="post"><input type="hidden" name="t" value="<?= e($token) ?>"><button class="btn btn--primary btn--lg" type="submit">Odhlásiť odber</button></form>
            <?php else: ?>
                <h2>Odkaz je neplatný alebo vypršal</h2>
                <p>Napíšte nám na <a href="mailto:<?= e($CONTACT['email']) ?>"><?= e($CONTACT['email']) ?></a> a e-mail vymažeme ručne.</p>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
