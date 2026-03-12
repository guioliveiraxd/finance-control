<?php

namespace App\Controllers;

use App\Repositories\TransactionRepository;
use App\Services\ReportService;

final class DashboardController
{
    public function index(int $userId): array
    {
        $reports = new ReportService();
        $transactions = new TransactionRepository();

        return [
            'reports' => $reports->dashboardData($userId),
            'latest_expenses' => $transactions->latestByType($userId, 'saida', 4),
            'latest_incomes' => $transactions->latestByType($userId, 'entrada', 4),
        ];
    }
}
