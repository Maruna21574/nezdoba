<?php
/**
 * Editor zoznamov riadený schémou: galéria, služby, FAQ, recenzie, články, položky kalkulačky…
 * Schéma určuje polia každej položky; rovnaký kód vykresľuje formulár aj ukladá odoslané dáta.
 */

function icon_choices(): array
{
    return ['user' => 'Osoba', 'clock' => 'Hodiny', 'wallet' => 'Peňaženka', 'eye' => 'Oko', 'check' => 'Odškrtnutie', 'star' => 'Hviezda', 'pin' => 'Mapa / miesto', 'phone' => 'Telefón', 'mail' => 'E-mail'];
}

function gallery_cat_options(): array
{
    $c = $GLOBALS['GALLERY_CATS'] ?? [];
    unset($c['all']);
    return $c;
}

function list_schemas(): array
{
    static $S = null;
    if ($S !== null) return $S;
    $S = [
        'gallery' => [
            'title' => 'Galéria realizácií', 'item' => 'fotku', 'label' => 'title', 'thumb' => 'img', 'var' => 'GALLERY', 'min' => 0,
            'desc' => 'Fotky v sekcii Realizácie. Na úvodnej stránke sa zobrazí prvých 6 – poradie meníte šípkami.',
            'fields' => [
                'img'   => ['type' => 'image', 'label' => 'Fotka', 'req' => true],
                'title' => ['type' => 'text', 'label' => 'Názov', 'req' => true, 'max' => 120],
                'text'  => ['type' => 'textarea', 'label' => 'Krátky popis', 'rows' => 2, 'max' => 300],
                'cat'   => ['type' => 'select', 'label' => 'Kategória', 'options' => 'gallery_cat_options'],
                'alt'   => ['type' => 'text', 'label' => 'Popis obrázka (alt) – pre Google a čítačky obrazovky', 'max' => 200],
            ],
            'new' => ['img' => '', 'title' => '', 'text' => '', 'cat' => '', 'alt' => ''],
        ],
        'gallery_cats' => [
            'title' => 'Kategórie galérie', 'item' => 'kategóriu', 'label' => 'label', 'var' => 'GALLERY_CATS', 'assoc' => true, 'scalar' => 'label',
            'reserved' => ['all'], 'fixed_first' => ['all' => 'Všetko'], 'compact' => true,
            'desc' => 'Tlačidlá na filtrovanie fotiek v Realizáciách (tlačidlo „Všetko“ je vždy prvé). Kategóriu, ktorá je pri nejakej fotke použitá, nemažte – fotku najprv presuňte do inej.',
            'fields' => ['label' => ['type' => 'text', 'label' => 'Názov kategórie', 'req' => true, 'max' => 60]],
            'new' => ['label' => ''],
        ],
        'videos' => [
            'title' => 'Videá', 'item' => 'video', 'label' => 'title', 'var' => 'VIDEOS',
            'desc' => 'Videá v sekcii „Realizácia v pohybe“. Nahrajte MP4 (najlepšie do cca 30 MB, aby sa na webe rýchlo načítalo).',
            'fields' => [
                'src'    => ['type' => 'video', 'label' => 'Video (MP4)', 'req' => true],
                'poster' => ['type' => 'poster', 'label' => 'Náhľadový obrázok (zobrazí sa pred spustením)'],
                'ratio'  => ['type' => 'select', 'label' => 'Orientácia videa', 'options' => ['1.78' => 'Na šírku (16:9)', '0.56' => 'Na výšku (9:16, mobil)']],
                'title'  => ['type' => 'text', 'label' => 'Názov', 'req' => true, 'max' => 120],
                'tag'    => ['type' => 'text', 'label' => 'Štítok (napr. Hrubá stavba)', 'max' => 40],
            ],
            'new' => ['src' => '', 'poster' => '', 'ratio' => 1.78, 'title' => '', 'tag' => ''],
        ],
        'services' => [
            'title' => 'Služby', 'item' => 'službu', 'label' => 'title', 'thumb' => 'img', 'var' => 'SERVICES', 'min' => 1,
            'desc' => 'Karty služieb na úvodnej stránke a podstránka Služby.',
            'fields' => [
                'n'     => ['type' => 'autonum'],
                'slug'  => ['type' => 'slug', 'from' => 'title'],
                'title' => ['type' => 'text', 'label' => 'Názov služby', 'req' => true, 'max' => 60],
                'reach' => ['type' => 'text', 'label' => 'Dosah (napr. Žilinský kraj)', 'max' => 80],
                'lead'  => ['type' => 'text', 'label' => 'Podnadpis', 'req' => true, 'max' => 140],
                'text'  => ['type' => 'textarea', 'label' => 'Úvodný text', 'rows' => 3, 'max' => 600],
                'items' => ['type' => 'lines', 'label' => 'Čo služba zahŕňa', 'hint' => 'Každá položka na nový riadok', 'rows' => 6],
                'img'   => ['type' => 'image', 'label' => 'Fotka'],
            ],
            'new' => ['n' => '', 'slug' => '', 'title' => '', 'reach' => '', 'lead' => '', 'text' => '', 'items' => [], 'img' => ''],
        ],
        'steps' => [
            'title' => 'Postup spolupráce', 'item' => 'krok', 'label' => 'title', 'thumb' => 'img', 'var' => 'STEPS', 'min' => 1,
            'desc' => 'Interaktívne záložky „Ako pracujeme“ (Plán → Koordinácia → Realizácia → Kontrola).',
            'fields' => [
                'n'      => ['type' => 'autonum'],
                'title'  => ['type' => 'text', 'label' => 'Názov kroku', 'req' => true, 'max' => 40],
                'tag'    => ['type' => 'text', 'label' => 'Štítok (napr. Príprava)', 'max' => 40],
                'img'    => ['type' => 'image', 'label' => 'Fotka'],
                'text'   => ['type' => 'textarea', 'label' => 'Popis', 'rows' => 3, 'max' => 500],
                'points' => ['type' => 'lines', 'label' => 'Body kroku', 'hint' => 'Každý bod na nový riadok', 'rows' => 4],
            ],
            'new' => ['n' => '', 'title' => '', 'tag' => '', 'img' => '', 'text' => '', 'points' => []],
        ],
        'usps' => [
            'title' => 'Výhody (dlaždice)', 'item' => 'výhodu', 'label' => 'title', 'var' => 'USPS', 'min' => 1,
            'desc' => 'Dlaždice „Jeden zodpovedný partner“, „Harmonogram, ktorý platí“… na úvodnej stránke a v O nás.',
            'fields' => [
                'icon'  => ['type' => 'select', 'label' => 'Ikona', 'options' => 'icon_choices'],
                'title' => ['type' => 'text', 'label' => 'Nadpis', 'req' => true, 'max' => 60],
                'text'  => ['type' => 'textarea', 'label' => 'Text', 'rows' => 2, 'max' => 240],
            ],
            'new' => ['icon' => 'check', 'title' => '', 'text' => ''],
        ],
        'reviews' => [
            'title' => 'Recenzie klientov', 'item' => 'recenziu', 'label' => 'name', 'var' => 'REVIEWS',
            'desc' => 'Ukážkové recenzie nahraďte skutočnými a pri nich vypnite „Ukážkový text“ – inak sa na webe pri recenzii zobrazuje štítok „ukážkový text“.',
            'fields' => [
                'name'    => ['type' => 'text', 'label' => 'Meno klienta', 'req' => true, 'max' => 80],
                'project' => ['type' => 'text', 'label' => 'Projekt (napr. Rodinný dom, Žilinský kraj)', 'max' => 100],
                'stars'   => ['type' => 'number', 'label' => 'Hviezdičky (1–5)', 'min' => 1, 'max' => 5, 'step' => 1, 'def' => 5],
                'demo'    => ['type' => 'bool', 'label' => 'Ukážkový text (zobrazí štítok „ukážkový text“)'],
                'text'    => ['type' => 'textarea', 'label' => 'Recenzia', 'rows' => 4, 'req' => true, 'max' => 800],
            ],
            'new' => ['name' => '', 'project' => '', 'stars' => 5, 'demo' => false, 'text' => ''],
        ],
        'faq' => [
            'title' => 'Časté otázky (FAQ)', 'item' => 'otázku', 'label' => 'q', 'var' => 'FAQ',
            'desc' => 'Na úvodnej stránke sa zobrazia prvé 4 otázky, v Cenníku výber podľa poradia (4., 3., 6. a 2. otázka).',
            'fields' => [
                'q' => ['type' => 'text', 'label' => 'Otázka', 'req' => true, 'max' => 200],
                'a' => ['type' => 'textarea', 'label' => 'Odpoveď', 'rows' => 4, 'req' => true, 'max' => 1200],
            ],
            'new' => ['q' => '', 'a' => ''],
        ],
        'quiz' => [
            'title' => 'Test pripravenosti na stavbu', 'item' => 'otázku', 'label' => 'q', 'var' => 'QUIZ', 'min' => 1,
            'desc' => 'Otázky s odpoveďou Áno / Zatiaľ nie. Tip sa zobrazí vo výsledku, ak návštevník odpovie „Zatiaľ nie“.',
            'fields' => [
                'q'   => ['type' => 'text', 'label' => 'Otázka', 'req' => true, 'max' => 200],
                'tip' => ['type' => 'textarea', 'label' => 'Tip pri odpovedi „Zatiaľ nie“', 'rows' => 2, 'max' => 300],
            ],
            'new' => ['q' => '', 'tip' => ''],
        ],
        'b3d' => [
            'title' => '3D stavba – fázy', 'item' => 'fázu', 'label' => 't', 'var' => 'B3D', 'fixed' => true,
            'desc' => 'Texty piatich fáz animovanej 3D stavby na úvodnej stránke. Počet fáz sa meniť nedá (zodpovedá 3D scéne).',
            'fields' => [
                't' => ['type' => 'text', 'label' => 'Názov fázy', 'req' => true, 'max' => 40],
                'x' => ['type' => 'textarea', 'label' => 'Popis', 'rows' => 2, 'req' => true, 'max' => 300],
            ],
            'new' => ['t' => '', 'x' => ''],
        ],
        'articles' => [
            'title' => 'Články v Poradni', 'item' => 'článok', 'label' => 'title', 'thumb' => 'img', 'var' => 'ARTICLES',
            'desc' => 'Články sa na webe zobrazujú v poradí, v akom sú tu – hore je najčerstvejší. Adresa článku sa po vytvorení už nemení.',
            'fields' => [
                'slug'    => ['type' => 'slug', 'from' => 'title'],
                'title'   => ['type' => 'text', 'label' => 'Nadpis', 'req' => true, 'max' => 160],
                'tag'     => ['type' => 'text', 'label' => 'Štítok (napr. Príprava, Rozpočet)', 'max' => 40],
                'date'    => ['type' => 'date', 'label' => 'Dátum', 'req' => true],
                'read'    => ['type' => 'number', 'label' => 'Čítanie (min)', 'min' => 1, 'max' => 90, 'step' => 1, 'def' => 5],
                'img'     => ['type' => 'image', 'label' => 'Titulná fotka', 'req' => true],
                'excerpt' => ['type' => 'textarea', 'label' => 'Krátky úvod (zobrazí sa v zozname a vo Google)', 'rows' => 3, 'req' => true, 'max' => 400],
                'body'    => ['type' => 'html', 'label' => 'Text článku', 'req' => true],
            ],
            'new' => ['slug' => '', 'title' => '', 'tag' => '', 'date' => date('Y-m-d'), 'read' => 5, 'img' => '', 'excerpt' => '', 'body' => ''],
        ],
        // kalkulačka (ukladá sa do sekcie „calc“)
        'calc_types' => [
            'title' => 'Typy projektu', 'item' => 'typ', 'label' => 'label', 'target' => 'calc', 'calc_key' => 'types', 'assoc' => true, 'min' => 1, 'compact' => true,
            'fields' => [
                'label'  => ['type' => 'text', 'label' => 'Názov', 'req' => true, 'max' => 80],
                'factor' => ['type' => 'number', 'label' => 'Koeficient ceny', 'min' => 0.1, 'max' => 5, 'step' => 0.05, 'float' => true, 'def' => 1, 'hint' => '1 = základ, 0,8 = o 20 % lacnejšie'],
            ],
            'new' => ['label' => '', 'factor' => 1],
        ],
        'calc_services' => [
            'title' => 'Doplnkové služby', 'item' => 'službu', 'label' => 'label', 'target' => 'calc', 'calc_key' => 'services', 'assoc' => true, 'compact' => true,
            'fields' => [
                'label' => ['type' => 'text', 'label' => 'Názov', 'req' => true, 'max' => 100],
                'price' => ['type' => 'number', 'label' => 'Príplatok (€)', 'min' => 0, 'max' => 100000, 'step' => 10, 'def' => 0],
            ],
            'new' => ['label' => '', 'price' => 0],
        ],
        'calc_urgency' => [
            'title' => 'Termín začiatku', 'item' => 'možnosť', 'label' => 'label', 'target' => 'calc', 'calc_key' => 'urgency', 'assoc' => true, 'min' => 1, 'compact' => true,
            'fields' => [
                'label'  => ['type' => 'text', 'label' => 'Názov', 'req' => true, 'max' => 100],
                'factor' => ['type' => 'number', 'label' => 'Koeficient ceny', 'min' => 0.1, 'max' => 5, 'step' => 0.05, 'float' => true, 'def' => 1, 'hint' => '1,15 = príplatok 15 %'],
            ],
            'new' => ['label' => '', 'factor' => 1],
        ],
    ];
    return $S;
}

