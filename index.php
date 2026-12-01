<?php
$pageTitle = 'NEZDOBA | Riadená výstavba a koordinácia stavieb';
$bodyClass = 'home';
require __DIR__ . '/inc/header.php';
require __DIR__ . '/inc/parts.php';
?>

<!-- HERO -->
<section class="hero">
    <video class="hero__video" autoplay muted loop playsinline preload="metadata" poster="assets/img/hero-poster.jpg">
        <source src="assets/video/hero-drone.mp4" type="video/mp4">
    </video>
    <div class="hero__overlay"></div>
    <div class="container hero__inner">
        <div class="hero__copy">
            <h1><span class="ln"><span>Od predstavy</span></span> <span class="ln"><span>až po <em>realizáciu.</em></span></span></h1>
            <p class="hero__rotate">Riadime <b data-rotate="rodinné domy|rekonštrukcie|exteriéry a dlažby|záhradné objekty|celé stavby">rodinné domy</b></p>
            <p class="lead">Jeden partner, jasný postup. Riadime stavebné projekty – dodávateľov, harmonogram aj rozpočet – aby ste stavali s prehľadom a bez chaosu.</p>
            <div class="hero__actions">
                <a class="btn btn--primary btn--lg" href="kontakt.php#formular">Rezervovať nezáväzný call <?= icon('arrow') ?></a>
                <a class="btn btn--ghost-light btn--lg" href="cennik.php#kalkulacka">Vypočítať orientačnú ponuku</a>
            </div>
            <ul class="hero__chips">
                <li><?= icon('check') ?> Úvodný call 0 €</li>
                <li><?= icon('check') ?> Jedna kontaktná osoba</li>
                <li><?= icon('check') ?> Rozsah a cena podľa projektu</li>
            </ul>
        </div>
        <aside class="hero__card reveal" aria-label="Úvodná konzultácia">
            <span class="hero__card-tag">Začnite tu</span>
            <strong>Úvodná konzultácia</strong>
            <span class="hero__price">0 €</span>
            <p>Prejdeme váš zámer, rozsah a ďalšie kroky. Bez záväzkov.</p>
            <a class="btn btn--light" href="kontakt.php#formular">Dohodnúť termín</a>
        </aside>
    </div>
    <a class="hero__scroll" href="#cisla" aria-label="Posunúť nižšie"><span></span></a>
</section>

<!-- ČÍSLA -->
<section class="stats" id="cisla">
    <div class="container stats__grid">
        <div class="stat reveal"><strong data-count="10" data-suffix="+">10+</strong><span>rokov skúseností v stavebníctve</span></div>
        <div class="stat reveal"><strong data-count="4">4</strong><span>jasné kroky od plánu po kontrolu</span></div>
        <div class="stat reveal"><strong data-count="1">1</strong><span>zodpovedný partner pre celú stavbu</span></div>
        <div class="stat reveal"><strong data-count="0" data-suffix=" €">0 €</strong><span>úvodná konzultácia</span></div>
    </div>
</section>

