<?php
require 'config.php';

$search = trim($_GET['search'] ?? '');

if ($search !== '') {
    $stmt = $pdo->prepare(
        "SELECT * FROM products
         WHERE name LIKE ? OR category LIKE ?
         ORDER BY id DESC"
    );
    $stmt->execute(["%$search%", "%$search%"]);
    $products = $stmt->fetchAll();
} else {
    $products = $pdo->query(
        "SELECT * FROM products ORDER BY id DESC"
    )->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>NEON MARKET — Магазин нового поколения</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header class="header">
    <a href="index.php" class="logo">NEON<span>.</span></a>

    <nav>
        <a href="#home">Главная</a>
        <a href="#catalog">Каталог</a>
        <a href="#about">О магазине</a>
    </nav>

    <div class="header-actions">
        <a href="cart.php" class="cart-button">
            🛒 <?= array_sum($_SESSION['cart'] ?? []) ?>
        </a>

        <?php if (isLoggedIn()): ?>
            <a class="cart-button"
               href="<?= isAdmin() ? 'admin/index.php' : 'account.php' ?>">
                <?= e($_SESSION['user_name']) ?>
            </a>
        <?php else: ?>
            <a href="login.php" class="cart-button">Войти</a>
        <?php endif; ?>
    </div>
</header>

<section class="hero" id="home">
    <div class="hero-content">
        <div class="tag">✦ МАГАЗИН НОВОГО ПОКОЛЕНИЯ</div>
        <h1>БУДУЩЕЕ<br>УЖЕ <span>ЗДЕСЬ.</span></h1>
        <p>Необычные гаджеты, стильные аксессуары и вещи, которые делают жизнь интереснее.</p>
        <a href="#catalog" class="main-button">Смотреть каталог ↗</a>

        <div class="hero-info">
            <div><strong>100%</strong><small>Стиль и качество</small></div>
            <div><strong>24/7</strong><small>Онлайн-магазин</small></div>
        </div>
    </div>

    <div class="hero-image">
        <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=1000"
             alt="Наушники">
        <div class="floating-card">
            <span>ХИТ ПРОДАЖ</span>
            <strong>CyberSound</strong>
            <small>Звук нового уровня</small>
        </div>
    </div>
</section>

<section class="catalog" id="catalog">
    

<div class="categories">

    <button type="button" class="category-card active" data-category="all">
        <span>🔥</span>
        <strong>Все товары</strong>
    </button>

    <button type="button" class="category-card" data-category="Игровая техника">
        <span>🎮</span>
        <strong>Игровая техника</strong>
    </button>

    <button type="button" class="category-card" data-category="Подсветка комнаты">
        <span>💡</span>
        <strong>RGB-подсветка</strong>
    </button>

    <button type="button" class="category-card" data-category="Аксессуары">
        <span>🖥️</span>
        <strong>Аксессуары</strong>
    </button>

    <button type="button" class="category-card" data-category="Приколюхи">
        <span>👾</span>
        <strong>Приколюхи</strong>
    </button>

</div>


    <div class="section-heading">
        <div>
            <span class="tag">НАША КОЛЛЕКЦИЯ</span>
            <h2>Выбирай <span>своё.</span></h2>
        </div>
        <p>Вещи, которые выделяют тебя из толпы.</p>
    </div>

    <form class="search-form" method="GET">
        <input type="search" name="search"
               placeholder="Найти товар..."
               value="<?= e($search) ?>">
        <button class="main-button">Найти</button>
    </form>

    <div class="products">
        <?php foreach ($products as $product): ?>
        <article class="product-card"
         data-category="<?= e($product['category']) ?>">
            <a href="product.php?id=<?= (int)$product['id'] ?>">
                <div class="product-image">
                    <img src="<?= e($product['image']) ?>"
                         alt="<?= e($product['name']) ?>">
                    <span class="product-label">NEON COLLECTION</span>
                </div>
            </a>

            <div class="product-info">
                <small><?= e($product['category']) ?></small>
                <h3><?= e($product['name']) ?></h3>
                <a href="reviews.php?id=<?= (int)$product['id'] ?>"
   class="reviews-link">
    ⭐ Смотреть отзывы
</a>

                <div class="product-bottom">
                    <strong><?= number_format($product['price'], 0, '.', ' ') ?> ₸</strong>
                    <form action="cart.php" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                        <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                        <button class="add-button">+</button>
                    </form>
                </div>
            </div>
        </article>
        <?php endforeach; ?>

        <?php if (!$products): ?>
            <p>Товары не найдены.</p>
        <?php endif; ?>
    </div>
</section>

<section class="about" id="about">
    <span class="tag">ПОЧЕМУ NEON?</span>
    <h2>Не просто покупки.<br><span>Новый стиль жизни.</span></h2>
    <p>Мы собираем интересные вещи в одном месте. Выбирай то, что вдохновляет именно тебя.</p>
</section>

<footer>
    <a href="index.php" class="logo">NEON<span>.</span></a>
    <p>© 2026 NEON MARKET. Все права защищены.</p>
</footer>

<script src="assets/script.js"></script>
</body>
</html>