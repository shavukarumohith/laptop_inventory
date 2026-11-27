<?php include("../includes/auth.php"); ?>
<?php

require_once '../config/database.php';
require_once '../includes/header.php';


// Get summary counts

$totalLaptops = $conn->query("
    SELECT COUNT(*) FROM laptops
    WHERE deleted_at IS NULL
")->fetchColumn();

$availableLaptops = $conn->query("
    SELECT COUNT(*) FROM laptops
    WHERE deleted_at IS NULL AND status = 'Available'
")->fetchColumn();

$assignedLaptops = $conn->query("
    SELECT COUNT(*) FROM laptops
    WHERE deleted_at IS NULL AND status = 'Assigned'
")->fetchColumn();

$maintenanceLaptops = $conn->query("
    SELECT COUNT(*) FROM laptops
    WHERE deleted_at IS NULL AND status = 'Maintenance'
")->fetchColumn();


// Pagination (5 laptops per page)

$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) {
    $page = 1;
}
$totalPages = max(1, (int) ceil($totalLaptops / $limit));
if ($page > $totalPages) {
    $page = $totalPages;
}
$offset = ($page - 1) * $limit;


// Get laptop details

$stmt = $conn->query("
    SELECT
        id,
        serial_number,
        manufacturer,
        model,
        operating_system,
        location,
        status,
        purchase_date,
        warranty_expiry
        FROM laptops
    WHERE deleted_at IS NULL
    ORDER BY id DESC
    LIMIT $limit OFFSET $offset
");

$laptops = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<?php include("../includes/sidebar.php"); ?>

<div class="main-content">

    <?php include("../includes/navbar.php"); ?>

    <div class="container-fluid mt-4">

        <div class="d-flex justify-content-between align-items-center mb-4">

    <h2 class="fw-bold mb-0">
        Reports
    </h2>

           <a href="export-report.php"
       class="btn btn-success">

        <i class="bi bi-download"></i>

        Download Full Report (Excel)

    </a>

    

</div>


        <!-- Summary Cards -->

        <div class="row mb-4">

            <div class="col-md-3 mb-3">

                                <div class="card" style="background:#eef2ff; color:#3b4faa;">

                    <div class="card-body">

                        <h6>Total Laptops</h6>

                        <h2>
                            <?= $totalLaptops ?>
                        </h2>

                    </div>

                </div>

            </div>


            <div class="col-md-3 mb-3">

                 <div class="card" style="background:#eafaf1; color:#1e8a5f;">

                    <div class="card-body">

                        <h6>Available</h6>

                        <h2>
                            <?= $availableLaptops ?>
                        </h2>

                    </div>

                </div>

            </div>


            <div class="col-md-3 mb-3">

                                <div class="card" style="background:#fff8e6; color:#b8860b;">

                    <div class="card-body">

                        <h6>Assigned</h6>

                        <h2>
                            <?= $assignedLaptops ?>
                        </h2>

                    </div>

                </div>

            </div>


            <div class="col-md-3 mb-3">

                                <div class="card" style="background:#fdeeee; color:#c0392b;">

                    <div class="card-body">

                        <h6>Maintenance</h6>

                        <h2>
                            <?= $maintenanceLaptops ?>
                        </h2>

                    </div>

                </div>

            </div>

        </div>


        <!-- Laptop Report -->

        <div class="card">

            <div class="card-header">

                <strong>Laptop Inventory Report</strong>

            </div>


            <div class="card-body">

                <?php if (count($laptops) > 0): ?>

                    <div class="table-responsive">

                        <table class="table table-bordered table-striped">

                            <thead>

                                <tr>

                                    <th>S.No</th>
                                    <th>Serial Number</th>
                                    <th>Manufacturer</th>
                                    <th>Model</th>
                                    <th>Operating System</th>
                                    <th>Location</th>
                                    <th>Status</th>
                                    <th>Purchase Date</th>
                                    <th>Warranty Expiry</th>

                                </tr>

                            </thead>


                            <tbody>

                                <?php $sr = 1; foreach ($laptops as $row): ?>

    <tr>

        <td>
            <?= $sr++ ?>
        </td>

                                        <td>
                                            <?= htmlspecialchars($row['serial_number']) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($row['manufacturer']) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($row['model']) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($row['operating_system']) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($row['location']) ?>
                                        </td>

                                        <td>

                                            <?php if ($row['status'] === 'Available'): ?>

                                                <span class="badge bg-success">
                                                    Available
                                                </span>

                                            <?php elseif ($row['status'] === 'Assigned'): ?>

                                                <span class="badge bg-warning text-dark">
                                                    Assigned
                                                </span>

                                            <?php elseif ($row['status'] === 'Maintenance'): ?>

                                                <span class="badge bg-danger">
                                                    Maintenance
                                                </span>

                                            <?php else: ?>

                                                <span class="badge bg-secondary">
                                                    <?= htmlspecialchars($row['status']) ?>
                                                </span>

                                            <?php endif; ?>

                                        </td>

                                        <td>
                                            <?= htmlspecialchars($row['purchase_date']) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($row['warranty_expiry']) ?>
                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                                        <nav class="mt-3">
                        <ul class="pagination justify-content-end mb-0">

                            <?php if ($page > 1): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?page=<?= $page - 1 ?>">Previous</a>
                                </li>
                            <?php endif; ?>

                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
                                    <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                                </li>
                            <?php endfor; ?>

                            <?php if ($page < $totalPages): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?page=<?= $page + 1 ?>">Next</a>
                                </li>
                            <?php endif; ?>

                        </ul>
                    </nav>

                <?php else: ?>

                    <div class="alert alert-secondary">
                        No laptop records found.
                    </div>

                <?php endif; ?>

            </div>

        </div>

    </div>

</div>