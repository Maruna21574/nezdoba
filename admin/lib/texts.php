<?php
/**
 * Texty stránok: admin si sám nájde všetky volania t('kľúč', 'pôvodný text') / th() / timg()
 * v šablónach, takže nový text pridaný do šablóny sa v admine objaví automaticky.
 */

function text_group_labels(): array
{
    return [
        'index' => 'Úvodná stránka', 'sluzby' => 'Služby', 'cennik' => 'Cenník a kalkulačka', 'o-nas' => 'O nás',
        'kontakt' => 'Kontakt', 'poradna' => 'Poradňa', 'realizacie' => 'Realizácie',
        'global' => 'Spoločné (menu, pätička, výzvy)', 'mail' => 'E-maily (šablóny správ)',
    ];
}

function text_section_labels(): array
{
    return [
        'meta' => 'Nastavenia pre Google a záložku prehliadača',
        'hero' => 'Horný banner stránky', 'card' => 'Karta „Úvodná konzultácia“ v banneri', 'stats' => 'Pásik s číslami',
        'why' => 'Prečo NEZDOBA (porovnanie)', 'b3d' => '3D stavba', 'services' => 'Sekcia služieb', 'process' => 'Sekcia postupu',
        'quiz' => 'Test pripravenosti', 'gallery' => 'Sekcia realizácií', 'video' => 'Sekcia videí', 'teaser' => 'Pozvánka ku kalkulačke',
        'reviews' => 'Sekcia recenzií', 'founder' => 'Zakladateľ', 'faq' => 'Sekcia častých otázok', 'contact' => 'Rýchly formulár na konci stránky',
        'map' => 'Mapa pôsobenia', 'deliver' => 'Čo dostanete', 'notice' => 'Upozornenie o hraniciach služby', 'steps' => 'Postup spolupráce',
        'interest' => 'Tlačidlo pri službách', 'packages' => 'Balíky – úvod', 'p1' => 'Balík 1', 'p2' => 'Balík 2 (zvýraznený)', 'p3' => 'Balík 3',
        'calc' => 'Kalkulačka', 'offer' => 'Odoslanie ponuky', 'cta' => 'Výzva na konci stránky', 'story' => 'Príbeh a skúsenosti', 'values' => 'Naše hodnoty',
        'info' => 'Kontaktné údaje', 'next' => 'Čo sa stane po odoslaní', 'articles' => 'Zoznam článkov',
        'owner' => 'E-mail pre vás: nový dopyt', 'owner_sub' => 'E-mail pre vás: nový odberateľ', 'reply' => 'E-mail zákazníkovi po dopyte (potvrdenie)', 'cl' => 'E-mail s checklistom pre odberateľa', 'common' => 'Spoločné časti všetkých e-mailov',
        'footer' => 'Pätička webu', 'nav' => 'Menu', 'sticky' => 'Plávajúce tlačidlo', 'firm' => 'Karta „Kto za tým stojí“', 'checklist' => 'Box „Checklist na stiahnutie“',
    ];
}

function text_field_label(string $key, string $type): string
{
    $last = substr($key, strrpos($key, '.') + 1);
    if ($key === 'index.hero.l1') return 'Hlavný nadpis – 1. riadok';
    if ($key === 'index.hero.l2') return 'Hlavný nadpis – 2. riadok';
    if ($type === 'timg') return 'Obrázok';
    if ($key === 'global.meta.title' || str_ends_with($key, '.meta.title')) return 'Titulok stránky (karta prehliadača a Google)';
    if (str_ends_with($key, '.meta.desc')) return 'Popis stránky pre Google (ideálne 120–160 znakov)';
    $map = ['subject' => 'Predmet e-mailu', 'text1' => 'Odsek 1', 'text2' => 'Odsek 2', 'intro' => 'Úvodný riadok', 'unsub' => 'Text o odhlásení', 'unsub_link' => 'Text odkazu na odhlásenie', 'signature' => 'Podpis', 'tagline' => 'Slogan v hlavičke', 'btn_reply' => 'Tlačidlo „Odpovedať“', 'btn_call' => 'Tlačidlo „Zavolať“', 'summary' => 'Nadpis zhrnutia', 'btn2' => 'Druhé tlačidlo', 'eyebrow' => 'Malý nadpis nad titulkom', 'title' => 'Nadpis', 'lead' => 'Úvodný text', 'text' => 'Text', 'btn' => 'Tlačidlo', 'btn1' => 'Tlačidlo 1', 'btn2' => 'Tlačidlo 2',
        'note' => 'Poznámka', 'price' => 'Cena', 'badge' => 'Štítok', 'quote' => 'Citát', 'tag' => 'Štítok', 'hint' => 'Nápoveda', 'rotate' => 'Striedajúce sa slová (oddeľte znakom |)',
        'rotate_label' => 'Text pred striedajúcimi sa slovami', 'l1' => 'Riadok / popis 1', 'l2' => 'Riadok / popis 2', 'l3' => 'Popis 3', 'l4' => 'Popis 4'];
    if (isset($map[$last])) return $map[$last];
    if (preg_match('/^(t|v|g|p|bad|good|a_title|b_title)(\d*)$/', $last)) return 'Text';
    return 'Text';
}

