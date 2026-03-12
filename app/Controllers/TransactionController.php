<?php

namespace App\Controllers;

use App\Core\Csrf;
use App\Services\TransactionService;

final class TransactionController
{
    private TransactionService $transactions;

    public function __construct()
    {
        $this->transactions = new TransactionService();
    }

    public function save(array $input, int $userId): array
    {
        if (!Csrf::verify($input['csrf_token'] ?? null)) {
            return ['ok' => false, 'message' => 'Sessão inválida, recarregue a página.'];
        }

        return $this->transactions->save($input, $userId);
    }

    public function delete(array $input, int $userId): array
    {
        if (!Csrf::verify($input['csrf_token'] ?? null)) {
            return ['ok' => false, 'message' => 'Sessão inválida, recarregue a página.'];
        }

        $id = (int) ($input['id'] ?? 0);

        return $this->transactions->delete($id, $userId);
    }
}
