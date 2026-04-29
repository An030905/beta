<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Lịch chiếu theo rạp';
$activePage = 'lich-chieu';
require __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div class="container">
        <h1>Lịch chiếu theo rạp</h1>
        <p>Chọn rạp, ngày chiếu và suất chiếu phù hợp để đặt vé nhanh.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="filter-bar">
            <select class="form-control">
                <?php foreach ($cinemas as $cinema): ?>
                    <option><?= e($cinema['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <input class="form-control" type="date" value="<?= date('Y-m-d') ?>">
            <select class="form-control">
                <option>Tất cả phim</option>
                <?php foreach ($movies as $movie): ?>
                    <option><?= e($movie['title']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <h2 class="section-title">Suất chiếu hôm nay</h2>
        <div class="movie-grid">
            <?php foreach ($movies as $movie): ?>
                <article class="movie-card">
                    <img src="<?= e($movie['image']) ?>" alt="<?= e($movie['title']) ?>">
                    <div class="card-body">
                        <span class="badge-age"><?= e($movie['age']) ?></span>
                        <h3 class="card-title"><?= e($movie['title']) ?></h3>
                        <p><?= e($movie['status']) ?> tại Beta Thái Nguyên</p>
                        <div class="showtimes">
                            <?php foreach ($movie['times'] as $time): ?>
                                <span><?= e($time) ?></span>
                            <?php endforeach; ?>
                        </div>
                        <a class="btn-ticket" href="#">Mua vé</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

