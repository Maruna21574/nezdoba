<?php
/** Spracovanie formulára „checklist za e-mail“. Uloží e-mail do data/odbery.log a sprístupní PDF v rámci relácie. */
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
    $email = trim((string)($_POST['email'] ?? ''));
    $email = mb_substr(preg_replace('/[\x00-\x1F]/', '', $email), 0, 160);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $fail('Zadajte platný e-mail.');
    if (empty($_POST['consent'])) $fail('Pre stiahnutie je potrebný súhlas so spracovaním e-mailu.');

    $source = preg_replace('/[^a-z0-9_-]/i', '', (string)($_POST['source'] ?? 'web'));
    $dir = __DIR__ . '/../data';
    if (is_dir($dir) && is_writable($dir)) {
        @file_put_contents($dir . '/odbery.log', date('Y-m-d H:i:s') . ";$email;$source;" . ($_SERVER['REMOTE_ADDR'] ?? '') . "\n", FILE_APPEND | LOCK_EX);
    }
    $host = preg_replace('/^www\./', '', $_SERVER['HTTP_HOST'] ?? 'nezdoba.sk');
    $headers = ['From' => 'NEZDOBA web <web@' . preg_replace('/:\d+$/', '', $host) . '>', 'Content-Type' => 'text/plain; charset=UTF-8'];
    @mail($CONTACT['email'], '=?UTF-8?B?' . base64_encode('Nový záujemca o checklist') . '?=', "E-mail: $email\nZdroj: $source\nČas: " . date('d.m.Y H:i:s') . "\n", $headers);

    $_SESSION['dl_ok'] = time();
    $_SESSION['last_cl'] = time();
    header('Location: checklist.php?ok=1'); exit;
}
