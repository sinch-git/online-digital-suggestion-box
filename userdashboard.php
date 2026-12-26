<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'user') {
    header("Location: login.php");
    exit();
}
include 'db_connect.php';

$username = $_SESSION['username'];
$uidResult = $conn->query("SELECT id FROM user WHERE username='$username'");
$user_id = $uidResult->fetch_assoc()['id'];

// CREATE or UPDATE suggestion
if (isset($_POST['submit'])) {
    $suggestion = $_POST['suggestion'];
    if (isset($_POST['sid']) && $_POST['sid'] != '') {
        $sid = $_POST['sid'];
        $conn->query("UPDATE suggestions SET suggestion='$suggestion' WHERE id=$sid AND user_id=$user_id");
    } else {
        $conn->query("INSERT INTO suggestions (user_id, suggestion) VALUES ($user_id, '$suggestion')");
    }
}

// DELETE suggestion
if (isset($_GET['delete'])) {
    $sid = $_GET['delete'];
    $conn->query("DELETE FROM suggestions WHERE id=$sid AND user_id=$user_id");
}

// EDIT suggestion
$editSuggestion = '';
$editId = '';
if (isset($_GET['edit'])) {
    $sid = $_GET['edit'];
    $result = $conn->query("SELECT * FROM suggestions WHERE id=$sid AND user_id=$user_id");
    if ($row = $result->fetch_assoc()) {
        $editSuggestion = $row['suggestion'];
        $editId = $row['id'];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard - Suggestion Box</title>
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
        <li><a href="userdashboard.php">Dashboard</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</div>

<div class="dashboard-box">


    <h2>Welcome <?php echo $_SESSION['username']; ?> (User)</h2>

    <form method="post">
        <textarea name="suggestion" placeholder="Enter your suggestion..." required><?php echo $editSuggestion; ?></textarea>
        <input type="hidden" name="sid" value="<?php echo $editId; ?>">
        <button type="submit" name="submit"><?php echo $editId ? "Update" : "Submit"; ?></button>
    </form>

    <h3>Your Submitted Suggestions</h3>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Suggestion</th>
            <th>Submitted</th>
            <th>Status</th>
            <th>Admin Reply</th>
            <th>Actions</th>
        </tr>
        <?php
        $result = $conn->query("SELECT * FROM suggestions WHERE user_id=$user_id ORDER BY submitted_at DESC");
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['suggestion']}</td>
                    <td>{$row['submitted_at']}</td>
                    <td>{$row['status']}</td>
                    <td>{$row['reply']}</td>
                    <td>
                        <a href='?edit={$row['id']}'>Edit</a> | 
                        <a href='?delete={$row['id']}' onclick=\"return confirm('Delete this suggestion?')\">Delete</a>
                    </td>
                </tr>";
        }
        ?>
    </table>
</div>
</body>
</html>