/** Prehľadá šablóny a vráti [kľúč => ['default','type','file']] v poradí výskytu. */
function text_registry(): array
{
    static $reg = null;
    if ($reg !== null) return $reg;
    $reg = [];
    $files = array_merge(glob(NZ_ROOT . '/*.php') ?: [], glob(NZ_ROOT . '/inc/*.php') ?: []);
    sort($files);
    $order = ['index.php' => 0, 'sluzby.php' => 1, 'cennik.php' => 2, 'o-nas.php' => 3, 'kontakt.php' => 4, 'poradna.php' => 5, 'realizacie.php' => 6];
    usort($files, fn($a, $b) => ($order[basename($a)] ?? 50) <=> ($order[basename($b)] ?? 50) ?: strcmp($a, $b));
    foreach ($files as $f) {
        $src = (string)file_get_contents($f);
        if (!preg_match_all('/\b(t|th|timg)\(\s*\'([a-z0-9_.-]+)\'\s*,\s*\'((?:[^\'\\\\]|\\\\.)*)\'\s*\)/u', $src, $m, PREG_SET_ORDER)) continue;
        foreach ($m as $x) {
            if (isset($reg[$x[2]])) continue;
            $reg[$x[2]] = ['default' => strtr($x[3], ["\\'" => "'", '\\\\' => '\\']), 'type' => $x[1], 'file' => basename($f)];
        }
    }
    return $reg;
}

function text_groups(): array
{
    $g = [];
    foreach (text_registry() as $k => $r) $g[explode('.', $k)[0]][$k] = $r;
    $labels = text_group_labels();
    $out = [];
    foreach ($labels as $id => $_) if (isset($g[$id])) $out[$id] = $g[$id];
    foreach ($g as $id => $v) if (!isset($out[$id])) $out[$id] = $v;
    return $out;
}

function text_current(string $key, string $default): string
{
    $v = store_all()['texts'][$key] ?? null;
    return is_string($v) && $v !== '' ? $v : $default;
}

function render_text_group(string $group): string
{
    $groups = text_groups();
    if (!isset($groups[$group])) return '<p>Skupina neexistuje.</p>';
    $sections = text_section_labels();
    $h = '<form method="post" enctype="multipart/form-data" class="listform" data-listform>' . csrf_field()
        . '<input type="hidden" name="action" value="save_texts"><input type="hidden" name="group" value="' . e($group) . '">';
    $cur = null;
    foreach ($groups[$group] as $key => $r) {
        $parts = explode('.', $key);
        $sec = $parts[1] ?? '';
        if ($sec !== $cur) {
            if ($cur !== null) $h .= '</div></section>';
            $h .= '<section class="tsec"><h3 class="tsec__title">' . e($sections[$sec] ?? ucfirst($sec)) . '</h3><div class="tsec__body">';
            $cur = $sec;
        }
        $val = text_current($key, $r['default']);
        $changed = $val !== $r['default'];
        $label = text_field_label($key, $r['type']);
        $name = 'texts[' . $key . ']';
        $h .= '<div class="tfield' . ($changed ? ' is-changed' : '') . '" data-default="' . e($r['default']) . '">';
        $h .= '<div class="tfield__top"><span class="field__label">' . e($label) . '</span>'
            . '<button type="button" class="tfield__reset" data-reset title="Vrátiť pôvodný text" ' . ($changed ? '' : 'hidden') . '>↺ pôvodný text</button></div>';
        if ($r['type'] === 'timg') {
            $h .= image_picker($name, $val, 'img', false);
        } else {
            $long = mb_strlen($r['default']) > 70 || str_contains($r['default'], "\n");
            $h .= $long
                ? '<textarea name="' . e($name) . '" rows="' . min(6, max(2, (int)ceil(mb_strlen($r['default']) / 90))) . '" maxlength="1500">' . e($val) . '</textarea>'
                : '<input type="text" name="' . e($name) . '" value="' . e($val) . '" maxlength="400">';
            if ($r['type'] === 'th') $h .= '<small class="hint">Slovo obalené hviezdičkami, napr. <code>*realizáciu*</code>, sa zobrazí zvýraznene (oranžovo).</small>';
            if ($key === 'index.hero.rotate') $h .= '<small class="hint">Slová sa v banneri automaticky striedajú. Oddeľte ich znakom | (zvislá čiara).</small>';
        }
        $h .= '</div>';
    }
    if ($cur !== null) $h .= '</div></section>';
    $h .= '<div class="savebar savebar--sticky"><button type="submit" class="btn btn--primary">Uložiť zmeny</button>'
        . '<span class="savebar__note">Prázdne pole = vráti sa pôvodný text. Zmeny sa na webe prejavia hneď po uložení.</span></div></form>';
    return $h;
}

/** Uloží odoslané texty jednej skupiny. Vráti zoznam chýb. */
function save_text_group(string $group): array
{
    $groups = text_groups();
    if (!isset($groups[$group])) return ['Neznáma skupina textov.'];
    $errors = [];
    $all = store_all(true);
    $posted = $_POST['texts'] ?? [];
    foreach ($groups[$group] as $key => $r) {
        if (!array_key_exists($key, (array)$posted)) continue;
        $v = $posted[$key];
        $v = is_scalar($v) ? clean_text($v, 1500, true) : '';
        if ($r['type'] === 'timg') {
            if ($u = upload_at('texts', [$key . '__up'])) {
                $res = process_image_upload($u);
                if ($res['ok']) $v = $res['name']; else $errors[] = $res['err'];
            }
            if ($v !== '' && !media_exists(IMG_DIR, $v)) $v = '';
        }
        if ($v === '' || $v === $r['default']) unset($all['texts'][$key]);
        else $all['texts'][$key] = $v;
    }
    if (empty($all['texts'])) unset($all['texts']);
    if (!$errors && !store_save($all)) $errors[] = 'Zmeny sa nepodarilo uložiť (priečinok data/ nie je zapisovateľný).';
    return $errors;
}
