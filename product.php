<?php
include 'config.php';

$id = $_GET['id'];
$product = getProductById($id);

if (!$product) {
    echo "Товар не найден";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title><?= $product['name'] ?></title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="/variant-2-techshop/css/style.css">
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

    <div class="product-page">
        <img src="images/<?= $product['img'] ?>">
        <h1><?= $product['name'] ?></h1>
        <p class="price"><?= $product['price'] ?> руб.</p>
        <p><?= $product['description'] ?></p>
        <button onclick="addToCart(<?= $product['id'] ?>)">Добавить в корзину</button>
    </div>
</body>
</html>