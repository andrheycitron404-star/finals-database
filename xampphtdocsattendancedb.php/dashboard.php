<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
</head>
<body>

<h2>Welcome, <?php echo $_SESSION['user']; ?></h2>

<ul>
    <li><a href="attendance.php">Record Attendance</a></li>
    <li><a href="report.php">View Attendance Report</a></li>
    <li><a href="logout.php">Logout</a></li>
</ul>

</body>
</html>
