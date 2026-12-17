<?php

header("Access-Control-Allow-Origin: http://localhost:3000");

require_once __DIR__ . '/../config/database.php';

// echo "db connected successfully";

try {
    // 1. Products
    $sql = "SELECT products.*, categories.name as category
    from products
    left join categories
    on products.category_id = categories.id
    ORDER BY products.created_at DESC, products.id DESC";

    $res = $pdo->query($sql);
    $row = $res->fetchAll(PDO::FETCH_ASSOC);

    // 2. Images
    $sql = "SELECT product_id, image_url FROM product_images";
    $res = $pdo->query($sql);
    $images = $res->fetchAll(PDO::FETCH_ASSOC);

    // 3. Details
    $sql = "SELECT product_id, type, detail FROM product_details";
    $res = $pdo->query($sql);
    $details = $res->fetchAll(PDO::FETCH_ASSOC);


    foreach ($row as &$product) {
        $product['images'] = [];
        $product['specifications'] = [];
        $product['features'] = [];
    }

    foreach ($images as $image) {
        foreach ($row as &$product) {
            if ($product['id'] === $image['product_id']) {
                $product['images'][] = $image['image_url'];
            }
        }
    }

    foreach ($details as $detail) {
        foreach ($row as &$product) {
            if ($product['id'] === $detail['product_id']) {
                if ($detail['type'] === 'specification') {
                    $product['specifications'][] = $detail['detail'];
                } elseif ($detail['type'] === 'feature') {
                    $product['features'][] = $detail['detail'];
                }
            }
        }
    }

    header("Content-type:application/json");

    $rowJSON = json_encode($row);
    echo $rowJSON;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

?>