<?php
/**
 * E-maily: odosielanie (SMTP / PHP mail() / súbor pre testovanie), HTML šablóny a podpísané odkazy.
 * Texty šablón sú v t('mail.*') – klient ich upravuje v admine (Texty stránok → E-maily).
 * Nastavenia odosielania sú v data/mail.json (mimo gitu; obsahuje heslo k SMTP).
 */

/* ============================ nastavenia ============================ */

function mail_host(): string
{
    return preg_replace('/^www\./', '', preg_replace('/:\d+$/', '', strtolower(parse_url(SITE_URL, PHP_URL_HOST) ?: 'nezdoba.sk')));
}

function mail_settings_file(): string { return NZ_ROOT . '/data/mail.json'; }

function mail_settings(): array
{
    $d = json_decode((string)@file_get_contents(mail_settings_file()), true);
    $d = is_array($d) ? $d : [];
    return $d + [
        'driver' => 'mail',                    // mail | smtp | file
        'from_email' => '', 'from_name' => 'NEZDOBA',
        'smtp_host' => '', 'smtp_port' => 587, 'smtp_secure' => 'tls',   // tls (STARTTLS) | ssl | none
        'smtp_user' => '', 'smtp_pass' => '',
        'customer_mails' => true,              // posielať zákazníkom potvrdenia
    ];
}

function mail_from_email(array $c): string
{
    $e = trim((string)$c['from_email']);
    return filter_var($e, FILTER_VALIDATE_EMAIL) ? $e : 'web@' . mail_host();
}

function mail_log_error(string $msg): void
{
    $f = NZ_ROOT . '/data/mail-errors.log';
    if (is_file($f) && filesize($f) > 100000) @file_put_contents($f, '');
    @file_put_contents($f, date('Y-m-d H:i:s') . ' ' . str_replace(["\r", "\n"], ' ', $msg) . "\n", FILE_APPEND | LOCK_EX);
}

/* ============================ odosielanie ============================ */

function mail_clean_header(string $s): string { return trim(str_replace(["\r", "\n", "\0"], ' ', $s)); }

function mail_encode_word(string $s): string
{
    return preg_match('/^[\x20-\x7E]*$/', $s) ? $s : '=?UTF-8?B?' . base64_encode($s) . '?=';
}

function mail_addr(string $email, string $name = ''): string
{
    $email = mail_clean_header($email);
    return $name !== '' ? mail_encode_word(mail_clean_header($name)) . ' <' . $email . '>' : $email;
}

/**
 * Pošle e-mail. $m: to, to_name, subject, html, text, reply_to, list_unsub (URL)
 * Vráti null pri úspechu, inak text chyby (zároveň sa zapíše do data/mail-errors.log).
 */
function send_mail(array $m): ?string
{
    if (array_key_exists('__mail_capture', $GLOBALS)) { $GLOBALS['__mail_capture'] = $m; return null; }   // náhľad v admine – nič sa neodosiela
    $c = mail_settings();
    $to = mail_clean_header((string)$m['to']);
    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) return 'Neplatná adresa príjemcu.';
    $from = mail_from_email($c);
    $fromName = $c['from_name'] ?: 'NEZDOBA';
    $b = 'nz' . bin2hex(random_bytes(8));
    $subject = mail_encode_word(mail_clean_header((string)$m['subject']));
    $text = (string)($m['text'] ?? strip_tags((string)$m['html']));
    $chunk = fn(string $s) => chunk_split(base64_encode($s), 76, "\r\n");

    $h = [
        'Date: ' . date('r'),
        'From: ' . mail_addr($from, $fromName),
        'To: ' . mail_addr($to, (string)($m['to_name'] ?? '')),
        'Subject: ' . $subject,
        'Message-ID: <' . bin2hex(random_bytes(10)) . '@' . mail_host() . '>',
        'MIME-Version: 1.0',
        'X-Mailer: NEZDOBA',
        'Content-Type: multipart/alternative; boundary="' . $b . '"',
    ];
    if (!empty($m['reply_to']) && filter_var($m['reply_to'], FILTER_VALIDATE_EMAIL)) $h[] = 'Reply-To: ' . mail_addr((string)$m['reply_to'], (string)($m['reply_name'] ?? ''));
    if (!empty($m['list_unsub'])) { $h[] = 'List-Unsubscribe: <' . mail_clean_header($m['list_unsub']) . '>'; $h[] = 'List-Unsubscribe-Post: List-Unsubscribe=One-Click'; }
    $body = "--$b\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n" . $chunk($text)
          . "--$b\r\nContent-Type: text/html; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n" . $chunk((string)$m['html'])
          . "--$b--\r\n";

    $err = null;
    switch ($c['driver']) {
        case 'smtp':
            $err = smtp_send($c, $from, $to, implode("\r\n", $h) . "\r\n\r\n" . $body);
            break;
        case 'file':
            $dir = NZ_ROOT . '/data/outbox';
            if (!is_dir($dir)) @mkdir($dir, 0775, true);
            $ok = @file_put_contents($dir . '/' . date('Ymd-His') . '-' . bin2hex(random_bytes(3)) . '.eml', implode("\r\n", $h) . "\r\n\r\n" . $body);
            if ($ok === false) $err = 'Nepodarilo sa zapísať do data/outbox/.';
            break;
        default:   // PHP mail()
            $hh = array_values(array_filter($h, fn($x) => !preg_match('/^(To|Subject): /', $x)));
            $ok = @mail($to, $subject, $body, implode("\r\n", $hh), '-f' . $from);
            if (!$ok) $err = 'Funkcia mail() zlyhala – server e-mail neodoslal. Nastavte odosielanie cez SMTP.';
    }
    if ($err) mail_log_error("[$to] {$m['subject']} → $err");
    return $err;
}

