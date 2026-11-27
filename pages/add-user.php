<?php include("../includes/auth.php"); ?>
<?php require_role(['Administrator']); ?>

<?php

include("../config/database.php");
require_once("../includes/csrf.php");
csrf_verify();

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $employee_id = trim($_POST['employee_id'] ?? '');
    $employee_name = trim($_POST['employee_name'] ?? '');
    $department = trim($_POST['department'] ?? '');
        $designation = trim($_POST['designation'] ?? '');
    $employment_type = trim($_POST['employment_type'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $status = $_POST['status'] ?? 'Active';


    /* Required field validation */

    if (
        empty($employee_id) ||
        empty($employee_name) ||
        empty($department) ||
        empty($designation) ||
        empty($email) ||
        empty($phone)
    ) {

        $message = "Please fill all required fields.";
        $messageType = "danger";

    }
     /* Employment type validation */

    elseif (!in_array($employment_type, ['Work from Home', 'Work from Office', 'Hybrid'], true)) {

        $message = "Please select an employment type.";
        $messageType = "danger";

    }

    /* Email validation */

    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";
        $messageType = "danger";

    }

    /* Phone validation */

    elseif (!preg_match('/^[0-9]{10}$/', $phone)) {

        $message = "Phone number must contain exactly 10 digits.";
        $messageType = "danger";

    }

    else {

        /* Check duplicate Employee ID */

               $stmt = $conn->prepare("
            SELECT id, deleted_at
            FROM users
            WHERE employee_id = ?
            LIMIT 1
        ");

        $stmt->execute([$employee_id]);
        $existingUser = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($existingUser) {

            $message = !empty($existingUser['deleted_at'])
                ? "An employee with this Employee ID is in the Recycle Bin. Restore them from the Recycle Bin instead."
                : "Employee ID already exists.";
            $messageType = "danger";

        }

        else {

            /* Check duplicate Email */

                        $stmt = $conn->prepare("
                SELECT id, deleted_at
                FROM users
                WHERE email = ?
                LIMIT 1
            ");

            $stmt->execute([$email]);
            $existingEmail = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($existingEmail) {

                $message = !empty($existingEmail['deleted_at'])
                    ? "An employee with this email is in the Recycle Bin. Restore them from the Recycle Bin instead."
                    : "Email address already exists.";
                $messageType = "danger";

            }

            else {

                /* Insert User */

                $sql = "
                    INSERT INTO users
                    (
                        employee_id,
                        employee_name,
                        department,
                        designation,
                        employment_type,
                        email,
                        phone,
                        status
                    )
                    VALUES (?, ?, ?, ?, ?, ?, ?,?)
                    
                ";

                $stmt = $conn->prepare($sql);

                $stmt->execute([
                    $employee_id,
                    $employee_name,
                    $department,
                    $designation,
                    $employment_type,
                    $email,
                    $phone,
                    $status
                ]);
                // Add activity log
$logStmt = $conn->prepare("
    INSERT INTO activity_logs
        (action, description)
    VALUES
        (?, ?)
");

$logStmt->execute([
    'User Added',
    "User {$employee_name} ({$employee_id}) was added successfully."
]);


                                $_SESSION['flash'] = ['message' => 'User added successfully.', 'type' => 'success'];
                header("Location: users.php");
                exit;
            }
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

        <h2 class="fw-bold">Add User</h2>

    </div>

    <button onclick="history.back()" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </button>

</div>
<?php if ($message !== ""): ?>

    <div class="alert alert-<?= $messageType ?> alert-dismissible fade show">

        <?= htmlspecialchars($message) ?>

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert">
        </button>

    </div>

<?php endif; ?>
<div class="card shadow-sm">

    <div class="card-header bg-primary text-white">

        <h4 class="mb-0">

            <i class="bi bi-person-plus"></i>

            Add New User

        </h4>

    </div>

    <div class="card-body">

        <form method="POST" action="">
            <?= csrf_field() ?>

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
    value="<?= htmlspecialchars($employee_id ?? '') ?>"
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
                        value="<?= htmlspecialchars($employee_name ?? '') ?>"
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
                        placeholder="Enter Department"
                        value="<?= htmlspecialchars($department ?? '') ?>"
                        required>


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
                        placeholder="Enter Designation"
                        value="<?= htmlspecialchars($designation ?? '') ?>"
                        required>

                </div>


                                <!-- Employment Type -->

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Employment Type <span class="text-danger">*</span>
                    </label>

                    <select name="employment_type" class="form-select" required>
                        <option value="">Select Employment Type</option>
                        <?php foreach (['Work from Home', 'Work from Office', 'Hybrid'] as $type): ?>
                            <option value="<?= $type ?>" <?= (($employment_type ?? '') === $type) ? 'selected' : '' ?>>
                                <?= $type ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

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
                        placeholder="Enter Email"
                        value="<?= htmlspecialchars($email ?? '') ?>"
                        required>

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
                        placeholder="Enter Phone Number"
                        value="<?= htmlspecialchars($phone ?? '') ?>"
                        required>


                </div>

                <!-- Status -->

                <div class="col-md-6 mb-3">

                    <label class="form-label">

                        Status

                    </label>

                    <select name="status" class="form-select">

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

                    <i class="bi bi-save"></i>

                    Save User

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