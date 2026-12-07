<?php
require 'config.php';

if (isLoggedIn()) {
    header('Location: ' . (isAdmin() ? 'admin/index.php' : 'account.php'));
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare(
        "SELECT * FROM users WHERE email = ?"
    );
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['role'] = $user['role'];

        header('Location: ' . (
            $user['role'] === 'admin'
            ? 'admin/index.php'
            : 'account.php'
        ));
        exit;
    }

    $error = 'Неверный email или пароль.';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Вход — NEON</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="auth">
    <a href="index.php" class="logo">NEON<span>.</span></a>
    <h2>С возвращением!</h2>

    <?php if (isset($_GET['registered'])): ?>
        <p class="success">Регистрация прошла успешно!</p>
    <?php endif; ?>

    <?php if ($error): ?>
        <p class="error"><?= e($error) ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Пароль</label>
        <input type="password" name="password" required>

        <button class="main-button" type="submit">Войти</button>
    </form>

    <p class="auth-link">
        Нет аккаунта? <a href="register.php">Регистрация</a>
    </p>
</div>
</body>
</html>