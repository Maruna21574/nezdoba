<?php
/** Vykresľovanie jednotlivých stránok administrácie (obsah vnútri šablóny). */

function slot_defs(): array
{
    return [
        'logo' => ['label' => 'Logo', 'default' => 'assets/img/nezdoba-logo.png', 'kind' => 'img', 'opt' => ['maxW' => 900, 'maxH' => 900, 'png' => true, 'prefix' => 'up-slot-'],
            'hint' => 'Hlavička, pätička a ikona v záložke prehliadača. Najlepšie PNG s priehľadným pozadím.'],
        'og-image' => ['label' => 'Obrázok pre zdieľanie', 'default' => 'assets/img/og-image.jpg', 'kind' => 'img', 'opt' => ['cover' => [1200, 630], 'prefix' => 'up-slot-'],
            'hint' => 'Zobrazí sa pri zdieľaní webu na Facebooku, WhatsAppe a pod. Automaticky sa orezá na 1200 × 630 px.'],
        'hero-poster' => ['label' => 'Úvodný obrázok bannera', 'default' => 'assets/img/hero-poster.jpg', 'kind' => 'img', 'opt' => ['maxW' => 1920, 'maxH' => 1200, 'prefix' => 'up-slot-'],
            'hint' => 'Zobrazí sa v hornom banneri, kým sa nenačíta video.'],
        'hero-video' => ['label' => 'Video v hornom banneri', 'default' => 'assets/video/hero-drone.mp4', 'kind' => 'video', 'opt' => [],
            'hint' => 'Video na pozadí úvodnej stránky (MP4, najlepšie do cca 8 MB, bez zvuku).'],
        'portrait-founder' => ['label' => 'Portrét zakladateľa (úvodná stránka)', 'default' => 'assets/img/portrait-founder.jpg', 'kind' => 'img', 'opt' => ['maxW' => 1400, 'maxH' => 1800, 'prefix' => 'up-slot-'], 'hint' => ''],
        'portrait-work' => ['label' => 'Zakladateľ pri práci (stránka O nás)', 'default' => 'assets/img/portrait-work.jpg', 'kind' => 'img', 'opt' => ['maxW' => 1400, 'maxH' => 1800, 'prefix' => 'up-slot-'], 'hint' => ''],
    ];
}

function admin_menu(): array
{
    $groups = [];
    foreach (text_groups() as $g => $_) $groups[$g] = text_group_labels()[$g] ?? ucfirst($g);
    $texts = [];
    foreach ($groups as $g => $label) $texts[] = ['texts', ['g' => $g], $label];
    $lists = [];
    foreach (['gallery', 'gallery_cats', 'videos', 'services', 'steps', 'usps', 'reviews', 'faq', 'quiz', 'b3d', 'articles'] as $n) {
        $lists[] = ['list', ['n' => $n], list_schemas()[$n]['title']];
    }
    return [
        'Prehľad' => [['dashboard', [], 'Nástenka']],
        'Správy od návštevníkov' => [['subscribers', [], 'Odberatelia (newsletter)'], ['inquiries', [], 'Dopyty z formulára']],
        'Texty stránok' => $texts,
        'Zoznamy a galérie' => $lists,
        'Nastavenia' => [['contact', [], 'Kontakt a firma'], ['calc', [], 'Kalkulačka ponuky'], ['mail', [], 'E-maily a odosielanie'], ['media', [], 'Obrázky, videá a súbory'], ['account', [], 'Prihlasovacie údaje']],
    ];
}

function menu_active(string $p, array $q, string $cp, array $cq): bool
{
    if ($p !== $cp) return false;
    foreach ($cq as $k => $v) if (($q[$k] ?? null) !== $v) return false;
    return true;
}

/* ---------------------------- nástenka ---------------------------- */

