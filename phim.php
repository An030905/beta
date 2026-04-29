<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Phim';
$activePage = 'phim';
require __DIR__ . '/includes/header.php';
?>

<section class="movie-page">
    <div class="container">
        <div class="movie-tabs" data-tabs>
            <button type="button" data-filter="coming">PHIM SẮP CHIẾU</button>
            <button class="active" type="button" data-filter="now">PHIM ĐANG CHIẾU</button>
            <button type="button" data-filter="special">SUẤT CHIẾU ĐẶC BIỆT</button>
        </div>

        <div class="movie-grid movie-grid-original">
            <?php foreach ($movies as $movie): ?>
                <article class="movie-card" data-movie-card data-category="<?= e($movie['category']) ?>">
                    <div class="poster-wrap">
                        <img src="<?= e($movie['image']) ?>" alt="<?= e($movie['title']) ?>">
                        <span class="poster-age"><?= e($movie['age']) ?></span>
                        <?php if (!empty($movie['hot'])): ?>
                            <span class="poster-hot">HOT</span>
                        <?php endif; ?>
                        <button class="poster-play" type="button" data-trailer="<?= e($movie['trailer']) ?>" data-title="<?= e($movie['title']) ?>">
                            <i class="fa fa-play-circle"></i>
                        </button>
                    </div>
                    <div class="movie-info">
                        <h3 class="card-title"><?= e($movie['title']) ?></h3>
                        <p><strong>Thể loại:</strong> <?= e($movie['genre']) ?></p>
                        <p><strong>Thời lượng:</strong> <?= e($movie['duration']) ?></p>
                        <button class="ticket-link" type="button" data-showtimes data-title="<?= e($movie['title']) ?>">
                            <span><i class="fa fa-ticket"></i></span> Mua vé
                        </button>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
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

<div class="beta-modal" id="showtimesModal" aria-hidden="true">
    <div class="beta-modal-dialog showtimes-dialog">
        <button class="modal-close" type="button" data-close-modal>&times;</button>
        <h3>LỊCH CHIẾU - <span id="showtimesTitle"></span></h3>
        <h2>Rạp <span>Beta Thái Nguyên</span></h2>
        <div class="showtime-days">
            <button class="active" type="button">Hôm nay</button>
            <button type="button">Ngày mai</button>
            <button type="button">Cuối tuần</button>
        </div>
        <div class="showtime-list">
            <?php foreach (['09:30', '12:15', '15:40', '19:20', '21:45'] as $time): ?>
                <button type="button" data-confirm-ticket><?= e($time) ?></button>
            <?php endforeach; ?>
        </div>
        <p class="modal-note">Chọn suất chiếu để tiếp tục đặt vé.</p>
    </div>
</div>

<div class="beta-toast" id="ticketToast">Tính năng đặt vé demo đã được chọn.</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
