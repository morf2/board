<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if (empty($_SESSION['id_user'])) {
    header('Location: ../index.php');
    exit;
}

// --- Валидация ---
if (empty($_POST['title']) || empty($_POST['content']) || empty($_POST['price'])) {
    $_SESSION['alert'] = ['type' => 'danger', 'message' => 'Заполните все поля'];
    header('Location: ../add.php');
    exit;
}

$title = strip_tags(trim($_POST['title']));
$content = strip_tags(trim($_POST['content']));
$price = floatval($_POST['price']);
$id_user = (int)$_SESSION['id_user'];

// --- Обработка файлов ---
$catalog = '../images/products/';
$uploadDir = '';
$imagesPath = '';

if (!empty($_FILES['files']['name'][0])) {
    $len = count($_FILES['files']['name']);
    $fSize = 0;
    for ($i = 0; $i < $len; $i++) {
        $fSize += $_FILES['files']['size'][$i];
        if ($_FILES['files']['type'][$i] !== 'image/jpeg') {
            $_SESSION['alert'] = ['type' => 'danger', 'message' => 'Только JPG'];
            header('Location: ../add.php');
            exit;
        }
    }
    if ($fSize > 1000000) {
        $_SESSION['alert'] = ['type' => 'danger', 'message' => 'Файлы > 1 МБ'];
        header('Location: ../add.php');
        exit;
    }

    // Получаем новый ID
    require_once __DIR__ . '/../config/classDB.php';
    $db = classDB::getInstance();
    $stmt = $db->prepare("SELECT id FROM product ORDER BY id DESC LIMIT 1");
    $stmt->execute();
    $last = $stmt->fetch();
    $new_id = $last ? $last['id'] + 1 : 1;

    $uploadDir = $catalog . $new_id;
    if (!is_dir($uploadDir)) {
        if (!mkdir($uploadDir, 0755, true)) {
            $_SESSION['alert'] = ['type' => 'danger', 'message' => 'Не удалось создать папку'];
            header('Location: ../add.php');
            exit;
        }
    }

    // Загрузка файлов
    for ($i = 0; $i < $len; $i++) {
        $tmp = $_FILES['files']['tmp_name'][$i];
        $name = basename($_FILES['files']['name'][$i]);
        $dest = $uploadDir . '/' . $name;
        if (!move_uploaded_file($tmp, $dest)) {
            $_SESSION['alert'] = ['type' => 'danger', 'message' => 'Ошибка загрузки файла'];
            header('Location: ../add.php');
            exit;
        }
    }
    $imagesPath = "images/products/{$new_id}/";
}

// --- Вставка в БД ---
require_once __DIR__ . '/../config/classDB.php';
$db = classDB::getInstance();
$stmt = $db->prepare("INSERT INTO product (title, content, price, user_id, images) VALUES (?, ?, ?, ?, ?)");
$stmt->execute([$title, $content, $price, $id_user, $imagesPath]);

$_SESSION['alert'] = ['type' => 'success', 'message' => 'Товар добавлен'];
header('Location: ../add.php');
exit;