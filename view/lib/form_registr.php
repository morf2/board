<?php
$form = <<<'HTML'
<div class="row justify-content-center">
  <div class="col-md-6 col-lg-5">
    <form method="post" action="view/registration.php" name="registr" class="p-4 border rounded bg-white shadow-sm">
      <h3 class="mb-4 text-center">Регистрация</h3>

      <!-- Ваше имя -->
      <div class="form-floating mb-3">
        <input type="text" class="form-control" id="floatingName" name="username" placeholder="Иван Иванов" required>
        <label for="floatingName">Ваше имя</label>
      </div>

      <!-- Ваш e-mail -->
      <div class="form-floating mb-3">
        <input type="email" class="form-control" id="floatingEmail" name="email" placeholder="name@example.com" required>
        <label for="floatingEmail">Ваш e-mail</label>
      </div>

      <!-- Ваш телефон -->
      <div class="form-floating mb-3">
        <input type="text" class="form-control" id="floatingPhone" name="phone"
               placeholder="+7 (111) 222-33-44"
               pattern="^\+7 \(\d{3}\) \d{3}-\d{2}-\d{2}$"
               title="Формат: +7 (111) 222-33-44"
               required>
        <label for="floatingPhone">Ваш телефон: +7 (111) 222-33-44</label>
      </div>

      <!-- Логин -->
      <div class="form-floating mb-3">
        <input type="text" class="form-control" id="floatingLogin" name="login" placeholder="login" required>
        <label for="floatingLogin">Логин</label>
      </div>

      <!-- Пароль -->
      <div class="form-floating mb-3">
        <input type="password" class="form-control" id="floatingPassword" name="password" placeholder="Пароль" minlength="6" required>
        <label for="floatingPassword">Пароль</label>
      </div>

      <!-- Согласие -->
      <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" value="" id="flexCheckIndeterminate">
        <label class="form-check-label" for="flexCheckIndeterminate">
          Согласен на обработку персональных данных
        </label>
      </div>

      <!-- Кнопка -->
      <button type="submit" name="submit" id="submit" class="btn btn-primary w-100" disabled>Зарегистрироваться</button>

      <div class="text-center mt-3">
        <a href="login.php" class="link-primary">Уже есть аккаунт?</a>
      </div>
    </form>
  </div>
</div>
HTML;

echo $form;