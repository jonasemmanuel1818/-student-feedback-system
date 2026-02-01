<?php
include "db.php";

$reg_no = $_POST['reg_no'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$sql = "INSERT INTO students (reg_no, password) VALUES ('$reg_no', '$password')";

if ($conn->query($sql)) {
    header("Location: ../frontend/index.html");
} else {
    echo "Registration failed";
}
