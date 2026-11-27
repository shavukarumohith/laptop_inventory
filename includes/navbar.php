<!-- Top Navbar -->

<?php
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$pageTitle = ucwords(str_replace(['-', '_'], ' ', $currentPage));
?>

<nav class="navbar navbar-expand-lg shadow-sm px-4" style="background: linear-gradient(90deg, #f8faff 0%, #ffffff 100%);">

    <span class="text-secondary fw-semibold fs-5">
        <?= htmlspecialchars($pageTitle) ?>
    </span>

    <!-- Right Side -->
    <div class="ms-auto d-flex align-items-center">

        <!-- Theme Toggle -->
        <button class="btn btn-light border me-3" id="themeToggleBtn" type="button" title="Toggle Light / Dark Mode" aria-label="Toggle Light / Dark Mode">
            <i class="bi bi-moon-stars" id="themeToggleIcon"></i>
        </button>

        <!-- Date -->
        <span class="me-4 text-secondary">

            <i class="bi bi-calendar3"></i>

            <?php echo date("d M Y"); ?>

        </span>

        <!-- User Dropdown -->
        <div class="dropdown">

            <button
    type="button"
    class="btn btn-primary"
    id="adminDropdownButton">

    <i class="bi bi-person-circle"></i>

    Admin

</button>

            <ul class="dropdown-menu dropdown-menu-end" id="adminDropdownMenu">

                <li>

                    <a class="dropdown-item" href="../pages/profile.php">
    <i class="bi bi-person"></i>
    Profile
</a>

                </li>

                <li>

                    <a class="dropdown-item" href="../pages/settings.php">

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

<script>
document.addEventListener("DOMContentLoaded", function () {

    // Admin dropdown menu
    const buttonEl = document.getElementById("adminDropdownButton");
    const menu = document.getElementById("adminDropdownMenu");

    if (buttonEl && menu) {
        buttonEl.addEventListener("click", function (event) {
            event.stopPropagation();
            menu.classList.toggle("show");
        });

        document.addEventListener("click", function () {
            menu.classList.remove("show");
        });
    }

    // Theme Toggle Functionality
    const themeToggleBtn = document.getElementById("themeToggleBtn");
    const themeToggleIcon = document.getElementById("themeToggleIcon");

    function updateThemeUI(theme) {
        document.documentElement.setAttribute("data-bs-theme", theme);
        localStorage.setItem("theme", theme);
        if (themeToggleIcon) {
            if (theme === "dark") {
                themeToggleIcon.className = "bi bi-sun-fill text-warning";
            } else {
                themeToggleIcon.className = "bi bi-moon-stars";
            }
        }
    }

    const activeTheme = localStorage.getItem("theme") || "light";
    updateThemeUI(activeTheme);

    if (themeToggleBtn) {
        themeToggleBtn.addEventListener("click", function () {
            const current = document.documentElement.getAttribute("data-bs-theme") || "light";
            const newTheme = current === "dark" ? "light" : "dark";
            updateThemeUI(newTheme);
        });
    }

    

});
</script>