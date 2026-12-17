<?php
declare(strict_types=1);
// Escape dữ liệu khi đưa vào HTML; không thay thế validation hay prepared statements.
function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $page = 'dashboard', array $params = []): string
{
    return 'index.php?' . http_build_query(['route' => $page] + $params);
}

function redirect(string $target): void
{
    header('Location: ' . $target, true, 303);
    exit();
}

function money(mixed $amount): string
{
    return number_format((float) $amount, 0, ',', '.') . ' ₫';
}

function number(mixed $value): string
{
    return number_format((float) $value, 0, ',', '.');
}

function initials(string $name): string
{
    $words = preg_split('/\s+/u', trim($name));
    return mb_strtoupper(
        mb_substr($words[0] ?? 'P', 0, 1) . (count($words) > 1 ? mb_substr(end($words), 0, 1) : ''),
        'UTF-8',
    );
}

function dashboard_change(int $current, int $previous): string
{
    if ($previous === 0) {
        return 'Chưa có dữ liệu kỳ trước';
    }
    $change = (($current - $previous) / $previous) * 100;
    if ($current === $previous) {
        return 'Không đổi so với kỳ trước';
    }
    if (abs($change) < 0.1) {
        return ($change > 0 ? 'Tăng' : 'Giảm') . ' dưới 0,1% so với kỳ trước';
    }
    return ($change > 0 ? '+' : '−') .
        number_format(abs($change), 1, ',', '.') .
        '% so với kỳ trước';
}

function icon(string $name, string $class = ''): string
{
    $paths = [
        'grid' =>
            '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
        'box' =>
            '<path d="m12 3 9 5v8l-9 5-9-5V8l9-5Z"/><path d="m3 8 9 5 9-5M12 13v8M7.5 5.5l9 5"/>',
        'layers' => '<path d="m12 3 10 5-10 5L2 8l10-5ZM2 12l10 5 10-5M2 16l10 5 10-5"/>',
        'stock' => '<path d="M3 9V4h18v5M5 9h14v12H5zM9 13h6M9 17h6"/>',
        'users' =>
            '<circle cx="9" cy="8" r="3"/><path d="M3 21v-2a6 6 0 0 1 12 0v2M16 5a3 3 0 0 1 0 6M17 15a5 5 0 0 1 4 5v1"/>',
        'user' => '<circle cx="12" cy="8" r="4"/><path d="M4 21v-1a8 8 0 0 1 16 0v1"/>',
        'search' => '<circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'minus' => '<path d="M5 12h14"/>',
        'info' => '<circle cx="12" cy="12" r="9"/><path d="M12 11v6M12 7h.01"/>',
        'arrow' => '<path d="M5 12h14m-6-6 6 6-6 6"/>',
        'back' => '<path d="M19 12H5m6-6-6 6 6 6"/>',
        'down' => '<path d="m6 9 6 6 6-6"/>',
        'download' => '<path d="M12 3v12m-5-5 5 5 5-5M4 16v5h16v-5"/>',
        'edit' => '<path d="m15 5 4 4M4 20l4-1 12-12a2.8 2.8 0 0 0-4-4L4 15v5Z"/>',
        'trash' => '<path d="M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7M14 10v7"/>',
        'eye' =>
            '<path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/>',
        'logout' => '<path d="M9 4H4v16h5M9 12h12m-5-5 5 5-5 5"/>',
        'warning' => '<path d="m12 3 10 18H2L12 3ZM12 9v5M12 17h.01"/>',
        'check' => '<path d="m5 12 4 4L19 6"/>',
        'close' => '<path d="m6 6 12 12M6 18 18 6"/>',
        'filter' => '<path d="M3 5h18M6 12h12M9 19h6"/>',
        'shield' => '<path d="m12 3 8 3v6c0 5-8 9-8 9s-8-4-8-9V6l8-3Z"/><path d="m8 12 3 3 5-6"/>',
        'menu' => '<path d="M4 6h16M4 12h16M4 18h16"/>',
        'image' =>
            '<rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8" cy="8" r="1"/><path d="m3 17 6-6 4 4 3-3 5 5"/>',
        'lock' =>
            '<rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3"/>',
        'spark' => '<path d="m12 2 3 7 7 3-7 3-3 7-3-7-7-3 7-3 3-7Z"/>',
    ];
    return '<svg class="icon ' .
        e($class) .
        '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' .
        ($paths[$name] ?? $paths['box']) .
        '</svg>';
}

function stock(array $product): array
{
    if ((int) $product['quantity'] === 0) {
        return ['out', 'Hết hàng'];
    }
    if ((int) $product['quantity'] <= (int) $product['low_stock_threshold']) {
        return ['low', 'Sắp hết hàng'];
    }
    return ['in', 'Còn hàng'];
}

function image_path(?string $path): string
{
    if (
        $path &&
        preg_match(
            '~^(?:assets/images/[a-z0-9_-]+\.(?:svg|jpg|jpeg|png|webp)|uploads/[a-f0-9]{32}\.(?:jpg|png|webp))$~i',
            $path,
        ) &&
        is_file(PUBLIC_ROOT . '/' . $path)
    ) {
        return $path;
    }
    return 'assets/images/placeholder.svg';
}
