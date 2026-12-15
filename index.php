<?php
require_once __DIR__ . '/inc/config.php';
$pageTitle = t('index.meta.title', 'Riadenie výstavby a stavieb – Martin, Žilina | NEZDOBA');
$bodyClass = 'home';
require __DIR__ . '/inc/header.php';
require __DIR__ . '/inc/parts.php';
?>

<!-- HERO -->
<section class="hero">
    <video class="hero__video" autoplay muted loop playsinline preload="metadata" poster="<?= e(slot('hero-poster', 'assets/img/hero-poster.jpg')) ?>">
        <source src="<?= e(slot('hero-video', 'assets/video/hero-drone.mp4')) ?>" type="video/mp4">
    </video>
    <div class="hero__overlay"></div>
    <div class="container hero__inner">
        <div class="hero__copy">
            <span class="eyebrow eyebrow--light hero__eyebrow"><?= e(t('index.hero.eyebrow', 'Riadená výstavba · Martin a Žilinský kraj')) ?></span>
            <h1><span class="ln"><span><?= th('index.hero.l1', 'Od predstavy') ?></span></span> <span class="ln"><span><?= th('index.hero.l2', 'až po *realizáciu.*') ?></span></span></h1>
            <?php $rot = t('index.hero.rotate', 'rodinné domy|rekonštrukcie|exteriéry a dlažby|záhradné objekty|celé stavby'); ?>
            <p class="hero__rotate"><?= e(t('index.hero.rotate_label', 'Riadime')) ?> <b data-rotate="<?= e($rot) ?>"><?= e(explode('|', $rot)[0]) ?></b></p>
            <p class="lead"><?= e(t('index.hero.lead', 'Jeden partner, jasný postup. Riadime stavebné projekty – dodávateľov, harmonogram aj rozpočet – aby ste stavali s prehľadom a bez chaosu.')) ?></p>
            <div class="hero__actions">
                <a class="btn btn--primary btn--lg" href="kontakt.php#formular"><?= e(t('index.hero.btn1', 'Rezervovať nezáväzný call')) ?> <?= icon('arrow') ?></a>
                <a class="btn btn--ghost-light btn--lg" href="cennik.php#kalkulacka"><?= e(t('index.hero.btn2', 'Vypočítať orientačnú ponuku')) ?></a>
            </div>
            <ul class="hero__chips">
                <li><?= icon('check') ?> <?= e(t('index.hero.chip1', 'Úvodný call 0 €')) ?></li>
                <li><?= icon('check') ?> <?= e(t('index.hero.chip2', 'Jedna kontaktná osoba')) ?></li>
                <li><?= icon('check') ?> <?= e(t('index.hero.chip3', 'Rozsah a cena podľa projektu')) ?></li>
            </ul>
        </div>
        <aside class="hero__card reveal" aria-label="Úvodná konzultácia">
            <span class="hero__card-tag"><?= e(t('index.card.tag', 'Začnite tu')) ?></span>
            <strong><?= e(t('index.card.title', 'Úvodná konzultácia')) ?></strong>
            <span class="hero__price"><?= e(t('index.card.price', '0 €')) ?></span>
            <p><?= e(t('index.card.text', 'Prejdeme váš zámer, rozsah a ďalšie kroky. Bez záväzkov.')) ?></p>
            <a class="btn btn--light" href="kontakt.php#formular"><?= e(t('index.card.btn', 'Dohodnúť termín')) ?></a>
        </aside>
    </div>
    <a class="hero__scroll" href="#cisla" aria-label="Posunúť nižšie"><span></span></a>
</section>

<!-- ČÍSLA -->
<section class="stats" id="cisla">
    <div class="container stats__grid">
        <div class="stat reveal"><?= stat_value(t('index.stats.v1', '10+')) ?><span><?= e(t('index.stats.l1', 'rokov skúseností v stavebníctve')) ?></span></div>
        <div class="stat reveal"><?= stat_value(t('index.stats.v2', '4')) ?><span><?= e(t('index.stats.l2', 'jasné kroky od plánu po kontrolu')) ?></span></div>
        <div class="stat reveal"><?= stat_value(t('index.stats.v3', '1')) ?><span><?= e(t('index.stats.l3', 'zodpovedný partner pre celú stavbu')) ?></span></div>
        <div class="stat reveal"><?= stat_value(t('index.stats.v4', '0 €')) ?><span><?= e(t('index.stats.l4', 'úvodná konzultácia')) ?></span></div>
    </div>
