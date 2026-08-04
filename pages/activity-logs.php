<?php include("../includes/header.php"); ?>

<div class="wrapper">

    <?php include("../includes/sidebar.php"); ?>

    <div class="main-content">

        <?php include("../includes/navbar.php"); ?>

        <div class="container-fluid mt-4">

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active">
                        Activity Logs
                    </li>
                </ol>
            </nav>

            <div class="card shadow-sm">

                <div class="card-body text-center py-5">

                    <i class="bi bi-clock-history display-1 text-primary"></i>

                    <h2 class="mt-3">Activity Logs</h2>

                    <p class="text-muted">
                        All user activities will be displayed here.
                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>