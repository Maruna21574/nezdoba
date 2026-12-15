<?php
/** Dáta webu: galéria, služby, proces, recenzie, FAQ. Zoznamy upravené v admine (data/content.json) majú prednosť. */
require_once __DIR__ . '/store.php';

$GALLERY = [
    ['img' => 'IMG_9509.jpeg', 'cat' => 'domy',      'title' => 'Rodinný dom vo výstavbe',        'text' => 'Murivo a krov – koordinácia nadväznosti profesií na jednej stavbe.', 'alt' => 'Rodinný dom vo výstavbe s hotovým krovom'],
    ['img' => 'IMG_2601.jpeg', 'cat' => 'domy',      'title' => 'Dom a záhrada ako jeden celok',  'text' => 'Rodinný dom a záhradný objekt, citlivé prepojenie s okolím.',          'alt' => 'Letecký pohľad na rodinný dom prepojený so záhradným objektom'],
    ['img' => 'IMG_7215.jpeg', 'cat' => 'domy',      'title' => 'Od konštrukcie po dokončenie',   'text' => 'Koordinácia jednotlivých etáp výstavby.',                              'alt' => 'Rodinný dom počas realizácie'],
    ['img' => 'IMG_7216.jpeg', 'cat' => 'domy',      'title' => 'Koordinácia v praxi',            'text' => 'Stavba, technické napojenia a príprava okolia.',                       'alt' => 'Rodinný dom a rozpracované terénne úpravy'],
    ['img' => 'IMG_0725.jpeg', 'cat' => 'stavba',    'title' => 'Viacúrovňová základová doska',   'text' => 'Zakladanie prispôsobené výškovým rozdielom pozemku.',                  'alt' => 'Viacúrovňová základová doska počas realizácie'],
    ['img' => 'IMG_0407.jpeg', 'cat' => 'stavba',    'title' => 'Základy a konštrukcie',          'text' => 'Príprava stavby a realizácia nosných častí.',                          'alt' => 'Základová doska a nosné konštrukcie'],
    ['img' => 'IMG_1807.jpeg', 'cat' => 'stavba',    'title' => 'Pätky a kotvenie',               'text' => 'Presnosť v miestach, na ktorých záleží.',                              'alt' => 'Technický detail pätky a oceľovej konštrukcie'],
    ['img' => 'IMG_2561.jpeg', 'cat' => 'exterier',  'title' => 'Priestor okolo domu',            'text' => 'Zámková dlažba, prístupy a funkčné prepojenie exteriéru.',            'alt' => 'Realizácia dvora a spevnených plôch'],
    ['img' => 'IMG_1850.jpeg', 'cat' => 'exterier',  'title' => 'Dlažby a chodníky',              'text' => 'Detail, napojenia a finálny povrch.',                                  'alt' => 'Dlažba a upravený exteriér'],
    ['img' => 'IMG_0305.jpeg', 'cat' => 'interier',  'title' => 'Betondekor a čistý detail',      'text' => 'Dekoratívny povrch, ktorý dotvára charakter miestnosti.',             'alt' => 'Dokončený interiér s dekoratívnou stenou a krbom'],
];

$GALLERY_CATS = [
    'all'      => 'Všetko',
    'domy'     => 'Rodinné domy',
    'stavba'   => 'Hrubá a spodná stavba',
    'exterier' => 'Exteriéry',
    'interier' => 'Interiér',
];

$VIDEOS = [
    ['src' => 'nezdoba_video_2_web.mp4',  'poster' => 'nezdoba_video_2_web.jpg', 'ratio' => 1.78, 'title' => 'Pohľad na rozostavanú stavbu zhora', 'tag' => 'Hrubá stavba'],
    ['src' => 'nezdoba_video_1_web.mp4',  'poster' => 'nezdoba_video_1_web.jpg', 'ratio' => 1.78, 'title' => 'Murovanie priamo na stavbe',        'tag' => 'Priebeh prác'],
    ['src' => 'zamkova-dlazba.mp4',       'poster' => 'zamkova-dlazba.jpg',      'ratio' => 0.56, 'title' => 'Pokládka zámkovej dlažby',          'tag' => 'Exteriéry'],
];

