<?php
$title = 'АЛЯВИТО — ' . htmlspecialchars($row['title']);
$header = 'Товар: ' . htmlspecialchars($row['title']);

// Карусель
if (empty($arr_imgs)) {
    $carousel = '<p class="text-center text-muted">Нет изображений.</p>';
} else {
    $indicators = '';
    $slides = '';
    foreach ($arr_imgs as $i => $img) {
        $active = ($i === 0) ? ' active' : '';
        $indicators .= '<button type="button" data-bs-target="#productCarousel" data-bs-slide-to="' . $i . '"' . ($i === 0 ? ' class="active" aria-current="true"' : '') . ' aria-label="Слайд ' . ($i + 1) . '"></button>';
        $slides .= '
        <div class="carousel-item' . $active . '">
            <img src="' . htmlspecialchars($img) . '" class="d-block w-100" alt="' . htmlspecialchars($row['title']) . '">
        </div>';
    }
    $carousel = '
    <div id="productCarousel" class="carousel slide carousel-dark" data-bs-ride="carousel">
        <div class="carousel-indicators">
            ' . $indicators . '
        </div>
        <div class="carousel-inner">
            ' . $slides . '
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Предыдущий</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Следующий</span>
        </button>
    </div>';
}

// Таблица
$content = '
<div class="text-center mb-4">
    ' . $carousel . '
</div>

<div class="table-custom">
    <table class="table m-0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Товар</th>
                <th>Характеристики</th>
                <th>Цена, руб.</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>' . (int)$row['id'] . '</td>
                <td>' . htmlspecialchars($row['title']) . '</td>
                <td>' . htmlspecialchars($row['content']) . '</td>
                <td>' . number_format($row['price'], 0, ',', ' ') . '</td>
            </tr>
        </tbody>
    </table>
</div>

<div class="mt-4 text-center">
    <a href="index.php" class="btn btn-secondary">На перечень объявлений</a>
</div>
';