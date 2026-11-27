<?php include("../includes/auth.php"); ?>
<?php
include("../config/database.php");
require_once("../includes/csrf.php");
include("../includes/header.php");

// Fetch all laptops
// $stmt = $conn->query("SELECT * FROM laptops ORDER BY id DESC");
// $laptops = $stmt->fetchAll(PDO::FETCH_ASSOC);
$search = $_GET['search'] ?? '';
$status = $_GET['status'] ?? '';

$search = $_GET['search'] ?? '';
$status = $_GET['status'] ?? '';

$limit = 3;

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

if ($page < 1) {
    $page = 1;
}

$offset = ($page - 1) * $limit;

$sql = "SELECT * FROM laptops WHERE deleted_at IS NULL";
$countSql = "SELECT COUNT(*) FROM laptops WHERE deleted_at IS NULL";

$params = [];

if (!empty($search)) {

    $sql .= " AND (
        serial_number LIKE ?
        OR manufacturer LIKE ?
        OR model LIKE ?
    )";

    $countSql .= " AND (
        serial_number LIKE ?
        OR manufacturer LIKE ?
        OR model LIKE ?
    )";

    $term = "%$search%";

    $params[] = $term;
    $params[] = $term;
    $params[] = $term;
}

if (!empty($status)) {

    $sql .= " AND status=?";
    $countSql .= " AND status=?";

    $params[] = $status;
}

$countStmt = $conn->prepare($countSql);
$countStmt->execute($params);

$totalRecords = $countStmt->fetchColumn();

$totalPages = ceil($totalRecords / $limit);

$sql .= " ORDER BY id DESC LIMIT $limit OFFSET $offset";

$stmt = $conn->prepare($sql);
$stmt->execute($params);

$totalLaptopsAll = $conn->query("SELECT COUNT(*) FROM laptops WHERE deleted_at IS NULL")->fetchColumn();
$inUseLaptops = $conn->query("SELECT COUNT(*) FROM laptops WHERE deleted_at IS NULL AND status = 'Assigned'")->fetchColumn();
$freeLaptops = $conn->query("SELECT COUNT(*) FROM laptops WHERE deleted_at IS NULL AND status = 'Available'")->fetchColumn();

$laptops = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="wrapper">

    <?php include("../includes/sidebar.php"); ?>

    <div class="main-content">

        <?php include("../includes/navbar.php"); ?>

        <div class="container-fluid mt-4">

    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm" style="background:#eef2ff; color:#3b4faa;">
                <div class="card-body">
                    <h6>Total Laptops</h6>
                    <h2><?= $totalLaptopsAll ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm" style="background:#fff8e6; color:#b8860b;">
                <div class="card-body">
                    <h6>In Use (Assigned)</h6>
                    <h2><?= $inUseLaptops ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm" style="background:#eafaf1; color:#1e8a5f;">
                <div class="card-body">
                    <h6>Free (Available)</h6>
                    <h2><?= $freeLaptops ?></h2>
                </div>
            </div>
        </div>
    </div>

<div class="d-flex justify-content-between align-items-start mb-4">

    <!-- Left: Heading -->
        <div>

        <h2 class="fw-bold mb-1">
            Laptop Management
        </h2>

    </div>

    <!-- Right: Buttons -->
    <div class="d-flex flex-column align-items-end gap-2">

        <!-- Add Laptop -->
        <a href="add-laptop.php" class="btn btn-primary">

            <i class="bi bi-plus-circle"></i>
            Add Laptop

        </a>

        
    </div>

</div>
            <!-- #### -->
            <div class="card shadow-sm">

<div class="card-header bg-white">

    <form method="GET">

        <div class="row align-items-end g-3">

            <!-- Search -->
            <div class="col-lg-5 col-md-12">

                <label class="form-label fw-semibold">Search Laptop</label>

                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Serial Number / Manufacturer / Model"
                    value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">

            </div>

            <!-- Status -->
            <div class="col-lg-3 col-md-6">

                <label class="form-label fw-semibold">Status</label>

                <select name="status" class="form-select">

                    <option value="">All Status</option>

                    <option value="Available"
                        <?= (isset($_GET['status']) && $_GET['status']=="Available") ? "selected" : "" ?>>
                        Available
                    </option>

                    <option value="Assigned"
                        <?= (isset($_GET['status']) && $_GET['status']=="Assigned") ? "selected" : "" ?>>
                        Assigned
                    </option>

                    <option value="Maintenance"
                        <?= (isset($_GET['status']) && $_GET['status']=="Maintenance") ? "selected" : "" ?>>
                        Maintenance
                    </option>

                </select>

            </div>

            <!-- Search Button -->
            <div class="col-lg-2 col-md-3 d-grid">

                <button type="submit" class="btn btn-primary">

                    <i class="bi bi-search"></i>

                    Search

                </button>

            </div>

            <!-- Reset Button -->
            <div class="col-lg-2 col-md-3 d-grid">

                <a href="laptops.php" class="btn btn-outline-secondary">

                    <i class="bi bi-arrow-clockwise"></i>

                    Reset

                </a>

            </div>

        </div>

    </form>

