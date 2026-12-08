<?php

header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Methods: PUT, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

// Handle preflight request
if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(204);
    exit;
}


require_once __DIR__ . "/../config/database.php";

$input = file_get_contents("php://input");

$data = json_decode($input, true);

$productId = $_GET['id'];

try {

    $pdo->beginTransaction();

    $sql = "UPDATE products SET
    category_id = ?,
    name = ?,
    brand = ?,
    model = ?,
    price = ?,
    stock = ?,
    shortDescription = ?,
    description = ?,
    warranty = ?
    WHERE id = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $data['category_id'],
        $data['name'],
        $data['brand'],
        $data['model'],
        $data['price'],
        $data['stock'],
        $data['shortDescription'],
        $data['description'],
        $data['warranty'],
        $productId
    ]);


    // update images
    $imageDeleteSql = "DELETE FROM product_images WHERE product_id = ?";

    $imageDeleteStmt = $pdo->prepare($imageDeleteSql);

    $imageDeleteStmt->execute([$productId]);

    $imageSql = "INSERT INTO product_images (product_id, image_url) VALUES (?, ?)";

    $imageStmt = $pdo->prepare($imageSql);

    foreach ($data['images'] as $image) {
        $imageStmt->execute([$productId, $image]);
    }


    // update specifications 
    $productDetailsDeleteSql = "DELETE FROM product_details WHERE product_id = ?";

    $productDetailDeleteStmt = $pdo->prepare($productDetailsDeleteSql);

    $productDetailDeleteStmt->execute([$productId]);

    $detailSql = "INSERT INTO product_details (product_id, type,detail) values (?,?,?)";

    $detailStmt = $pdo->prepare($detailSql);

    foreach ($data['specifications'] as $specification) {
        $detailStmt->execute([$productId, 'specification', $specification]);
    }

    // insert features
    foreach ($data['features'] as $feature) {
        $detailStmt->execute([$productId, 'feature', $feature]);
    }

    // All queries successful
    $pdo->commit();

    echo json_encode([
        "message" => "Product updated successfully",
        "product_id" => $productId
    ]);
} catch (PDOException $e) {
    // Undo all queries if something fails
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    http_response_code(500);

    echo json_encode([
        "message" => "Product update failed",
        "error" => $e->getMessage()
    ]);
}

?>