
<?php
require 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (
        $name === '' ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($password) < 8
    ) {
        $error = 'Проверьте введённые данные. Пароль — минимум 8 символов.';
    } else {
        $stmt = $pdo->prepare(
            "SELECT id FROM users WHERE email = ?"
        );
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $error = 'Этот email уже зарегистрирован!';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                "INSERT INTO users (name, email, password, role)
                 VALUES (?, ?, ?, 'user')"
            );

            $stmt->execute([$name, $email, $hash]);

            header('Location: login.php?registered=1');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Регистрация — NEON</title>
<link rel="stylesheet" href="assets/style.css">
<style>
.auth {
    width: min(430px, 92%);
    margin: 75px auto;
    background: #121516;
    padding: 38px;
    border: 1px solid #29302b;
    border-radius: 16px;
}
.auth input {
    width: 100%;
    padding: 16px;
    margin: 10px 0 20px;
    background: #090b0c;
    border: 1px solid #343b36;
    color: white;
    border-radius: 8px;
}
.auth label { color: #aaa; font-size: 13px; }
.auth button { width: 100%; border: 0; cursor: pointer; }
.error { color: #ff7777; margin: 15px 0; }
</style>
</head>
<body>
<div class="auth">
    <a href="index.php" class="logo">NEON<span>.</span></a>
    <h2 style="margin:25px 0">Создать аккаунт</h2>

    <?php if ($error): ?>
        <p class="error"><?= e($error) ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Ваше имя</label>
        <input type="text" name="name" required
               maxlength="100" placeholder="Александр">

        <label>Email</label>
        <input type="email" name="email" required
               maxlength="150" placeholder="example@mail.com">

        <label>Пароль</label>
        <input type="password" name="password"
               minlength="8" required placeholder="Минимум 8 символов">

        <button class="main-button">Зарегистрироваться</button>
    </form>

    <p style="color:#aaa;margin-top:25px">
        Уже есть аккаунт?
        <a href="login.php" style="color:#c6ff45">Войти</a>
    </p>
</div>
</body>
</html>
