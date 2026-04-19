<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Главная — Объявления</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }
        .header {
            background-color: #fff;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            padding: 12px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .nav-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .search-form {
            display: flex;
        }
        .search-form input[type="text"] {
            padding: 6px 10px;
            border: 1px solid #ccc;
            border-radius: 4px 0 0 4px;
            outline: none;
        }
        .search-form button {
            padding: 6px 12px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 0 4px 4px 0;
            cursor: pointer;
        }
        .nav-link {
            color: #007bff;
            text-decoration: none;
            font-weight: bold;
        }
        .nav-link:hover {
            text-decoration: underline;
        }

        /* Стили для булавок */
        .pin {
            width: 24px;
            height: 24px;
            background-color: #ff4d4d;
            border-radius: 50%;
            position: relative;
        }
        .pin::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 8px;
            height: 8px;
            background-color: white;
            border-radius: 50%;
        }
        .pin::after {
            content: '';
            position: absolute;
            bottom: -12px;
            left: 50%;
            transform: translateX(-50%);
            width: 2px;
            height: 12px;
            background-color: #999;
        }

        .page-title-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin: 20px 0;
        }
        .page-title {
            margin: 0;
            font-size: 2.2rem;
            color: #333;
            font-weight: bold;
        }

        main {
            max-width: 1000px;
            margin: 0 auto 30px;
            padding: 0 15px;
        }
    </style>
</head>
<body>

<!-- Шапка сайта -->
<header class="header">
    <div class="nav-left">
        <a href="index.php" class="nav-link">Алявито</a>
        <form class="search-form" method="GET" action="index.php">
            <input type="text" name="search" placeholder="Поиск объявлений..." 
                   value="<?= htmlspecialchars($_GET['search'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            <button type="submit">🔍</button>
        </form>
    </div>
    <div>
        <?php if (empty($_SESSION['user_id'])): ?>
            <a href="login.php" class="nav-link">Вход</a> |
            <a href="register.php" class="nav-link">Регистрация</a>
        <?php else: ?>
            <a href="my_ads.php" class="nav-link">Мои объявления</a> |
            <a href="logout.php" class="nav-link" style="color: #d9534f;">Выход</a>
        <?php endif; ?>
    </div>
</header>

<!-- Основной контент -->
<main>
    <!-- Заголовок с булавками -->
    <div class="page-title-container">
        <div class="pin"></div>
        <h1 class="page-title">Объявления</h1>
        <div class="pin"></div>
    </div>

    <!-- Список объявлений (виден всем!) -->
    <?php include_once __DIR__ . '/view/search_content.php'; ?>
</main>

</body>
</html>