<?php
require_once "config/database.php";

if($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = $_POST["id"];
    $name = $_POST["name"];
    $location = $_POST["location"];
    $rating = $_POST["rating"] ?? 0;
    $employee_manager_id = $_POST["employee_manager_id"] ?? null;

    try {
        $stmt = $pdo->prepare("UPDATE hotels SET name=?, location=?, rating=?, employee_manager_id=? WHERE id=?");
        $stmt->execute([$name, $location, $rating, $employee_manager_id, $id]);
        header("Location: index.php?success=Hotel updated");
    } catch(PDOException $e) {
        die("Error: " . $e->getMessage());
    }
    exit;
}
?>
