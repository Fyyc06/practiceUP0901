<?php
require_once 'db.php';

// Получаем ID из URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header('Location: catalog.php');
    exit;
}

// Достаем товар из БД
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    header('Location: catalog.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($product['name']) ?> - Comp Zone</title>
    <link rel="stylesheet" href="style/style.css">
    <link rel="stylesheet" href="style/product.css">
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
            <div class="search-bar">
                <input type="text" placeholder="🔍 RTX 5090">
            </div>
        </div>
        <div class="header-icons">
            <a href="register.php" class="icon"><img src="img/profile.svg" alt="" height="44"></a>
            <a href="#" class="icon"><img src="img/whishlist.svg" alt="" height="44"></a>
        </div>
    </header>

    <main class="container">
        <a href="catalog.php" class="back-link">← Вернуться в каталог</a>
        
        <div class="product-page">
            <div class="product-page-img">
                <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
            </div>

            <div class="product-page-info">
                <h1 class="product-page-title"><?= htmlspecialchars($product['name']) ?></h1>
                <div class="product-page-price"><?= number_format($product['price'], 0, '', ' ') ?> ₽</div>
                
                <div class="product-page-desc">
                    <p>Отличный выбор для игр и работы. Данная модель сочетает в себе производительность и надежность.</p>
                </div>

                <div class="product-specs">
                    <h3>Характеристики</h3>
                    <div class="spec-row">
                        <span class="spec-name">Категория</span>
                        <span class="spec-value"><?= htmlspecialchars($product['category']) ?></span>
                    </div>
                    <div class="spec-row">
                        <span class="spec-name">Процессор</span>
                        <span class="spec-value"><?= htmlspecialchars($product['cpu']) ?></span>
                    </div>
                    <div class="spec-row">
                        <span class="spec-name">Видеокарта</span>
                        <span class="spec-value"><?= htmlspecialchars($product['gpu']) ?></span>
                    </div>
                    <div class="spec-row">
                        <span class="spec-name">ОЗУ</span>
                        <span class="spec-value"><?= htmlspecialchars($product['ram']) ?> ГБ</span>
                    </div>
                    <div class="spec-row">
                        <span class="spec-name">Накопитель</span>
                        <span class="spec-value"><?= htmlspecialchars($product['storage_type']) ?> <?= htmlspecialchars($product['storage_size']) ?> ГБ</span>
                    </div>
                    <div class="spec-row">
                        <span class="spec-name">Наличие</span>
                        <span class="spec-value"><?= $product['in_stock'] ? 'В наличии' : 'Под заказ' ?></span>
                    </div>
                </div>

                <button class="btn-buy">Добавить в корзину</button>
            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="container footer-container">
            <div class="footer-col logo-col">
                <div class="logo">
                    <div class="logo-icon">Z</div>
                    <div class="logo-text">Comp<br>Zone</div>
                </div>
                <p>Магазин компьютерной техники и комплектующих</p>
                <p>Контакты:<br>8 900 999 99 99</p>
                <div class="socials">
                    <a href="#">VK</a>
                    <a href="#">YT</a>
                    <a href="#">TG</a>
                </div>
            </div>
            <div class="footer-col">
                <h4>Каталог</h4>
                <a href="catalog.php">Каталог</a>
                <a href="#">О нас</a>
                <a href="#">Доставка</a>
            </div>
            <div class="footer-col">
                <h4>Гарантия</h4>
                <a href="#">Конструктор</a>
                <a href="#">Категории</a>
            </div>
            <div class="footer-col">
                <h4>Юр.Лицам</h4>
                <a href="#">Тех.поддержка</a>
                <a href="#">Правила продажи</a>
            </div>
            <div class="footer-col">
                <h4>Как оформить заказ</h4>
                <a href="#">Способы оплаты</a>
                <a href="#">Статус заказа</a>
            </div>
        </div>
        <div class="footer-bottom">
            <p>©2026 Компания CompZone. Все права защищены</p>
        </div>
    </footer>

</body>
</html>