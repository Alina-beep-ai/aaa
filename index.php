<?php
include 'config.php';
$products = getProducts();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Магазин</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="css/style.css">
    <script src="js/app.js"></script>
</head>
<body>
    <div class="header">
        <img src="images/logo.jpg">
        <div class="nav">
            <a href="index.php">Главная</a>
            <a href="catalog.php">Каталог</a>
            <a href="cart.php">Корзина</a>
        </div>
    </div>

    <div class="products">
        <?php foreach ($products as $p): ?>
            <div class="product">
                <a href="product.php?id=<?= $p['id'] ?>">
                    <img src="images/<?= $p['img'] ?>">
                    <h2><?= $p['name'] ?></h2>
                    <p><?= $p['price'] ?> руб.</p>
                </a>
                <button onclick="addToCart(<?= $p['id'] ?>)">Купить</button>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="footer">
        <p>© TechShop 2026</p>
    </div>
</body>
</html>