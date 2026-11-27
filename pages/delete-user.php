<?php

include("../includes/auth.php");
require_role(['Administrator']);
include("../config/database.php");
require_once("../includes/csrf.php");
csrf_verify();

// Check the user ID
if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {

    $_SESSION['flash'] = ['message' => 'Invalid employee.', 'type' => 'error'];
    header("Location: users.php");
    exit;
}

$id = (int) $_POST['id'];

try {

    // Find the employee (only employees that are not already deleted)
    $stmt = $conn->prepare("
        SELECT id, employee_id, employee_name
        FROM users
        WHERE id = ? AND deleted_at IS NULL
    ");
    $stmt->execute([$id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {

        $_SESSION['flash'] = ['message' => 'Employee not found.', 'type' => 'error'];

    } else {

        // Does this employee currently hold a laptop?
        $stmt = $conn->prepare("
            SELECT COUNT(*)
            FROM assignments a
            INNER JOIN laptops l ON a.laptop_id = l.id
            WHERE a.user_id = ?
              AND l.status = 'Assigned'
              AND a.id = (
                  SELECT MAX(a2.id)
                  FROM assignments a2
                  WHERE a2.laptop_id = a.laptop_id
              )
        ");
        $stmt->execute([$id]);
        $holdsLaptop = (int) $stmt->fetchColumn() > 0;

        if ($holdsLaptop) {

            $_SESSION['flash'] = [
                'message' => 'This employee currently holds a laptop. Return or transfer it before deleting.',
                'type' => 'error'
            ];

        } else {

            // Move to the Recycle Bin (the data is kept, only marked as deleted)
            $stmt = $conn->prepare("UPDATE users SET deleted_at = NOW() WHERE id = ?");
            $stmt->execute([$id]);

            // Activity log
            $log = $conn->prepare("INSERT INTO activity_logs (action, description) VALUES (?, ?)");
            $log->execute([
                'User Deleted',
                "User {$user['employee_name']} ({$user['employee_id']}) was moved to the Recycle Bin."
            ]);

            $_SESSION['flash'] = [
                'message' => 'Employee moved to the Recycle Bin. You can restore them from there.',
                'type' => 'success'
            ];
        }
    }

} catch (Exception $e) {

    error_log("Delete User Error: " . $e->getMessage());
    $_SESSION['flash'] = ['message' => 'Something went wrong. Please try again.', 'type' => 'error'];
}

header("Location: users.php");
exit;