<?php
require_once __DIR__ . '/inc/config.php';
$pageTitle = t('poradna.meta.title', 'Poradňa pre stavebníkov – rozpočet, harmonogram | NEZDOBA');
$pageDesc = t('poradna.meta.desc', 'Praktické rady pre stavbu domu: čo skontrolovať pred stavbou, prečo sa stavby predražujú, ako vyzerá dobrý harmonogram. Checklist zadarmo.');
$pageImage = 'IMG_9509.jpeg';
require __DIR__ . '/inc/header.php';
require __DIR__ . '/inc/parts.php';
require __DIR__ . '/inc/articles.php';
page_hero(t('poradna.hero.eyebrow', 'Poradňa'), t('poradna.hero.title', 'Rady pre ľudí, ktorí plánujú stavať'), t('poradna.hero.lead', 'Krátke a praktické články o plánovaní, rozpočte a riadení stavby – bez zbytočnej vaty.'), timg('poradna.hero.img', 'IMG_9509.jpeg'));
?>
<section class="section">
    <div class="container">
        <?php render_checklist_box('poradna'); ?>
    </div>
</section>

<section class="section section--paper">
    <div class="container">
        <?php section_head(t('poradna.articles.eyebrow', 'Články'), t('poradna.articles.title', 'Čo sa oplatí vedieť pred stavbou'), t('poradna.articles.lead', 'Krátke čítanie, ktoré vám môže ušetriť čas aj peniaze.')); ?>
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

<section class="section">
    <div class="container container--narrow">
        <?php section_head(t('poradna.faq.eyebrow', 'Časté otázky'), t('poradna.faq.title', 'Riadenie stavby: odpovede na otázky stavebníkov'), t('poradna.faq.lead', 'Cena, rozsah služby, dodávatelia, pôsobnosť – najčastejšie otázky pred začatím stavby.'), true); ?>
        <?php render_faq($FAQ); ?>
    </div>
</section>

<?php cta_band(t('poradna.cta.title', 'Máte konkrétnu otázku k vašej stavbe?'), t('poradna.cta.text', 'Napíšte nám alebo si dohodnite nezáväzný call – úvodná konzultácia je za 0 €.')); require __DIR__ . '/inc/footer.php'; ?>
