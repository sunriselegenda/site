<?php
require 'config.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    http_response_code(404);
    exit('Товар не найден.');
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($product['name']) ?> — NEON</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="header">
    <a href="index.php" class="logo">NEON<span>.</span></a>
    <a href="cart.php" class="cart-button">🛒 Корзина</a>
</header>

<section class="catalog">
    <a href="index.php">← Вернуться в магазин</a>

    <div class="hero">
        <div class="hero-image">
            <img src="<?= e($product['image']) ?>" alt="<?= e($product['name']) ?>">
        </div>

        <div>
            <span class="tag"><?= e($product['category']) ?></span>
            <h2><?= e($product['name']) ?></h2>
            <p><?= e($product['description']) ?></p>
            <h2><?= number_format($product['price'], 0, '.', ' ') ?> ₸</h2>

            <form action="cart.php" method="POST">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <input type="hidden" name="product_id" value="<?= $id ?>">
                <button class="main-button">Добавить в корзину +</button>
            </form>
        </div>
    </div>
</section>
</body>
</html>