function page_dashboard(): void
{
    $subs = subs_all();
    $inq = inq_all();
    $week = count(array_filter($subs, fn($s) => strtotime($s['date']) > time() - 7 * 86400));
    $weekInq = count(array_filter($inq, fn($s) => strtotime($s['date']) > time() - 7 * 86400));
    ?>
    <div class="cards">
        <a class="stat-card" href="<?= e(a_url('subscribers')) ?>"><b><?= count($subs) ?></b><span>odberateľov newslettra</span><small><?= $week ?> nových za posledných 7 dní</small></a>
        <a class="stat-card" href="<?= e(a_url('inquiries')) ?>"><b><?= count($inq) ?></b><span>dopytov z formulára</span><small><?= $weekInq ?> nových za posledných 7 dní</small></a>
        <a class="stat-card" href="<?= e(a_url('list', ['n' => 'gallery'])) ?>"><b><?= count($GLOBALS['GALLERY']) ?></b><span>fotiek v galérii</span><small><?= count($GLOBALS['VIDEOS']) ?> videí · <?= count($GLOBALS['ARTICLES']) ?> článkov</small></a>
    </div>

    <div class="grid2">
        <section class="panel">
            <h2>Najnovší odberatelia</h2>
            <?php if (!$subs): ?><p class="muted">Zatiaľ sa nikto neprihlásil. E-maily z formulára „Checklist na stiahnutie“ sa zobrazia tu.</p>
            <?php else: ?>
                <table class="table table--plain"><tbody>
                <?php foreach (array_slice($subs, 0, 6) as $s): ?>
                    <tr><td><?= e($s['email']) ?></td><td class="muted"><?= e(date('j. n. Y H:i', strtotime($s['date']))) ?></td></tr>
                <?php endforeach; ?>
                </tbody></table>
                <p><a class="link" href="<?= e(a_url('subscribers')) ?>">Zobraziť všetkých →</a></p>
            <?php endif; ?>
        </section>
        <section class="panel">
            <h2>Najnovšie dopyty</h2>
            <?php if (!$inq): ?><p class="muted">Zatiaľ neprišiel žiadny dopyt z kontaktného formulára.</p>
            <?php else: ?>
                <table class="table table--plain"><tbody>
                <?php foreach (array_slice($inq, 0, 6) as $q): ?>
                    <tr><td><b><?= e($q['name']) ?></b><br><span class="muted"><?= e($q['email']) ?></span></td><td class="muted"><?= e($q['date']) ?></td></tr>
                <?php endforeach; ?>
                </tbody></table>
                <p><a class="link" href="<?= e(a_url('inquiries')) ?>">Zobraziť všetky →</a></p>
            <?php endif; ?>
        </section>
    </div>

    <section class="panel">
        <h2>Čo tu môžete upravovať</h2>
        <ul class="todo">
            <li><b>Texty stránok</b> – nadpisy, odseky, tlačidlá a texty pre Google na každej podstránke (menu vľavo, „Texty stránok“).</li>
            <li><b>Galéria, videá, služby, recenzie, otázky, články</b> – pridávanie, mazanie, zmena poradia a nahrávanie fotiek (menu „Zoznamy a galérie“).</li>
            <li><b>Kontakt, kalkulačka, logo a obrázky</b> – v časti „Nastavenia“.</li>
            <li><b>Odberatelia a dopyty</b> – všetko, čo návštevníci odoslali cez formuláre, vrátane exportu do Excelu.</li>
        </ul>
        <p><a class="btn btn--ghost" href="<?= e(site_root_url()) ?>" target="_blank" rel="noopener">Otvoriť web v novej karte ↗</a></p>
    </section>

    <?php $warn = admin_health(); if ($warn): ?>
    <section class="panel panel--warn">
        <h2>Upozornenia servera</h2>
        <ul class="todo"><?php foreach ($warn as $w): ?><li><?= e($w) ?></li><?php endforeach; ?></ul>
    </section>
    <?php endif;
}

