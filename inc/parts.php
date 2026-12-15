<?php
/** Opakované časti stránok. */

function section_head(string $eyebrow, string $title, string $lead = '', bool $center = false): void
{
    echo '<div class="section-head' . ($center ? ' is-center' : '') . ' reveal">';
    echo '<span class="eyebrow">' . e($eyebrow) . '</span>';
    echo '<h2>' . e($title) . '</h2>';
    if ($lead) echo '<p class="lead">' . e($lead) . '</p>';
    echo '</div>';
}

function page_hero(string $eyebrow, string $title, string $lead, string $img): void
{
    ?>
    <section class="page-hero">
        <div class="page-hero__bg" style="background-image:url('assets/img/<?= e($img) ?>')"></div>
        <div class="container page-hero__inner">
            <span class="eyebrow eyebrow--light"><?= e($eyebrow) ?></span>
            <h1><?= e($title) ?></h1>
            <p class="lead"><?= e($lead) ?></p>
        </div>
    </section>
    <?php
}

function render_gallery(array $items, bool $withFilter = false, array $cats = []): void
{
    if ($withFilter): ?>
        <div class="filters" role="tablist" aria-label="Filter realizácií">
            <?php foreach ($cats as $k => $label): ?>
                <button class="chip<?= $k === 'all' ? ' is-active' : '' ?>" data-filter="<?= e($k) ?>" role="tab"><?= e($label) ?></button>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <div class="gallery" data-gallery>
        <?php foreach ($items as $i => $g): ?>
            <a class="gallery__item reveal" href="assets/img/<?= e($g['img']) ?>" data-cat="<?= e($g['cat']) ?>"
               data-title="<?= e($g['title']) ?>" data-text="<?= e($g['text']) ?>">
                <img src="assets/img/<?= e($g['img']) ?>" alt="<?= e($g['alt']) ?>" loading="lazy">
                <span class="gallery__cap"><strong><?= e($g['title']) ?></strong><small><?= e($g['text']) ?></small></span>
                <span class="gallery__zoom"><?= icon('plus') ?></span>
            </a>
        <?php endforeach; ?>
    </div>
    <?php
}

function render_reviews(array $reviews): void
{
    ?>
    <div class="reviews-slider" data-reviews>
    <div class="reviews">
        <?php foreach ($reviews as $i => $r):
            $mod = $i === 0 ? ' review--feature' : ($i === 3 ? ' review--accent' : ''); ?>
            <article class="review reveal<?= $mod ?>">
                <div class="stars" aria-label="<?= (int)$r['stars'] ?> z 5 hviezdičiek">
                    <?php for ($s = 0; $s < (int)$r['stars']; $s++) echo icon('star'); ?>
                </div>
                <blockquote><?= e($r['text']) ?></blockquote>
                <footer>
                    <span class="avatar"><?= e(mb_substr($r['name'], 0, 1)) ?></span>
                    <span><strong><?= e($r['name']) ?></strong><small><?= e($r['project']) ?></small></span>
                    <?php if (!empty($r['demo'])): ?><em class="demo-tag">ukážkový text</em><?php endif; ?>
                </footer>
            </article>
        <?php endforeach; ?>
    </div>
    <div class="reviews__dots" aria-hidden="true">
        <?php foreach ($reviews as $i => $r): ?><button type="button" tabindex="-1" data-dot="<?= $i ?>"<?= $i === 0 ? ' class="is-active"' : '' ?>></button><?php endforeach; ?>
    </div>
    </div>
    <?php
}

