<?php
require '../config.php';
requireAdmin();

$allowed = ['Новый', 'В обработке', 'Отправлен', 'Завершён', 'Отменён'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $id = (int)($_POST['id'] ?? 0);
    $status = $_POST['status'] ?? '';

    if (in_array($status, $allowed, true)) {
        $stmt = $pdo->prepare(
            "UPDATE orders SET status=? WHERE id=?"
        );
        $stmt->execute([$status, $id]);
    }

    header('Location: orders.php');
    exit;
}

$orders = $pdo->query(
    "SELECT * FROM orders ORDER BY id DESC"
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Заказы — NEON ADMIN</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<header class="header">
    <a href="index.php" class="logo">NEON<span>.</span></a>
    <a href="index.php" class="cart-button">Назад в панель</a>
</header>

<section class="catalog">
    <h2>Управление <span>заказами.</span></h2>

    <?php foreach ($orders as $order): ?>
        <div class="order-card">
            <div>
                <strong>Заказ №<?= (int)$order['id'] ?></strong>
                <p><?= e($order['customer_name']) ?></p>
                <p><?= e($order['phone']) ?></p>
                <p><?= e($order['address']) ?></p>
                <strong><?= number_format($order['total'], 0, '.', ' ') ?> ₸</strong>
            </div>

            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <input type="hidden" name="id" value="<?= (int)$order['id'] ?>">

                <label>Статус заказа</label>
                <select name="status">
                    <?php foreach ($allowed as $status): ?>
                        <option value="<?= e($status) ?>"
                            <?= $order['status'] === $status ? 'selected' : '' ?>>
                            <?= e($status) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <button class="main-button">Обновить</button>
            </form>
        </div>
    <?php endforeach; ?>
</section>
</body>
</html>