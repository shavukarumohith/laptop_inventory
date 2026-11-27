<?php include("../includes/auth.php"); ?>
<?php

include("../config/database.php");
require_once("../includes/csrf.php");
csrf_verify();

/*
|--------------------------------------------------------------------------
| Process Return
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $assignment_id = (int)$_POST['assignment_id'];
    $return_date   = $_POST['return_date'];
    $remarks       = trim($_POST['remarks']);

        if ($assignment_id <= 0 || empty($return_date)) {

        $_SESSION['flash'] = ['message' => 'Please select a laptop and return date.', 'type' => 'error'];
        header("Location: add-return.php");
        exit;
    }

    try {

        // Start transaction
        $conn->beginTransaction();

        /*
        |--------------------------------------------------------------------------
        | Get assignment details
        |--------------------------------------------------------------------------
        */

        $stmt = $conn->prepare("
            SELECT
                assignments.laptop_id,
                assignments.user_id,
                laptops.status
            FROM assignments
            INNER JOIN laptops
                ON assignments.laptop_id = laptops.id
            WHERE assignments.id = ?
        ");

        $stmt->execute([$assignment_id]);

        $assignment = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$assignment) {

            throw new Exception("Assignment not found.");
        }

        /*
        |--------------------------------------------------------------------------
        | Check laptop is actually assigned
        |--------------------------------------------------------------------------
        */

        if ($assignment['status'] !== 'Assigned') {

            throw new Exception("This laptop is not currently assigned.");
        }

        /*
        |--------------------------------------------------------------------------
        | Insert return record
        |--------------------------------------------------------------------------
        */

        $stmt = $conn->prepare("
            INSERT INTO returns
            (
                laptop_id,
                user_id,
                return_date,
                remarks
            )
            VALUES (?, ?, ?, ?)
        ");

        $stmt->execute([
            $assignment['laptop_id'],
            $assignment['user_id'],
            $return_date,
            $remarks
        ]);

        /*
        |--------------------------------------------------------------------------
        | Change laptop status to Available
        |--------------------------------------------------------------------------
        */

        $stmt = $conn->prepare("
            UPDATE laptops
            SET status = 'Available'
            WHERE id = ?
        ");

        $stmt->execute([
            $assignment['laptop_id']
        ]);

        /*
|--------------------------------------------------------------------------
| Add Activity Log
|--------------------------------------------------------------------------
*/

// Get laptop and employee details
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
    $assignment['user_id'],
    $assignment['laptop_id']
]);

$logData = $logInfo->fetch(PDO::FETCH_ASSOC);


// Insert activity log
$logStmt = $conn->prepare("
    INSERT INTO activity_logs
        (action, description)
    VALUES
        (?, ?)
");

$logStmt->execute([
    'Laptop Returned',
    "Laptop {$logData['serial_number']} was returned by {$logData['employee_name']} ({$logData['employee_id']})."
]);

        /*
        |--------------------------------------------------------------------------
        | Complete transaction
        |--------------------------------------------------------------------------
        */

                $conn->commit();

        $_SESSION['flash'] = ['message' => 'Laptop returned successfully.', 'type' => 'success'];
        header("Location: returns.php");
        exit;

    } catch (Exception $e) {

        // Rollback if something fails
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }

                $_SESSION['flash'] = ['message' => $e->getMessage(), 'type' => 'error'];
        header("Location: add-return.php");
        exit;
    }
}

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

            <h2 class="fw-bold">Return Laptop</h2>

        </div>

        <button onclick="history.back()" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </button>
    </div>


    <!-- Return Form -->

    <div class="card shadow-sm">

        <div class="card-header bg-primary text-white">

            <h4 class="mb-0">

                <i class="bi bi-arrow-return-left"></i>

                Return Laptop

            </h4>

        </div>


        <div class="card-body">

            <form method="POST" action="">
                <?= csrf_field() ?>


                <!-- Assigned Laptop -->

                <div class="mb-3">

                    <label class="form-label">

                        Assigned Laptop
                        <span class="text-danger">*</span>

                    </label>


                    <select
                        name="assignment_id"
                        class="form-select"
                        required>

                        <option value="">
                            Select Assigned Laptop
                        </option>


                        <?php

                        /*
                        |--------------------------------------------------------------------------
                        | Get currently assigned laptops
                        |--------------------------------------------------------------------------
                        */

                        $stmt = $conn->query("
                            SELECT
                                assignments.id,
                                laptops.serial_number,
                                users.employee_id,
                                users.employee_name
                            FROM assignments

                            INNER JOIN laptops
                                ON assignments.laptop_id = laptops.id

                            INNER JOIN users
                                ON assignments.user_id = users.id

                                                        WHERE laptops.status = 'Assigned'
                              AND assignments.id = (
                                  SELECT MAX(a2.id)
                                  FROM assignments a2
                                  WHERE a2.laptop_id = assignments.laptop_id
                              )

                            ORDER BY assignments.id DESC
                        ");

                        $assignedLaptops =
                            $stmt->fetchAll(PDO::FETCH_ASSOC);

                        ?>


                        <?php foreach ($assignedLaptops as $row): ?>

                            <option value="<?= $row['id']; ?>">

                                <?= htmlspecialchars(
                                    $row['serial_number']
                                ); ?>

                                -
                                <?= htmlspecialchars(
                                    $row['employee_name']
                                ); ?>

                                (<?= htmlspecialchars(
                                    $row['employee_id']
                                ); ?>)

                            </option>

                        <?php endforeach; ?>


                    </select>

                </div>


                <!-- Return Date -->

                <div class="mb-3">

                    <label class="form-label">

                        Return Date
                        <span class="text-danger">*</span>

                    </label>


                    <input
                        type="date"
                        name="return_date"
                        class="form-control"
                        value="<?= date('Y-m-d'); ?>"
                        required>

                </div>


                <!-- Remarks -->

                <div class="mb-3">

                    <label class="form-label">

                        Remarks

                    </label>


                    <textarea
                        name="remarks"
                        class="form-control"
                        rows="4"
                        placeholder="Enter return remarks"></textarea>

                </div>


                <!-- Buttons -->

                <div class="text-end">

                    <a
                        href="returns.php"
                        class="btn btn-secondary">

                        <i class="bi bi-arrow-left"></i>

                        Cancel

                    </a>


                    <button
                        type="submit"
                        class="btn btn-primary">

                        <i class="bi bi-check-circle"></i>

                        Return Laptop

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