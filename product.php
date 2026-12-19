<?php
include __DIR__ . '/../config.php';

$id = $_GET['id'] ?? 0;
$product = getProductById($id);

if ($product) {
    header('Content-Type: application/json');
    echo json_encode($product);
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Not found']);
}