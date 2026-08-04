<?php

include("../config/database.php");

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");

    $stmt->execute([$id]);

}

header("Location: users.php");

exit;

?>