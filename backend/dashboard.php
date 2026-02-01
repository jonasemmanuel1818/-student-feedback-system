<?php
include "db.php";

if (!isset($_SESSION['student_id'])) {
    header("Location: ../frontend/index.html");
    exit();
}

$student_id = $_SESSION['student_id'];

$result = $conn->query(
    "SELECT title, content, status, created_at
     FROM feedback
     WHERE student_id = '$student_id'
     ORDER BY created_at DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="../frontend/css/style.css">
</head>
<body>

<h2 style="text-align:center;">Student Dashboard</h2>

<p style="text-align:center;">
    <a href="../frontend/feedback.html">Submit New Feedback</a> |
    <a href="logout.php">Logout</a>
</p>

<table>
    <tr>
        <th>Title</th>
        <th>Message</th>
        <th>Status</th>
        <th>Date</th>
    </tr>

    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($row['title']); ?></td>
            <td><?php echo htmlspecialchars($row['content']); ?></td>
            <td><?php echo htmlspecialchars($row['status']); ?></td>
            <td><?php echo $row['created_at']; ?></td>
        </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="4" style="text-align:center;">No feedback submitted yet</td>
        </tr>
    <?php endif; ?>
</table>

</body>
</html>
