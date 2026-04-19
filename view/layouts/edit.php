<?php
// Защита
if (empty($_SESSION['id_user'])) {
    header('Location: ../index.php');
    exit;
}

$id = $id ?? 0;

// Получаем данные товара
// В view/layouts/edit.php
require_once __DIR__ . '/../../config/classDB.php';
$db = classDB::getInstance();
$stmt = $db->prepare("SELECT * FROM product WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION['id_user']]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    die("Товар не найден или не принадлежит вам.");
}

$title = 'Редактировать — ' . htmlspecialchars($product['title']);
$header = 'Редактирование товара';

$nav = '
<nav class="navbar navbar-light bg-light">
    <a href="index.php" class="navbar-brand">Главная</a>
    <div>
        <a href="secret.php" class="nav-link">Мои объявления</a>
        <a href="view/layouts/out.php" class="btn btn-light">Выход</a>
    </div>
</nav>
';

$content = '
<div class="row justify-content-center">
  <div class="col-md-8">
    <form method="post" action="view/edit_product.php" enctype="multipart/form-data" class="p-4 border rounded bg-white shadow-sm">
      <input type="hidden" name="id" value="' . $id . '">
      
      <div class="mb-3">
        <label class="form-label">Название</label>
        <input type="text" class="form-control" value="' . htmlspecialchars($product['title']) . '" disabled>
      </div>

      <div class="mb-3">
        <label for="content" class="form-label">Описание</label>
        <textarea class="form-control" id="content" name="content" rows="4" required>' . htmlspecialchars($product['content']) . '</textarea>
      </div>

      <div class="mb-3">
        <label for="price" class="form-label">Цена, руб.</label>
        <div class="input-group">
          <span class="input-group-text">₽</span>
          <input type="number" class="form-control" id="price" name="price" step="0.01" min="0" value="' . $product['price'] . '" required>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label">Текущие изображения</label>';
        
        $imgDir = __DIR__ . '/../../' . $product['images'];
        if (is_dir($imgDir)) {
            $images = glob($imgDir . '*.jpg');
            if (!empty($images)) {
                $content .= '<div class="d-flex flex-wrap gap-2 mt-2">';
                foreach ($images as $img) {
                    $url = str_replace(__DIR__ . '/../../', '', $img);
                    $content .= '<img src="' . htmlspecialchars($url) . '" style="width:80px; height:100px; object-fit:cover; border:1px solid #ddd;">';
                }
                $content .= '</div>';
            } else {
                $content .= '<p class="text-muted mt-2">Нет изображений.</p>';
            }
        }

$content .= '
      </div>

      <div class="mb-3">
        <label for="files" class="form-label">Заменить изображения (JPG, до 1 МБ)</label>
        <input class="form-control" type="file" id="files" name="files[]" multiple accept=".jpg,.jpeg">
        <div class="form-text">При загрузке новых файлов старые будут удалены.</div>
      </div>

      <button type="submit" class="btn btn-primary w-100">Сохранить изменения</button>
      <div class="text-center mt-3">
        <a href="secret.php">← Назад к моим объявлениям</a>
      </div>
    </form>
  </div>
</div>
';