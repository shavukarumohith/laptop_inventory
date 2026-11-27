<?php

include("../includes/auth.php");
include("../config/database.php");
require_once("../includes/csrf.php");
csrf_verify();

if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
    die("Invalid Return ID.");
}

$id = (int) $_POST['id'];

$stmt = $conn->prepare("DELETE FROM returns WHERE id = ?");
$stmt->execute([$id]);

$_SESSION['flash'] = ['message' => 'Return record deleted successfully.', 'type' => 'success'];
header("Location: returns.php");
exit;