<?php
session_start();
require_once 'db_connection.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($email) || empty($password)) {
        $errors[] = "All fields are required.";
    } else {
        // Hash the password
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        // Assign a default role
        $role = 'user'; // Default role

        // Insert into database
        $query = "INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ssss", $username, $email, $hashedPassword, $role);

        if ($stmt->execute()) {
            header("Location: signin.php");
            exit();
        } else {
            $errors[] = "Failed to register. Try again.";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link href="style.css" rel="stylesheet">
</head>
<body>
<div class="container">
    <h2>Sign Up</h2>
    <?php if (!empty($errors)) { ?>
        <div class="error"><?php echo implode("<br>", $errors); ?></div>
    <?php } ?>
    <form method="POST" action="signup.php">
        <input type="text" name="username" placeholder="Username" style="margin:10px;"required>
        <input type="email" name="email" placeholder="Email"  style="margin:10px;" required>
        <input type="password" name="password" placeholder="Password" style="margin:10px;" required>
        <button type="submit" style="margin:10px;">Sign Up</button>
    </form>
    <p style="margin-left:10px;">Already have an account? <a href="signin.php">Sign in here</a></p>
    <p style="margin-left:10px;">Admin?<a href="admin_login.php">Log in here</a></p>
</div>
</body>
</html>
