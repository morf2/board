<?php
session_start();

$id = isset($_GET['id']) && is_numeric($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id === 0) {
    die("Товар не найден.");
}

require_once 'config/classDB.php';
$db = classDB::getInstance();

$stmt = $db->prepare("SELECT * FROM product WHERE id = ? LIMIT 1");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    die("Товар не найден.");
}
?>
<!DOCTYPE html>
<html>
<head><title><?= htmlspecialchars($product['title']) ?></title></head>
<body style="max-width: 600px; margin: 20px auto; font-family: Arial;">
    <h2><?= htmlspecialchars($product['title']) ?></h2>
    <p><strong>Описание:</strong> <?= nl2br(htmlspecialchars($product['content'])) ?></p>
    <p><strong>Цена:</strong> <?= number_format($product['price'], 0, ',', ' ') ?> ₽</p>
    <p><a href="index.php">← Назад к списку</a></p>
</body>
</html>