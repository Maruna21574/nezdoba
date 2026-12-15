<?php
/** Nahrávanie a spracovanie obrázkov, videí a PDF + knižnica médií. */

const IMG_DIR = 'assets/img';
const VID_DIR = 'assets/video';
const IMG_EXT = ['jpg', 'jpeg', 'png', 'webp'];
/** Obrázky, ktoré majú vlastné „sloty“ (logo, portréty…) – v bežných výberoch fotiek sa neponúkajú. */
const IMG_HIDDEN = ['nezdoba-logo.png', 'og-image.jpg', 'hero-poster.jpg', 'portrait-founder.jpg', 'portrait-work.jpg'];

function media_images(): array
{
    $out = [];
    foreach (glob(path_in(IMG_DIR) . '/*') ?: [] as $f) {
        $n = basename($f);
        if (!is_file($f) || !in_array(strtolower(pathinfo($n, PATHINFO_EXTENSION)), IMG_EXT, true)) continue;
        $out[$n] = filemtime($f);
    }
    arsort($out);
    return array_keys($out);
}

function media_pickable_images(): array
{
    return array_values(array_filter(media_images(), fn($n) => !in_array($n, IMG_HIDDEN, true)));
}

function media_videos(): array
{
    $out = [];
    foreach (glob(path_in(VID_DIR) . '/*.mp4') ?: [] as $f) $out[basename($f)] = filemtime($f);
    arsort($out);
    return array_keys($out);
}

function media_posters(): array
{
    $out = [];
    foreach (glob(path_in(VID_DIR) . '/*.{jpg,jpeg,png,webp}', GLOB_BRACE) ?: [] as $f) $out[basename($f)] = filemtime($f);
    arsort($out);
    return array_keys($out);
}

function media_exists(string $dir, string $name): bool
{
    return preg_match('/^[\w.\-]+$/', $name) === 1 && is_file(path_in($dir) . '/' . $name);
}

/** Pole z $_FILES na ceste $top[...$path]; null ak nič nebolo vybrané. */
function upload_at(string $top, array $path): ?array
{
    if (!isset($_FILES[$top])) return null;
    $out = [];
    foreach (['name', 'type', 'tmp_name', 'error', 'size'] as $k) {
        $v = $_FILES[$top][$k] ?? null;
        foreach ($path as $p) {
            if (!is_array($v) || !isset($v[$p])) return null;
            $v = $v[$p];
        }
        $out[$k] = $v;
    }
    return ($out['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE ? null : $out;
}

function upload_error_text(int $code): string
{
    return match ($code) {
        UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Súbor je väčší, než povoľuje server (limit ' . human_size(upload_limit()) . ').',
        UPLOAD_ERR_PARTIAL => 'Súbor sa nahral len čiastočne – skúste to znova.',
        UPLOAD_ERR_NO_TMP_DIR, UPLOAD_ERR_CANT_WRITE => 'Server nedokázal súbor uložiť (dočasný priečinok).',
        default => 'Súbor sa nepodarilo nahrať.',
    };
}

function rand_name(string $prefix, string $ext): string
{
    return $prefix . date('Ymd') . '-' . bin2hex(random_bytes(3)) . '.' . $ext;
}

/**
 * Spracuje nahratý obrázok: overí typ, opraví orientáciu, zmenší a uloží (EXIF/GPS sa tým odstráni).
 * $o: dir, prefix, maxW, maxH, png (zachovať PNG s priehľadnosťou), cover [w,h] (orez presne na rozmer)
 * Vráti ['ok'=>true,'name'=>...] alebo ['ok'=>false,'err'=>...].
 */
function process_image_upload(array $u, array $o = []): array
{
    $o += ['dir' => IMG_DIR, 'prefix' => 'up-', 'maxW' => 2200, 'maxH' => 2200, 'png' => false, 'cover' => null];
    if ($u['error'] !== UPLOAD_ERR_OK) return ['ok' => false, 'err' => upload_error_text((int)$u['error'])];
    if (!is_uploaded_file($u['tmp_name'])) return ['ok' => false, 'err' => 'Neplatné nahratie súboru.'];
    if ($u['size'] > 25 * 1048576) return ['ok' => false, 'err' => 'Obrázok je príliš veľký (max. 25 MB).'];
    $info = @getimagesize($u['tmp_name']);
    $mime = $info['mime'] ?? '';
    $loaders = ['image/jpeg' => 'imagecreatefromjpeg', 'image/png' => 'imagecreatefrompng', 'image/webp' => 'imagecreatefromwebp'];
    if (!$info || !isset($loaders[$mime]) || !function_exists($loaders[$mime])) {
        return ['ok' => false, 'err' => 'Podporované sú obrázky JPG, PNG a WebP (súbor „' . $u['name'] . '“ nie je v tomto formáte).'];
    }
    [$w, $h] = $info;
    if ($w < 1 || $h < 1 || $w * $h > 60_000_000) return ['ok' => false, 'err' => 'Obrázok má neprimerané rozmery.'];
    @ini_set('memory_limit', '512M');
    $img = @$loaders[$mime]($u['tmp_name']);
    if (!$img) return ['ok' => false, 'err' => 'Obrázok sa nepodarilo načítať – je poškodený?'];

    if ($mime === 'image/jpeg' && function_exists('exif_read_data')) {
        $ex = @exif_read_data($u['tmp_name']);
        $rot = [3 => 180, 6 => -90, 8 => 90][$ex['Orientation'] ?? 1] ?? 0;
        if ($rot) { $r = imagerotate($img, $rot, 0); if ($r) { $img = $r; $w = imagesx($img); $h = imagesy($img); } }
    }

    if ($o['cover']) {                       // presný výrez (napr. 1200×630 pre zdieľanie)
        [$cw, $ch] = $o['cover'];
        $scale = max($cw / $w, $ch / $h);
        $sw = (int)round($cw / $scale); $sh = (int)round($ch / $scale);
        $sx = (int)(($w - $sw) / 2); $sy = (int)(($h - $sh) / 2);
        $dst = imagecreatetruecolor($cw, $ch);
        imagecopyresampled($dst, $img, 0, 0, $sx, $sy, $cw, $ch, $sw, $sh);
    } else {
        $scale = min(1, $o['maxW'] / $w, $o['maxH'] / $h);
        $nw = max(1, (int)round($w * $scale)); $nh = max(1, (int)round($h * $scale));
        $dst = imagecreatetruecolor($nw, $nh);
        $keepAlpha = $o['png'] && $mime !== 'image/jpeg';
        if ($keepAlpha) {
            imagealphablending($dst, false); imagesavealpha($dst, true);
            imagefill($dst, 0, 0, imagecolorallocatealpha($dst, 0, 0, 0, 127));
        } else {
            imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));
        }
        imagecopyresampled($dst, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);
    }
    imagedestroy($img);

    $dir = path_in($o['dir']);
    if (!is_dir($dir) || !is_writable($dir)) return ['ok' => false, 'err' => 'Priečinok ' . $o['dir'] . ' nie je zapisovateľný.'];
    $png = $o['png'] && !$o['cover'] && $mime !== 'image/jpeg';
    $name = rand_name($o['prefix'], $png ? 'png' : 'jpg');
    $ok = $png ? imagepng($dst, $dir . '/' . $name, 6) : imagejpeg($dst, $dir . '/' . $name, 86);
    imagedestroy($dst);
    if (!$ok) return ['ok' => false, 'err' => 'Obrázok sa nepodarilo uložiť.'];
    @chmod($dir . '/' . $name, 0644);
    return ['ok' => true, 'name' => $name];
}

