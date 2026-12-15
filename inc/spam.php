<?php
/** Ochrana formulárov proti spamu: čas vyplnenia, limit podľa IP, filter obsahu. */

/** Zoznam časov odoslania z danej IP v poslednej hodine; vráti true, ak je limit prekročený (inak zapíše pokus). */
function spam_ip_limited(string $kind, int $max = 5, int $window = 3600): bool
{
    $dir = __DIR__ . '/../data';
    if (!is_dir($dir) || !is_writable($dir)) return false;
    $file = $dir . '/ratelimit.json';
    $key = $kind . ':' . hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . '|nz');
    $fh = @fopen($file, 'c+');
    if (!$fh) return false;
    flock($fh, LOCK_EX);
    $all = json_decode((string)stream_get_contents($fh), true);
    if (!is_array($all)) $all = [];
    $now = time();
    foreach ($all as $k => $times) {
        $all[$k] = array_values(array_filter((array)$times, fn($t) => $t > $now - $window));
        if (!$all[$k]) unset($all[$k]);
    }
    $limited = count($all[$key] ?? []) >= $max;
    if (!$limited) $all[$key][] = $now;
    ftruncate($fh, 0); rewind($fh);
    fwrite($fh, json_encode($all));
    flock($fh, LOCK_UN); fclose($fh);
    return $limited;
}

/** Odoslal bot príliš rýchlo po načítaní stránky? (človek vyplní formulár aspoň za pár sekúnd) */
function spam_too_fast(int $min = 3): bool
{
    return time() - (int)($_SESSION['csrf_t'] ?? 0) < $min;
}

/** Vyzerá text ako spam? (viac odkazov, typické spamové frázy, samé veľké písmená) */
function spam_looks_like_spam(string ...$texts): bool
{
    $t = implode(' ', $texts);
    if (preg_match_all('~https?://|www\.|\[url~i', $t) > 1) return true;
    if (preg_match('~\b(viagra|cialis|casino|crypto|bitcoin|forex|seo services|backlinks?|porn|loan|payday|telegram|whatsapp me)\b~i', $t)) return true;
    if (preg_match('~[\x{0400}-\x{04FF}\x{4E00}-\x{9FFF}]{8,}~u', $t)) return true; // azbuka / čínština – web je slovenský
    return false;
}
