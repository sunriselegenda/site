<?php
require 'config.php';
requireLogin();

$stmt = $pdo->prepare(
    "SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC"
);
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Личный кабинет — NEON</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="header">
    <a href="index.php" class="logo">NEON<span>.</span></a>
    <div class="header-actions">
        <a href="index.php" class="cart-button">Магазин</a>
        <a href="logout.php" class="cart-button">Выйти ↗</a>
    </div>
</header>

<section class="catalog">
    <span class="tag">ЛИЧНОЕ ПРОСТРАНСТВО</span>
    <h2>Привет, <span><?= e($_SESSION['user_name']) ?>!</span></h2>

    <?php if (isset($_GET['ordered'])): ?>
        <p class="success">Заказ успешно оформлен!</p>
    <?php endif; ?>

    <div class="account-panel">
        <div>
            <small>ВАШ АККАУНТ</small>
            <h3><?= e($_SESSION['user_name']) ?></h3>
            <p>Покупатель NEON MARKET</p>
        </div>
        <div class="account-icon">👤</div>
    </div>

    <h2 class="subheading">История заказов</h2>

    <?php if (!$orders): ?>
        <p class="empty">У вас пока нет заказов.</p>
        <a href="index.php" class="main-button">Перейти в магазин</a>
    <?php else: ?>
        <?php foreach ($orders as $order): ?>
            <div class="order-card">
                <div>
                    <strong>Заказ №<?= (int)$order['id'] ?></strong>
                    <p><?= e($order['created_at']) ?></p>
                    <p><?= e($order['address']) ?></p>
                </div>
                <div>
                    <strong><?= number_format($order['total'], 0, '.', ' ') ?> ₸</strong>
                    <p class="success"><?= e($order['status']) ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</section>
</body>
</html>