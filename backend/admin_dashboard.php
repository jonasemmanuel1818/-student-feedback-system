<?php
include "db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: ../frontend/admin_login.html");
    exit();
}

$result = $conn->query(
    "SELECT feedback.id, students.reg_no, feedback.title, feedback.content, feedback.status, feedback.created_at
     FROM feedback
     JOIN students ON feedback.student_id = students.id
     ORDER BY feedback.created_at DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../frontend/css/style.css">
</head>
<body>

<h2 style="text-align:center;">Admin Dashboard – All Student Feedback</h2>

<table>
<tr>
    <th>Registration No</th>
    <th>Title</th>
    <th>Feedback</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while ($row = $result->fetch_assoc()): ?>
<tr>
    <td><?php echo htmlspecialchars($row['reg_no']); ?></td>
    <td><?php echo htmlspecialchars($row['title']); ?></td>
    <td><?php echo htmlspecialchars($row['content']); ?></td>
    <td><?php echo htmlspecialchars($row['status']); ?></td>
    <td>
        <form action="update_status.php" method="POST">
            <input type="hidden" name="feedback_id" value="<?php echo $row['id']; ?>">
            <select name="status">
                <option <?php if($row['status']=='Pending') echo 'selected'; ?>>Pending</option>
                <option <?php if($row['status']=='Reviewed') echo 'selected'; ?>>Reviewed</option>
                <option <?php if($row['status']=='Resolved') echo 'selected'; ?>>Resolved</option>
            </select>
            <button type="submit">Update</button>
        </form>
    </td>
</tr>
<?php endwhile; ?>
</table>

<p style="text-align:center;">
    <a href="logout.php">Logout</a>
</p>

</body>
</html>
