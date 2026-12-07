<?php
require '../config.php';
requireAdmin();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $id = (int)($_POST['id'] ?? 0);
    $role = $_POST['role'] ?? '';

    if ($id === (int)$_SESSION['user_id']) {
        $message = 'Нельзя изменить собственную роль.';
    } elseif (in_array($role, ['user', 'admin'], true)) {
        $stmt = $pdo->prepare(
            "UPDATE users SET role=? WHERE id=?"
        );
        $stmt->execute([$role, $id]);
        $message = 'Роль пользователя обновлена.';
    }
}

$users = $pdo->query(
    "SELECT id,name,email,role,created_at FROM users ORDER BY id DESC"
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Пользователи — NEON</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<header class="header">
    <a href="index.php" class="logo">NEON<span>.</span></a>
    <a href="index.php" class="cart-button">Назад в панель</a>
</header>

<section class="catalog">
    <h2>Наши <span>пользователи.</span></h2>

    <?php if ($message): ?>
        <p class="success"><?= e($message) ?></p>
    <?php endif; ?>

    <?php foreach ($users as $person): ?>
        <div class="order-card">
            <div>
                <strong><?= e($person['name']) ?></strong>
                <p><?= e($person['email']) ?></p>
                <small><?= e($person['created_at']) ?></small>
            </div>

            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <input type="hidden" name="id" value="<?= (int)$person['id'] ?>">

                <select name="role"
                    <?= (int)$person['id'] === (int)$_SESSION['user_id'] ? 'disabled' : '' ?>>
                    <option value="user" <?= $person['role'] === 'user' ? 'selected' : '' ?>>
                        Покупатель
                    </option>
                    <option value="admin" <?= $person['role'] === 'admin' ? 'selected' : '' ?>>
                        Администратор
                    </option>
                </select>

                <?php if ((int)$person['id'] !== (int)$_SESSION['user_id']): ?>
                    <button class="main-button">Сохранить</button>
                <?php endif; ?>
            </form>
        </div>
    <?php endforeach; ?>
</section>
</body>
</html>