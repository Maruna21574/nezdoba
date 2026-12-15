<?php
/**
 * Články do Poradne. Každý článok: slug, title, tag, date (Y-m-d), read (min), img, excerpt, body (HTML).
 * Texty sú všeobecné rady, nie právne ani odborné poradenstvo – podľa potreby ich upravte.
 */
$ARTICLES = [
    [
        'slug' => 'co-skontrolovat-pred-zaciatkom-stavby',
        'title' => 'Čo skontrolovať pred začiatkom stavby',
        'tag' => 'Príprava',
        'date' => '2026-11-12',
        'read' => 5,
        'img' => 'IMG_2601.jpeg',
        'excerpt' => 'Väčšina problémov na stavbe sa dá predísť ešte pred prvým výkopom. Toto je päť oblastí, ktoré sa oplatí skontrolovať vopred.',
        'body' => '
<p>Stavba rodinného domu je jedna z najväčších investícií, aké ľudia robia. A väčšina nepríjemných prekvapení nevzniká na stavbe, ale <strong>pred ňou</strong>, pri veciach, ktoré sa nechali na neskôr. Tu je päť oblastí, ktoré sa oplatí prejsť skôr, než sa začne kopať.</p>

<h2>1. Pozemok a inžinierske siete</h2>
<p>Overte vlastnícke vzťahy, prístup k pozemku a to, čo na pozemku je alebo ním prechádza. Zistite, ako ďaleko sú siete (elektrina, voda, kanalizácia, plyn) a čo bude stáť ich pripojenie. Pripojenie býva jedna z najčastejších položiek, na ktorú sa pri rozpočte zabúda.</p>
<ul>
<li>list vlastníctva a prípadné záväzky na pozemku,</li>
<li>územný plán a regulatívy (zastavanosť, výška, odstupy),</li>
<li>geodetické zameranie a, ak je to potrebné, inžinierskogeologický prieskum.</li>
</ul>

<h2>2. Projekt a povolenia</h2>
<p>Bez právoplatného povolenia sa stavať nedá. Termíny vybavovania sa môžu predĺžiť, preto s nimi začnite skoro. Dobrý projekt navyše nie je len „papier na úrad“ – podľa neho sa stavia a oceňuje, takže čím je podrobnejší, tým menej improvizácie bude na stavbe.</p>

<h2>3. Rozpočet s rezervou</h2>
<p>Do rozpočtu patrí nielen samotná stavba, ale aj prípojky, terénne úpravy, projekt, poplatky, poistenie a zariadenie. Rezerva na nepredvídané výdavky je pri stavbe poistka, ktorú ocení každý – počíta sa obvykle v desiatkach percent z ceny stavby, nie v pár eurách.</p>

<h2>4. Dodávatelia a zmluvy</h2>
<p>Pýtajte si viac ponúk a porovnávajte ich <em>podľa rozsahu</em>, nielen podľa ceny. Dve ponuky s rozdielom pár tisíc eur môžu zahŕňať úplne iné veci. V zmluve by mal byť jasný rozsah prác, termíny, platobný kalendár viazaný na hotové etapy a zodpovednosť za vady.</p>

<h2>5. Harmonogram</h2>
<p>Stavba je reťaz: kým nie sú hotové základy, nemôžu stáť steny, kým nie je strecha, nedá sa robiť interiér. Keď niekde vznikne prestoj, posúvajú sa všetky nasledujúce profesie. Preto sa oplatí už vopred poskladať poradie prác, objednať materiál s predstihom a dohodnúť, kto čo kedy robí.</p>

<div class="callout"><strong>Tip:</strong> Ak si nie ste istí, či máte všetko pripravené, skúste náš krátky <a href="index.php#test">test pripravenosti na stavbu</a> alebo si stiahnite checklist s kompletným zoznamom kontrol.</div>
',
    ],
    [
        'slug' => 'preco-sa-stavby-predrazuju',
        'title' => 'Prečo sa stavby predražujú (a ako tomu predísť)',
        'tag' => 'Rozpočet',
        'date' => '2026-11-18',
        'read' => 5,
        'img' => 'IMG_9509.jpeg',
        'excerpt' => 'Predraženie len zriedka spôsobí jedna veľká chyba. Najčastejšie je to súčet menších vecí, ktoré sa dali odhaliť skôr.',
        'body' => '
<p>Keď sa povie, že sa stavba „predražila“, ľudia si predstavia jednu veľkú chybu. V skutočnosti ide takmer vždy o <strong>súčet menších vecí</strong>, ktoré sa dali odhaliť skôr. Toto sú tie najčastejšie.</p>

<h2>Neúplný rozsah na začiatku</h2>
<p>Ponuka za „dom na kľúč“ môže znamenať niečo iné pre vás a niečo iné pre dodávateľa. Ak nie je presne popísané, čo je v cene (terénne úpravy, prípojky, okolie, drobné doplnky), tieto veci sa počas stavby doplácajú.</p>

<h2>Zmeny počas realizácie</h2>
<p>„Keď už tu sme, urobme ešte…“ je pri stavbe jedna z najdrahších viet. Každá zmena po začatí prác ovplyvňuje nadväzujúce profesie, materiál aj termíny. Zmeny sa oplatí robiť skôr, na papieri, nie na stavbe.</p>

<h2>Prestoje a zlá nadväznosť</h2>
<p>Keď murári dokončia a elektrikár ešte nemá termín, stavba stojí – a stojí aj vaše peniaze (úroky, nájom, poplatky). Dobre naplánovaný harmonogram je v tomto jedným z najlacnejších spôsobov, ako ušetriť.</p>

<h2>Chýbajúca rezerva</h2>
<p>Aj pri výbornej príprave sa vyskytnú nepredvídané veci – počasie, ceny materiálu, pozemok, ktorý sa správa inak, než sa čakalo. Bez rezervy vás každá takáto vec vytrhne z plánu.</p>

<h2>Nedostatok prehľadu</h2>
<p>Ak nemáte priebežný prehľad o tom, čo je zaplatené, čo ešte príde a čo je v ponuke navyše, rozpočet sa nenápadne „rozplynie“. Stačí jednoduchý prehľad, ktorý sa pravidelne aktualizuje.</p>

<h2>Ako tomu predísť</h2>
<ul>
<li>definujte presný rozsah a porovnávajte ponuky podľa rozsahu,</li>
<li>zmeny riešte pred začiatkom prác, nie počas nich,</li>
<li>majte harmonogram a materiál objednaný s predstihom,</li>
<li>počítajte s rezervou,</li>
<li>majte jedného človeka, ktorý drží prehľad nad celou stavbou.</li>
</ul>
<div class="callout"><strong>Práve to je riadená výstavba:</strong> jeden partner, ktorý drží plán, dodávateľov aj rozpočtový prehľad. <a href="sluzby.php">Pozrite si, ako to funguje</a>.</div>
',
    ],
    [
        'slug' => 'ako-vyzera-dobry-harmonogram-stavby',
        'title' => 'Ako vyzerá dobrý harmonogram stavby',
        'tag' => 'Plánovanie',
        'date' => '2026-11-24',
        'read' => 4,
        'img' => 'IMG_7216.jpeg',
        'excerpt' => 'Harmonogram nie je tabuľka na stenu. Je to nástroj, ktorý rozhoduje o tom, či vám stavba pôjde plynule, alebo bude stáť.',
        'body' => '
<p>Mnoho ľudí si pod harmonogramom predstaví tabuľku s dátumami, ktorú dodávateľ aj tak nedodrží. Dobrý harmonogram je však niečo iné: <strong>je to mapa závislostí</strong> medzi prácami, podľa ktorej viete rozhodovať.</p>

<h2>Čo by mal obsahovať</h2>
<ul>
<li><strong>Etapy a ich poradie</strong> – spodná stavba, hrubá stavba, strecha, rozvody, dokončovacie práce.</li>
<li><strong>Závislosti</strong> – čo musí byť hotové, aby mohla začať ďalšia práca.</li>
<li><strong>Trvanie a rezervy</strong> – reálne, nie optimistické. Počasie a technologické prestávky (napríklad zrenie betónu) sú súčasťou plánu.</li>
<li><strong>Termíny objednávok</strong> – materiál s dlhou dodacou lehotou treba objednať s predstihom.</li>
<li><strong>Zodpovedné osoby</strong> – kto čo robí a komu sa dáva vedieť, keď sa niečo posunie.</li>
</ul>

<h2>Najčastejšie chyby</h2>
<p>Plán vznikne na začiatku a už sa nikdy neaktualizuje. Termíny sa dohodnú „ústne“ a o týždeň ich nikto nepamätá. Neberú sa do úvahy kritické práce, na ktoré čakajú všetky ostatné. A hlavne – nikto nemá celkový prehľad.</p>

<h2>Ako s plánom pracovať</h2>
<p>Harmonogram sa pravidelne kontroluje: čo sa stihlo, čo sa posunulo a čo to znamená pre ďalšie práce. Keď sa niečo oneskorí, treba to vedieť hneď, nie o dva týždne, keď už čaká ďalšia profesia.</p>
<div class="callout"><strong>Potrebujete pomoc s plánom?</strong> Pri úvodnej konzultácii prejdeme váš zámer a povieme vám, ako by mohol vyzerať harmonogram vašej stavby. <a href="kontakt.php#formular">Rezervovať nezáväzný call</a>.</div>
',
    ],
    [
        'slug' => 'riadena-vystavba-vs-generalny-dodavatel',
        'title' => 'Riadená výstavba, generálny dodávateľ alebo stavba na vlastnú päsť?',
        'tag' => 'Možnosti',
        'date' => '2026-11-28',
        'read' => 5,
        'img' => 'IMG_2561.jpeg',
        'excerpt' => 'Existujú tri základné spôsoby, ako postaviť dom. Každý má iné výhody a riziká. Porovnanie, ktoré vám pomôže rozhodnúť sa.',
        'body' => '
<p>Pri stavbe rodinného domu máte v zásade tri cesty. Žiadna nie je „správna pre každého“ – záleží na vašom čase, skúsenostiach a tom, koľko rizika chcete niesť.</p>

<h2>1. Stavba na vlastnú päsť</h2>
<p>Sami hľadáte remeselníkov, objednávate materiál a koordinujete práce. <strong>Výhoda:</strong> plná kontrola a potenciálne nižšia cena. <strong>Riziko:</strong> vyžaduje veľa času a znalostí, a všetky chyby v poradí a nadväznosti prác sa prejavia na vašom rozpočte a termíne.</p>

<h2>2. Generálny dodávateľ</h2>
<p>Jedna firma preberie celý rozsah a zodpovedá za výsledok. <strong>Výhoda:</strong> menej starostí. <strong>Riziko:</strong> menšia priehľadnosť v nákladoch, v ponuke môžu byť rozdiely v rozsahu a zmeny sa často doplácajú. Menej priamy vplyv na výber jednotlivých profesií.</p>

<h2>3. Riadená výstavba</h2>
<p>Dodávateľov si vyberáte (alebo vám ich pomôžeme vybrať) a o organizáciu, harmonogram, rozpočtový prehľad a kontrolu sa stará koordinátor. <strong>Výhoda:</strong> jeden kontakt, prehľad a vy rozhodujete o rozsahu. <strong>Riziko:</strong> je potrebné jasne dohodnúť rozsah a zodpovednosti.</p>

<h2>Čo si vybrať?</h2>
<ul>
<li>Máte čas a skúsenosti so stavbou? Môže vám stačiť <em>vlastná stavba</em> – ideálne aspoň s konzultáciou pri plánovaní.</li>
<li>Chcete všetko odovzdať jednej firme a nevadí vám menej vplyvu? <em>Generálny dodávateľ</em> je na to určený.</li>
<li>Chcete mať prehľad a vplyv, ale nechcete sa stať stavebným manažérom? <em>Riadená výstavba</em> je zlatá stredná cesta.</li>
</ul>
<div class="callout"><strong>Zabezpečujeme riadenie procesu výstavby,</strong> nie výkon odborných činností vyhradených autorizovaným osobám alebo zákonnému stavebnému dozoru. Konkrétne hranice služby si vždy dohodneme písomne. <a href="sluzby.php">Zistiť viac o službách</a>.</div>
',
    ],
];

require_once __DIR__ . '/store.php';
store_apply_lists(['ARTICLES']);

function article_by_slug(array $articles, string $slug): ?array
{
    foreach ($articles as $a) if ($a['slug'] === $slug) return $a;
    return null;
}

function sk_date(string $ymd): string
{
    $m = ['', 'januára', 'februára', 'marca', 'apríla', 'mája', 'júna', 'júla', 'augusta', 'septembra', 'októbra', 'novembra', 'decembra'];
    [$y, $mo, $d] = array_map('intval', explode('-', $ymd));
    return $d . '. ' . $m[$mo] . ' ' . $y;
}
