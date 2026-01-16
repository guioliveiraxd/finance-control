<?php
require __DIR__ . '/../src/db.php';

/* TOTAL ENTRADAS */
$entradas = $pdo->query("
    SELECT SUM(amount) AS total 
    FROM transactions 
    WHERE type = 'entrada'
")->fetch();

/* TOTAL SAÍDAS */
$saidas = $pdo->query("
    SELECT SUM(amount) AS total 
    FROM transactions 
    WHERE type = 'saida'
")->fetch();

/* TRATAMENTO */
$totalEntradas = $entradas['total'] ?? 0;
$totalSaidas   = $saidas['total'] ?? 0;

/* SALDO */
$saldo = $totalEntradas - $totalSaidas;

/* LISTA DE TRANSAÇÕES */
$transactions = $pdo->query("
    SELECT * 
    FROM transactions 
    ORDER BY created_at DESC, created_at_time DESC
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Controle Financeiro</title>
    <link rel="stylesheet" href="css/style.css">

</head>
<body>

<h1>Resumo Financeiro</h1>

<div class="resumo">
    <div class="card entrada">
        <strong>Entradas</strong><br>
        R$ <?= number_format($totalEntradas, 2, ',', '.') ?>
    </div>

    <div class="card saida">
        <strong>Saídas</strong><br>
        R$ <?= number_format($totalSaidas, 2, ',', '.') ?>
    </div>

    <div class="card saldo">
        <strong>Saldo</strong><br>
        R$ <?= number_format($saldo, 2, ',', '.') ?>
    </div>
</div>

<hr>

<h2>Transações</h2>

<table border="1" cellpadding="5">
    <thead>
        <tr>
            <th>Ações</th>
            <th>Tipo</th>
            <th>Descrição</th>
            <th>Categoria</th>
            <th>Valor</th>
            <th>Data</th>
        </tr>
    </thead>

    <tbody>
    <?php foreach ($transactions as $t): ?>
        <tr>
            <!-- AÇÕES -->
            <td>
                <a href="edit.php?id=<?= $t['id'] ?>">✏️</a>
                <a href="delete.php?id=<?= $t['id'] ?>" 
                   onclick="return confirm('Deseja excluir?')">🗑️</a>
            </td>

            <td><?= htmlspecialchars($t['type']) ?></td>
            <td><?= htmlspecialchars($t['description']) ?></td>
            <td><?= htmlspecialchars($t['category']) ?></td>
            <td>R$ <?= number_format($t['amount'], 2, ',', '.') ?></td>
            <td><?= $t['created_at'] ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>


<br>
<a href="form.php">➕ Nova Transação</a>

</body>
</html>
