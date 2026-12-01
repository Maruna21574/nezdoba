<?php
$pageTitle = 'Služby | Riadenie a koordinácia výstavby – NEZDOBA';
$pageDesc = 'Riadená realizácia stavebných prác v Žilinskom kraji a riadenie a koordinácia výstavby v širšom regióne: dodávatelia, harmonogram, rozpočtový prehľad, reportovanie.';
$pageImage = 'IMG_7216.jpeg';
require __DIR__ . '/inc/header.php';
require __DIR__ . '/inc/parts.php';
page_hero('Služby', 'Riadenie a koordinácia výstavby', 'Dve služby podľa toho, kde staviate a čo potrebujete. Staráme sa o proces – vy máte prehľad.', 'IMG_7216.jpeg');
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
            <a class="btn btn--primary" href="kontakt.php#formular">Mám záujem <?= icon('arrow') ?></a>
        </div>
    </div>
</section>
<?php endforeach; ?>

<section class="section section--dark section--glow" id="mapa">
    <div class="container mapwrap">
        <div class="reveal">
            <span class="eyebrow eyebrow--light">Kde pôsobíme</span>
            <h2>Realizácia v Žilinskom kraji, riadenie v širšom regióne</h2>
            <p class="lead">Podľa toho, kde staviate, vám vieme pomôcť v dvoch podobách. Stred pôsobenia je Martin.</p>
            <ul class="legend">
                <li><i class="legend__dot legend__dot--a"></i><div><strong>01 | Realizácia – Žilinský kraj</strong><span>Riadená realizácia priamo na stavbe: pracovníci, profesie a kontrola.</span></div></li>
                <li><i class="legend__dot legend__dot--b"></i><div><strong>02 | Riadenie – širší regionálny dosah</strong><span>Koordinácia dodávateľov, harmonogram a rozpočtový prehľad aj mimo kraja.</span></div></li>
            </ul>
            <a class="btn btn--primary" href="kontakt.php#formular">Staviate v inom meste? Ozvite sa <?= icon('arrow') ?></a>
        </div>
        <div class="mapbox reveal"><?php readfile(__DIR__ . '/inc/map_svg.html'); ?></div>
    </div>
</section>

<section class="section section--dark">
    <div class="container">
        <?php section_head('Čo dostanete', 'Konkrétne výstupy, nie sľuby', 'Pri spolupráci dostanete prehľadné podklady, s ktorými viete kedykoľvek rozhodovať.', true); ?>
        <div class="deliver">
            <div class="deliver__item reveal"><span>01</span><h3>Harmonogram stavby</h3><p>Poradie prác a termíny, ktoré dáva zmysel a na ktoré sa dá spoľahnúť.</p></div>
            <div class="deliver__item reveal"><span>02</span><h3>Rozpočtový prehľad</h3><p>Priebežne viete, čo je zaplatené, čo ešte príde a kde sú rezervy.</p></div>
            <div class="deliver__item reveal"><span>03</span><h3>Zoznam dodávateľov</h3><p>Koordinácia profesií a jasné zodpovednosti na jednom mieste.</p></div>
            <div class="deliver__item reveal"><span>04</span><h3>Reporty z priebehu</h3><p>Fotky, stav prác a ďalšie kroky – aj keď nie ste na stavbe.</p></div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container container--narrow">
        <div class="notice reveal">
            <h3>Hranice našej služby</h3>
            <p><strong>Zabezpečujeme riadenie procesu výstavby, nie výkon odborných činností vyhradených autorizovaným osobám alebo zákonnému stavebnému dozoru.</strong> Konkrétne zmluvné hranice služby si vždy dohodneme vopred a písomne.</p>
        </div>
        <?php section_head('Postup', 'Ako spolupráca prebieha', '', true); ?>
        <ol class="steps steps--compact">
            <?php foreach ($STEPS as $st): ?>
                <li class="step reveal"><span class="step__n"><?= e($st['n']) ?></span><h3><?= e($st['title']) ?></h3><p><?= e($st['text']) ?></p></li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<?php cta_band(); require __DIR__ . '/inc/footer.php'; ?>
