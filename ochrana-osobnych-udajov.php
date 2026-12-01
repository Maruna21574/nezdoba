<?php
$pageTitle = 'Ochrana osobných údajov | NEZDOBA';
$pageDesc = 'Informácie o spracúvaní osobných údajov zo vstupného formulára na webe NEZDOBA.';
require __DIR__ . '/inc/header.php';
require __DIR__ . '/inc/parts.php';
page_hero('Právne informácie', 'Ochrana osobných údajov', 'Ako spracúvame údaje, ktoré nám zadáte vo formulári.', 'IMG_0407.jpeg');
?>
<section class="section">
    <div class="container container--narrow prose">
        <h2>Prevádzkovateľ</h2>
        <p><?= e($CONTACT['company']) ?>, IČO: <?= e($CONTACT['ico']) ?>, <?= e($CONTACT['city']) ?>. Kontakt: <a href="mailto:<?= e($CONTACT['email']) ?>"><?= e($CONTACT['email']) ?></a>.</p>

        <h2>Aké údaje spracúvame</h2>
        <p>Údaje, ktoré nám sami poskytnete vo formulári: meno a priezvisko, telefón, e-mail, lokalita stavby, typ projektu, plánovaný termín, orientačný rozpočet a opis projektu. Ak použijete kalkulačku ponuky, spracúvame aj zvolené parametre.</p>

        <h2>Checklist a zasielanie tipov</h2>
        <p>Ak si stiahnete checklist, spracúvame váš e-mail na jeho sprístupnenie a – na základe vášho súhlasu (čl. 6 ods. 1 písm. a) GDPR) – na občasné zasielanie tipov k stavbe. Súhlas môžete kedykoľvek odvolať e-mailom, údaj následne vymažeme.</p>

        <h2>Účel a právny základ</h2>
        <p>Údaje používame na vybavenie vášho dopytu, kontaktovanie vás a prípravu ponuky. Právnym základom je opatrenie pred uzatvorením zmluvy na žiadosť dotknutej osoby (čl. 6 ods. 1 písm. b) GDPR).</p>

        <h2>Príjemcovia</h2>
        <p>Údaje môžu spracúvať len poskytovatelia, ktorých potrebujeme na prevádzku webu a e-mailovej komunikácie (webhosting a e-mail). Údaje nepredávame tretím stranám.</p>

        <h2>Doba uchovávania</h2>
        <p>Ak k spolupráci nedôjde, údaje uchovávame najviac 12 mesiacov od posledného kontaktu. Ak spolupráca vznikne, údaje uchovávame po dobu vyžadovanú zákonom.</p>

        <h2>Vaše práva</h2>
        <p>Máte právo na prístup k údajom, ich opravu, vymazanie, obmedzenie spracúvania, prenosnosť a právo namietať. Svoje práva môžete uplatniť e-mailom. Máte tiež právo podať sťažnosť Úradu na ochranu osobných údajov SR.</p>

        <h2>Cookies</h2>
        <p>Web nepoužíva analytické ani marketingové cookies. Technické (session) cookie sa používa výlučne na zabezpečenie formulára proti zneužitiu.</p>

        <p><small>Posledná aktualizácia: <?= date('d.m.Y') ?></small></p>
    </div>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