/** Aktuálne (platné) položky zoznamu ako číslované pole. */
function list_current(string $name): array
{
    $sc = list_schemas()[$name];
    if (($sc['target'] ?? '') === 'calc') {
        $src = $GLOBALS['CALC'][$sc['calc_key']] ?? [];
    } else {
        $src = $GLOBALS[$sc['var']] ?? [];
    }
    if (!empty($sc['assoc'])) {
        $out = [];
        foreach ($src as $k => $v) {
            if (isset($sc['fixed_first'][$k])) continue;
            $item = is_array($v) ? $v : [$sc['scalar'] => $v];
            $out[] = ['_key' => (string)$k] + $item;
        }
        return $out;
    }
    return array_values($src);
}

function list_is_customised(string $name): bool
{
    $sc = list_schemas()[$name];
    $all = store_all();
    return ($sc['target'] ?? '') === 'calc' ? isset($all['calc'][$sc['calc_key']]) : isset($all['lists'][$name]);
}

/* ======================= vykresľovanie ======================= */

function field_options(array $fd): array
{
    $o = $fd['options'] ?? [];
    return is_string($o) ? $o() : $o;
}

function render_field(string $base, string $fk, array $fd, $val, array $sc): string
{
    $name = $base . '[' . $fk . ']';
    $type = $fd['type'];
    $label = $fd['label'] ?? '';
    $hint = !empty($fd['hint']) ? '<small class="hint">' . e($fd['hint']) . '</small>' : '';
    $req = !empty($fd['req']) ? ' <abbr title="povinné">*</abbr>' : '';
    $wide = in_array($type, ['textarea', 'lines', 'html', 'image', 'video', 'poster'], true) ? ' field--wide' : '';
    $lab = fn(string $inner) => '<label class="field' . $wide . '"><span class="field__label">' . e($label) . $req . '</span>' . $inner . $hint . '</label>';

    switch ($type) {
        case 'autonum':
            return '';
        case 'slug':
            return '<input type="hidden" name="' . e($name) . '" value="' . e((string)$val) . '">';
        case 'text':
            $isLabel = ($sc['label'] ?? '') === $fk ? ' data-live-title' : '';
            return $lab('<input type="text" name="' . e($name) . '" value="' . e((string)$val) . '" maxlength="' . (int)($fd['max'] ?? 300) . '"' . (!empty($fd['req']) ? ' required' : '') . $isLabel . '>');
        case 'date':
            return $lab('<input type="date" name="' . e($name) . '" value="' . e((string)$val) . '"' . (!empty($fd['req']) ? ' required' : '') . '>');
        case 'textarea':
            return $lab('<textarea name="' . e($name) . '" rows="' . (int)($fd['rows'] ?? 3) . '" maxlength="' . (int)($fd['max'] ?? 2000) . '"' . (!empty($fd['req']) ? ' required' : '') . '>' . e((string)$val) . '</textarea>');
        case 'lines':
            $v = is_array($val) ? implode("\n", $val) : (string)$val;
            return $lab('<textarea name="' . e($name) . '" rows="' . (int)($fd['rows'] ?? 4) . '">' . e($v) . '</textarea>');
        case 'number':
            $v = $val === '' || $val === null ? ($fd['def'] ?? '') : $val;
            return $lab('<input type="number" name="' . e($name) . '" value="' . e((string)$v) . '" min="' . e((string)$fd['min']) . '" max="' . e((string)$fd['max']) . '" step="' . e((string)$fd['step']) . '">');
        case 'bool':
            return '<label class="field field--check"><input type="hidden" name="' . e($name) . '" value="0"><input type="checkbox" name="' . e($name) . '" value="1"' . ($val ? ' checked' : '') . '><span>' . e($label) . '</span></label>';
        case 'select':
            $opts = field_options($fd);
            $h = '';
            foreach ($opts as $ov => $ol) $h .= '<option value="' . e((string)$ov) . '"' . ((string)$val === (string)$ov ? ' selected' : '') . '>' . e($ol) . '</option>';
            return $lab('<select name="' . e($name) . '">' . $h . '</select>');
        case 'html':
            return $lab(html_editor($name, (string)$val));
        case 'image':
            return '<div class="field field--wide"><span class="field__label">' . e($label) . $req . '</span>' . image_picker($name, (string)$val, 'img') . '</div>';
        case 'poster':
            return '<div class="field field--wide"><span class="field__label">' . e($label) . '</span>' . image_picker($name, (string)$val, 'poster') . '</div>';
        case 'video':
            return '<div class="field field--wide"><span class="field__label">' . e($label) . $req . '</span>' . video_picker($name, (string)$val) . '</div>';
    }
    return '';
}

