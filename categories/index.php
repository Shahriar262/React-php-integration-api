<?php

header("Access-Control-Allow-Origin: http://localhost:5173");

require_once __DIR__ . "/../config/database.php";

try {
    $sql = "SELECT id, name FROM categories ORDER BY id ASC";
    $res = $pdo->query($sql);

    $categories = $res->fetchAll(PDO::FETCH_ASSOC);

    header("Content-type:application/json");

    echo json_encode($categories);
} catch (PDOException $e) {
    http_response_code(500);

    echo json_encode([
        "message" => "Failed to load categories"
    ]);
}
