<?php
$title = 'АЛЯВИТО — Объявления';
$header = 'Объявления';

if (empty($arr)) {
    $content = '<p class="text-center text-muted mt-4">Нет объявлений.</p>';
} else {
    $rows = '';
    foreach ($arr as $row) {
        $rows .= '
        <tr>
            <td>' . (int)$row['id'] . '</td>
            <td>' . htmlspecialchars($row['title']) . '</td>
            <td>' . htmlspecialchars($row['content']) . '</td>
            <td class="text-end">' . number_format($row['price'], 0, ',', ' ') . '</td>
            <td class="text-center">
                <a href="detail.php?id=' . (int)$row['id'] . '" class="text-primary">Подробности..</a>
            </td>
        </tr>';
    }

    $content = '
    <div class="table-custom">
        <table class="table m-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Товар</th>
                    <th>Характеристики</th>
                    <th class="text-end">Цена, руб.</th>
                    <th class="text-center">Описание</th>
                </tr>
            </thead>
            <tbody>
                ' . $rows . '
            </tbody>
        </table>
    </div>
    ';
}

// Пагинация
if ($totalPages > 1) {
    $baseUrl = '?';
    if ($search) {
        $baseUrl .= 'search=' . urlencode($search) . '&';
    }
    $pagination = '<nav class="mt-4"><ul class="pagination justify-content-center">';
    for ($i = 1; $i <= $totalPages; $i++) {
        $active = ($i === $page) ? ' active' : '';
        $pagination .= '<li class="page-item' . $active . '"><a class="page-link" href="' . $baseUrl . 'page=' . $i . '">' . $i . '</a></li>';
    }
    $pagination .= '</ul></nav>';
    $content .= $pagination;
}