/** Výber obrázka: náhľad + zoznam existujúcich + nahratie nového. $kind: img (assets/img) | poster (assets/video). */
function image_picker(string $name, string $val, string $kind = 'img', bool $allowEmpty = true): string
{
    $dir = $kind === 'poster' ? VID_DIR : IMG_DIR;
    $list = $kind === 'poster' ? media_posters() : media_pickable_images();
    if ($val !== '' && !in_array($val, $list, true) && media_exists($dir, $val)) array_unshift($list, $val);
    $opts = ($allowEmpty ? '<option value="">– bez obrázka –</option>' : '');
    foreach ($list as $f) $opts .= '<option value="' . e($f) . '"' . ($f === $val ? ' selected' : '') . '>' . e($f) . '</option>';
    $upName = preg_replace('/\]$/', '__up]', $name);
    return '<div class="imgpick" data-imgpick data-base="../' . e($dir) . '/">'
        . '<span class="imgpick__thumb">' . ($val !== '' ? '<img src="../' . e($dir . '/' . $val) . '" alt="">' : '<img alt="" hidden>') . '<i>Bez obrázka</i></span>'
        . '<span class="imgpick__ctl">'
        . '<select name="' . e($name) . '" data-imgselect>' . $opts . '</select>'
        . '<span class="filebtn"><span class="btn btn--small btn--ghost">Nahrať nový obrázok…</span><input type="file" name="' . e($upName) . '" accept="image/jpeg,image/png,image/webp" data-imgfile></span>'
        . '<small class="imgpick__name" data-imgname></small>'
        . '</span></div>';
}

