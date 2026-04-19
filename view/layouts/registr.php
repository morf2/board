<?php
$title = 'Регистрация — АЛЯВИТО';
$header = ''; // оставляем пустым, чтобы не было заголовка от detail.php

ob_start();
?>
<div class="row justify-content-center align-items-center my-5">
    <?php if (!isset($_POST['submit'])): ?>
        <?php include __DIR__ . '/../lib/form_registr.php'; ?>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const check = document.getElementById('flexCheckIndeterminate');
    const submit = document.getElementById('submit');
    if (check && submit) {
        check.addEventListener('change', function() {
            submit.disabled = !this.checked;
        });
    }
});
</script>
<?php
$content = ob_get_clean();