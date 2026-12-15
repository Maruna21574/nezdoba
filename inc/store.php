<?php
/**
 * Úložisko obsahu upraveného cez admin (data/content.json).
 *
 * Štruktúra súboru:
 *   texts  – [kľúč => text]            texty stránok (pozri t())
 *   lists  – [názov => pole položiek]  galéria, služby, FAQ, recenzie, články…
 *   contact, calc                      kontaktné údaje a koeficienty kalkulačky
 *   slots  – [názov => súbor]          vymenené pevné obrázky (logo, portréty…)
 *
 * Čo v súbore nie je, preberá sa z pôvodných hodnôt v kóde, takže web funguje aj bez neho.
 */

const NZ_ROOT = __DIR__ . '/..';

function store_file(): string
{
    return NZ_ROOT . '/data/content.json';
}

/** Načíta celý obsah (v rámci požiadavky len raz). $fresh = znovu zo súboru. */
function store_all(bool $fresh = false): array
{
    static $cache = null;
    if ($cache === null || $fresh) {
        $cache = [];
        $f = store_file();
        if (is_file($f)) {
            $d = json_decode((string)@file_get_contents($f), true);
            if (is_array($d)) $cache = $d;
        }
    }
    return $cache;
}

/** Atomický zápis (dočasný súbor + rename, so zámkom). */
function store_save(array $all): bool
{
    $f = store_file();
    $dir = dirname($f);
    if (!is_dir($dir) || !is_writable($dir)) return false;
    $json = json_encode($all, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    if ($json === false) return false;
    $lock = fopen($dir . '/.content.lock', 'c');
    if ($lock) flock($lock, LOCK_EX);
    $tmp = $f . '.' . bin2hex(random_bytes(4)) . '.tmp';
    $ok = @file_put_contents($tmp, $json) !== false && @rename($tmp, $f);
    if (!$ok && is_file($tmp)) @unlink($tmp);
    if ($lock) { flock($lock, LOCK_UN); fclose($lock); }
    store_all(true);
    return $ok;
}

function store_get(string $section, $default = null)
{
    $a = store_all();
    return $a[$section] ?? $default;
}

/** Prepísaný zoznam (alebo null, ak ho klient nemenil). */
function store_list(string $name): ?array
{
    $l = store_all()['lists'][$name] ?? null;
    return is_array($l) ? $l : null;
}

/** Text stránky: prepísaný v admine, inak pôvodný. */
function t(string $key, string $default): string
{
    $v = store_all()['texts'][$key] ?? null;
    return is_string($v) && $v !== '' ? $v : $default;
}

/** Text s jednoduchým zvýraznením: *slovo* → <em>slovo</em>. Výstup je už ošetrený (HTML). */
function th(string $key, string $default): string
{
    $s = htmlspecialchars(t($key, $default), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    return preg_replace('/\*([^*\n]+)\*/u', '<em>$1</em>', $s);
}

/** Názov obrázka stránky (napr. pozadie hlavičky) – prepísateľný v admine. */
function timg(string $key, string $default): string
{
    return t($key, $default);
}

/** Cesta k pevnému obrázku / súboru webu (logo, portréty…), ak ho klient vymenil, vráti nový. */
function slot(string $name, string $default): string
{
    $v = store_all()['slots'][$name] ?? null;
    if (is_string($v) && $v !== '' && is_file(NZ_ROOT . '/' . $v)) return $v;
    return $default;
}

/** Aplikuje prepísané zoznamy na globálne premenné z data.php / articles.php. */
function store_apply_lists(array $names): void
{
    foreach ($names as $n) {
        $o = store_list(strtolower($n));
        if ($o !== null) $GLOBALS[$n] = $o;
    }
}
