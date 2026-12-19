<?php
// Простое API корзины через сессию
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $_SESSION['cart'][] = (int)$_POST['id'];
    echo json_encode(['status' => 'ok', 'count' => count($_SESSION['cart'])]);
    exit;
}

// GET — вывод корзины
include __DIR__ . '/../config.php';
$products = getProducts();

if (empty($_SESSION['cart'])) {
    echo '<p>Корзина пуста</p>';
    exit;
}

echo '<ul>';
foreach ($_SESSION['cart'] as $id) {
    foreach ($products as $p) {
        if ($p['id'] == $id) {
            echo '<li>' . $p['name'] . ' — ' . $p['price'] . ' руб.</li>';
        }
    }
}
echo '</ul>';