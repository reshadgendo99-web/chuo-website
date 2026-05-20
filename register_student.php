<?php
include 'db.php';

if(isset($_POST['save'])){
    $fullname = $_POST['fullname'];
    $department = $_POST['department'];

    mysqli_query($conn, "INSERT INTO students(fullname, department)
    VALUES('$fullname', '$department')");

    $msg = "Student Registered";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="card">
        <h2>Register Student</h2>

        <?php if(isset($msg)) echo $msg; ?>

        <form method="POST">
            <input type="text" name="fullname" placeholder="Full Name" required>
            <input type="text" name="department" placeholder="Department" required>
            <button type="submit" name="save">Save Student</button>
        </form>
    </div>
</div>
</body>
</html>