</div>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-primary">

                                <tr>

                    <!-- <th>ID</th> -->
                     <th>S.No</th>
                    <th>Serial Number</th>
                    <th>Manufacturer</th>
                    <th>Model</th>
                    <th>Photo</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th>Action</th>

                </tr>

            </thead>

            <tbody>

<?php
$sr = 1;
?>

<?php foreach($laptops as $row): ?>

                <tr>

                    <!-- <td><?= $row['id']; ?></td> -->
                     <td><?= $sr++; ?></td>

                    <td><a href="view-laptop.php?id=<?= (int)$row['id']; ?>" class="fw-semibold text-decoration-none"><?= htmlspecialchars($row['serial_number']); ?></a></td>

                    <td><?= htmlspecialchars($row['manufacturer']); ?></td>

                                        <td><?= htmlspecialchars($row['model']); ?></td>

                    <td>
                        <?php if (!empty($row['image_front'])): ?>
                            <a href="../assets/uploads/laptops/<?= htmlspecialchars($row['image_front']) ?>" target="_blank">
                                <img src="../assets/uploads/laptops/<?= htmlspecialchars($row['image_front']) ?>"
                                     style="height: 40px; width: 40px; object-fit: cover; border-radius: 6px; margin-right: 4px;">
                            </a>
                        <?php endif; ?>

                        <?php if (!empty($row['image_back'])): ?>
                            <a href="../assets/uploads/laptops/<?= htmlspecialchars($row['image_back']) ?>" target="_blank">
                                <img src="../assets/uploads/laptops/<?= htmlspecialchars($row['image_back']) ?>"
                                     style="height: 40px; width: 40px; object-fit: cover; border-radius: 6px;">
                            </a>
                        <?php endif; ?>

                        <?php if (empty($row['image_front']) && empty($row['image_back'])): ?>
                            <span class="text-muted">—</span>
                        <?php endif; ?>
                    </td>

                    <td><?= htmlspecialchars($row['location']); ?></td>

                    <td>

                        <?php

                        if($row['status']=="Available"){

                            echo '<span class="badge bg-success">Available</span>';

                        }

                        elseif($row['status']=="Assigned"){

                            echo '<span class="badge bg-warning text-dark">Assigned</span>';

                        }

                        else{

                            echo '<span class="badge bg-danger">Maintenance</span>';

                        }

                        ?>

                    </td>

                    <td>

                        <!-- <button class="btn btn-warning btn-sm">

                            <i class="bi bi-pencil-square"></i>

                        </button> -->
                        <a href="view-laptop.php?id=<?= (int)$row['id']; ?>" class="btn btn-info btn-sm text-white" title="View details &amp; history">
    <i class="bi bi-eye"></i>
</a>

                        <a href="edit-laptop.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">

    <i class="bi bi-pencil-square"></i>

</a>

                        <!-- <button class="btn btn-danger btn-sm">

                            <i class="bi bi-trash"></i>

                        </button> -->
                       <form action="delete-laptop.php" method="POST" style="display:inline"
      onsubmit="return confirmDelete(this, 'Are you sure you want to delete this laptop?');">
    <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
    <?= csrf_field() ?>
    <button type="submit" class="btn btn-danger btn-sm">
        <i class="bi bi-trash"></i>
    </button>
</form>

                    </td>

                </tr>

                <?php endforeach; ?>

            </tbody>

        </table>
        <nav class="mt-4">

        <ul class="pagination justify-content-end">

        <?php if($page > 1): ?>

        <li class="page-item">
            <a class="page-link"
               href="?page=<?= $page-1 ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($status) ?>">
                <i class="bi bi-chevron-left"></i> Previous
            </a>
        </li>

        <?php endif; ?>

        <?php for($i=1; $i<=$totalPages; $i++): ?>

        <li class="page-item <?= ($page==$i)?'active':'' ?>">
            <a class="page-link"
               href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($status) ?>">
                <?= $i ?>
            </a>
        </li>

        <?php endfor; ?>

        <?php if($page < $totalPages): ?>

        <li class="page-item">
            <a class="page-link"
               href="?page=<?= $page+1 ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($status) ?>">
                Next <i class="bi bi-chevron-right"></i>
            </a>
        </li>

        <?php endif; ?>

    </ul>

</nav>

    </div>

</div>

</div>

</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>