<?php

include("../config/database.php");
// Save Assignment
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $laptop_id     = $_POST['laptop_id'];
    $user_id       = $_POST['user_id'];
    $assigned_date = $_POST['assigned_date'];
    $remarks       = trim($_POST['remarks']);

    // Check if laptop is already assigned
    $check = $conn->prepare("SELECT status FROM laptops WHERE id = ?");
    $check->execute([$laptop_id]);

    $laptop = $check->fetch(PDO::FETCH_ASSOC);

    if ($laptop['status'] != "Available") {

        echo "<script>
                alert('This laptop is already assigned.');
              </script>";

    } else {

        // Insert assignment
        $sql = "INSERT INTO assignments
                (laptop_id, user_id, assigned_date, remarks)
                VALUES (?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            $laptop_id,
            $user_id,
            $assigned_date,
            $remarks
        ]);

        // Update laptop status
        $update = $conn->prepare("UPDATE laptops SET status='Assigned' WHERE id=?");
        $update->execute([$laptop_id]);

        echo "<script>
                alert('Laptop Assigned Successfully');
                window.location='assignments.php';
              </script>";
    }
}

// Get Available Laptops
$laptopStmt = $conn->query("
SELECT id, serial_number
FROM laptops
WHERE status='Available'
ORDER BY serial_number
");

$laptops = $laptopStmt->fetchAll(PDO::FETCH_ASSOC);

// Get Active Users
$userStmt = $conn->query("
SELECT id, employee_name
FROM users
WHERE status='Active'
ORDER BY employee_name
");

$users = $userStmt->fetchAll(PDO::FETCH_ASSOC);

include("../includes/header.php");

?>
<div class="wrapper">

<?php include("../includes/sidebar.php"); ?>

<div class="main-content">

<?php include("../includes/navbar.php"); ?>

<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2 class="fw-bold">Assign Laptop</h2>

        <nav>

            <ol class="breadcrumb">

                <li class="breadcrumb-item">
                    <a href="dashboard.php">Dashboard</a>
                </li>

                <li class="breadcrumb-item">
                    <a href="assignments.php">Assignments</a>
                </li>

                <li class="breadcrumb-item active">
                    Assign Laptop
                </li>

            </ol>

        </nav>

    </div>

</div>
<div class="card shadow-sm">

<div class="card-header bg-primary text-white">

<h4 class="mb-0">

<i class="bi bi-person-check"></i>

Assign Laptop

</h4>

</div>

<div class="card-body">

<form method="POST">

<div class="row">
    <div class="col-md-6 mb-3">

<label class="form-label">

Laptop

</label>

<select
name="laptop_id"
class="form-select"
required>

<option value="">Select Laptop</option>

<?php foreach($laptops as $laptop): ?>

<option value="<?= $laptop['id']; ?>">

<?= htmlspecialchars($laptop['serial_number']); ?>

</option>

<?php endforeach; ?>

</select>

</div>
<div class="col-md-6 mb-3">

<label class="form-label">

Employee

</label>

<select
name="user_id"
class="form-select"
required>

<option value="">Select Employee</option>

<?php foreach($users as $user): ?>

<option value="<?= $user['id']; ?>">

<?= htmlspecialchars($user['employee_name']); ?>

</option>

<?php endforeach; ?>

</select>

</div>
<div class="col-md-6 mb-3">

<label class="form-label">

Assigned Date

</label>

<input
type="date"
name="assigned_date"
class="form-control"
value="<?= date('Y-m-d'); ?>"
required>

</div>
<div class="col-md-6 mb-3">

<label class="form-label">

Remarks

</label>

<input
type="text"
name="remarks"
class="form-control"
placeholder="Optional">

</div>
<div class="col-12 text-end">

<button
type="submit"
class="btn btn-primary">

<i class="bi bi-check-circle"></i>

Assign Laptop

</button>

</div>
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