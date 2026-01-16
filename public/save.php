<?php
require __DIR__ . '/../src/db.php';

$type = $_POST['type'];
$description = $_POST['description'];
$amount = $_POST['amount'];
$category = $_POST['category'];

$sql = "INSERT INTO transactions 
(type, description, amount, category, created_at, created_at_time)
VALUES 
(:type, :description, :amount, :category, CURDATE(), CURTIME())";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':type' => $type,
    ':description' => $description,
    ':amount' => $amount,
    ':category' => $category
]);

header("Location: list.php");
exit;
