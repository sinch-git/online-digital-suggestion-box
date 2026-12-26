<?php
include 'db_connect.php';
session_start();

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = $conn->query("SELECT * FROM user WHERE username='$username'");
    $row = $query->fetch_assoc();

    if ($row && password_verify($password, $row['password'])) {
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $row['role'];
        echo "<script>alert('Logged in successfully');</script>";
        header("Location: " . ($row['role'] == 'admin' ? "admindashboard.php" : "userdashboard.php"));
        exit();
    } else {
        echo "<script>alert('Invalid credentials');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
    <style>
body{
   background: url('images/mit.jpg') no-repeat center center fixed;
    background-size: cover;
    background-blend-mode: lighten;
    background-color: rgba(212, 229, 232, 0.7);
    
}

</style>

</head>
<body>
<div class="navbar">
    <img src="logo.png" class="logo">
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="login.php">Login</a></li>
        <li><a href="register.php">Register</a></li>
    </ul>
</div>
<div class="form-box">
    <h2>Login</h2>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <label><input type="checkbox" name="remember"> Remember me</label><br>
        <button type="submit" name="login">Log in</button>
    </form>
    <p style="text-align:center; margin-top:15px;">
        Don't have an account? <a href="register.php">Register here</a>
    </p>
</div>
</body>
</html>
