<?php

include("../config/database.php");

// Check if ID is provided
if (!isset($_GET['id'])) {
    die("Laptop ID not found.");
}

$id = $_GET['id'];

// Delete the laptop
$stmt = $conn->prepare("DELETE FROM laptops WHERE id = ?");
$stmt->execute([$id]);

echo "<script>
        alert('Laptop Deleted Successfully');
        window.location='laptops.php';
      </script>";

?>