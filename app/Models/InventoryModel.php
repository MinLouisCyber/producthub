<?php
declare(strict_types=1);

namespace App\Models;
use InvalidArgumentException;
use PDO;
use RuntimeException;

final class InventoryModel
{
    public function __construct(private PDO $connection) {}

    public function update(int $id, string $mode, int $amount): array
    {
        $this->connection->beginTransaction();
        // khóa dòng để tính số lượng từ dữ liệu mới nhất.
        $statement = $this->connection->prepare(
            'SELECT quantity, low_stock_threshold FROM products WHERE product_id = ? FOR UPDATE',
        );
        $statement->execute([$id]);
        $product = $statement->fetch();
        if (!$product) {
            throw new RuntimeException('Sản phẩm không tồn tại.', 404);
        }

        $quantity =
            $mode === 'set'
                ? $amount
                : (int) $product['quantity'] + ($mode === 'add' ? $amount : -$amount);
        if ($quantity < 0 || $quantity > 10000000) {
            throw new InvalidArgumentException(
                'Không thể xuất quá số lượng tồn hoặc vượt giới hạn 10.000.000.',
            );
        }

        $update = $this->connection->prepare(
            'UPDATE products SET quantity = ? WHERE product_id = ?',
        );
        $update->execute([$quantity, $id]);
        $this->connection->commit();

        return [$product, $quantity];
    }
}
