<?php
declare(strict_types=1);

namespace App\Core;

use RuntimeException;

final class Auth
{
    public static function currentUser(): ?array
    {
        static $resolved = false,
            $user = null;
        if (!$resolved) {
            $resolved = true;
            if (!empty($_SESSION['user_id'])) {
                $user = (new \App\Models\AccountModel(Database::connection()))->findActiveById(
                    (int) $_SESSION['user_id'],
                );
                if (!$user) {
                    unset($_SESSION['user_id']);
                }
            }
        }
        return $user;
    }

    public static function isAdmin(): bool
    {
        return (self::currentUser()['role'] ?? '') === 'admin';
    }

    public static function requireLogin(): array
    {
        $user = self::currentUser();
        if (!$user) {
            flash('info', 'Đăng nhập để tiếp tục sử dụng ProductHub.');
            redirect(url('login'));
        }
        return $user;
    }
    /*
     * Session xác định tài khoản; server đọc lại role/is_active từ users mỗi request.
     * Admin quản lý CRUD/kho/tài khoản; catalog công khai không yêu cầu đăng nhập.
     * Ẩn nút là chưa đủ: Controller kiểm tra quyền ở phía máy chủ.
     */
    public static function requireAdmin(): void
    {
        self::requireLogin();
        if (!self::isAdmin()) {
            http_response_code(403);
            throw new RuntimeException('Bạn không có quyền thực hiện thao tác này.', 403);
        }
    }
    /*
     * Token ngẫu nhiên gắn với session được csrfInput() đưa vào form POST.
     * Router gọi verifyCsrf() trước xử lý; hash_equals đối chiếu token,
     * chặn form từ nguồn khác không biết token (CSRF), sai token trả lỗi 419.
     */
    public static function csrfToken(): string
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf'];
    }

    public static function csrfInput(): string
    {
        return '<input type="hidden" name="csrf" value="' . e(self::csrfToken()) . '">';
    }

    public static function verifyCsrf(): void
    {
        if (!hash_equals(self::csrfToken(), (string) ($_POST['csrf'] ?? ''))) {
            throw new RuntimeException(
                'Phiên thao tác đã hết hạn. Hãy tải lại trang rồi thử lại.',
                419,
            );
        }
    }
}
