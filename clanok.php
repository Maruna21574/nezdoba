<?php
require_once __DIR__ . '/inc/config.php';
require_once __DIR__ . '/inc/articles.php';
$slug = preg_replace('/[^a-z0-9-]/', '', (string)($_GET['s'] ?? ''));
$article = article_by_slug($ARTICLES, $slug);
if (!$article) {
    http_response_code(404);
    $pageTitle = 'Článok sa nenašiel | NEZDOBA';
    $pageDesc = 'Požadovaný článok neexistuje.';
    require __DIR__ . '/inc/header.php';
    require __DIR__ . '/inc/parts.php';
    page_hero('Poradňa', 'Článok sa nenašiel', 'Skúste sa vrátiť na prehľad článkov.', 'IMG_9509.jpeg');
    echo '<section class="section"><div class="container container--narrow center-cta"><a class="btn btn--primary btn--lg" href="poradna.php">Späť do Poradne</a></div></section>';
    require __DIR__ . '/inc/footer.php';
    exit;
}
$pageTitle = $article['title'] . ' | Poradňa NEZDOBA';
$pageDesc = $article['excerpt'];
$pageImage = $article['img'];
$activePage = 'poradna.php';
require __DIR__ . '/inc/header.php';
require __DIR__ . '/inc/parts.php';
page_hero($article['tag'] . ' · ' . $article['read'] . ' min čítania', $article['title'], $article['excerpt'], $article['img']);
$others = array_values(array_filter($ARTICLES, fn($a) => $a['slug'] !== $article['slug']));
?>
<script type="application/ld+json"><?= json_encode([
    '@context' => 'https://schema.org', '@type' => 'Article',
    'headline' => $article['title'], 'description' => $article['excerpt'],
    'datePublished' => $article['date'], 'image' => SITE_URL . '/assets/img/' . $article['img'],
    'author' => ['@type' => 'Organization', 'name' => 'NEZDOBA'],
    'publisher' => ['@type' => 'Organization', 'name' => $CONTACT['company']],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
<article class="section">
    <div class="container container--narrow">
        <p class="article-meta"><a href="poradna.php">← Poradňa</a> · <?= e(sk_date($article['date'])) ?></p>
        <div class="prose prose--article"><?= $article['body'] ?></div>
    </div>
</article>

<section class="section section--paper">
    <div class="container">
        <?php render_checklist_box('clanok-' . $article['slug'], 'clbox--compact'); ?>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php section_head('Ďalšie články', 'Mohlo by vás zaujímať'); ?>
        <div class="articles articles--three">
            <?php foreach (array_slice($others, 0, 3) as $a): ?>
                <a class="acard reveal" href="clanok.php?s=<?= e($a['slug']) ?>">
                    <span class="acard__img" style="background-image:url('assets/img/<?= e($a['img']) ?>')"></span>
                    <span class="acard__body">
                        <span class="acard__meta"><b><?= e($a['tag']) ?></b> · <?= (int)$a['read'] ?> min</span>
                        <strong class="acard__title"><?= e($a['title']) ?></strong>
                    </span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php cta_band(); require __DIR__ . '/inc/footer.php'; ?>
