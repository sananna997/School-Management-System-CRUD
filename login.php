<?php
session_start();
include 'db.php';
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $res = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    $user = mysqli_fetch_assoc($res);
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user['username'];
        header("Location: dashboard.php");
    } else {
        echo "<script>alert('Invalid Email or Password!');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>User Login</title></head>
<body style="font-family: Arial; margin: 50px;">
    <h2>School Management - User Login</h2>
    <form method="POST">
        Email: <input type="email" name="email" required><br><br>
        Password: <input type="password" name="password" required><br><br>
        <button type="submit" name="login">Login</button>
    </form>
    <p>New user? <a href="register.php">Register here</a></p>
</body>
</html>