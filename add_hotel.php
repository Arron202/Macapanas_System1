<?php
require_once "config/database.php";

if($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST["name"];
    $location = $_POST["location"];
    $rating = $_POST["rating"] ?? 0;
    $employee_manager_id = $_POST["employee_manager_id"] ?? null;

    try {
        $stmt = $pdo->prepare("INSERT INTO hotels (name, location, rating, employee_manager_id) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $location, $rating, $employee_manager_id]);
        header("Location: index.php?success=Hotel added");
    } catch(PDOException $e) {
        die("Error: " . $e->getMessage());
    }
    exit;
}
?>
