<?php
require_once __DIR__ . '/inc/config.php';
$pageTitle = t('cennik.meta.title', 'Cena riadenia stavby domu – cenník a kalkulačka | NEZDOBA');
$pageDesc = t('cennik.meta.desc', 'Koľko stojí riadenie a koordinácia stavby? Konzultácia 0 €, koordinácia a príprava od 490 €, projekt na mieru. Online kalkulačka orientačnej ponuky.');
$pageImage = 'IMG_2601.jpeg';
require __DIR__ . '/inc/header.php';
require __DIR__ . '/inc/parts.php';
page_hero(t('cennik.hero.eyebrow', 'Cenník a ponuka'), t('cennik.hero.title', 'Jasné ceny. Rozsah podľa projektu.'), t('cennik.hero.lead', 'Pozrite si balíky služieb a v kalkulačke si vyskladajte orientačnú ponuku.'), timg('cennik.hero.img', 'IMG_2601.jpeg'));
?>
<section class="section">
    <div class="container">
        <?php section_head(t('cennik.packages.eyebrow', 'Balíky'), t('cennik.packages.title', 'Vyberte si spôsob spolupráce'), t('cennik.packages.lead', 'Uvedené ceny sa týkajú našej služby (riadenia), nie ceny kompletnej stavby.'), true); ?>
        <div class="pricing">
            <article class="price-card reveal">
                <h3><?= e(t('cennik.p1.title', 'Úvodná konzultácia')) ?></h3>
                <div class="price-card__price"><?= e(t('cennik.p1.price', '0 €')) ?></div>
                <p><?= e(t('cennik.p1.text', 'Nezáväzný call na ujasnenie zámeru.')) ?></p>
                <ul class="ticks"><li><?= icon('check') ?><?= e(t('cennik.p1.t1', 'Prejdenie zámeru a rozsahu')) ?></li><li><?= icon('check') ?><?= e(t('cennik.p1.t2', 'Odporúčaný postup')) ?></li><li><?= icon('check') ?><?= e(t('cennik.p1.t3', 'Orientačné termíny')) ?></li></ul>
                <a class="btn btn--dark" href="kontakt.php#formular"><?= e(t('cennik.p1.btn', 'Rezervovať call')) ?></a>
            </article>
            <article class="price-card price-card--featured reveal">
                <span class="price-card__badge"><?= e(t('cennik.p2.badge', 'Najčastejšia voľba')) ?></span>
                <h3><?= e(t('cennik.p2.title', 'Koordinácia a príprava')) ?></h3>
                <div class="price-card__price"><small>od</small> <?= e(t('cennik.p2.price', '490 €')) ?></div>
                <p><?= e(t('cennik.p2.text', 'Plán, harmonogram a koordinácia dodávateľov.')) ?></p>
                <ul class="ticks"><li><?= icon('check') ?><?= e(t('cennik.p2.t1', 'Plán a harmonogram etáp')) ?></li><li><?= icon('check') ?><?= e(t('cennik.p2.t2', 'Koordinácia dodávateľov')) ?></li><li><?= icon('check') ?><?= e(t('cennik.p2.t3', 'Rozpočtový prehľad')) ?></li><li><?= icon('check') ?><?= e(t('cennik.p2.t4', 'Priebežné reportovanie')) ?></li></ul>
                <a class="btn btn--primary" href="#kalkulacka"><?= e(t('cennik.p2.btn', 'Vypočítať ponuku')) ?></a>
            </article>
            <article class="price-card reveal">
                <h3><?= e(t('cennik.p3.title', 'Projekt na mieru')) ?></h3>
                <div class="price-card__price price-card__price--text"><?= e(t('cennik.p3.price', 'Individuálne')) ?></div>
                <p><?= e(t('cennik.p3.text', 'Komplexné riadenie väčších alebo náročnejších stavieb.')) ?></p>
                <ul class="ticks"><li><?= icon('check') ?><?= e(t('cennik.p3.t1', 'Riadenie od prípravy po odovzdanie')) ?></li><li><?= icon('check') ?><?= e(t('cennik.p3.t2', 'Pravidelná kontrola priebehu')) ?></li><li><?= icon('check') ?><?= e(t('cennik.p3.t3', 'Rozsah a cena podľa projektu')) ?></li></ul>
                <a class="btn btn--dark" href="kontakt.php#formular"><?= e(t('cennik.p3.btn', 'Pripraviť ponuku')) ?></a>
            </article>
        </div>
    </div>
