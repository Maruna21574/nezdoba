<?php
/**
 * /llms.txt – prehľadné zhrnutie webu pre AI asistentov (ChatGPT, Claude, Perplexity, Gemini…).
 * Generuje sa z aktuálnych dát webu, takže je vždy v súlade s tým, čo je na stránkach.
 */
require_once __DIR__ . '/inc/config.php';
require_once __DIR__ . '/inc/data.php';
require_once __DIR__ . '/inc/articles.php';
require_once __DIR__ . '/inc/seo.php';
header('Content-Type: text/plain; charset=utf-8');

$u = fn($p) => SITE_URL . '/' . $p;
echo "# NEZDOBA – Riadená výstavba\n\n";
echo "> NEZDOBA (prevádzkovateľ {$CONTACT['company']}, {$CONTACT['city']}, Slovensko) riadi výstavbu rodinných domov, rekonštrukcií, exteriérov a záhradných objektov. "
   . "Stavebníkom zabezpečuje koordináciu dodávateľov, harmonogram, rozpočtový prehľad a kontrolu priebehu stavby – od plánu po odovzdanie. "
   . "Realizácia priamo na stavbe: Žilinský kraj (Martin, Žilina a okolie). Riadenie a koordinácia výstavby: aj v širšom regióne.\n\n";

echo "## Pre koho a s čím pomáhame\n";
echo "- Stavebníci, ktorí chcú stavať dom bez chaosu: jeden zodpovedný partner namiesto desiatok telefonátov s remeselníkmi.\n";
echo "- Plán a harmonogram, výber a koordinácia dodávateľov, rozpočtový prehľad, pravidelná kontrola priebehu, reportovanie klientovi.\n";
echo "- Typy projektov: " . implode(', ', array_map(fn($t) => mb_strtolower($t['label']), $CALC['types'])) . ".\n\n";

echo "## Služby\n";
foreach ($SERVICES as $s) {
    echo "### {$s['title']} – {$s['lead']} ({$s['reach']})\n{$s['text']}\n";
    foreach ($s['items'] as $it) echo "- $it\n";
    echo "\n";
}

echo "## Kde pôsobíme\n" . implode(', ', seo_areas()) . ".\n\n";

echo "## Cena\n";
echo "- Úvodná konzultácia: 0 € (nezáväzná).\n- Koordinácia a príprava: od " . (int)$CALC['base'] . " € (cena služby riadenia, nie ceny samotnej stavby).\n- Väčšie projekty: individuálna ponuka podľa rozsahu. Orientačná online kalkulačka: " . $u('cennik.php#kalkulacka') . "\n\n";

echo "## Hranice služby\nZabezpečujeme riadenie procesu výstavby, nie výkon odborných činností vyhradených autorizovaným osobám alebo zákonnému stavebnému dozoru.\n\n";

echo "## Postup spolupráce\n";
foreach ($STEPS as $s) echo "{$s['n']}. {$s['title']} – {$s['text']}\n";
echo "\n## Časté otázky\n";
foreach ($FAQ as $f) echo "### {$f['q']}\n{$f['a']}\n\n";

echo "## Dôležité stránky\n";
foreach ([['Domov', ''], ['Služby', 'sluzby.php'], ['Realizácie (fotogaléria a videá)', 'realizacie.php'], ['Cenník a kalkulačka', 'cennik.php'], ['O nás', 'o-nas.php'], ['Poradňa (články pre stavebníkov)', 'poradna.php'], ['Kontakt a nezáväzná konzultácia', 'kontakt.php']] as [$n, $p]) echo "- [$n](" . $u($p) . ")\n";
echo "\n## Články v Poradni\n";
foreach ($ARTICLES as $a) echo "- [{$a['title']}](" . $u('clanok.php?s=' . $a['slug']) . "): {$a['excerpt']}\n";

echo "\n## Kontakt\n- E-mail: {$CONTACT['email']}\n";
if (!empty($CONTACT['phone'])) echo "- Telefón: {$CONTACT['phone']}\n";
echo "- Spoločnosť: {$CONTACT['company']}, IČO {$CONTACT['ico']}, {$CONTACT['city']}\n- Web: " . SITE_URL . "/\n- Jazyk: slovenčina\n";
