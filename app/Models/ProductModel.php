<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

final class ProductModel
{
    public function __construct(private PDO $connection) {}

    public function filters(array $input, bool $public): array
    {
        $where = [$public ? "p.status = 'active'" : '1=1'];
        $params = [];
        $search = mb_substr(trim((string) ($input['q'] ?? '')), 0, 120);
        if ($search !== '') {
            $where[] = '(p.product_name LIKE ? OR p.product_code LIKE ? OR p.brand_name LIKE ?)';
            $params = array_merge($params, array_fill(0, 3, '%' . $search . '%'));
        }

        $category = \positive_int($input['category'] ?? '', 1);
        if ($category !== null) {
            $where[] = 'p.category_id = ?';
            $params[] = $category;
        }

        $stock = !$public ? (string) ($input['stock'] ?? '') : '';
        if ($public && ($input['availability'] ?? '') === 'in') {
            $where[] = 'p.quantity > 0';
        }
        if ($public && ($input['availability'] ?? '') === 'out') {
            $where[] = 'p.quantity = 0';
        }
        if ($stock === 'out') {
            $where[] = 'p.quantity = 0';
        }
        if ($stock === 'low') {
            $where[] = 'p.quantity > 0 AND p.quantity <= p.low_stock_threshold';
        }
        if ($stock === 'in') {
            $where[] = 'p.quantity > p.low_stock_threshold';
        }
        if (!$public && in_array($input['status'] ?? '', ['active', 'inactive'], true)) {
            $where[] = 'p.status = ?';
            $params[] = $input['status'];
        }
        if (in_array($input['collection'] ?? '', ['hot', 'bestsellers'], true)) {
            $where[] = self::bestsellerCondition();
        }

        foreach (['min_price' => '>=', 'max_price' => '<='] as $key => $operator) {
            $value = $input[$key] ?? '';
            if (
                $value !== '' &&
                is_numeric($value) &&
                (float) $value >= 0 &&
                (float) $value <= 9999999999
            ) {
                $where[] = "p.price $operator ?";
                $params[] = $value;
            }
        }

        $sorts = [
            'newest' => 'p.created_at DESC, p.product_id DESC',
            'name' => 'p.product_name ASC,p.product_id DESC',
            'price_asc' => 'p.price ASC,p.product_id DESC',
            'price_desc' => 'p.price DESC,p.product_id DESC',
            'quantity' => 'p.quantity ASC,p.product_id DESC',
        ];
        if ($public) {
            unset($sorts['quantity']);
            $sorts['oldest'] = 'p.created_at ASC, p.product_id ASC';
            $sorts['featured'] = '('.self::bestsellerCondition().') DESC, p.product_id DESC';
        }
        $sort = $sorts[$input['sort'] ?? 'newest'] ?? $sorts['newest'];

        return [implode(' AND ', $where), $params, $sort];
    }

    public function find(int $id, bool $public): ?array
    {
        $columns = $public
            ? self::publicColumns()
            : 'p.*,(' . self::bestsellerCondition() . ') AS is_bestseller';
        $sql = "SELECT $columns, c.category_name FROM products p JOIN categories c ON c.category_id=p.category_id WHERE p.product_id=?";
        if ($public) {
            $sql .= " AND p.status='active'";
        }
        return $this->run($sql, [$id])->fetch() ?: null;
    }

    public function publicCategories(): array
    {
        return $this->run(
            "SELECT c.category_id,c.category_name,c.description,COUNT(p.product_id) product_count,MIN(p.image_path) image_path FROM categories c LEFT JOIN products p ON p.category_id=c.category_id AND p.status='active' GROUP BY c.category_id,c.category_name,c.description ORDER BY c.category_id",
        )->fetchAll();
    }

    public function categories(): array
    {
        return $this->run('SELECT * FROM categories ORDER BY category_name')->fetchAll();
    }

    public function count(string $where, array $params = []): int
    {
        return (int) $this->run(
            "SELECT COUNT(*) FROM products p WHERE $where",
            $params,
        )->fetchColumn();
    }

    public function list(
        string $where,
        array $params,
        string $sort,
        int $limit,
        int $offset,
        bool $public = false,
        bool $includeBestseller = true,
    ): array {
        $columns = $public
            ? self::publicColumns() . ',c.category_name'
            : 'p.*,c.category_name' .
                ($includeBestseller
                    ? ',(' . self::bestsellerCondition() . ') AS is_bestseller'
                    : '');
        return $this->run(
            "SELECT $columns FROM products p JOIN categories c ON c.category_id=p.category_id WHERE $where ORDER BY $sort LIMIT $limit OFFSET $offset",
            $params,
        )->fetchAll();
    }

    public function allCount(bool $public): int
    {
        return (int) $this->run(
            'SELECT COUNT(*) FROM products' . ($public ? " WHERE status='active'" : ''),
        )->fetchColumn();
    }

