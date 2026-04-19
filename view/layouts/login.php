<?php
$title = 'Вход — АЛЯВИТО';
$header = '';

ob_start();
?>
<!-- Добавляем отступ сверху -->
<div class="mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
      <form class="p-4 border rounded bg-white shadow-sm" method="post" action="view/auth.php" name="auth">
        <h3 class="mb-4 text-center">Авторизация</h3>

        <div class="form-floating mb-3">
          <input type="text" class="form-control" id="floatingLogin" name="login" placeholder="login" required>
          <label for="floatingLogin">Логин</label>
        </div>

        <div class="form-floating mb-3">
          <input type="password" class="form-control" id="floatingPassword" name="password" placeholder="Пароль" minlength="6" required>
          <label for="floatingPassword">Пароль</label>
        </div>

        <button type="submit" class="btn btn-primary w-100">Войти</button>

        <div class="text-center mt-3">
          <a href="reg.php" class="link-primary">Нет аккаунта? Зарегистрируйтесь</a>
        </div>
      </form>
    </div>
  </div>
</div>
<?php
$content = ob_get_clean();