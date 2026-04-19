<?php
// view/search_my.php

// Защита: только авторизованные
// if (empty($_SESSION['id_user'])) {
//     header('Location: ../index.php');
//     exit;
// }

$user_id = (int)$_SESSION['id_user'];

// Поиск
$searchInput = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search'])) {
    $searchInput = trim($_POST['search']);
} elseif (isset($_GET['search'])) {
    $searchInput = trim($_GET['search']);
}

$searchLike = $searchInput === '' 
    ? '%' 
    : '%' . addcslashes($searchInput, '%_') . '%';

// Пагинация
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max(1, $page);
$limit = 5;
$offset = ($page - 1) * $limit;

// Подключение к БД
require_once __DIR__ . '/../config/classDB.php';
$db = classDB::getInstance();

// ✅ ПОДСЧЁТ ТОЛЬКО СВОИХ ОБЪЯВЛЕНИЙ
$stmtCount = $db->prepare("
    SELECT COUNT(*) 
    FROM product 
    WHERE user_id = ? AND (title LIKE ? OR content LIKE ?)
");
$stmtCount->execute([$user_id, $searchLike, $searchLike]);
$rows = (int)$stmtCount->fetchColumn();
$totalPages = ceil($rows / $limit);

// ✅ ВЫБОРКА ТОЛЬКО СВОИХ ОБЪЯВЛЕНИЙ
$stmt = $db->prepare("
    SELECT * 
    FROM product 
    WHERE user_id = ? AND (title LIKE ? OR content LIKE ?)
    ORDER BY id DESC
    LIMIT ? OFFSET ?
");
$stmt->bindValue(1, $user_id, PDO::PARAM_INT);
$stmt->bindValue(2, $searchLike, PDO::PARAM_STR);
$stmt->bindValue(3, $searchLike, PDO::PARAM_STR);
$stmt->bindValue(4, $limit, PDO::PARAM_INT);
$stmt->bindValue(5, $offset, PDO::PARAM_INT);
$stmt->execute();
$arrs = $stmt->fetchAll(PDO::FETCH_ASSOC);