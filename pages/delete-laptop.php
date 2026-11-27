<?php

include("../includes/auth.php");
include("../config/database.php");
require_once("../includes/csrf.php");
csrf_verify();

// Check the laptop ID
if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {

    $_SESSION['flash'] = ['message' => 'Invalid laptop.', 'type' => 'error'];
    header("Location: laptops.php");
    exit;
}

$id = (int) $_POST['id'];

try {

    // Find the laptop (only laptops that are not already deleted)
    $stmt = $conn->prepare("
        SELECT id, serial_number, status
        FROM laptops
        WHERE id = ? AND deleted_at IS NULL
    ");
    $stmt->execute([$id]);
    $laptop = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$laptop) {

        $_SESSION['flash'] = ['message' => 'Laptop not found.', 'type' => 'error'];

    } elseif ($laptop['status'] === 'Assigned') {

        $_SESSION['flash'] = [
            'message' => 'This laptop is assigned to an employee. Return or transfer it before deleting.',
            'type' => 'error'
        ];

    } elseif ($laptop['status'] === 'Maintenance') {

        $_SESSION['flash'] = [
            'message' => 'This laptop is in maintenance. Complete the maintenance before deleting.',
            'type' => 'error'
        ];

    } else {

        // Move to the Recycle Bin (the data is kept, only marked as deleted)
        $stmt = $conn->prepare("UPDATE laptops SET deleted_at = NOW() WHERE id = ?");
        $stmt->execute([$id]);

        // Activity log
        $log = $conn->prepare("INSERT INTO activity_logs (action, description) VALUES (?, ?)");
        $log->execute([
            'Laptop Deleted',
            "Laptop {$laptop['serial_number']} was moved to the Recycle Bin."
        ]);

        $_SESSION['flash'] = [
            'message' => 'Laptop moved to the Recycle Bin. You can restore it from there.',
            'type' => 'success'
        ];
    }

} catch (Exception $e) {

    error_log("Delete Laptop Error: " . $e->getMessage());
    $_SESSION['flash'] = ['message' => 'Something went wrong. Please try again.', 'type' => 'error'];
}

header("Location: laptops.php");
exit;