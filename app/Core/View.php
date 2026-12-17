<?php
declare(strict_types=1);

namespace App\Core;

final class View
{
    public static function render(string $page, array $viewData): void
    {
        $user = Auth::currentUser();
        $titles = [
            'dashboard' => 'Tổng quan',
            'products' => 'Sản phẩm',
            'detail' => 'Chi tiết sản phẩm',
            'product_form' => 'Thông tin sản phẩm',
            'categories' => 'Danh mục',
            'inventory' => 'Tồn kho',
            'accounts' => 'Tài khoản',
            'profile' => 'Hồ sơ cá nhân',
            'login' => 'Đăng nhập',
            'register' => 'Tạo tài khoản',
        ];
        $authPage = in_array($page, ['login', 'register'], true);
        $area = ($authPage || is_catalog_view()) ? 'customer' : 'admin';
        $views = PROJECT_ROOT . '/app/Views';
        $template = $authPage ? "$views/auth/auth.php" : "$views/$area/$page.php";
        extract($viewData, EXTR_SKIP);
        ob_start();
        try {
            require $template;
            $content = ob_get_clean();
        } catch (\Throwable $error) {
            ob_end_clean();
            throw $error;
        }
        require "$views/$area/layout.php";
        unset($_SESSION['form_old'], $_SESSION['form_errors']);
    }
}
