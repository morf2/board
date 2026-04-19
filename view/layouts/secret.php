<?php
// Защита: только авторизованные
if (empty($_SESSION['id_user'])) {
    header('Location: ../index.php');
    exit;
}

$title = 'Мои объявления — АЛЯВИТО';
$header = 'Мои объявления';

// Подключаем логику поиска и пагинации
include __DIR__ . '/../search_my.php';

// === Навбар (без кнопки "Добавить", она будет в контенте) ===
$nav = '
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container d-flex justify-content-between align-items-center">
        <a class="navbar-brand" href="index.php?search=%">АЛЯВИТО</a>

        <!-- Поиск -->
        <div class="d-flex justify-content-center flex-grow-1 mx-3 mx-md-0">
            <form class="d-flex" method="GET" action="secret.php">
                <input type="text" name="search" class="form-control" placeholder="Найти свои объявления..." 
                       value="' . htmlspecialchars($searchInput) . '">
                <button class="btn btn-primary" type="submit">Найти</button>
            </form>
        </div>

        <!-- Кнопки -->
        <div class="d-flex">
            ' . (
                empty($_SESSION['id_user']) 
                ? '<a href="reg.php" class="nav-link">Регистрация</a>
                   <a href="login.php" class="nav-link">Вход</a>'
                : '<a href="secret.php" class="nav-link">Мои объявления</a>
                   <a href="view/layouts/out.php" id="btnExit" class="btn btn-light">Выход</a>'
            ) . '
        </div>
    </div>
</nav>
';

// === Контент: таблица + кнопка + удаление ===
if (empty($arrs)) {
    $content = '
    <div class="d-flex justify-content-between align-items-center mb-3">
        <p class="mb-0">Найдено записей: 0</p>
        <a href="add.php" class="btn btn-success" title="Добавить">➕ Добавить объявление</a>
    </div>
    <p class="text-center text-muted">У вас пока нет объявлений.</p>
    ';
} else {
    $rowsHtml = '';
    $visualId = ($page - 1) * $limit + 1; // Визуальная нумерация

foreach ($arrs as $row) {
    $rowsHtml .= '
    <tr>
        <td>' . $visualId++ . '</td>
        <td>' . htmlspecialchars($row['title']) . '</td>
        <td>' . htmlspecialchars($row['content']) . '</td>
        <td>' . number_format($row['price'], 2, ',', ' ') . '</td>
        <td>
            <a href="detail.php?id=' . $row['id'] . '" class="link-primary" title="Подробности">Смотреть</a>
            <a href="edit.php?id=' . $row['id'] . '" class="link-secondary ms-2" title="Редактировать">Редактировать</a>
            <a href="view/del.php?id=' . $row['id'] . '" class="link-danger ms-2 delete-link" title="Удалить">Удалить</a>
        </td>
    </tr>';
}
    // Пагинация
    $pagination = '<nav class="mt-4"><ul class="pagination justify-content-center">';
    for ($i = 1; $i <= $totalPages; $i++) {
        $active = ($i === $page) ? ' active' : '';
        $searchParam = $searchInput ? '&search=' . urlencode($searchInput) : '';
        $pagination .= '<li class="page-item' . $active . '">
            <a class="page-link" href="secret.php?page=' . $i . $searchParam . '">' . $i . '</a>
        </li>';
    }
    $pagination .= '</ul></nav>';

    $content = '
    <div class="d-flex justify-content-between align-items-center mb-3">
        <p class="mb-0 fw-light">Найдено записей: ' . $rows . '</p>
        <a href="add.php" class="btn btn-success" title="Добавить">➕ Добавить объявление</a>
    </div>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Товар</th>
                <th>Характеристики</th>
                <th>Цена, руб.</th>
                <th>Описание</th>
            </tr>
        </thead>
        <tbody>
            ' . $rowsHtml . '
        </tbody>
    </table>
    ' . $pagination;
}
?>

<!-- JavaScript: подтверждение удаления -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const deleteLinks = document.querySelectorAll('.delete-link');
    deleteLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            if (confirm('Вы уверены, что хотите удалить это объявление?')) {
                window.location.href = this.href;
            }
        });
    });
});
</script>