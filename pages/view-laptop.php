<?php include("../includes/auth.php"); ?>
<?php
include("../config/database.php");

$id = (int)($_GET['id'] ?? 0);
$dbError = "";
$laptop  = null;
$history = [];
$current = null;

try {

    $stmt = $conn->prepare("SELECT * FROM laptops WHERE id = ? AND deleted_at IS NULL");
    $stmt->execute([$id]);
    $laptop = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($laptop) {

        // 1) Every assignment of this laptop, oldest first
        $stmt = $conn->prepare("
            SELECT a.id, a.user_id, a.assigned_date, a.remarks AS assign_remarks,
                   u.employee_id, u.employee_name, u.department, u.designation
            FROM assignments a
            LEFT JOIN users u ON u.id = a.user_id
            WHERE a.laptop_id = ?
            ORDER BY a.assigned_date ASC, a.id ASC
        ");
        $stmt->execute([$id]);
        $assignments = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // 2) Every return of this laptop, oldest first
        $stmt = $conn->prepare("SELECT user_id, return_date FROM returns WHERE laptop_id = ? ORDER BY return_date ASC, id ASC");
        $stmt->execute([$id]);
        $returns = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // 3) A return belongs to an assignment only if it is the SAME employee,
        //    on/after the assigned date, and before the next assignment starts.
        //    (Old code ignored the employee, so a same-day return was also
        //    attached to the NEW person.)
        $n = count($assignments);
        foreach ($assignments as $i => $a) {
            $limit = ($i + 1 < $n) ? $assignments[$i + 1]['assigned_date'] : '9999-12-31';
            $a['return_date'] = null;
            foreach ($returns as $k => $r) {
                if ((int)$r['user_id'] === (int)$a['user_id']
                    && $r['return_date'] >= $a['assigned_date']
                    && $r['return_date'] <= $limit) {
                    $a['return_date'] = $r['return_date'];
                    unset($returns[$k]);          // each return is used once
                    break;
                }
            }
            $history[] = $a;
        }
        $history = array_reverse($history);       // newest first

        // 4) Laptop is "Assigned" -> its newest assignment is the one in use.
        if ($laptop['status'] === 'Assigned' && !empty($history)) {
            $history[0]['return_date'] = null;
            $current = $history[0];
        }
    }

} catch (Throwable $e) {
    $dbError = $e->getMessage();
}

if (!$laptop && $dbError === "") {
    $_SESSION['flash'] = ['message' => 'Laptop not found.', 'type' => 'error'];
    header("Location: laptops.php");
    exit;
}

function val($v) {
    return ($v === null || $v === '') ? '—' : htmlspecialchars((string)$v);
}

include("../includes/header.php");
?>

<div class="wrapper">

    <?php include("../includes/sidebar.php"); ?>

    <div class="main-content">

        <?php include("../includes/navbar.php"); ?>

        <div class="container-fluid mt-4">

            <?php if ($dbError !== ""): ?>

                <div class="alert alert-danger">
                    <strong>Could not load laptop details:</strong> <?= htmlspecialchars($dbError) ?>
                </div>
                <a href="laptops.php" class="btn btn-outline-secondary">Back</a>

            <?php else: ?>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold mb-1">Laptop Details</h2>
                    <span class="text-muted"><?= val($laptop['manufacturer']) ?> <?= val($laptop['model']) ?> &middot; <?= val($laptop['serial_number']) ?></span>
                </div>
                <div class="d-flex gap-2">
                    <a href="edit-laptop.php?id=<?= (int)$laptop['id'] ?>" class="btn btn-warning">
                        <i class="bi bi-pencil-square"></i> Edit
                    </a>
                    <a href="laptops.php" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>
                </div>
            </div>

            <div class="row g-4 mb-4">

                <!-- Specifications -->
                <div class="col-lg-8">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-white fw-semibold">Specifications</div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-4"><small class="text-muted d-block">Serial Number</small><?= val($laptop['serial_number']) ?></div>
                                <div class="col-md-4"><small class="text-muted d-block">Manufacturer</small><?= val($laptop['manufacturer']) ?></div>
                                <div class="col-md-4"><small class="text-muted d-block">Model</small><?= val($laptop['model']) ?></div>
                                <div class="col-md-4"><small class="text-muted d-block">Processor</small><?= val($laptop['processor']) ?></div>
                                <div class="col-md-4"><small class="text-muted d-block">RAM</small><?= val($laptop['ram']) ?></div>
                                <div class="col-md-4"><small class="text-muted d-block">Storage</small><?= val($laptop['storage']) ?></div>
                                <div class="col-md-4"><small class="text-muted d-block">Graphics</small><?= val($laptop['graphics']) ?></div>
                                <div class="col-md-4"><small class="text-muted d-block">Operating System</small><?= val($laptop['operating_system']) ?></div>
                                <div class="col-md-4"><small class="text-muted d-block">Location</small><?= val($laptop['location']) ?></div>
                                <div class="col-md-4"><small class="text-muted d-block">Purchase Date</small><?= val($laptop['purchase_date']) ?></div>
                                <div class="col-md-4"><small class="text-muted d-block">Warranty Expiry</small><?= val($laptop['warranty_expiry']) ?></div>
                                <div class="col-md-4">
                                    <small class="text-muted d-block">Status</small>
                                    <?php if ($laptop['status'] === 'Available'): ?>
                                        <span class="badge bg-success">Available</span>
                                    <?php elseif ($laptop['status'] === 'Assigned'): ?>
                                        <span class="badge bg-warning text-dark">Assigned</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger"><?= val($laptop['status']) ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="col-12"><small class="text-muted d-block">Remarks</small><?= val($laptop['remarks']) ?></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Photos + current user -->
                <div class="col-lg-4">
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-white fw-semibold">Photos</div>
                        <div class="card-body d-flex gap-2">
                            <?php foreach (['image_front' => 'Front', 'image_back' => 'Back'] as $col => $label): ?>
                                <?php if (!empty($laptop[$col])): ?>
                                    <a href="../assets/uploads/laptops/<?= htmlspecialchars($laptop[$col]) ?>" target="_blank" class="text-center">
                                        <img src="../assets/uploads/laptops/<?= htmlspecialchars($laptop[$col]) ?>"
                                             style="height:110px;width:110px;object-fit:cover;border-radius:8px;">
                                        <small class="d-block text-muted"><?= $label ?></small>
                                    </a>
                                <?php endif; ?>
                            <?php endforeach; ?>
                            <?php if (empty($laptop['image_front']) && empty($laptop['image_back'])): ?>
                                <span class="text-muted">No photos uploaded.</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="card shadow-sm">
                        <div class="card-header bg-white fw-semibold">Current User</div>
                        <div class="card-body">
                            <?php if ($current): ?>
                                <div class="fw-semibold"><?= val($current['employee_name']) ?></div>
                                <small class="text-muted"><?= val($current['employee_id']) ?> &middot; <?= val($current['department']) ?></small>
                                <div class="mt-2"><small class="text-muted">Since</small> <?= val($current['assigned_date']) ?></div>
                            <?php else: ?>
                                <span class="text-muted">Not assigned to anyone right now.</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Usage history -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold">
                    <i class="bi bi-clock-history"></i> Usage History
                    <span class="badge bg-secondary ms-1"><?= count($history) ?></span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-primary">
                            <tr>
                                <th>S.No</th>
                                <th>Employee ID</th>
                                <th>Employee Name</th>
                                <th>Department</th>
                                <th>Designation</th>
                                <th>Assigned On</th>
                                <th>Returned On</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($history)): ?>
                            <tr><td colspan="8" class="text-center text-muted py-4">This laptop has not been assigned to anyone yet.</td></tr>
                        <?php endif; ?>
                        <?php $sr = 1; foreach ($history as $h): ?>
                            <tr>
                                <td><?= $sr++ ?></td>
                                <td><?= val($h['employee_id']) ?></td>
                                <td><?= val($h['employee_name']) ?></td>
                                <td><?= val($h['department']) ?></td>
                                <td><?= val($h['designation']) ?></td>
                                <td><?= val($h['assigned_date']) ?></td>
                                <td>
                                    <?php if (!empty($h['return_date'])): ?>
                                        <?= htmlspecialchars($h['return_date']) ?>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark">In use</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= val($h['assign_remarks']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <?php endif; ?>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
