<?php

require_once __DIR__ . "/config/session.php";

require_once("config/database.php");

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

        // Lockout check
    $lockKey = "login_attempts_" . $username;

    if (!isset($_SESSION[$lockKey])) {
        $_SESSION[$lockKey] = ["count" => 0, "locked_until" => 0];
    }

    if ($_SESSION[$lockKey]["locked_until"] > time()) {
        $waitSeconds = $_SESSION[$lockKey]["locked_until"] - time();
        $error = "Too many failed attempts. Please try again in " . ceil($waitSeconds / 60) . " minute(s).";

    } elseif ($username === "" || $password === "") {

        $error = "Please enter username and password.";

    } else {

        $sql = "SELECT * FROM admins
                WHERE username = :username
                AND status = 'Active'
                LIMIT 1";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            ":username" => $username
        ]);

        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        
if ($admin && password_verify($password, $admin["password"])) {

    // Regenerate session ID after successful login
    session_regenerate_id(true);

    // Create admin session
    $_SESSION["admin_id"] = $admin["id"];
    $_SESSION["admin_username"] = $admin["username"];
    $_SESSION["admin_name"] = $admin["full_name"];
    $_SESSION["admin_role"] = $admin["role"];

    // Reset login attempts
    unset($_SESSION[$lockKey]);

    // Redirect to dashboard
    header("Location: pages/dashboard.php");
    exit;

} else {

    $_SESSION[$lockKey]["count"]++;

    if ($_SESSION[$lockKey]["count"] >= 5) {
        $_SESSION[$lockKey]["locked_until"] = time() + (5 * 60);
        $error = "Too many failed attempts. Please try again in 5 minutes.";
    } else {
        $error = "Invalid username or password.";
    }
}

    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laptop Inventory Management System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/login.css">
    <link rel="icon" type="image/png" href="assets/images/logo.png">

</head>

<body>

<!-- Loading overlay -->
<div id="loadingOverlay">
    <img src="assets/images/logo.png" alt="Loading" class="loading-logo">
    <div class="loading-bar"><div class="loading-bar-fill"></div></div>
</div>

<div class="login-wrapper">

    <!-- Left branding panel -->
    <div class="brand-panel">
        <div class="brand-shape shape1"></div>
        <div class="brand-shape shape2"></div>
        <div class="brand-shape shape3"></div>

        <div class="brand-content">
            <img src="assets/images/logo.png" alt="Logo" class="brand-logo">
            <h1>Laptop Inventory</h1>
            <p>Track every laptop, every assignment, every return — all in one place.</p>
        </div>
    </div>

    <!-- Right login panel -->
    <div class="form-panel">
        <div class="login-card">

            <div class="text-center mb-4">
                <h2>Welcome back</h2>
                <p class="text-muted">Please log in to continue to the inventory portal</p>
            </div>

            <?php if ($error !== ""): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" autocomplete="off">

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" id="username" class="form-control form-control-lg"
                           placeholder="Enter Username" autocomplete="off" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <input type="password" name="password" id="password" class="form-control form-control-lg"
                               placeholder="Enter Password" autocomplete="new-password" required>
                        <button type="button" class="btn btn-outline-secondary" id="togglePassword">
                            <i class="bi bi-eye" id="passwordIcon"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 btn-lg">
                    <i class="bi bi-box-arrow-in-right"></i> Login
                </button>

            </form>

        </div>
    </div>

</div>

<script>
// Password show/hide
const togglePassword = document.getElementById("togglePassword");
const password = document.getElementById("password");
const passwordIcon = document.getElementById("passwordIcon");

togglePassword.addEventListener("click", function () {
    if (password.type === "password") {
        password.type = "text";
        passwordIcon.classList.remove("bi-eye");
        passwordIcon.classList.add("bi-eye-slash");
    } else {
        password.type = "password";
        passwordIcon.classList.remove("bi-eye-slash");
        passwordIcon.classList.add("bi-eye");
    }
});

// Loading overlay fade-out
window.addEventListener("load", function () {
    setTimeout(function () {
        const overlay = document.getElementById("loadingOverlay");
        overlay.classList.add("hide");
        setTimeout(function () { overlay.style.display = "none"; }, 500);
    }, 700);
});
</script>

</body>
</html>