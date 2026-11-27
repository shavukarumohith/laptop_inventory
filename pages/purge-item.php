<?php

include("../includes/auth.php");
require_role(['Administrator']);
include("../config/database.php");
require_once("../includes/csrf.php");
csrf_verify();

$type = $_POST['type'] ?? '';
$id = (isset($_POST['id']) && is_numeric($_POST['id'])) ? (int) $_POST['id'] : 0;

if (!in_array($type, ['laptop', 'user'], true) || $id <= 0) {

    $_SESSION['flash'] = ['message' => 'Invalid request.', 'type' => 'error'];
    header("Location: recycle-bin.php");
    exit;
}

try {

    $conn->beginTransaction();

    if ($type === 'laptop') {

        // Only laptops that are already in the Recycle Bin can be removed for good
        $stmt = $conn->prepare("
            SELECT id, serial_number, image_front, image_back
            FROM laptops
            WHERE id = ? AND deleted_at IS NOT NULL
        ");
        $stmt->execute([$id]);
        $item = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$item) {

            $conn->rollBack();
            $_SESSION['flash'] = ['message' => 'Laptop not found in the Recycle Bin.', 'type' => 'error'];

        } else {

            // Remove the history that belongs to this laptop
            foreach (['assignments', 'returns', 'maintenance'] as $table) {
                $stmt = $conn->prepare("DELETE FROM $table WHERE laptop_id = ?");
                $stmt->execute([$id]);
            }

            // Remove the laptop itself
            $stmt = $conn->prepare("DELETE FROM laptops WHERE id = ? AND deleted_at IS NOT NULL");
            $stmt->execute([$id]);

            // Activity log
            $log = $conn->prepare("INSERT INTO activity_logs (action, description) VALUES (?, ?)");
            $log->execute([
                'Laptop Permanently Deleted',
                "Laptop {$item['serial_number']} was permanently deleted from the Recycle Bin."
            ]);

            $conn->commit();

            // Remove the uploaded photos (after the database change succeeded)
            foreach (['image_front', 'image_back'] as $field) {
                if (!empty($item[$field])) {
                    $file = __DIR__ . '/../assets/uploads/laptops/' . basename($item[$field]);
                    if (is_file($file)) {
                        @unlink($file);
                    }
                }
            }

            $_SESSION['flash'] = ['message' => 'Laptop permanently deleted.', 'type' => 'success'];
        }

    } else {

        // Only employees that are already in the Recycle Bin can be removed for good
        $stmt = $conn->prepare("
            SELECT id, employee_id, employee_name
            FROM users
            WHERE id = ? AND deleted_at IS NOT NULL
        ");
        $stmt->execute([$id]);
        $item = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$item) {

            $conn->rollBack();
            $_SESSION['flash'] = ['message' => 'Employee not found in the Recycle Bin.', 'type' => 'error'];

        } else {

            // Remove the history that belongs to this employee
            foreach (['assignments', 'returns'] as $table) {
                $stmt = $conn->prepare("DELETE FROM $table WHERE user_id = ?");
                $stmt->execute([$id]);
            }

            // Remove the employee itself
            $stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND deleted_at IS NOT NULL");
            $stmt->execute([$id]);

            // Activity log
            $log = $conn->prepare("INSERT INTO activity_logs (action, description) VALUES (?, ?)");
            $log->execute([
                'User Permanently Deleted',
                "User {$item['employee_name']} ({$item['employee_id']}) was permanently deleted from the Recycle Bin."
            ]);

            $conn->commit();

            $_SESSION['flash'] = ['message' => 'Employee permanently deleted.', 'type' => 'success'];
        }
    }

} catch (Exception $e) {

    if ($conn->inTransaction()) {
        $conn->rollBack();
    }

    error_log("Permanent Delete Error: " . $e->getMessage());
    $_SESSION['flash'] = ['message' => 'Something went wrong. Nothing was deleted.', 'type' => 'error'];
}

header("Location: recycle-bin.php");
exit;