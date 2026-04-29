<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/news-data.php';

$slug = isset($_GET['slug']) ? (string) $_GET['slug'] : '';
$article = null;
foreach ($allNews as $item) {
    if ($item['slug'] === $slug) {
        $article = $item;
        break;
    }
}
$article ??= $allNews[0];
$hotMovies = array_values(array_filter($movies, static fn (array $movie): bool => !empty($movie['hot'])));
$currentSlug = $article['slug'];
$sameSectionNews = array_values(array_filter(
    $allNews,
    static fn (array $item): bool => $item['slug'] !== $currentSlug && $item['section'] === $article['section']
));
$otherSectionNews = array_values(array_filter(
    $allNews,
    static fn (array $item): bool => $item['slug'] !== $currentSlug && $item['section'] !== $article['section']
));
$otherNews = array_slice(array_merge($sameSectionNews, $otherSectionNews), 0, 7);

$pageTitle = $article['title'];
$activePage = 'tin-moi';
require __DIR__ . '/includes/header.php';
?>

<section class="news-detail-original">
    <div class="container">
        <div class="news-detail-layout">
            <article class="news-detail-main">
                <h1><?= e($article['title']) ?></h1>
                <img class="news-detail-cover" src="<?= e($article['image']) ?>" alt="<?= e($article['title']) ?>">
                <div class="news-detail-copy">
                    <?php if (!empty($article['html'])): ?>
                        <?= $article['html'] ?>
                    <?php else: ?>
                        <?php foreach ($article['content'] as $paragraph): ?>
                            <p><?= e($paragraph) ?></p>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </article>

            <aside class="hot-movies-panel news-detail-hot">
                <h2>PHIM ĐANG HOT</h2>
                <div class="hot-movies-grid">
                    <?php foreach (array_slice($hotMovies, 0, 4) as $movie): ?>
                        <article class="hot-movie-item">
                            <button class="poster-wrap hot-movie-poster" type="button" data-trailer="<?= e($movie['trailer']) ?>" data-title="<?= e($movie['title']) ?>">
                                <img src="<?= e($movie['image']) ?>" alt="<?= e($movie['title']) ?>">
                                <span class="poster-age"><?= e($movie['age']) ?></span>
                                <span class="poster-play"><i class="fa fa-play-circle"></i></span>
                            </button>
                            <h3><?= e($movie['title']) ?></h3>
                        </article>
                    <?php endforeach; ?>
                </div>
            </aside>
        </div>

        <?php if ($otherNews): ?>
            <section class="news-other-section">
                <h2>TIN TỨC KHÁC</h2>
                <div class="news-other-grid">
                    <?php foreach ($otherNews as $item): ?>
                        <article class="news-other-card">
                            <a href="tin-moi-chi-tiet.php?slug=<?= e($item['slug']) ?>">
                                <img src="<?= e($item['image']) ?>" alt="<?= e($item['title']) ?>">
                                <span><?= e($item['title']) ?></span>
                            </a>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>
    </div>
</section>

<div class="beta-modal" id="trailerModal" aria-hidden="true">
    <div class="beta-modal-dialog trailer-dialog">
        <button class="modal-close" type="button" data-close-modal>&times;</button>
        <h3 id="trailerTitle"></h3>
        <div class="trailer-frame">
            <iframe id="trailerFrame" src="" allow="autoplay; encrypted-media" allowfullscreen></iframe>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
