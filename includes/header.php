<?php
declare(strict_types=1);

$pageTitle = $pageTitle ?? 'Beta Cinemas';
$activePage = $activePage ?? '';
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> - Beta Cinemas</title>
    <link rel="stylesheet" href="Assets/Common/Plugins/Bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="Assets/Common/Plugins/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="Assets/Common/css/style0e34.css?v=33">
    <link rel="stylesheet" href="Assets/Common/css/css9bf4.css?v=31">
    <link rel="stylesheet" href="public/css/app.css">
    <link rel="icon" type="image/png" sizes="32x32" href="favicon-32x32.png">
</head>
<body>
<header class="topbar">
    <div class="container topbar-inner">
        <div></div>
        <div class="top-links">
            <a href="#">Đăng nhập</a>
            <span>|</span>
            <a href="#">Đăng ký</a>
            <a class="language-link" href="#" aria-label="English">
                <img src="Assets/Common/icons/united-kingdom.png" alt="">
            </a>
        </div>
    </div>
</header>

<nav class="main-nav">
    <div class="container nav-inner">
        <a class="brand" href="index.php">
            <img src="Assets/Common/logo/logo.png" alt="Beta Cinemas">
        </a>
        <button class="cinema-select" type="button">
            Beta Thái Nguyên <i class="fa fa-angle-down"></i>
        </button>
        <button class="nav-toggle" type="button" aria-label="Mở menu"><i class="fa fa-bars"></i></button>
        <ul class="nav-menu">
            <?php foreach ($navItems as $key => $item): ?>
                <li<?= active_nav($key, $activePage) ?>>
                    <a href="<?= e($item['url']) ?>"><?= e($item['label']) ?></a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</nav>

<main>
