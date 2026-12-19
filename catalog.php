<?php
include 'config.php';
$products = getProducts();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Каталог</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="header">
        <img src="/variant-2-techshop/images/logo.jpg">
        <div class="nav">
            <a href="index.php">Главная</a>
            <a href="catalog.php">Каталог</a>
            <a href="cart.php">Корзина</a>
        </div>
    </div>

    <h1>Каталог товаров</h1>

    <div class="products">
        <?php foreach ($products as $p): ?>
            <div class="product">
                <a href="product.php?id=<?= $p['id'] ?>">
                    <img src="images/<?= $p['img'] ?>">
                    <h2><?= $p['name'] ?></h2>
                    <p><?= $p['price'] ?> руб.</p>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>