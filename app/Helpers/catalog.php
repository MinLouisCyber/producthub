<?php
declare(strict_types=1);
function is_catalog_view(): bool
{
    return !\App\Core\Auth::isAdmin() ||
        (($_GET['preview'] ?? '') === 'store' &&
            in_array(
                $_GET['page'] ?? (\App\Core\Auth::isAdmin() ? 'dashboard' : 'products'),
                ['products', 'categories', 'detail'],
                true,
            ));
}

function catalog_url(string $page = 'products', array $params = []): string
{
    if (\App\Core\Auth::isAdmin() && is_catalog_view()) {
        $params['preview'] = 'store';
    }
    return url($page, $params);
}
