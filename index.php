<?php

header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === "OPTIONS") {
    http_response_code(204);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$uri = $_GET['url'] ?? '';

if ($uri === "products" && $method === "GET" && isset($_GET['id'])) {
    require_once __DIR__ . "/products/show.php";

} elseif ($uri === "products" && $method === "GET") {
    require_once __DIR__ . "/products/index.php";

} elseif ($uri === "products/store" && $method === "POST") {
    require_once __DIR__ . "/products/store.php";

} elseif ($uri === "categories" && $method === "GET") {
    require_once __DIR__ . "/categories/index.php";
}