function admin_health(): array
{
    $w = [];
    if (!is_writable(NZ_ROOT . '/data')) $w[] = 'Priečinok data/ nie je zapisovateľný – zmeny sa nebudú dať ukladať.';
    if (!is_writable(NZ_ROOT . '/' . IMG_DIR)) $w[] = 'Priečinok assets/img/ nie je zapisovateľný – nebude možné nahrávať fotky.';
    if (!is_writable(NZ_ROOT . '/' . VID_DIR)) $w[] = 'Priečinok assets/video/ nie je zapisovateľný – nebude možné nahrávať videá.';
    if (!extension_loaded('gd')) $w[] = 'Chýba rozšírenie PHP „GD“ – nahrávanie fotiek nebude fungovať.';
    if (upload_limit() < 20 * 1048576) $w[] = 'Server povoľuje nahrať súbor len do ' . human_size(upload_limit()) . '. Väčšie videá nahrajte cez FTP alebo požiadajte hosting o zvýšenie limitu (upload_max_filesize a post_max_size).';
    $mc = mail_settings();
    if ($mc['driver'] === 'mail') $w[] = 'E-maily sa posielajú základnou funkciou servera, ktorá často končí v spame. Nastavte spoľahlivé odosielanie cez SMTP: Nastavenia → E-maily a odosielanie.';
    if ($mc['driver'] === 'file') $w[] = 'Odosielanie e-mailov je v testovacom režime – e-maily sa len ukladajú do súboru a nikomu sa neposielajú.';
    $log = NZ_ROOT . '/data/mail-errors.log';
    if (is_file($log) && filemtime($log) > time() - 7 * 86400 && filesize($log) > 0) $w[] = 'Niektoré e-maily sa v posledných dňoch nepodarilo odoslať. Podrobnosti: Nastavenia → E-maily a odosielanie.';
    return $w;
}

/* ---------------------------- odberatelia ---------------------------- */

function page_subscribers(): void
{
    $subs = subs_all();
    ?>
    <p class="lead">E-maily ľudí, ktorí si na webe stiahli checklist a súhlasili so zasielaním tipov. Zoznam si môžete exportovať a použiť v nástroji na rozosielanie newslettra (napr. Ecomail, MailerLite, Mailchimp).</p>
    <?php if (!$subs): ?>
        <div class="empty">Zatiaľ nemáte žiadnych odberateľov.</div>
        <?php return; endif; ?>
    <div class="toolbar">
        <input type="search" class="search" placeholder="Hľadať e-mail…" data-filter-input aria-label="Hľadať e-mail">
        <span class="muted"><b data-filter-count><?= count($subs) ?></b> z <?= count($subs) ?></span>
        <span class="spacer"></span>
        <button type="button" class="btn btn--ghost" data-copy="<?= e(implode(', ', array_column($subs, 'email'))) ?>">Kopírovať všetky e-maily</button>
        <a class="btn btn--primary" href="<?= e(a_url('subscribers', ['export' => 'csv'])) ?>">Stiahnuť CSV (Excel)</a>
    </div>
    <div class="tablewrap"><table class="table" data-filter-table>
        <thead><tr><th>Dátum a čas</th><th>E-mail</th><th>Zdroj</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($subs as $s): ?>
            <tr data-filter-row="<?= e(mb_strtolower($s['email'])) ?>">
                <td class="nowrap"><?= e(date('j. n. Y H:i', strtotime($s['date']))) ?></td>
                <td><a href="mailto:<?= e($s['email']) ?>"><?= e($s['email']) ?></a></td>
                <td><?= e(source_label($s['source'])) ?></td>
                <td class="right">
                    <form method="post" data-confirm="Odstrániť <?= e($s['email']) ?> zo zoznamu?"><?= csrf_field() ?>
                        <input type="hidden" name="action" value="subs_delete"><input type="hidden" name="line" value="<?= (int)$s['i'] ?>"><input type="hidden" name="email" value="<?= e($s['email']) ?>">
                        <button class="ibtn ibtn--del" title="Odstrániť" aria-label="Odstrániť">✕</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <p class="muted small">Tip: ak sa niekto z odberu odhlási (napíše vám e-mail), odstráňte ho tlačidlom ✕.</p>
    <?php
}

/* ---------------------------- dopyty ---------------------------- */

