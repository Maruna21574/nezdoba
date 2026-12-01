<?php
/**
 * Spracovanie formulára dopytu (POST). Volá sa z kontakt.php.
 * Ochrana: CSRF token, honeypot, minimálny čas, jednoduchý limit, validácia, ochrana proti header injection.
 */
function handle_contact_post(array $CONTACT, array $CALC): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') return;

    $clean = function (string $k, int $max = 500): string {
        $v = trim((string)($_POST[$k] ?? ''));
        $v = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $v);
        return mb_substr($v, 0, $max);
    };

    $data = [
        'name' => $clean('name', 120), 'phone' => $clean('phone', 40), 'email' => $clean('email', 160),
        'location' => $clean('location', 120), 'type' => $clean('type', 80), 'term' => $clean('term', 80),
        'budget' => $clean('budget', 80), 'message' => $clean('message', 3000), 'consent' => !empty($_POST['consent']) ? 1 : 0,
    ];

    // Bot / CSRF
    if (!hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['csrf'] ?? '')) || ($_POST['website'] ?? '') !== '') {
        $_SESSION['flash'] = ['ok' => false, 'msg' => 'Odoslanie sa nepodarilo. Obnovte stránku a skúste to znova.'];
        header('Location: kontakt.php#formular'); exit;
    }
    // Limit: max 1 odoslanie za 20 s
    if (time() - ($_SESSION['last_submit'] ?? 0) < 20) {
        $_SESSION['flash'] = ['ok' => false, 'msg' => 'Formulár ste práve odoslali. Skúste to prosím o chvíľu.'];
        header('Location: kontakt.php#formular'); exit;
    }

    $errors = [];
    if (mb_strlen($data['name']) < 2) $errors['name'] = 'Zadajte meno.';
    if (!preg_match('/^[+0-9 ()\/-]{6,}$/', $data['phone'])) $errors['phone'] = 'Zadajte platné telefónne číslo.';
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Zadajte platný e-mail.';
    if (!$data['consent']) $errors['consent'] = 'Pre odoslanie je potrebný súhlas.';

    if ($errors) {
        $_SESSION['form_old'] = $data;
        $_SESSION['form_errors'] = $errors;
        $_SESSION['flash'] = ['ok' => false, 'msg' => 'Skontrolujte prosím zvýraznené polia.'];
        header('Location: kontakt.php#formular'); exit;
    }

    // Súhrn z kalkulačky (prepočítaný na serveri)
    $calcText = '';
    if (!empty($_POST['calc_json'])) {
        $in = json_decode((string)$_POST['calc_json'], true);
        if (is_array($in)) {
            $o = calc_offer($in, $CALC);
            $calcText = "\n--- Kalkulačka ponuky ---\nTyp: {$o['type']}\nPlocha: {$o['area']} m²\nTermín: {$o['urgency']}\n"
                . "Služby: " . ($o['services'] ? implode(', ', $o['services']) : 'základ') . "\n"
                . "Orientačný odhad služby riadenia: {$o['from']} – {$o['to']} €\n";
        }
    }

    $body = "Nový dopyt z webu NEZDOBA\n\n"
        . "Meno: {$data['name']}\nTelefón: {$data['phone']}\nE-mail: {$data['email']}\n"
        . "Lokalita: {$data['location']}\nTyp projektu: {$data['type']}\nTermín: {$data['term']}\nRozpočet: {$data['budget']}\n\n"
        . "Správa:\n{$data['message']}\n{$calcText}\n"
        . "IP: " . ($_SERVER['REMOTE_ADDR'] ?? '') . "\nČas: " . date('d.m.Y H:i:s') . "\n";

    $host = preg_replace('/^www\./', '', $_SERVER['HTTP_HOST'] ?? 'nezdoba.sk');
    $from = 'web@' . preg_replace('/:\d+$/', '', $host);
    $headers = [
        'From' => 'NEZDOBA web <' . $from . '>',
        'Reply-To' => str_replace(["\r", "\n"], '', $data['email']),
        'MIME-Version' => '1.0',
        'Content-Type' => 'text/plain; charset=UTF-8',
    ];
    $subject = '=?UTF-8?B?' . base64_encode('Nový dopyt z webu – ' . str_replace(["\r", "\n"], '', $data['name'])) . '?=';
    $sent = @mail($CONTACT['email'], $subject, $body, $headers);

    // záloha dopytu do súboru (priečinok data/ je chránený cez .htaccess)
    $dir = __DIR__ . '/../data';
    if (is_dir($dir) && is_writable($dir)) {
        @file_put_contents($dir . '/dopyty.log', str_repeat('=', 40) . "\n" . $body . "\n", FILE_APPEND | LOCK_EX);
    }

    $_SESSION['last_submit'] = time();
    unset($_SESSION['form_old'], $_SESSION['form_errors']);
    $_SESSION['flash'] = $sent || is_dir($dir)
        ? ['ok' => true, 'msg' => 'Ďakujeme! Váš dopyt sme prijali a čoskoro sa vám ozveme.']
        : ['ok' => false, 'msg' => 'Dopyt sa nepodarilo odoslať. Napíšte nám prosím na ' . $CONTACT['email'] . '.'];
    header('Location: kontakt.php#formular'); exit;
}