$STEPS = [
    ['n' => '01', 'title' => 'Plán',        'tag' => 'Príprava',   'img' => 'IMG_2601.jpeg', 'text' => 'Spoločne si ujasníme zámer, rozsah, rozpočet a termíny. Vznikne jasný harmonogram a poradie krokov, ešte než sa začne kopať.',
        'points' => ['Ujasnenie zámeru a rozsahu', 'Harmonogram a poradie etáp', 'Prvý rozpočtový rámec']],
    ['n' => '02', 'title' => 'Koordinácia', 'tag' => 'Ľudia a čas', 'img' => 'IMG_7216.jpeg', 'text' => 'Zabezpečíme dodávateľov a profesie, dohodneme nadväznosť prác a postaráme sa, aby na seba stavba plynule nadväzovala.',
        'points' => ['Výber a oslovenie dodávateľov', 'Dohodnutá nadväznosť profesií', 'Jasné zodpovednosti a termíny']],
    ['n' => '03', 'title' => 'Realizácia',  'tag' => 'Stavba',     'img' => 'IMG_9509.jpeg', 'text' => 'Dohliadame na priebeh, riešime problémy hneď na mieste a držíme sa harmonogramu aj rozpočtu.',
        'points' => ['Organizácia pracovníkov na stavbe', 'Riešenie problémov na mieste', 'Priebežné reportovanie klientovi']],
    ['n' => '04', 'title' => 'Kontrola',    'tag' => 'Výsledok',   'img' => 'IMG_0305.jpeg', 'text' => 'Skontrolujeme kvalitu, odovzdáme dielo a dostanete prehľad toho, čo sa urobilo a koľko to stálo.',
        'points' => ['Kontrola kvality prác', 'Odovzdanie diela', 'Záverečný prehľad nákladov']],
];

$SERVICES = [
    [
        'n' => '01', 'slug' => 'realizacia', 'title' => 'Realizácia', 'reach' => 'Žilinský kraj',
        'lead' => 'Riadená realizácia stavebných prác',
        'text' => 'V Žilinskom kraji zabezpečujeme riadenú realizáciu priamo na stavbe – od organizácie pracovníkov po kontrolu priebehu.',
        'items' => ['Realizácia stavebných prác', 'Koordinácia jednotlivých profesií', 'Organizácia pracovníkov', 'Zabezpečenie nadväznosti prác', 'Kontrola priebehu realizácie'],
        'img' => 'IMG_7216.jpeg',
    ],
    [
        'n' => '02', 'slug' => 'riadenie', 'title' => 'Riadenie', 'reach' => 'Širší regionálny dosah',
        'lead' => 'Riadenie a koordinácia výstavby',
        'text' => 'Ak už máte vlastných dodávateľov alebo staviate ďalej od nás, preberieme organizáciu projektu a držíme nad ním prehľad.',
        'items' => ['Koordinácia dodávateľov', 'Harmonogram stavby', 'Rozpočtový prehľad', 'Organizácia projektu', 'Priebežné reportovanie klientovi'],
        'img' => 'IMG_2601.jpeg',
    ],
];

$USPS = [
    ['icon' => 'user',   'title' => 'Jeden zodpovedný partner', 'text' => 'Jedna kontaktná osoba namiesto desiatok telefonátov s remeselníkmi.'],
    ['icon' => 'clock',  'title' => 'Harmonogram, ktorý platí', 'text' => 'Nadväznosť prác naplánovaná vopred – bez prestojov a zbytočného čakania.'],
    ['icon' => 'wallet', 'title' => 'Rozpočet pod kontrolou',   'text' => 'Priebežný rozpočtový prehľad, takže viete, kam idú peniaze.'],
    ['icon' => 'eye',    'title' => 'Transparentné reportovanie','text' => 'Fotky, stav prác a ďalšie kroky vždy po ruke – aj keď nie ste na stavbe.'],
];