function smtp_read($fp): array
{
    $reply = ''; $code = 0;
    while (($line = fgets($fp, 1024)) !== false) {
        $reply .= $line;
        $code = (int)substr($line, 0, 3);
        if (strlen($line) < 4 || $line[3] !== '-') break;
    }
    return [$code, trim($reply)];
}

function smtp_cmd($fp, string $cmd, array $ok): ?string
{
    if ($cmd !== '') fwrite($fp, $cmd . "\r\n");
    [$code, $reply] = smtp_read($fp);
    return in_array($code, $ok, true) ? null : 'SMTP: ' . ($reply ?: 'server neodpovedá');
}

function smtp_send(array $c, string $from, string $to, string $message): ?string
{
    $host = trim((string)$c['smtp_host']);
    $port = (int)$c['smtp_port'];
    if ($host === '' || $port < 1) return 'SMTP server nie je nastavený.';
    $secure = $c['smtp_secure'];
    $ctx = stream_context_create(['ssl' => ['verify_peer' => !in_array($host, ['127.0.0.1', 'localhost'], true), 'verify_peer_name' => !in_array($host, ['127.0.0.1', 'localhost'], true), 'SNI_enabled' => true]]);
    $fp = @stream_socket_client(($secure === 'ssl' ? 'ssl://' : 'tcp://') . $host . ':' . $port, $en, $es, 15, STREAM_CLIENT_CONNECT, $ctx);
    if (!$fp) return "SMTP: nepodarilo sa pripojiť na $host:$port ($es)";
    stream_set_timeout($fp, 20);
    $domain = mail_host();
    try {
        if ($e = smtp_cmd($fp, '', [220])) return $e;
        if ($e = smtp_cmd($fp, "EHLO $domain", [250])) return $e;
        if ($secure === 'tls') {
            if ($e = smtp_cmd($fp, 'STARTTLS', [220])) return $e;
            if (!@stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) return 'SMTP: šifrované spojenie (STARTTLS) sa nepodarilo nadviazať.';
            if ($e = smtp_cmd($fp, "EHLO $domain", [250])) return $e;
        }
        if ($c['smtp_user'] !== '') {
            if ($e = smtp_cmd($fp, 'AUTH LOGIN', [334])) return $e;
            if ($e = smtp_cmd($fp, base64_encode($c['smtp_user']), [334])) return $e;
            if ($e = smtp_cmd($fp, base64_encode($c['smtp_pass']), [235])) return 'SMTP: prihlásenie zlyhalo – skontrolujte meno a heslo.';
        }
        if ($e = smtp_cmd($fp, "MAIL FROM:<$from>", [250])) return $e;
        if ($e = smtp_cmd($fp, "RCPT TO:<$to>", [250, 251])) return $e;
        if ($e = smtp_cmd($fp, 'DATA', [354])) return $e;
        $data = preg_replace('/^\./m', '..', str_replace(["\r\n", "\r"], "\n", $message));
        fwrite($fp, str_replace("\n", "\r\n", $data) . "\r\n.\r\n");
        if ($e = smtp_cmd($fp, '', [250])) return $e;
        smtp_cmd($fp, 'QUIT', [221]);
    } finally {
        fclose($fp);
    }
    return null;
}

