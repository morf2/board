<?php
$title = 'Добавить объявление — АЛЯВИТО';
$header = 'Добавить новый товар';

// Навигация как в secret.php, но с "Главная?search=%"
$nav = '
<nav class="navbar navbar-light bg-light">
    <a href="index.php?search=%" class="navbar-brand">Главная</a>
    <div class="d-flex">
        <a href="reg.php" class="nav-link">Регистрация</a>
        <a href="login.php" class="nav-link">Вход</a>
        <a href="secret.php" class="nav-link">Мои объявления</a>
        <a href="view/layouts/out.php" id="btnExit" class="btn btn-light">Выход</a>
    </div>
</nav>
';

$content = '
<div class="row justify-content-center">
  <div class="col-md-8">
    <form method="post" action="view/add_product.php" enctype="multipart/form-data" class="p-4 border rounded bg-white shadow-sm">
      <h4 class="mb-4 text-center">Добавить товар</h4>

      <div class="mb-3">
        <label for="title" class="form-label">Название товара</label>
        <input type="text" class="form-control" id="title" name="title" required>
      </div>

      <div class="mb-3">
        <label for="content" class="form-label">Описание</label>
        <textarea class="form-control" id="content" name="content" rows="4" required></textarea>
      </div>

      <div class="mb-3">
        <label for="price" class="form-label">Цена, руб.</label>
        <input type="number" class="form-control" id="price" name="price" min="0" step="0.01" required>
      </div>

      <div class="mb-3">
        <label for="files" class="form-label">Изображения (JPG, до 1 МБ суммарно)</label>
        <input class="form-control" type="file" id="files" name="files[]" multiple accept=".jpg,.jpeg">
        <div class="form-text">Можно выбрать несколько файлов. Только JPG/JPEG.</div>
      </div>

      <button type="submit" class="btn btn-success w-100">Добавить товар</button>
    </form>
  </div>
</div>
';