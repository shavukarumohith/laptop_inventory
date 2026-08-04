<?php

// Database Configuration
$host = "localhost";
$dbname = "laptop_inventory_db";
$username = "root";
$password = "";   // Leave blank if you didn't set a MySQL password

try {

    // Create PDO Connection
    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $username,
        $password
    );

    // Enable Error Reporting
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {

    die("Database Connection Failed: " . $e->getMessage());

}

?>