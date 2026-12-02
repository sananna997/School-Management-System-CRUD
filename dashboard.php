<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit(); }

if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $class = $_POST['class'];
    $status = $_POST['status'];
    mysqli_query($conn, "INSERT INTO student (Full_Name, Gender, Class_Name, Status) VALUES ('$name', '$gender', '$class', '$status')");
    header("Location: dashboard.php");
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM student WHERE Student_ID=$id");
    header("Location: dashboard.php");
}
?>
<!DOCTYPE html>
<html>
<head><title>Student Management</title></head>
<body style="font-family: Arial; margin: 40px;">
    <h2>Welcome, <?php echo $_SESSION['user']; ?> | <a href="logout.php">Logout</a></h2>
    <h3>Add New Student (Create)</h3>
    <form method="POST">
        Full Name: <input type="text" name="name" required>
        Gender: <select name="gender"><option>Male</option><option>Female</option></select>
        Class: <input type="text" name="class" required>
        Status: <select name="status"><option>Active</option><option>Inactive</option></select>
        <button type="submit" name="add">Add Student</button>
    </form>
    <hr>
    <h3>Student Records (Read, Update, Delete)</h3>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr><th>ID</th><th>Full Name</th><th>Gender</th><th>Class</th><th>Status</th><th>Action</th></tr>
        <?php
        $result = mysqli_query($conn, "SELECT * FROM student");
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                <td>{$row['Student_ID']}</td>
                <td>{$row['Full_Name']}</td>
                <td>{$row['Gender']}</td>
                <td>{$row['Class_Name']}</td>
                <td>{$row['Status']}</td>
                <td>
                    <a href='edit.php?id={$row['Student_ID']}'>Edit</a> | 
                    <a href='dashboard.php?delete={$row['Student_ID']}'>Delete</a>
                </td>
            </tr>";
        }
        ?>
    </table>
</body>
</html>