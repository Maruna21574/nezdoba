<?php
/**
 * NEZDOBA – základná konfigurácia webu.
 * Upravte kontaktné údaje, e-mail pre dopyty a koeficienty kalkulačky.
 */

require_once __DIR__ . '/store.php';

// Admin má vlastnú reláciu (admin/bootstrap.php), preto sa tu nespúšťa.
if (!defined('NZ_ADMIN') && session_status() === PHP_SESSION_NONE) {
    session_start();
}

const SITE_NAME   = 'NEZDOBA';
const SITE_TAGLINE = 'Riadená výstavba';
// Adresa webu sa berie z aktuálnej domény (nezdoba.sk, testovacia subdoména…), aby OG obrázok a kanonické adresy mierili vždy na správne miesto.
$__host = strtolower(preg_replace('/[^a-z0-9.:-]/i', '', (string)($_SERVER['HTTP_HOST'] ?? 'nezdoba.sk')));
define('SITE_URL', (preg_match('/^(localhost|127\.|.*\.test$)/', $__host) ? 'http://' : 'https://') . $__host);

// Kontakty – DOPLŇTE reálne údaje (telefón je zatiaľ prázdny, aby sa nezobrazoval vymyslený).
$CONTACT = [
    'email'   => 'info@nezdoba.sk',     // na túto adresu chodia dopyty z formulára
    'phone'   => '',                    // napr. '+421 900 000 000' – ak je prázdne, nezobrazí sa
    'company' => 'NERION GROUP s. r. o.',
    'ico'     => '56225890',
    'city'    => 'Martin',
    'region'  => 'Celé Slovensko',
    'facebook'  => '',   // odkaz na Facebook stránku (pre Google/AI ako „sameAs“)
    'instagram' => '',
    'gbp'       => '',   // odkaz na Google Business Profile / Google Maps
    'street'    => '',   // ulica a číslo (ak chcete zverejniť adresu)
    'zip'       => '',
    'gsc'       => '',   // overovací kód Google Search Console
    'bing'      => '',   // overovací kód Bing Webmaster
];

// Údaje upravené v admine majú prednosť pred hodnotami vyššie.
$CONTACT = array_replace($CONTACT, array_intersect_key((array)store_get('contact', []), $CONTACT));

// Recenzie: kým sú v data.php označené 'demo' => true, zobrazia sa s poznámkou „ukážkový text“.
// Po nahradení reálnymi recenziami nastavte 'demo' => false.

/**
 * Kalkulačka ponuky – ORIENTAČNÉ koeficienty (cena služby riadenia, nie cena stavby).
 * Upravte podľa vlastného cenníka. Používa ju JS aj PHP (server prepočíta ponuku pri odoslaní).
 */
$CALC = [
    'base'     => 490,   // základ: koordinácia a príprava (od)
    'spread'   => 0.25,  // rozptyl ± pre rozsah „od – do“
    'types' => [
        'dom'        => ['label' => 'Rodinný dom',               'factor' => 1.00],
        'rekon'      => ['label' => 'Rekonštrukcia',             'factor' => 0.80],
        'exterier'   => ['label' => 'Exteriér / spevnené plochy','factor' => 0.60],
        'zahrada'    => ['label' => 'Záhradný objekt',           'factor' => 0.70],
        'ine'        => ['label' => 'Iný projekt',               'factor' => 0.90],
    ],
    // doplatok za každých 10 m² nad 100 m² zastavanej / riešenej plochy
    'perTenM2' => 12,
    'services' => [
        'harmonogram' => ['label' => 'Harmonogram a plán etáp',          'price' => 0],
        'dodavatelia' => ['label' => 'Výber a koordinácia dodávateľov',  'price' => 290],
        'rozpocet'    => ['label' => 'Rozpočtový prehľad a kontrola',    'price' => 240],
        'dozor'       => ['label' => 'Pravidelná kontrola priebehu stavby','price' => 360],
        'reporting'   => ['label' => 'Priebežné reportovanie klientovi', 'price' => 150],
    ],
    'urgency' => [
        'standard' => ['label' => 'Štandardný termín (bez náhlenia)', 'factor' => 1.00],
        'rychlo'   => ['label' => 'Chcem začať do 2 mesiacov',        'factor' => 1.15],
        'ihned'    => ['label' => 'Potrebujem začať ihneď',           'factor' => 1.30],
    ],
];

// Kalkulačka upravená v admine (celé podsekcie sa nahrádzajú, aby sa dali položky aj mazať).
$CALC = array_replace($CALC, array_intersect_key((array)store_get('calc', []), $CALC));

function e($s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function asset(string $path): string
{
    $file = __DIR__ . '/../assets/' . $path;
    $v = is_file($file) ? filemtime($file) : time();
    return 'assets/' . $path . '?v=' . $v;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
        $_SESSION['csrf_t'] = time();
    }
    return $_SESSION['csrf'];
}

function calc_offer(array $in, array $CALC): array
{
    $type = $CALC['types'][$in['type'] ?? ''] ?? $CALC['types']['dom'];
    $urg  = $CALC['urgency'][$in['urgency'] ?? ''] ?? $CALC['urgency']['standard'];
    $area = max(20, min(1000, (int)($in['area'] ?? 120)));
    $sum  = $CALC['base'] * $type['factor'];
    $sum += max(0, ($area - 100) / 10) * $CALC['perTenM2'];
    $chosen = [];
    foreach ((array)($in['services'] ?? []) as $k) {
        if (isset($CALC['services'][$k])) {
            $sum += $CALC['services'][$k]['price'];
            $chosen[] = $CALC['services'][$k]['label'];
        }
    }
    $sum *= $urg['factor'];
    $from = (int)(round($sum * (1 - $CALC['spread']) / 10) * 10);
    $to   = (int)(round($sum * (1 + $CALC['spread']) / 10) * 10);
    return [
        'from' => max($from, (int)$CALC['base']), 'to' => max($to, (int)$CALC['base']),
        'type' => $type['label'], 'urgency' => $urg['label'],
        'area' => $area, 'services' => $chosen,
    ];
}
