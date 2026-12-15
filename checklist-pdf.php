<?php
require_once __DIR__ . '/inc/config.php';
$file = is_file(__DIR__ . '/data/checklist-custom.pdf') ? __DIR__ . '/data/checklist-custom.pdf' : __DIR__ . '/data/checklist-pred-stavbou.pdf';
if (empty($_SESSION['dl_ok']) || time() - $_SESSION['dl_ok'] > 3600 || !is_file($file)) {
    header('Location: poradna.php#checklist'); exit;
}
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="NEZDOBA-checklist-pred-stavbou.pdf"');
header('Content-Length: ' . filesize($file));
header('X-Robots-Tag: noindex');
readfile($file);