/* ============================ podpísané odkazy ============================ */

function mail_secret(): string
{
    $f = NZ_ROOT . '/data/secret.key';
    if (!is_file($f)) @file_put_contents($f, bin2hex(random_bytes(32)), LOCK_EX);
    $s = trim((string)@file_get_contents($f));
    return $s !== '' ? $s : hash('sha256', NZ_ROOT . php_uname());
}

function b64u(string $s): string { return rtrim(strtr(base64_encode($s), '+/', '-_'), '='); }
function b64u_dec(string $s): string { return (string)base64_decode(strtr($s, '-_', '+/')); }

function make_token(string $email, string $purpose, int $ttl): string
{
    $p = b64u(json_encode(['e' => $email, 'p' => $purpose, 'x' => time() + $ttl]));
    return $p . '.' . b64u(hash_hmac('sha256', $p, mail_secret(), true));
}

/** Vráti e-mail z platného tokenu daného účelu, inak null. */
function read_token(string $token, string $purpose): ?string
{
    [$p, $sig] = array_pad(explode('.', $token, 2), 2, '');
    if ($p === '' || !hash_equals(b64u(hash_hmac('sha256', $p, mail_secret(), true)), $sig)) return null;
    $d = json_decode(b64u_dec($p), true);
    if (!is_array($d) || ($d['p'] ?? '') !== $purpose || ($d['x'] ?? 0) < time() || !filter_var($d['e'] ?? '', FILTER_VALIDATE_EMAIL)) return null;
    return $d['e'];
}

/** Odstráni e-mail zo zoznamu odberateľov (odhlásenie z newslettra). */
function subscriber_remove(string $email): int
{
    $f = NZ_ROOT . '/data/odbery.log';
    if (!is_file($f)) return 0;
    $fh = fopen($f, 'c+');
    if (!$fh) return 0;
    flock($fh, LOCK_EX);
    $lines = array_values(array_filter(preg_split('/\R/', stream_get_contents($fh)), fn($l) => $l !== ''));
    $keep = array_values(array_filter($lines, fn($l) => strcasecmp(explode(';', $l)[1] ?? '', $email) !== 0));
    $removed = count($lines) - count($keep);
    if ($removed) { ftruncate($fh, 0); rewind($fh); fwrite($fh, $keep ? implode("\n", $keep) . "\n" : ''); }
    flock($fh, LOCK_UN);
    fclose($fh);
    return $removed;
}

/* ============================ šablóny ============================ */

/** {meno} → hodnota (už ošetrená pre HTML). */
function mail_fill(string $text, array $vars, bool $html = true): string
{
    $out = $html ? e($text) : $text;
    foreach ($vars as $k => $v) $out = str_replace('{' . $k . '}', $html ? e($v) : (string)$v, $out);
    return $out;
}

function mail_p(string $s): string
{
    return '<p style="margin:0 0 16px;font-size:16px;line-height:1.6;color:#2b3235">' . $s . '</p>';
}

function mail_button(string $url, string $label, bool $primary = true): string
{
    $bg = $primary ? '#ef6b35' : '#202629';
    return '<table role="presentation" cellpadding="0" cellspacing="0" style="display:inline-table;margin:4px 8px 12px 0"><tr><td style="background:' . $bg . ';border-radius:10px"><a href="' . e($url) . '" style="display:inline-block;padding:14px 26px;font-size:16px;font-weight:700;color:#ffffff;text-decoration:none">' . e($label) . '</a></td></tr></table>';
}

/** Tabuľka „popis: hodnota“. */
function mail_table(array $rows): string
{
    $h = '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:6px 0 20px;border:1px solid #e3e5e3;border-radius:10px;border-collapse:separate;overflow:hidden">';
    foreach ($rows as $label => $val) {
        if ($val === '' || $val === null) continue;
        $h .= '<tr><td style="padding:10px 14px;background:#f7f7f4;border-bottom:1px solid #e9ebe9;font-size:13px;color:#667075;width:36%;vertical-align:top">' . e($label) . '</td>'
            . '<td style="padding:10px 14px;border-bottom:1px solid #e9ebe9;font-size:15px;color:#202629;vertical-align:top">' . nl2br(e((string)$val)) . '</td></tr>';
    }
    return $h . '</table>';
}