// POZOR: recenzie sú ukážkové. Nahraďte ich reálnymi a nastavte 'demo' => false.
$REVIEWS = [
    ['name' => 'Meno klienta', 'project' => 'Rodinný dom, Žilinský kraj', 'stars' => 5, 'demo' => true,
     'text' => 'Sem vložte skutočnú recenziu klienta – napríklad o tom, ako koordinácia ušetrila čas a nervy počas celej stavby.'],
    ['name' => 'Meno klienta', 'project' => 'Rekonštrukcia', 'stars' => 5, 'demo' => true,
     'text' => 'Sem vložte skutočnú recenziu klienta – napríklad o prehľade v harmonograme a o tom, že sa termíny držali.'],
    ['name' => 'Meno klienta', 'project' => 'Exteriér a spevnené plochy', 'stars' => 5, 'demo' => true,
     'text' => 'Sem vložte skutočnú recenziu klienta – napríklad o kvalite vykonaných prác a prístupe na stavbe.'],
    ['name' => 'Meno klienta', 'project' => 'Rodinný dom', 'stars' => 5, 'demo' => true,
     'text' => 'Sem vložte skutočnú recenziu klienta – napríklad o komunikácii, reportovaní a jednom kontakte namiesto desiatok telefonátov.'],
    ['name' => 'Meno klienta', 'project' => 'Záhradný objekt', 'stars' => 5, 'demo' => true,
     'text' => 'Sem vložte skutočnú recenziu klienta – napríklad o rozpočtovom prehľade a o tom, že neprišli žiadne nepríjemné prekvapenia.'],
    ['name' => 'Meno klienta', 'project' => 'Hrubá stavba', 'stars' => 5, 'demo' => true,
     'text' => 'Sem vložte skutočnú recenziu klienta – napríklad o nadväznosti profesií a o tom, ako sa riešili problémy priamo na mieste.'],
];

$FAQ = [
    ['q' => 'Čo presne znamená „riadená výstavba“?', 'a' => 'Staráme sa o organizáciu celej stavby: plán, dodávateľov, harmonogram, rozpočtový prehľad a kontrolu priebehu. Vy komunikujete s jedným partnerom, my s profesiami.'],
    ['q' => 'Vykonávate aj odborné činnosti ako stavebný dozor?', 'a' => 'Zabezpečujeme riadenie procesu výstavby, nie výkon odborných činností vyhradených autorizovaným osobám alebo zákonnému stavebnému dozoru. Konkrétne hranice služby si vždy dohodneme v zmluve.'],
    ['q' => 'Koľko stojí úvodná konzultácia?', 'a' => 'Úvodný nezáväzný call je za 0 €. Prejdeme si váš zámer a povieme vám, ako by mohla spolupráca vyzerať.'],
    ['q' => 'Je cena z kalkulačky záväzná?', 'a' => 'Nie, ide o orientačný odhad ceny našej služby (riadenia), nie ceny samotnej stavby. Presnú ponuku pripravíme po konzultácii podľa rozsahu projektu.'],
    ['q' => 'Pôsobíte aj mimo Žilinského kraja?', 'a' => 'Realizáciu priamo na stavbe robíme v Žilinskom kraji. Riadenie a koordináciu výstavby vieme zabezpečiť v širšom regióne.'],
    ['q' => 'Môžem využiť vlastných dodávateľov?', 'a' => 'Áno. Ak už máte vlastných remeselníkov, zosúladíme ich práce a postaráme sa o harmonogram a prehľad nákladov.'],
];

// Ďalšie otázky – odpovedajú na to, čo stavebníci reálne hľadajú (Google, AI asistenti). Na koniec zoznamu, aby sa nezmenilo poradie v Cenníku.
$FAQ[] = ['q' => 'Koľko stojí riadenie stavby rodinného domu?', 'a' => 'Cena našej služby riadenia závisí od rozsahu a typu projektu. Koordinácia a príprava začína od 490 €, orientačný odhad si viete spočítať v online kalkulačke v Cenníku. Ide o cenu služby riadenia, nie o cenu samotnej stavby – presnú ponuku pripravíme po nezáväznej konzultácii.'];
$FAQ[] = ['q' => 'Čo je koordinácia stavby a prečo sa oplatí?', 'a' => 'Koordinácia stavby znamená, že jeden partner drží v rukách plán, dodávateľov, nadväznosť prác a rozpočtový prehľad. Stavebník tak nemusí sám riešiť desiatky telefonátov s remeselníkmi, znižuje sa riziko prestojov a prekvapení v rozpočte.'];
$FAQ[] = ['q' => 'Pôsobíte v Martine, Žiline a okolí?', 'a' => 'Áno. Sídlime v Martine a realizáciu priamo na stavbe zabezpečujeme v Žilinskom kraji – napríklad v Martine, Žiline, Vrútkach, Ružomberku, Liptovskom Mikuláši, Dolnom Kubíne alebo Čadci. Riadenie a koordináciu výstavby vieme dohodnúť aj mimo kraja.'];
$FAQ[] = ['q' => 'Ako vybrať dodávateľa stavby domu?', 'a' => 'Pýtajte si viac ponúk a porovnávajte ich podľa rozsahu prác, nielen podľa ceny. V zmluve má byť jasný rozsah, termíny, platobný kalendár viazaný na hotové etapy a zodpovednosť za vady. S výberom a koordináciou dodávateľov vám vieme pomôcť.'];
$FAQ[] = ['q' => 'Dá sa riadenie zapojiť aj do už rozbehnutej stavby?', 'a' => 'Často áno – záleží na štádiu stavby. Najprv si prejdeme aktuálny stav, harmonogram a rozpočet a dohodneme, čo má zmysel prebrať. Úvodný call je nezáväzný a za 0 €.'];
$QUIZ = [
    ['q' => 'Máte vybraný a vysporiadaný pozemok?',                      'tip' => 'Pozemok, prístup a siete rozhodujú o termíne aj rozpočte – overte ich ako prvé.'],
    ['q' => 'Máte hotový projekt alebo aspoň jasne definovaný zámer?',   'tip' => 'Bez jasného rozsahu sa rozpočet aj harmonogram len odhadujú. Pomôžeme vám ho ujasniť.'],
    ['q' => 'Máte rozpočet aj s rezervou aspoň 10 %?',                   'tip' => 'Rezerva na nepredvídané výdavky je pri stavbe poistka, ktorú ocení každý.'],
    ['q' => 'Máte vybraných dodávateľov a dohodnuté termíny?',           'tip' => 'Nadväznosť profesií je najčastejší zdroj prestojov – tu vieme pomôcť najviac.'],
    ['q' => 'Máte vyriešené povolenia (stavebné povolenie / ohlásenie)?','tip' => 'Povolenia majú dlhé lehoty. Čím skôr ich rozbehnete, tým menej budete čakať.'],
];