<!-- PROBLÉM VS RIEŠENIE -->
<section class="section">
    <div class="container">
        <?php section_head('Prečo NEZDOBA', 'Stavba bez chaosu. Rozdiel, ktorý uvidíte aj na účte.', 'Väčšina problémov na stavbe nevzniká z remesla, ale z neorganizovanosti. Presne tú preberáme my.', true); ?>
        <div class="compare">
            <div class="compare__col compare__col--bad reveal">
                <h3>Stavba na vlastnú päsť</h3>
                <ul>
                    <li><?= icon('x') ?> Desiatky telefonátov s remeselníkmi</li>
                    <li><?= icon('x') ?> Profesie sa pri sebe prekrývajú alebo čakajú</li>
                    <li><?= icon('x') ?> Rozpočet sa „rozplynie“ bez prehľadu</li>
                    <li><?= icon('x') ?> Chyby sa zistia, až keď je neskoro</li>
                </ul>
            </div>
            <div class="compare__col compare__col--good reveal">
                <h3>Riadená výstavba s NEZDOBA</h3>
                <ul>
                    <li><?= icon('check') ?> Jeden kontakt, ktorý má prehľad o všetkom</li>
                    <li><?= icon('check') ?> Harmonogram s dohodnutou nadväznosťou prác</li>
                    <li><?= icon('check') ?> Priebežný rozpočtový prehľad</li>
                    <li><?= icon('check') ?> Kontrola v každej fáze, nie až na konci</li>
                </ul>
            </div>
        </div>
        <div class="usps">
            <?php foreach ($USPS as $u): ?>
                <div class="usp reveal">
                    <span class="usp__icon"><?= icon($u['icon']) ?></span>
                    <h3><?= e($u['title']) ?></h3>
                    <p><?= e($u['text']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 3D STAVBA -->
<section class="b3d" id="stavba3d" data-b3d>
    <div class="b3d__sticky">
        <canvas class="b3d__canvas" aria-label="3D vizualizácia výstavby rodinného domu" role="img"></canvas>
        <img class="b3d__fallback" src="assets/img/IMG_2601.jpeg" alt="Rodinný dom vo výstavbe" loading="lazy">
        <div class="container b3d__ui">
            <div class="b3d__text">
                <span class="eyebrow eyebrow--light">Ako rastie vaša stavba</span>
                <h2>Od prázdneho pozemku po hotový dom.</h2>
                <ol class="b3d__steps">
                    <?php foreach ($B3D as $i => $s): ?>
                        <li data-label="Fáza <?= $i + 1 ?> / <?= count($B3D) ?> · <?= e($s['t']) ?>">
                            <span class="b3d__n"><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
                            <div><strong><?= e($s['t']) ?></strong><p><?= e($s['x']) ?></p></div>
                        </li>
                    <?php endforeach; ?>
                </ol>
            </div>
        </div>
        <div class="b3d__bottom container">
            <span class="b3d__label" data-b3d-label>Fáza 1 / 5 · Plán</span>
            <div class="b3d__progress"><i></i></div>
            <span class="b3d__hint">Skrolujte – stavba rastie <?= icon('arrow') ?></span>
            <small class="b3d__note">Ilustračná 3D vizualizácia</small>
        </div>
    </div>
</section>

<!-- SLUŽBY -->
<section class="section section--dark">
    <div class="container">
        <?php section_head('Služby', 'Rozdelenie služieb a geografického dosahu', 'Dve služby podľa toho, kde staviate a čo potrebujete.', true); ?>
        <div class="service-split">
            <?php foreach ($SERVICES as $s): ?>
                <article class="service-card reveal">
                    <div class="service-card__img" style="background-image:url('assets/img/<?= e($s['img']) ?>')"></div>
                    <div class="service-card__body">
                        <span class="service-card__n"><?= e($s['n']) ?> | <?= e($s['title']) ?></span>
                        <span class="service-card__reach"><?= icon('pin') ?> <?= e($s['reach']) ?></span>
                        <h3><?= e($s['lead']) ?></h3>
                        <ul class="ticks">
                            <?php foreach ($s['items'] as $it): ?><li><?= icon('check') ?><?= e($it) ?></li><?php endforeach; ?>
                        </ul>
                        <a class="link-arrow" href="sluzby.php#<?= e($s['slug']) ?>">Zistiť viac <?= icon('arrow') ?></a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- PROCES -->
<section class="section" id="postup">
    <div class="container">
        <?php section_head('Ako pracujeme', 'Plán → Koordinácia → Realizácia → Kontrola', 'Štyri kroky, ktoré zabezpečia, že stavba nebude náhoda.', true); ?>
        <?php render_process($STEPS); ?>
    </div>
</section>

<!-- TEST PRIPRAVENOSTI -->
<section class="section section--dark section--glow" id="test">
    <div class="container quiz-wrap">
        <div class="reveal">
            <span class="eyebrow eyebrow--light">Test za 30 sekúnd</span>
            <h2>Ste pripravení na stavbu?</h2>
            <p class="lead">Päť jednoduchých otázok a hneď uvidíte, čo máte vyriešené a kde sa najčastejšie stavia „naslepo“. Bez registrácie.</p>
        </div>
        <?php render_quiz($QUIZ); ?>
    </div>
</section>

<!-- REALIZÁCIE -->
<section class="section section--paper">
    <div class="container">
        <?php section_head('Realizácie', 'Skutočné projekty. Skutočná práca.', 'Nie katalógové obrázky – ukážky z reálnych stavieb. Kliknutím otvoríte fotku vo veľkom.'); ?>
        <?php render_gallery(array_slice($GALLERY, 0, 6)); ?>
        <p class="center-cta reveal"><a class="btn btn--dark btn--lg" href="realizacie.php">Zobraziť všetky realizácie <?= icon('arrow') ?></a></p>
    </div>
</section>

<!-- VIDEO -->
<section class="section section--dark">
    <div class="container">
        <?php section_head('Realizácia v pohybe', 'Pohľad do priebehu prác', 'Autentické zábery z realizácií a priebehu stavebných prác.', true); ?>
        <?php render_videos($VIDEOS); ?>
    </div>
</section>

<!-- KALKULAČKA TEASER -->
<section class="section">
    <div class="container">
        <div class="teaser reveal">
            <div>
                <span class="eyebrow">Orientačná ponuka online</span>
                <h2>Koľko bude stáť riadenie vašej stavby?</h2>
                <p class="lead">Za minútu si v našej kalkulačke poskladáte rozsah služieb a uvidíte orientačný odhad. Ponuku nám potom odošlete jedným klikom.</p>
                <a class="btn btn--primary btn--lg" href="cennik.php#kalkulacka">Otvoriť kalkulačku <?= icon('arrow') ?></a>
            </div>
            <ul class="teaser__list">
                <li><strong>od 490 €</strong><span>koordinácia a príprava</span></li>
                <li><strong>0 €</strong><span>úvodná konzultácia</span></li>
                <li><strong>na mieru</strong><span>projekt podľa rozsahu</span></li>
            </ul>
        </div>
    </div>
</section>

<!-- RECENZIE -->
<section class="section section--paper">
    <div class="container reviews-wrap">
        <div class="reviews-intro reveal">
            <span class="eyebrow">Recenzie</span>
            <h2>Čo hovoria klienti</h2>
            <p class="lead">Skúsenosti ľudí, ktorí s nami stavali – ich vlastnými slovami.</p>
            <a class="btn btn--dark btn--lg" href="kontakt.php#formular">Chcem stavať bez chaosu <?= icon('arrow') ?></a>
            <p class="reviews-intro__note">Stavali ste s nami? Radi uverejníme aj vašu skúsenosť – napíšte nám.</p>
        </div>
        <?php render_reviews($REVIEWS); ?>
    </div>
</section>

<!-- ZAKLADATEĽ -->
<section class="section">
    <div class="container founder">
        <div class="founder__photo reveal"><img src="assets/img/portrait-founder.jpg" alt="Zakladateľ NEZDOBA" loading="lazy"></div>
        <div class="founder__text reveal">
            <span class="eyebrow">Skúsenosť, ktorá sa počíta</span>
            <h2>Viac než 10 rokov na stavbách.</h2>
            <p class="lead">Rôzne pozície, rôzne typy realizácií, množstvo technických rozhodnutí. NEZDOBA stavia na praktickej skúsenosti z priebehu stavieb.</p>
            <blockquote>Dobrý výsledok nevzniká iba na papieri. Rozhoduje príprava, nadväznosť profesií, komunikácia a zodpovednosť v každej fáze.</blockquote>
            <a class="btn btn--dark" href="o-nas.php">Viac o nás <?= icon('arrow') ?></a>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="section section--paper">
    <div class="container container--narrow">
        <?php section_head('Časté otázky', 'Na čo sa nás klienti pýtajú', '', true); ?>
        <?php render_faq(array_slice($FAQ, 0, 4)); ?>
    </div>
</section>

<!-- DOPYT -->
<section class="section section--dark" id="dopyt">
    <div class="container contact-quick">
        <div class="reveal">
            <span class="eyebrow eyebrow--light">Kontakt</span>
            <h2>Dohodnite si nezáväznú konzultáciu</h2>
            <p class="lead">Napíšte nám pár slov o projekte. Ozveme sa do 1 pracovného dňa.</p>
            <ul class="ticks ticks--light">
                <li><?= icon('check') ?>Úvodný call za 0 €</li>
                <li><?= icon('check') ?>Bez záväzkov</li>
                <li><?= icon('check') ?>Rozsah aj cena podľa projektu</li>
            </ul>
        </div>
        <div class="form-card reveal"><?php render_contact_form(true); ?></div>
    </div>
</section>

<?php require __DIR__ . '/inc/footer.php'; ?>
