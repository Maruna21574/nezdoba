<?php
$pageTitle = 'Cookies | NEZDOBA';
$pageDesc = 'Aké cookies používa web NEZDOBA: iba nevyhnutné technické cookie na ochranu formulárov. Žiadne analytické ani marketingové cookies.';
require __DIR__ . '/inc/header.php';
require __DIR__ . '/inc/parts.php';
page_hero('Právne informácie', 'Cookies', 'Čo si web ukladá vo vašom prehliadači – a čo nie.', 'IMG_0407.jpeg');
$mail = e($CONTACT['email']);
?>
<section class="section">
    <div class="container container--narrow prose">
        <p>Cookies sú malé textové súbory, ktoré si web ukladá vo vašom prehliadači. Web <strong>nezdoba.sk</strong> používa <strong>iba jedno nevyhnutné technické cookie</strong>. Nepoužívame analytické, reklamné ani sledovacie cookies, preto na webe nenájdete cookie lištu, ktorú by ste museli odklikávať.</p>

        <h2>Cookies, ktoré používame</h2>
        <div class="tablewrap"><table>
            <thead><tr><th>Názov</th><th>Typ</th><th>Účel</th><th>Platnosť</th><th>Poskytovateľ</th></tr></thead>
            <tbody>
            <tr><td><code>PHPSESSID</code></td>
                <td>nevyhnutné (technické)</td>
                <td>Relácia návštevníka: ochrana formulárov pred falošným a automatickým odosielaním (bezpečnostný token), zobrazenie potvrdenia po odoslaní formulára, krátkodobé povolenie na stiahnutie checklistu po zadaní e-mailu. Neobsahuje osobné údaje, iba náhodný identifikátor.</td>
                <td>relácia – zmizne po zatvorení prehliadača</td>
                <td>nezdoba.sk (naše, prvej strany)</td></tr>
            <tr><td><code>nzadmin</code></td>
                <td>nevyhnutné (technické)</td>
                <td>Prihlásenie do administrácie webu. Vzniká <strong>len správcovi webu</strong> po prihlásení do administrácie, bežným návštevníkom sa nenastavuje.</td>
                <td>relácia</td>
                <td>nezdoba.sk (naše, prvej strany)</td></tr>
            </tbody>
        </table></div>

        <h2>Prečo nepotrebujeme váš súhlas</h2>
        <p>Nevyhnutné cookies, bez ktorých formuláre nemôžu bezpečne fungovať, sa podľa zákona o elektronických komunikáciách nemusia schvaľovať. Ich použitie vychádza z nášho oprávneného záujmu na bezpečnosti webu (čl. 6 ods. 1 písm. f) GDPR). Žiadne iné cookies sa nenastavujú.</p>

        <h2>Čo web nepoužíva</h2>
        <ul>
            <li>analytické nástroje (Google Analytics, Matomo a podobne),</li>
            <li>reklamné a remarketingové pixely (Meta, Google Ads, LinkedIn a iné),</li>
            <li>vložené mapy, videá alebo tlačidlá sociálnych sietí, ktoré by sledovali návštevníkov,</li>
            <li>externé písma (písma sú uložené priamo na našom serveri, váš prehliadač neposiela údaje tretím stranám),</li>
            <li>lokálne úložisko prehliadača (localStorage) na sledovanie.</li>
        </ul>
        <p>Ak by sme v budúcnosti nasadili nástroje, ktoré cookies na iné účely potrebujú, najprv na to zobrazíme lištu so žiadosťou o súhlas a túto stránku aktualizujeme.</p>

        <h2>Ako cookies spravovať alebo zmazať</h2>
        <p>Cookies môžete kedykoľvek zmazať alebo zablokovať v nastaveniach prehliadača:</p>
        <ul>
            <li><a href="https://support.google.com/chrome/answer/95647" target="_blank" rel="noopener">Google Chrome</a></li>
            <li><a href="https://support.mozilla.org/sk/kb/vymazanie-cookies" target="_blank" rel="noopener">Mozilla Firefox</a></li>
            <li><a href="https://support.apple.com/sk-sk/guide/safari/sfri11471/mac" target="_blank" rel="noopener">Safari</a></li>
            <li><a href="https://support.microsoft.com/sk-sk/microsoft-edge" target="_blank" rel="noopener">Microsoft Edge</a></li>
        </ul>
        <p>Ak technické cookie zablokujete, kontaktný formulár a stiahnutie checklistu nemusia fungovať, pretože ich nevieme bezpečne overiť. Dopyt nám môžete vždy poslať aj e-mailom na <a href="mailto:<?= $mail ?>"><?= $mail ?></a>.</p>

        <h2>Súvisiace informácie</h2>
        <p>Viac o tom, ako nakladáme s osobnými údajmi, nájdete v <a href="ochrana-osobnych-udajov.php">zásadách ochrany osobných údajov</a>. Otázky k cookies nám môžete poslať na <a href="mailto:<?= $mail ?>"><?= $mail ?></a>.</p>

        <p><small>Účinné od: 15. 12. 2026</small></p>
    </div>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
