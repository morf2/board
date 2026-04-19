<?php
$title = 'Регистрация — АЛЯВИТО';
$header = '';
ob_start();
include __DIR__ . '/../lib/form_registr.php';
$content = ob_get_clean();