<?php
require __DIR__ . '/bootstrap.php';
require __DIR__ . '/lib/media.php';
require __DIR__ . '/lib/lists.php';
require __DIR__ . '/lib/texts.php';
require __DIR__ . '/lib/logs.php';
require_once __DIR__ . '/../inc/mailer.php';
require __DIR__ . '/lib/pages.php';

admin_boot();

/* ---------------------------- prihlásenie ---------------------------- */
if (!logged_in()) {
    $error = null;
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && ($_POST['action'] ?? '') === 'login') {
        if (!hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['csrf'] ?? ''))) {
            $error = 'Platnosť formulára vypršala. Skúste to znova.';
        } else {
            $error = admin_try_login((string)($_POST['user'] ?? ''), (string)($_POST['pass'] ?? ''));
            if ($error === null) { header('Location: index.php'); exit; }
        }
    }
    render_login($error);
    exit;
}

/* ---------------------------- spracovanie formulárov ---------------------------- */
$p = (string)($_GET['p'] ?? 'dashboard');
$valid = ['dashboard', 'texts', 'list', 'subscribers', 'inquiries', 'contact', 'calc', 'media', 'account', 'mail'];
if (!in_array($p, $valid, true)) $p = 'dashboard';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (empty($_POST) && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
        flash('err', 'Odoslané súbory sú spolu väčšie, než povoľuje server (' . human_size(upload_limit()) . '). Nič sa neuložilo – nahrajte menšie súbory.');
        redirect($p, array_intersect_key($_GET, ['n' => 1, 'g' => 1]));
    }
    csrf_check();
    handle_post($p);
}

/* ---------------------------- GET akcie ---------------------------- */
if ($p === 'subscribers' && ($_GET['export'] ?? '') === 'csv') subs_export_csv();
if ($p === 'mail' && isset($_GET['preview'])) mail_preview((string)$_GET['preview']);
if ($p === 'media' && isset($_GET['pdf'])) {
    $pdf = is_file(NZ_ROOT . '/data/checklist-custom.pdf') ? NZ_ROOT . '/data/checklist-custom.pdf' : NZ_ROOT . '/data/checklist-pred-stavbou.pdf';
    if (is_file($pdf)) { header('Content-Type: application/pdf'); header('Content-Disposition: inline; filename="checklist.pdf"'); readfile($pdf); exit; }
}

render_layout($p);
exit;

/* ====================================================================== */

