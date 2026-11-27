
<?php include("../includes/auth.php"); ?>
<?php require_role(['Administrator']); ?>
<?php

include("../config/database.php");
require_once("../includes/csrf.php");
csrf_verify();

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
    $employment_type = trim($_POST['employment_type'] ?? '');
    $email         = trim($_POST['email']);
    $phone         = trim($_POST['phone']);
    $status        = $_POST['status'];


        // Employment type must be one of the allowed values
    if (!in_array($employment_type, ['Work from Home', 'Work from Office', 'Hybrid'], true)) {
        $_SESSION['flash'] = ['message' => 'Please select an employment type.', 'type' => 'error'];
        header("Location: edit-user.php?id=" . $id);
        exit;
    }


    // Check Employee ID already exists
    $stmt = $conn->prepare("
        SELECT id FROM users
        WHERE employee_id = ?
        AND id != ?
    ");

    $stmt->execute([$employee_id, $id]);

       if ($stmt->fetch()) {

        $_SESSION['flash'] = ['message' => 'Employee ID already exists.', 'type' => 'error'];
        header("Location: edit-user.php?id=" . $id);
        exit;
    }
    // Check Email already exists
if ($email !== '') {

    $stmt = $conn->prepare("
        SELECT id FROM users
        WHERE email = ?
        AND id != ?
    ");

    $stmt->execute([$email, $id]);

        if ($stmt->fetch()) {

        $_SESSION['flash'] = ['message' => 'Email address already exists.', 'type' => 'error'];
        header("Location: edit-user.php?id=" . $id);
        exit;
    }
}

    // Update User
    $sql = "UPDATE users SET
            employee_id=?,
            employee_name=?,
            department=?,
            designation=?,
            employment_type=?,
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
        $employment_type,
        $email,
        $phone,
        $status,
        $id
    ]);
    // Add activity log
$logStmt = $conn->prepare("
    INSERT INTO activity_logs
        (action, description)
    VALUES
        (?, ?)
");

$logStmt->execute([
    'User Updated',
    "User {$employee_name} ({$employee_id}) was updated successfully."
]);

        $_SESSION['flash'] = ['message' => 'User updated successfully.', 'type' => 'success'];
    header("Location: users.php");
    exit;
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

    </div>

    <button onclick="history.back()" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </button>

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
    value="<?= htmlspecialchars($user['employee_id']); ?>"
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
    value="<?= htmlspecialchars($user['employee_name']); ?>"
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
    value="<?= htmlspecialchars($user['department']); ?>">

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
    value="<?= htmlspecialchars($user['designation']); ?>">

                </div>

                                <!-- Employment Type -->

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Employment Type <span class="text-danger">*</span>
                    </label>

                    <select name="employment_type" class="form-select" required>
                        <option value="">Select Employment Type</option>
                        <?php foreach (['Work from Home', 'Work from Office', 'Hybrid'] as $type): ?>
                            <option value="<?= $type ?>" <?= (($user['employment_type'] ?? '') === $type) ? 'selected' : '' ?>>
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
    value="<?= htmlspecialchars($user['email']); ?>">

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
    value="<?= htmlspecialchars($user['phone']); ?>">

                </div>

                <!-- Status -->

                <div class="col-md-6 mb-3">

                    <label class="form-label">

                        Status

                    </label>

                    <select
    name="status"
    class="form-select">

    <option value="Active"
        <?= ($user['status'] === 'Active') ? 'selected' : ''; ?>>
        Active
    </option>

    <option value="Inactive"
        <?= ($user['status'] === 'Inactive') ? 'selected' : ''; ?>>
        Inactive
    </option>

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