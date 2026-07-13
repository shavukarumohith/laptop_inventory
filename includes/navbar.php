<!-- Top Navbar -->

<nav class="navbar navbar-expand-lg bg-white shadow-sm px-4">

    <!-- Sidebar Toggle -->
    <button class="btn btn-light border me-3">
        <i class="bi bi-list fs-4"></i>
    </button>

    <!-- Project Title -->
    <h4 class="mb-0 fw-bold text-primary">
        Laptop Inventory Management System
    </h4>

    <!-- Right Side -->
    <div class="ms-auto d-flex align-items-center">

        <!-- Notification -->
        <button class="btn btn-light position-relative me-3">

            <i class="bi bi-bell fs-5"></i>

            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                3
            </span>

        </button>

        <!-- Date -->
        <span class="me-4 text-secondary">

            <i class="bi bi-calendar3"></i>

            <?php echo date("d M Y"); ?>

        </span>

        <!-- User Dropdown -->
        <div class="dropdown">

            <button
                class="btn btn-primary dropdown-toggle"
                data-bs-toggle="dropdown">

                <i class="bi bi-person-circle"></i>

                Admin

            </button>

            <ul class="dropdown-menu dropdown-menu-end">

                <li>

                    <a class="dropdown-item" href="#">

                        <i class="bi bi-person"></i>

                        Profile

                    </a>

                </li>

                <li>

                    <a class="dropdown-item" href="#">

                        <i class="bi bi-gear"></i>

                        Settings

                    </a>

                </li>

                <li><hr class="dropdown-divider"></li>

                <li>

                    <a class="dropdown-item text-danger" href="../logout.php">

                        <i class="bi bi-box-arrow-right"></i>

                        Logout

                    </a>

                </li>

            </ul>

        </div>

    </div>

</nav>