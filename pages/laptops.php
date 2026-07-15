<?php include("../includes/header.php"); ?>

<div class="wrapper">

    <?php include("../includes/sidebar.php"); ?>

    <div class="main-content">

        <?php include("../includes/navbar.php"); ?>

        <div class="container-fluid mt-4">

            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb">

                <ol class="breadcrumb">

                    <li class="breadcrumb-item">
                        <a href="dashboard.php">Dashboard</a>
                    </li>

                    <li class="breadcrumb-item active">
                        Laptops
                    </li>

                </ol>

            </nav>

            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">

                <h2>Laptop Management</h2>

                <a href="add-laptop.php" class="btn btn-primary">

                    <i class="bi bi-plus-circle"></i>

                    Add Laptop

                </a>

            </div>

            <!-- Search -->
            <div class="card shadow-sm mb-4">

                <div class="card-body">

                    <div class="row">

                        <div class="col-md-4">

                            <input
                                type="text"
                                class="form-control"
                                placeholder="Search by Serial Number">

                        </div>

                    </div>

                </div>

            </div>

            <!-- Laptop Table -->

            <div class="card shadow-sm">

                <div class="card-header bg-primary text-white">

                    <h5 class="mb-0">

                        Laptop Inventory

                    </h5>

                </div>

                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table table-hover align-middle">

                            <thead class="table-light">

                                <tr>

                                    <th>#</th>
                                    <th>Serial No</th>
                                    <th>Brand</th>
                                    <th>Model</th>
                                    <th>Processor</th>
                                    <th>RAM</th>
                                    <th>Status</th>
                                    <th>Action</th>

                                </tr>

                            </thead>

                            <tbody>

                                <tr>

                                    <td>1</td>

                                    <td>LAP001</td>

                                    <td>Dell</td>

                                    <td>Latitude 5420</td>

                                    <td>Intel i5</td>

                                    <td>16 GB</td>

                                    <td>

                                        <span class="badge bg-success">

                                            Available

                                        </span>

                                    </td>

                                    <td>

                                        <button class="btn btn-info btn-sm">

                                            <i class="bi bi-eye"></i>

                                        </button>

                                        <a href="edit-laptop.php"
                                           class="btn btn-warning btn-sm">

                                            <i class="bi bi-pencil"></i>

                                        </a>

                                        <button class="btn btn-danger btn-sm">

                                            <i class="bi bi-trash"></i>

                                        </button>

                                    </td>

                                </tr>

                            </tbody>

                        </table>

                    </div>

                    <nav class="mt-3">

                        <ul class="pagination justify-content-end">

                            <li class="page-item disabled">

                                <a class="page-link">

                                    Previous

                                </a>

                            </li>

                            <li class="page-item active">

                                <a class="page-link">

                                    1

                                </a>

                            </li>

                            <li class="page-item">

                                <a class="page-link">

                                    Next

                                </a>

                            </li>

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