function page_inquiries(): void
{
    $inq = inq_all();
    ?>
    <p class="lead">Dopyty odoslané cez kontaktný formulár a kalkulačku. Rovnaká správa vám príde aj e-mailom na <b><?= e($GLOBALS['CONTACT']['email']) ?></b>.</p>
    <?php if (!$inq): ?><div class="empty">Zatiaľ neprišiel žiadny dopyt.</div><?php return; endif; ?>
    <div class="inqlist">
    <?php foreach ($inq as $q): ?>
        <details class="inq">
            <summary>
                <span class="inq__name"><?= e($q['name'] ?: '(bez mena)') ?></span>
                <span class="inq__meta"><?= e($q['type']) ?><?= $q['place'] ? ' · ' . e($q['place']) : '' ?></span>
                <span class="inq__date muted"><?= e($q['date']) ?></span>
            </summary>
            <div class="inq__body">
                <p class="inq__contact">
                    <?php if ($q['email']): ?><a class="btn btn--small btn--primary" href="mailto:<?= e($q['email']) ?>">Odpovedať e-mailom</a><?php endif; ?>
                    <?php if ($q['phone']): ?><a class="btn btn--small btn--ghost" href="tel:<?= e(preg_replace('/\s+/', '', $q['phone'])) ?>">Zavolať <?= e($q['phone']) ?></a><?php endif; ?>
                </p>
                <pre><?= e($q['text']) ?></pre>
                <form method="post" data-confirm="Naozaj odstrániť tento dopyt?"><?= csrf_field() ?>
                    <input type="hidden" name="action" value="inq_delete"><input type="hidden" name="block" value="<?= (int)$q['i'] ?>"><input type="hidden" name="email" value="<?= e($q['email']) ?>">
                    <button class="btn btn--small btn--danger-ghost">Odstrániť dopyt</button>
                </form>
            </div>
        </details>
    <?php endforeach; ?>
    </div>
    <?php
}

/* ---------------------------- kontakt a firma ---------------------------- */

function page_contact(): void
{
    $c = $GLOBALS['CONTACT'];
    $f = [
        'email' => ['E-mail pre dopyty', 'Na túto adresu chodia správy z formulárov a zobrazuje sa na webe.', 'email'],
        'phone' => ['Telefón', 'Napr. +421 900 000 000. Ak je prázdne, telefón sa na webe nezobrazí.', 'tel'],
        'company' => ['Názov spoločnosti', '', 'text'],
        'ico' => ['IČO', '', 'text'],
        'city' => ['Sídlo (mesto)', '', 'text'],
        'region' => ['Kraj / pôsobnosť (pätička webu)', '', 'text'],
        'street' => ['Ulica a číslo (nepovinné)', 'Ak adresu zverejníte, pomôže to Google mapám a AI asistentom. Nechajte prázdne, ak nechcete adresu zverejniť.', 'text'],
        'zip' => ['PSČ (nepovinné)', '', 'text'],
        'gbp' => ['Odkaz na Google Business Profile / Google Maps', 'Vložte celý odkaz (https://…) na kartu firmy v Google. Posilní dôveryhodnosť firmy vo vyhľadávaní aj v AI odpovediach.', 'url'],
        'facebook' => ['Facebook stránka (odkaz)', '', 'url'],
        'instagram' => ['Instagram (odkaz)', '', 'url'],
        'gsc' => ['Google Search Console – overovací kód', 'Len samotný kód z meta značky „google-site-verification“ (bez značky).', 'text'],
        'bing' => ['Bing Webmaster – overovací kód', 'Kód z meta značky „msvalidate.01“.', 'text'],
    ];
    ?>
    <form method="post" class="listform panel" data-listform><?= csrf_field() ?>
        <input type="hidden" name="action" value="save_contact">
        <div class="fields">
            <?php foreach ($f as $k => [$label, $hint, $type]): ?>
                <label class="field"><span class="field__label"><?= e($label) ?></span>
                    <input type="<?= $type ?>" name="contact[<?= e($k) ?>]" value="<?= e($c[$k] ?? '') ?>" maxlength="160">
                    <?php if ($hint): ?><small class="hint"><?= e($hint) ?></small><?php endif; ?></label>
            <?php endforeach; ?>
        </div>
        <div class="savebar"><button class="btn btn--primary" type="submit">Uložiť zmeny</button></div>
    </form>
    <?php
}