/** Obal e-mailu so značkovou hlavičkou a pätičkou. */
function mail_layout(string $title, string $contentHtml, string $preheader = '', string $footerHtml = ''): string
{
    global $CONTACT;
    $contactLine = e($CONTACT['company']) . ' · IČO ' . e($CONTACT['ico']) . ' · ' . e($CONTACT['city'])
        . ' · <a href="mailto:' . e($CONTACT['email']) . '" style="color:#667075">' . e($CONTACT['email']) . '</a>'
        . (!empty($CONTACT['phone']) ? ' · ' . e($CONTACT['phone']) : '');
    return '<!doctype html><html lang="sk"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>' . e($title) . '</title></head>'
        . '<body style="margin:0;padding:0;background:#f4f3ef;font-family:Arial,Helvetica,sans-serif;color:#202629">'
        . '<span style="display:none;max-height:0;overflow:hidden;opacity:0">' . e($preheader) . '</span>'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f3ef"><tr><td align="center" style="padding:24px 12px">'
        . '<table role="presentation" width="600" cellpadding="0" cellspacing="0" style="width:100%;max-width:600px;background:#ffffff;border-radius:14px;overflow:hidden">'
        . '<tr><td style="background:#202629;padding:18px 32px"><table role="presentation" cellpadding="0" cellspacing="0"><tr>'
        . '<td style="padding-right:14px"><a href="' . e(SITE_URL) . '/"><img src="' . e(SITE_URL . '/' . ltrim(slot('logo', 'assets/img/nezdoba-logo.png'), '/')) . '" alt="NEZDOBA" height="52" style="display:block;height:52px;width:auto;border:0;border-radius:8px;background:#ffffff"></a></td>'
        . '<td style="font-size:13px;color:#aeb8bb">' . e(t('mail.common.tagline', 'Riadená výstavba · Martin a Žilinský kraj')) . '</td></tr></table></td></tr>'
        . '<tr><td style="height:4px;background:#ef6b35;line-height:4px;font-size:0">&nbsp;</td></tr>'
        . '<tr><td style="padding:32px 32px 14px"><h1 style="margin:0 0 18px;font-size:24px;line-height:1.3;color:#202629">' . e($title) . '</h1>' . $contentHtml . '</td></tr>'
        . '<tr><td style="padding:6px 32px 28px;font-size:13px;line-height:1.55;color:#667075;border-top:1px solid #eceeec">'
        . '<p style="margin:16px 0 4px;color:#202629;font-weight:700">' . e(t('mail.common.signature', 'Tím NEZDOBA')) . '</p>'
        . ($footerHtml !== '' ? '<p style="margin:10px 0 0">' . $footerHtml . '</p>' : '')
        . '<p style="margin:10px 0 0;color:#8a979c">' . $contactLine . '</p></td></tr>'
        . '</table></td></tr></table></body></html>';
}

function mail_plain(string $title, array $paragraphs, array $links = []): string
{
    $t = $title . "\n" . str_repeat('=', mb_strlen($title)) . "\n\n" . implode("\n\n", $paragraphs) . "\n";
    foreach ($links as $label => $url) $t .= "\n$label: $url";
    return $t . "\n\n-- \n" . t('mail.common.signature', 'Tím NEZDOBA') . "\n" . SITE_URL . "\n";
}

/* ---------- konkrétne správy ---------- */

/** Potvrdenie zákazníkovi po dopyte. */
function mail_customer_reply(array $d, ?array $calc): ?string
{
    if (!mail_settings()['customer_mails'] && empty($GLOBALS['__force_customer'])) return null;
    $first = explode(' ', trim($d['name']))[0] ?: $d['name'];
    $v = ['meno' => $first];
    $title = mail_fill(t('mail.reply.title', 'Ďakujeme, {meno}!'), $v, false);
    $t1 = t('mail.reply.text1', 'Váš dopyt sme prijali. Ozveme sa vám spravidla do 1 pracovného dňa a dohodneme nezáväzný úvodný call (0 €).');
    $t2 = t('mail.reply.text2', 'Medzitým si môžete prečítať praktické články v našej Poradni alebo si v kalkulačke vyskladať orientačnú ponuku.');
    $rows = ['Typ projektu' => $d['type'], 'Lokalita' => $d['location'], 'Plánovaný termín' => $d['term'], 'Správa' => $d['message']];
    if ($calc) $rows['Orientačný odhad riadenia'] = $calc['from'] . ' – ' . $calc['to'] . ' € (bez DPH, nezáväzné)';
    $html = mail_p(mail_fill($t1, $v)) . mail_p(mail_fill($t2, $v))
        . '<p style="margin:22px 0 6px;font-size:14px;font-weight:700;color:#202629">' . e(t('mail.reply.summary', 'Zhrnutie vášho dopytu')) . '</p>' . mail_table($rows)
        . mail_button(SITE_URL . '/poradna.php', t('mail.reply.btn', 'Prečítať články v Poradni'), false);
    $text = mail_plain($title, [mail_fill($t1, $v, false), mail_fill($t2, $v, false)], ['Poradňa' => SITE_URL . '/poradna.php']);
    return send_mail(['to' => $d['email'], 'to_name' => $d['name'], 'subject' => mail_fill(t('mail.reply.subject', 'Ďakujeme za váš dopyt – NEZDOBA'), $v, false),
        'html' => mail_layout($title, $html, mb_substr($t1, 0, 110)), 'text' => $text]);
}

