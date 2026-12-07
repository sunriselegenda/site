<?php
require 'config.php';
requireLogin();

$cart = $_SESSION['cart'] ?? [];
$error = '';

if (!$cart) {
    header('Location: cart.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if ($name === '' || $phone === '' || $address === '') {
        $error = 'Заполните все поля.';
    } else {
        try {
            $pdo->beginTransaction();

            $ids = array_keys($cart);
            $marks = implode(',', array_fill(0, count($ids), '?'));

            $stmt = $pdo->prepare(
                "SELECT * FROM products WHERE id IN ($marks) FOR UPDATE"
            );
            $stmt->execute($ids);
            $products = $stmt->fetchAll();

            if (count($products) !== count($cart)) {
                throw new Exception('Некоторые товары больше недоступны.');
            }

            $total = 0;

            foreach ($products as $product) {
                $quantity = (int)$cart[$product['id']];

                if ($quantity < 1 || $quantity > 99) {
                    throw new Exception('Некорректное количество товара.');
                }

                $total += $product['price'] * $quantity;
            }

            $stmt = $pdo->prepare(
                "INSERT INTO orders
                 (user_id, customer_name, phone, address, total)
                 VALUES (?, ?, ?, ?, ?)"
            );

            $stmt->execute([
                $_SESSION['user_id'],
                $name,
                $phone,
                $address,
                $total
            ]);

            $orderId = $pdo->lastInsertId();

            $itemStmt = $pdo->prepare(
                "INSERT INTO order_items
                 (order_id, product_id, product_name, price, quantity)
                 VALUES (?, ?, ?, ?, ?)"
            );

            foreach ($products as $product) {
                $itemStmt->execute([
                    $orderId,
                    $product['id'],
                    $product['name'],
                    $product['price'],
                    $cart[$product['id']]
                ]);
            }

            $pdo->commit();

            unset($_SESSION['cart']);

            header('Location: account.php?ordered=1');
            exit;

        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log($e->getMessage());
            $error = 'Не удалось оформить заказ. Попробуйте ещё раз.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Оформление заказа — NEON</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="header">
    <a href="index.php" class="logo">NEON<span>.</span></a>
    <a href="cart.php" class="cart-button">← Корзина</a>
</header>

<div class="auth">
    <span class="tag">ПОСЛЕДНИЙ ШАГ</span>
    <h2>Оформление заказа</h2>

    <?php if ($error): ?>
        <p class="error"><?= e($error) ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

        <label>Ваше имя</label>
        <input name="name" required value="<?= e($_SESSION['user_name']) ?>">

        <label>Телефон</label>
        <input name="phone" type="tel" required placeholder="+7 700 000 00 00">

        <label>Адрес доставки</label>
        <textarea name="address" required placeholder="Город, улица, дом"></textarea>

        <button class="main-button">Подтвердить заказ</button>
    </form>
</div>
</body>
</html>