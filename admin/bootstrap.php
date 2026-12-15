<?php
/**
 * Spoločný základ administrácie: reláciu, prihlásenie, CSRF, flash správy a pomocné funkcie.
 * Admin má vlastnú reláciu (cookie „nzadmin“), oddelenú od verejného webu.
 */
define('NZ_ADMIN', true);
require_once __DIR__ . '/../inc/config.php';   // $CONTACT, $CALC, e(), úložisko obsahu
require_once __DIR__ . '/../inc/data.php';     // $GALLERY, $SERVICES… (vrátane úprav z adminu)
require_once __DIR__ . '/../inc/articles.php'; // $ARTICLES

const ADMIN_IDLE_TIMEOUT = 7200;   // odhlásenie po 2 h nečinnosti
const ADMIN_MAX_FAILS    = 5;      // zlé pokusy o prihlásenie…
const ADMIN_LOCK_SECONDS = 900;    // …a následné zamknutie na 15 minút

function is_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
}

function admin_dir_url(): string
{
    $d = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/admin/index.php')), '/');
    return $d === '' ? '/' : $d;
}

/** Adresa koreňa webu (o úroveň vyššie než admin). */
function site_root_url(): string
{
    $d = rtrim(str_replace('\\', '/', dirname(admin_dir_url())), '/');
    return $d . '/';
}

function admin_boot(): void
{
    header('Cache-Control: no-store');
    header('X-Robots-Tag: noindex, nofollow');
    header('X-Frame-Options: DENY');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: same-origin');
    header("Content-Security-Policy: default-src 'self'; img-src 'self' data: blob:; media-src 'self' blob:; style-src 'self' 'unsafe-inline'; script-src 'self'; frame-ancestors 'none'; form-action 'self'; base-uri 'self'");
    session_name('nzadmin');
    session_set_cookie_params([
        'lifetime' => 0, 'path' => admin_dir_url(), 'httponly' => true,
        'samesite' => 'Strict', 'secure' => is_https(),
    ]);
    session_start();
    if (!empty($_SESSION['auth']) && time() - ($_SESSION['last'] ?? 0) > ADMIN_IDLE_TIMEOUT) {
        admin_logout(false);
        session_start();
        $_SESSION['flash'] = ['err', 'Z bezpečnostných dôvodov ste boli po dlhšej nečinnosti odhlásený.'];
    }
    if (!empty($_SESSION['auth'])) $_SESSION['last'] = time();
}

function logged_in(): bool
{
    return !empty($_SESSION['auth']);
}

function admin_logout(bool $restart = true): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 3600, $p['path'], $p['domain'] ?? '', $p['secure'], $p['httponly']);
    }
    session_destroy();
}

/* ---------- prihlasovacie údaje (data/admin.json, mimo gitu) ---------- */

function admin_creds_file(): string { return NZ_ROOT . '/data/admin.json'; }

function admin_creds(): ?array
{
    $f = admin_creds_file();
    if (!is_file($f)) return null;
    $d = json_decode((string)file_get_contents($f), true);
    return is_array($d) && !empty($d['user']) && !empty($d['hash']) ? $d : null;
}

function admin_save_creds(string $user, string $password): bool
{
    $json = json_encode(['user' => $user, 'hash' => password_hash($password, PASSWORD_DEFAULT), 'changed' => date('c')], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    return @file_put_contents(admin_creds_file(), $json, LOCK_EX) !== false;
}

/* ---------- ochrana pred hádaním hesla ---------- */

function login_state_file(): string { return NZ_ROOT . '/data/login-attempts.json'; }

function login_key(): string { return hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . '|nzadmin'); }

function login_read(): array
{
    $d = json_decode((string)@file_get_contents(login_state_file()), true);
    return is_array($d) ? $d : [];
}

function login_locked_for(): int
{
    $s = login_read()[login_key()] ?? null;
    return $s && ($s['until'] ?? 0) > time() ? (int)$s['until'] - time() : 0;
}

