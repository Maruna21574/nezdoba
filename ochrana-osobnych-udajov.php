<?php
$pageTitle = 'Ochrana osobných údajov (GDPR) | NEZDOBA';
$pageDesc = 'Zásady ochrany osobných údajov NEZDOBA: aké údaje spracúvame, prečo, ako dlho, komu ich poskytujeme a aké máte práva podľa GDPR.';
require __DIR__ . '/inc/header.php';
require __DIR__ . '/inc/parts.php';
page_hero('Právne informácie', 'Ochrana osobných údajov', 'Zrozumiteľne o tom, aké údaje spracúvame, prečo a aké máte práva.', 'IMG_0407.jpeg');
$mail = e($CONTACT['email']);
?>
<section class="section">
    <div class="container container--narrow prose">
        <p>Vaše súkromie berieme vážne. Tieto zásady vysvetľujú, ako spracúvame osobné údaje pri používaní webu <strong>nezdoba.sk</strong> podľa Nariadenia (EÚ) 2016/679 (GDPR) a zákona č. 18/2018 Z. z. o ochrane osobných údajov. Web nepoužíva žiadnu analytiku, reklamu ani sledovanie správania návštevníkov.</p>

        <h2>1. Kto je prevádzkovateľ</h2>
        <p><strong><?= e($CONTACT['company']) ?></strong>, IČO: <?= e($CONTACT['ico']) ?>, sídlo: <?= e($CONTACT['city']) ?>, Slovensko (ďalej „my“ alebo „prevádzkovateľ“).<br>
        E-mail pre všetky otázky k osobným údajom: <a href="mailto:<?= $mail ?>"><?= $mail ?></a><?php if (!empty($CONTACT['phone'])): ?>, telefón: <?= e($CONTACT['phone']) ?><?php endif; ?>.</p>
        <p>Zodpovednú osobu sme nemenovali, pretože nám to zákon neukladá. Všetky vaše požiadavky vybavuje priamo prevádzkovateľ.</p>

        <h2>2. Aké údaje spracúvame, prečo a na akom základe</h2>
        <div class="tablewrap"><table>
            <thead><tr><th>Situácia</th><th>Údaje</th><th>Účel</th><th>Právny základ</th><th>Doba uchovávania</th></tr></thead>
            <tbody>
            <tr><td><strong>Kontaktný formulár a kalkulačka ponuky</strong></td>
                <td>meno, telefón, e-mail, lokalita, typ projektu, termín, rozpočet, text správy, zvolené parametre kalkulačky, IP adresa a čas odoslania</td>
                <td>vybavenie dopytu, kontaktovanie vás, príprava ponuky</td>
                <td>čl. 6 ods. 1 písm. b) GDPR – opatrenia pred uzavretím zmluvy na vašu žiadosť</td>
                <td>ak k spolupráci nedôjde, najviac 12 mesiacov od posledného kontaktu; ak vznikne zmluva, po dobu vyžadovanú zákonom</td></tr>
            <tr><td><strong>Checklist a zasielanie tipov</strong></td>
                <td>e-mail, zdroj prihlásenia (stránka), IP adresa a čas prihlásenia</td>
                <td>zaslanie checklistu a občasné tipy k stavbe</td>
                <td>čl. 6 ods. 1 písm. a) GDPR – váš súhlas</td>
                <td>do odvolania súhlasu (odhlásenia)</td></tr>
            <tr><td><strong>Automatické potvrdenia a e-maily k vášmu dopytu</strong></td>
                <td>meno, e-mail, obsah dopytu</td>
                <td>potvrdenie prijatia dopytu a ďalšia komunikácia k nemu</td>
                <td>čl. 6 ods. 1 písm. b) GDPR</td>
                <td>rovnako ako dopyt</td></tr>
            <tr><td><strong>Zmluvná a účtovná agenda</strong> (ak sa stanete zákazníkom)</td>
                <td>identifikačné a kontaktné údaje, údaje o zákazke a platbách</td>
                <td>plnenie zmluvy, fakturácia, účtovníctvo a dane</td>
                <td>čl. 6 ods. 1 písm. b) a c) GDPR – zmluva a zákonná povinnosť</td>
                <td>podľa zákonov (napr. účtovné doklady 10 rokov)</td></tr>
            <tr><td><strong>Zabezpečenie webu a ochrana pred spamom</strong></td>
                <td>IP adresa (pri limite odoslaní iba ako nezvratný odtlačok), čas a typ požiadavky, technické údaje prehliadača</td>
                <td>ochrana formulárov pred zneužitím, odhaľovanie útokov, stabilita webu</td>
                <td>čl. 6 ods. 1 písm. f) GDPR – oprávnený záujem na bezpečnosti webu</td>
                <td>odtlačok IP pre limit najviac 1 hodinu; serverové logy podľa nastavenia hostingu (zvyčajne niekoľko týždňov až mesiacov)</td></tr>
            <tr><td><strong>Uplatnenie vašich práv a vybavenie sťažností</strong></td>
                <td>údaje potrebné na overenie totožnosti a vybavenie žiadosti</td>
                <td>splnenie povinností voči vám a preukázanie ich splnenia</td>
                <td>čl. 6 ods. 1 písm. c) a f) GDPR</td>
                <td>po dobu premlčacej lehoty (spravidla 3 roky)</td></tr>
            </tbody>
        </table></div>
        <p>Poskytnutie údajov vo formulári je dobrovoľné. Bez mena, telefónu a e-mailu však nevieme dopyt vybaviť. Pre stiahnutie checklistu je potrebný súhlas so spracovaním e-mailu; tipy sa môžete kedykoľvek odhlásiť.</p>

        <h2>3. Čo nerobíme</h2>
        <ul>
            <li>Nepoužívame analytické (napr. Google Analytics), reklamné ani sledovacie nástroje a pixely.</li>
            <li>Nevkladáme na web obsah tretích strán, ktorý by sledoval návštevníkov (mapy, sociálne tlačidlá, vložené videá). Písma aj videá sú uložené priamo na našom serveri.</li>
            <li>Nerobíme automatizované rozhodovanie ani profilovanie s právnymi účinkami. Kalkulačka ponuky zobrazuje len orientačný výpočet a nie je záväzná.</li>
            <li>Vaše údaje nepredávame ani neprenajímame.</li>
        </ul>

        <h2>4. Komu údaje poskytujeme</h2>
        <p>Údaje sprístupňujeme iba v nevyhnutnom rozsahu:</p>
        <ul>
            <li><strong>poskytovateľ webhostingu a e-mailových služieb</strong> (sprostredkovateľ) – prevádzka webu, uloženie údajov a doručovanie e-mailov. Webhosting zabezpečuje spoločnosť Websupport, s. r. o., so sídlom na Slovensku,</li>
            <li><strong>účtovník, právny alebo daňový poradca</strong> – ak je to potrebné pri zmluvnom vzťahu, viazaní mlčanlivosťou,</li>
            <li><strong>orgány verejnej moci</strong> – len ak nám to ukladá zákon.</li>
        </ul>
        <p>Dodávateľom stavebných prác alebo iným tretím stranám údaje o vašom dopyte neposkytujeme bez vášho vedomia a súhlasu.</p>

        <h2>5. Prenos do tretích krajín</h2>
        <p>Údaje spracúvame na serveroch v Slovenskej republike alebo v rámci Európskej únie. Do krajín mimo EÚ/EHP ich nepreposielame.</p>

        <h2>6. Cookies a podobné technológie</h2>
        <p>Web používa iba nevyhnutné technické cookie (reláciu), ktoré chráni formuláre pred zneužitím a nevyžaduje súhlas. Žiadne analytické ani marketingové cookies nepoužívame. Podrobný zoznam nájdete na stránke <a href="cookies.php">Cookies</a>.</p>

        <h2>7. Zasielanie tipov a odhlásenie</h2>
        <p>Tipy k stavbe vám posielame len ak ste dali súhlas pri stiahnutí checklistu. V každom e-maile je odkaz na odhlásenie (<a href="unsubscribe.php">odhlásenie z odberu</a>). Môžete nám tiež napísať na <a href="mailto:<?= $mail ?>"><?= $mail ?></a>. Po odhlásení váš e-mail zo zoznamu odstránime. Odvolanie súhlasu nemá vplyv na zákonnosť spracúvania pred jeho odvolaním.</p>

        <h2>8. Vaše práva</h2>
        <p>Podľa GDPR máte právo:</p>
        <ul>
            <li><strong>na prístup</strong> k údajom, ktoré o vás spracúvame, a na kópiu (čl. 15),</li>
            <li><strong>na opravu</strong> nesprávnych alebo neúplných údajov (čl. 16),</li>
            <li><strong>na vymazanie</strong>, ak na spracúvanie nie je dôvod (čl. 17),</li>
            <li><strong>na obmedzenie spracúvania</strong> (čl. 18),</li>
            <li><strong>na prenosnosť</strong> údajov, ktoré ste nám poskytli, v bežne používanom formáte (čl. 20),</li>
            <li><strong>namietať</strong> spracúvanie založené na oprávnenom záujme (čl. 21),</li>
            <li><strong>odvolať súhlas</strong> kedykoľvek, rovnako jednoducho, ako ste ho dali (čl. 7 ods. 3),</li>
            <li><strong>podať sťažnosť</strong> dozornému orgánu.</li>
        </ul>
        <p>Svoje práva uplatníte e-mailom na <a href="mailto:<?= $mail ?>"><?= $mail ?></a>. Na žiadosť odpovieme najneskôr do jedného mesiaca. Aby sme údaje nevydali nesprávnej osobe, môžeme vás požiadať o overenie totožnosti. Vybavenie žiadosti je bezplatné.</p>
        <div class="note"><strong>Dozorný orgán:</strong> Úrad na ochranu osobných údajov Slovenskej republiky, Budova Hraničná 12, 820 07 Bratislava 27, <a href="https://dataprotection.gov.sk" target="_blank" rel="noopener">dataprotection.gov.sk</a>. Sťažnosť môžete podať aj v inom členskom štáte EÚ, v ktorom bývate alebo pracujete.</div>

        <h2>9. Zabezpečenie údajov</h2>
        <p>Údaje chránime primeranými technickými a organizačnými opatreniami: web beží cez šifrované spojenie (HTTPS), priečinok s dopytmi a zoznamom odberateľov nie je z internetu dostupný, administrácia je chránená heslom, zámkom po opakovaných zlých pokusoch a ochranou formulárov proti zneužitiu, odkazy na stiahnutie checklistu a na odhlásenie sú podpísané a časovo obmedzené. Prístup k údajom majú len oprávnené osoby.</p>

        <h2>10. Deti</h2>
        <p>Web je určený dospelým osobám. Vedome nezbierame údaje od osôb mladších ako 16 rokov. Ak ste rodič a myslíte si, že nám dieťa poslalo údaje, napíšte nám a údaje vymažeme.</p>

        <h2>11. Odkazy na iné stránky</h2>
        <p>Web môže odkazovať na iné stránky (napr. sociálne siete alebo úrad). Za ich obsah a spracúvanie údajov nezodpovedáme. Pred ich použitím si prečítajte ich zásady.</p>

        <h2>12. Zmeny zásad</h2>
        <p>Zásady môžeme upraviť, ak sa zmení náš web, služby alebo legislatíva. Aktuálna verzia je vždy na tejto stránke.</p>

        <p><small>Účinné od: 15. 12. 2026</small></p>
    </div>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
