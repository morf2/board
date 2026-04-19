<?php
session_start();
// Защита: только авторизованные
if (empty($_SESSION['id_user'])) {
    header('Location: index.php');
    exit;
}
include 'view/layouts/Template.php';
Template::view('add');