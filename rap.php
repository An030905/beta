<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Rạp';
$activePage = 'rap';
$featuredCinema = $cinemas[0];
$hotMovies = array_values(array_filter($movies, static fn (array $movie): bool => !empty($movie['hot'])));
require __DIR__ . '/includes/header.php';
?>

<section class="cinema-original-page">
    <div class="container">
        <div class="cinema-original-layout">
            <article class="cinema-original-main">
                <h1><?= e($featuredCinema['name']) ?></h1>

                <img class="cinema-original-image" src="files.betacorp.vn/media/images/2024/04/05/thumbnail-1-144816-050424-68.jpg" alt="<?= e($featuredCinema['name']) ?>">

                <div class="cinema-original-copy">
                    <p>Beta Cinemas Thái Nguyên có vị trí trung tâm, tọa lạc tại Hoàng Gia Plaza. Rạp tự hào là rạp phim tư nhân duy nhất và đầu tiên sở hữu hệ thống phòng chiếu phim đạt chuẩn Hollywood tại TP. Thái Nguyên.</p>
                    <p>Rạp được trang bị hệ thống máy chiếu, âm thanh hiện đại, không gian trẻ trung cùng khu vực bắp nước tiện lợi, mang đến trải nghiệm điện ảnh chất lượng với mức giá hợp lý.</p>
                    <p>2D chỉ từ 40.000 VNĐ và giá vé 3D chỉ từ 60.000 VNĐ. Không chỉ có vậy, rạp còn có nhiều chương trình khuyến mại, ưu đãi hằng tuần như đồng giá vé vào các ngày Thứ 3 vui vẻ, Thứ 4 Beta's Day, đồng giá vé cho học sinh sinh viên, người cao tuổi, trẻ em.....</p>

                    <h2>Thông tin liên hệ</h2>
                    <p><em>Địa chỉ: Lô 1000 m2, Tầng 1, Tòa nhà Hoàng Gia Plaza, số 259 đường Quang Trung, Phường Phan Đình Phùng, Tỉnh Thái Nguyên.</em></p>
                    <p><em>Hotline: <a href="tel:0867460053">0867 460 053</a></em></p>
                    <p>Mua phiếu quà tặng, mua vé số lượng lớn, đặt phòng chiếu tổ chức hội nghị, trưng bày quảng cáo liên hệ với hotline để được hưởng ưu đãi tốt nhất bạn nhé!</p>
                </div>

                <div class="cinema-map">
                    <iframe title="Beta Cineplex Thái Nguyên" src="https://www.google.com/maps?q=Beta%20Cineplex%20Thai%20Nguyen&output=embed" loading="lazy"></iframe>
                </div>
            </article>

            <aside class="hot-movies-panel">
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
