<?php
require 'config.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    exit('Товар не найден');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireLogin();
    verifyCsrf();

    $rating = (int)($_POST['rating'] ?? 0);
    $comment = trim($_POST['comment'] ?? '');

    if ($rating < 1 || $rating > 5) {
        $error = 'Выберите оценку от 1 до 5.';
    } elseif ($comment === '' || mb_strlen($comment) > 2000) {
        $error = 'Напишите отзыв до 2000 символов.';
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO reviews (product_id, user_id, rating, comment)
            VALUES (?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
            rating = VALUES(rating),
            comment = VALUES(comment),
            created_at = CURRENT_TIMESTAMP
        ");

        $stmt->execute([
            $id,
            $_SESSION['user_id'],
            $rating,
            $comment
        ]);

        header("Location: reviews.php?id=$id&success=1");
        exit;
    }
}

$stmt = $pdo->prepare("
    SELECT r.*, u.name
    FROM reviews r
    JOIN users u ON u.id = r.user_id
    WHERE r.product_id = ?
    ORDER BY r.created_at DESC
");
$stmt->execute([$id]);
$reviews = $stmt->fetchAll();

$stmt = $pdo->prepare("
    SELECT AVG(rating) AS average, COUNT(*) AS total
    FROM reviews WHERE product_id = ?
");
$stmt->execute([$id]);
$stats = $stmt->fetch();

$average = $stats['average']
    ? number_format($stats['average'], 1)
    : '0.0';
?>

<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Отзывы — NEON MARKET</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header class="header">
    <a href="index.php" class="logo">NEON<span>.</span></a>
    <a href="index.php" class="cart-button">← Магазин</a>
</header>

<section class="catalog">

    <span class="tag">ОТЗЫВЫ ПОКУПАТЕЛЕЙ</span>

    <h2>Отзывы о <span><?= e($product['name']) ?></span></h2>

    <div class="review-summary">
        <strong><?= $average ?> / 5</strong>

        <span class="stars">
            <?= str_repeat('★', (int)round((float)$average)) ?>
            <?= str_repeat('☆', 5 - (int)round((float)$average)) ?>
        </span>

        <p><?= (int)$stats['total'] ?> отзывов</p>
    </div>

    <div class="review-form">

        <h3>Оставить отзыв</h3>

        <?php if (isset($_GET['success'])): ?>
            <p class="success">Отзыв успешно сохранён!</p>
        <?php endif; ?>

        <?php if ($error): ?>
            <p class="error"><?= e($error) ?></p>
        <?php endif; ?>

        <?php if (!isLoggedIn()): ?>

            <p>Войдите, чтобы оставить отзыв.</p>
            <a href="login.php" class="main-button">Войти</a>

        <?php else: ?>

            <form method="POST">

                <input type="hidden" name="csrf_token"
                       value="<?= e(csrfToken()) ?>">

                <label>Ваша оценка</label>

                <select name="rating" required>
                    <option value="">Выберите оценку</option>
                    <option value="5">★★★★★ — Отлично</option>
                    <option value="4">★★★★☆ — Хорошо</option>
                    <option value="3">★★★☆☆ — Нормально</option>
                    <option value="2">★★☆☆☆ — Плохо</option>
                    <option value="1">★☆☆☆☆ — Ужасно</option>
                </select>

                <label>Ваш отзыв</label>

                <textarea name="comment"
                          maxlength="2000"
                          required
                          placeholder="Расскажите о товаре..."></textarea>

                <button class="main-button">
                    Опубликовать отзыв
                </button>

            </form>

        <?php endif; ?>

    </div>

    <h2 class="subheading">Мнения покупателей</h2>

    <?php if (!$reviews): ?>
        <p>Пока отзывов нет. Будьте первым!</p>
    <?php endif; ?>

    <?php foreach ($reviews as $review): ?>

        <div class="review-card">

            <div class="review-top">
                <strong><?= e($review['name']) ?></strong>

                <span class="stars">
                    <?= str_repeat('★', (int)$review['rating']) ?>
                    <?= str_repeat('☆', 5 - (int)$review['rating']) ?>
                </span>
            </div>

            <p class="review-date">
                <?= e($review['created_at']) ?>
            </p>

            <p class="review-comment">
                <?= nl2br(e($review['comment'])) ?>
            </p>

        </div>

    <?php endforeach; ?>

</section>

</body>
</html>