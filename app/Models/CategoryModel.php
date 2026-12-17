<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

final class CategoryModel
{
    public function __construct(private PDO $connection) {}

    public function allWithProductCounts(): array
    {
        $statement = $this->connection->query(
            'SELECT c.*,COUNT(p.product_id) product_count FROM categories c LEFT JOIN products p ON p.category_id=c.category_id GROUP BY c.category_id ORDER BY c.category_id',
        );
        return $statement->fetchAll();
    }

    public function exists(int $id): bool
    {
        return (bool) $this->run('SELECT category_id FROM categories WHERE category_id=?', [
            $id,
        ])->fetch();
    }

    public function nameExists(string $name, int $exceptId): bool
    {
        return (bool) $this->run(
            'SELECT category_id FROM categories WHERE category_name = ? AND category_id <> ?',
            [$name, $exceptId],
        )->fetch();
    }

    public function save(int $id, string $name, string $description, int $userId): void
    {
        if ($id) {
            $this->run(
                'UPDATE categories SET category_name = ?, description = ? WHERE category_id = ?',
                [$name, $description, $id],
            );
            return;
        }

        $this->run('INSERT INTO categories(user_id,category_name,description) VALUES(?,?,?)', [
            $userId,
            $name,
            $description,
        ]);
    }

    public function productCount(int $id): int
    {
        return (int) $this->run('SELECT COUNT(*) FROM products WHERE category_id = ?', [
            $id,
        ])->fetchColumn();
    }

    public function delete(int $id): void
    {
        $this->run('DELETE FROM categories WHERE category_id = ?', [$id]);
    }

    private function run(string $sql, array $params = []): \PDOStatement
    {
        $statement = $this->connection->prepare($sql);
        $statement->execute($params);
        return $statement;
    }
}
