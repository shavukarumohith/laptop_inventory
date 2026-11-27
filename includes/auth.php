<?php

require_once __DIR__ . "/../config/session.php";

if (!isset($_SESSION['admin_id'])) {

    header("Location: ../login.php");

    exit;
}

function require_role($allowedRoles) {
    if (!in_array($_SESSION['admin_role'] ?? '', (array)$allowedRoles)) {
        http_response_code(403);
        die("You don't have permission to access this page.");
    }
}