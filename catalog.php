<?php
require_once 'db.php';

// --- СБОР ФИЛЬТРОВ ИЗ GET-ЗАПРОСА ---
$where = [];
$params = [];

if (isset($_GET['in_stock']) && $_GET['in_stock'] !== '') {
    $where[] = "in_stock = ?";
    $params[] = (int)$_GET['in_stock'];
}
if (!empty($_GET['price_from'])) {
    $where[] = "price >= ?";
    $params[] = (int)$_GET['price_from'];
}
if (!empty($_GET['price_to'])) {
    $where[] = "price <= ?";
    $params[] = (int)$_GET['price_to'];
}
if (!empty($_GET['ram_from'])) {
    $where[] = "ram >= ?";
    $params[] = (int)$_GET['ram_from'];
}
if (!empty($_GET['ram_to'])) {
    $where[] = "ram <= ?";
    $params[] = (int)$_GET['ram_to'];
}
if (!empty($_GET['gpu'])) {
    $where[] = "gpu = ?";
    $params[] = $_GET['gpu'];
}
if (!empty($_GET['form_factor'])) {
    $where[] = "form_factor = ?";
    $params[] = $_GET['form_factor'];
}
if (!empty($_GET['cpu'])) {
    $where[] = "cpu = ?";
    $params[] = $_GET['cpu'];
}
if (!empty($_GET['storage_type'])) {
    $where[] = "storage_type = ?";
    $params[] = $_GET['storage_type'];
}
if (!empty($_GET['storage_from'])) {
    $where[] = "storage_size >= ?";
    $params[] = (int)$_GET['storage_from'];
}
if (!empty($_GET['storage_to'])) {
    $where[] = "storage_size <= ?";
    $params[] = (int)$_GET['storage_to'];
}

