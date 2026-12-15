<?php
require_once __DIR__ . '/inc/config.php';
$pageTitle = t('sluzby.meta.title', 'Riadenie stavby a realizácia domov – Žilinský kraj | NEZDOBA');
$pageDesc = t('sluzby.meta.desc', 'Riadená realizácia stavieb v Žilinskom kraji a koordinácia výstavby v celom regióne: dodávatelia, harmonogram, rozpočet, reporty. Martin, Žilina, Liptov, Orava.');
$pageImage = 'IMG_7216.jpeg';
require __DIR__ . '/inc/header.php';
require __DIR__ . '/inc/parts.php';
page_hero(t('sluzby.hero.eyebrow', 'Služby'), t('sluzby.hero.title', 'Riadenie a koordinácia výstavby'), t('sluzby.hero.lead', 'Dve služby podľa toho, kde staviate a čo potrebujete. Staráme sa o proces – vy máte prehľad.'), timg('sluzby.hero.img', 'IMG_7216.jpeg'));
?>

<?php foreach ($SERVICES as $i => $s): ?>
<section class="section<?= $i % 2 ? ' section--paper' : '' ?>" id="<?= e($s['slug']) ?>">
    <div class="container split<?= $i % 2 ? ' split--rev' : '' ?>">
        <div class="split__media reveal"><img src="assets/img/<?= e($s['img']) ?>" alt="<?= e($s['lead']) ?>" loading="lazy"></div>
        <div class="split__text reveal">
            <span class="eyebrow"><?= e($s['n']) ?> | <?= e($s['title']) ?></span>
            <span class="service-card__reach service-card__reach--dark"><?= icon('pin') ?> <?= e($s['reach']) ?></span>
            <h2><?= e($s['lead']) ?></h2>
            <p class="lead"><?= e($s['text']) ?></p>
            <ul class="ticks">
                <?php foreach ($s['items'] as $it): ?><li><?= icon('check') ?><?= e($it) ?></li><?php endforeach; ?>
            </ul>
            <a class="btn btn--primary" href="kontakt.php#formular"><?= e(t('sluzby.interest', 'Mám záujem')) ?> <?= icon('arrow') ?></a>
        </div>
    </div>
</section>
<?php endforeach; ?>

<section class="section section--dark section--glow" id="mapa">
    <div class="container mapwrap">
        <div class="reveal">
            <span class="eyebrow eyebrow--light"><?= e(t('sluzby.map.eyebrow', 'Kde pôsobíme')) ?></span>
            <h2><?= e(t('sluzby.map.title', 'Realizácia v Žilinskom kraji, riadenie v širšom regióne')) ?></h2>
            <p class="lead"><?= e(t('sluzby.map.lead', 'Podľa toho, kde staviate, vám vieme pomôcť v dvoch podobách. Stred pôsobenia je Martin.')) ?></p>
            <ul class="legend">
                <li><i class="legend__dot legend__dot--a"></i><div><strong><?= e(t('sluzby.map.a_title', '01 | Realizácia – Žilinský kraj')) ?></strong><span><?= e(t('sluzby.map.a_text', 'Riadená realizácia priamo na stavbe: pracovníci, profesie a kontrola.')) ?></span></div></li>
                <li><i class="legend__dot legend__dot--b"></i><div><strong><?= e(t('sluzby.map.b_title', '02 | Riadenie – širší regionálny dosah')) ?></strong><span><?= e(t('sluzby.map.b_text', 'Koordinácia dodávateľov, harmonogram a rozpočtový prehľad aj mimo kraja.')) ?></span></div></li>
            </ul>
            <a class="btn btn--primary" href="kontakt.php#formular"><?= e(t('sluzby.map.btn', 'Staviate v inom meste? Ozvite sa')) ?> <?= icon('arrow') ?></a>
        </div>
        <div class="mapbox reveal"><?php readfile(__DIR__ . '/inc/map_svg.html'); ?></div>
    </div>
</section>

<section class="section section--dark">
    <div class="container">
        <?php section_head(t('sluzby.deliver.eyebrow', 'Čo dostanete'), t('sluzby.deliver.title', 'Konkrétne výstupy, nie sľuby'), t('sluzby.deliver.lead', 'Pri spolupráci dostanete prehľadné podklady, s ktorými viete kedykoľvek rozhodovať.'), true); ?>
        <div class="deliver">
            <div class="deliver__item reveal"><span>01</span><h3><?= e(t('sluzby.deliver.1t', 'Harmonogram stavby')) ?></h3><p><?= e(t('sluzby.deliver.1p', 'Poradie prác a termíny, ktoré dáva zmysel a na ktoré sa dá spoľahnúť.')) ?></p></div>
            <div class="deliver__item reveal"><span>02</span><h3><?= e(t('sluzby.deliver.2t', 'Rozpočtový prehľad')) ?></h3><p><?= e(t('sluzby.deliver.2p', 'Priebežne viete, čo je zaplatené, čo ešte príde a kde sú rezervy.')) ?></p></div>
            <div class="deliver__item reveal"><span>03</span><h3><?= e(t('sluzby.deliver.3t', 'Zoznam dodávateľov')) ?></h3><p><?= e(t('sluzby.deliver.3p', 'Koordinácia profesií a jasné zodpovednosti na jednom mieste.')) ?></p></div>
            <div class="deliver__item reveal"><span>04</span><h3><?= e(t('sluzby.deliver.4t', 'Reporty z priebehu')) ?></h3><p><?= e(t('sluzby.deliver.4p', 'Fotky, stav prác a ďalšie kroky – aj keď nie ste na stavbe.')) ?></p></div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container container--narrow">
        <div class="notice reveal">
            <h3><?= e(t('sluzby.notice.title', 'Hranice našej služby')) ?></h3>
            <p><strong><?= e(t('sluzby.notice.bold', 'Zabezpečujeme riadenie procesu výstavby, nie výkon odborných činností vyhradených autorizovaným osobám alebo zákonnému stavebnému dozoru.')) ?></strong> <?= e(t('sluzby.notice.text', 'Konkrétne zmluvné hranice služby si vždy dohodneme vopred a písomne.')) ?></p>
        </div>
        <?php section_head(t('sluzby.steps.eyebrow', 'Postup'), t('sluzby.steps.title', 'Ako spolupráca prebieha'), '', true); ?>
        <ol class="steps steps--compact">
            <?php foreach ($STEPS as $st): ?>
                <li class="step reveal"><span class="step__n"><?= e($st['n']) ?></span><h3><?= e($st['title']) ?></h3><p><?= e($st['text']) ?></p></li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<?php cta_band(); require __DIR__ . '/inc/footer.php'; ?>
