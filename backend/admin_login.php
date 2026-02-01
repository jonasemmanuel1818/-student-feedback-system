<?php
include "db.php";

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get login input
$username = $_POST['username'];
$password = $_POST['password'];

// Check admin credentials in DB
$result = $conn->query(
    "SELECT * FROM admin WHERE username='$username' AND password='$password'"
);

if ($result->num_rows == 1) {
    $_SESSION['admin'] = true;   // set session for admin
    header("Location: admin_dashboard.php"); // redirect to dashboard
    exit();
} else {
    echo "<h3 style='color:red;text-align:center;'>Admin login failed. Check username/password.</h3>";
    echo "<p style='text-align:center;'><a href='../frontend/admin_login.html'>Back to Login</a></p>";
}
