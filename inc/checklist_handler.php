<?php
/** Spracovanie formulára „checklist za e-mail“: uloží odberateľa, pošle mu e-mail s odkazom a oznámi to majiteľovi. */
require_once __DIR__ . '/mailer.php';
require_once __DIR__ . '/spam.php';

function handle_checklist_post(array $CONTACT): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') return;
    $back = 'poradna.php#checklist';
    $fail = function (string $msg) use ($back) {
        $_SESSION['cl_flash'] = ['ok' => false, 'msg' => $msg];
        header('Location: ' . $back); exit;
    };
    if (!hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['csrf'] ?? '')) || ($_POST['website'] ?? '') !== '') $fail('Odoslanie sa nepodarilo. Obnovte stránku a skúste to znova.');
    if (time() - ($_SESSION['last_cl'] ?? 0) < 10) $fail('Skúste to prosím o chvíľu.');
    if (spam_too_fast() || spam_ip_limited('checklist', 5)) $fail('Príliš veľa pokusov. Skúste to prosím neskôr.');
    $email = trim((string)($_POST['email'] ?? ''));
    $email = mb_substr(preg_replace('/[\x00-\x1F]/', '', $email), 0, 160);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $fail('Zadajte platný e-mail.');
    if (empty($_POST['consent'])) $fail('Pre stiahnutie je potrebný súhlas so spracovaním e-mailu.');

    $source = preg_replace('/[^a-z0-9_-]/i', '', (string)($_POST['source'] ?? 'web'));
    $dir = __DIR__ . '/../data';
    if (is_dir($dir) && is_writable($dir)) {
        // rovnaký e-mail sa v zozname neopakuje
        $exists = false;
        foreach (@file($dir . '/odbery.log', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $l) {
            if (strcasecmp(explode(';', $l)[1] ?? '', $email) === 0) { $exists = true; break; }
        }
        if (!$exists) @file_put_contents($dir . '/odbery.log', date('Y-m-d H:i:s') . ";$email;$source;" . ($_SERVER['REMOTE_ADDR'] ?? '') . "\n", FILE_APPEND | LOCK_EX);
        if (!$exists) mail_owner_subscriber($email, $source);
    }
    mail_checklist($email);   // chyba odoslania nesmie zablokovať stiahnutie – zapíše sa do data/mail-errors.log

    $_SESSION['dl_ok'] = time();
    $_SESSION['last_cl'] = time();
    header('Location: checklist.php?ok=1'); exit;
}