</section>

<!-- PROBLÉM VS RIEŠENIE -->
<section class="section">
    <div class="container">
        <?php section_head(t('index.why.eyebrow', 'Prečo NEZDOBA'), t('index.why.title', 'Stavba bez chaosu. Rozdiel, ktorý uvidíte aj na účte.'), t('index.why.lead', 'Väčšina problémov na stavbe nevzniká z remesla, ale z neorganizovanosti. Presne tú preberáme my.'), true); ?>
        <div class="compare">
            <div class="compare__col compare__col--bad reveal">
                <h3><?= e(t('index.why.bad_title', 'Stavba na vlastnú päsť')) ?></h3>
                <ul>
                    <li><?= icon('x') ?> <?= e(t('index.why.bad1', 'Desiatky telefonátov s remeselníkmi')) ?></li>
                    <li><?= icon('x') ?> <?= e(t('index.why.bad2', 'Profesie sa pri sebe prekrývajú alebo čakajú')) ?></li>
                    <li><?= icon('x') ?> <?= e(t('index.why.bad3', 'Rozpočet sa „rozplynie“ bez prehľadu')) ?></li>
                    <li><?= icon('x') ?> <?= e(t('index.why.bad4', 'Chyby sa zistia, až keď je neskoro')) ?></li>
                </ul>
            </div>
            <div class="compare__col compare__col--good reveal">
                <h3><?= e(t('index.why.good_title', 'Riadená výstavba s NEZDOBA')) ?></h3>
                <ul>
                    <li><?= icon('check') ?> <?= e(t('index.why.good1', 'Jeden kontakt, ktorý má prehľad o všetkom')) ?></li>
                    <li><?= icon('check') ?> <?= e(t('index.why.good2', 'Harmonogram s dohodnutou nadväznosťou prác')) ?></li>
                    <li><?= icon('check') ?> <?= e(t('index.why.good3', 'Priebežný rozpočtový prehľad')) ?></li>
                    <li><?= icon('check') ?> <?= e(t('index.why.good4', 'Kontrola v každej fáze, nie až na konci')) ?></li>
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
        <img class="b3d__fallback" src="assets/img/<?= e(timg('index.b3d.img', 'IMG_2601.jpeg')) ?>" alt="Rodinný dom vo výstavbe" loading="lazy">
        <div class="container b3d__ui">
            <div class="b3d__text">
                <span class="eyebrow eyebrow--light"><?= e(t('index.b3d.eyebrow', 'Ako rastie vaša stavba')) ?></span>
                <h2><?= e(t('index.b3d.title', 'Od prázdneho pozemku po hotový dom.')) ?></h2>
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
            <span class="b3d__label" data-b3d-label>Fáza 1 / <?= count($B3D) ?> · <?= e($B3D[0]['t'] ?? '') ?></span>
            <div class="b3d__progress"><i></i></div>
            <span class="b3d__hint"><?= e(t('index.b3d.hint', 'Skrolujte – stavba rastie')) ?> <?= icon('arrow') ?></span>
            <small class="b3d__note"><?= e(t('index.b3d.note', 'Ilustračná 3D vizualizácia')) ?></small>
        </div>
    </div>
</section>

<!-- SLUŽBY -->
<section class="section section--dark">
    <div class="container">
        <?php section_head(t('index.services.eyebrow', 'Služby'), t('index.services.title', 'Rozdelenie služieb a geografického dosahu'), t('index.services.lead', 'Dve služby podľa toho, kde staviate a čo potrebujete.'), true); ?>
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
                        <a class="link-arrow" href="sluzby.php#<?= e($s['slug']) ?>"><?= e(t('index.services.more', 'Zistiť viac')) ?> <?= icon('arrow') ?></a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- PROCES -->
<section class="section" id="postup">
    <div class="container">
        <?php section_head(t('index.process.eyebrow', 'Ako pracujeme'), t('index.process.title', 'Plán → Koordinácia → Realizácia → Kontrola'), t('index.process.lead', 'Štyri kroky, ktoré zabezpečia, že stavba nebude náhoda.'), true); ?>
        <?php render_process($STEPS); ?>
    </div>
