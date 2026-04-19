<?php
session_start();
if (!empty($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$message = '';

if ($_POST) {
    $login = trim($_POST['login'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    if ($password !== $password2) {
        $message = "Пароли не совпадают.";
    } elseif (strlen($password) < 6) {
        $message = "Пароль должен быть не менее 6 символов.";
    } else {
        require_once __DIR__ . '/config/classDB.php';
        $db = classDB::getInstance();

        // Проверка уникальности логина
        $stmt = $db->prepare("SELECT id_user FROM user WHERE login = :login");
        $stmt->bindValue(':login', $login, PDO::PARAM_STR);
        $stmt->execute();
        if ($stmt->fetch()) {
            $message = "Логин уже занят.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $db->prepare("INSERT INTO user (login, email, password, role) VALUES (:login, :email, :password, 'user')");
            $stmt->bindValue(':login', $login, PDO::PARAM_STR);
            $stmt->bindValue(':email', $email, PDO::PARAM_STR);
            $stmt->bindValue(':password', $hash, PDO::PARAM_STR);
            $stmt->execute();

            header("Location: login.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Регистрация</title></head>
<body style="max-width: 400px; margin: 50px auto; font-family: Arial;">
    <h2>Регистрация</h2>
    <?php if ($message): ?><p style="color: red;"><?= $message ?></p><?php endif; ?>
    <form method="POST">
        <p><input type="text" name="login" placeholder="Логин" required style="width:100%; padding:8px; margin:5px 0;"></p>
        <p><input type="email" name="email" placeholder="Email" required style="width:100%; padding:8px; margin:5px 0;"></p>
        <p><input type="password" name="password" placeholder="Пароль (мин. 6 символов)" required style="width:100%; padding:8px; margin:5px 0;"></p>
        <p><input type="password" name="password2" placeholder="Повторите пароль" required style="width:100%; padding:8px; margin:5px 0;"></p>
        <p><button type="submit" style="width:100%; padding:10px; background:#28a745; color:white; border:none;">Зарегистрироваться</button></p>
    </form>
    <p><a href="index.php">← Назад</a></p>
</body>
</html>