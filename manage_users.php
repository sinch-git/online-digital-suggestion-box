<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}
include 'db_connect.php';

// Delete user
if (isset($_GET['delete'])) {
    $uid = $_GET['delete'];
    $conn->query("DELETE FROM user WHERE id=$uid");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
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
        <li><a href="admindashboard.php">Dashboard</a></li>
        <li><a href="manage_users.php">Manage Users</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</div>

<div class="form-box">
    <h2>Manage Users</h2>
    <table border="1">
        <tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Action</th></tr>
        <?php
        $result = $conn->query("SELECT * FROM user");
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['username']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['role']}</td>
                    <td><a href='?delete={$row['id']}' onclick=\"return confirm('Delete this user?')\">Delete</a></td>
                </tr>";
        }
        ?>
    </table>
</div>
</body>
</html>
