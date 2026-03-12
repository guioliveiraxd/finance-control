<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

use App\Controllers\TransactionController;
use App\Middleware\AuthMiddleware;

AuthMiddleware::requireAuth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('list.php?error=M%C3%A9todo+inv%C3%A1lido');
}

$userId = (int) ($_SESSION['auth_user_id'] ?? 0);
$controller = new TransactionController();
$result = $controller->save($_POST, $userId);

if (!$result['ok']) {
    $id = (int) ($_POST['id'] ?? 0);
    $suffix = $id > 0 ? '&id=' . $id : '';
    redirect('form.php?error=' . urlencode((string) $result['message']) . $suffix);
}

redirect('list.php?success=' . urlencode((string) $result['message']));
