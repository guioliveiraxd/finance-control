<?php

namespace App\Services;

use App\Repositories\TransactionRepository;

final class ReportService
{
    private TransactionRepository $transactions;

    public function __construct()
    {
        $this->transactions = new TransactionRepository();
    }

    public function dashboardData(int $userId): array
    {
        $totals = $this->transactions->monthlyTotals($userId);
        $balance = $this->transactions->balance($userId);
        $movement = $this->transactions->monthlyMovement($userId, 6);
        $expensesCategory = $this->transactions->expensesByCategoryCurrentMonth($userId, 5);

        return [
            'totals' => $totals,
            'balance' => $balance,
            'movement' => $movement,
            'expenses_category' => $expensesCategory,
        ];
    }
}
