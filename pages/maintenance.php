<?php include("../includes/auth.php"); ?>
<?php

require_once '../config/database.php';
require_once '../includes/csrf.php';
csrf_verify();

$message = "";

/* Add Maintenance Record */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $laptop_id = $_POST['laptop_id'];
    $maintenance_date = $_POST['maintenance_date'];
    $issue = $_POST['issue'];
    $action_taken = $_POST['action_taken'];
    $status = $_POST['status'];
    $remarks = $_POST['remarks'];

    try {

        $stmt = $conn->prepare("
            INSERT INTO maintenance
            (laptop_id, maintenance_date, issue, action_taken, status, remarks)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $laptop_id,
            $maintenance_date,
            $issue,
            $action_taken,
            $status,
            $remarks
        ]);

        $_SESSION['flash'] = ['message' => 'Maintenance record added successfully.', 'type' => 'success'];
        header("Location: maintenance.php");
        exit;

    } catch (PDOException $e) {

        error_log("Add Maintenance Error: " . $e->getMessage());
        $_SESSION['flash'] = ['message' => 'Something went wrong while saving. Please try again.', 'type' => 'error'];
        header("Location: maintenance.php");
        exit;

    }
}


/* Get laptops */

$laptopStmt = $conn->query("
    SELECT id, serial_number, manufacturer, model
            FROM laptops
    WHERE deleted_at IS NULL AND status != 'Maintenance'
    ORDER BY id DESC
");

$laptops = $laptopStmt->fetchAll(PDO::FETCH_ASSOC);


/* Get maintenance records */

$stmt = $conn->query("
    SELECT
        maintenance.id,
        maintenance.laptop_id,
        maintenance.maintenance_date,
        maintenance.issue,
        maintenance.action_taken,
        maintenance.status,
        maintenance.remarks,
        laptops.serial_number,
        laptops.manufacturer,
        laptops.model
    FROM maintenance
    INNER JOIN laptops
        ON maintenance.laptop_id = laptops.id
    ORDER BY maintenance.id DESC
");

$records = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once '../includes/header.php';

?>

<?php include("../includes/sidebar.php"); ?>

<div class="main-content">

    <?php include("../includes/navbar.php"); ?>

    <div class="container-fluid mt-4">

                        <h2 class="fw-bold mb-4">Maintenance</h2>

        <?php if ($message): ?>

            <div class="alert alert-info">
                <?= htmlspecialchars($message) ?>
            </div>

        <?php endif; ?>


        <!-- Add Maintenance -->

        <div class="card mb-4">

            <div class="card-header">
                <strong>Add Maintenance Record</strong>
            </div>

            <div class="card-body">

                <form method="POST" action="add-maintenance.php">
                    <?= csrf_field() ?>

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Laptop
                            </label>

                            <select
                                name="laptop_id"
                                class="form-select"
                                required
                            >

                                <option value="">
                                    Select Laptop
                                </option>

                                <?php foreach ($laptops as $laptop): ?>

                                    <option value="<?= $laptop['id'] ?>">

                                        <?= htmlspecialchars($laptop['serial_number']) ?>
                                        -
                                        <?= htmlspecialchars($laptop['manufacturer']) ?>
                                        <?= htmlspecialchars($laptop['model']) ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>


                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Maintenance Date
                            </label>

                            <input
                                type="date"
                                name="maintenance_date"
                                class="form-control"
                                value="<?= date('Y-m-d') ?>"
                                required
                            >

                        </div>


                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Issue
                            </label>

                            <textarea
                                name="issue"
                                class="form-control"
                                rows="3"
                                required
                            ></textarea>

                        </div>


                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Action Taken
                            </label>

                            <textarea
                                name="action_taken"
                                class="form-control"
                                rows="3"
                            ></textarea>

                        </div>


                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Status
                            </label>

                            <select
                                name="status"
                                class="form-select"
                            >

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


                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Remarks
                            </label>

                            <textarea
                                name="remarks"
                                class="form-control"
                                rows="3"
                            ></textarea>

                        </div>

                    </div>


                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Add Maintenance
                    </button>

                </form>

            </div>

        </div>


        <!-- Maintenance Records -->

        <div class="card">

            <div class="card-header">
                <strong>Maintenance Records</strong>
            </div>

            <div class="card-body">

                <?php if (count($records) > 0): ?>

                    <div class="table-responsive">

                        <table class="table table-bordered table-striped">

                            <thead>

                                <tr>

                                    <th>ID</th>
                                    <th>Laptop</th>
                                    <th>Date</th>
                                    <th>Issue</th>
                                    <th>Action Taken</th>
                                    <th>Status</th>
                                    <th>Remarks</th>
                                    <th>Action</th>

                                </tr>
                            </thead>

                            <tbody>

                                <?php $sr = 1; foreach ($records as $row): ?>

    <tr>

        <td>
            <?= $sr++ ?>
        </td>

                                        <td>

                                            <?= htmlspecialchars($row['serial_number']) ?>

                                            <br>

                                            <small>
                                                <?= htmlspecialchars($row['manufacturer']) ?>
                                                <?= htmlspecialchars($row['model']) ?>
                                            </small>

                                        </td>

                                        <td>
                                            <?= htmlspecialchars($row['maintenance_date']) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($row['issue']) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($row['action_taken']) ?>
                                        </td>

                                                                                <td>

                                            <span class="badge bg-info">

                                                <?= htmlspecialchars($row['status']) ?>

                                            </span>

                                        </td>

                                        <td>
                                            <?= htmlspecialchars($row['remarks']) ?>
                                        </td>

                                        <td>
                                            <?php if ($row['status'] !== 'Completed'): ?>
                                                <form action="complete-maintenance.php" method="POST" style="display:inline"
                                                      onsubmit="return confirmDelete(this, 'Mark this maintenance as completed and make the laptop Available again?');">
                                                    <input type="hidden" name="maintenance_id" value="<?= $row['id'] ?>">
                                                    <input type="hidden" name="laptop_id" value="<?= $row['laptop_id'] ?? '' ?>">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-success btn-sm">
                                                        <i class="bi bi-check-circle"></i> Complete
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <span class="text-muted">—</span>
                                            <?php endif; ?>
                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                <?php else: ?>

                    <div class="alert alert-secondary">
                        No maintenance records found.
                    </div>

                <?php endif; ?>

            </div>

        </div>

    </div>

</div>