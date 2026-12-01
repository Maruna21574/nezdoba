<?php
$pageTitle = 'Poradňa | Rady k stavbe, rozpočtu a plánovaniu – NEZDOBA';
$pageDesc = 'Praktické rady pre stavebníkov: čo skontrolovať pred stavbou, prečo sa stavby predražujú, ako vyzerá dobrý harmonogram. Plus checklist na stiahnutie zadarmo.';
$pageImage = 'IMG_9509.jpeg';
require __DIR__ . '/inc/header.php';
require __DIR__ . '/inc/parts.php';
require __DIR__ . '/inc/articles.php';
page_hero('Poradňa', 'Rady pre ľudí, ktorí plánujú stavať', 'Krátke a praktické články o plánovaní, rozpočte a riadení stavby – bez zbytočnej vaty.', 'IMG_9509.jpeg');
?>
<section class="section">
    <div class="container">
        <?php render_checklist_box('poradna'); ?>
    </div>
</section>

<section class="section section--paper">
    <div class="container">
        <?php section_head('Články', 'Čo sa oplatí vedieť pred stavbou', 'Krátke čítanie, ktoré vám môže ušetriť čas aj peniaze.'); ?>
        <div class="articles articles--list">
            <?php foreach ($ARTICLES as $i => $a): ?>
                <a class="acard reveal<?= $i === 0 ? ' acard--lead' : '' ?>" href="clanok.php?s=<?= e($a['slug']) ?>">
                    <span class="acard__img" style="background-image:url('assets/img/<?= e($a['img']) ?>')"></span>
                    <span class="acard__body">
                        <span class="acard__meta"><b><?= e($a['tag']) ?></b> · <?= e(sk_date($a['date'])) ?> · <?= (int)$a['read'] ?> min čítania</span>
                        <strong class="acard__title"><?= e($a['title']) ?></strong>
                        <span class="acard__excerpt"><?= e($a['excerpt']) ?></span>
                        <span class="link-arrow">Čítať článok <?= icon('arrow') ?></span>
                    </span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php cta_band('Máte konkrétnu otázku k vašej stavbe?', 'Napíšte nám alebo si dohodnite nezáväzný call – úvodná konzultácia je za 0 €.'); require __DIR__ . '/inc/footer.php'; ?>
