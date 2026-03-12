<?php

namespace App\Services;

use App\Core\Validator;
use App\Repositories\CategoryRepository;
use App\Repositories\TransactionRepository;

final class TransactionService
{
    private TransactionRepository $transactions;
    private CategoryRepository $categories;

    public function __construct()
    {
        $this->transactions = new TransactionRepository();
        $this->categories = new CategoryRepository();
    }

    public function save(array $input, int $userId): array
    {
        $id = (int) ($input['id'] ?? 0);
        $type = trim((string) ($input['type'] ?? ''));
        $description = trim((string) ($input['description'] ?? ''));
        $category = trim((string) ($input['category'] ?? ''));
        $amount = (float) ($input['amount'] ?? 0);
        $date = trim((string) ($input['date'] ?? date('Y-m-d')));

        if (!Validator::inArray($type, ['entrada', 'saida'])) {
            return ['ok' => false, 'message' => 'Tipo inválido.'];
        }

        if (!Validator::required($description) || mb_strlen($description) > 120) {
            return ['ok' => false, 'message' => 'Descrição inválida.'];
        }

        if (!Validator::required($category) || mb_strlen($category) > 60) {
            return ['ok' => false, 'message' => 'Categoria inválida.'];
        }

        if (!Validator::positiveNumber($amount)) {
            return ['ok' => false, 'message' => 'Valor inválido.'];
        }

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return ['ok' => false, 'message' => 'Data inválida.'];
        }

        $categoryId = $this->categories->createIfNotExists($userId, $category, $type);

        $payload = [
            'user_id' => $userId,
            'type' => $type,
            'description' => $description,
            'amount' => $amount,
            'category_id' => $categoryId,
            'date' => $date,
        ];

        if ($id > 0) {
            $current = $this->transactions->findById($id, $userId);
            if (!$current) {
                return ['ok' => false, 'message' => 'Transação não encontrada.'];
            }

            $this->transactions->update($id, $userId, $payload);

            return ['ok' => true, 'message' => 'Transação atualizada com sucesso.'];
        }

        $this->transactions->create($payload);

        return ['ok' => true, 'message' => 'Transação criada com sucesso.'];
    }

    public function delete(int $id, int $userId): array
    {
        if ($id <= 0) {
            return ['ok' => false, 'message' => 'ID inválido.'];
        }

        $current = $this->transactions->findById($id, $userId);
        if (!$current) {
            return ['ok' => false, 'message' => 'Transação não encontrada.'];
        }

        $this->transactions->delete($id, $userId);

        return ['ok' => true, 'message' => 'Transação excluída com sucesso.'];
    }
}
