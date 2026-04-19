<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'АЛЯВИТО') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles/main.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar-brand {
            font-weight: 800;
            font-size: 1.8rem;
            color: #e63946 !important;
        }
        .nav-link {
            font-weight: 600;
            color: #495057 !important;
            margin: 0 6px;
            padding: 6px 12px;
            border-radius: 6px;
            transition: all 0.25s ease;
        }
        .nav-link:hover {
            background-color: #e9ecef;
            color: #0d6efd !important;
        }
        .btn-exit {
            background-color: #dc3545;
            color: white !important;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            font-weight: 600;
        }
        .btn-exit:hover {
            background-color: #c82333;
            color: white !important;
        }
        .table-custom {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            max-width: 1000px;
            margin: 0 auto 20px;
        }
        .table-custom th {
            background-color: #f1f3f5;
            font-weight: 600;
        }
        footer {
            margin-top: 40px;
            padding: 20px 0;
            text-align: center;
            font-size: 0.9rem;
            color: #6c757d;
        }
        .pin {
            width: 24px;
            height: 24px;
            background-color: #e63946;
            border-radius: 50%;
            position: relative;
            display: inline-block;
        }
        .pin::after {
            content: '';
            position: absolute;
            bottom: -12px;
            left: 50%;
            transform: translateX(-50%);
            width: 2px;
            height: 12px;
            background-color: #8d99ae;
        }
    </style>
</head>
<body>

<!-- Шапка (универсальная, без $nav) -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container d-flex justify-content-between align-items-center">
        <!-- Лево: логотип -->
        <a class="navbar-brand" href="index.php">АЛЯВИТО</a>

        <!-- Центр: поиск -->
        <div class="d-flex justify-content-center flex-grow-1 mx-3 mx-md-0">
            <form class="d-flex" method="GET" action="index.php">
                <input type="text" name="search" class="form-control" placeholder="Поиск объявлений..." 
                       value="<?= htmlspecialchars($_GET['search'] ?? '', ENT_QUOTES) ?>">
                <button class="btn btn-primary" type="submit">Найти</button>
            </form>
        </div>

        <!-- Право: кнопки -->
        <div class="d-flex">
            <?php if (empty($_SESSION['id_user'])): ?>
                <a class="nav-link" href="reg.php">Регистрация</a>
                <a class="nav-link" href="login.php">Вход</a>
            <?php else: ?>
                <a class="nav-link" href="secret.php">Мои объявления</a>
                <a href="view/layouts/out.php" id="btnExit" class="btn btn-light">Выход</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- Основной контент -->
<div class="container my-4">
    <?php if (!empty($_SESSION['alert'])): ?>
        <div class="alert alert-<?= htmlspecialchars($_SESSION['alert']['type']) ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['alert']['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['alert']); ?>
    <?php endif; ?>

    <?php if (!empty($header)): ?>
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center gap-3">
                <span class="pin"></span>
                <h1 class="mb-0"><?= htmlspecialchars($header) ?></h1>
                <span class="pin"></span>
            </div>
        </div>
    <?php endif; ?>

    <?= $content ?? '<p class="text-center py-4 text-muted">Контент недоступен.</p>' ?>
</div>

<!-- Footer -->
<footer>
    © 2025 АЛЯВИТО — Электронная доска объявлений
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Кнопка выхода — оранжевая, если авторизован -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const btn = document.getElementById('btnExit');
    if (btn && <?= !empty($_SESSION['id_user']) ? 'true' : 'false' ?>) {
        btn.classList.replace('btn-light', 'btn-warning');
    }
});
</script>

</body>
</html>