<!-- Sidebar -->

<div class="sidebar">

    <!-- Logo -->
<div class="sidebar-header">

           <div style="background: white; width: 130px; height: 130px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; padding: 6px; box-shadow: 0 6px 18px rgba(0,0,0,0.25);">
    <img src="../assets/images/logo.png" alt="Logo" style="height: 105px; width: 105px; object-fit: contain;">
</div>
</div>
    <!-- Menu -->
    <div class="sidebar-menu">  

        <a href="../pages/dashboard.php">
            <i class="bi bi-speedometer2"></i>
            <span>Dashboard</span>
        </a>

        <a href="../pages/laptops.php">
            <i class="bi bi-pc-display"></i>
            <span>Laptops</span>
        </a>

        <a href="../pages/users.php">
    <i class="bi bi-people"></i>
    <span>Users</span>
</a>

        <a href="../pages/assignments.php">
            <i class="bi bi-person-check"></i>
            <span>Assignments</span>
        </a>

        <a href="../pages/transfers.php">
            <i class="bi bi-arrow-left-right"></i>
            <span>Transfers</span>
        </a>

        <a href="../pages/returns.php">
            <i class="bi bi-arrow-return-left"></i>
            <span>Returns</span>
        </a>

        <a href="../pages/maintenance.php">
            <i class="bi bi-tools"></i>
            <span>Maintenance</span>
        </a>

        <a href="../pages/reports.php">
            <i class="bi bi-file-earmark-bar-graph"></i>
            <span>Reports</span>
        </a>

        <a href="../pages/activity-logs.php">
            <i class="bi bi-clock-history"></i>
            <span>Activity Logs</span>
        </a>
                <?php if (($_SESSION['admin_role'] ?? '') === 'Administrator'): ?>
        <a href="../pages/recycle-bin.php">
            <i class="bi bi-trash3"></i>
            <span>Recycle Bin</span>
        </a>
        <?php endif; ?>

        <a href="../pages/settings.php">
            <i class="bi bi-gear"></i>
            <span>Settings</span>
        </a>

    </div>

    <!-- Logout -->
    <div class="sidebar-footer">

        <a href="../logout.php">
            <i class="bi bi-box-arrow-right"></i>
            <span>Logout</span>
        </a>

    </div>

</div>
<script>
document.addEventListener("DOMContentLoaded", function () {

    const sidebarMenu = document.querySelector(".sidebar-menu");

    if (!sidebarMenu) return;

    const savedScroll = sessionStorage.getItem("sidebarScroll");

    if (savedScroll !== null) {
        sidebarMenu.scrollTop = parseInt(savedScroll);
    }

    const sidebarLinks = sidebarMenu.querySelectorAll("a");

    sidebarLinks.forEach(function (link) {

        link.addEventListener("click", function () {
            sessionStorage.setItem(
                "sidebarScroll",
                sidebarMenu.scrollTop
            );
        });

    });

});
</script>