function login_register(bool $ok): void
{
    $all = login_read();
    $k = login_key();
    $now = time();
    foreach ($all as $kk => $v) if (($v['last'] ?? 0) < $now - 86400) unset($all[$kk]);
    if ($ok) {
        unset($all[$k]);
    } else {
        $s = $all[$k] ?? ['n' => 0, 'last' => 0, 'until' => 0];
        if ($now - $s['last'] > ADMIN_LOCK_SECONDS) $s['n'] = 0;
        $s['n']++;
        $s['last'] = $now;
        if ($s['n'] >= ADMIN_MAX_FAILS) { $s['until'] = $now + ADMIN_LOCK_SECONDS; $s['n'] = 0; }
        $all[$k] = $s;
    }
    @file_put_contents(login_state_file(), json_encode($all), LOCK_EX);
}

/** Vráti chybovú hlášku alebo null pri úspechu. */
function admin_try_login(string $user, string $pass): ?string
{
    if ($wait = login_locked_for()) {
        return 'Príliš veľa neúspešných pokusov. Skúste to znova o ' . max(1, (int)ceil($wait / 60)) . ' min.';
    }
    $c = admin_creds();
    if (!$c) return 'Administrácia ešte nie je nastavená (chýba súbor data/admin.json).';
    // password_verify bežíme vždy, aby čas odpovede neprezradil, či meno existuje
    $okPass = password_verify($pass, $c['hash']);
    $okUser = hash_equals(mb_strtolower($c['user']), mb_strtolower(trim($user)));
    if ($okPass && $okUser) {
        login_register(true);
        session_regenerate_id(true);
        $_SESSION['auth'] = true;
        $_SESSION['last'] = time();
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
        if (password_needs_rehash($c['hash'], PASSWORD_DEFAULT)) admin_save_creds($c['user'], $pass);
        return null;
    }
    login_register(false);
    usleep(500000);
    return 'Nesprávne meno alebo heslo.';
}

/* ---------- CSRF, flash, pomocné ---------- */

function a_csrf(): string
{
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(a_csrf()) . '">';
}

function csrf_check(): void
{
    if (!hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['csrf'] ?? ''))) {
        http_response_code(400);
        exit('Neplatný bezpečnostný token. Vráťte sa späť, obnovte stránku a skúste to znova.');
    }
}

function flash(string $type, string $msg): void
{
    $_SESSION['flash'][] = [$type, $msg];
}

function redirect(string $p, array $q = []): never
{
    $q = ['p' => $p] + $q;
    header('Location: index.php?' . http_build_query($q));
    exit;
}

function a_url(string $p, array $q = []): string
{
    return 'index.php?' . http_build_query(['p' => $p] + $q);
}

function human_size(int $b): string
{
    if ($b >= 1048576) return round($b / 1048576, 1) . ' MB';
    if ($b >= 1024) return round($b / 1024) . ' kB';
    return $b . ' B';
}

function ini_bytes(string $v): int
{
    $v = trim($v);
    $n = (int)$v;
    return match (strtolower(substr($v, -1))) { 'g' => $n * 1073741824, 'm' => $n * 1048576, 'k' => $n * 1024, default => $n };
}

function upload_limit(): int
{
    return min(ini_bytes((string)ini_get('upload_max_filesize')), ini_bytes((string)ini_get('post_max_size')));
}

function slugify(string $s): string
{
    $s = mb_strtolower(trim($s));
    $s = strtr($s, ['á' => 'a', 'ä' => 'a', 'č' => 'c', 'ď' => 'd', 'é' => 'e', 'ě' => 'e', 'í' => 'i', 'ĺ' => 'l', 'ľ' => 'l', 'ň' => 'n', 'ó' => 'o', 'ô' => 'o', 'ö' => 'o', 'ŕ' => 'r', 'ř' => 'r', 'š' => 's', 'ť' => 't', 'ú' => 'u', 'ü' => 'u', 'ý' => 'y', 'ž' => 'z']);
    $s = preg_replace('/[^a-z0-9]+/', '-', $s);
    return trim((string)$s, '-');
}

/** Bezpečná cesta v rámci projektu. */
function path_in(string $rel): string { return NZ_ROOT . '/' . ltrim($rel, '/'); }