function video_picker(string $name, string $val): string
{
    $list = media_videos();
    if ($val !== '' && !in_array($val, $list, true) && media_exists(VID_DIR, $val)) array_unshift($list, $val);
    $opts = '<option value="">– vyberte video –</option>';
    foreach ($list as $f) $opts .= '<option value="' . e($f) . '"' . ($f === $val ? ' selected' : '') . '>' . e($f) . '</option>';
    $upName = preg_replace('/\]$/', '__up]', $name);
    return '<div class="vidpick"><select name="' . e($name) . '">' . $opts . '</select>'
        . '<span class="filebtn"><span class="btn btn--small btn--ghost">Nahrať nové video…</span><input type="file" name="' . e($upName) . '" accept="video/mp4" data-imgfile></span>'
        . '<small class="imgpick__name" data-imgname></small>'
        . '<small class="hint">Maximálna veľkosť súboru na tomto serveri: ' . e(human_size(upload_limit())) . '.</small></div>';
}

function html_editor(string $name, string $val): string
{
    $btn = fn(string $cmd, string $label, string $title) => '<button type="button" class="tb" data-cmd="' . $cmd . '" title="' . e($title) . '">' . $label . '</button>';
    return '<div class="htmled" data-htmled><div class="htmled__bar">'
        . $btn('h2', 'Nadpis', 'Nadpis sekcie') . $btn('h3', 'Podnadpis', 'Menší nadpis')
        . $btn('strong', '<b>B</b>', 'Tučné') . $btn('em', '<i>I</i>', 'Kurzíva')
        . $btn('ul', '• Zoznam', 'Odrážkový zoznam') . $btn('ol', '1. Zoznam', 'Číslovaný zoznam')
        . $btn('a', 'Odkaz', 'Vložiť odkaz') . $btn('tip', 'Tip box', 'Zvýraznený rámček s tipom')
        . '</div><textarea name="' . e($name) . '" rows="18" spellcheck="true">' . e($val) . '</textarea>'
        . '<small class="hint">Odseky píšte ako <code>&lt;p&gt;…&lt;/p&gt;</code>; tlačidlá hore označený text obalia správnymi značkami. Povolené sú len bežné značky (nadpisy, zoznamy, tučné, odkazy).</small></div>';
}

