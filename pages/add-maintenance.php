<?php include("../includes/auth.php"); ?>
<?php

include("../config/database.php");
require_once("../includes/csrf.php");
csrf_verify();

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $laptop_id = (int)$_POST['laptop_id'];
    $maintenance_date = $_POST['maintenance_date'];
    $issue = trim($_POST['issue']);
    $action_taken = trim($_POST['action_taken']);
    $status = $_POST['status'];
    $remarks = trim($_POST['remarks']);

    if ($laptop_id <= 0 || empty($maintenance_date) || empty($issue)) {

        $error = "Please fill all required fields.";

    } else {

        try {

            $conn->beginTransaction();

            /*
             * 1. Insert maintenance record
             */

            $sql = "INSERT INTO maintenance
                    (
                        laptop_id,
                        maintenance_date,
                        issue,
                        action_taken,
                        status,
                        remarks
                    )
                    VALUES (?, ?, ?, ?, ?, ?)";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                $laptop_id,
                $maintenance_date,
                $issue,
                $action_taken,
                $status,
                $remarks
            ]);


        /*
 * 2. Change laptop status to Maintenance
 */

$stmt = $conn->prepare("
    UPDATE laptops
    SET status = 'Maintenance'
    WHERE id = ?
");

$stmt->execute([$laptop_id]);


/*
 * 3. Get laptop details for Activity Log
 */

$logInfo = $conn->prepare("
    SELECT serial_number
    FROM laptops
    WHERE id = ?
");

$logInfo->execute([$laptop_id]);

$logData = $logInfo->fetch(PDO::FETCH_ASSOC);

if (!$logData) {
    throw new Exception("Laptop details not found for Activity Log.");
}


/*
 * 4. Add Activity Log
 */

$logStmt = $conn->prepare("
    INSERT INTO activity_logs
        (action, description)
    VALUES
        (?, ?)
");

$logStmt->execute([
    'Laptop Maintenance',
    "Laptop {$logData['serial_number']} was sent for maintenance. Issue: {$issue}"
]);


/*
 * 5. Save both changes
 */

$conn->commit();

$_SESSION['flash'] = ['message' => 'Maintenance added successfully.', 'type' => 'success'];
header("Location: maintenance.php");
exit;

                } catch (Exception $e) {

    if ($conn->inTransaction()) {
        $conn->rollBack();
    }

    error_log("Add Maintenance Error: " . $e->getMessage());
    $_SESSION['flash'] = ['message' => 'Something went wrong while saving. Please try again.', 'type' => 'error'];
    header("Location: add-maintenance.php");
    exit;
}
    }
}

include("../includes/header.php");

?>

<div class="wrapper">

    <?php include("../includes/sidebar.php"); ?>

    <div class="main-content">

        <?php include("../includes/navbar.php"); ?>

        <div class="container-fluid mt-4">

            <div class="d-flex justify-content-between align-items-center mb-4">

                                                <div>

                    <h2 class="fw-bold">Add Maintenance</h2>

                </div>

                <button onclick="history.back()" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Back
                </button>
            </div>


            <div class="card shadow-sm">

                <div class="card-header bg-primary text-white">

                    <h4 class="mb-0">

                        <i class="bi bi-tools"></i>

                        Add Maintenance

                    </h4>

                </div>


                <div class="card-body">

    <?php if ($error): ?>

        <div class="alert alert-danger">
            <?= htmlspecialchars($error); ?>
        </div>

    <?php endif; ?>

    <form method="POST">
        <?= csrf_field() ?>


                        <!-- Laptop -->

                        <div class="mb-3">

                            <label class="form-label">

                                Select Laptop
                                <span class="text-danger">*</span>

                            </label>

                            <select
                                name="laptop_id"
                                class="form-select"
                                required>

                                <option value="">
                                    Select Laptop
                                </option>

                                <?php

                                $stmt = $conn->query("
                                    SELECT id, serial_number, manufacturer, model
                                    FROM laptops
                                    WHERE deleted_at IS NULL AND status != 'Maintenance'
                                    ORDER BY serial_number ASC
                                ");

                                $laptops = $stmt->fetchAll(PDO::FETCH_ASSOC);

                                foreach ($laptops as $laptop):

                                ?>

                                    <option value="<?= $laptop['id']; ?>">

                                        <?= htmlspecialchars($laptop['serial_number']); ?>

                                        -
                                        <?= htmlspecialchars($laptop['manufacturer']); ?>

                                        <?= htmlspecialchars($laptop['model']); ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>


                        <!-- Maintenance Date -->

                        <div class="mb-3">

                            <label class="form-label">

                                Maintenance Date
                                <span class="text-danger">*</span>

                            </label>

                            <input
                                type="date"
                                name="maintenance_date"
                                class="form-control"
                                value="<?= date('Y-m-d'); ?>"
                                required>

                        </div>


                        <!-- Issue -->

                        <div class="mb-3">

                            <label class="form-label">

                                Issue
                                <span class="text-danger">*</span>

                            </label>

                            <textarea
                                name="issue"
                                class="form-control"
                                rows="4"
                                placeholder="Enter the laptop issue"
                                required></textarea>

                        </div>


                        <!-- Action Taken -->

                        <div class="mb-3">

                            <label class="form-label">

                                Action Taken

                            </label>

                            <textarea
                                name="action_taken"
                                class="form-control"
                                rows="3"
                                placeholder="Enter action taken"></textarea>

                        </div>


                        <!-- Status -->

                        <div class="mb-3">

                            <label class="form-label">

                                Status

                            </label>

                            <select
                                name="status"
                                class="form-select">

                                <option value="Pending">
                                    Pending
                                </option>

                                <option value="In Progress">
                                    In Progress
                                </option>

                                <option value="Completed">
                                    Completed
                                </option>

                            </select>

                        </div>


                        <!-- Remarks -->

                        <div class="mb-3">

                            <label class="form-label">

                                Remarks

                            </label>

                            <textarea
                                name="remarks"
                                class="form-control"
                                rows="3"
                                placeholder="Enter remarks"></textarea>

                        </div>


                        <!-- Buttons -->

                        <div class="text-end">

                            <a
                                href="maintenance.php"
                                class="btn btn-secondary">

                                <i class="bi bi-arrow-left"></i>

                                Cancel

                            </a>


                            <button
                                type="submit"
                                class="btn btn-primary">

                                <i class="bi bi-save"></i>

                                Save Maintenance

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