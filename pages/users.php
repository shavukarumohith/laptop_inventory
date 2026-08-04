<?php

include("../config/database.php");
include("../includes/header.php");

// Search & Filter
$search = $_GET['search'] ?? '';
$status = $_GET['status'] ?? '';

// Pagination
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

if ($page < 1) {
    $page = 1;
}

$offset = ($page - 1) * $limit;

// SQL Query
$sql = "SELECT * FROM users WHERE 1";
$countSql = "SELECT COUNT(*) FROM users WHERE 1";

$params = [];

if (!empty($search)) {

    $sql .= " AND (
        employee_id LIKE ?
        OR employee_name LIKE ?
    )";

    $countSql .= " AND (
        employee_id LIKE ?
        OR employee_name LIKE ?
    )";

    $term = "%$search%";

    $params[] = $term;
    $params[] = $term;
}

if (!empty($status)) {

    $sql .= " AND status = ?";
    $countSql .= " AND status = ?";

    $params[] = $status;
}

$countStmt = $conn->prepare($countSql);
$countStmt->execute($params);

$totalRecords = $countStmt->fetchColumn();

$totalPages = ceil($totalRecords / $limit);

$sql .= " ORDER BY id DESC LIMIT $limit OFFSET $offset";

$stmt = $conn->prepare($sql);
$stmt->execute($params);

$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<div class="wrapper">

<?php include("../includes/sidebar.php"); ?>

<div class="main-content">

<?php include("../includes/navbar.php"); ?>

<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h2 class="fw-bold">Users Management</h2>

<nav>

<ol class="breadcrumb">

<li class="breadcrumb-item">
<a href="dashboard.php">Dashboard</a>
</li>

<li class="breadcrumb-item active">
Users
</li>

</ol>

</nav>

</div>

<a href="add-user.php" class="btn btn-primary">

<i class="bi bi-plus-circle"></i>

Add User

</a>

</div>
<div class="card shadow-sm">

<div class="card-header bg-white">

<form method="GET">

<div class="row g-3 align-items-end">

<div class="col-md-5">

<label class="form-label">Search</label>

<input
type="text"
name="search"
class="form-control"
placeholder="Employee ID / Employee Name"
value="<?= htmlspecialchars($search); ?>">

</div>

<div class="col-md-3">

<label class="form-label">Status</label>

<select
name="status"
class="form-select">

<option value="">All Status</option>

<option value="Active">Active</option>

<option value="Inactive">Inactive</option>

</select>

</div>

<div class="col-md-2">

<button class="btn btn-primary w-100">

<i class="bi bi-search"></i>

Search

</button>

</div>

<div class="col-md-2">

<a href="users.php"
class="btn btn-secondary w-100">

Reset

</a>

</div>

</div>

</form>

</div>
<div class="card-body">

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-primary">

                <tr>

                    <th>#</th>
                    <th>Employee ID</th>
                    <th>Employee Name</th>
                    <th>Department</th>
                    <th>Designation</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th>Action</th>

                </tr>

            </thead>

            <tbody>

<?php
$sr = ($page - 1) * $limit + 1;
?>

<?php foreach($users as $row): ?>

<tr>

<td><?= $sr++; ?></td>

<td><?= htmlspecialchars($row['employee_id']); ?></td>

<td><?= htmlspecialchars($row['employee_name']); ?></td>

<td><?= htmlspecialchars($row['department']); ?></td>

<td><?= htmlspecialchars($row['designation']); ?></td>

<td><?= htmlspecialchars($row['email']); ?></td>

<td><?= htmlspecialchars($row['phone']); ?></td>

<td>

<?php

if($row['status']=="Active"){

echo '<span class="badge bg-success">Active</span>';

}else{

echo '<span class="badge bg-danger">Inactive</span>';

}

?>

</td>

<td>

<a href="edit-user.php?id=<?= $row['id']; ?>"

class="btn btn-warning btn-sm">

<i class="bi bi-pencil-square"></i>

</a>

<a href="delete-user.php?id=<?= $row['id']; ?>"

class="btn btn-danger btn-sm"

onclick="return confirm('Delete this user?');">

<i class="bi bi-trash"></i>

</a>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

</div>
<div class="card-footer">

<nav>

<ul class="pagination justify-content-center mb-0">

<?php if($page>1): ?>

<li class="page-item">

<a class="page-link"

href="?page=<?= $page-1 ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($status) ?>">

Previous

</a>

</li>

<?php endif; ?>

<?php for($i=1;$i<=$totalPages;$i++): ?>

<li class="page-item <?= ($page==$i)?'active':''; ?>">

<a class="page-link"

href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($status) ?>">

<?= $i ?>

</a>

</li>

<?php endfor; ?>

<?php if($page<$totalPages): ?>

<li class="page-item">

<a class="page-link"

href="?page=<?= $page+1 ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($status) ?>">

Next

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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>