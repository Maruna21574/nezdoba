<?php
$pageTitle = 'O nás | Skúsenosť z reálnych stavieb – NEZDOBA';
$pageDesc = 'NEZDOBA stojí na viac než 10 rokoch skúseností z reálnych stavieb. Zistite, ako pracujeme a prečo vám riadená výstavba ušetrí čas aj nervy.';
$pageImage = 'portrait-founder.jpg';
require __DIR__ . '/inc/header.php';
require __DIR__ . '/inc/parts.php';
page_hero('O nás', 'Viac než 10 rokov na stavbách', 'Praktická skúsenosť z priebehu stavieb, nie len z papiera.', 'IMG_1807.jpeg');
?>
<section class="section">
    <div class="container founder">
        <div class="founder__photo reveal"><img src="assets/img/portrait-work.jpg" alt="Zakladateľ NEZDOBA pri práci" loading="lazy"></div>
        <div class="founder__text reveal">
            <span class="eyebrow">Skúsenosť, ktorá sa počíta</span>
            <h2>Stavba je tímová práca. Niekto ju musí viesť.</h2>
            <p>Za viac než 10 rokov v stavebníctve sme prešli rôzne pozície a typy realizácií. Videli sme množstvo technických rozhodnutí aj situácií, ktoré bolo potrebné vyriešiť na mieste.</p>
            <p>NEZDOBA vznikla z jednoduchého zistenia: dobrý výsledok nevzniká iba na papieri. Rozhoduje príprava, nadväznosť profesií, komunikácia a zodpovednosť v každej fáze.</p>
            <ul class="ticks"><li><?= icon('check') ?>Rôzne pozície a typy realizácií</li><li><?= icon('check') ?>Pohľad na celý proces</li><li><?= icon('check') ?>Reálne projekty od prípravy po dokončenie</li></ul>
        </div>
    </div>
</section>

<section class="section section--dark">
    <div class="container">
        <?php section_head('Naše hodnoty', 'Ako pracujeme', '', true); ?>
        <div class="usps usps--dark">
            <?php foreach ($USPS as $u): ?>
                <div class="usp reveal"><span class="usp__icon"><?= icon($u['icon']) ?></span><h3><?= e($u['title']) ?></h3><p><?= e($u['text']) ?></p></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php section_head('Postup', 'Plán → Koordinácia → Realizácia → Kontrola', '', true); ?>
        <ol class="steps">
            <?php foreach ($STEPS as $st): ?>
                <li class="step reveal"><span class="step__n"><?= e($st['n']) ?></span><span class="step__tag"><?= e($st['tag']) ?></span><h3><?= e($st['title']) ?></h3><p><?= e($st['text']) ?></p></li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<section class="section section--paper">
    <div class="container">
        <?php render_firm($CONTACT); ?>
    </div>
</section>

<?php cta_band(); require __DIR__ . '/inc/footer.php'; ?>
