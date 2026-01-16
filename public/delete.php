<?php
require __DIR__ . '/../src/db.php';

if (!isset($_GET['id'])) {
    header('Location: list.php');
    exit;
}

$id = (int) $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM transactions WHERE id = :id");
$stmt->execute(['id' => $id]);

header('Location: list.php');
exit;
