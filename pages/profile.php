<?php

// Authentication
include("../includes/auth.php");

// Database connection
require_once("../config/database.php");


// Get logged-in admin ID
$adminId = $_SESSION['admin_id'];


// Get admin details
$stmt = $conn->prepare("
    SELECT id, username, full_name, email, role, status
    FROM admins
    WHERE id = ?
    LIMIT 1
");

$stmt->execute([$adminId]);

$admin = $stmt->fetch(PDO::FETCH_ASSOC);


// Check admin
if (!$admin) {

    session_destroy();

    header("Location: ../login.php");

    exit;
}

?>


<!-- Bootstrap CSS -->

<link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
    rel="stylesheet">


<!-- Bootstrap Icons -->

<link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">


<!-- Project CSS -->

<link
    rel="stylesheet"
    href="../assets/css/dashboard.css">


<link
    rel="stylesheet"
    href="../assets/css/style.css">


<!-- Sidebar -->

<?php include("../includes/sidebar.php"); ?>


<!-- Main Content -->

<div class="main-content">


    <!-- Navbar -->

    <?php include("../includes/navbar.php"); ?>


    <!-- Page Content -->

    <div class="container-fluid mt-4">


                <!-- Page Title -->

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="page-title fw-bold mb-0">
                Admin Profile
            </h2>

            <button onclick="history.back()" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Back
            </button>
        </div>


        <!-- Profile Card -->

        <div class="row">

            <div class="col-lg-8">

                <div class="card shadow-sm">


                    <!-- Card Header -->

                    <div class="card-header bg-white">

                        <strong>

                            <i class="bi bi-person-circle me-2"></i>

                            Profile Information

                        </strong>

                    </div>


                    <!-- Card Body -->

                    <div class="card-body">


                        <!-- Username -->

                        <div class="row mb-3">

                            <div class="col-md-4">

                                <strong>
                                    Username
                                </strong>

                            </div>

                            <div class="col-md-8">

                                <?= htmlspecialchars($admin['username']); ?>

                            </div>

                        </div>


                        <!-- Full Name -->

                        <div class="row mb-3">

                            <div class="col-md-4">

                                <strong>
                                    Full Name
                                </strong>

                            </div>

                            <div class="col-md-8">

                                <?= htmlspecialchars($admin['full_name']); ?>

                            </div>

                        </div>


                        <!-- Email -->

                        <div class="row mb-3">

                            <div class="col-md-4">

                                <strong>
                                    Email
                                </strong>

                            </div>

                            <div class="col-md-8">

                                <?= htmlspecialchars($admin['email']); ?>

                            </div>

                        </div>


                        <!-- Role -->

                        <div class="row mb-3">

                            <div class="col-md-4">

                                <strong>
                                    Role
                                </strong>

                            </div>

                            <div class="col-md-8">

                                <span class="badge bg-primary">

                                    <?= htmlspecialchars($admin['role']); ?>

                                </span>

                            </div>

                        </div>


                        <!-- Status -->

                        <div class="row mb-3">

                            <div class="col-md-4">

                                <strong>
                                    Status
                                </strong>

                            </div>

                            <div class="col-md-8">

                                <?php if ($admin['status'] === 'Active'): ?>

                                    <span class="badge bg-success">

                                        Active

                                    </span>

                                <?php else: ?>

                                    <span class="badge bg-danger">

                                        <?= htmlspecialchars($admin['status']); ?>

                                    </span>

                                <?php endif; ?>

                            </div>

                        </div>


                    </div>

                </div>

            </div>

        </div>


    </div>


</div>