/* ---------------------------- kalkulačka ---------------------------- */

function page_calc(): void
{
    $C = $GLOBALS['CALC'];
    ?>
    <p class="lead">Nastavenia online kalkulačky v Cenníku. Výpočet: <b>základ × koeficient typu projektu + príplatok za plochu + doplnkové služby</b>, to celé × koeficient termínu. Výsledok sa zobrazí ako rozpätie „od – do“.</p>
    <form method="post" class="listform panel" data-listform><?= csrf_field() ?>
        <input type="hidden" name="action" value="save_calc_basic">
        <h2>Základné ceny</h2>
        <div class="fields">
            <label class="field"><span class="field__label">Základná cena služby (€)</span><input type="number" name="base" min="0" max="100000" step="10" value="<?= (int)$C['base'] ?>"><small class="hint">Najnižšia cena, ktorú kalkulačka zobrazí (od).</small></label>
            <label class="field"><span class="field__label">Rozptyl odhadu (±&nbsp;%)</span><input type="number" name="spread" min="0" max="90" step="1" value="<?= (int)round($C['spread'] * 100) ?>"><small class="hint">25 = odhad „od – do“ sa líši o ±25 % od vypočítanej ceny.</small></label>
            <label class="field"><span class="field__label">Príplatok za každých 10 m² nad 100 m² (€)</span><input type="number" name="perTenM2" min="0" max="10000" step="1" value="<?= (int)$C['perTenM2'] ?>"></label>
        </div>
        <div class="savebar"><button class="btn btn--primary" type="submit">Uložiť základné ceny</button></div>
    </form>
    <?php foreach (['calc_types', 'calc_services', 'calc_urgency'] as $n): ?>
        <section class="panel"><h2><?= e(list_schemas()[$n]['title']) ?></h2><?= render_list_editor($n, $GLOBALS['posted_items'][$n] ?? null) ?></section>
    <?php endforeach;
}

/* ---------------------------- médiá a súbory ---------------------------- */