function render_item(string $idx, array $sc, array $item, int $pos): string
{
    $base = 'items[' . $idx . ']';
    $label = (string)($item[$sc['label']] ?? '');
    $thumb = !empty($sc['thumb']) ? (string)($item[$sc['thumb']] ?? '') : '';
    $fixed = !empty($sc['fixed']);
    $h = '<div class="item" data-item>';
    $h .= '<div class="item__head">';
    if ($thumb !== '' && media_exists(IMG_DIR, $thumb)) $h .= '<img class="item__thumb" src="../' . e(IMG_DIR . '/' . $thumb) . '" alt="">';
    $h .= '<button type="button" class="item__toggle" data-toggle aria-expanded="true"><span class="item__no" data-no>' . ($pos + 1) . '.</span> <span class="item__title" data-title>' . ($label !== '' ? e($label) : '<em>Nová položka</em>') . '</span><span class="item__chev" aria-hidden="true"></span></button>';
    if (!$fixed) {
        $h .= '<span class="item__tools"><button type="button" class="ibtn" data-move="-1" title="Posunúť vyššie" aria-label="Posunúť vyššie">↑</button><button type="button" class="ibtn" data-move="1" title="Posunúť nižšie" aria-label="Posunúť nižšie">↓</button>'
            . '<button type="button" class="ibtn ibtn--del" data-del title="Odstrániť" aria-label="Odstrániť">✕</button></span>';
    }
    $h .= '</div><div class="item__body"><div class="fields' . (!empty($sc['compact']) ? ' fields--compact' : '') . '">';
    if (isset($item['_key'])) $h .= '<input type="hidden" name="' . e($base) . '[_key]" value="' . e((string)$item['_key']) . '">';
    foreach ($sc['fields'] as $fk => $fd) $h .= render_field($base, $fk, $fd, $item[$fk] ?? '', $sc);
    return $h . '</div></div></div>';
}