function render_faq(array $faq): void
{
    ?>
    <div class="faq">
        <?php foreach ($faq as $f): ?>
            <details class="faq__item reveal">
                <summary><?= e($f['q']) ?><?= icon('plus') ?></summary>
                <p><?= e($f['a']) ?></p>
            </details>
        <?php endforeach; ?>
    </div>
    <script type="application/ld+json"><?= seo_json(['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map(fn($f) => ['@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']]], array_values($faq))]) ?></script>
    <?php
}

/** Formulár dopytu. $compact = krátka verzia (úvodná stránka). */
function render_contact_form(bool $compact = false, array $extra = []): void
{
    $old = $_SESSION['form_old'] ?? [];
    $errors = $_SESSION['form_errors'] ?? [];
    $v = fn($k) => e($old[$k] ?? ($extra[$k] ?? ''));
    $err = fn($k) => isset($errors[$k]) ? '<small class="field-error">' . e($errors[$k]) . '</small>' : '';
    ?>
    <form class="form" method="post" action="kontakt.php#formular" novalidate>
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="compact" value="<?= $compact ? 1 : 0 ?>">
        <div class="hp" aria-hidden="true"><label>Web <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
        <div class="form-grid">
            <label class="field">Meno a priezvisko *
                <input type="text" name="name" value="<?= $v('name') ?>" required autocomplete="name"><?= $err('name') ?></label>
            <label class="field">Telefón *
                <input type="tel" name="phone" value="<?= $v('phone') ?>" required autocomplete="tel"><?= $err('phone') ?></label>
            <label class="field">E-mail *
                <input type="email" name="email" value="<?= $v('email') ?>" required autocomplete="email"><?= $err('email') ?></label>
            <?php if (!$compact): ?>
                <label class="field">Lokalita stavby
                    <input type="text" name="location" value="<?= $v('location') ?>" placeholder="napr. Žilina"></label>
                <label class="field">Typ projektu
                    <select name="type">
                        <?php foreach (['' => 'Vyberte…', 'Rodinný dom' => 'Rodinný dom', 'Rekonštrukcia' => 'Rekonštrukcia', 'Exteriér / spevnené plochy' => 'Exteriér / spevnené plochy', 'Záhradný objekt' => 'Záhradný objekt', 'Iný projekt' => 'Iný projekt'] as $val => $lab): ?>
                            <option value="<?= e($val) ?>" <?= ($old['type'] ?? $extra['type'] ?? '') === $val ? 'selected' : '' ?>><?= e($lab) ?></option>
                        <?php endforeach; ?>
                    </select></label>
                <label class="field">Plánovaný termín začiatku
                    <input type="text" name="term" value="<?= $v('term') ?>" placeholder="napr. jar 2027"></label>
                <label class="field">Orientačný rozpočet
                    <input type="text" name="budget" value="<?= $v('budget') ?>" placeholder="napr. 150 000 €"></label>
            <?php endif; ?>
        </div>
        <label class="field">Správa<?= $compact ? '' : ' / opis projektu' ?>
            <textarea name="message" rows="<?= $compact ? 3 : 5 ?>" placeholder="Stručne popíšte, čo plánujete…"><?= $v('message') ?></textarea></label>
        <input type="hidden" name="calc_json" value="" data-calc-json>
        <label class="check">
            <input type="checkbox" name="consent" value="1" <?= !empty($old['consent']) ? 'checked' : '' ?> required>
            <span>Súhlasím so spracovaním osobných údajov podľa <a href="ochrana-osobnych-udajov.php" target="_blank" rel="noopener">zásad ochrany osobných údajov</a>. *</span>
        </label>
        <?= $err('consent') ?>
        <button class="btn btn--primary btn--lg" type="submit">Odoslať dopyt <?= icon('arrow') ?></button>
        <p class="form-note">Ozveme sa vám spravidla do 1 pracovného dňa. Úvodná konzultácia je nezáväzná a za 0 €.</p>
    </form>
    <?php
    unset($_SESSION['form_old'], $_SESSION['form_errors']);
}

function cta_band(?string $title = null, ?string $text = null): void
{
    $title ??= t('global.cta.title', 'Poďme sa porozprávať o vašej stavbe');
    $text ??= t('global.cta.text', 'Úvodný nezáväzný call je za 0 €. Povieme vám, ako by mohla spolupráca vyzerať.');
    ?>
    <section class="cta-band">
        <div class="container cta-band__inner reveal">
            <div>
                <h2><?= e($title) ?></h2>
                <p><?= e($text) ?></p>
            </div>
            <div class="cta-band__actions">
                <a class="btn btn--primary btn--lg" href="kontakt.php#formular"><?= e(t('global.cta.btn1', 'Rezervovať nezáväzný call')) ?> <?= icon('arrow') ?></a>
                <a class="btn btn--ghost-light btn--lg" href="cennik.php#kalkulacka"><?= e(t('global.cta.btn2', 'Vypočítať ponuku')) ?></a>
            </div>
        </div>
    </section>
    <?php
}

/** Interaktívny postup so záložkami a fotkou. */
function render_process(array $steps): void
{
    ?>
    <div class="process reveal" data-process>
        <div class="process__tabs" role="tablist">
            <?php foreach ($steps as $i => $st): ?>
                <button class="ptab<?= $i === 0 ? ' is-active' : '' ?>" role="tab" type="button" data-step="<?= $i ?>" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>">
                    <span class="ptab__n"><?= e($st['n']) ?></span>
                    <span class="ptab__t"><strong><?= e($st['title']) ?></strong><small><?= e($st['tag']) ?></small></span>
                    <span class="ptab__bar"><i></i></span>
                </button>
            <?php endforeach; ?>
        </div>
        <div class="process__stage">
            <?php foreach ($steps as $i => $st): ?>
                <article class="pstep<?= $i === 0 ? ' is-active' : '' ?>" data-panel="<?= $i ?>" role="tabpanel">
                    <div class="pstep__img" style="background-image:url('assets/img/<?= e($st['img']) ?>')"></div>
                    <div class="pstep__body">
                        <span class="pstep__big"><?= e($st['n']) ?></span>
                        <h3><?= e($st['title']) ?></h3>
                        <p><?= e($st['text']) ?></p>
                        <ul class="ticks">
                            <?php foreach ($st['points'] as $p): ?><li><?= icon('check') ?><?= e($p) ?></li><?php endforeach; ?>
                        </ul>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
    <?php
}

/** Test pripravenosti na stavbu – lead magnet. */
function render_quiz(array $quiz): void
{
    ?>
    <div class="quiz reveal" data-quiz data-total="<?= count($quiz) ?>">
        <div class="quiz__top">
            <span class="quiz__count"><b data-q-now>1</b> / <?= count($quiz) ?></span>
            <div class="quiz__bar"><i data-q-bar></i></div>
        </div>
        <?php foreach ($quiz as $i => $q): ?>
            <div class="qstep<?= $i === 0 ? ' is-active' : '' ?>" data-qstep="<?= $i ?>" data-tip="<?= e($q['tip']) ?>">
                <h3><?= e($q['q']) ?></h3>
                <div class="qstep__btns">
                    <button type="button" class="qbtn qbtn--yes" data-ans="1"><?= icon('check') ?> Áno</button>
                    <button type="button" class="qbtn qbtn--no" data-ans="0"><?= icon('x') ?> Zatiaľ nie</button>
                </div>
            </div>
        <?php endforeach; ?>
        <div class="qresult" data-qresult hidden>
            <div class="ring"><svg viewBox="0 0 120 120"><circle cx="60" cy="60" r="52" class="ring__bg"/><circle cx="60" cy="60" r="52" class="ring__fg" data-ring/></svg><strong data-score>0 %</strong></div>
            <div class="qresult__text">
                <h3 data-r-title></h3>
                <p data-r-text></p>
                <ul class="qresult__tips" data-r-tips></ul>
                <div class="qresult__actions">
                    <a class="btn btn--primary" data-r-cta href="kontakt.php#formular">Prebrať to na konzultácii (0 €) <?= icon('arrow') ?></a>
                    <a class="btn btn--ghost-dark" href="poradna.php#checklist">Stiahnuť checklist</a>
                    <button type="button" class="btn btn--ghost-dark" data-q-reset>Skúsiť znova</button>
                </div>
            </div>
        </div>
    </div>
    <?php
}

/** Videá z realizácií – po zobrazení sa samé prehrávajú (bez zvuku), kliknutím sa zapne zvuk a ovládanie. */
function render_videos(array $videos): void
{
    ?>
    <div class="videos">
        <?php foreach ($videos as $v): ?>
            <figure class="video video--<?= $v['ratio'] < 1 ? 'tall' : 'wide' ?> reveal" style="--r: <?= e($v['ratio']) ?>">
                <div class="video__frame">
                    <video muted loop playsinline preload="metadata" poster="assets/video/<?= e($v['poster']) ?>" data-autoplay>
                        <source src="assets/video/<?= e($v['src']) ?>" type="video/mp4">
                    </video>
                    <button type="button" class="video__sound" data-sound aria-label="Zapnúť zvuk">🔇</button>
                    <span class="video__tag"><?= e($v['tag']) ?></span>
                    <figcaption><?= e($v['title']) ?></figcaption>
                </div>
            </figure>
        <?php endforeach; ?>
    </div>
    <?php
}

/** Karta „Kto za tým stojí“ – firemné údaje. */
function render_firm(array $c, string $href = 'kontakt.php#formular', string $label = 'Napísať nám'): void
{
    ?>
    <div class="firm reveal">
        <div class="firm__intro">
            <div>
                <span class="eyebrow"><?= e(t('global.firm.eyebrow', 'Kto za tým stojí')) ?></span>
                <h2><?= e(t('global.firm.title', 'Za značkou NEZDOBA stojí')) ?> <?= e(str_replace(' ', "\u{00A0}", $c['company'])) ?></h2>
                <p><?= e(t('global.firm.text', 'Riadime stavebné projekty od plánu po odovzdanie. Radi sa s vami porozprávame osobne – prvý call je nezáväzný a za 0 €.')) ?></p>
            </div>
            <a class="btn btn--dark" href="<?= e($href) ?>"><?= e($label) ?> <?= icon('arrow') ?></a>
        </div>
        <div class="firm__facts">
            <div class="firm__fact"><?= icon('user') ?><small>Spoločnosť</small><strong><?= e($c['company']) ?></strong></div>
            <div class="firm__fact"><?= icon('check') ?><small>IČO</small><strong><?= e($c['ico']) ?></strong></div>
            <div class="firm__fact"><?= icon('pin') ?><small>Sídlo</small><strong><?= e($c['city']) ?>, Slovensko</strong></div>
            <div class="firm__fact"><?= icon('pin') ?><small>Pôsobnosť</small><strong><?= e(t('global.firm.scope', 'Žilinský kraj a širší región')) ?></strong></div>
            <div class="firm__fact firm__fact--wide"><?= icon('mail') ?><small>E-mail</small><strong><a href="mailto:<?= e($c['email']) ?>"><?= e($c['email']) ?></a></strong></div>
        </div>
    </div>
    <?php
}

/** Box na stiahnutie checklistu výmenou za e-mail. */
function render_checklist_box(string $source = 'poradna', string $variant = ''): void
{
    $flash = $_SESSION['cl_flash'] ?? null;
    unset($_SESSION['cl_flash']);
    ?>
    <div class="clbox <?= e($variant) ?> reveal" id="checklist">
        <div class="clbox__visual" aria-hidden="true">
            <div class="clbox__sheet">
                <b>Checklist</b>
                <span>Pred začiatkom stavby</span>
                <i></i><i></i><i></i><i></i>
            </div>
        </div>
        <div class="clbox__body">
            <span class="eyebrow"><?= e(t('global.checklist.eyebrow', 'Zadarmo na stiahnutie')) ?></span>
            <h2><?= e(t('global.checklist.title', 'Checklist: 40 vecí, ktoré treba skontrolovať pred stavbou')) ?></h2>
            <p><?= e(t('global.checklist.text', 'Prehľadný PDF zoznam od pozemku cez povolenia a rozpočet až po odovzdanie. Zadajte e-mail a stiahnete ho hneď.')) ?></p>
            <?php if ($flash): ?><div class="flash <?= $flash['ok'] ? 'flash--ok' : 'flash--err' ?>" role="alert"><?= e($flash['msg']) ?></div><?php endif; ?>
            <form class="clform" method="post" action="checklist.php" novalidate>
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="source" value="<?= e($source) ?>">
                <div class="hp" aria-hidden="true"><label>Web <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                <div class="clform__row">
                    <input type="email" name="email" placeholder="Váš e-mail" required autocomplete="email" aria-label="Váš e-mail">
                    <button class="btn btn--primary" type="submit"><?= e(t('global.checklist.btn', 'Stiahnuť checklist')) ?> <?= icon('arrow') ?></button>
                </div>
                <label class="check">
                    <input type="checkbox" name="consent" value="1" required>
                    <span>Súhlasím so spracovaním e-mailu na zaslanie checklistu a občasné tipy k stavbe. Odhlásiť sa viem kedykoľvek. <a href="ochrana-osobnych-udajov.php" target="_blank" rel="noopener">Ochrana údajov</a></span>
                </label>
            </form>
        </div>
    </div>
    <?php
}

/** Číslo v pásiku štatistík: „10+“ → animované počítadlo s príponou; text bez čísla sa zobrazí ako je. */
function stat_value(string $v): string
{
    $v = trim($v);
    if (preg_match('/^(\d{1,6})(.*)$/u', $v, $m)) {
        return '<strong data-count="' . (int)$m[1] . '"' . ($m[2] !== '' ? ' data-suffix="' . e($m[2]) . '"' : '') . '>' . e($v) . '</strong>';
    }
    return '<strong>' . e($v) . '</strong>';
}

/** Vyberie FAQ podľa poradia; položky, ktoré v zozname už nie sú (klient ich zmazal), preskočí. */
function faq_pick(array $faq, array $indexes): array
{
    $out = [];
    foreach ($indexes as $i) if (isset($faq[$i])) $out[] = $faq[$i];
    return $out ?: array_slice($faq, 0, 4);
}
