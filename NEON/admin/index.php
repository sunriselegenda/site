
<?php
require '../config.php';
requireAdmin();

$productsCount = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$usersCount = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$ordersCount = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();

$revenue = $pdo->query(
    "SELECT COALESCE(SUM(total),0) FROM orders WHERE status != 'Отменён'"
)->fetchColumn();

$orders = $pdo->query(
    "SELECT * FROM orders ORDER BY id DESC LIMIT 8"
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Админ-панель — NEON</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<header class="header">
    <a href="../index.php" class="logo">NEON<span>.</span></a>
    <span class="tag">ADMIN PANEL</span>
    <a href="../logout.php" class="cart-button">Выйти</a>
</header>

<section class="catalog">
    <span class="tag">УПРАВЛЕНИЕ МАГАЗИНОМ</span>
    <h2>Панель <span>администратора.</span></h2>

    <div class="admin-stats">
        <div class="stat-card">
            <small>ТОВАРЫ</small>
            <strong><?= $productsCount ?></strong>
        </div>
        <div class="stat-card">
            <small>ПОКУПАТЕЛИ</small>
            <strong><?= $usersCount ?></strong>
        </div>
        <div class="stat-card">
            <small>ЗАКАЗЫ</small>
            <strong><?= $ordersCount ?></strong>
        </div>
        <div class="stat-card">
            <small>СУММА ЗАКАЗОВ</small>
            <strong><?= number_format($revenue, 0, '.', ' ') ?> ₸</strong>
        </div>
    </div>

    <div class="admin-links">
        <a href="products.php">📦 Управление товарами →</a>
        <a href="orders.php">🛒 Управление заказами →</a>
        <a href="users.php">👥 Пользователи →</a>
        <a href="reviews.php">⭐ Управление отзывами →</a>
    </div>

    <h2 class="subheading">Последние заказы</h2>

    <?php foreach ($orders as $order): ?>
        <div class="order-card">
            <div>
                <strong>Заказ №<?= (int)$order['id'] ?></strong>
                <p><?= e($order['customer_name']) ?></p>
                <p><?= e($order['created_at']) ?></p>
            </div>
            <div>
                <strong><?= number_format($order['total'], 0, '.', ' ') ?> ₸</strong>
                <p><?= e($order['status']) ?></p>
            </div>
        </div>
    <?php endforeach; ?>
</section>
</body>
</html>
