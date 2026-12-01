<?php
$pageTitle = 'Cenník a online ponuka | Riadenie výstavby – NEZDOBA';
$pageDesc = 'Úvodná konzultácia 0 €, koordinácia a príprava od 490 €, projekt na mieru. Vyskladajte si orientačnú ponuku v online kalkulačke.';
$pageImage = 'IMG_2601.jpeg';
require __DIR__ . '/inc/header.php';
require __DIR__ . '/inc/parts.php';
page_hero('Cenník a ponuka', 'Jasné ceny. Rozsah podľa projektu.', 'Pozrite si balíky služieb a v kalkulačke si vyskladajte orientačnú ponuku.', 'IMG_2601.jpeg');
?>
<section class="section">
    <div class="container">
        <?php section_head('Balíky', 'Vyberte si spôsob spolupráce', 'Uvedené ceny sa týkajú našej služby (riadenia), nie ceny kompletnej stavby.', true); ?>
        <div class="pricing">
            <article class="price-card reveal">
                <h3>Úvodná konzultácia</h3>
                <div class="price-card__price">0 €</div>
                <p>Nezáväzný call na ujasnenie zámeru.</p>
                <ul class="ticks"><li><?= icon('check') ?>Prejdenie zámeru a rozsahu</li><li><?= icon('check') ?>Odporúčaný postup</li><li><?= icon('check') ?>Orientačné termíny</li></ul>
                <a class="btn btn--dark" href="kontakt.php#formular">Rezervovať call</a>
            </article>
            <article class="price-card price-card--featured reveal">
                <span class="price-card__badge">Najčastejšia voľba</span>
                <h3>Koordinácia a príprava</h3>
                <div class="price-card__price"><small>od</small> 490 €</div>
                <p>Plán, harmonogram a koordinácia dodávateľov.</p>
                <ul class="ticks"><li><?= icon('check') ?>Plán a harmonogram etáp</li><li><?= icon('check') ?>Koordinácia dodávateľov</li><li><?= icon('check') ?>Rozpočtový prehľad</li><li><?= icon('check') ?>Priebežné reportovanie</li></ul>
                <a class="btn btn--primary" href="#kalkulacka">Vypočítať ponuku</a>
            </article>
            <article class="price-card reveal">
                <h3>Projekt na mieru</h3>
                <div class="price-card__price price-card__price--text">Individuálne</div>
                <p>Komplexné riadenie väčších alebo náročnejších stavieb.</p>
                <ul class="ticks"><li><?= icon('check') ?>Riadenie od prípravy po odovzdanie</li><li><?= icon('check') ?>Pravidelná kontrola priebehu</li><li><?= icon('check') ?>Rozsah a cena podľa projektu</li></ul>
                <a class="btn btn--dark" href="kontakt.php#formular">Pripraviť ponuku</a>
            </article>
        </div>
    </div>
</section>

<section class="section section--paper" id="kalkulacka">
    <div class="container">
        <?php section_head('Kalkulačka ponuky', 'Poskladajte si orientačnú ponuku', 'Odhad sa týka ceny riadenia, nie samotnej stavby. Presnú ponuku pripravíme po konzultácii.', true); ?>
        <div class="calc" data-calc>
            <div class="calc__form reveal">
                <div class="calc__group">
                    <h3>1. Typ projektu</h3>
                    <div class="options">
                        <?php $first = true; foreach ($CALC['types'] as $k => $t): ?>
                            <label class="option"><input type="radio" name="calc_type" value="<?= e($k) ?>" <?= $first ? 'checked' : '' ?>><span><?= e($t['label']) ?></span></label>
                        <?php $first = false; endforeach; ?>
                    </div>
                </div>
                <div class="calc__group">
                    <h3>2. Rozsah <small><output id="areaOut">120</output> m²</small></h3>
                    <input type="range" id="calcArea" min="20" max="600" step="10" value="120" aria-label="Plocha v metroch štvorcových">
                    <div class="range-scale"><span>20 m²</span><span>600 m²</span></div>
                </div>
                <div class="calc__group">
                    <h3>3. Služby</h3>
                    <div class="options options--col">
                        <?php foreach ($CALC['services'] as $k => $s): ?>
                            <label class="option"><input type="checkbox" name="calc_service" value="<?= e($k) ?>" <?= $k === 'harmonogram' ? 'checked' : '' ?>><span><?= e($s['label']) ?></span></label>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="calc__group">
                    <h3>4. Kedy chcete začať?</h3>
                    <div class="options options--col">
                        <?php $first = true; foreach ($CALC['urgency'] as $k => $u): ?>
                            <label class="option"><input type="radio" name="calc_urgency" value="<?= e($k) ?>" <?= $first ? 'checked' : '' ?>><span><?= e($u['label']) ?></span></label>
                        <?php $first = false; endforeach; ?>
                    </div>
                </div>
            </div>
            <aside class="calc__result reveal">
                <span class="eyebrow eyebrow--light">Orientačný odhad riadenia</span>
                <div class="calc__price"><span id="calcFrom">490</span> – <span id="calcTo">690</span> €</div>
                <p class="calc__note">Cena služby bez DPH a bez nákladov na samotnú stavbu. Nezáväzné.</p>
                <ul class="calc__summary" id="calcSummary"></ul>
                <button class="btn btn--primary btn--lg btn--block" type="button" data-open-offer>Odoslať túto ponuku <?= icon('arrow') ?></button>
            </aside>
        </div>

        <div class="offer-form" id="offerForm" hidden>
            <h3>Odošlite ponuku a ozveme sa vám</h3>
            <div class="form-card"><?php render_contact_form(true); ?></div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container container--narrow">
        <?php section_head('Časté otázky', 'Ceny a spolupráca', '', true); ?>
        <?php render_faq([$FAQ[3], $FAQ[2], $FAQ[5], $FAQ[1]]); ?>
    </div>
</section>

<?php cta_band('Radšej sa najprv porozprávajme', 'Konzultácia je nezáväzná a za 0 €.'); require __DIR__ . '/inc/footer.php'; ?>