function render_list_editor(string $name, ?array $items = null): string
{
    $sc = list_schemas()[$name];
    $items ??= list_current($name);
    $fixed = !empty($sc['fixed']);
    $h = '<form method="post" enctype="multipart/form-data" class="listform" data-listform>' . csrf_field()
        . '<input type="hidden" name="action" value="save_list"><input type="hidden" name="list" value="' . e($name) . '">'
        . '<div class="items" data-items>';
    foreach ($items as $i => $it) $h .= render_item((string)$i, $sc, $it, $i);
    $h .= '</div>';
    if (!$fixed) {
        $blank = $sc['new'];
        if (!empty($sc['assoc'])) $blank = ['_key' => ''] + $blank;
        $h .= '<template data-template>' . render_item('__IDX__', $sc, $blank, 0) . '</template>';
        $h .= '<p class="addrow"><button type="button" class="btn btn--ghost" data-add>+ Pridať ' . e($sc['item']) . '</button></p>';
    }
    $h .= '<div class="savebar"><button type="submit" class="btn btn--primary">Uložiť zmeny</button>';
    if (list_is_customised($name)) {
        $h .= '<button type="submit" name="action" value="reset_list" class="btn btn--danger-ghost" data-confirm="Naozaj obnoviť pôvodné hodnoty? Vaše úpravy tohto zoznamu sa stratia." formnovalidate>Obnoviť pôvodné</button>';
    }
    return $h . '<span class="savebar__note">Zmeny sa na webe prejavia hneď po uložení.</span></div></form>';
}

/* ======================= ukladanie ======================= */

function clean_text($v, int $max = 300, bool $multiline = false): string
{
    $v = is_scalar($v) ? (string)$v : '';
    $v = str_replace("\r\n", "\n", $v);
    $v = preg_replace($multiline ? '/[\x00-\x08\x0B\x0C\x0E-\x1F]/' : '/[\x00-\x1F]+/', $multiline ? '' : ' ', $v);
    return mb_substr(trim($v), 0, $max);
}