</section>

<!-- TEST PRIPRAVENOSTI -->
<section class="section section--dark section--glow" id="test">
    <div class="container quiz-wrap">
        <div class="reveal">
            <span class="eyebrow eyebrow--light"><?= e(t('index.quiz.eyebrow', 'Test za 30 sekúnd')) ?></span>
            <h2><?= e(t('index.quiz.title', 'Ste pripravení na stavbu?')) ?></h2>
            <p class="lead"><?= e(t('index.quiz.lead', 'Päť jednoduchých otázok a hneď uvidíte, čo máte vyriešené a kde sa najčastejšie stavia „naslepo“. Bez registrácie.')) ?></p>
        </div>
        <?php render_quiz($QUIZ); ?>
    </div>
</section>

<!-- REALIZÁCIE -->
<section class="section section--paper">
    <div class="container">
        <?php section_head(t('index.gallery.eyebrow', 'Realizácie'), t('index.gallery.title', 'Skutočné projekty. Skutočná práca.'), t('index.gallery.lead', 'Nie katalógové obrázky – ukážky z reálnych stavieb. Kliknutím otvoríte fotku vo veľkom.')); ?>
        <?php render_gallery(array_slice($GALLERY, 0, 6)); ?>
        <p class="center-cta reveal"><a class="btn btn--dark btn--lg" href="realizacie.php"><?= e(t('index.gallery.btn', 'Zobraziť všetky realizácie')) ?> <?= icon('arrow') ?></a></p>
    </div>
</section>

<!-- VIDEO -->
<section class="section section--dark">
    <div class="container">
        <?php section_head(t('index.video.eyebrow', 'Realizácia v pohybe'), t('index.video.title', 'Pohľad do priebehu prác'), t('index.video.lead', 'Autentické zábery z realizácií a priebehu stavebných prác.'), true); ?>
        <?php render_videos($VIDEOS); ?>
    </div>
</section>

<!-- KALKULAČKA TEASER -->
<section class="section">
    <div class="container">
        <div class="teaser reveal">
            <div>
                <span class="eyebrow"><?= e(t('index.teaser.eyebrow', 'Orientačná ponuka online')) ?></span>
                <h2><?= e(t('index.teaser.title', 'Koľko bude stáť riadenie vašej stavby?')) ?></h2>
                <p class="lead"><?= e(t('index.teaser.lead', 'Za minútu si v našej kalkulačke poskladáte rozsah služieb a uvidíte orientačný odhad. Ponuku nám potom odošlete jedným klikom.')) ?></p>
                <a class="btn btn--primary btn--lg" href="cennik.php#kalkulacka"><?= e(t('index.teaser.btn', 'Otvoriť kalkulačku')) ?> <?= icon('arrow') ?></a>
            </div>
            <ul class="teaser__list">
                <li><strong><?= e(t('index.teaser.v1', 'od 490 €')) ?></strong><span><?= e(t('index.teaser.l1', 'koordinácia a príprava')) ?></span></li>
                <li><strong><?= e(t('index.teaser.v2', '0 €')) ?></strong><span><?= e(t('index.teaser.l2', 'úvodná konzultácia')) ?></span></li>
                <li><strong><?= e(t('index.teaser.v3', 'na mieru')) ?></strong><span><?= e(t('index.teaser.l3', 'projekt podľa rozsahu')) ?></span></li>
            </ul>
        </div>
    </div>
</section>

<!-- RECENZIE -->
<section class="section section--paper">
    <div class="container reviews-wrap">
        <div class="reviews-intro reveal">
            <span class="eyebrow"><?= e(t('index.reviews.eyebrow', 'Recenzie')) ?></span>
            <h2><?= e(t('index.reviews.title', 'Čo hovoria klienti')) ?></h2>
            <p class="lead"><?= e(t('index.reviews.lead', 'Skúsenosti ľudí, ktorí s nami stavali – ich vlastnými slovami.')) ?></p>
            <a class="btn btn--dark btn--lg" href="kontakt.php#formular"><?= e(t('index.reviews.btn', 'Chcem stavať bez chaosu')) ?> <?= icon('arrow') ?></a>
            <p class="reviews-intro__note"><?= e(t('index.reviews.note', 'Stavali ste s nami? Radi uverejníme aj vašu skúsenosť – napíšte nám.')) ?></p>
        </div>
        <?php render_reviews($REVIEWS); ?>
    </div>
