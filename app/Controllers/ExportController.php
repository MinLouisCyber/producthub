<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Models\ProductModel;
use Throwable;

final class ExportController
{
    public function handle(): void
    {
        try {
            $model = new ProductModel(Database::connection());
            [$where, $params, $sort] = $model->filters($_GET, false);
            $statement = $model->exportRows($where, $params, $sort);
            header('Content-Type: text/csv; charset=utf-8');
            header(
                'Content-Disposition: attachment; filename="ProductHub_san_pham_' .
                    date('Y-m-d') .
                    '.csv"',
            );
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF");
            fputcsv(
                $file,
                [
                    'Mã sản phẩm',
                    'Tên sản phẩm',
                    'Danh mục',
                    'Thương hiệu',
                    'Giá bán',
                    'Số lượng',
                    'Đơn vị',
                    'Ngưỡng cảnh báo',
                    'Hiển thị',
                    'Bán chạy',
                ],
                ',',
                '"',
                '',
            );
            while ($row = $statement->fetch()) {
                $safe = array_map(static function ($value) {
                    $text = (string) ($value ?? '');
                    return preg_match('/^[=+\-@\t\r\n]/', $text) ? "'" . $text : $text;
                }, array_values($row));
                fputcsv($file, $safe, ',', '"', '');
            }
            fclose($file);
        } catch (Throwable $error) {
            $status = $error instanceof \RuntimeException && $error->getCode() === 403 ? 403 : 503;
            http_response_code($status);
            $title = $status === 403 ? 'Không có quyền xuất dữ liệu' : 'Chưa thể xuất dữ liệu';
            $message =
                $status === 403
                    ? 'Chức năng xuất dữ liệu dành cho admin.'
                    : 'Vui lòng kiểm tra kết nối MySQL rồi thử lại.';
            require PROJECT_ROOT . '/app/Views/shared/error.php';
        }
    }
}
