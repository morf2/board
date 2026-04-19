<?php
session_start();
if (empty($_SESSION['id_user'])) {
    header('Location: ../index.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);
$content = strip_tags(trim($_POST['content'] ?? ''));
$price = floatval($_POST['price'] ?? 0);
$user_id = (int)$_SESSION['id_user'];

if (!$id || empty($content) || $price <= 0) {
    $_SESSION['alert'] = ['type' => 'danger', 'message' => 'Заполните все поля'];
    header("Location: ../edit.php?id=$id");
    exit;
}

require_once __DIR__ . '/../config/classDB.php';
$db = classDB::getInstance();

// Получаем старый путь к изображениям
$stmt = $db->prepare("SELECT images FROM product WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $user_id]);
$oldImages = $stmt->fetchColumn();

// Обновляем данные
$stmt = $db->prepare("UPDATE product SET content = ?, price = ? WHERE id = ? AND user_id = ?");
$stmt->execute([$content, $price, $id, $user_id]);

// Обработка новых изображений
if (!empty($_FILES['files']['name'][0])) {
    $len = count($_FILES['files']['name']);
    $fSize = 0;
    for ($i = 0; $i < $len; $i++) {
        $fSize += $_FILES['files']['size'][$i];
        if ($_FILES['files']['type'][$i] !== 'image/jpeg') {
            $_SESSION['alert'] = ['type' => 'danger', 'message' => 'Только JPG'];
            header("Location: ../edit.php?id=$id");
            exit;
        }
    }
    if ($fSize > 1000000) {
        $_SESSION['alert'] = ['type' => 'danger', 'message' => 'Файлы > 1 МБ'];
        header("Location: ../edit.php?id=$id");
        exit;
    }

    // Удаляем старые файлы
    if ($oldImages) {
        $oldDir = __DIR__ . "/../../" . $oldImages;
        if (is_dir($oldDir)) {
            $files = glob($oldDir . '*');
            foreach ($files as $file) {
                if (is_file($file)) unlink($file);
            }
        }
    }

    // Сохраняем новые
    $newDir = __DIR__ . "/../../images/products/{$id}/";
    if (!is_dir($newDir)) {
        mkdir($newDir, 0755, true);
    }
    for ($i = 0; $i < $len; $i++) {
        $tmp = $_FILES['files']['tmp_name'][$i];
        $name = basename($_FILES['files']['name'][$i]);
        move_uploaded_file($tmp, $newDir . $name);
    }
}

$_SESSION['alert'] = ['type' => 'success', 'message' => 'Товар обновлён'];
header('Location: ../secret.php');
exit;