function sanitize_html(string $html): string
{
    $html = trim($html);
    if ($html === '') return '';
    $allowed = ['p', 'h2', 'h3', 'h4', 'ul', 'ol', 'li', 'strong', 'b', 'em', 'i', 'a', 'br', 'blockquote', 'div', 'code'];
    $drop = ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button', 'textarea', 'select', 'link', 'meta', 'svg', 'math', 'noscript', 'template'];
    $doc = new DOMDocument();
    libxml_use_internal_errors(true);
    $doc->loadHTML('<?xml encoding="utf-8" ?><div id="nz-root">' . $html . '</div>', LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_HTML_NODEFDTD);
    libxml_clear_errors();
    $root = $doc->getElementById('nz-root');
    if (!$root) return htmlspecialchars(strip_tags($html), ENT_QUOTES, 'UTF-8');

    $walk = function (DOMNode $parent) use (&$walk, $allowed, $drop): void {
        foreach (iterator_to_array($parent->childNodes) as $n) {
            if ($n instanceof DOMText) continue;
            if (!($n instanceof DOMElement)) { $parent->removeChild($n); continue; }   // komentáre atď.
            $tag = strtolower($n->nodeName);
            if (in_array($tag, $drop, true)) { $parent->removeChild($n); continue; }
            $walk($n);
            if (!in_array($tag, $allowed, true)) {                                       // neznáma značka: ponechať obsah
                while ($n->firstChild) $parent->insertBefore($n->firstChild, $n);
                $parent->removeChild($n);
                continue;
            }
            foreach (iterator_to_array($n->attributes) as $at) {
                $an = strtolower($at->nodeName);
                $keep = ($tag === 'a' && $an === 'href')
                    || ($tag === 'div' && $an === 'class' && trim($at->nodeValue) === 'callout');
                if (!$keep) $n->removeAttributeNode($at);
            }
            if ($tag === 'a') {
                $href = trim($n->getAttribute('href'));
                if ($href === '' || !preg_match('~^(https?://|mailto:|tel:|/|#|[\w./-]+\.php(\?[\w=&%-]*)?(#[\w-]*)?$)~i', $href)) {
                    while ($n->firstChild) $parent->insertBefore($n->firstChild, $n);
                    $parent->removeChild($n);
                    continue;
                }
                if (preg_match('~^https?://~i', $href)) { $n->setAttribute('rel', 'noopener'); $n->setAttribute('target', '_blank'); }
            }
        }
    };
    $walk($root);
    $out = '';
    foreach ($root->childNodes as $c) $out .= $doc->saveHTML($c);
    return trim($out);
}