$sql = "SELECT * FROM products";
if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Каталог - Comp Zone</title>
    <link rel="stylesheet" href="style/style.css">
    <link rel="stylesheet" href="style/catalog.css">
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

    <main class="catalog-page container">
        <h1 class="page-title">Компьютеры</h1>

        <div class="catalog-layout">
            <form method="GET" action="catalog.php" class="filters">
                
                <!-- НАЛИЧИЕ -->
                <div class="filter-group">
                    <h3 class="filter-title">Наличие</h3>
                    <label class="filter-label">
                        <input type="radio" name="in_stock" value="1" <?= (isset($_GET['in_stock']) && $_GET['in_stock'] === '1') ? 'checked' : '' ?>> 
                        <span class="custom-radio"></span> В наличии
                    </label>
                    <label class="filter-label">
                        <input type="radio" name="in_stock" value="0" <?= (isset($_GET['in_stock']) && $_GET['in_stock'] === '0') ? 'checked' : '' ?>> 
                        <span class="custom-radio"></span> Под заказ
                    </label>
                </div>

                <!-- ЦЕНА -->
                <div class="filter-group">
                    <h3 class="filter-title">Цена</h3>
                    <div class="price-inputs">
                        <input type="number" name="price_from" placeholder="от 15000₽" class="price-input" value="<?= htmlspecialchars($_GET['price_from'] ?? '') ?>">
                        <input type="number" name="price_to" placeholder="до 300 000₽" class="price-input" value="<?= htmlspecialchars($_GET['price_to'] ?? '') ?>">
                    </div>
                </div>

                <!-- ОЗУ -->
                <div class="filter-group">
                    <h3 class="filter-title">Общий объем ОЗУ</h3>
                    <div class="ram-inputs">
                        <input type="number" name="ram_from" placeholder="от 4GB" class="ram-input" value="<?= htmlspecialchars($_GET['ram_from'] ?? '') ?>">
                        <input type="number" name="ram_to" placeholder="до 256gb" class="ram-input" value="<?= htmlspecialchars($_GET['ram_to'] ?? '') ?>">
                    </div>
                </div>

                <!-- ВИДЕОКАРТА -->
                <div class="filter-group">
                    <h3 class="filter-title">Видеокарта</h3>
                    <?php
                    $gpus = ['Нет', 'RTX 5090', 'RTX 5080', 'RTX 5060', 'RTX 5070'];
                    foreach ($gpus as $gpu):
                        $checked = (isset($_GET['gpu']) && $_GET['gpu'] === $gpu) ? 'checked' : '';
                        $label = ($gpu === 'Нет') ? 'Нет' : 'GeForce ' . $gpu;
                    ?>
                        <label class="filter-label">
                            <input type="radio" name="gpu" value="<?= $gpu ?>" <?= $checked ?>> 
                            <span class="custom-radio"></span> <?= $label ?>
                        </label>
                    <?php endforeach; ?>
                </div>

                <!-- ФОРМ-ФАКТОР -->
                <div class="filter-group">
                    <h3 class="filter-title">Форм-фактор</h3>
                    <?php
                    $forms = ['Full-Tower', 'Mid-Tower', 'Mini-Tower', 'SFF(компактный)', 'Slim', 'Hеттоп'];
                    foreach ($forms as $ff):
                        $checked = (isset($_GET['form_factor']) && $_GET['form_factor'] === $ff) ? 'checked' : '';
                    ?>
                        <label class="filter-label">
                            <input type="radio" name="form_factor" value="<?= $ff ?>" <?= $checked ?>> 
                            <span class="custom-radio"></span> <?= $ff ?>
                        </label>
                    <?php endforeach; ?>
                </div>

                <!-- ПРОЦЕССОР -->
                <div class="filter-group">
                    <h3 class="filter-title">Процессор</h3>
                    <?php
                    $cpus = ['Amd ryzen 5 5600', 'Intel core i5 11400f', 'Intel core i9 14900kf', 'Amd ryzen 7 5800'];
                    foreach ($cpus as $cpu):
                        $checked = (isset($_GET['cpu']) && $_GET['cpu'] === $cpu) ? 'checked' : '';
                    ?>
                        <label class="filter-label">
                            <input type="radio" name="cpu" value="<?= $cpu ?>" <?= $checked ?>> 
                            <span class="custom-radio"></span> <?= $cpu ?>
                        </label>
                    <?php endforeach; ?>
                </div>

                <!-- НАКОПИТЕЛЬ -->
                <div class="filter-group">
                    <h3 class="filter-title">Накопитель</h3>
                    <?php
                    $storages = ['SSD', 'HDD'];
                    foreach ($storages as $st):
                        $checked = (isset($_GET['storage_type']) && $_GET['storage_type'] === $st) ? 'checked' : '';
                    ?>
                        <label class="filter-label">
                            <input type="radio" name="storage_type" value="<?= $st ?>" <?= $checked ?>> 
                            <span class="custom-radio"></span> <?= $st ?>
                        </label>
                    <?php endforeach; ?>
                </div>

                <!-- ОБЪЕМ НАКОПИТЕЛЯ -->
                <div class="filter-group">
                    <h3 class="filter-title">Объем накопителя (ГБ)</h3>
                    <div class="storage-inputs">
                        <input type="number" name="storage_from" placeholder="от 128" class="storage-input" value="<?= htmlspecialchars($_GET['storage_from'] ?? '') ?>">
                        <input type="number" name="storage_to" placeholder="до 4096" class="storage-input" value="<?= htmlspecialchars($_GET['storage_to'] ?? '') ?>">
                    </div>
                </div>
                
                <!-- КНОПКИ -->
                <div class="filter-actions" style="display: flex; flex-direction: column; gap: 10px; margin-top: 10px;">
                    <button type="submit" style="width: 100%; padding: 12px; background-color: #75b798; color: #ffffff; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; font-size: 15px; font-family: inherit; transition: background-color 0.2s;" onmouseover="this.style.backgroundColor='#5c9e7f'" onmouseout="this.style.backgroundColor='#75b798'">Применить</button>
                    <a href="catalog.php" style="width: 100%; padding: 12px; background-color: #5b8ed6; color: #ffffff; border: none; border-radius: 8px; text-align: center; text-decoration: none; font-weight: bold; font-size: 15px; display: block; box-sizing: border-box; transition: background-color 0.2s;" onmouseover="this.style.backgroundColor='#4a7ab5'" onmouseout="this.style.backgroundColor='#5b8ed6'">Сбросить</a>
                </div>
            </form>

            <div class="product-list">
                <?php if (count($products) > 0): ?>
                    <div class="product-grid">
                        <?php foreach ($products as $product): ?>
                            <!-- ССЫЛКА НА СТРАНИЦУ ТОВАРА -->
                            <a href="product.php?id=<?= $product['id'] ?>" class="product-card-link">
                                <div class="product-card">
                                    <div class="product-image">
                                        <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                                    </div>
                                    <div class="product-info">
                                        <p class="product-name"><?= htmlspecialchars($product['name']) ?></p>
                                        <p class="product-price"><?= number_format($product['price'], 0, '', ' ') ?> <span class="rubel">₽</span></p>
                                    </div>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p style="color: white; font-size: 18px; text-align: center; margin-top: 50px;">По вашему запросу ничего не найдено. Попробуйте изменить фильтры.</p>
                <?php endif; ?>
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