$B3D = [
    ['t' => 'Plán',          'x' => 'Ujasníme zámer, rozsah, rozpočet a termíny. Vzniká harmonogram, ešte než sa začne kopať.'],
    ['t' => 'Základy',       'x' => 'Zakladanie podľa pozemku. Koordinujeme výkopy, betón a nadväznosť prác, aby sa nič neprekrývalo.'],
    ['t' => 'Hrubá stavba',  'x' => 'Murivo a nosné konštrukcie. Dohliadame nadväznosť profesií a kvalitu v každej fáze, nie až na konci.'],
    ['t' => 'Strecha',       'x' => 'Krov a krytina – termíny dodávateľov musia sedieť, kým je ešte vhodné počasie.'],
    ['t' => 'Dokončenie',    'x' => 'Okná, fasáda a exteriér. Záverečná kontrola, odovzdanie a prehľad nákladov.'],
];

$NAV = [
    'index.php'      => t('global.nav.home', 'Domov'),
    'sluzby.php'     => t('global.nav.services', 'Služby'),
    'realizacie.php' => t('global.nav.projects', 'Realizácie'),
    'cennik.php'     => t('global.nav.pricing', 'Cenník'),
    'o-nas.php'      => t('global.nav.about', 'O nás'),
    'poradna.php'    => t('global.nav.advice', 'Poradňa'),
    'kontakt.php'    => t('global.nav.contact', 'Kontakt'),
];

// Zoznamy upravené klientom v admine nahradia pôvodné hodnoty vyššie.
store_apply_lists(['GALLERY', 'GALLERY_CATS', 'VIDEOS', 'STEPS', 'SERVICES', 'USPS', 'REVIEWS', 'FAQ', 'QUIZ', 'B3D']);

function icon(string $name): string
{
    $p = [
        'user'   => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/>',
        'clock'  => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'wallet' => '<path d="M3 7h15a3 3 0 0 1 3 3v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7z"/><path d="M3 7l12-3v3"/><circle cx="17" cy="14" r="1.2"/>',
        'eye'    => '<path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
        'check'  => '<path d="M4 12.5l5 5L20 6.5"/>',
        'arrow'  => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'phone'  => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>',
        'mail'   => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
        'pin'    => '<path d="M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/>',
        'play'   => '<path d="M8 5v14l11-7z"/>',
        'close'  => '<path d="M6 6l12 12M18 6L6 18"/>',
        'plus'   => '<path d="M12 5v14M5 12h14"/>',
        'star'   => '<path d="M12 3l2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1L3.2 9.5l6.1-.9z"/>',
        'x'      => '<path d="M6 6l12 12M18 6L6 18"/>',
    ];
    $fill = in_array($name, ['play', 'star'], true) ? 'currentColor' : 'none';
    return '<svg class="ico" viewBox="0 0 24 24" fill="' . $fill . '" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($p[$name] ?? '') . '</svg>';
}