    public function attributes(int $id, bool $public = false): array
    {
        $sql = $public
            ? "SELECT attribute_name,attribute_value FROM product_attributes WHERE product_id=? AND attribute_name NOT IN ('catalog_hot','catalog_demo_sold') ORDER BY attribute_id"
            : "SELECT * FROM product_attributes WHERE product_id=? AND attribute_name NOT IN ('catalog_hot','catalog_demo_sold') ORDER BY attribute_id";
        return $this->run($sql, [$id])->fetchAll();
    }

    public function related(int $categoryId, int $productId): array
    {
        return $this->run(
            'SELECT ' .
                self::publicColumns() .
                ",c.category_name FROM products p JOIN categories c ON c.category_id=p.category_id WHERE p.status='active' AND p.category_id=? AND p.product_id<>? ORDER BY p.created_at DESC,p.product_id DESC LIMIT 4",
            [$categoryId, $productId],
        )->fetchAll();
    }

    public function inventorySummary(): array
    {
        return $this->run(
            'SELECT COALESCE(SUM(quantity),0) units,COALESCE(SUM(quantity=0),0) out_count,COALESCE(SUM(quantity>0 AND quantity<=low_stock_threshold),0) low_count FROM products',
        )->fetch();
    }

    public function categoryExists(int $categoryId): bool
    {
        return (bool) $this->run('SELECT category_id FROM categories WHERE category_id = ?', [
            $categoryId,
        ])->fetch();
    }

    public function codeExists(string $code, int $exceptId): bool
    {
        return (bool) $this->run(
            'SELECT product_id FROM products WHERE product_code = ? AND product_id <> ?',
            [$code, $exceptId],
        )->fetch();
    }

    public function legacySales(int $productId): string|false
    {
        return $this->run(
            "SELECT attribute_value FROM product_attributes WHERE product_id=? AND attribute_name='catalog_demo_sold'",
            [$productId],
        )->fetchColumn();
    }

    public function saveWithAttributes(array $data, int $id, array $attributes): int
    {
        $this->connection->beginTransaction();
        $columns = array_keys($data);
        if ($id) {
            /*
             * Cột là danh sách phía server; giá trị bind bằng PDO trong cùng
             * transaction với toàn bộ thuộc tính sản phẩm.
             */
            $set = implode(', ', array_map(static fn($column) => "$column = ?", $columns));
            $this->run(
                "UPDATE products SET $set WHERE product_id = ?",
                array_merge(array_values($data), [$id]),
            );
            $this->run('DELETE FROM product_attributes WHERE product_id = ?', [$id]);
        } else {
            /*
             * Sản phẩm và các thuộc tính được ghi cùng transaction; ID mới dùng
             * để gắn các thuộc tính trước khi commit.
             */
            $this->run(
                'INSERT INTO products (' .
                    implode(',', $columns) .
                    ') VALUES (' .
                    implode(',', array_fill(0, count($columns), '?')) .
                    ')',
                array_values($data),
            );
            $id = (int) $this->connection->lastInsertId();
        }

        foreach ($attributes as $attribute) {
            $this->run(
                'INSERT INTO product_attributes(product_id,attribute_name,attribute_value) VALUES(?,?,?)',
                [$id, $attribute[0], $attribute[1]],
            );
        }
        $this->connection->commit();
        return $id;
    }

    public function delete(int $id): void
    {
        // khóa ngoại xóa thuộc tính theo product_id.
        $this->run('DELETE FROM products WHERE product_id = ?', [$id]);
    }

    public function imageIsReferenced(string $path): bool
    {
        return (int) $this->run('SELECT COUNT(*) FROM products WHERE image_path = ?', [
            $path,
        ])->fetchColumn() > 0;
    }

    public function exportRows(string $where, array $params, string $sort): \PDOStatement
    {
        return $this->run(
            'SELECT p.product_code,p.product_name,c.category_name,p.brand_name,p.price,p.quantity,p.unit,p.low_stock_threshold,p.status,(' .
                self::bestsellerCondition() .
                ") AS bestseller FROM products p JOIN categories c ON c.category_id=p.category_id WHERE $where ORDER BY $sort",
            $params,
        );
    }

    public static function bestsellerCondition(): string
    {
        return "EXISTS (SELECT 1 FROM product_attributes featured WHERE featured.product_id=p.product_id AND featured.attribute_name='catalog_hot' AND featured.attribute_value='1')";
    }

    public static function publicColumns(): string
    {
        return 'p.product_id,p.category_id,p.product_code,p.product_name,p.brand_name,p.price,p.unit,p.description,p.image_path,p.created_at,p.updated_at,(' .
            self::bestsellerCondition() .
            ') AS is_bestseller,(p.quantity>0) AS available,' .
            "(SELECT MAX(a.attribute_value) FROM product_attributes a WHERE a.product_id=p.product_id AND a.attribute_name='Kích thước') AS shop_sizes," .
            "(SELECT MAX(a.attribute_value) FROM product_attributes a WHERE a.product_id=p.product_id AND a.attribute_name='Màu sắc') AS shop_color";
    }

    private function run(string $sql, array $params = []): \PDOStatement
    {
        $statement = $this->connection->prepare($sql);
        $statement->execute($params);
        return $statement;
    }
}
