<?php
session_start();
if (empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$user_id = $_SESSION['user_id'];

require_once __DIR__ . '/config/classDB.php';
$db = classDB::getInstance();

$stmt = $db->prepare("SELECT * FROM product WHERE user_id = :user_id ORDER BY created_at DESC");
$stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
$stmt->execute();
$myAds = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head><title>Мои объявления</title></head>
<body style="max-width: 900px; margin: 20px auto; font-family: Arial;">
    <h2>Мои объявления</h2>
    <p><a href="index.php">← На главную</a></p>
    <?php if (empty($myAds)): ?>
        <p>У вас пока нет объявлений.</p>
    <?php else: ?>
        <div style="display: grid; gap: 15px;">
            <?php foreach ($myAds as $ad): ?>
                <div style="border: 1px solid #ccc; padding: 12px; border-radius: 6px;">
                    <h3><?= htmlspecialchars($ad['title']) ?></h3>
                    <p><?= htmlspecialchars($ad['content']) ?></p>
                    <p><strong><?= number_format($ad['price'], 0, ',', ' ') ?> ₽</strong></p>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</body>
</html>