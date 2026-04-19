<?php
// view/del.php

session_start();
if (empty($_SESSION['id_user'])) {
    header('Location: ../index.php');
    exit;
}

$id = $_GET['id'] ?? 0;
if (!is_numeric($id) || $id <= 0) {
    die("Неверный ID");
}

// Подключение classDB
define('VIEW_ROOT', __DIR__);
define('UPPER_DIR', dirname(VIEW_ROOT));
$base = UPPER_DIR;
$classname = "classDB";
$path = "{$base}/config/{$classname}.php";

if (!file_exists($path)) {
    throw new Exception("Файл {$path} не найден");
}
require_once $path;

if (!class_exists($classname)) {
    throw new Exception("Класс {$classname} не найден");
}

// Удаление из БД
$obj = classDB::getInstance();
$query = "DELETE FROM product WHERE id = ?";
$params = [$id];
$obj->prepare($query)->execute($params);

// Удаление папки с изображениями
function removeDirectory($directory) {
    if (is_dir($directory)) {
        $objs = glob($directory . "/*");
        if ($objs) {
            foreach ($objs as $obj) {
                is_dir($obj) ? removeDirectory($obj) : unlink($obj);
            }
        }
        rmdir($directory);
    }
}

// Путь к папке (адаптирован под хостинг)
$directory = __DIR__ . "/../../images/products/{$id}";
removeDirectory($directory);

// Возврат
header('Location: ../secret.php');
exit;