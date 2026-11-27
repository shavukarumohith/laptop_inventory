<?php include("../includes/auth.php"); ?>

<?php

include("../config/database.php");
require_once("../includes/csrf.php");
include("../includes/header.php");

// Search
$search = $_GET['search'] ?? '';

// Pagination
$limit = 5;

$page = isset($_GET['page'])
    ? (int)$_GET['page']
    : 1;

if ($page < 1) {
    $page = 1;
}

$offset = ($page - 1) * $limit;


// Main Query
$sql = "SELECT
            returns.id,
            laptops.serial_number,
            users.employee_name,
            returns.return_date,
            returns.remarks

        FROM returns

        INNER JOIN laptops
            ON returns.laptop_id = laptops.id

        INNER JOIN users
            ON returns.user_id = users.id

        WHERE 1";


// Count Query
$countSql = "SELECT COUNT(*)

             FROM returns

             INNER JOIN laptops
                 ON returns.laptop_id = laptops.id

             INNER JOIN users
                 ON returns.user_id = users.id

             WHERE 1";


$params = [];


// Search
if (!empty($search)) {

    $sql .= " AND (
        laptops.serial_number LIKE ?
        OR users.employee_name LIKE ?
    )";

    $countSql .= " AND (
        laptops.serial_number LIKE ?
        OR users.employee_name LIKE ?
    )";

    $term = "%$search%";

    $params[] = $term;
    $params[] = $term;
}


// Total Records
$countStmt = $conn->prepare($countSql);

$countStmt->execute($params);

$totalRecords = $countStmt->fetchColumn();

$totalPages = ceil($totalRecords / $limit);


// Main Query
$sql .= "
    ORDER BY returns.id DESC
    LIMIT $limit
    OFFSET $offset
";


$stmt = $conn->prepare($sql);

$stmt->execute($params);

$returns = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>


<div class="wrapper">


    <?php include("../includes/sidebar.php"); ?>


    <div class="main-content">


        <?php include("../includes/navbar.php"); ?>


        <div class="container-fluid mt-4">


            <!-- Page Heading -->

            <div class="d-flex justify-content-between align-items-center mb-4">

                                <div>

                    <h2 class="fw-bold">
                        Returns
                    </h2>

                </div>


                <a
                    href="add-return.php"
                    class="btn btn-primary">

                    <i class="bi bi-arrow-return-left"></i>

                    Return Laptop

                </a>

               

            </div>



            <!-- Search -->

            <div class="card shadow-sm mb-4">


                <div class="card-header bg-white">


                    <form method="GET">


                        <div class="row g-3 align-items-end">


                            <div class="col-md-8">


                                <label class="form-label fw-semibold">

                                    Search

                                </label>


                                <input
                                    type="text"
                                    name="search"
                                    class="form-control"
                                    placeholder="Search by Laptop Serial Number or Employee Name"
                                    value="<?= htmlspecialchars($search); ?>">


                            </div>



                            <div class="col-md-2">


                                <button
                                    type="submit"
                                    class="btn btn-primary w-100">

                                    <i class="bi bi-search"></i>

                                    Search

                                </button>


                            </div>



                            <div class="col-md-2">


                                <a
                                    href="returns.php"
                                    class="btn btn-secondary w-100">

                                    Reset

                                </a>


                            </div>


                        </div>


                    </form>


                </div>


            </div>



            <!-- Returns Table -->

            <div class="card shadow-sm">


                <div class="card-body">


                    <div class="table-responsive">


                        <table class="table table-hover align-middle">


                            <thead class="table-primary">


                                <tr>

                                    <th>S.No</th>

                                    <th>Serial Number</th>

                                    <th>Employee</th>

                                    <th>Return Date</th>

                                    <th>Remarks</th>

                                    <th>Status</th>

                                    <th>Action</th>

                                </tr>


                            </thead>



                            <tbody>


                                <?php

                                $sr = 1;

                                ?>


                                <?php if (!empty($returns)): ?>


                                    <?php foreach ($returns as $row): ?>


                                        <tr>


                                            <td>

                                                <?= $sr++; ?>

                                            </td>


                                            <td>

                                                <?= htmlspecialchars(
                                                    $row['serial_number']
                                                ); ?>

                                            </td>


                                            <td>

                                                <?= htmlspecialchars(
                                                    $row['employee_name']
                                                ); ?>

                                            </td>


                                            <td>

                                                <?= htmlspecialchars(
                                                    $row['return_date']
                                                ); ?>

                                            </td>


                                            <td>

                                                <?= htmlspecialchars(
                                                    $row['remarks'] ?? ''
                                                ); ?>

                                            </td>


                                            <td>

                                                <span class="badge bg-success">

                                                    Returned

                                                </span>

                                            </td>


                                            <td>

                                                <a
                                                                                                    <form action="delete-return.php" method="POST" style="display:inline"
                                                      onsubmit="return confirmDelete(this, 'Delete this return record?');">
                                                    <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-danger btn-sm">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>

                                            </td>


                                        </tr>


                                    <?php endforeach; ?>


                                <?php else: ?>


                                    <tr>

                                        <td
                                            colspan="7"
                                            class="text-center text-muted py-4">

                                            No return records found.

                                        </td>

                                    </tr>


                                <?php endif; ?>


                            </tbody>


                        </table>


                    </div>


                </div>



                <!-- Pagination -->

                <div class="card-footer">


                    <nav>


                                                <ul class="pagination justify-content-end mb-0">


                            <?php if ($page > 1): ?>


                                <li class="page-item">


                                    <a
                                        class="page-link"
                                        href="?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>">

                                        Previous

                                    </a>


                                </li>


                            <?php endif; ?>



                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>


                                <li
                                    class="page-item
                                    <?= ($page == $i) ? 'active' : ''; ?>">


                                    <a
                                        class="page-link"
                                        href="?page=<?= $i ?>&search=<?= urlencode($search) ?>">

                                        <?= $i ?>

                                    </a>


                                </li>


                            <?php endfor; ?>



                            <?php if ($page < $totalPages): ?>


                                <li class="page-item">


                                    <a
                                        class="page-link"
                                        href="?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>">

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