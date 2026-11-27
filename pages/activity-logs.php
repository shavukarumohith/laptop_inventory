<?php include("../includes/auth.php"); ?>
<?php

include("../config/database.php");
include("../includes/header.php");


/* Get activity logs */

$stmt = $conn->query("
    SELECT
        id,
        action,
        description,
        created_at
    FROM activity_logs
    ORDER BY id DESC
    LIMIT 10
");

$logs = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
                        Activity Logs
                    </h2>

                </div>

            </div>


            <!-- Activity Logs Card -->

            <div class="card shadow-sm">

                <div class="card-header bg-white">

                    <strong>
                        <i class="bi bi-clock-history me-2"></i>
                        System Activity
                    </strong>

                </div>


                <div class="card-body">

                    <?php if (!empty($logs)): ?>

                        <div class="table-responsive">

                            <table class="table table-hover align-middle">

                                <thead class="table-primary">

                                    <tr>

                                        <th>S.No</th>

                                        <th>Action</th>

                                        <th>Description</th>

                                        <th>Date & Time</th>

                                    </tr>

                                </thead>


                                <tbody>

                                    <?php
                                    $sr = 1;
                                    ?>

                                    <?php foreach ($logs as $log): ?>

                                        <tr>

                                            <td>
                                                <?= $sr++; ?>
                                            </td>

                                            <td>

                                                <span class="badge bg-primary">

                                                    <?= htmlspecialchars(
                                                        $log['action']
                                                    ); ?>

                                                </span>

                                            </td>

                                            <td>
                                                <?= htmlspecialchars(
                                                    $log['description']
                                                ); ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars(
                                                    $log['created_at']
                                                ); ?>
                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                </tbody>

                            </table>

                        </div>

                    <?php else: ?>

                        <div class="alert alert-secondary">

                            <i class="bi bi-info-circle"></i>

                            No activity logs found.

                        </div>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </div>

</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>