</section>

<!-- ZAKLADATEĽ -->
<section class="section">
    <div class="container founder">
        <div class="founder__photo reveal"><img src="<?= e(slot('portrait-founder', 'assets/img/portrait-founder.jpg')) ?>" alt="Zakladateľ NEZDOBA" loading="lazy"></div>
        <div class="founder__text reveal">
            <span class="eyebrow"><?= e(t('index.founder.eyebrow', 'Skúsenosť, ktorá sa počíta')) ?></span>
            <h2><?= e(t('index.founder.title', 'Viac než 10 rokov na stavbách.')) ?></h2>
            <p class="lead"><?= e(t('index.founder.lead', 'Rôzne pozície, rôzne typy realizácií, množstvo technických rozhodnutí. NEZDOBA stavia na praktickej skúsenosti z priebehu stavieb.')) ?></p>
            <blockquote><?= e(t('index.founder.quote', 'Dobrý výsledok nevzniká iba na papieri. Rozhoduje príprava, nadväznosť profesií, komunikácia a zodpovednosť v každej fáze.')) ?></blockquote>
            <a class="btn btn--dark" href="o-nas.php"><?= e(t('index.founder.btn', 'Viac o nás')) ?> <?= icon('arrow') ?></a>
        </div>
    </div>
</section>

<!-- OBLASTI PÔSOBENIA -->
<section class="section" id="oblasti">
    <div class="container container--narrow">
        <?php section_head(t('index.areas.eyebrow', 'Kde pôsobíme'), t('index.areas.title', 'Riadenie stavieb v Martine, Žiline a v celom Žilinskom kraji'), t('index.areas.lead', 'Staviate rodinný dom, robíte rekonštrukciu alebo exteriér so zámkovou dlažbou? Realizáciu priamo na stavbe zabezpečujeme v Žilinskom kraji, riadenie a koordináciu výstavby vieme zabezpečiť aj širšie.'), true); ?>
        <ul class="areas reveal">
            <?php foreach (seo_areas() as $city): ?><li><?= icon('pin') ?><?= e($city) ?></li><?php endforeach; ?>
        </ul>
        <p class="areas__note reveal"><?= e(t('index.areas.note', 'Staviate v inom meste alebo obci? Ozvite sa – riadenie výstavby vieme dohodnúť aj mimo Žilinského kraja.')) ?> <a href="kontakt.php#formular"><?= e(t('index.areas.link', 'Napísať nám')) ?></a></p>
    </div>
</section>

<!-- FAQ -->
<section class="section section--paper">
    <div class="container container--narrow">
        <?php section_head(t('index.faq.eyebrow', 'Časté otázky'), t('index.faq.title', 'Na čo sa nás klienti pýtajú'), '', true); ?>
        <?php render_faq(array_slice($FAQ, 0, 4)); ?>
    </div>
</section>

<!-- DOPYT -->
<section class="section section--dark" id="dopyt">
    <div class="container contact-quick">
        <div class="reveal">
            <span class="eyebrow eyebrow--light"><?= e(t('index.contact.eyebrow', 'Kontakt')) ?></span>
            <h2><?= e(t('index.contact.title', 'Dohodnite si nezáväznú konzultáciu')) ?></h2>
            <p class="lead"><?= e(t('index.contact.lead', 'Napíšte nám pár slov o projekte. Ozveme sa do 1 pracovného dňa.')) ?></p>
            <ul class="ticks ticks--light">
                <li><?= icon('check') ?><?= e(t('index.contact.t1', 'Úvodný call za 0 €')) ?></li>
                <li><?= icon('check') ?><?= e(t('index.contact.t2', 'Bez záväzkov')) ?></li>
                <li><?= icon('check') ?><?= e(t('index.contact.t3', 'Rozsah aj cena podľa projektu')) ?></li>
            </ul>
        </div>
        <div class="form-card reveal"><?php render_contact_form(true); ?></div>
    </div>
</section>

<?php require __DIR__ . '/inc/footer.php'; ?>
