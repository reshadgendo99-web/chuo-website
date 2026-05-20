<?php
include 'db.php';

$query = mysqli_query($conn, "SELECT attendance.*, students.fullname
FROM attendance
JOIN students ON attendance.student_id = students.id
ORDER BY attendance.attendance_date DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Attendance Report</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="card">
        <h2>Attendance Report</h2>

        <table>
            <tr>
                <th>Student</th>
                <th>Status</th>
                <th>Date</th>
            </tr>

            <?php while($row = mysqli_fetch_assoc($query)){ ?>
            <tr>
                <td><?php echo $row['fullname']; ?></td>
                <td><?php echo $row['status']; ?></td>
                <td><?php echo $row['attendance_date']; ?></td>
            </tr>
            <?php } ?>
        </table>
    </div>
</div>
</body>
</html>