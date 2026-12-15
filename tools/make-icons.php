<?php
/** Vygeneruje favicony zo znaku „N“ v logu: php tools/make-icons.php */
$root = dirname(__DIR__);
$src = imagecreatefrompng($root . '/assets/img/nezdoba-logo.png');
// výrez samotného znaku (bez nápisu)
[$cx, $cy, $cw, $ch] = [325, 5, 535, 380];
function icon($src, $cx, $cy, $cw, $ch, int $size, float $pad): GdImage {
    $im = imagecreatetruecolor($size, $size);
    imagealphablending($im, true);
    $white = imagecolorallocate($im, 255, 255, 255);
    imagefill($im, 0, 0, $white);
    $inner = $size * (1 - 2 * $pad);
    $scale = min($inner / $cw, $inner / $ch);
    $w = (int)round($cw * $scale); $h = (int)round($ch * $scale);
    imagecopyresampled($im, $src, (int)(($size - $w) / 2), (int)(($size - $h) / 2), $cx, $cy, $w, $h, $cw, $ch);
    return $im;
}
function png($im): string { ob_start(); imagepng($im, null, 9); return ob_get_clean(); }
$out = $root . '/assets/img/';
$files = ['favicon-32.png' => [32, .06], 'apple-touch-icon.png' => [180, .14], 'icon-192.png' => [192, .12], 'icon-512.png' => [512, .12]];
foreach ($files as $n => [$s, $p]) file_put_contents($out . $n, png(icon($src, $cx, $cy, $cw, $ch, $s, $p)));
// favicon.ico (16, 32, 48 – PNG vo vnútri)
$sizes = [16, 32, 48]; $imgs = [];
foreach ($sizes as $s) $imgs[] = png(icon($src, $cx, $cy, $cw, $ch, $s, .05));
$ico = pack('vvv', 0, 1, count($sizes)); $off = 6 + 16 * count($sizes);
foreach ($sizes as $i => $s) { $ico .= pack('CCCCvvVV', $s, $s, 0, 0, 1, 32, strlen($imgs[$i]), $off); $off += strlen($imgs[$i]); }
file_put_contents($root . '/favicon.ico', $ico . implode('', $imgs));
echo "OK\n";
