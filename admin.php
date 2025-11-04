<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: signin.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="style.css" rel="stylesheet">
</head>
<body>
<div class="container">
    <h1>Welcome, Admin!</h1>
    <ul>
        <li><a href="manage_users.php">Manage Users</a></li>
        <li><a href="view_reports.php">View Reports</a></li>
        <li><a href="logout.php" style="color: red;">Logout</a></li>
    </ul>
</div>
</body>
</html>
