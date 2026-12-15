<?php
/**
 * Nastavenie / reset prihlasovacích údajov administrácie (len z príkazového riadka):
 *   php tools/set-admin.php <meno> <heslo>
 * Zapíše data/admin.json (heslo sa ukladá ako hash, súbor nie je v gite).
 */
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
if ($argc < 3) { fwrite(STDERR, "Použitie: php tools/set-admin.php <meno> <heslo>\n"); exit(1); }
[, $user, $pass] = $argv;
if (strlen($pass) < 10) { fwrite(STDERR, "Heslo musí mať aspoň 10 znakov.\n"); exit(1); }
$dir = __DIR__ . '/../data';
if (!is_dir($dir) || !is_writable($dir)) { fwrite(STDERR, "Priečinok data/ neexistuje alebo nie je zapisovateľný.\n"); exit(1); }
file_put_contents($dir . '/admin.json', json_encode(['user' => $user, 'hash' => password_hash($pass, PASSWORD_DEFAULT), 'changed' => date('c')], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), LOCK_EX);
echo "Hotovo – prihlasovacie meno: $user\n";
