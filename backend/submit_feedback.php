<?php
include "db.php";

if (!isset($_SESSION['student_id'])) {
    header("Location: ../frontend/index.html");
    exit();
}

$title = $_POST['title'];
$content = $_POST['content'];
$student_id = $_SESSION['student_id'];

$sql = "INSERT INTO feedback (student_id, title, content)
        VALUES ('$student_id', '$title', '$content')";

if ($conn->query($sql)) {
    echo "Feedback submitted successfully";
} else {
    echo "Error submitting feedback";
}