function handle_post(string $p): void
{
    $action = (string)($_POST['action'] ?? '');
    switch ($action) {
        case 'logout':
            admin_logout();
            session_start();
            flash('ok', 'Boli ste odhlásený.');
            header('Location: index.php');
            exit;

        case 'save_list':
        case 'reset_list':
            $name = (string)($_POST['list'] ?? '');
            if (!isset(list_schemas()[$name])) redirect('dashboard');
            $back = $name === 'calc_types' || $name === 'calc_services' || $name === 'calc_urgency' ? ['calc', []] : ['list', ['n' => $name]];
            if ($action === 'reset_list') {
                list_reset($name) ? flash('ok', 'Pôvodné hodnoty boli obnovené.') : flash('err', 'Obnovenie sa nepodarilo.');
                redirect($back[0], $back[1]);
            }
            $res = list_collect($name);
            if ($res['errors']) {
                foreach ($res['errors'] as $er) flash('err', $er);
                flash('err', 'Nič sa neuložilo – opravte vyššie uvedené a uložte znova.');
                $GLOBALS['posted_items'] = [$name => $res['items']];
                $GLOBALS['render_p'] = $back[0];
                $GLOBALS['render_q'] = $back[1];
                return;   // vykreslí sa znova s odoslanými údajmi
            }
            if (list_save($name, $res['items'])) flash('ok', 'Zmeny boli uložené a sú už na webe.');
            else flash('err', 'Uloženie sa nepodarilo – priečinok data/ nie je zapisovateľný.');
            redirect($back[0], $back[1]);

        case 'save_texts':
            $g = (string)($_POST['group'] ?? '');
            $errs = save_text_group($g);
            foreach ($errs as $er) flash('err', $er);
            if (!$errs) flash('ok', 'Texty boli uložené a sú už na webe.');
            redirect('texts', ['g' => $g]);

        case 'save_contact':
            $in = (array)($_POST['contact'] ?? []);
            $out = [];
            foreach (['email', 'phone', 'company', 'ico', 'city', 'region', 'street', 'zip', 'gbp', 'facebook', 'instagram', 'gsc', 'bing'] as $k) $out[$k] = clean_text($in[$k] ?? '', 300);
            foreach (['gbp', 'facebook', 'instagram'] as $k) if ($out[$k] !== '' && !preg_match('~^https?://[^\\s]+$~i', $out[$k])) { flash('err', 'Odkaz musí začínať https:// (pole: ' . $k . ').'); redirect('contact'); }
            $out['gsc'] = preg_replace('/[^\\w-]/', '', $out['gsc']); $out['bing'] = preg_replace('/[^\\w-]/', '', $out['bing']);
            if (!filter_var($out['email'], FILTER_VALIDATE_EMAIL)) { flash('err', 'Zadajte platný e-mail.'); redirect('contact'); }
            if ($out['phone'] !== '' && !preg_match('/^[+0-9 ()\/-]{6,}$/', $out['phone'])) { flash('err', 'Telefón obsahuje neplatné znaky.'); redirect('contact'); }
            $all = store_all(true);
            $all['contact'] = $out;
            store_save($all) ? flash('ok', 'Kontaktné údaje boli uložené.') : flash('err', 'Uloženie sa nepodarilo.');
            redirect('contact');

        case 'save_mail':
            $cur = mail_settings();
            $drv = (string)($_POST['driver'] ?? '');
            $new = [
                'driver' => in_array($drv, ['mail', 'smtp', 'file'], true) ? $drv : 'mail',
                'from_email' => clean_text($_POST['from_email'] ?? '', 160), 'from_name' => clean_text($_POST['from_name'] ?? '', 80) ?: 'NEZDOBA',
                'smtp_host' => preg_replace('/[^\w.\-]/', '', (string)($_POST['smtp_host'] ?? '')), 'smtp_port' => max(1, min(65535, (int)($_POST['smtp_port'] ?? 587))),
                'smtp_secure' => in_array($_POST['smtp_secure'] ?? '', ['tls', 'ssl', 'none'], true) ? $_POST['smtp_secure'] : 'tls',
                'smtp_user' => clean_text($_POST['smtp_user'] ?? '', 160),
                'smtp_pass' => (string)($_POST['smtp_pass'] ?? '') !== '' ? (string)$_POST['smtp_pass'] : $cur['smtp_pass'],
                'customer_mails' => ((string)($_POST['customer_mails'] ?? '0')) === '1',
            ];
            if ($new['from_email'] !== '' && !filter_var($new['from_email'], FILTER_VALIDATE_EMAIL)) { flash('err', 'Adresa odosielateľa nie je platná.'); redirect('mail'); }
            if ($new['driver'] === 'smtp' && $new['smtp_host'] === '') { flash('err', 'Pri odosielaní cez SMTP vyplňte adresu SMTP servera.'); redirect('mail'); }
            if (@file_put_contents(mail_settings_file(), json_encode($new, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX) === false) { flash('err', 'Nastavenia sa nepodarilo uložiť (priečinok data/ nie je zapisovateľný).'); redirect('mail'); }
            @chmod(mail_settings_file(), 0600);
            flash('ok', 'Nastavenia odosielania boli uložené. Odošlite si skúšobný e-mail a overte ich.');
            redirect('mail');

        case 'test_mail':
            $to = trim((string)($_POST['to'] ?? ''));
            if (!filter_var($to, FILTER_VALIDATE_EMAIL)) { flash('err', 'Zadajte platný e-mail príjemcu.'); redirect('mail'); }
            $err = mail_test($to);
            $err ? flash('err', 'Odoslanie zlyhalo: ' . $err) : flash('ok', 'Skúšobný e-mail bol odoslaný na ' . $to . '. Skontrolujte schránku (aj spam).');
            redirect('mail');

        case 'clear_mail_log':
            @unlink(NZ_ROOT . '/data/mail-errors.log');
            flash('ok', 'Záznam chýb bol vymazaný.');
            redirect('mail');

        case 'save_calc_basic':
            $all = store_all(true);
            $all['calc']['base'] = max(0, min(100000, (int)($_POST['base'] ?? 0)));
            $all['calc']['spread'] = max(0, min(90, (int)($_POST['spread'] ?? 25))) / 100;
            $all['calc']['perTenM2'] = max(0, min(10000, (int)($_POST['perTenM2'] ?? 0)));
            store_save($all) ? flash('ok', 'Základné ceny kalkulačky boli uložené.') : flash('err', 'Uloženie sa nepodarilo.');
            redirect('calc');

        case 'subs_delete':
            subs_delete((int)($_POST['line'] ?? -1), (string)($_POST['email'] ?? '')) ? flash('ok', 'Odberateľ bol odstránený.') : flash('err', 'Záznam sa nenašiel (možno už bol odstránený).');
            redirect('subscribers');

        case 'inq_delete':
            inq_delete((int)($_POST['block'] ?? -1), (string)($_POST['email'] ?? '')) ? flash('ok', 'Dopyt bol odstránený.') : flash('err', 'Záznam sa nenašiel (možno už bol odstránený).');
            redirect('inquiries');

        case 'media_upload':
            $n = 0;
            foreach ((array)($_FILES['files']['name'] ?? []) as $i => $_) {
                $u = ['name' => $_FILES['files']['name'][$i], 'tmp_name' => $_FILES['files']['tmp_name'][$i], 'error' => $_FILES['files']['error'][$i], 'size' => $_FILES['files']['size'][$i]];
                if ($u['error'] === UPLOAD_ERR_NO_FILE) continue;
                $r = process_image_upload($u);
                if ($r['ok']) $n++; else flash('err', $u['name'] . ': ' . $r['err']);
            }
            if ($n) flash('ok', 'Nahrané fotky: ' . $n . '.');
            redirect('media');

        case 'media_delete':
            $f = (string)($_POST['file'] ?? '');
            if (str_starts_with($f, 'up-') && media_exists(IMG_DIR, $f) && !media_in_use($f)) { @unlink(path_in(IMG_DIR . '/' . $f)); flash('ok', 'Fotka bola zmazaná.'); }
            else flash('err', 'Túto fotku nie je možné zmazať (používa sa alebo nie je vaša).');
            redirect('media');

        case 'video_delete':
            $f = (string)($_POST['file'] ?? '');
            $hero = store_all()['slots']['hero-video'] ?? '';
            if (str_starts_with($f, 'up-') && media_exists(VID_DIR, $f) && !media_in_use($f) && $hero !== VID_DIR . '/' . $f) { @unlink(path_in(VID_DIR . '/' . $f)); flash('ok', 'Video bolo zmazané.'); }
            else flash('err', 'Toto video nie je možné zmazať (používa sa alebo nie je vaše).');
            redirect('media');

        case 'slot_upload':
        case 'slot_reset':
            $id = (string)($_POST['slot'] ?? '');
            $defs = slot_defs();
            if (!isset($defs[$id])) redirect('media');
            $all = store_all(true);
            $old = $all['slots'][$id] ?? null;
            if ($action === 'slot_reset') {
                unset($all['slots'][$id]);
            } else {
                $u = upload_at('file', []) ?? ($_FILES['file'] ?? null);
                if (!$u || ($u['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) { flash('err', 'Nevybrali ste žiadny súbor.'); redirect('media'); }
                $d = $defs[$id];
                $r = $d['kind'] === 'video' ? process_video_upload($u) : process_image_upload($u, $d['opt']);
                if (!$r['ok']) { flash('err', $r['err']); redirect('media'); }
                $all['slots'][$id] = ($d['kind'] === 'video' ? VID_DIR : IMG_DIR) . '/' . $r['name'];
            }
            if (empty($all['slots'])) unset($all['slots']);
            if (store_save($all)) {
                if ($old && preg_match('~^assets/(img|video)/up-[\w.-]+$~', $old) && ($all['slots'][$id] ?? null) !== $old) @unlink(path_in($old));
                flash('ok', $action === 'slot_reset' ? 'Pôvodný súbor bol obnovený.' : 'Súbor bol vymenený a je už na webe.');
            } else flash('err', 'Uloženie sa nepodarilo.');
            redirect('media');

        case 'pdf_upload':
            $u = $_FILES['file'] ?? null;
            if (!$u || $u['error'] === UPLOAD_ERR_NO_FILE) { flash('err', 'Nevybrali ste žiadny súbor.'); redirect('media'); }
            $r = process_pdf_upload($u, 'data/checklist-custom.pdf');
            $r['ok'] ? flash('ok', 'Nový checklist bol nahraný.') : flash('err', $r['err']);
            redirect('media');

        case 'pdf_reset':
            @unlink(NZ_ROOT . '/data/checklist-custom.pdf');
            flash('ok', 'Pôvodný checklist bol obnovený.');
            redirect('media');

        case 'change_password':
            $c = admin_creds();
            $user = clean_text($_POST['user'] ?? '', 60);
            $new = (string)($_POST['new'] ?? '');
            if (!$c || !password_verify((string)($_POST['current'] ?? ''), $c['hash'])) { flash('err', 'Súčasné heslo nie je správne.'); redirect('account'); }
            if ($user === '') { flash('err', 'Zadajte prihlasovacie meno.'); redirect('account'); }
            if (mb_strlen($new) < 10) { flash('err', 'Nové heslo musí mať aspoň 10 znakov.'); redirect('account'); }
            if ($new !== (string)($_POST['new2'] ?? '')) { flash('err', 'Nové heslá sa nezhodujú.'); redirect('account'); }
            if (admin_save_creds($user, $new)) { session_regenerate_id(true); flash('ok', 'Prihlasovacie údaje boli zmenené.'); }
            else flash('err', 'Údaje sa nepodarilo uložiť (priečinok data/ nie je zapisovateľný).');
            redirect('account');
    }
    redirect($p);
}

/* ====================================================================== */

function render_login(?string $error): void
{
    $locked = login_locked_for();
    ?><!doctype html>
<html lang="sk"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Prihlásenie | NEZDOBA admin</title>
<link rel="stylesheet" href="assets/admin.css?v=<?= (int)@filemtime(__DIR__ . '/assets/admin.css') ?>">
</head><body class="login">
<main class="loginbox">
    <img src="../<?= e(slot('logo', 'assets/img/nezdoba-logo.png')) ?>" alt="NEZDOBA" class="loginbox__logo">
    <h1>Administrácia webu</h1>
    <?php foreach ($_SESSION['flash'] ?? [] as [$t, $m]): ?><div class="alert alert--<?= $t === 'ok' ? 'ok' : 'err' ?>"><?= e($m) ?></div><?php endforeach; unset($_SESSION['flash']); ?>
    <?php if ($error): ?><div class="alert alert--err" role="alert"><?= e($error) ?></div><?php endif; ?>
    <form method="post" autocomplete="on"><?= csrf_field() ?>
        <input type="hidden" name="action" value="login">
        <label class="field"><span class="field__label">Prihlasovacie meno</span><input type="text" name="user" required autofocus autocomplete="username" <?= $locked ? 'disabled' : '' ?>></label>
        <label class="field"><span class="field__label">Heslo</span><input type="password" name="pass" required autocomplete="current-password" <?= $locked ? 'disabled' : '' ?>></label>
        <button class="btn btn--primary btn--block" type="submit" <?= $locked ? 'disabled' : '' ?>>Prihlásiť sa</button>
    </form>
    <p class="loginbox__back"><a href="<?= e(site_root_url()) ?>">← Späť na web</a></p>
</main></body></html><?php
}

function render_layout(string $p): void
{
    $rp = $GLOBALS['render_p'] ?? $p;
    $q = $GLOBALS['render_q'] ?? array_intersect_key($_GET, ['n' => 1, 'g' => 1]);
    $title = 'Nástenka';
    $schemas = list_schemas();
    $groups = text_groups();
    if ($rp === 'list') {
        $n = (string)($q['n'] ?? '');
        if (!isset($schemas[$n]) || str_starts_with($n, 'calc_')) { $rp = 'dashboard'; $q = []; }
        else $title = $schemas[$n]['title'];
    }
    if ($rp === 'texts') {
        $g = (string)($q['g'] ?? array_key_first($groups));
        if (!isset($groups[$g])) $g = (string)array_key_first($groups);
        $q = ['g' => $g];
        $title = 'Texty: ' . (text_group_labels()[$g] ?? $g);
    }
    $titles = ['subscribers' => 'Odberatelia newslettra', 'inquiries' => 'Dopyty z formulára', 'contact' => 'Kontakt a firma', 'calc' => 'Kalkulačka ponuky', 'media' => 'Obrázky, videá a súbory', 'account' => 'Prihlasovacie údaje', 'mail' => 'E-maily a odosielanie'];
    $title = $titles[$rp] ?? $title;
    $flashes = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    ?><!doctype html>
<html lang="sk"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= e($title) ?> | NEZDOBA admin</title>
<link rel="stylesheet" href="assets/admin.css?v=<?= (int)@filemtime(__DIR__ . '/assets/admin.css') ?>">
<script src="assets/admin.js?v=<?= (int)@filemtime(__DIR__ . '/assets/admin.js') ?>" defer></script>
</head><body>
<input type="checkbox" id="navtoggle" class="navtoggle" hidden>
<aside class="side">
    <a class="side__brand" href="<?= e(a_url('dashboard')) ?>"><img src="../<?= e(slot('logo', 'assets/img/nezdoba-logo.png')) ?>" alt="NEZDOBA"><span>Administrácia</span></a>
    <nav class="side__nav" aria-label="Administrácia">
        <?php foreach (admin_menu() as $sect => $items): ?>
            <div class="side__group"><span class="side__label"><?= e($sect) ?></span>
            <?php foreach ($items as [$mp, $mq, $ml]): ?>
                <a href="<?= e(a_url($mp, $mq)) ?>" class="<?= menu_active($mp, $mq, $rp, $q) ? 'is-active' : '' ?>"><?= e($ml) ?></a>
            <?php endforeach; ?></div>
        <?php endforeach; ?>
    </nav>
    <div class="side__foot">
        <a href="<?= e(site_root_url()) ?>" target="_blank" rel="noopener">Zobraziť web ↗</a>
        <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="logout"><button type="submit" class="linkbtn">Odhlásiť sa</button></form>
    </div>
</aside>
<div class="main">
    <header class="topbar"><label for="navtoggle" class="burger" aria-label="Menu"><span></span><span></span><span></span></label><h1><?= e($title) ?></h1>
        <a class="btn btn--ghost btn--small" href="<?= e(site_root_url()) ?>" target="_blank" rel="noopener">Zobraziť web ↗</a></header>
    <main class="content">
        <?php foreach ($flashes as [$t, $m]): ?><div class="alert alert--<?= $t === 'ok' ? 'ok' : 'err' ?>" role="status"><?= e($m) ?></div><?php endforeach; ?>
        <?php
        switch ($rp) {
            case 'dashboard': page_dashboard(); break;
            case 'texts': echo ($q['g'] === 'mail' ? '<div class="alert alert--ok">V textoch e-mailov môžete použiť <code>{meno}</code> – nahradí sa menom zákazníka. Náhľad e-mailov nájdete v <a href="' . e(a_url('mail')) . '">Nastavenia → E-maily a odosielanie</a>.</div>' : '') . '<p class="lead">Upravte texty tejto stránky. Zmenené polia sa zvýraznia a tlačidlo „↺ pôvodný text“ vráti text, ktorý tam bol na začiatku.</p>' . render_text_group($q['g']); break;
            case 'list':
                $sc = $schemas[$q['n']];
                echo '<p class="lead">' . e($sc['desc'] ?? '') . '</p>';
                echo render_list_editor($q['n'], $GLOBALS['posted_items'][$q['n']] ?? null);
                break;
            case 'subscribers': page_subscribers(); break;
            case 'inquiries': page_inquiries(); break;
            case 'contact': page_contact(); break;
            case 'calc': page_calc(); break;
            case 'media': page_media(); break;
            case 'account': page_account(); break;
            case 'mail': page_mail(); break;
        }
        ?>
    </main>
</div>
</body></html><?php
}