function process_video_upload(array $u): array
{
    if ($u['error'] !== UPLOAD_ERR_OK) return ['ok' => false, 'err' => upload_error_text((int)$u['error'])];
    if (!is_uploaded_file($u['tmp_name'])) return ['ok' => false, 'err' => 'Neplatné nahratie súboru.'];
    $ext = strtolower(pathinfo((string)$u['name'], PATHINFO_EXTENSION));
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($u['tmp_name']);
    $head = (string)file_get_contents($u['tmp_name'], false, null, 4, 8);   // „ftyp“ = kontajner MP4
    if ($ext !== 'mp4' || strncmp((string)$mime, 'video/', 6) !== 0 || strncmp($head, 'ftyp', 4) !== 0) {
        return ['ok' => false, 'err' => 'Video musí byť vo formáte MP4 (H.264).'];
    }
    $dir = path_in(VID_DIR);
    if (!is_dir($dir) || !is_writable($dir)) return ['ok' => false, 'err' => 'Priečinok ' . VID_DIR . ' nie je zapisovateľný.'];
    $name = rand_name('up-', 'mp4');
    if (!move_uploaded_file($u['tmp_name'], $dir . '/' . $name)) return ['ok' => false, 'err' => 'Video sa nepodarilo uložiť.'];
    @chmod($dir . '/' . $name, 0644);
    return ['ok' => true, 'name' => $name];
}

function process_pdf_upload(array $u, string $destRel): array
{
    if ($u['error'] !== UPLOAD_ERR_OK) return ['ok' => false, 'err' => upload_error_text((int)$u['error'])];
    if (!is_uploaded_file($u['tmp_name'])) return ['ok' => false, 'err' => 'Neplatné nahratie súboru.'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($u['tmp_name']);
    if ($mime !== 'application/pdf' || strncmp((string)file_get_contents($u['tmp_name'], false, null, 0, 5), '%PDF-', 5) !== 0) {
        return ['ok' => false, 'err' => 'Súbor musí byť vo formáte PDF.'];
    }
    if (!move_uploaded_file($u['tmp_name'], path_in($destRel))) return ['ok' => false, 'err' => 'PDF sa nepodarilo uložiť (priečinok data/ nie je zapisovateľný?).'];
    return ['ok' => true, 'name' => basename($destRel)];
}

/** Text, v ktorom hľadáme použitie súboru (zdrojáky stránok + uložený obsah). */
function media_haystack(): string
{
    static $h = null;
    if ($h === null) {
        $h = '';
        foreach (array_merge(glob(NZ_ROOT . '/*.php') ?: [], glob(NZ_ROOT . '/inc/*.php') ?: []) as $f) $h .= file_get_contents($f);
        $h .= (string)@file_get_contents(store_file());
    }
    return $h;
}

function media_in_use(string $name): bool
{
    return str_contains(media_haystack(), $name);
}
