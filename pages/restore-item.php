<?php ini_set('display_errors', '1'); error_reporting(E_ALL); ?>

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

    if ($type === 'laptop') {

        // Find the deleted laptop
        $stmt = $conn->prepare("
            SELECT id, serial_number
            FROM laptops
            WHERE id = ? AND deleted_at IS NOT NULL
        ");
        $stmt->execute([$id]);
        $item = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$item) {

            $_SESSION['flash'] = ['message' => 'Laptop not found in the Recycle Bin.', 'type' => 'error'];

        } else {

            // Make sure no active laptop already uses this serial number
            $stmt = $conn->prepare("
                SELECT COUNT(*)
                FROM laptops
                WHERE serial_number = ? AND deleted_at IS NULL AND id <> ?
            ");
            $stmt->execute([$item['serial_number'], $id]);

            if ((int) $stmt->fetchColumn() > 0) {

                $_SESSION['flash'] = [
                    'message' => 'Cannot restore: another laptop already uses this serial number.',
                    'type' => 'error'
                ];

            } else {

                $stmt = $conn->prepare("UPDATE laptops SET deleted_at = NULL WHERE id = ?");
                $stmt->execute([$id]);

                $log = $conn->prepare("INSERT INTO activity_logs (action, description) VALUES (?, ?)");
                $log->execute([
                    'Laptop Restored',
                    "Laptop {$item['serial_number']} was restored from the Recycle Bin."
                ]);

                $_SESSION['flash'] = ['message' => 'Laptop restored successfully.', 'type' => 'success'];
            }
        }

    } else {

        // Find the deleted employee
        $stmt = $conn->prepare("
            SELECT id, employee_id, employee_name, email
            FROM users
            WHERE id = ? AND deleted_at IS NOT NULL
        ");
        $stmt->execute([$id]);
        $item = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$item) {

            $_SESSION['flash'] = ['message' => 'Employee not found in the Recycle Bin.', 'type' => 'error'];

        } else {

            // Make sure no active employee already uses this Employee ID or email
            $stmt = $conn->prepare("
                SELECT COUNT(*)
                FROM users
                WHERE deleted_at IS NULL
                  AND id <> ?
                  AND (employee_id = ? OR (? <> '' AND email = ?))
            ");
            $stmt->execute([$id, $item['employee_id'], (string) $item['email'], (string) $item['email']]);

            if ((int) $stmt->fetchColumn() > 0) {

                $_SESSION['flash'] = [
                    'message' => 'Cannot restore: another employee already uses this Employee ID or email.',
                    'type' => 'error'
                ];

            } else {

                $stmt = $conn->prepare("UPDATE users SET deleted_at = NULL WHERE id = ?");
                $stmt->execute([$id]);

                $log = $conn->prepare("INSERT INTO activity_logs (action, description) VALUES (?, ?)");
                $log->execute([
                    'User Restored',
                    "User {$item['employee_name']} ({$item['employee_id']}) was restored from the Recycle Bin."
                ]);

                $_SESSION['flash'] = ['message' => 'Employee restored successfully.', 'type' => 'success'];
            }
        }
    }

} catch (Exception $e) {

    error_log("Restore Error: " . $e->getMessage());
    $_SESSION['flash'] = ['message' => 'Something went wrong. Please try again.', 'type' => 'error'];
}

header("Location: recycle-bin.php");
exit;