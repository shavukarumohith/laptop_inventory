<?php

include("../includes/auth.php");
include("../config/database.php");
require_once("../includes/csrf.php");
include("../includes/header.php");

// Total Laptops
$totalLaptops = $conn->query("SELECT COUNT(*) FROM laptops WHERE deleted_at IS NULL")->fetchColumn();

// Available Laptops
$available = $conn->query("
    SELECT COUNT(*)
    FROM laptops
    WHERE status = 'Available'
")->fetchColumn();

// Assigned Laptops
$assigned = $conn->query("
    SELECT COUNT(*)
    FROM laptops
    WHERE deleted_at IS NULL AND status = 'Assigned'
")->fetchColumn();

// Maintenance Laptops
$maintenance = $conn->query("
    SELECT COUNT(*)
    FROM laptops
    WHERE deleted_at IS NULL AND status = 'Maintenance'
")->fetchColumn();

// Recent Laptops with current assigned user
$recentStmt = $conn->query("
    SELECT 
        laptops.id,
        laptops.serial_number,
        laptops.manufacturer,
        laptops.model,
        laptops.status,
        laptops.location,
        users.employee_name
    FROM laptops
    LEFT JOIN assignments 
        ON assignments.laptop_id = laptops.id
        
    LEFT JOIN users 
        ON assignments.user_id = users.id
        WHERE laptops.deleted_at IS NULL
        ORDER BY laptops.id DESC
    LIMIT 10
");

$recentLaptops = $recentStmt->fetchAll(PDO::FETCH_ASSOC);

// Total Users
$totalUsers = $conn->query("
        SELECT COUNT(*) FROM users WHERE deleted_at IS NULL
")->fetchColumn();



// Recent Laptop Inventory
$recentStmt = $conn->query("
    SELECT
        laptops.id,
        laptops.serial_number,
        laptops.manufacturer,
        laptops.model,
        laptops.status,
        laptops.location,

        CASE
            WHEN laptops.status = 'Assigned'
            THEN users.employee_name
            ELSE NULL
        END AS employee_name

    FROM laptops

    LEFT JOIN assignments
        ON assignments.id = (
            SELECT MAX(a.id)
            FROM assignments a
            WHERE a.laptop_id = laptops.id
        )

    LEFT JOIN users
        ON assignments.user_id = users.id
    WHERE laptops.deleted_at IS NULL
    ORDER BY laptops.id DESC
    LIMIT 10
");

$recentLaptops = $recentStmt->fetchAll(PDO::FETCH_ASSOC);

// Overdue maintenance (7+ days, not completed)
$overdueStmt = $conn->query("
    SELECT
        maintenance.id,
        maintenance.maintenance_date,
        maintenance.issue,
        maintenance.status,
        laptops.serial_number,
        DATEDIFF(CURDATE(), maintenance.maintenance_date) AS days_open
    FROM maintenance
    INNER JOIN laptops ON maintenance.laptop_id = laptops.id
        WHERE maintenance.status != 'Completed'
    ORDER BY days_open DESC
    LIMIT 10
");
$overdueMaintenance = $overdueStmt->fetchAll(PDO::FETCH_ASSOC);

// Unassigned (available) laptops
$unassignedLaptopsStmt = $conn->query("
    SELECT serial_number, manufacturer, model
    FROM laptops
    WHERE deleted_at IS NULL AND status = 'Available'
    ORDER BY id DESC
    LIMIT 30
");
$unassignedLaptops = $unassignedLaptopsStmt->fetchAll(PDO::FETCH_ASSOC);

// Unassigned (active) employees
$unassignedUsersStmt = $conn->query("
    SELECT employee_id, employee_name, department
    FROM users
        WHERE status = 'Active'
      AND deleted_at IS NULL
      AND id NOT IN (
          SELECT a.user_id
          FROM assignments a
          INNER JOIN laptops l ON a.laptop_id = l.id
          WHERE l.status = 'Assigned'
            AND a.id = (
                SELECT MAX(a2.id)
                FROM assignments a2
                WHERE a2.laptop_id = a.laptop_id
            )
      )
    ORDER BY id DESC
    LIMIT 5
");
$unassignedUsers = $unassignedUsersStmt->fetchAll(PDO::FETCH_ASSOC);

?>
<div class="wrapper">

    <?php include("../includes/sidebar.php"); ?>

    <div class="main-content">

        <?php include("../includes/navbar.php"); ?>

        <div class="container-fluid mt-4">
                        <div class="dashboard-sticky">

            <!-- Dashboard Title -->
            <h2 class="page-title fw-bold mb-4">Dashboard</h2>

            <!-- Dashboard Cards -->
            <div class="row">

                <!-- Total Laptops -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card dashboard-card" style="background:#eef2ff; color:#3b4faa;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6>Total Laptops</h6>
                                    <h2><?= $totalLaptops; ?></h2>
                                </div>
                                <i class="bi bi-laptop display-5"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Available -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card dashboard-card" style="background:#eafaf1; color:#1e8a5f;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6>Available</h6>
                                    <h2><?= $available; ?></h2>
                                </div>
                                <i class="bi bi-check-circle display-5"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Assigned -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card dashboard-card" style="background:#fff8e6; color:#b8860b;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6>Assigned</h6>
                                    <h2><?= $assigned; ?></h2>
                                </div>
                                <i class="bi bi-person-workspace display-5"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Maintenance -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card dashboard-card" style="background:#fdeeee; color:#c0392b;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6>Maintenance</h6>
                                    <h2><?= $maintenance; ?></h2>
                                </div>
                                <i class="bi bi-tools display-5"></i>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

            <!-- Visuals Row -->
            <div class="row mt-4">

                <!-- Pie Chart -->
                <div class="col-lg-4 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-white"><strong>Laptop Status Overview</strong></div>
                        <div class="card-body d-flex justify-content-center">
                            <canvas id="statusPieChart" style="max-height: 260px;"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Overdue Maintenance Timeline -->
                <div class="col-lg-4 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-white"><strong>Laptops in Maintenance</strong></div>
<div class="card-body" style="max-height: 300px; overflow-y: auto;">
                            <?php if (count($overdueMaintenance) > 0): ?>
                                <?php foreach ($overdueMaintenance as $m): ?>
    <?php $isOverdue = (int)$m['days_open'] >= 7; ?>
    <div class="d-flex justify-content-between align-items-center border-start border-3 <?= $isOverdue ? 'border-danger' : 'border-warning' ?> ps-2 mb-3">
        <div>
            <div class="fw-semibold"><?= htmlspecialchars($m['serial_number']) ?></div>
            <small class="text-muted"><?= htmlspecialchars($m['issue']) ?></small>
        </div>
        <span class="badge" style="<?= $isOverdue ? 'background:#fdeeee; color:#c0392b;' : 'background:#fff8e6; color:#b8860b;' ?>">
            <?= (int)$m['days_open'] === 0 ? 'Today' : (int)$m['days_open'] . 'd' ?><?= $isOverdue ? ' · overdue' : '' ?>
        </span>
    </div>
<?php endforeach; ?>
                            <?php else: ?>
                                <p class="text-muted mb-0">No overdue maintenance</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                                <!-- Unassigned Lists -->
                <div class="col-lg-4 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-white"><strong>Unassigned</strong></div>
                        <div class="card-body">

                            <h6 class="text-muted mb-2">Laptops (<?= (int)$available ?>)</h6>
                            <?php if (count($unassignedLaptops) > 0): ?>
                                <?php $scrollL = count($unassignedLaptops) > 1; ?>
                                <div class="auto-scroll">
                                    <div class="<?= $scrollL ? 'auto-scroll-inner' : '' ?>" style="--dur: <?= count($unassignedLaptops) * 3 ?>s;">
                                        <?php for ($pass = 0; $pass < ($scrollL ? 2 : 1); $pass++): ?>
                                            <?php foreach ($unassignedLaptops as $l): ?>
                                                <div class="auto-scroll-item">
                                                    <?= htmlspecialchars($l['serial_number']) ?> —
                                                    <?= htmlspecialchars($l['manufacturer']) ?> <?= htmlspecialchars($l['model']) ?>
                                                </div>
                                            <?php endforeach; ?>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                            <?php else: ?>
                                <p class="text-muted small">None</p>
                            <?php endif; ?>

                            <hr>

                            <h6 class="text-muted mb-2">Employees (<?= count($unassignedUsers) ?>)</h6>
                            <?php if (count($unassignedUsers) > 0): ?>
                                <?php $scrollU = count($unassignedUsers) > 3; ?>
                                <div class="auto-scroll">
                                    <div class="<?= $scrollU ? 'auto-scroll-inner' : '' ?>" style="--dur: <?= count($unassignedUsers) * 3 ?>s;">
                                        <?php for ($pass = 0; $pass < ($scrollU ? 2 : 1); $pass++): ?>
                                            <?php foreach ($unassignedUsers as $u): ?>
                                                <div class="auto-scroll-item">
                                                    <?= htmlspecialchars($u['employee_name']) ?>
                                                    (<?= htmlspecialchars($u['employee_id']) ?>)
                                                </div>
                                            <?php endforeach; ?>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                            <?php else: ?>
                                <p class="text-muted small">None</p>
                            <?php endif; ?>

                        </div>
                    </div>
                </div>

            </div>

            <!-- Recent Laptop Inventory -->
            <div class="card mt-4 shadow-sm">

                <div class="card-header bg-white">

                    <div class="d-flex justify-content-between align-items-center flex-wrap">

                                                <h4 class="mb-2">Recent Laptop Inventory</h4>

                    </div>

                </div>

                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table table-hover align-middle">

                            <thead class="table-primary">

                                <tr>

                                    <th>S.No</th>

                                    <th>Serial Number</th>

                                    <th>Brand</th>

                                    <th>Model</th>

                                    <th>User</th>

                                    <th>Status</th>

                                    <th>Location</th>

                                    <th>Action</th>

                                </tr>

                            </thead>

                            <tbody>

    <?php if (count($recentLaptops) > 0): ?>

        <?php foreach ($recentLaptops as $index => $laptop): ?>

            <tr>

                <td><?= $index + 1; ?></td>

                <td>
                    <?= htmlspecialchars($laptop['serial_number']); ?>
                </td>

                <td>
                    <?= htmlspecialchars($laptop['manufacturer']); ?>
                </td>

                <td>
                    <?= htmlspecialchars($laptop['model']); ?>
                </td>

                <td>

                    <?php if ($laptop['status'] === 'Assigned' && !empty($laptop['employee_name'])): ?>

                        <?= htmlspecialchars($laptop['employee_name']); ?>

                    <?php else: ?>

                        <span class="text-muted">—</span>

                    <?php endif; ?>

                </td>

                <td>

                    <?php if ($laptop['status'] === 'Available'): ?>

                        <span class="badge bg-success">
                            Available
                        </span>

                    <?php elseif ($laptop['status'] === 'Assigned'): ?>

                        <span class="badge bg-warning text-dark">
                            Assigned
                        </span>

                    <?php elseif ($laptop['status'] === 'Maintenance'): ?>

                        <span class="badge bg-danger">
                            Maintenance
                        </span>

                    <?php else: ?>

                        <span class="badge bg-secondary">
                            <?= htmlspecialchars($laptop['status']); ?>
                        </span>

                    <?php endif; ?>

                </td>

                <td>
                    <?= htmlspecialchars($laptop['location']); ?>
                </td>

                <td>

                    <a href="edit-laptop.php?id=<?= $laptop['id']; ?>"
                       class="btn btn-warning btn-sm">

                        <i class="bi bi-pencil-square"></i>

                    </a>

                                                                        <form action="delete-laptop.php" method="POST" style="display:inline"
                      onsubmit="return confirmDelete(this, 'Are you sure you want to delete this laptop?');">
                    <input type="hidden" name="id" value="<?= (int)$laptop['id'] ?>">
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>

                </td>

            </tr>

        <?php endforeach; ?>

    <?php else: ?>

        <tr>

            <td colspan="8" class="text-center text-muted">

                No laptops found.

            </td>

        </tr>

    <?php endif; ?>

</tbody>

                        </table>

                    </div>

                  

                </div>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
new Chart(document.getElementById('statusPieChart'), {
    type: 'doughnut',
    data: {
        labels: ['Available', 'Assigned', 'Maintenance'],
        datasets: [{
            data: [<?= (int)$available ?>, <?= (int)$assigned ?>, <?= (int)$maintenance ?>],
            backgroundColor: ['#1e8a5f', '#b8860b', '#c0392b']
        }]
    },
    options: {
        plugins: { legend: { position: 'bottom' } }
    }
});
</script>

</body>
</html>