<?php

namespace App\Repositories;

use App\Core\Database;
use PDO;

final class CategoryRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::connection();
    }

    public function allForUser(int $userId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, name, type FROM categories WHERE user_id = :user_id ORDER BY name ASC'
        );
        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetchAll();
    }

    public function createIfNotExists(int $userId, string $name, string $type): int
    {
        $stmt = $this->pdo->prepare(
            'SELECT id FROM categories WHERE user_id = :user_id AND name = :name AND type = :type LIMIT 1'
        );
        $stmt->execute([
            'user_id' => $userId,
            'name' => $name,
            'type' => $type,
        ]);

        $existing = $stmt->fetch();
        if ($existing) {
            return (int) $existing['id'];
        }

        $insert = $this->pdo->prepare(
            'INSERT INTO categories (user_id, name, type, created_at) VALUES (:user_id, :name, :type, NOW())'
        );

        $insert->execute([
            'user_id' => $userId,
            'name' => $name,
            'type' => $type,
        ]);

        return (int) $this->pdo->lastInsertId();
    }
}
