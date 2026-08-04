<?php

include("../config/database.php");
include("../includes/header.php");

// Total Laptops
$totalLaptops = $conn->query("SELECT COUNT(*) FROM laptops")->fetchColumn();

// Available
$available = $conn->query("SELECT COUNT(*) FROM laptops WHERE status='Available'")->fetchColumn();

// Assigned
$assigned = $conn->query("SELECT COUNT(*) FROM laptops WHERE status='Assigned'")->fetchColumn();

// Maintenance
$maintenance = $conn->query("SELECT COUNT(*) FROM laptops WHERE status='Maintenance'")->fetchColumn();

?>

<div class="wrapper">

    <?php include("../includes/sidebar.php"); ?>

    <div class="main-content">

        <?php include("../includes/navbar.php"); ?>

        <div class="container-fluid mt-4">

            <!-- Dashboard Title -->
            <h2 class="page-title mb-4">Dashboard</h2>

            <!-- Dashboard Cards -->
            <div class="row">

                <!-- Total Laptops -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card dashboard-card bg-primary text-white">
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
                    <div class="card dashboard-card bg-success text-white">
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
                    <div class="card dashboard-card bg-warning text-dark">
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
                    <div class="card dashboard-card bg-danger text-white">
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

            <!-- Recent Laptop Inventory -->
            <div class="card mt-4 shadow-sm">

                <div class="card-header bg-white">

                    <div class="d-flex justify-content-between align-items-center flex-wrap">

                        <h4 class="mb-2">Recent Laptop Inventory</h4>

                        <div class="d-flex">

                            <input
                                type="text"
                                class="form-control me-2"
                                placeholder="Search Laptop">

                            <button class="btn btn-primary">

                                <i class="bi bi-plus-circle"></i>

                                Add Laptop

                            </button>

                        </div>

                    </div>

                </div>

                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table table-hover align-middle">

                            <thead class="table-primary">

                                <tr>

                                    <th>#</th>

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

                                <tr>

                                    <td>1</td>

                                    <td>LAP001</td>

                                    <td>Dell</td>

                                    <td>Latitude 5420</td>

                                    <td>John</td>

                                    <td>
                                        <span class="badge bg-success">Available</span>
                                    </td>

                                    <td>Hyderabad</td>

                                    <td>

                                        <button class="btn btn-warning btn-sm">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>

                                        <button class="btn btn-danger btn-sm">
                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </td>

                                </tr>

                                <tr>

                                    <td>2</td>

                                    <td>LAP002</td>

                                    <td>HP</td>

                                    <td>EliteBook 840</td>

                                    <td>Rahul</td>

                                    <td>
                                        <span class="badge bg-warning text-dark">Assigned</span>
                                    </td>

                                    <td>Pune</td>

                                    <td>

                                        <button class="btn btn-warning btn-sm">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>

                                        <button class="btn btn-danger btn-sm">
                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </td>

                                </tr>

                                <tr>

                                    <td>3</td>

                                    <td>LAP003</td>

                                    <td>Lenovo</td>

                                    <td>ThinkPad T14</td>

                                    <td>Mohan</td>

                                    <td>
                                        <span class="badge bg-danger">Maintenance</span>
                                    </td>

                                    <td>Vizag</td>

                                    <td>

                                        <button class="btn btn-warning btn-sm">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>

                                        <button class="btn btn-danger btn-sm">
                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </td>

                                </tr>

                            </tbody>

                        </table>

                    </div>

                    <!-- Pagination -->

                    <nav>

                        <ul class="pagination justify-content-end">

                            <li class="page-item disabled">
                                <a class="page-link" href="#">Previous</a>
                            </li>

                            <li class="page-item active">
                                <a class="page-link" href="#">1</a>
                            </li>

                            <li class="page-item">
                                <a class="page-link" href="#">2</a>
                            </li>

                            <li class="page-item">
                                <a class="page-link" href="#">Next</a>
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