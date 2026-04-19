<?php
// ЗАПУСКАЕМ СЕССИЮ — даже если пользователь не авторизован
session_start();

// Ошибки (только для разработки)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Подключение
require_once __DIR__ . '/config/classDB.php';

// Получение ID
$id = $_GET['id'] ?? 0;
if (!is_numeric($id) || $id <= 0) {
    die("Неверный ID товара");
}

// Запрос
$db = classDB::getInstance();
$stmt = $db->prepare("SELECT * FROM product WHERE id = ? LIMIT 1");
$stmt->execute([$id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$row) {
    die("Товар не найден");
}

// Изображения
$directory = $row['images'];
$arr_imgs = [];
if ($directory && is_dir($directory)) {
    $files = glob($directory . '*.jpg');
    if ($files !== false) {
        sort($files);
        $arr_imgs = $files;
    }
}

// Шаблонизатор
require_once __DIR__ . '/view/layouts/Template.php';
Template::view('detail', [
    'row' => $row,
    'arr_imgs' => $arr_imgs,
    'title' => 'АЛЯВИТО — ' . htmlspecialchars($row['title']),
    'header' => 'Товар: ' . htmlspecialchars($row['title'])
]);