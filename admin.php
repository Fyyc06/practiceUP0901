<?php
session_start();
require_once 'db.php';

// Включаем вывод ошибок для отладки
ini_set('display_errors', 1);
error_reporting(E_ALL);

// --- БЛОК АВТОСОЗДАНИЯ АДМИНА ---
$checkAdmins = $pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn();
if ($checkAdmins == 0) {
    $defaultPass = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
    $stmt->execute(['admin', $defaultPass]);
}
// ---------------------------------

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}

if (!isset($_SESSION['admin_logged_in'])) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
        $username = trim($_POST['username']);
        $password = $_POST['password'];
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
        $stmt->execute([$username]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $admin['username'];
            header('Location: admin.php');
            exit;
        } else {
            $error = "Неверный логин или пароль!";
        }
    }
    ?>
    <!DOCTYPE html>
    <html lang="ru">
    <head>
        <meta charset="UTF-8">
        <title>Вход в админку</title>
        <style>
            body { font-family: sans-serif; background: #3b6da8; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
            .login-box { background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.3); text-align: center; }
            input { display: block; width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
            button { background: #3b6da8; color: #fff; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; width: 100%; font-size: 16px; }
            .error { color: red; margin-bottom: 10px; }
        </style>
    </head>
    <body>
        <div class="login-box">
            <h2>Вход в админ-панель</h2>
            <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
            <form method="POST">
                <input type="text" name="username" placeholder="Логин (admin)" required>
                <input type="password" name="password" placeholder="Пароль (admin123)" required>
                <button type="submit" name="login">Войти</button>
            </form>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// --- ДОБАВЛЕНИЕ ТОВАРА С ЗАГРУЗКОЙ КАРТИНКИ ---
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $price = (int)$_POST['price'];
    $category = $_POST['category'];
    $in_stock = isset($_POST['in_stock']) ? 1 : 0;
    $ram = (int)$_POST['ram'];
    $gpu = $_POST['gpu'];
    $form_factor = $_POST['form_factor'];
    $cpu = $_POST['cpu'];
    $storage_type = $_POST['storage_type'];
    $storage_size = (int)$_POST['storage_size'];

    // --- ОТЛАДКА ЗАГРУЗКИ КАРТИНКИ ---
    $image_path = 'img/pc.png'; // По умолчанию
    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        
        // Проверяем код ошибки загрузки
        if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            $message = "Ошибка загрузки. Код ошибки: " . $_FILES['image']['error'];
        } else {
            $uploadDir = 'img/';
            
            // Проверяем, существует ли папка
            if (!is_dir($uploadDir)) {
                $message = "ОШИБКА: Папка '$uploadDir' не существует! Создайте её в корне проекта.";
            } else {
                $fileName = time() . '_' . basename($_FILES['image']['name']);
                $uploadFile = $uploadDir . $fileName;
                
                // Проверяем тип файла
                $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                $fileType = mime_content_type($_FILES['image']['tmp_name']);

                if (in_array($fileType, $allowedTypes)) {
                    if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadFile)) {
                        $image_path = $uploadFile;
                    } else {
                        $message = "ОШИБКА: Не удалось сохранить файл. Проверьте права на папку 'img' (нужно 777).";
                    }
                } else {
                    $message = "ОШИБКА: Недопустимый формат. Загружено: " . $fileType;
                }
            }
        }
    }

    // Если ошибок нет - сохраняем в БД
    if (empty($message)) {
        $stmt = $pdo->prepare("INSERT INTO products (name, price, category, in_stock, image, ram, gpu, form_factor, cpu, storage_type, storage_size) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$name, $price, $category, $in_stock, $image_path, $ram, $gpu, $form_factor, $cpu, $storage_type, $storage_size])) {
            $message = "Товар успешно добавлен!";
        } else {
            $message = "Ошибка БД при добавлении товара.";
        }
    }
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: admin.php');
    exit;
}