/** Vráti ['items'=>[…], 'errors'=>[…]] z odoslaného formulára. */
function list_collect(string $name): array
{
    $sc = list_schemas()[$name];
    $rows = $_POST['items'] ?? [];
    $items = [];
    $errors = [];
    $n = 0;
    foreach ((array)$rows as $idx => $row) {
        if (!is_array($row)) continue;
        $n++;
        $item = [];
        $item_errors = [];
        foreach ($sc['fields'] as $fk => $fd) {
            $raw = $row[$fk] ?? '';
            switch ($fd['type']) {
                case 'autonum': $item[$fk] = str_pad((string)$n, 2, '0', STR_PAD_LEFT); break;
                case 'text': $item[$fk] = clean_text($raw, (int)($fd['max'] ?? 300)); break;
                case 'textarea': $item[$fk] = clean_text($raw, (int)($fd['max'] ?? 2000), true); break;
                case 'lines':
                    $item[$fk] = array_values(array_filter(array_map(fn($l) => clean_text($l, 200), preg_split('/\R/u', is_scalar($raw) ? (string)$raw : '')), fn($l) => $l !== ''));
                    break;
                case 'number':
                    $s = str_replace(',', '.', is_scalar($raw) ? (string)$raw : '');
                    $v = is_numeric($s) ? (float)$s : (float)($fd['def'] ?? 0);
                    $v = max((float)$fd['min'], min((float)$fd['max'], $v));
                    $item[$fk] = !empty($fd['float']) ? round($v, 2) : (int)round($v);
                    break;
                case 'bool': $item[$fk] = ((string)(is_scalar($raw) ? $raw : '') === '1'); break;
                case 'select':
                    $opts = array_map('strval', array_keys(field_options($fd)));
                    $sv = is_scalar($raw) ? (string)$raw : '';
                    $item[$fk] = in_array($sv, $opts, true) ? $sv : ($opts[0] ?? '');
                    if ($fk === 'ratio') $item[$fk] = (float)$item[$fk];
                    break;
                case 'date':
                    $d = is_scalar($raw) ? (string)$raw : '';
                    $item[$fk] = preg_match('/^\d{4}-\d{2}-\d{2}$/', $d) && strtotime($d) ? $d : '';
                    break;
                case 'html': $item[$fk] = sanitize_html(is_scalar($raw) ? (string)$raw : ''); break;
                case 'slug': $item[$fk] = preg_match('/^[a-z0-9-]{1,100}$/', is_scalar($raw) ? (string)$raw : '') ? (string)$raw : ''; break;
                case 'image': case 'poster': case 'video':
                    $kind = $fd['type'];
                    $dir = $kind === 'image' ? IMG_DIR : VID_DIR;
                    $val = is_scalar($raw) ? (string)$raw : '';
                    if ($u = upload_at('items', [$idx, $fk . '__up'])) {
                        $r = $kind === 'video' ? process_video_upload($u)
                            : process_image_upload($u, $kind === 'poster' ? ['dir' => VID_DIR, 'maxW' => 1600, 'maxH' => 1600] : []);
                        if ($r['ok']) $val = $r['name']; else $item_errors[] = $r['err'];
                    }
                    if ($val !== '' && !media_exists($dir, $val)) $val = '';
                    $item[$fk] = $val;
                    break;
            }
            if (!empty($fd['req']) && ($item[$fk] === '' || $item[$fk] === [])) {
                $item_errors[] = '„' . ($fd['label'] ?? $fk) . '“ je povinné pole.';
            }
        }
        // úplne prázdne položky ticho preskočíme
        $meaningful = array_filter($item, fn($v, $k) => !in_array($sc['fields'][$k]['type'], ['autonum', 'slug', 'bool', 'number', 'select'], true) && $v !== '' && $v !== [], ARRAY_FILTER_USE_BOTH);
        if (!$meaningful && count(array_filter($item_errors, fn($e) => !str_contains($e, 'povinné'))) === 0) { $n--; continue; }
        if ($item_errors) {
            $lab = $item[$sc['label']] ?? '';
            foreach (array_unique($item_errors) as $er) $errors[] = 'Položka ' . $n . ($lab !== '' ? ' („' . $lab . '“)' : '') . ': ' . $er;
        }
        if (isset($row['_key'])) $item['_key'] = preg_match('/^[a-z0-9_-]{1,60}$/', (string)$row['_key']) ? (string)$row['_key'] : '';
        $items[] = $item;
    }
    if (!empty($sc['fixed']) && count($items) !== count(list_current($name))) $errors[] = 'Počet položiek sa nedá zmeniť.';
    if (count($items) < ($sc['min'] ?? 0)) $errors[] = 'Zoznam musí obsahovať aspoň ' . $sc['min'] . ' položku.';

    // jedinečné adresy (slug) – pri novej položke z nadpisu
    foreach ($sc['fields'] as $fk => $fd) {
        if ($fd['type'] !== 'slug') continue;
        $used = [];
        foreach ($items as &$it) {
            $s = $it[$fk] !== '' ? $it[$fk] : slugify((string)($it[$fd['from']] ?? ''));
            if ($s === '') $s = 'polozka';
            $base = $s; $i = 2;
            while (isset($used[$s])) $s = $base . '-' . $i++;
            $used[$s] = true;
            $it[$fk] = $s;
        }
        unset($it);
    }
    return ['items' => $items, 'errors' => $errors];
}

/** Zoznam položiek → štruktúra uloženia (assoc podľa kľúča, alebo číslované pole). */
function list_to_storage(array $sc, array $items)
{
    if (empty($sc['assoc'])) return array_values($items);
    $out = $sc['fixed_first'] ?? [];
    foreach ($items as $it) {
        $key = $it['_key'] ?? '';
        unset($it['_key']);
        if ($key === '' || in_array($key, $sc['reserved'] ?? [], true) || isset($out[$key])) {
            $base = slugify((string)($it[$sc['label']] ?? '')) ?: 'polozka';
            $key = $base; $i = 2;
            while (isset($out[$key]) || in_array($key, $sc['reserved'] ?? [], true)) $key = $base . '-' . $i++;
        }
        $out[$key] = isset($sc['scalar']) ? $it[$sc['scalar']] : $it;
    }
    return $out;
}

function list_save(string $name, array $items): bool
{
    $sc = list_schemas()[$name];
    $all = store_all(true);
    $val = list_to_storage($sc, $items);
    if (($sc['target'] ?? '') === 'calc') $all['calc'][$sc['calc_key']] = $val;
    else $all['lists'][$name] = $val;
    return store_save($all);
}

function list_reset(string $name): bool
{
    $sc = list_schemas()[$name];
    $all = store_all(true);
    if (($sc['target'] ?? '') === 'calc') {
        unset($all['calc'][$sc['calc_key']]);
        if (empty($all['calc'])) unset($all['calc']);
    } else {
        unset($all['lists'][$name]);
    }
    return store_save($all);
}
