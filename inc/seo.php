<?php
/**
 * SEO a viditeľnosť pre vyhľadávače aj AI: štruktúrované dáta (JSON-LD), lokality, kľúčové témy.
 * Všetky údaje sa berú z reálnych dát webu (kontakt, služby, FAQ, články) – nič sa tu nevymýšľa.
 */

/** Mestá a oblasti, v ktorých firma pôsobí (zobrazuje sa na webe, v JSON-LD aj v llms.txt). Upraviteľné v admine (texty → úvod → oblasti). */
function seo_areas(): array
{
    return array_values(array_filter(array_map('trim', explode('|', t('index.areas.list', 'Martin|Žilina|Vrútky|Turčianske Teplice|Ružomberok|Liptovský Mikuláš|Dolný Kubín|Námestovo|Tvrdošín|Čadca|Kysucké Nové Mesto|Považská Bystrica|Bytča|Rajec')))));
}

/** Hlavné témy, pre ktoré chceme byť nájditeľní. */
function seo_topics(): array
{
    return ['riadenie výstavby', 'koordinácia stavebných prác', 'výstavba rodinných domov', 'rekonštrukcie', 'zámková dlažba a spevnené plochy',
        'základové dosky', 'hrubá stavba', 'harmonogram stavby', 'rozpočet stavby', 'organizácia dodávateľov', 'záhradné objekty', 'riadenie stavby Martin', 'riadenie stavby Žilina'];
}

function seo_breadcrumbs(string $canonical): array
{
    global $NAV, $activePage, $pageTitle, $article;
    if (($activePage ?? 'index.php') === 'index.php') return [];
    $items = [['Domov', SITE_URL . '/']];
    $label = $NAV[$activePage] ?? null;
    if ($label) $items[] = [$label, SITE_URL . '/' . $activePage];
    if (!empty($article['title'])) $items[] = [$article['title'], $canonical];
    elseif (!$label) $items[] = [preg_replace('/\s*[|–-]\s*NEZDOBA.*$/u', '', (string)$pageTitle), $canonical];
    $list = [];
    foreach ($items as $i => [$name, $url]) $list[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $name, 'item' => $url];
    return ['@type' => 'BreadcrumbList', '@id' => $canonical . '#breadcrumb', 'itemListElement' => $list];
}

/** Kompletný JSON-LD graf stránky. */
function seo_graph(string $canonical, string $title, string $desc, array $contact, string $logoUrl, string $ogUrl): array
{
    global $SERVICES;
    $orgId = SITE_URL . '/#organization';
    $logo = ['@type' => 'ImageObject', '@id' => SITE_URL . '/#logo', 'url' => $logoUrl, 'contentUrl' => $logoUrl, 'caption' => 'NEZDOBA – Riadená výstavba'];

    $address = ['@type' => 'PostalAddress', 'addressLocality' => $contact['city'], 'addressRegion' => $contact['region'], 'addressCountry' => 'SK'];
    if (!empty($contact['street'])) $address['streetAddress'] = $contact['street'];
    if (!empty($contact['zip'])) $address['postalCode'] = $contact['zip'];

    $services = [];
    foreach ((array)$SERVICES as $s) {
        $services[] = ['@type' => 'Offer', 'itemOffered' => [
            '@type' => 'Service', 'name' => $s['title'] . ' – ' . $s['lead'], 'description' => $s['text'],
            'serviceType' => $s['title'], 'areaServed' => $s['reach'], 'provider' => ['@id' => $orgId],
        ]];
    }

    $org = [
        '@type' => ['GeneralContractor', 'LocalBusiness'], '@id' => $orgId,
        'name' => 'NEZDOBA – Riadená výstavba', 'alternateName' => ['NEZDOBA', 'Nezdoba riadená výstavba'],
        'legalName' => $contact['company'], 'url' => SITE_URL . '/', 'logo' => ['@id' => SITE_URL . '/#logo'], 'image' => $ogUrl,
        'description' => 'Riadená výstavba, koordinácia stavebných prác a organizácia realizácie. Pomáhame stavebníkom riadiť dodávateľov, harmonogram a rozpočet – v Martine, Žiline a v celom Žilinskom kraji.',
        'slogan' => 'Od predstavy až po realizáciu',
        'email' => $contact['email'], 'taxID' => $contact['ico'], 'address' => $address,
        'geo' => ['@type' => 'GeoCoordinates', 'latitude' => 49.0665, 'longitude' => 18.9214],
        'areaServed' => array_merge(
            [['@type' => 'AdministrativeArea', 'name' => 'Žilinský kraj'], ['@type' => 'Country', 'name' => 'Slovensko']],
            array_map(fn($c) => ['@type' => 'City', 'name' => $c], seo_areas())
        ),
        'knowsAbout' => seo_topics(), 'knowsLanguage' => 'sk',
        'hasOfferCatalog' => ['@type' => 'OfferCatalog', 'name' => 'Služby NEZDOBA', 'itemListElement' => $services],
        'priceRange' => '€€',
    ];
    if (!empty($contact['phone'])) $org['telephone'] = $contact['phone'];
    $same = array_values(array_filter([$contact['facebook'] ?? '', $contact['instagram'] ?? '', $contact['gbp'] ?? ''], fn($u) => preg_match('~^https?://~i', (string)$u)));
    if ($same) $org['sameAs'] = $same;

    $graph = [
        $org, $logo,
        ['@type' => 'WebSite', '@id' => SITE_URL . '/#website', 'url' => SITE_URL . '/', 'name' => 'NEZDOBA', 'inLanguage' => 'sk-SK', 'publisher' => ['@id' => $orgId]],
        ['@type' => 'WebPage', '@id' => $canonical . '#webpage', 'url' => $canonical, 'name' => $title, 'description' => $desc, 'inLanguage' => 'sk-SK',
            'isPartOf' => ['@id' => SITE_URL . '/#website'], 'about' => ['@id' => $orgId], 'primaryImageOfPage' => ['@type' => 'ImageObject', 'url' => $ogUrl]],
    ];
    if ($bc = seo_breadcrumbs($canonical)) $graph[] = $bc;
    return ['@context' => 'https://schema.org', '@graph' => $graph];
}

function seo_json(array $data): string
{
    return json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP);
}