$products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Админ-панель - Comp Zone</title>
    <style>
        body { font-family: sans-serif; background: #f4f4f4; margin: 0; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h1 { color: #3b6da8; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .logout { color: red; text-decoration: none; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; border-bottom: 1px solid #ddd; text-align: left; vertical-align: middle; }
        th { background: #3b6da8; color: #fff; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; font-size: 14px; }
        .form-group input, .form-group select { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        .btn { padding: 10px 15px; background: #3b6da8; color: #fff; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-danger { background: #e74c3c; }
        .btn:hover { opacity: 0.9; }
        .add-form { background: #f9f9f9; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #ddd; }
        .img-preview { max-width: 50px; max-height: 50px; border-radius: 5px; }
        .message { padding: 10px; margin-bottom: 15px; border-radius: 5px; background: #d4edda; color: #155724; }
        .message-error { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <div class="container">
        <div class="top-bar">
            <h1>Управление товарами</h1>
            <div>
                <span style="margin-right: 15px; color: #555;">Вы вошли как: <strong><?= htmlspecialchars($_SESSION['admin_username']) ?></strong></span>
                <a href="?logout=1" class="logout">Выйти</a>
            </div>
        </div>

        <?php if ($message): ?>
            <div class="message <?= strpos($message, 'ОШИБКА') !== false ? 'message-error' : '' ?>">
                <?= $message ?>
            </div>
        <?php endif; ?>

        <div class="add-form">
            <h3>Добавить новый товар</h3>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Название</label>
                        <input type="text" name="name" required>
                    </div>
                    <div class="form-group">
                        <label>Цена (₽)</label>
                        <input type="number" name="price" required>
                    </div>
                    <div class="form-group">
                        <label>Категория</label>
                        <select name="category">
                            <option value="Компьютеры">Компьютеры</option>
                            <option value="Ноутбуки">Ноутбуки</option>
                            <option value="Мониторы">Мониторы</option>
                            <option value="Периферия">Периферия</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Картинка (JPG, PNG)</label>
                        <input type="file" name="image" accept="image/*">
                    </div>
                    <div class="form-group">
                        <label>ОЗУ (ГБ)</label>
                        <input type="number" name="ram" value="16">
                    </div>
                    <div class="form-group">
                        <label>Видеокарта</label>
                        <select name="gpu">
                            <option value="Нет">Нет</option>
                            <option value="RTX 5090">GeForce RTX 5090</option>
                            <option value="RTX 5080">GeForce RTX 5080</option>
                            <option value="RTX 5060">GeForce RTX 5060</option>
                            <option value="RTX 5070">GeForce RTX 5070</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Форм-фактор</label>
                        <select name="form_factor">
                            <option value="Full-Tower">Full-Tower</option>
                            <option value="Mid-Tower">Mid-Tower</option>
                            <option value="Mini-Tower">Mini-Tower</option>
                            <option value="SFF(компактный)">SFF(компактный)</option>
                            <option value="Slim">Slim</option>
                            <option value="Hеттоп">Hеттоп</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Процессор</label>
                        <select name="cpu">
                            <option value="Amd ryzen 5 5600">Amd ryzen 5 5600</option>
                            <option value="Intel core i5 11400f">Intel core i5 11400f</option>
                            <option value="Intel core i9 14900kf">Intel core i9 14900kf</option>
                            <option value="Amd ryzen 7 5800">Amd ryzen 7 5800</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Тип накопителя</label>
                        <select name="storage_type">
                            <option value="SSD">SSD</option>
                            <option value="HDD">HDD</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Объем накопителя (ГБ)</label>
                        <input type="number" name="storage_size" value="512">
                    </div>
                    <div class="form-group">
                        <label><input type="checkbox" name="in_stock" checked> В наличии</label>
                    </div>
                </div>
                <button type="submit" name="add_product" class="btn" style="margin-top: 15px;">Добавить товар</button>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Фото</th>
                    <th>Название</th>
                    <th>Цена</th>
                    <th>Категория</th>
                    <th>Наличие</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                <tr>
                    <td><?= $p['id'] ?></td>
                    <td><img src="<?= htmlspecialchars($p['image']) ?>" class="img-preview" alt=""></td>
                    <td><?= htmlspecialchars($p['name']) ?></td>
                    <td><?= number_format($p['price'], 0, '', ' ') ?> ₽</td>
                    <td><?= htmlspecialchars($p['category']) ?></td>
                    <td><?= $p['in_stock'] ? '✅ Да' : '❌ Нет' ?></td>
                    <td>
                        <a href="?delete=<?= $p['id'] ?>" class="btn btn-danger" onclick="return confirm('Удалить товар?')">Удалить</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>