</section>

<section class="section section--paper" id="kalkulacka">
    <div class="container">
        <?php section_head(t('cennik.calc.eyebrow', 'Kalkulačka ponuky'), t('cennik.calc.title', 'Poskladajte si orientačnú ponuku'), t('cennik.calc.lead', 'Odhad sa týka ceny riadenia, nie samotnej stavby. Presnú ponuku pripravíme po konzultácii.'), true); ?>
        <div class="calc" data-calc>
            <div class="calc__form reveal">
                <div class="calc__group">
                    <h3><?= e(t('cennik.calc.g1', '1. Typ projektu')) ?></h3>
                    <div class="options">
                        <?php $first = true; foreach ($CALC['types'] as $k => $t): ?>
                            <label class="option"><input type="radio" name="calc_type" value="<?= e($k) ?>" <?= $first ? 'checked' : '' ?>><span><?= e($t['label']) ?></span></label>
                        <?php $first = false; endforeach; ?>
                    </div>
                </div>
                <div class="calc__group">
                    <h3><?= e(t('cennik.calc.g2', '2. Rozsah')) ?> <small><output id="areaOut">120</output> m²</small></h3>
                    <input type="range" id="calcArea" min="20" max="600" step="10" value="120" aria-label="Plocha v metroch štvorcových">
                    <div class="range-scale"><span>20 m²</span><span>600 m²</span></div>
                </div>
                <div class="calc__group">
                    <h3><?= e(t('cennik.calc.g3', '3. Služby')) ?></h3>
                    <div class="options options--col">
                        <?php foreach ($CALC['services'] as $k => $s): ?>
                            <label class="option"><input type="checkbox" name="calc_service" value="<?= e($k) ?>" <?= $k === 'harmonogram' ? 'checked' : '' ?>><span><?= e($s['label']) ?></span></label>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="calc__group">
                    <h3><?= e(t('cennik.calc.g4', '4. Kedy chcete začať?')) ?></h3>
                    <div class="options options--col">
                        <?php $first = true; foreach ($CALC['urgency'] as $k => $u): ?>
                            <label class="option"><input type="radio" name="calc_urgency" value="<?= e($k) ?>" <?= $first ? 'checked' : '' ?>><span><?= e($u['label']) ?></span></label>
                        <?php $first = false; endforeach; ?>
                    </div>
                </div>
            </div>
            <aside class="calc__result reveal">
                <span class="eyebrow eyebrow--light"><?= e(t('cennik.calc.eyebrow', 'Orientačný odhad riadenia')) ?></span>
                <div class="calc__price"><span id="calcFrom">490</span> – <span id="calcTo">690</span> €</div>
                <p class="calc__note"><?= e(t('cennik.calc.note', 'Cena služby bez DPH a bez nákladov na samotnú stavbu. Nezáväzné.')) ?></p>
                <ul class="calc__summary" id="calcSummary"></ul>
                <button class="btn btn--primary btn--lg btn--block" type="button" data-open-offer><?= e(t('cennik.calc.btn', 'Odoslať túto ponuku')) ?> <?= icon('arrow') ?></button>
            </aside>
        </div>

        <div class="offer-form" id="offerForm" hidden>
            <h3><?= e(t('cennik.offer.title', 'Odošlite ponuku a ozveme sa vám')) ?></h3>
            <div class="form-card"><?php render_contact_form(true); ?></div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container container--narrow">
        <?php section_head(t('cennik.faq.eyebrow', 'Časté otázky'), t('cennik.faq.title', 'Ceny a spolupráca'), '', true); ?>
        <?php render_faq(faq_pick($FAQ, [3, 2, 5, 1])); ?>
    </div>
</section>

<?php cta_band(t('cennik.cta.title', 'Radšej sa najprv porozprávajme'), t('cennik.cta.text', 'Konzultácia je nezáväzná a za 0 €.')); require __DIR__ . '/inc/footer.php'; ?>
