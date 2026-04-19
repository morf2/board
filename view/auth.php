<?php
session_start();
require_once __DIR__ . '/../config/classDB.php';

$login = trim($_POST['login'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($login) || empty($password)) {
    $_SESSION['alert'] = ['type' => 'danger', 'message' => 'Введите логин и пароль.'];
    header('Location: ../login.php');
    exit;
}

$db = classDB::getInstance();
$stmt = $db->prepare("SELECT * FROM user WHERE login = ? LIMIT 1");
$stmt->execute([$login]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password, $user['password'])) {
    // Авторизация успешна
    $_SESSION['id_user'] = $user['id_user'];
    $_SESSION['login'] = $user['login'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];

    // ✅ УСПЕХ: приветствие + редирект на главную
    $_SESSION['alert'] = [
        'type' => 'success',
        'message' => 'Добро пожаловать, ' . htmlspecialchars($user['username'], ENT_QUOTES) . '!'
    ];
    header('Location: ../index.php');
    exit;
} else {
    $_SESSION['alert'] = ['type' => 'danger', 'message' => 'Неверный логин или пароль.'];
    header('Location: ../login.php');
    exit;
}