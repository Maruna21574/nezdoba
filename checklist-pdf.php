<?php
require_once __DIR__ . '/inc/config.php';
require_once __DIR__ . '/inc/mailer.php';
$file = is_file(__DIR__ . '/data/checklist-custom.pdf') ? __DIR__ . '/data/checklist-custom.pdf' : __DIR__ . '/data/checklist-pred-stavbou.pdf';
// povolené: odkaz z e-mailu (podpísaný token, 30 dní) alebo stiahnutie hneď po vyplnení formulára (relácia, 1 h)
$byToken = isset($_GET['t']) && read_token((string)$_GET['t'], 'dl') !== null;
$bySession = !empty($_SESSION['dl_ok']) && time() - $_SESSION['dl_ok'] <= 3600;
if ((!$byToken && !$bySession) || !is_file($file)) {
    header('Location: poradna.php#checklist'); exit;
}
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="NEZDOBA-checklist-pred-stavbou.pdf"');
header('Content-Length: ' . filesize($file));
header('X-Robots-Tag: noindex');
readfile($file);
