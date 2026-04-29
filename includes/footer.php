<?php
declare(strict_types=1);
?>
</main>

<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <img class="footer-logo" src="Assets/Common/logo/logo-white.png" alt="Beta Cinemas">
            <p>Beta Cinemas mang đến trải nghiệm điện ảnh hiện đại với mức giá hợp lý.</p>
        </div>
        <div>
            <h4>Hệ thống rạp</h4>
            <?php foreach (array_slice($cinemas, 0, 5) as $cinema): ?>
                <p><i class="fa fa-angle-right"></i> <?= e($cinema['name']) ?> - <?= e($cinema['hotline']) ?></p>
            <?php endforeach; ?>
        </div>
        <div>
            <h4>Liên hệ</h4>
            <p>Hotline: 1900 638 362</p>
            <p>Email: cskh@betacorp.vn</p>
            <div class="socials">
                <a href="#"><i class="fa fa-facebook"></i></a>
                <a href="#"><i class="fa fa-youtube-play"></i></a>
                <a href="#"><i class="fa fa-instagram"></i></a>
            </div>
        </div>
    </div>
</footer>

<script src="Assets/Common/Plugins/JQuery/jquery-1.11.2.min.js"></script>
<script src="Assets/Common/Plugins/Bootstrap/js/bootstrap.min.js"></script>
<script src="public/js/app.js"></script>
<script>
    $('.nav-toggle').on('click', function () {
        $('.nav-menu').toggleClass('open');
    });
</script>
</body>
</html>
