<?php

namespace App\Repositories;

use App\Core\Database;
use PDO;

final class TransactionRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::connection();
    }

    public function monthlyTotals(int $userId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT
                COALESCE(SUM(CASE WHEN type = 'entrada' THEN amount ELSE 0 END), 0) AS entradas,
                COALESCE(SUM(CASE WHEN type = 'saida' THEN amount ELSE 0 END), 0) AS saidas
             FROM transactions
             WHERE user_id = :user_id
             AND YEAR(date) = YEAR(CURDATE())
             AND MONTH(date) = MONTH(CURDATE())"
        );

        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetch() ?: ['entradas' => 0, 'saidas' => 0];
    }

    public function balance(int $userId): float
    {
        $stmt = $this->pdo->prepare(
            "SELECT COALESCE(SUM(CASE WHEN type = 'entrada' THEN amount ELSE -amount END), 0) AS saldo
             FROM transactions
             WHERE user_id = :user_id"
        );

        $stmt->execute(['user_id' => $userId]);
        $row = $stmt->fetch();

        return (float) ($row['saldo'] ?? 0);
    }

    public function listByUser(int $userId, string $search = ''): array
    {
        $sql = "SELECT t.*, c.name AS category_name
                FROM transactions t
                LEFT JOIN categories c ON c.id = t.category_id
                WHERE t.user_id = :user_id";

        $params = ['user_id' => $userId];

        if ($search !== '') {
            $sql .= ' AND (t.description LIKE :q OR c.name LIKE :q)';
            $params['q'] = '%' . $search . '%';
        }

        $sql .= ' ORDER BY t.date DESC, t.created_at DESC';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function findById(int $id, int $userId): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM transactions WHERE id = :id AND user_id = :user_id LIMIT 1'
        );
        $stmt->execute(['id' => $id, 'user_id' => $userId]);
        $transaction = $stmt->fetch();

        return $transaction ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO transactions (user_id, type, amount, category_id, description, date, created_at)
             VALUES (:user_id, :type, :amount, :category_id, :description, :date, NOW())'
        );

        $stmt->execute([
            'user_id' => $data['user_id'],
            'type' => $data['type'],
            'amount' => $data['amount'],
            'category_id' => $data['category_id'],
            'description' => $data['description'],
            'date' => $data['date'],
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, int $userId, array $data): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE transactions
             SET type = :type,
                 amount = :amount,
                 category_id = :category_id,
                 description = :description,
                 date = :date
             WHERE id = :id AND user_id = :user_id'
        );

        $stmt->execute([
            'id' => $id,
            'user_id' => $userId,
            'type' => $data['type'],
            'amount' => $data['amount'],
            'category_id' => $data['category_id'],
            'description' => $data['description'],
            'date' => $data['date'],
        ]);
    }

    public function delete(int $id, int $userId): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM transactions WHERE id = :id AND user_id = :user_id');
        $stmt->execute(['id' => $id, 'user_id' => $userId]);
    }

    public function monthlyMovement(int $userId, int $months = 6): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT DATE_FORMAT(date, '%Y-%m') AS ym,
                    SUM(CASE WHEN type = 'entrada' THEN amount ELSE 0 END) AS receitas,
                    SUM(CASE WHEN type = 'saida' THEN amount ELSE 0 END) AS despesas
             FROM transactions
             WHERE user_id = :user_id
               AND date >= DATE_SUB(CURDATE(), INTERVAL :months MONTH)
             GROUP BY ym
             ORDER BY ym ASC"
        );

        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':months', $months - 1, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function expensesByCategoryCurrentMonth(int $userId, int $limit = 5): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT c.name AS category, SUM(t.amount) AS total
             FROM transactions t
             LEFT JOIN categories c ON c.id = t.category_id
             WHERE t.user_id = :user_id
               AND t.type = 'saida'
               AND YEAR(t.date) = YEAR(CURDATE())
               AND MONTH(t.date) = MONTH(CURDATE())
             GROUP BY t.category_id, c.name
             ORDER BY total DESC
             LIMIT :limit"
        );

        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function latestByType(int $userId, string $type, int $limit = 4): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT t.*, c.name AS category_name
             FROM transactions t
             LEFT JOIN categories c ON c.id = t.category_id
             WHERE t.user_id = :user_id
               AND t.type = :type
             ORDER BY t.date DESC, t.created_at DESC
             LIMIT :limit'
        );

        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':type', $type);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}