/** Oznámenie majiteľovi o novom dopyte (s tlačidlami Odpovedať / Zavolať). */
function mail_owner_inquiry(array $d, ?array $calc, string $ip): ?string
{
    global $CONTACT;
    $rows = ['Meno' => $d['name'], 'E-mail' => $d['email'], 'Telefón' => $d['phone'], 'Lokalita' => $d['location'], 'Typ projektu' => $d['type'],
        'Termín' => $d['term'], 'Rozpočet' => $d['budget'], 'Správa' => $d['message']];
    if ($calc) {
        $rows['Kalkulačka – typ'] = $calc['type'] . ', ' . $calc['area'] . ' m²';
        $rows['Kalkulačka – služby'] = $calc['services'] ? implode(', ', $calc['services']) : 'základ';
        $rows['Kalkulačka – termín'] = $calc['urgency'];
        $rows['Kalkulačka – odhad'] = $calc['from'] . ' – ' . $calc['to'] . ' €';
    }
    $rows['Čas'] = date('d.m.Y H:i'); $rows['IP adresa'] = $ip;
    $v = ['meno' => $d['name']];
    $html = mail_p(e(t('mail.owner.intro', 'Cez kontaktný formulár na webe prišiel nový dopyt.'))) . mail_table($rows)
        . mail_button('mailto:' . $d['email'] . '?subject=' . rawurlencode('Váš dopyt – NEZDOBA'), t('mail.owner.btn_reply', 'Odpovedať e-mailom'))
        . ($d['phone'] ? mail_button('tel:' . preg_replace('/\s+/', '', $d['phone']), t('mail.owner.btn_call', 'Zavolať') . ' ' . $d['phone'], false) : '');
    $plain = "Nový dopyt z webu NEZDOBA\n\n";
    foreach ($rows as $k => $val) if ($val !== '') $plain .= "$k: $val\n";
    return send_mail(['to' => $CONTACT['email'], 'subject' => mail_fill(t('mail.owner.subject', 'Nový dopyt z webu – {meno}'), $v, false),
        'html' => mail_layout(t('mail.owner.title', 'Nový dopyt z webu'), $html, $d['name'] . ' · ' . $d['email']), 'text' => $plain, 'reply_to' => $d['email'], 'reply_name' => $d['name']]);
}

/** E-mail s checklistom pre odberateľa (odkaz na stiahnutie + odhlásenie). */
function mail_checklist(string $email): ?string
{
    $dl = SITE_URL . '/checklist-pdf.php?t=' . make_token($email, 'dl', 30 * 86400);
    $un = SITE_URL . '/unsubscribe.php?t=' . make_token($email, 'unsub', 5 * 365 * 86400);
    $t1 = t('mail.cl.text1', 'Ďakujeme za záujem. Prehľadný zoznam 40 vecí, ktoré treba skontrolovať pred stavbou, si stiahnete tlačidlom nižšie. Odkaz platí 30 dní.');
    $t2 = t('mail.cl.text2', 'Odporúčame ho vytlačiť a odškrtávať si položky. Ak si pri niektorej nebudete istí, ozvite sa – prejdeme ju spoločne na nezáväznom calle.');
    $title = t('mail.cl.title', 'Váš checklist je pripravený');
    $unsubText = t('mail.cl.unsub', 'Tento e-mail ste dostali, pretože ste si na našom webe stiahli checklist a súhlasili s občasnými tipmi k stavbe.');
    $html = mail_p(e($t1)) . mail_p(e($t2)) . mail_button($dl, t('mail.cl.btn', 'Stiahnuť checklist (PDF)'))
        . mail_button(SITE_URL . '/kontakt.php#formular', t('mail.cl.btn2', 'Dohodnúť nezáväzný call'), false);
    $foot = e($unsubText) . ' <a href="' . e($un) . '" style="color:#667075">' . e(t('mail.cl.unsub_link', 'Odhlásiť odber')) . '</a>';
    return send_mail(['to' => $email, 'subject' => t('mail.cl.subject', 'Váš checklist pred začiatkom stavby – NEZDOBA'), 'list_unsub' => $un,
        'html' => mail_layout($title, $html, mb_substr($t1, 0, 110), $foot),
        'text' => mail_plain($title, [$t1, $t2, $unsubText], ['Stiahnuť checklist' => $dl, 'Odhlásiť odber' => $un])]);
}

