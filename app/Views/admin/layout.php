<?php
/** @var array<string, string> $titles */
/** @var string $page */
/** @var array $user */
/** @var string $content */
$navigation = [
    ['dashboard', 'grid', 'Tổng quan'],
    ['products', 'box', 'Sản phẩm'],
    ['categories', 'layers', 'Danh mục'],
    ['inventory', 'stock', 'Tồn kho'],
    ['accounts', 'users', 'Tài khoản'],
    ['profile', 'user', 'Hồ sơ'],
];
?>
<!doctype html>
<html lang="vi">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= e($titles[$page]) ?> · HuMi</title>
        <meta name="description" content="Không gian quản lý sản phẩm, danh mục và tồn kho HuMi.">
        <link rel="stylesheet" href="assets/css/common.css?v=<?= filemtime(PUBLIC_ROOT . '/assets/css/common.css') ?>">
        <link rel="stylesheet" href="assets/css/admin.css?v=<?= filemtime(PUBLIC_ROOT . '/assets/css/admin.css') ?>">
        <script src="assets/js/admin.js?v=<?= filemtime(PUBLIC_ROOT . '/assets/js/admin.js') ?>" defer></script>
    </head>
    <body class="admin-page" data-page="<?= e($page) ?>">
        <a class="skip-link" href="#main-content">Đến nội dung quản trị</a>
        <aside class="sidebar" id="sidebar" aria-label="Điều hướng quản trị">
            <div class="sidebar-brand">
                <a class="brand" href="<?= e(url('dashboard')) ?>">
                    HuMi
                </a>
                <button class="icon-button sidebar-close" type="button" aria-label="Đóng menu"><?= icon('close') ?></button>
            </div>

            <nav class="sidebar-nav" aria-label="Menu quản trị">
                <?php foreach ($navigation as [$navPage, $navIcon, $navText]): ?>
                    <?php $active = $page === $navPage || ($navPage === 'products' && in_array($page, ['detail', 'product_form'], true)); ?>
                    <a href="<?= e(url($navPage)) ?>" <?= $active?'aria-current="page"':'' ?>><?= icon($navIcon) ?>
                        <span><?= e($navText) ?></span>
                        <?php if ($active): ?>
                            <span class="nav-indicator" aria-hidden="true"></span>
                        <?php endif; ?></a>
                <?php endforeach; ?>
            </nav>
            <div class="sidebar-bottom">
                <a class="store-shortcut" href="<?= e(url('products', ['preview' => 'store'])) ?>"><?= icon('arrow') ?> Xem cửa hàng</a>
                <form action="index.php" method="post"><?= \App\Core\Auth::csrfInput() ?>
                    <input type="hidden" name="action" value="logout">
                    <button class="sidebar-logout" type="submit"><?= icon('logout') ?> Đăng xuất</button>
                </form>
            </div>
        </aside>
        <button class="sidebar-backdrop" type="button" aria-label="Đóng menu" tabindex="-1" hidden>
        </button>
        <div class="app-shell" id="admin-shell">
            <header class="admin-topbar">
                <button
                    class="icon-button mobile-menu"
                    type="button"
                    aria-controls="sidebar"
                    aria-expanded="false"
                    aria-label="Mở menu quản trị"
                ><?= icon('menu') ?></button>
                <nav class="admin-breadcrumb" aria-label="Đường dẫn">
                    <?php if (in_array($page, ['detail','product_form'], true)): ?>
                        <a href="<?= e(url('products')) ?>"><?= icon('back') ?> Sản phẩm</a>
                    <?php else: ?>
                        <a href="<?= e(url('dashboard')) ?>">Quản trị cửa hàng</a>
                    <?php endif; ?>
                </nav>
                <?php if (!in_array($page, ['inventory','products','accounts'], true)): ?>
                <form action="index.php" method="get" class="global-search" role="search">
                    <input type="hidden" name="route" value="products"><?= icon('search') ?>
                    <input
                        name="q"
                        value="<?= e($_GET['q'] ?? '') ?>"
                        placeholder="Tìm sản phẩm…"
                        aria-label="Tìm sản phẩm"
                        maxlength="120"
                    >
                    <kbd aria-hidden="true">/</kbd>
                    <button type="submit" class="icon-button" aria-label="Tìm kiếm"><?= icon('arrow') ?></button>
                </form>

                <?php endif; ?>
                <details class="admin-account">
                    <summary>
                        <span class="avatar small"><?= e(initials($user['full_name'])) ?></span>
                        <span class="account-name"><?= e($user['full_name']) ?></span><?= icon('down') ?>
                    </summary>
                    <div class="admin-account-menu">
                        <strong><?= e($user['full_name']) ?></strong>
                        <p>@<?= e($user['username']) ?></p>
                        <a href="<?= e(url('profile')) ?>"><?= icon('user') ?> Hồ sơ cá nhân</a>
                        <form action="index.php" method="post"><?= \App\Core\Auth::csrfInput() ?>
                            <input type="hidden" name="action" value="logout">
                            <button type="submit"><?= icon('logout') ?> Đăng xuất</button>
                        </form>
                    </div>
                </details>
            </header>
            <main class="main-content" id="main-content" tabindex="-1">
                <?php require dirname(__DIR__) . '/shared/flash.php'; ?>
                <?= $content ?>
            </main>

        </div>
        <dialog id="confirm-dialog" aria-labelledby="confirm-title" aria-describedby="confirm-message">
            <form method="dialog" class="confirm-content">
                <div class="confirm-symbol"><?= icon('trash') ?>
                </div>
                <h2 id="confirm-title">Xác nhận xóa</h2>
                <p id="confirm-message">Thao tác này không thể hoàn tác.</p>
                <div class="form-actions">
                    <button class="button secondary" value="cancel" autofocus>Giữ lại</button>
                    <button class="button danger" value="confirm">Xóa dữ liệu</button>
                </div>
            </form>
        </dialog>
    </body>
</html>
