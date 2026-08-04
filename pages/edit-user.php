<?php

include("../config/database.php");

if (!isset($_GET['id'])) {
    die("User ID not found.");
}

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("User not found.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $employee_id   = trim($_POST['employee_id']);
    $employee_name = trim($_POST['employee_name']);
    $department    = trim($_POST['department']);
    $designation   = trim($_POST['designation']);
    $email         = trim($_POST['email']);
    $phone         = trim($_POST['phone']);
    $status        = $_POST['status'];

    $sql = "UPDATE users SET
            employee_id=?,
            employee_name=?,
            department=?,
            designation=?,
            email=?,
            phone=?,
            status=?
            WHERE id=?";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        $employee_id,
        $employee_name,
        $department,
        $designation,
        $email,
        $phone,
        $status,
        $id
    ]);

    echo "<script>
        alert('User Updated Successfully');
        window.location='users.php';
    </script>";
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

        <h2 class="fw-bold">Edit User</h2>

        <nav>

            <ol class="breadcrumb">

                <li class="breadcrumb-item">
                    <a href="dashboard.php">Dashboard</a>
                </li>

                <li class="breadcrumb-item">
                    <a href="users.php">Users</a>
                </li>

                <li class="breadcrumb-item active">
                    Edit User
                </li>

            </ol>

        </nav>

    </div>

</div>
<div class="card shadow-sm">

    <div class="card-header bg-primary text-white">

        <h4 class="mb-0">

            <i class="bi bi-person-plus"></i>

            Edit User

        </h4>

    </div>

    <div class="card-body">

        <form method="POST" action="">

            <div class="row">

                <!-- Employee ID -->

                <div class="col-md-6 mb-3">

                    <label class="form-label">

                        Employee ID <span class="text-danger">*</span>

                    </label>

                    <input
                        type="text"
                        name="employee_id"
                        class="form-control"
                        placeholder="Enter Employee ID"
                        required>

                </div>

                <!-- Employee Name -->

                <div class="col-md-6 mb-3">

                    <label class="form-label">

                        Employee Name <span class="text-danger">*</span>

                    </label>

                    <input
                        type="text"
                        name="employee_name"
                        class="form-control"
                        placeholder="Enter Employee Name"
                        required>

                </div>

                <!-- Department -->

                <div class="col-md-6 mb-3">

                    <label class="form-label">

                        Department

                    </label>

                    <input
                        type="text"
                        name="department"
                        class="form-control"
                        placeholder="Enter Department">

                </div>

                <!-- Designation -->

                <div class="col-md-6 mb-3">

                    <label class="form-label">

                        Designation

                    </label>

                    <input
                        type="text"
                        name="designation"
                        class="form-control"
                        placeholder="Enter Designation">

                </div>

                <!-- Email -->

                <div class="col-md-6 mb-3">

                    <label class="form-label">

                        Email

                    </label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="Enter Email">

                </div>

                <!-- Phone -->

                <div class="col-md-6 mb-3">

                    <label class="form-label">

                        Phone

                    </label>

                    <input
                        type="text"
                        name="phone"
                        class="form-control"
                        placeholder="Enter Phone Number">

                </div>

                <!-- Status -->

                <div class="col-md-6 mb-3">

                    <label class="form-label">

                        Status

                    </label>

                    <select
                        name="status"
                        class="form-select">

                        <option value="Active">Active</option>

                        <option value="Inactive">Inactive</option>

                    </select>

                </div>

            </div>

            <div class="text-end">

                <button
                    type="reset"
                    class="btn btn-secondary">

                    <i class="bi bi-arrow-clockwise"></i>

                    Reset

                </button>

                <button
                    type="submit"
                    class="btn btn-primary">

                    <!-- <i class="bi bi-save"></i> -->
                     <i class="bi bi-pencil-square"></i>

                    Update User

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