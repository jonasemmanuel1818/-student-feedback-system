<?php
$conn = new mysqli("localhost", "root", "", "student_feedback_system");

if ($conn->connect_error) {
    die("Database connection failed");
}
session_start();
?>
