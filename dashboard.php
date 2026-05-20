<?php
session_start();
if(!isset($_SESSION['admin'])){
    header('Location: index.php');
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="nav">
    <a href="dashboard.php">Dashboard</a>
    <a href="register_student.php">Register Student</a>
    <a href="mark_attendance.php">Mark Attendance</a>
    <a href="report.php">Report</a>
    <a href="logout.php">Logout</a>
</div>

<div class="container">
    <div class="card">
        <h1>Attendance Management System</h1>
        <p>Welcome Admin</p>
    </div>
</div>

</body>
</html>