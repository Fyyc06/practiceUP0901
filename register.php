<?php
session_start();
require_once 'db.php';

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($username)) $errors[] = "Введите имя пользователя.";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Введите корректный Email.";
    if (empty($password)) $errors[] = "Введите пароль.";
    if ($password !== $confirm_password) $errors[] = "Пароли не совпадают.";

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
        $stmt->execute([$email, $username]);
        if ($stmt->fetch()) {
            $errors[] = "Пользователь с таким Email или именем уже существует.";
        }
    }

    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        if ($stmt->execute([$username, $email, $hashed_password])) {
            $success = true;
        } else {
            $errors[] = "Ошибка при регистрации. Попробуйте позже.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация - Comp Zone</title>
    <link rel="stylesheet" href="style/style.css">
    <style>
        .auth-container { max-width: 400px; margin: 50px auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.2); color: #333; }
        .auth-container h2 { text-align: center; color: #3b6da8; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; font-size: 14px; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        .btn-submit { width: 100%; padding: 12px; background: #3b6da8; color: #fff; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; margin-top: 10px; }
        .btn-submit:hover { background: #2c5586; }
        .error-list { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 15px; font-size: 14px; }
        .success-message { background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center; }
        .auth-link { text-align: center; margin-top: 15px; font-size: 14px; }
        .auth-link a { color: #3b6da8; text-decoration: none; }
    </style>
</head>
<body>

    <header class="header">
        <div class="logo">
            <a href="index.php"><img src="img/cz-site-logo-svg.svg" alt="logo" height="64px"></a>
        </div>
        <div class="container header-container">
            <nav class="nav">
                <a href="catalog.php">Каталог</a>
                <a href="#">О нас</a>
                <a href="#">Доставка</a>
            </nav>
        </div>
    </header>

    <div class="container">
        <div class="auth-container">
            <h2>Регистрация</h2>

            <?php if ($success): ?>
                <div class="success-message">
                    Вы успешно зарегистрированы! <a href="login.php">Войти</a>
                </div>
            <?php else: ?>
                <?php if (!empty($errors)): ?>
                    <div class="error-list">
                        <?php foreach ($errors as $error): ?>
                            <p><?= htmlspecialchars($error) ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="form-group">
                        <label>Имя пользователя</label>
                        <input type="text" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Пароль</label>
                        <input type="password" name="password" required>
                    </div>
                    <div class="form-group">
                        <label>Подтвердите пароль</label>
                        <input type="password" name="confirm_password" required>
                    </div>
                    <button type="submit" class="btn-submit">Зарегистрироваться</button>
                </form>

                <div class="auth-link">
                    Уже есть аккаунт? <a href="login.php">Войти</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>