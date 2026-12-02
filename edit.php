<?php
session_start();
include 'db.php';
$id = $_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM student WHERE Student_ID=$id");
$row = mysqli_fetch_assoc($res);

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $class = $_POST['class'];
    $status = $_POST['status'];
    mysqli_query($conn, "UPDATE student SET Full_Name='$name', Gender='$gender', Class_Name='$class', Status='$status' WHERE Student_ID=$id");
    header("Location: dashboard.php");
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Student</title></head>
<body style="font-family: Arial; margin: 50px;">
    <h2>Update Student Record</h2>
    <form method="POST">
        Full Name: <input type="text" name="name" value="<?php echo $row['Full_Name']; ?>" required><br><br>
        Gender: <input type="text" name="gender" value="<?php echo $row['Gender']; ?>" required><br><br>
        Class: <input type="text" name="class" value="<?php echo $row['Class_Name']; ?>" required><br><br>
        Status: <input type="text" name="status" value="<?php echo $row['Status']; ?>" required><br><br>
        <button type="submit" name="update">Update Student</button>
    </form>
</body>
</html>