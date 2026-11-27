<?php include("../includes/auth.php"); ?>
<?php

include("../config/database.php");
require_once("../includes/csrf.php");
csrf_verify();

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $assignment_id = (int)($_POST['assignment_id'] ?? 0);
    $new_user_id = (int)($_POST['new_user_id'] ?? 0);
    $transfer_date = $_POST['transfer_date'] ?? '';
    $remarks = trim($_POST['remarks'] ?? '');

    if ($assignment_id <= 0 || $new_user_id <= 0 || empty($transfer_date)) {

        $error = "Please fill all required fields.";

    } else {

        try {

            $conn->beginTransaction();

            // Get the current assignment + laptop details
            $stmt = $conn->prepare("
                SELECT
                    assignments.laptop_id,
                    assignments.user_id AS old_user_id,
                    laptops.status,
                    laptops.serial_number
                FROM assignments
                INNER JOIN laptops ON assignments.laptop_id = laptops.id
                WHERE assignments.id = ?
            ");
            $stmt->execute([$assignment_id]);
            $current = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$current) {
                throw new Exception("Assignment not found.");
            }

            if ($current['status'] !== 'Assigned') {
                throw new Exception("This laptop is not currently assigned.");
            }

            if ((int)$current['old_user_id'] === $new_user_id) {
                throw new Exception("New employee must be different from the current holder.");
            }

            // Confirm new employee is active
            $stmt = $conn->prepare("SELECT id, employee_name, employee_id FROM users WHERE id = ? AND status = 'Active'");
            $stmt->execute([$new_user_id]);
            $newUser = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$newUser) {
                throw new Exception("Selected employee is not active or not found.");
            }

            // Close out the old assignment as a "return"
            $stmt = $conn->prepare("
                INSERT INTO returns (laptop_id, user_id, return_date, remarks)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([
                $current['laptop_id'],
                $current['old_user_id'],
                $transfer_date,
                'Transferred to another employee. ' . $remarks
            ]);

            // Create the new assignment
            $stmt = $conn->prepare("
                INSERT INTO assignments (laptop_id, user_id, assigned_date, remarks)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([
                $current['laptop_id'],
                $new_user_id,
                $transfer_date,
                $remarks
            ]);

            // Laptop stays 'Assigned' — no status change needed

            // Log it
            $stmt = $conn->prepare("
                INSERT INTO activity_logs (action, description)
                VALUES (?, ?)
            ");
            $stmt->execute([
                'Laptop Transferred',
                "Laptop {$current['serial_number']} was transferred to {$newUser['employee_name']} ({$newUser['employee_id']})."
            ]);

            $conn->commit();

            $_SESSION['flash'] = ['message' => 'Laptop transferred successfully.', 'type' => 'success'];
            header("Location: transfers.php");
            exit;

        } catch (Exception $e) {

            if ($conn->inTransaction()) {
                $conn->rollBack();
            }

            $error = $e->getMessage();
        }
    }
}

// Currently assigned laptops (with current holder)
$stmt = $conn->query("
    SELECT
                assignments.id AS assignment_id,
        assignments.user_id AS holder_id,
        laptops.serial_number,
        laptops.manufacturer,
        laptops.model,
        users.employee_name
    FROM assignments
    INNER JOIN laptops ON assignments.laptop_id = laptops.id
    INNER JOIN users ON assignments.user_id = users.id
    WHERE laptops.status = 'Assigned'
      AND assignments.id = (
          SELECT MAX(a2.id) FROM assignments a2 WHERE a2.laptop_id = assignments.laptop_id
      )
    ORDER BY assignments.id DESC
");
$assignedLaptops = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Active employees (for the "transfer to" dropdown)
$stmt = $conn->query("
    SELECT id, employee_id, employee_name, department
    FROM users
        WHERE deleted_at IS NULL AND status = 'Active'
    ORDER BY employee_name ASC
");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Recent transfer history
$stmt = $conn->query("
    SELECT description
    FROM activity_logs
    WHERE action = 'Laptop Transferred'
    ORDER BY id DESC
    LIMIT 10
");
$transferHistory = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Full assignment history per laptop (who used it, when, and when returned)
$stmt = $conn->query("
    SELECT
        laptops.serial_number,
        laptops.manufacturer,
        laptops.model,
        users.employee_name,
        users.employee_id,
        assignments.assigned_date,
        (
            SELECT MIN(r.return_date)
            FROM returns r
            WHERE r.laptop_id = assignments.laptop_id
              AND r.user_id = assignments.user_id
              AND r.return_date >= assignments.assigned_date
        ) AS return_date
    FROM assignments
    INNER JOIN laptops ON assignments.laptop_id = laptops.id
    INNER JOIN users ON assignments.user_id = users.id
    ORDER BY laptops.serial_number ASC, assignments.assigned_date DESC
");
$fullHistory = $stmt->fetchAll(PDO::FETCH_ASSOC);



include("../includes/header.php");

?>

<div class="wrapper">

    <?php include("../includes/sidebar.php"); ?>

    <div class="main-content">

        <?php include("../includes/navbar.php"); ?>

        <div class="container-fluid mt-4">

                                    <h2 class="fw-bold mb-4">Transfer Laptop</h2>

            <?php if ($error !== ""): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <div class="card shadow-sm mb-4">

                <div class="card-header bg-white">
                    <strong>New Transfer</strong>
                </div>

                <div class="card-body">

                    <?php if (count($assignedLaptops) === 0): ?>

                        <p class="text-muted mb-0">No laptops are currently assigned, so there's nothing to transfer.</p>

                    <?php else: ?>

                        <form method="POST">
                            <?= csrf_field() ?>

                            <div class="row">

                                                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Currently Assigned Laptop <span class="text-danger">*</span></label>
                                    <select name="assignment_id" id="assignmentSelect" class="form-select" required>
                                        <option value="">Select Laptop</option>
                                        <?php foreach ($assignedLaptops as $a): ?>
                                            <option value="<?= $a['assignment_id'] ?>" data-holder="<?= (int)$a['holder_id'] ?>">
                                                <?= htmlspecialchars($a['serial_number']) ?> —
                                                <?= htmlspecialchars($a['manufacturer']) ?> <?= htmlspecialchars($a['model']) ?>
                                                (currently with <?= htmlspecialchars($a['employee_name']) ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Transfer To <span class="text-danger">*</span></label>
                                    <select name="new_user_id" id="newUserSelect" class="form-select" required>
                                        <option value="">Select New Employee</option>
                                        <?php foreach ($users as $u): ?>
                                            <option value="<?= $u['id'] ?>" data-user-id="<?= $u['id'] ?>">
                                                <?= htmlspecialchars($u['employee_id']) ?> —
                                                <?= htmlspecialchars($u['employee_name']) ?>
                                                <?php if (!empty($u['department'])): ?> — <?= htmlspecialchars($u['department']) ?><?php endif; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Transfer Date <span class="text-danger">*</span></label>
                                    <input type="date" name="transfer_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Remarks</label>
                                    <input type="text" name="remarks" class="form-control" placeholder="Reason for transfer (optional)">
                                </div>

                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-arrow-left-right"></i>
                                Transfer Laptop
                            </button>

                        </form>

                    <?php endif; ?>

                </div>

            </div>

             <div class="card shadow-sm mb-4">

                <div class="card-header bg-white">
                    <strong>Recent Transfers</strong>
                </div>

                <div class="card-body">

                    <?php if (count($transferHistory) === 0): ?>

                        <p class="text-muted mb-0">No transfers yet.</p>

                    <?php else: ?>

                        <ul class="list-unstyled mb-0">
                            <?php foreach ($transferHistory as $t): ?>
                                <li class="mb-2 pb-2 border-bottom">
                                    <?= htmlspecialchars($t['description']) ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>

                    <?php endif; ?>

                </div>

            </div>

                       <div class="card shadow-sm">

                <div class="card-header bg-white">
                    <strong>Full Assignment History (Who Used Each Laptop)</strong>
                </div>

                <div class="card-body">

                    <input type="text" id="historySearchBox" class="form-control mb-3"
                           placeholder="Search by Laptop Serial Number or Employee Name">

                                        <?php if (count($fullHistory) === 0): ?>

                        <p class="text-muted mb-0">No assignment history yet.</p>

                    <?php else: ?>

                        <div class="table-responsive">

                            <table class="table table-hover align-middle">

                                <thead class="table-primary">
                                    <tr>
                                        <th>Laptop</th>
                                        <th>Employee</th>
                                        <th>Assigned On</th>
                                        <th>Returned/Transferred On</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>

                                                                <tbody id="historyTableBody">
                                    <?php foreach ($fullHistory as $h): ?>
                                        <tr>
                                            <td>
                                                <?= htmlspecialchars($h['serial_number']) ?>
                                                <br>
                                                <small class="text-muted">
                                                    <?= htmlspecialchars($h['manufacturer']) ?> <?= htmlspecialchars($h['model']) ?>
                                                </small>
                                            </td>
                                            <td>
                                                <?= htmlspecialchars($h['employee_name']) ?>
                                                (<?= htmlspecialchars($h['employee_id']) ?>)
                                            </td>
                                            <td><?= htmlspecialchars($h['assigned_date']) ?></td>
                                            <td><?= $h['return_date'] ? htmlspecialchars($h['return_date']) : '—' ?></td>
                                            <td>
                                                <?php if ($h['return_date']): ?>
                                                    <span class="badge bg-secondary">Past Holder</span>
                                                <?php else: ?>
                                                    <span class="badge" style="background:#eafaf1; color:#1e8a5f;">Current Holder</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>

                            </table>

                        </div>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.getElementById('assignmentSelect').addEventListener('change', function () {
    const holderId = this.options[this.selectedIndex].dataset.holder;
    const userSelect = document.getElementById('newUserSelect');

    Array.from(userSelect.options).forEach(function (opt) {
        if (opt.dataset.userId === holderId) {
            opt.disabled = true;
            opt.textContent = opt.textContent + ' (current holder)';
        } else {
            opt.disabled = false;
        }
    });

    userSelect.value = '';
});
</script>

<script>
document.getElementById('historySearchBox').addEventListener('input', function () {
    const term = this.value.toLowerCase();
    const rows = document.querySelectorAll('#historyTableBody tr');

    rows.forEach(function (row) {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(term) ? '' : 'none';
    });
});
</script>

</body>
</html>