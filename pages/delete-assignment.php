<?php

include("../includes/auth.php");
include("../config/database.php");
require_once("../includes/csrf.php");
csrf_verify();

// Check assignment ID
if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
    die("Invalid Assignment ID.");
}

$id = (int) $_POST['id'];

try {
    $conn->beginTransaction();

    // Find the assignment first, so we know which laptop to free up
    $stmt = $conn->prepare("SELECT laptop_id FROM assignments WHERE id = ?");
    $stmt->execute([$id]);
    $assignment = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$assignment) {
        throw new Exception("Assignment not found.");
    }

    // Delete the assignment record
    $stmt = $conn->prepare("DELETE FROM assignments WHERE id = ?");
    $stmt->execute([$id]);

    // Set the laptop back to Available
    $stmt = $conn->prepare("UPDATE laptops SET status = 'Available' WHERE id = ?");
    $stmt->execute([$assignment['laptop_id']]);

    $conn->commit();

        $_SESSION['flash'] = ['message' => 'Assignment deleted successfully.', 'type' => 'success'];
    header("Location: assignments.php");
    exit;

} catch (Exception $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    error_log("Delete Assignment Error: " . $e->getMessage());
    $_SESSION['flash'] = ['message' => 'Something went wrong while deleting. Please try again.', 'type' => 'error'];
    header("Location: assignments.php");
    exit;
}