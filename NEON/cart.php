<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    if (isset($_POST['product_id'])) {
        $id = (int)$_POST['product_id'];

        $stmt = $pdo->prepare("SELECT id FROM products WHERE id = ?");
        $stmt->execute([$id]);

        if ($stmt->fetch()) {
            $_SESSION['cart'][$id] = min(
                99,
                ($_SESSION['cart'][$id] ?? 0) + 1
            );
        }
    }

    if (isset($_POST['update_id'], $_POST['quantity'])) {
        $id = (int)$_POST['update_id'];
        $quantity = max(0, min(99, (int)$_POST['quantity']));

        if ($quantity === 0) {
            unset($_SESSION['cart'][$id]);
        } else {
            $_SESSION['cart'][$id] = $quantity;
        }
    }

    if (isset($_POST['remove_id'])) {
        unset($_SESSION['cart'][(int)$_POST['remove_id']]);
    }

    header('Location: cart.php');
    exit;
}

$cart = $_SESSION['cart'] ?? [];
$products = [];

if ($cart) {
    $ids = array_keys($cart);
    $marks = implode(',', array_fill(0, count($ids), '?'));

    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($marks)");
    $stmt->execute($ids);
    $products = $stmt->fetchAll();
}

$total = 0;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Корзина — NEON</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="header">
    <a href="index.php" class="logo">NEON<span>.</span></a>
    <a href="index.php" class="cart-button">Продолжить покупки</a>
</header>

<section class="catalog">
    <span class="tag">ВАШИ ПОКУПКИ</span>
    <h2>Моя корзина<span>.</span></h2>

    <?php if (!$products): ?>
        <p class="empty">Корзина пока пуста.</p>
        <a href="index.php" class="main-button">В магазин</a>
    <?php else: ?>

        <?php foreach ($products as $product):
            $quantity = (int)($cart[$product['id']] ?? 0);
            $subtotal = $product['price'] * $quantity;
            $total += $subtotal;
        ?>
        <div class="cart-item">
            <img src="<?= e($product['image']) ?>" alt="">
            <div class="cart-details">
                <h3><?= e($product['name']) ?></h3>
                <strong><?= number_format($subtotal, 0, '.', ' ') ?> ₸</strong>

                <form method="POST" class="quantity-form">
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                    <input type="hidden" name="update_id" value="<?= (int)$product['id'] ?>">
                    <input type="number" name="quantity" min="0" max="99" value="<?= $quantity ?>">
                    <button class="add-button">✓</button>
                </form>

                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                    <input type="hidden" name="remove_id" value="<?= (int)$product['id'] ?>">
                    <button class="remove-button">Удалить</button>
                </form>
            </div>
        </div>
        <?php endforeach; ?>

        <div class="cart-total">
            <h2>Итого: <?= number_format($total, 0, '.', ' ') ?> ₸</h2>
            <a href="checkout.php" class="main-button">Оформить заказ →</a>
        </div>
    <?php endif; ?>
</section>
</body>
</html>