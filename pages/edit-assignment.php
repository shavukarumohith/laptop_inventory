<?php include("../includes/auth.php"); ?>
<?php

include("../config/database.php");
require_once("../includes/csrf.php");
csrf_verify();

if (!isset($_GET['id']) && !isset($_POST['id'])) {
    die("Assignment ID not found.");
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : (int)$_GET['id'];

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $assigned_date = $_POST['assigned_date'] ?? '';
    $remarks = trim($_POST['remarks'] ?? '');

    if (empty($assigned_date)) {
        $error = "Assignment date is required.";
    } else {
        $stmt = $conn->prepare("
            UPDATE assignments
            SET assigned_date = ?, remarks = ?
            WHERE id = ?
        ");
        $stmt->execute([$assigned_date, $remarks, $id]);
        $message = "Assignment updated successfully.";
    }
}

// Fetch current assignment details to pre-fill the form
$stmt = $conn->prepare("
    SELECT assignments.*, laptops.serial_number, users.employee_name
    FROM assignments
    INNER JOIN laptops ON assignments.laptop_id = laptops.id
    INNER JOIN users ON assignments.user_id = users.id
    WHERE assignments.id = ?
");
$stmt->execute([$id]);
$assignment = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$assignment) {
    die("Assignment not found.");
}

include("../includes/header.php");
?>

<div class="wrapper">
<?php include("../includes/sidebar.php"); ?>

<div class="main-content">
<?php include("../includes/navbar.php"); ?>

<div class="container-fluid mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Edit Assignment</h2>
        <button onclick="history.back()" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </button>
    </div>

    <?php if ($message !== ""): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php if ($error !== ""): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= $assignment['id'] ?>">

                <div class="mb-3">
                    <label class="form-label">Laptop</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($assignment['serial_number']) ?>" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Employee</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($assignment['employee_name']) ?>" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Assignment Date <span class="text-danger">*</span></label>
                    <input type="date" name="assigned_date" class="form-control"
                           value="<?= htmlspecialchars($assignment['assigned_date']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Remarks</label>
                    <textarea name="remarks" class="form-control" rows="4"><?= htmlspecialchars($assignment['remarks']) ?></textarea>
                </div>

                <div class="text-end">
                    <a href="assignments.php" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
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