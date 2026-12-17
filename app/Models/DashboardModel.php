<?php
declare(strict_types=1);

namespace App\Models;

use DateTimeImmutable;
use DateTimeZone;
use PDO;

final class DashboardModel
{
    private static function bounds(string $period, DateTimeImmutable $date): array
    {
        $date = $date->setTimezone(new DateTimeZone('Asia/Ho_Chi_Minh'))->setTime(0, 0);
        switch ($period) {
            case 'day':
                $start = $date;
                $end = $start->modify('+1 day');
                break;
            case 'week':
                $start = $date->modify('-' . ((int) $date->format('N') - 1) . ' days');
                $end = $start->modify('+7 days');
                break;
            case 'year':
                $start = $date->setDate((int) $date->format('Y'), 1, 1);
                $end = $start->modify('+1 year');
                break;
            default:
                $start = $date->modify('first day of this month');
                $end = $start->modify('+1 month');
        }
        return [$start, $end];
    }

    public static function period(array $input, ?DateTimeImmutable $now = null): array
    {
        /*
         * GET period/date chỉ đến server khi form được submit bằng Áp dụng (hoặc mở URL).
         * Whitelist kỳ, kiểm tra ngày thật, tính [start,end) bằng DateTimeImmutable giờ Việt Nam;
         * tuần bắt đầu thứ Hai. SQL created_at >= ? AND created_at < ? nhận hai biên bind.
         * Không dùng khoảng này để giả lịch sử tồn kho vì quantity chỉ lưu hiện tại.
         */
        $now = (
            $now ?? new DateTimeImmutable('now', new DateTimeZone('Asia/Ho_Chi_Minh'))
        )->setTimezone(new DateTimeZone('Asia/Ho_Chi_Minh'));
        $names = [
            'day' => 'Ngày',
            'week' => 'Tuần',
            'month' => 'Tháng',
            'year' => 'Năm',
        ];
        $period =
            is_string($input['period'] ?? null) && isset($names[$input['period']])
                ? $input['period']
                : 'month';
        $invalid =
            isset($input['period']) &&
            (!is_string($input['period']) || !isset($names[$input['period']]));
        $raw = $input['date'] ?? $now->format('Y-m-d');
        $date = null;
        if (is_string($raw)) {
            if ($period === 'month' && preg_match('/^\d{4}-\d{2}$/D', $raw)) {
                $raw .= '-01';
            }
            if ($period === 'year' && preg_match('/^\d{4}$/D', $raw)) {
                $raw .= '-01-01';
            }
            if (preg_match('/^\d{4}-\d{2}-\d{2}$/D', $raw)) {
                $parsed = DateTimeImmutable::createFromFormat(
                    '!Y-m-d',
                    $raw,
                    new DateTimeZone('Asia/Ho_Chi_Minh'),
                );
                if (
                    $parsed &&
                    $parsed->format('Y-m-d') === $raw &&
                    (int) $parsed->format('Y') >= 1001 &&
                    (int) $parsed->format('Y') <= 9998
                ) {
                    $date = $parsed;
                }
            }
        }
        if (!$date) {
            $date = $now;
            $invalid = true;
        }
        [$start, $end] = self::bounds($period, $date);
        [$previousStart, $previousEnd] = self::bounds($period, $start->modify('-1 day'));
        $last = $end->modify('-1 day');
        $range =
            $period === 'day'
                ? $start->format('d/m/Y')
                : $start->format('d/m/Y') . ' – ' . $last->format('d/m/Y');
        $short = match ($period) {
            'day' => $start->format('d/m/Y'),
            'week' => 'Tuần ' . $start->format('d/m') . ' – ' . $last->format('d/m'),
            'year' => 'Năm ' . $start->format('Y'),
            default => 'Tháng ' . $start->format('m/Y'),
        };
        $weekdays = ['Chủ nhật', 'Thứ Hai', 'Thứ Ba', 'Thứ Tư', 'Thứ Năm', 'Thứ Sáu', 'Thứ Bảy'];
        return compact(
            'period',
            'names',
            'date',
            'start',
            'end',
            'previousStart',
            'previousEnd',
            'range',
            'short',
            'invalid',
            'now',
        ) + [
            'todayLabel' => $weekdays[(int) $now->format('w')] . ', ' . $now->format('d/m/Y'),
            'previousDate' =>
                (int) $previousStart->format('Y') >= 1001 ? $previousStart->format('Y-m-d') : null,
            'nextDate' => (int) $end->format('Y') <= 9998 ? $end->format('Y-m-d') : null,
        ];
    }

    private static function periodCounts(
        PDO $pdo,
        DateTimeImmutable $start,
        DateTimeImmutable $end,
    ): array {
        $sql = "SELECT
        (SELECT COUNT(*) FROM products WHERE created_at >= ? AND created_at < ?) AS products,
        (SELECT COUNT(*) FROM products WHERE updated_at >= ? AND updated_at < ? AND updated_at > created_at) AS updated,
        (SELECT COUNT(*) FROM categories WHERE created_at >= ? AND created_at < ?) AS categories,
        (SELECT COUNT(*) FROM users WHERE created_at >= ? AND created_at < ?) AS users";
        $params = [];
        for ($i = 0; $i < 4; $i++) {
            $params[] = $start->format('Y-m-d H:i:s');
            $params[] = $end->format('Y-m-d H:i:s');
        }
        $statement = $pdo->prepare($sql);
        $statement->execute($params);
        return array_map('intval', $statement->fetch(PDO::FETCH_ASSOC));
    }

