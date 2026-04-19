<?php
// view/search_content.php — ВЫВОД ТОВАРОВ В ТАБЛИЦЕ

if (!defined('VIEW_ROOT')) {
    define('VIEW_ROOT', __DIR__);
    define('UPPER_DIR', dirname(VIEW_ROOT));
    require_once UPPER_DIR . '/config/classDB.php';
}

$searchInput = isset($_GET['search']) ? trim($_GET['search']) : '';
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max(1, $page);
$limit = 5;
$start = ($page - 1) * $limit;

// Экранируем % и _ для LIKE
$searchEscaped = addcslashes($searchInput, '%_');
$searchLike = $searchInput === '' ? '%' : '%' . $searchEscaped . '%';

$obj = classDB::getInstance();

// Подсчёт общего числа записей
$stmtCount = $obj->prepare("
    SELECT COUNT(*) as total 
    FROM product 
    WHERE title LIKE ? OR content LIKE ?
");
$stmtCount->execute([$searchLike, $searchLike]);
$total = (int)($stmtCount->fetch()['total'] ?? 0);

// Получение товаров
$stmt = $obj->prepare("
    SELECT id, title, content, price 
    FROM product 
    WHERE title LIKE ? OR content LIKE ? 
    ORDER BY id DESC 
    LIMIT ?, ?
");
$stmt->bindParam(1, $searchLike, PDO::PARAM_STR);
$stmt->bindParam(2, $searchLike, PDO::PARAM_STR);
$stmt->bindParam(3, $start, PDO::PARAM_INT);
$stmt->bindParam(4, $limit, PDO::PARAM_INT);
$stmt->execute();
$products = $stmt->fetchAll();
?>


<!-- Информация о количестве записей -->
<p>Найдено записей: <?= $total ?></p>

<!-- Таблица товаров -->
<table style="width: 100%; border-collapse: collapse; margin-top: 10px; font-family: Arial, sans-serif;">
    <thead>
        <tr style="background-color: #f2f2f2; text-align: left; font-weight: bold;">
            <th style="padding: 8px; border: 1px solid #ddd;">id</th>
            <th style="padding: 8px; border: 1px solid #ddd;">Товар</th>
            <th style="padding: 8px; border: 1px solid #ddd;">Характеристики</th>
            <th style="padding: 8px; border: 1px solid #ddd;">Цена, руб.</th>
            <th style="padding: 8px; border: 1px solid #ddd;">Описание</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($products)): ?>
            <tr>
                <td colspan="5" style="text-align: center; padding: 20px; color: #666;">
                    <?php if ($searchInput): ?>
                        По запросу «<?= htmlspecialchars($searchInput, ENT_QUOTES, 'UTF-8') ?>» ничего не найдено.
                    <?php else: ?>
                        Нет объявлений.
                    <?php endif; ?>
                </td>
            </tr>
        <?php else: ?>
            <?php foreach ($products as $p): ?>
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 8px; border: 1px solid #ddd;"><?= $p['id'] ?></td>
                    <td style="padding: 8px; border: 1px solid #ddd;"><?= htmlspecialchars($p['title'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td style="padding: 8px; border: 1px solid #ddd;"><?= htmlspecialchars($p['content'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td style="padding: 8px; border: 1px solid #ddd; text-align: right;"><?= number_format($p['price'], 0, ',', ' ') ?></td>
                    <td style="padding: 8px; border: 1px solid #ddd; text-align: center;">
                        <a href="product.php?id=<?= $p['id'] ?>" style="color: #007bff; text-decoration: underline;">Подробнее..</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<!-- Пагинация -->
<div style="margin-top: 20px; display: flex; align-items: center; gap: 10px;">
    <?php
    $baseUrl = $searchInput ? '?search=' . urlencode($searchInput) : '?';
    $totalPages = ceil($total / $limit);

    // Кнопка "Предыдущая"
    if ($page > 1) {
        echo '<a href="' . $baseUrl . ($page > 2 ? '&page=' . ($page - 1) : '') . '" style="display: inline-block; padding: 6px 12px; background: #e9e9e9; border: 1px solid #ccc; border-radius: 4px; text-decoration: none; color: #333;">←</a>';
    } else {
        echo '<span style="display: inline-block; padding: 6px 12px; background: #f1f1f1; border: 1px solid #ccc; border-radius: 4px; color: #999;">←</span>';
    }

    // Номер страницы
    echo '<span style="display: inline-block; padding: 6px 12px; background: #007bff; color: white; border: 1px solid #007bff; border-radius: 4px; font-weight: bold;">' . $page . '</span>';

    // Кнопка "Следующая"
    if ($page < $totalPages) {
        echo '<a href="' . $baseUrl . '&page=' . ($page + 1) . '" style="display: inline-block; padding: 6px 12px; background: #e9e9e9; border: 1px solid #ccc; border-radius: 4px; text-decoration: none; color: #333;">→</a>';
    } else {
        echo '<span style="display: inline-block; padding: 6px 12px; background: #f1f1f1; border: 1px solid #ccc; border-radius: 4px; color: #999;">→</span>';
    }


    ?>
</div>