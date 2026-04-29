<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/news-data.php';

$pageTitle = 'Tin mới và ưu đãi';
$activePage = 'tin-moi';
require __DIR__ . '/includes/header.php';
?>

<section class="news-original-page">
    <div class="container">
        <div class="news-side-layout">
            <article class="news-side-feature">
                <a href="tin-moi-chi-tiet.php?slug=<?= e($sideNews[0]['slug']) ?>">
                    <img src="<?= e($sideNews[0]['image']) ?>" alt="<?= e($sideNews[0]['title']) ?>">
                    <span><?= e($sideNews[0]['title']) ?></span>
                </a>
            </article>

            <div class="news-side-top">
                <?php foreach (array_slice($sideNews, 1, 2) as $item): ?>
                    <article class="news-side-card">
                        <a href="tin-moi-chi-tiet.php?slug=<?= e($item['slug']) ?>">
                            <img src="<?= e($item['image']) ?>" alt="<?= e($item['title']) ?>">
                        </a>
                        <h2><a href="tin-moi-chi-tiet.php?slug=<?= e($item['slug']) ?>"><?= e($item['title']) ?></a></h2>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="news-carousel-row">
            <button type="button" aria-label="Trước"><i class="fa fa-angle-left"></i></button>
            <div class="news-carousel-grid">
                <?php foreach (array_slice($sideNews, 3, 4) as $item): ?>
                    <article class="news-side-card">
                        <a href="tin-moi-chi-tiet.php?slug=<?= e($item['slug']) ?>">
                            <img src="<?= e($item['image']) ?>" alt="<?= e($item['title']) ?>">
                        </a>
                        <h2><a href="tin-moi-chi-tiet.php?slug=<?= e($item['slug']) ?>"><?= e($item['title']) ?></a></h2>
                    </article>
                <?php endforeach; ?>
            </div>
            <button type="button" aria-label="Sau"><i class="fa fa-angle-right"></i></button>
        </div>

        <div class="news-section-head">
            <h1>KHUYẾN MÃI MỚI</h1>
            <a href="#">Xem thêm</a>
        </div>

        <div class="news-promo-row">
            <?php foreach (array_slice($promotionNews, 3, 4) as $item): ?>
                <article class="news-side-card">
                    <a href="tin-moi-chi-tiet.php?slug=<?= e($item['slug']) ?>">
                        <img src="<?= e($item['image']) ?>" alt="<?= e($item['title']) ?>">
                    </a>
                    <h2><a href="tin-moi-chi-tiet.php?slug=<?= e($item['slug']) ?>"><?= e($item['title']) ?></a></h2>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="news-section-head news-ben-le-head">
            <h1>TIN BÊN LỀ</h1>
            <a href="#">Xem thêm</a>
        </div>

        <div class="news-side-layout news-bottom-layout">
            <article class="news-side-feature">
                <a href="tin-moi-chi-tiet.php?slug=<?= e($sideNews[0]['slug']) ?>">
                    <img src="<?= e($sideNews[0]['image']) ?>" alt="<?= e($sideNews[0]['title']) ?>">
                </a>
            </article>
            <div class="news-side-top">
                <?php foreach (array_slice($sideNews, 1, 2) as $item): ?>
                    <article class="news-side-card">
                        <a href="tin-moi-chi-tiet.php?slug=<?= e($item['slug']) ?>">
                            <img src="<?= e($item['image']) ?>" alt="<?= e($item['title']) ?>">
                        </a>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
