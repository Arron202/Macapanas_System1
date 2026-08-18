<?php
require_once "config/database.php";

$id = $_GET["id"] ?? null;
if(!$id) {
    http_response_code(400);
    echo json_encode(["error" => "Hotel ID required"]);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT * FROM hotels WHERE id = ?");
    $stmt->execute([$id]);
    $hotel = $stmt->fetch();
    
    header("Content-Type: application/json");
    echo json_encode($hotel ?: ["error" => "Hotel not found"]);
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => "Database error"]);
}
?>
