
<?php
require '../config.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $id = (int)($_POST['id'] ?? 0);

    $stmt = $pdo->prepare("DELETE FROM reviews WHERE id = ?");
    $stmt->execute([$id]);

    header('Location: reviews.php');
    exit;
}

$reviews = $pdo->query("
    SELECT r.*, u.name, p.name AS product_name
    FROM reviews r
    JOIN users u ON u.id = r.user_id
    JOIN products p ON p.id = r.product_id
    ORDER BY r.created_at DESC
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Отзывы — NEON ADMIN</title>
<link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<header class="header">
    <a href="index.php" class="logo">NEON<span>.</span></a>
    <a href="index.php" class="cart-button">Назад</a>
</header>

<section class="catalog">

    <span class="tag">ПАНЕЛЬ АДМИНИСТРАТОРА</span>
    <h2>Управление <span>отзывами.</span></h2>

    <?php if (!$reviews): ?>
        <p>Пока отзывов нет.</p>
    <?php endif; ?>

    <?php foreach ($reviews as $review): ?>

        <div class="review-card">

            <strong><?= e($review['product_name']) ?></strong>

            <div class="review-top">
                <span><?= e($review['name']) ?></span>

                <span class="stars">
                    <?= str_repeat('★', (int)$review['rating']) ?>
                </span>
            </div>

            <p class="review-comment">
                <?= nl2br(e($review['comment'])) ?>
            </p>

            <form method="POST"
                  onsubmit="return confirm('Удалить отзыв?')">

                <input type="hidden" name="csrf_token"
                       value="<?= e(csrfToken()) ?>">

                <input type="hidden" name="id"
                       value="<?= (int)$review['id'] ?>">

                <button class="remove-button">
                    Удалить отзыв
                </button>

            </form>

        </div>

    <?php endforeach; ?>

</section>

</body>
</html>
