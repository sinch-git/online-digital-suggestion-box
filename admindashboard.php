<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}
include 'db_connect.php';

// DELETE suggestion
if (isset($_GET['delete'])) {
    $sid = $_GET['delete'];
    $conn->query("DELETE FROM suggestions WHERE id=$sid");
}

// UPDATE status or reply
if (isset($_POST['update'])) {
    $sid = $_POST['sid'];
    $status = $_POST['status'];
    $reply = $_POST['reply'];
    $conn->query("UPDATE suggestions SET status='$status', reply='$reply' WHERE id=$sid");
}

// Search filter
$filter = "";
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $filter = "WHERE s.suggestion LIKE '%$search%' OR u.username LIKE '%$search%'";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Suggestion Box</title>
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

<div class="dashboard-box">


    <h2>Welcome <?php echo $_SESSION['username']; ?> (Admin)</h2>

    <form method="get" style="margin-bottom: 20px;">
        <input type="text" name="search" placeholder="Search by keyword or user..." value="<?php echo isset($_GET['search']) ? $_GET['search'] : '' ?>">
        <button type="submit">Search</button>
    </form>

    <h3>All Suggestions</h3>
    <table border="1">
        <tr>
            <th>ID</th><th>Suggestion</th><th>User</th><th>Date</th>
            <th>Status</th><th>Reply</th><th>Actions</th>
        </tr>
        <?php
        $query = "SELECT s.id, s.suggestion, s.submitted_at, s.status, s.reply, u.username 
                  FROM suggestions s 
                  JOIN user u ON s.user_id = u.id 
                  $filter 
                  ORDER BY s.submitted_at DESC";
        $result = $conn->query($query);

        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                <form method='post'>
                    <td>{$row['id']}<input type='hidden' name='sid' value='{$row['id']}'></td>
                    <td>{$row['suggestion']}</td>
                    <td>{$row['username']}</td>
                    <td>{$row['submitted_at']}</td>
                    <td>
                        <select name='status'>
                            <option value='pending' " . ($row['status'] == 'pending' ? 'selected' : '') . ">Pending</option>
                            <option value='reviewed' " . ($row['status'] == 'reviewed' ? 'selected' : '') . ">Reviewed</option>
                        </select>
                    </td>
                    <td><textarea name='reply' rows='2'>{$row['reply']}</textarea></td>
                    <td>
                        <button type='submit' name='update'>Save</button><br><br>
                        <a href='?delete={$row['id']}' onclick=\"return confirm('Delete this suggestion?')\">Delete</a>
                    </td>
                </form>
            </tr>";
        }
        ?>
    </table>
</div>
</body>
</html>
