<?php include("../includes/auth.php"); ?>

<?php

include("../config/database.php");
require_once("../includes/csrf.php");
csrf_verify();

$message = "";
$error = "";


// ============================== Commit everything
// Handle Assignment
// ==============================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $laptop_id = (int)($_POST['laptop_id'] ?? 0);
    $user_id = (int)($_POST['user_id'] ?? 0);
    $assigned_date = $_POST['assigned_date'] ?? '';
    $remarks = trim($_POST['remarks'] ?? '');


    // Basic validation
    if ($laptop_id <= 0 || $user_id <= 0 || empty($assigned_date)) {

        $error = "Please fill all required fields.";

    } else {

        try {

            // Start transaction
            $conn->beginTransaction();


            // ==============================
            // Check Laptop
            // ==============================

            $stmt = $conn->prepare("
                SELECT id, status
                FROM laptops
                WHERE id = ?
                FOR UPDATE
            ");

            $stmt->execute([$laptop_id]);

            $laptop = $stmt->fetch(PDO::FETCH_ASSOC);


            if (!$laptop) {

                throw new Exception("Laptop not found.");

            }


            // Laptop must be available
            if ($laptop['status'] !== 'Available') {

                throw new Exception(
                    "This laptop is not available for assignment."
                );

            }


            // ==============================
            // Check User
            // ==============================

            $stmt = $conn->prepare("
                SELECT id, status
                FROM users
                WHERE id = ?
            ");

            $stmt->execute([$user_id]);

            $user = $stmt->fetch(PDO::FETCH_ASSOC);


            if (!$user) {

                throw new Exception("Employee not found.");

            }


            // Employee must be active
            if ($user['status'] !== 'Active') {

                throw new Exception(
                    "This employee is inactive and cannot receive a laptop."
                );

            }


            // ==============================
            // Create Assignment
            // ==============================

            $stmt = $conn->prepare("
                INSERT INTO assignments
                (
                    laptop_id,
                    user_id,
                    assigned_date,
                    remarks
                )
                VALUES (?, ?, ?, ?)
            ");

            $stmt->execute([
                $laptop_id,
                $user_id,
                $assigned_date,
                $remarks
            ]);
            // Get laptop and employee details for activity log
$logInfo = $conn->prepare("
    SELECT
        laptops.serial_number,
        users.employee_name,
        users.employee_id
    FROM laptops
    INNER JOIN users
        ON users.id = ?
    WHERE laptops.id = ?
");

$logInfo->execute([
    $user_id,
    $laptop_id
]);

$logData = $logInfo->fetch(PDO::FETCH_ASSOC);


// Add activity log
$logStmt = $conn->prepare("
    INSERT INTO activity_logs
        (action, description)
    VALUES
        (?, ?)
");

$logStmt->execute([
    'Laptop Assigned',
    "Laptop {$logData['serial_number']} was assigned to {$logData['employee_name']} ({$logData['employee_id']})."
]);


            // ==============================
            // Update Laptop Status
            // ==============================

            $stmt = $conn->prepare("
                UPDATE laptops
                SET status = 'Assigned'
                WHERE id = ?
            ");

            $stmt->execute([$laptop_id]);


                        // Commit everything
            $conn->commit();

            $_SESSION['flash'] = ['message' => 'Laptop assigned successfully.', 'type' => 'success'];
            header("Location: assignments.php");
            exit;


        } catch (Exception $e) {

            // Rollback if anything fails
            if ($conn->inTransaction()) {
                $conn->rollBack();
            }

            $error = $e->getMessage();
        }

    }
}


// ==============================
// Get Available Laptops
// ==============================

$stmt = $conn->query("
    SELECT id, serial_number, manufacturer, model
    FROM laptops
        WHERE deleted_at IS NULL AND status = 'Available'
    ORDER BY serial_number ASC
");

$laptops = $stmt->fetchAll(PDO::FETCH_ASSOC);


// ==============================
// Get Active Employees
// ==============================

$stmt = $conn->query("
    SELECT id, employee_id, employee_name, department
    FROM users
        WHERE deleted_at IS NULL AND status = 'Active'
    ORDER BY employee_name ASC
");

$users = $stmt->fetchAll(PDO::FETCH_ASSOC);


include("../includes/header.php");

?>


<div class="wrapper">

<?php include("../includes/sidebar.php"); ?>


<div class="main-content">

<?php include("../includes/navbar.php"); ?>


<div class="container-fluid mt-4">


    <!-- Page Heading -->

    <div class="d-flex justify-content-between align-items-center mb-4">

                       <div>

            <h2 class="fw-bold">
                Assign Laptop
            </h2>

        </div>

        <button onclick="history.back()" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </button>
    </div>


    <!-- Success Message -->

    <?php if ($message !== ""): ?>

        <div class="alert alert-success">

            <i class="bi bi-check-circle me-2"></i>

            <?= htmlspecialchars($message) ?>

        </div>

    <?php endif; ?>


    <!-- Error Message -->

    <?php if ($error !== ""): ?>

        <div class="alert alert-danger">

            <i class="bi bi-exclamation-triangle me-2"></i>

            <?= htmlspecialchars($error) ?>

        </div>

    <?php endif; ?>


    <!-- Assignment Form -->

    <div class="card shadow-sm">


        <div class="card-header bg-primary text-white">

            <h4 class="mb-0">

                <i class="bi bi-laptop me-2"></i>

                Assign Laptop to Employee

            </h4>

        </div>


        <div class="card-body">


            <form method="POST">
                <?= csrf_field() ?>


                <div class="row">


                    <!-- Laptop -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Laptop
                            <span class="text-danger">*</span>

                        </label>


                        <select
                            name="laptop_id"
                            class="form-select"
                            required>

                            <option value="">

                                Select Available Laptop

                            </option>


                            <?php foreach ($laptops as $laptop): ?>

                                <option
                                    value="<?= $laptop['id'] ?>">

                                    <?= htmlspecialchars(
                                        $laptop['serial_number']
                                    ) ?>

                                    -
                                    <?= htmlspecialchars(
                                        $laptop['manufacturer']
                                    ) ?>

                                    <?= htmlspecialchars(
                                        $laptop['model']
                                    ) ?>

                                </option>

                            <?php endforeach; ?>


                        </select>

                    </div>


                    <!-- Employee -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Employee
                            <span class="text-danger">*</span>

                        </label>


                        <select
                            name="user_id"
                            class="form-select"
                            required>

                            <option value="">

                                Select Active Employee

                            </option>


                            <?php foreach ($users as $user): ?>

                                <option
                                    value="<?= $user['id'] ?>">

                                    <?= htmlspecialchars(
                                        $user['employee_id']
                                    ) ?>

                                    -
                                    <?= htmlspecialchars(
                                        $user['employee_name']
                                    ) ?>

                                    <?php if (!empty($user['department'])): ?>

                                        -
                                        <?= htmlspecialchars(
                                            $user['department']
                                        ) ?>

                                    <?php endif; ?>

                                </option>

                            <?php endforeach; ?>


                        </select>

                    </div>


                    <!-- Assigned Date -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Assignment Date
                            <span class="text-danger">*</span>

                        </label>


                        <input
                            type="date"
                            name="assigned_date"
                            class="form-control"
                            value="<?= date('Y-m-d') ?>"
                            required>

                    </div>


                    <!-- Remarks -->

                    <div class="col-md-12 mb-3">

                        <label class="form-label">

                            Remarks

                        </label>


                        <textarea
                            name="remarks"
                            class="form-control"
                            rows="4"
                            placeholder="Enter any assignment remarks"></textarea>

                    </div>


                </div>


                <!-- Buttons -->

                <div class="text-end">


                    <a
                        href="assignments.php"
                        class="btn btn-secondary">

                        <i class="bi bi-arrow-left"></i>

                        Cancel

                    </a>


                    <button
                        type="reset"
                        class="btn btn-outline-secondary">

                        <i class="bi bi-arrow-clockwise"></i>

                        Reset

                    </button>


                    <button
                        type="submit"
                        class="btn btn-primary">

                        <i class="bi bi-laptop"></i>

                        Assign Laptop

                    </button>


                </div>


            </form>


        </div>

    </div>


</div>


</div>

</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>