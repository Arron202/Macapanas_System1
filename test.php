<?php
echo "PHP is working!<br>";

// Check if PDO extension is loaded
if(extension_loaded("pdo")) {
    echo "PDO extension is loaded!<br>";
} else {
    echo "PDO extension is NOT loaded!<br>";
}

if(extension_loaded("pdo_mysql")) {
    echo "PDO MySQL extension is loaded!<br>";
} else {
    echo "PDO MySQL extension is NOT loaded!<br>";
}

// Test database connection
try {
    $pdo = new PDO("mysql:host=mysql;dbname=main_db", "appuser", "apppassword");
    echo "Database connection successful!";
} catch(PDOException $e) {
    echo "Database connection failed: " . $e->getMessage();
}
?>
