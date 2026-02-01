<?php
include "db.php";

$reg_no = $_POST['reg_no'];
$password = $_POST['password'];

$result = $conn->query("SELECT * FROM students WHERE reg_no='$reg_no'");

if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
    if (password_verify($password, $row['password'])) {
        $_SESSION['student_id'] = $row['id'];
        header("Location: dashboard.php");
        exit();
    }
}

echo "Login failed";
