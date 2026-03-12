<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

use App\Core\Csrf;
use App\Middleware\AuthMiddleware;
use App\Repositories\CategoryRepository;
use App\Repositories\TransactionRepository;

AuthMiddleware::requireAuth();

$userId = (int) ($_SESSION['auth_user_id'] ?? 0);
$id = (int) ($_GET['id'] ?? 0);
$isEditing = $id > 0;

$transactionRepository = new TransactionRepository();
$categoryRepository = new CategoryRepository();

$transaction = [
    'id' => 0,
    'type' => '',
    'description' => '',
    'amount' => '',
    'category_name' => '',
    'date' => date('Y-m-d'),
];

if ($isEditing) {
    $found = $transactionRepository->findById($id, $userId);

    if (!$found) {
        redirect('list.php?error=Transa%C3%A7%C3%A3o+n%C3%A3o+encontrada');
    }

    $transaction = $found;
}

$categories = $categoryRepository->allForUser($userId);
$error = trim((string) ($_GET['error'] ?? ''));
$cssVersion = (string) filemtime(__DIR__ . '/css/style.css');
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $isEditing ? 'Editar' : 'Nova' ?> Transação</title>
    <link rel="stylesheet" href="css/style.css?v=<?= $cssVersion ?>">
</head>
<body>
<main class="container">
    <h1><?= $isEditing ? 'Editar Transação' : 'Adicionar Transação' ?></h1>

    <?php if ($error !== ''): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form action="save.php" method="POST" class="card form-card">
        <input type="hidden" name="csrf_token" value="<?= e(Csrf::token()) ?>">
        <input type="hidden" name="id" value="<?= (int) $transaction['id'] ?>">

        <label for="type">Tipo:</label>
        <select id="type" name="type" required>
            <option value="">Selecione</option>
            <option value="entrada" <?= $transaction['type'] === 'entrada' ? 'selected' : '' ?>>Entrada</option>
            <option value="saida" <?= $transaction['type'] === 'saida' ? 'selected' : '' ?>>Saída</option>
        </select>

        <label for="description">Descrição:</label>
        <input id="description" type="text" name="description" maxlength="120" required value="<?= e((string) $transaction['description']) ?>">

        <label for="amount">Valor:</label>
        <input id="amount" type="number" name="amount" step="0.01" min="0.01" required value="<?= e((string) $transaction['amount']) ?>">

        <label for="category">Categoria:</label>
        <input id="category" list="categories-list" type="text" name="category" maxlength="60" required value="<?= e((string) ($transaction['category_name'] ?? '')) ?>">
        <datalist id="categories-list">
            <?php foreach ($categories as $category): ?>
                <option value="<?= e((string) $category['name']) ?>"></option>
            <?php endforeach; ?>
        </datalist>

        <label for="date">Data:</label>
        <input id="date" type="date" name="date" required value="<?= e((string) ($transaction['date'] ?? date('Y-m-d'))) ?>">

        <div class="form-actions">
            <button type="submit" class="btn btn-primary"><?= $isEditing ? 'Atualizar' : 'Salvar' ?></button>
            <a href="list.php" class="btn btn-secondary">Voltar</a>
        </div>
    </form>
</main>
</body>
</html>
