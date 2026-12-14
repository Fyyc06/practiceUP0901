<?php
session_start();
require_once 'db.php';

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Заполните все поля.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header('Location: index.php');
            exit;
        } else {
            $error = "Неверный Email или пароль.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход - Comp Zone</title>
    <link rel="stylesheet" href="style/style.css">
    <style>
        .auth-container { max-width: 400px; margin: 50px auto; background: #fff; padding: 30px; border-radius: 10px; color: #333; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        .btn-submit { width: 100%; padding: 12px; background: #3b6da8; color: #fff; border: none; border-radius: 5px; cursor: pointer; }
        .error { color: red; margin-bottom: 10px; }
    </style>
</head>
<body>
    <header class="header">
        <div class="logo"><a href="index.php"><img src="img/cz-site-logo-svg.svg" alt="logo" height="64px"></a></div>
        <div class="container header-container">
            <nav class="nav"><a href="catalog.php">Каталог</a></nav>
        </div>
    </header>

    <div class="container">
        <div class="auth-container">
            <h2 style="text-align:center; color:#3b6da8; margin-bottom: 20px;">Вход</h2>
            <?php if ($error): ?><p class="error"><?= $error ?></p><?php endif; ?>
            <form method="POST">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Пароль</label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit" class="btn-submit">Войти</button>
            </form>
            <p style="text-align:center; margin-top:15px; font-size:14px;">
                Нет аккаунта? <a href="register.php" style="color:#3b6da8;">Зарегистрироваться</a>
            </p>
        </div>
    </div>
</body>
</html>