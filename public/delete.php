<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

use App\Controllers\TransactionController;
use App\Middleware\AuthMiddleware;

AuthMiddleware::requireAuth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('list.php?error=M%C3%A9todo+inv%C3%A1lido+para+exclus%C3%A3o');
}

$userId = (int) ($_SESSION['auth_user_id'] ?? 0);
$controller = new TransactionController();
$result = $controller->delete($_POST, $userId);

if (!$result['ok']) {
    redirect('list.php?error=' . urlencode((string) $result['message']));
}

redirect('list.php?success=' . urlencode((string) $result['message']));
