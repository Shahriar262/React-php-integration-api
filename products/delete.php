<?php

header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Methods: DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(204);
    exit;
}

require_once __DIR__ . "/../config/database.php";

$productId = $_GET['id'];

try {
    $sql = "DELETE from products where id = ?";

    // Prepare the SQL query template
    $stmt = $pdo->prepare($sql);

    // Execute with values
    $stmt->execute([
        $productId
    ]);

    echo json_encode([
        "message" => "Product deleted successfully",
        "product_id" => $productId
    ]);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
