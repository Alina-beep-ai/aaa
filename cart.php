<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Корзина</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="css/style.css">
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

    <h1>Корзина</h1>
    <div id="cart-content">
        <p>Загрузка корзины...</p>
    </div>

    <script>
        // Синхронная загрузка корзины
        var xhr = new XMLHttpRequest();
        xhr.open('GET', 'api/cart.php', false);
        xhr.send();
        document.getElementById('cart-content').innerHTML = xhr.responseText;
    </script>
</body>
</html>