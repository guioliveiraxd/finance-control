<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

use App\Core\Csrf;
use App\Middleware\AuthMiddleware;
use App\Repositories\TransactionRepository;

AuthMiddleware::requireAuth();

$userId = (int) ($_SESSION['auth_user_id'] ?? 0);
$search = trim((string) ($_GET['q'] ?? ''));

$transactionsRepo = new TransactionRepository();
$monthlyTotals = $transactionsRepo->monthlyTotals($userId);
$transactions = $transactionsRepo->listByUser($userId, $search);

$ganhosMes = (float) ($monthlyTotals['entradas'] ?? 0);
$gastosMes = (float) ($monthlyTotals['saidas'] ?? 0);

$meses = [
    1 => 'Janeiro',
    2 => 'Fevereiro',
    3 => 'Março',
    4 => 'Abril',
    5 => 'Maio',
    6 => 'Junho',
    7 => 'Julho',
    8 => 'Agosto',
    9 => 'Setembro',
    10 => 'Outubro',
    11 => 'Novembro',
    12 => 'Dezembro',
];

$mesTitulo = $meses[(int) date('n')];

$success = isset($_GET['success']) ? trim($_GET['success']) : '';
$error = isset($_GET['error']) ? trim($_GET['error']) : '';
$cssVersion = (string) filemtime(__DIR__ . '/css/style.css');
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Extrato</title>
    <link rel="stylesheet" href="css/style.css?v=<?= $cssVersion ?>">

</head>
<body>
<div class="phone-frame">
    <header class="app-header">
        <div class="app-header-title">Extrato</div>
        <div class="app-header-subtitle">Visão competência</div>
    </header>

    <main class="app-content">
        <?php if ($success !== ''): ?>
            <div class="alert alert-success"><?= e($success) ?></div>
        <?php endif; ?>

        <?php if ($error !== ''): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="GET" class="search-row">
            <input type="text" name="q" value="<?= e($search) ?>" placeholder="Buscar transação">
            <button class="search-btn" type="submit">🔍</button>
        </form>

        <section class="month-title">📅 <?= $mesTitulo ?></section>

        <section class="summary-grid">
            <div class="summary-card summary-in">
                <div class="summary-value"><?= number_format($ganhosMes, 2, ',', '.') ?></div>
                <div class="summary-label">Ganhos do mês</div>
            </div>
            <div class="summary-card summary-out">
                <div class="summary-value"><?= number_format($gastosMes, 2, ',', '.') ?></div>
                <div class="summary-label">Gastos do mês</div>
            </div>
        </section>

        <section class="tx-list">
            <?php if (count($transactions) === 0): ?>
                <div class="empty-state">Nenhuma transação encontrada.</div>
            <?php else: ?>
                <?php foreach ($transactions as $t): ?>
                    <?php $isEntrada = $t['type'] === 'entrada'; ?>
                    <article class="tx-item">
                        <div class="tx-icon <?= $isEntrada ? 'tx-icon-in' : 'tx-icon-out' ?>">
                            <?= $isEntrada ? '+' : '-' ?>
                        </div>

                        <div class="tx-main">
                            <div class="tx-description"><?= e($t['description']) ?></div>
                            <div class="tx-meta"><?= e($t['category_name'] ?? 'Sem categoria') ?> | <?= e($t['type']) ?> | <?= date('d/m', strtotime((string) $t['date'])) ?></div>
                        </div>

                        <div class="tx-side">
                            <div class="tx-amount <?= $isEntrada ? 'tx-amount-in' : 'tx-amount-out' ?>">
                                <?= number_format((float) $t['amount'], 2, ',', '.') ?>
                            </div>
                            <div class="tx-actions">
                                <a href="form.php?id=<?= (int) $t['id'] ?>" class="link-action">Editar</a>
                                <form action="delete.php" method="POST" onsubmit="return confirm('Deseja excluir esta transação?')">
                                    <input type="hidden" name="id" value="<?= (int) $t['id'] ?>">
                                    <input type="hidden" name="csrf_token" value="<?= e(Csrf::token()) ?>">
                                    <button type="submit" class="btn-link-danger">Excluir</button>
                                </form>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>

        <a href="form.php" class="floating-add">+ Nova transação</a>
    </main>

    <nav class="bottom-nav">
        <a class="active" href="list.php">Extrato</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="dashboard.php">Início</a>
        <a href="form.php">Novo</a>
        <a href="login.php?logout=1">Sair</a>
    </nav>
</div>

</body>
</html>