function page_media(): void
{
    $slots = slot_defs();
    $store = store_all()['slots'] ?? [];
    ?>
    <h2 class="h2">Obrázky a súbory webu</h2>
    <p class="lead">Pevné obrázky webu – logo, banner, portréty. Nahraním nového súboru ho na webe vymeníte; „Vrátiť pôvodný“ obnoví pôvodný obrázok.</p>
    <div class="slots">
    <?php foreach ($slots as $id => $s):
        $cur = $store[$id] ?? $s['default'];
        $custom = isset($store[$id]);
        ?>
        <form method="post" enctype="multipart/form-data" class="slot panel"><?= csrf_field() ?>
            <input type="hidden" name="action" value="slot_upload"><input type="hidden" name="slot" value="<?= e($id) ?>">
            <div class="slot__preview">
                <?php if ($s['kind'] === 'video'): ?><video src="../<?= e($cur) ?>#t=0.5" muted preload="metadata" playsinline></video>
                <?php else: ?><img src="../<?= e($cur) ?>?v=<?= (int)@filemtime(path_in($cur)) ?>" alt=""><?php endif; ?>
            </div>
            <div class="slot__body">
                <h3><?= e($s['label']) ?><?= $custom ? ' <span class="badge">vlastný</span>' : '' ?></h3>
                <?php if ($s['hint']): ?><p class="muted small"><?= e($s['hint']) ?></p><?php endif; ?>
                <div class="slot__ctl">
                    <span class="filebtn"><span class="btn btn--small btn--ghost">Vybrať súbor…</span><input type="file" name="file" accept="<?= $s['kind'] === 'video' ? 'video/mp4' : 'image/jpeg,image/png,image/webp' ?>" data-imgfile required></span>
                    <small class="imgpick__name" data-imgname></small>
                    <button class="btn btn--small btn--primary" type="submit">Nahrať</button>
                    <?php if ($custom): ?><button class="btn btn--small btn--danger-ghost" name="action" value="slot_reset" formnovalidate data-confirm="Vrátiť pôvodný súbor?">Vrátiť pôvodný</button><?php endif; ?>
                </div>
            </div>
        </form>
    <?php endforeach;
    $pdfCustom = is_file(NZ_ROOT . '/data/checklist-custom.pdf');
    ?>
        <form method="post" enctype="multipart/form-data" class="slot panel"><?= csrf_field() ?>
            <input type="hidden" name="action" value="pdf_upload">
            <div class="slot__preview slot__preview--pdf">PDF</div>
            <div class="slot__body">
                <h3>Checklist na stiahnutie (PDF)<?= $pdfCustom ? ' <span class="badge">vlastný</span>' : '' ?></h3>
                <p class="muted small">Súbor, ktorý dostanú návštevníci po zadaní e-mailu v Poradni. <a href="<?= e(a_url('media', ['pdf' => 1])) ?>" target="_blank" rel="noopener">Zobraziť aktuálny súbor</a></p>
                <div class="slot__ctl">
                    <span class="filebtn"><span class="btn btn--small btn--ghost">Vybrať PDF…</span><input type="file" name="file" accept="application/pdf" data-imgfile required></span>
                    <small class="imgpick__name" data-imgname></small>
                    <button class="btn btn--small btn--primary" type="submit">Nahrať</button>
                    <?php if ($pdfCustom): ?><button class="btn btn--small btn--danger-ghost" name="action" value="pdf_reset" formnovalidate data-confirm="Vrátiť pôvodné PDF?">Vrátiť pôvodný</button><?php endif; ?>
                </div>
            </div>
        </form>
    </div>

    <h2 class="h2">Knižnica fotiek</h2>
    <p class="lead">Všetky fotky, ktoré môžete použiť v galérii, službách a článkoch. Nové fotky pridáte aj priamo pri danej položke. Zmazať sa dajú len fotky, ktoré ste nahrali vy a nikde sa nepoužívajú.</p>
    <form method="post" enctype="multipart/form-data" class="toolbar"><?= csrf_field() ?>
        <input type="hidden" name="action" value="media_upload">
        <span class="filebtn"><span class="btn btn--ghost">Vybrať fotky…</span><input type="file" name="files[]" multiple accept="image/jpeg,image/png,image/webp" data-imgfile required></span>
        <small class="imgpick__name" data-imgname></small>
        <button class="btn btn--primary" type="submit">Nahrať do knižnice</button>
        <span class="muted small">JPG, PNG alebo WebP. Veľké fotky sa automaticky zmenšia.</span>
    </form>
    <div class="mgrid">
    <?php foreach (media_pickable_images() as $f):
        $own = str_starts_with($f, 'up-');
        $used = media_in_use($f);
        ?>
        <figure class="mitem">
            <img src="../<?= e(IMG_DIR . '/' . $f) ?>" alt="" loading="lazy">
            <figcaption>
                <span class="mname" title="<?= e($f) ?>"><?= e($f) ?></span>
                <span class="muted small"><?= $used ? 'použitá na webe' : 'nepoužitá' ?></span>
                <?php if ($own && !$used): ?>
                    <form method="post" data-confirm="Zmazať túto fotku natrvalo?"><?= csrf_field() ?><input type="hidden" name="action" value="media_delete"><input type="hidden" name="file" value="<?= e($f) ?>"><button class="ibtn ibtn--del" title="Zmazať" aria-label="Zmazať">✕</button></form>
                <?php endif; ?>
            </figcaption>
        </figure>
    <?php endforeach; ?>
    </div>

    <h2 class="h2">Videá na serveri</h2>
    <div class="tablewrap"><table class="table"><thead><tr><th>Súbor</th><th>Veľkosť</th><th>Použitie</th><th></th></tr></thead><tbody>
    <?php foreach (media_videos() as $v):
        $used = media_in_use($v) || ($store['hero-video'] ?? '') === VID_DIR . '/' . $v;
        $own = str_starts_with($v, 'up-'); ?>
        <tr><td><?= e($v) ?></td><td class="nowrap"><?= e(human_size((int)filesize(path_in(VID_DIR . '/' . $v)))) ?></td><td><?= $used ? 'použité na webe' : '<span class="muted">nepoužité</span>' ?></td>
            <td class="right"><?php if ($own && !$used): ?><form method="post" data-confirm="Zmazať toto video natrvalo?"><?= csrf_field() ?><input type="hidden" name="action" value="video_delete"><input type="hidden" name="file" value="<?= e($v) ?>"><button class="ibtn ibtn--del" aria-label="Zmazať">✕</button></form><?php endif; ?></td></tr>
    <?php endforeach; ?>
    </tbody></table></div>
    <?php
}

