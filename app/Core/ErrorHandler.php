<?php
declare(strict_types=1);

namespace App\Core;

use InvalidArgumentException;
use PDOException;
use RuntimeException;
use Throwable;

final class ErrorHandler
{
    public static function post(Throwable $error, ?Controller $controller, string $route): void
    {
        try {
            if (Database::connection()->inTransaction()) {
                Database::connection()->rollBack();
            }
            if ($controller?->uploaded) {
                delete_uploaded_image($controller?->uploaded);
            }
        } catch (Throwable $ignored) {
        }
        if (expects_json() && $route === 'stock_update') {
            $status = match (true) {
                $error instanceof InvalidArgumentException => 422,
                $error instanceof RuntimeException &&
                    in_array($error->getCode(), [403, 404, 405, 419], true)
                    => (int) $error->getCode(),
                default => 500,
            };
            $message = match (true) {
                $error instanceof InvalidArgumentException,
                $error instanceof RuntimeException && $status < 500
                    => $error->getMessage(),
                default => 'Chưa cập nhật được tồn kho. Vui lòng thử lại.',
            };
            if ($status >= 500) {
                error_log((string) $error);
            }
            json_response(false, $message, null, $status);
        }
        if (
            $error instanceof RuntimeException &&
            in_array($error->getCode(), [403, 404, 405, 419], true)
        ) {
            http_response_code((int) $error->getCode());
            $title =
                (int) $error->getCode() === 403 ? 'Không có quyền truy cập' : 'Không thể thực hiện';
            $message = $error->getMessage();
            require PROJECT_ROOT . '/app/Views/shared/error.php';
            exit();
        }
        if ($error instanceof InvalidArgumentException) {
            flash('error', $error->getMessage());
        } elseif ($error instanceof PDOException && $error->getCode() === '23000') {
            flash(
                'error',
                'Dữ liệu bị trùng hoặc còn liên kết. Hãy kiểm tra mã sản phẩm, tên đăng nhập và các dữ liệu liên quan.',
            );
        } else {
            error_log((string) $error);
            flash('error', 'Chưa lưu được dữ liệu. Kiểm tra kết nối MySQL rồi thử lại.');
        }
        redirect($controller?->target ?? url('products'));
    }
    public static function page(Throwable $error): void
    {
        $code =
            $error instanceof \RuntimeException && in_array($error->getCode(), [403, 404], true)
                ? (int) $error->getCode()
                : 503;
        http_response_code($code);
        $title =
            $code === 403
                ? 'Không có quyền truy cập'
                : ($code === 404
                    ? 'Không tìm thấy nội dung'
                    : 'Kết nối dữ liệu chưa sẵn sàng');
        $message =
            $code === 503
                ? 'Hãy bật MySQL trong XAMPP, kiểm tra kết nối theo README.md. Nếu cài mới, nhập database/schema.sql rồi database/seed.sql trong phpMyAdmin.'
                : $error->getMessage();
        if ($code === 503) {
            error_log((string) $error);
        }
        require PROJECT_ROOT . '/app/Views/shared/setup_error.php';
    }
}
