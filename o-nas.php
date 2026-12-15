<?php
require_once __DIR__ . '/inc/config.php';
$pageTitle = t('o-nas.meta.title', 'O nás – viac než 10 rokov na stavbách, Martin | NEZDOBA');
$pageDesc = t('o-nas.meta.desc', 'NEZDOBA z Martina stojí na viac než 10 rokoch skúseností z reálnych stavieb. Zistite, ako pracujeme a prečo vám riadená výstavba ušetrí čas aj nervy.');
$pageImage = 'portrait-founder.jpg';
require __DIR__ . '/inc/header.php';
require __DIR__ . '/inc/parts.php';
page_hero(t('o-nas.hero.eyebrow', 'O nás'), t('o-nas.hero.title', 'Viac než 10 rokov na stavbách'), t('o-nas.hero.lead', 'Praktická skúsenosť z priebehu stavieb, nie len z papiera.'), timg('o-nas.hero.img', 'IMG_1807.jpeg'));
?>
<section class="section">
    <div class="container founder">
        <div class="founder__photo reveal"><img src="<?= e(slot('portrait-work', 'assets/img/portrait-work.jpg')) ?>" alt="Zakladateľ NEZDOBA pri práci" loading="lazy"></div>
        <div class="founder__text reveal">
            <span class="eyebrow"><?= e(t('o-nas.story.eyebrow', 'Skúsenosť, ktorá sa počíta')) ?></span>
            <h2><?= e(t('o-nas.story.title', 'Stavba je tímová práca. Niekto ju musí viesť.')) ?></h2>
            <p><?= e(t('o-nas.story.p1', 'Za viac než 10 rokov v stavebníctve sme prešli rôzne pozície a typy realizácií. Videli sme množstvo technických rozhodnutí aj situácií, ktoré bolo potrebné vyriešiť na mieste.')) ?></p>
            <p><?= e(t('o-nas.story.p2', 'NEZDOBA vznikla z jednoduchého zistenia: dobrý výsledok nevzniká iba na papieri. Rozhoduje príprava, nadväznosť profesií, komunikácia a zodpovednosť v každej fáze.')) ?></p>
            <ul class="ticks"><li><?= icon('check') ?><?= e(t('o-nas.story.t1', 'Rôzne pozície a typy realizácií')) ?></li><li><?= icon('check') ?><?= e(t('o-nas.story.t2', 'Pohľad na celý proces')) ?></li><li><?= icon('check') ?><?= e(t('o-nas.story.t3', 'Reálne projekty od prípravy po dokončenie')) ?></li></ul>
        </div>
    </div>
</section>

<section class="section section--dark">
    <div class="container">
        <?php section_head(t('o-nas.values.eyebrow', 'Naše hodnoty'), t('o-nas.values.title', 'Ako pracujeme'), '', true); ?>
        <div class="usps usps--dark">
            <?php foreach ($USPS as $u): ?>
                <div class="usp reveal"><span class="usp__icon"><?= icon($u['icon']) ?></span><h3><?= e($u['title']) ?></h3><p><?= e($u['text']) ?></p></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php section_head(t('o-nas.steps.eyebrow', 'Postup'), t('o-nas.steps.title', 'Plán → Koordinácia → Realizácia → Kontrola'), '', true); ?>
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
