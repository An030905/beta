<?php
declare(strict_types=1);

require_once __DIR__ . '/data.php';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function active_nav(string $page, string $current): string
{
    return $page === $current ? ' class="active"' : '';
}

function page_url(string $file): string
{
    return $file;
}

function find_news_by_slug(array $news, string $slug): ?array
{
    foreach ($news as $item) {
        if (($item['slug'] ?? '') === $slug) {
            return $item;
        }
    }

    return null;
}