function mail_owner_subscriber(string $email, string $source): ?string
{
    global $CONTACT;
    $html = mail_p(e(t('mail.owner_sub.intro', 'Niekto si na webe stiahol checklist a prihlásil sa na odber tipov.'))) . mail_table(['E-mail' => $email, 'Zdroj' => $source, 'Čas' => date('d.m.Y H:i')]);
    return send_mail(['to' => $CONTACT['email'], 'subject' => t('mail.owner_sub.subject', 'Nový záujemca o checklist'),
        'html' => mail_layout(t('mail.owner_sub.title', 'Nový odberateľ'), $html, $email), 'text' => "Nový záujemca o checklist\nE-mail: $email\nZdroj: $source\nČas: " . date('d.m.Y H:i') . "\n", 'reply_to' => $email]);
}

/** Skúšobný e-mail z admina. */
function mail_test(string $to): ?string
{
    $c = mail_settings();
    $way = ['mail' => 'PHP mail()', 'smtp' => 'SMTP (' . $c['smtp_host'] . ')', 'file' => 'Len súbor (testovanie)'][$c['driver']] ?? $c['driver'];
    $html = mail_p(e('Ak čítate túto správu, odosielanie e-mailov z webu funguje správne.'))
        . mail_table(['Spôsob odosielania' => $way, 'Odosielateľ' => mail_from_email($c), 'Čas' => date('d.m.Y H:i:s')]);
    return send_mail(['to' => $to, 'subject' => 'Skúšobný e-mail z webu NEZDOBA',
        'html' => mail_layout('Skúšobný e-mail', $html, 'Odosielanie funguje'), 'text' => "Skúšobný e-mail z webu NEZDOBA.\nOdosielanie funguje.\n"]);
}

/** Náhľad e-mailu v admine (vzorové dáta, nič sa neodosiela). Vypíše HTML a skončí. */
function mail_preview(string $which): never
{
    $GLOBALS['__mail_capture'] = null;
    $d = ['name' => 'Ján Novák', 'email' => 'jan.novak@example.com', 'phone' => '+421 900 123 456', 'location' => 'Žilina', 'type' => 'Rodinný dom', 'term' => 'jar 2027', 'budget' => '180 000 €', 'message' => 'Dobrý deň, plánujeme stavbu rodinného domu a hľadáme niekoho, kto by koordinoval dodávateľov.'];
    $calc = ['from' => 790, 'to' => 1190, 'type' => 'Rodinný dom', 'area' => 140, 'urgency' => 'Štandardný termín', 'services' => ['Harmonogram a plán etáp', 'Rozpočtový prehľad a kontrola']];
    $c = mail_settings();
    $orig = $c['customer_mails'];
    match ($which) {
        'owner' => mail_owner_inquiry($d, $calc, '203.0.113.7'),
        'checklist' => mail_checklist('jan.novak@example.com'),
        'owner_sub' => mail_owner_subscriber('jan.novak@example.com', 'poradna'),
        default => (function () use ($d, $calc) { $GLOBALS['__force_customer'] = true; mail_customer_reply($d, $calc); })(),
    };
    $m = $GLOBALS['__mail_capture'];
    unset($GLOBALS['__mail_capture']);
    header('Content-Type: text/html; charset=utf-8');
    header('X-Frame-Options: SAMEORIGIN');
    header("Content-Security-Policy: default-src 'none'; style-src 'unsafe-inline'; img-src data:; frame-ancestors 'self'");
    echo $m ? $m['html'] : '<p style="font-family:sans-serif;padding:20px">Náhľad nie je k dispozícii (potvrdenia zákazníkom sú vypnuté).</p>';
    exit;
}