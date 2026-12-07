<?php
require '../config.php';
requireAdmin();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $action = $_POST['action'] ?? '';

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);

        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);

        header('Location: products.php');
        exit;
    }

    if ($action === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $image = trim($_POST['image'] ?? '');
        $price = (float)($_POST['price'] ?? 0);

        if ($name === '' || $price <= 0 || $image === '') {
            $error = 'Заполните название, цену и ссылку на изображение.';
        } elseif (mb_strlen($image) > 500) {
            $error = 'Ссылка на изображение слишком длинная.';
        } elseif (!filter_var($image, FILTER_VALIDATE_URL) ||
                  !in_array(parse_url($image, PHP_URL_SCHEME), ['http','https'], true)) {
            $error = 'Введите правильную ссылку на изображение.';
        } else {
            if ($id > 0) {
                $stmt = $pdo->prepare(
                    "UPDATE products SET name=?, description=?,
                     price=?, category=?, image=? WHERE id=?"
                );
                $stmt->execute([
                    $name, $description, $price, $category, $image, $id
                ]);
            } else {
                $stmt = $pdo->prepare(
                    "INSERT INTO products
                     (name,description,price,category,image)
                     VALUES (?,?,?,?,?)"
                );
                $stmt->execute([
                    $name, $description, $price, $category, $image
                ]);
            }

            header('Location: products.php');
            exit;
        }
    }
}

$edit = null;

if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch();
}

$products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Товары — NEON ADMIN</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<header class="header">
    <a href="index.php" class="logo">NEON<span>.</span></a>
    <a href="index.php" class="cart-button">Назад в панель</a>
</header>

<section class="catalog">
    <h2>Управление <span>товарами.</span></h2>

    <?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>

    <div class="admin-form">
        <h3><?= $edit ? 'Редактировать товар' : 'Добавить товар' ?></h3>

        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">

            <label>Название</label>
            <input name="name" required value="<?= e($edit['name'] ?? '') ?>">

            <label>Описание</label>
            <textarea name="description"><?= e($edit['description'] ?? '') ?></textarea>

            <label>Цена в тенге</label>
            <input type="number" name="price" min="1" step="0.01" required value="<?= e($edit['price'] ?? '') ?>">

            <label>Категория</label>
            <input name="category" value="<?= e($edit['category'] ?? '') ?>">

            <label>Ссылка на изображение</label>
            <input name="image" type="url" required value="<?= e($edit['image'] ?? '') ?>">

            <button class="main-button">Сохранить товар</button>
        </form>
    </div>

    <h2 class="subheading">Все товары</h2>

    <?php foreach ($products as $product): ?>
        <div class="order-card">
            <div>
                <strong><?= e($product['name']) ?></strong>
                <p><?= number_format($product['price'], 0, '.', ' ') ?> ₸</p>
            </div>
            <div class="header-actions">
                <a href="?edit=<?= (int)$product['id'] ?>">Изменить</a>
                <form method="POST" onsubmit="return confirm('Удалить товар?')">
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= (int)$product['id'] ?>">
                    <button class="remove-button">Удалить</button>
                </form>
            </div>
        </div>
    <?php endforeach; ?>
</section>
</body>
</html>