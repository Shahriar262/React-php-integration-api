<?php

header("Access-Control-Allow-Origin: http://localhost:3000");
header("Content-Type: application/json");

require_once __DIR__ . "/../config/database.php";

$id = $_GET['id'];

$sql = "SELECT products.*, categories.name as category
        FROM products
        LEFT JOIN categories
        ON products.category_id = categories.id
        WHERE products.id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    http_response_code(404);
    echo json_encode(["message" => "Product not found"]);
    exit;
}

// Get product images
$sql = "SELECT image_url FROM product_images WHERE product_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

$images = $stmt->fetchAll(PDO::FETCH_ASSOC);

$product['images'] = [];

foreach ($images as $image) {
    $product['images'][] = $image['image_url'];
}


// Get product details
$sql = "SELECT type, detail FROM product_details WHERE product_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

$details = $stmt->fetchAll(PDO::FETCH_ASSOC);

$product['specifications'] = [];
$product['features'] = [];

foreach ($details as $detail) {
    if ($detail['type'] === 'specification') {
        $product['specifications'][] = $detail['detail'];
    } elseif ($detail['type'] === 'feature') {
        $product['features'][] = $detail['detail'];
    }
}


// Return product
echo json_encode($product);
