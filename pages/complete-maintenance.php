<?php

include("../includes/auth.php");
include("../config/database.php");
require_once("../includes/csrf.php");
csrf_verify();

if (!isset($_POST['maintenance_id'], $_POST['laptop_id'])) {
    die("Missing data.");
}

$maintenance_id = (int) $_POST['maintenance_id'];
$laptop_id = (int) $_POST['laptop_id'];

try {
    $conn->beginTransaction();

    $stmt = $conn->prepare("UPDATE maintenance SET status = 'Completed' WHERE id = ?");
    $stmt->execute([$maintenance_id]);

    $stmt = $conn->prepare("UPDATE laptops SET status = 'Available' WHERE id = ?");
    $stmt->execute([$laptop_id]);

    $conn->commit();

    $_SESSION['flash'] = ['message' => 'Maintenance completed. Laptop is now Available.', 'type' => 'success'];
    header("Location: maintenance.php");
    exit;

} catch (Exception $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    error_log("Complete Maintenance Error: " . $e->getMessage());
    $_SESSION['flash'] = ['message' => 'Something went wrong.', 'type' => 'error'];
    header("Location: maintenance.php");
    exit;
}