<?php
/** Odberatelia (checklist / newsletter) a dopyty z kontaktného formulára – čítanie, export, mazanie. */

function subs_file(): string { return NZ_ROOT . '/data/odbery.log'; }
function inq_file(): string { return NZ_ROOT . '/data/dopyty.log'; }

function source_label(string $s): string
{
    return ['poradna' => 'Poradňa', 'web' => 'Web', 'index' => 'Úvodná stránka', 'clanok' => 'Článok'][$s] ?? ($s !== '' ? $s : '–');
}

/** [['i'=>riadok,'date'=>…,'email'=>…,'source'=>…,'ip'=>…], …] od najnovších. */
function subs_all(): array
{
    $f = subs_file();
    if (!is_file($f)) return [];
    $out = [];
    foreach (file($f, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $i => $line) {
        $p = explode(';', $line);
        if (count($p) < 2 || !filter_var($p[1], FILTER_VALIDATE_EMAIL)) continue;
        $out[] = ['i' => $i, 'date' => $p[0], 'email' => $p[1], 'source' => $p[2] ?? '', 'ip' => $p[3] ?? ''];
    }
    return array_reverse($out);
}

/** Zmaže odberateľa; riadok overí podľa e-mailu, aby sa nezmazal iný záznam. */
function subs_delete(int $lineNo, string $email): bool
{
    $f = subs_file();
    if (!is_file($f)) return false;
    $fh = fopen($f, 'c+');
    if (!$fh) return false;
    flock($fh, LOCK_EX);
    $lines = preg_split('/\R/', stream_get_contents($fh));
    $lines = array_values(array_filter($lines, fn($l) => $l !== ''));
    $ok = false;
    if (isset($lines[$lineNo]) && (explode(';', $lines[$lineNo])[1] ?? '') === $email) {
        unset($lines[$lineNo]);
        $ok = true;
        ftruncate($fh, 0);
        rewind($fh);
        fwrite($fh, $lines ? implode("\n", $lines) . "\n" : '');
    }
    flock($fh, LOCK_UN);
    fclose($fh);
    return $ok;
}

function subs_export_csv(): never
{
    $rows = array_reverse(subs_all());
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="nezdoba-odberatelia-' . date('Y-m-d') . '.csv"');
    echo "\xEF\xBB\xBF";
    $o = fopen('php://output', 'w');
    fputcsv($o, ['Dátum', 'E-mail', 'Zdroj'], ';');
    foreach ($rows as $r) fputcsv($o, [$r['date'], preg_replace('/^[=+\-@]/', "'$0", $r['email']), source_label($r['source'])], ';');
    fclose($o);
    exit;
}

/** Dopyty z formulára: [['i'=>poradie,'date'=>…,'name'=>…,'email'=>…,'phone'=>…,'text'=>…], …] od najnovších. */
function inq_all(): array
{
    $f = inq_file();
    if (!is_file($f)) return [];
    $raw = (string)file_get_contents($f);
    $blocks = preg_split('/^={20,}\R/m', $raw);
    $out = [];
    foreach ($blocks as $i => $b) {
        $b = trim($b);
        if ($b === '') continue;
        $get = fn(string $label) => preg_match('/^' . preg_quote($label, '/') . ':\s*(.*)$/mu', $b, $m) ? trim($m[1]) : '';
        $out[] = [
            'i' => $i, 'date' => $get('Čas'), 'name' => $get('Meno'), 'email' => $get('E-mail'), 'phone' => $get('Telefón'),
            'type' => $get('Typ projektu'), 'place' => $get('Lokalita'), 'text' => $b,
        ];
    }
    return array_reverse($out);
}

function inq_delete(int $blockNo, string $email): bool
{
    $f = inq_file();
    if (!is_file($f)) return false;
    $fh = fopen($f, 'c+');
    if (!$fh) return false;
    flock($fh, LOCK_EX);
    $raw = stream_get_contents($fh);
    $blocks = preg_split('/^={20,}\R/m', $raw);
    $ok = false;
    if (isset($blocks[$blockNo]) && preg_match('/^E-mail:\s*(.*)$/mu', $blocks[$blockNo], $m) && trim($m[1]) === $email) {
        unset($blocks[$blockNo]);
        $ok = true;
        $keep = array_filter(array_map('trim', $blocks), fn($b) => $b !== '');
        $new = '';
        foreach ($keep as $b) $new .= str_repeat('=', 40) . "\n" . $b . "\n\n";
        ftruncate($fh, 0);
        rewind($fh);
        fwrite($fh, $new);
    }
    flock($fh, LOCK_UN);
    fclose($fh);
    return $ok;
}