/* ---------------------------- účet ---------------------------- */

function page_account(): void
{
    $c = admin_creds();
    ?>
    <form method="post" class="listform panel narrow" data-listform><?= csrf_field() ?>
        <input type="hidden" name="action" value="change_password">
        <h2>Zmena prihlasovacích údajov</h2>
        <div class="fields fields--one">
            <label class="field"><span class="field__label">Prihlasovacie meno</span><input type="text" name="user" value="<?= e($c['user'] ?? '') ?>" required maxlength="60" autocomplete="username"></label>
            <label class="field"><span class="field__label">Súčasné heslo</span><input type="password" name="current" required autocomplete="current-password"></label>
            <label class="field"><span class="field__label">Nové heslo</span><input type="password" name="new" minlength="10" required autocomplete="new-password"><small class="hint">Aspoň 10 znakov. Odporúčame dlhšie heslo, ktoré sa nedá ľahko uhádnuť (nie názov firmy a rok).</small></label>
            <label class="field"><span class="field__label">Nové heslo znova</span><input type="password" name="new2" minlength="10" required autocomplete="new-password"></label>
        </div>
        <div class="savebar"><button class="btn btn--primary" type="submit">Zmeniť údaje</button></div>
    </form>
    <?php
}

/* ---------------------------- e-maily ---------------------------- */

