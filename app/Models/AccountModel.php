<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

final class AccountModel
{
    public function __construct(private PDO $connection) {}

    public function all(): array
    {
        $statement = $this->connection->query(
            'SELECT user_id,full_name,username,role,is_active,created_at FROM users ORDER BY role,user_id',
        );
        return $statement->fetchAll();
    }

    public function findActiveById(int $userId): ?array
    {
        $statement = $this->connection->prepare(
            'SELECT user_id, full_name, username, role, product_domain, is_active, created_at FROM users WHERE user_id = ? AND is_active = 1',
        );
        $statement->execute([$userId]);
        return $statement->fetch() ?: null;
    }

    public function findByUsername(string $username): ?array
    {
        $statement = $this->connection->prepare(
            'SELECT * FROM users WHERE LOWER(username) = LOWER(?) LIMIT 1',
        );
        $statement->execute([$username]);
        return $statement->fetch() ?: null;
    }

    public function usernameExists(string $username): bool
    {
        $statement = $this->connection->prepare(
            'SELECT user_id FROM users WHERE LOWER(username) = LOWER(?)',
        );
        $statement->execute([$username]);
        return (bool) $statement->fetch();
    }

    public function createCustomer(string $name, string $username, string $passwordHash): void
    {
        $statement = $this->connection->prepare(
            "INSERT INTO users(full_name,username,password_hash,role) VALUES(?,?,?,'customer')",
        );
        $statement->execute([$name, $username, $passwordHash]);
    }

    public function updateName(int $userId, string $name): void
    {
        $statement = $this->connection->prepare('UPDATE users SET full_name = ? WHERE user_id = ?');
        $statement->execute([$name, $userId]);
    }

    public function passwordHash(int $userId): string|false
    {
        $statement = $this->connection->prepare(
            'SELECT password_hash FROM users WHERE user_id = ?',
        );
        $statement->execute([$userId]);
        return $statement->fetchColumn();
    }

    public function updatePassword(int $userId, string $passwordHash): void
    {
        $statement = $this->connection->prepare(
            'UPDATE users SET password_hash = ? WHERE user_id = ?',
        );
        $statement->execute([$passwordHash, $userId]);
    }

    public function toggleCustomer(int $userId, string $active): void
    {
        $statement = $this->connection->prepare(
            "UPDATE users SET is_active = ? WHERE user_id = ? AND role = 'customer'",
        );
        $statement->execute([$active, $userId]);
    }
}
