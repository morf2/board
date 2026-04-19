<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
require_once __DIR__ . '/../config/classDB.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Метод не разрешён');
}

$username = trim($_POST['username'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');
$login = trim($_POST['login'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($username) || empty($phone) || empty($email) || empty($login) || empty($password)) {
    $_SESSION['alert'] = ['type' => 'danger', 'message' => 'Все поля обязательны.'];
    header('Location: ../reg.php');
    exit;
}

if (strlen($password) < 6) {
    $_SESSION['alert'] = ['type' => 'danger', 'message' => 'Пароль должен быть от 6 символов.'];
    header('Location: ../reg.php');
    exit;
}

try {
    $db = classDB::getInstance();

    $stmt = $db->prepare("SELECT id_user FROM user WHERE login = ?");
    $stmt->execute([$login]);
    if ($stmt->fetch()) {
        $_SESSION['alert'] = ['type' => 'danger', 'message' => 'Логин уже занят.'];
        header('Location: ../reg.php');
        exit;
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $db->prepare("
        INSERT INTO user (username, phone, email, login, password, role, created_at)
        VALUES (?, ?, ?, ?, ?, 'user', NOW())
    ");
    $stmt->execute([$username, $phone, $email, $login, $hash]);

    $_SESSION['alert'] = [
        'type' => 'success',
        'message' => 'Регистрация прошла успешно! Теперь вы можете войти.'
    ];
    header('Location: ../index.php');
    exit;

} catch (Exception $e) {
    error_log("Ошибка регистрации: " . $e->getMessage());
    $_SESSION['alert'] = ['type' => 'danger', 'message' => 'Ошибка при регистрации. Подробности в логах.'];
    header('Location: ../reg.php');
    exit;
}