<?php
session_start();
require_once 'db_connection.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $errors[] = "Both fields are required.";
    } else {
        $query = "SELECT * FROM users WHERE username = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            // Set session variables
            $_SESSION['logged_in'] = true;
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $user['role'];

            // Redirect based on role
            if ($user['role'] === 'admin') {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: user_dashboard.php");
            }
            exit();
        } else {
            $errors[] = "Invalid username or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In</title>
    <link href="style.css" rel="stylesheet">
</head>
<body>
<div class="container">
    <h2>Sign In</h2>
    <?php if (!empty($errors)) { ?>
        <div class="error"><?php echo implode("<br>", $errors); ?></div>
    <?php } ?>
    <form method="POST" action="signin.php">
        <input type="text" name="username" placeholder="Username" style="margin:10px;">
        <input type="password" name="password" placeholder="Password" style="margin:10px;" required>
        <button type="submit" style="margin:10px;">Log In</button>
    </form>
    <p style="margin-left:10px;">Don't have an account? <a href="signup.php">Sign up here</a></p>
</div>
</body>
</html>
