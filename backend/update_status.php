<?php
include "db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: ../frontend/admin_login.html");
    exit();
}

$feedback_id = $_POST['feedback_id'];
$status = $_POST['status'];

$conn->query("UPDATE feedback SET status='$status' WHERE id='$feedback_id'");

header("Location: admin_dashboard.php");
exit();