    private static function trend(PDO $pdo, array $period): array
    {
        $formats = [
            'day' => ['%Y-%m-%d %H', 'Y-m-d H', '+1 hour'],
            'week' => ['%Y-%m-%d', 'Y-m-d', '+1 day'],
            'month' => ['%Y-%m-%d', 'Y-m-d', '+1 day'],
            'year' => ['%Y-%m', 'Y-m', '+1 month'],
        ];
        [$sqlFormat, $phpFormat, $step] = $formats[$period['period']];
        // The format is selected from constants; dates remain bound parameters.
        $statement = $pdo->prepare(
            "SELECT DATE_FORMAT(created_at, '$sqlFormat') AS bucket, COUNT(*) AS total FROM products WHERE created_at >= ? AND created_at < ? GROUP BY bucket ORDER BY bucket",
        );
        $statement->execute([
            $period['start']->format('Y-m-d H:i:s'),
            $period['end']->format('Y-m-d H:i:s'),
        ]);
        $totals = $statement->fetchAll(PDO::FETCH_KEY_PAIR);
        $buckets = [];
        for (
            $cursor = $period['start'];
            $cursor < $period['end'];
            $cursor = $cursor->modify($step)
        ) {
            $label = match ($period['period']) {
                'day' => $cursor->format('H') . 'h',
                'week' => ['T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'CN'][
                    (int) $cursor->format('N') - 1
                ],
                'year' => 'T' . $cursor->format('n'),
                default => $cursor->format('d'),
            };
            $full = match ($period['period']) {
                'day' => $cursor->format('d/m/Y H:00'),
                'year' => $cursor->format('m/Y'),
                default => $cursor->format('d/m/Y'),
            };
            $buckets[] = [
                'key' => $cursor->format($phpFormat),
                'label' => $label,
                'full' => $full,
                'value' => (int) ($totals[$cursor->format($phpFormat)] ?? 0),
            ];
        }
        return $buckets;
    }

    public static function data(PDO $pdo, array $period): array
    {
        /*
         * KPI theo kỳ đọc products.created_at/updated_at, categories.created_at, users.created_at;
         * updated chỉ đếm sản phẩm có lần sửa gần nhất trong kỳ và sau lúc tạo, không đếm lượt sửa.
         * Trend dùng ngày tạo và điền mốc trống bằng 0. Kho, phân bổ danh mục và catalog_hot
         * là trạng thái hiện tại, không nhận kỳ lọc. Hàm chỉ SELECT, không tạo/sửa dữ liệu.
         */
        $current = self::periodCounts($pdo, $period['start'], $period['end']);
        $previous = self::periodCounts($pdo, $period['previousStart'], $period['previousEnd']);
        $trend = self::trend($pdo, $period);
        $inventory = $pdo
            ->query(
                'SELECT COUNT(*) AS total, COALESCE(SUM(quantity>0),0) AS in_count, COALESCE(SUM(quantity>0 AND quantity<=low_stock_threshold),0) AS low_count, COALESCE(SUM(quantity=0),0) AS out_count, COALESCE(SUM(quantity),0) AS units, COALESCE(SUM(price*quantity),0) AS value FROM products',
            )
            ->fetch(PDO::FETCH_ASSOC);
        $categories = $pdo
            ->query(
                'SELECT c.category_id,c.category_name,COUNT(p.product_id) AS total FROM categories c LEFT JOIN products p ON p.category_id=c.category_id GROUP BY c.category_id,c.category_name ORDER BY total DESC,c.category_id',
            )
            ->fetchAll(PDO::FETCH_ASSOC);
        $alerts = $pdo
            ->query(
                'SELECT product_id,product_name,product_code,image_path,quantity,unit FROM products WHERE quantity<=low_stock_threshold ORDER BY quantity,product_id DESC LIMIT 3',
            )
            ->fetchAll(PDO::FETCH_ASSOC);
        $bestsellerCount = (int) $pdo
            ->query('SELECT COUNT(*) FROM products p WHERE ' . ProductModel::bestsellerCondition())
            ->fetchColumn();
        $bestsellers = $pdo
            ->query(
                'SELECT p.product_id,p.product_name,p.product_code,p.image_path,p.quantity,p.price,p.status,c.category_name FROM products p JOIN categories c ON c.category_id=p.category_id WHERE ' .
                    ProductModel::bestsellerCondition() .
                    ' ORDER BY p.product_id DESC LIMIT 5',
            )
            ->fetchAll(PDO::FETCH_ASSOC);
        $statement = $pdo->prepare(
            'SELECT p.product_id,p.product_name,p.product_code,p.image_path,p.price,p.quantity,p.low_stock_threshold,p.created_at,c.category_name FROM products p JOIN categories c ON c.category_id=p.category_id WHERE p.created_at>=? AND p.created_at<? ORDER BY p.created_at DESC,p.product_id DESC LIMIT 8',
        );
        $statement->execute([
            $period['start']->format('Y-m-d H:i:s'),
            $period['end']->format('Y-m-d H:i:s'),
        ]);
        $latest = $statement->fetchAll(PDO::FETCH_ASSOC);
        return compact(
            'current',
            'previous',
            'trend',
            'inventory',
            'categories',
            'alerts',
            'bestsellers',
            'bestsellerCount',
            'latest',
        );
    }
}
