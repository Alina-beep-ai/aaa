<?php
/**
 * Конфигурация интернет-магазина TechShop
 */

$siteName = "TechShop";
$siteUrl = "http://localhost/variant-2-techshop";

// Загрузка товаров из JSON
function getProducts() {
    $json = file_get_contents(__DIR__ . '/data/products.json');
    $data = json_decode($json, true);
    return $data['products'];
}

function getProductById($id) {
    foreach (getProducts() as $p) {
        if ($p['id'] == $id) return $p;
    }
    return null;
}
