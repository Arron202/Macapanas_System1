<?php
require_once "config/database.php";

$id = $_GET["id"] ?? null;
if($id) {
    try {
        $stmt = $pdo->prepare("DELETE FROM hotels WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: index.php?success=Hotel deleted");
    } catch(PDOException $e) {
        die("Error: " . $e->getMessage());
    }
    exit;
}
header("Location: index.php");
?>
