<?php
require_once 'db.php';

$stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC LIMIT 4");
$bestsellers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comp Zone - Магазин компьютерной техники</title>
    <link rel="stylesheet" href="style/style.css">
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

    <section class="hero container">
        <div class="hero-content">
            <h1>СКИДКИ<br>ДО 25%</h1>
            <a href="catalog.php" class="btn">В Каталог →</a>
        </div>
        <div class="hero-image">
            <!-- Место для баннера -->
        </div>
    </section>

    <section class="categories container">
        <h2>Категории</h2>
        <div class="category-grid">
            <a href="catalog.php" class="category-card">
                <div class="cat-icon"><img src="img/pc.png" alt="" height="126px"></div>
                <span>Компьютеры</span>
            </a>
            <a href="catalog.php" class="category-card">
                <div class="cat-icon"><img src="img/laptop.png" alt="" height="126px"></div>
                <span>Ноутбуки</span>
            </a>
            <a href="catalog.php" class="category-card">
                <div class="cat-icon"><img src="img/monitor.png" alt="" height="126px"></div>
                <span>Мониторы</span>
            </a>
            <a href="catalog.php" class="category-card">
                <div class="cat-icon"><img src="img/mouse.png" alt="" height="126px"></div>
                <span>Периферия</span>
            </a>
        </div>
    </section>

    <section class="bestsellers container">
        <h2>Хиты продаж</h2>
        <div class="product-grid">
            <?php if (count($bestsellers) > 0): ?>
                <?php foreach ($bestsellers as $product): ?>
                    <div class="product-card">
                        <div class="product-image">
                            <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                        </div>
                        <div class="product-info">
                            <p class="product-name"><?= htmlspecialchars($product['name']) ?></p>
                            <p class="product-price"><?= number_format($product['price'], 0, '', ' ') ?> <span class="rubel">₽</span></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="color: white; grid-column: 1 / -1;">Товары пока не добавлены.</p>
            <?php endif; ?>
        </div>
        <div class="btn-center">
            <a href="catalog.php" class="btn">В Каталог →</a>
        </div>
    </section>

    <section class="features container">
        <h2>Преимущества:</h2>
        <div class="feature-list">
            <div class="feature-item">
                <div class="feature-icon">🛡️</div>
                <div class="feature-text">
                    <h3>Гарантия качества</h3>
                    <p>Гарантия на всю технику, купленную в нашем магазине, сроком до 2 лет</p>
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon">🚚</div>
                <div class="feature-text">
                    <h3>Быстрая доставка</h3>
                    <p>Подбор при оформлении доставки, доставим до двери</p>
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon">🔧</div>
                <div class="feature-text">
                    <h3>Сборка под ключ</h3>
                    <p>Соберем системный блок под ваши нужды, от игрового монстра до офисного работяги</p>
                </div>
            </div>
        </div>
    </section>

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