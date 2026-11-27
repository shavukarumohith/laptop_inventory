<?php include("../includes/auth.php"); ?>
<?php require_role(['Administrator']); ?>
<?php

include("../config/database.php");
require_once("../includes/csrf.php");

// Deleted items (newest first)
$deletedLaptops = $conn->query("
    SELECT id, serial_number, manufacturer, model, deleted_at
    FROM laptops WHERE deleted_at IS NOT NULL
    ORDER BY deleted_at DESC LIMIT 50
")->fetchAll(PDO::FETCH_ASSOC);

$deletedUsers = $conn->query("
    SELECT id, employee_id, employee_name, department, email, deleted_at
    FROM users WHERE deleted_at IS NOT NULL
    ORDER BY deleted_at DESC LIMIT 50
")->fetchAll(PDO::FETCH_ASSOC);

// One block of settings per table: laptops and employees
$sections = [
    'laptop' => [
        'title'   => 'Deleted Laptops',
        'icon'    => 'bi-laptop',
        'empty'   => 'No deleted laptops.',
        'confirm' => 'Permanently delete this laptop and all of its history? This cannot be undone.',
        'rows'    => $deletedLaptops,
        'cols'    => ['Serial Number' => 'serial_number', 'Manufacturer' => 'manufacturer', 'Model' => 'model'],
    ],
    'user' => [
        'title'   => 'Deleted Employees',
        'icon'    => 'bi-people',
        'empty'   => 'No deleted employees.',
        'confirm' => 'Permanently delete this employee and all of their history? This cannot be undone.',
        'rows'    => $deletedUsers,
        'cols'    => ['Employee ID' => 'employee_id', 'Employee Name' => 'employee_name', 'Department' => 'department', 'Email' => 'email'],
    ],
];

include("../includes/header.php");

?>

<div class="wrapper">

    <?php include("../includes/sidebar.php"); ?>

    <div class="main-content">

        <?php include("../includes/navbar.php"); ?>

        <div class="container-fluid mt-4">

            <h2 class="fw-bold mb-1">Recycle Bin</h2>
            <p class="text-muted mb-4">Deleted laptops and employees are kept here. Restore them, or delete them permanently.</p>

            <?php foreach ($sections as $type => $sec): ?>

                <div class="card shadow-sm mb-4">

                    <div class="card-header bg-white">
                        <strong><i class="bi <?= $sec['icon'] ?> me-2"></i><?= $sec['title'] ?> (<?= count($sec['rows']) ?>)</strong>
                    </div>

                    <div class="card-body">

                        <?php if (count($sec['rows']) === 0): ?>

                            <p class="text-muted mb-0"><?= $sec['empty'] ?></p>

                        <?php else: ?>

                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">

                                    <thead class="table-primary">
                                        <tr>
                                            <th>S.No</th>
                                            <?php foreach ($sec['cols'] as $label => $field): ?>
                                                <th><?= $label ?></th>
                                            <?php endforeach; ?>
                                            <th>Deleted On</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php $sr = 1; foreach ($sec['rows'] as $row): ?>
                                            <tr>
                                                <td><?= $sr++ ?></td>
                                                <?php foreach ($sec['cols'] as $field): ?>
                                                    <td><?= htmlspecialchars((string)$row[$field]) ?></td>
                                                <?php endforeach; ?>
                                                <td><?= htmlspecialchars(date('d M Y, h:i A', strtotime($row['deleted_at']))) ?></td>
                                                <td>
                                                    <div class="d-flex gap-2">

                                                        <form action="restore-item.php" method="POST">
                                                            <input type="hidden" name="type" value="<?= $type ?>">
                                                            <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                                                            <?= csrf_field() ?>
                                                            <button type="submit" class="btn btn-success btn-sm">
                                                                <i class="bi bi-arrow-counterclockwise"></i> Restore
                                                            </button>
                                                        </form>

                                                        <form action="purge-item.php" method="POST"
                                                              onsubmit="return confirmDelete(this, '<?= $sec['confirm'] ?>');">
                                                            <input type="hidden" name="type" value="<?= $type ?>">
                                                            <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                                                            <?= csrf_field() ?>
                                                            <button type="submit" class="btn btn-danger btn-sm">
                                                                <i class="bi bi-x-octagon"></i> Delete Permanently
                                                            </button>
                                                        </form>

                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>

                                </table>
                            </div>

                        <?php endif; ?>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>