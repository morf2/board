<?php
session_start();

// Защита: только авторизованные
if (empty($_SESSION['id_user'])) {
    header('Location: index.php');
    exit;
}

$id = $_GET['id'] ?? 0;
if (!is_numeric($id) || $id <= 0) {
    die("Неверный ID товара");
}

// Подключаем шаблонизатор
require_once __DIR__ . '/view/layouts/Template.php';
Template::view('edit', ['id' => $id]);