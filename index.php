<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Подключение к БД
require_once __DIR__ . '/config/classDB.php';

// Параметры пагинации
$limit = 5;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max(1, $page);
$offset = ($page - 1) * $limit;

// Поиск
$search = trim($_GET['search'] ?? '');
$searchLike = $search ? '%' . addcslashes($search, '%_') . '%' : '%';

try {
    $db = classDB::getInstance();

    // Общее количество записей
    $stmtCount = $db->prepare("SELECT COUNT(*) FROM product WHERE title LIKE ? OR content LIKE ?");
    $stmtCount->execute([$searchLike, $searchLike]);
    $total = (int)$stmtCount->fetchColumn();
    $totalPages = ceil($total / $limit);

    // Текущие товары
    $stmt = $db->prepare("
        SELECT * FROM product 
        WHERE title LIKE ? OR content LIKE ? 
        ORDER BY id ASC 
        LIMIT ? OFFSET ?
    ");
    $stmt->bindValue(1, $searchLike, PDO::PARAM_STR);
    $stmt->bindValue(2, $searchLike, PDO::PARAM_STR);
    $stmt->bindValue(3, $limit, PDO::PARAM_INT);
    $stmt->bindValue(4, $offset, PDO::PARAM_INT);
    $stmt->execute();
    $arr = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {
    die("Ошибка базы данных: " . htmlspecialchars($e->getMessage()));
}

// Подключение шаблонизатора
require_once __DIR__ . '/view/layouts/Template.php';

Template::view('index', [
    'arr' => $arr,
    'search' => $search,
    'page' => $page,
    'totalPages' => $totalPages,
    'total' => $total
]);