function page_mail(): void
{
    $c = mail_settings();
    $log = NZ_ROOT . '/data/mail-errors.log';
    $errs = is_file($log) ? array_slice(file($log, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [], -8) : [];
    ?>
    <p class="lead">Z webu odchádzajú tri druhy e-mailov: <b>vám</b> (nový dopyt, nový odberateľ) a <b>zákazníkovi</b> (potvrdenie dopytu, e-mail s checklistom a odkazom na odhlásenie). Texty všetkých e-mailov upravíte v <a href="<?= e(a_url('texts', ['g' => 'mail'])) ?>">Texty stránok → E-maily</a>.</p>

    <section class="panel">
        <h2>Náhľad e-mailov</h2>
        <div class="previews">
            <?php foreach (['reply' => 'Potvrdenie zákazníkovi', 'checklist' => 'Checklist pre odberateľa', 'owner' => 'Nový dopyt (pre vás)', 'owner_sub' => 'Nový odberateľ (pre vás)'] as $k => $l): ?>
                <details class="prev"><summary><?= e($l) ?></summary><iframe src="<?= e(a_url('mail', ['preview' => $k])) ?>" title="<?= e($l) ?>" loading="lazy"></iframe></details>
            <?php endforeach; ?>
        </div>
    </section>

    <form method="post" class="listform panel" data-listform><?= csrf_field() ?>
        <input type="hidden" name="action" value="save_mail">
        <h2>Odosielanie</h2>
        <div class="fields">
            <label class="field field--wide"><span class="field__label">Spôsob odosielania</span>
                <select name="driver">
                    <option value="smtp"<?= $c['driver'] === 'smtp' ? ' selected' : '' ?>>SMTP – odporúčané (spoľahlivé doručenie)</option>
                    <option value="mail"<?= $c['driver'] === 'mail' ? ' selected' : '' ?>>Základná funkcia servera mail() – často končí v spame</option>
                    <option value="file"<?= $c['driver'] === 'file' ? ' selected' : '' ?>>Len uložiť do súboru – iba na testovanie</option>
                </select></label>
            <label class="field"><span class="field__label">E-mail odosielateľa</span><input type="email" name="from_email" value="<?= e($c['from_email']) ?>" placeholder="info@<?= e(mail_host()) ?>"><small class="hint">Musí byť na vašej doméne (napr. info@<?= e(mail_host()) ?>) a pri SMTP zhodný so schránkou.</small></label>
            <label class="field"><span class="field__label">Meno odosielateľa</span><input type="text" name="from_name" value="<?= e($c['from_name']) ?>"></label>
            <label class="field"><span class="field__label">SMTP server</span><input type="text" name="smtp_host" value="<?= e($c['smtp_host']) ?>" placeholder="napr. smtp.vasdomena.sk"></label>
            <label class="field"><span class="field__label">Port</span><input type="number" name="smtp_port" value="<?= (int)$c['smtp_port'] ?>" min="1" max="65535"><small class="hint">587 (STARTTLS) alebo 465 (SSL).</small></label>
            <label class="field"><span class="field__label">Šifrovanie</span>
                <select name="smtp_secure">
                    <option value="tls"<?= $c['smtp_secure'] === 'tls' ? ' selected' : '' ?>>STARTTLS (port 587)</option>
                    <option value="ssl"<?= $c['smtp_secure'] === 'ssl' ? ' selected' : '' ?>>SSL/TLS (port 465)</option>
                    <option value="none"<?= $c['smtp_secure'] === 'none' ? ' selected' : '' ?>>Bez šifrovania (nedoporúčané)</option>
                </select></label>
            <label class="field"><span class="field__label">Prihlasovacie meno k SMTP</span><input type="text" name="smtp_user" value="<?= e($c['smtp_user']) ?>" autocomplete="off"></label>
            <label class="field"><span class="field__label">Heslo k SMTP</span><input type="password" name="smtp_pass" value="" autocomplete="new-password" placeholder="<?= $c['smtp_pass'] !== '' ? '•••••••• (uložené – nechajte prázdne, ak sa nemení)' : '' ?>"></label>
            <label class="field field--check field--wide"><input type="hidden" name="customer_mails" value="0"><input type="checkbox" name="customer_mails" value="1"<?= $c['customer_mails'] ? ' checked' : '' ?>><span>Posielať zákazníkom automatické potvrdenie dopytu</span></label>
        </div>
        <p class="hint">Údaje k SMTP (server, meno, heslo) vám dá poskytovateľ hostingu alebo e-mailu. Aby e-maily nekončili v spame, musí mať doména nastavené záznamy SPF a DKIM – to vie zariadiť hosting.</p>
        <div class="savebar"><button class="btn btn--primary" type="submit">Uložiť nastavenia</button></div>
    </form>

    <form method="post" class="panel"><?= csrf_field() ?>
        <input type="hidden" name="action" value="test_mail">
        <h2>Skúšobný e-mail</h2>
        <div class="toolbar">
            <input type="email" name="to" class="search" value="<?= e($GLOBALS['CONTACT']['email']) ?>" required aria-label="Príjemca">
            <button class="btn btn--primary" type="submit">Odoslať skúšobný e-mail</button>
        </div>
        <p class="muted small">Najprv uložte nastavenia vyššie. Ak e-mail nepríde, skontrolujte spam a záznam chýb nižšie.</p>
    </form>

    <?php if ($errs): ?>
    <section class="panel panel--warn">
        <h2>Posledné chyby odosielania</h2>
        <pre class="errlog"><?= e(implode("\n", $errs)) ?></pre>
        <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="clear_mail_log"><button class="btn btn--small btn--ghost">Vymazať záznam</button></form>
    </section>
    <?php endif;
}