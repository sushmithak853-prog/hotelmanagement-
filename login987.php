<?php
session_start();
require 'db987.php'; // Ensure this file correctly initializes $pdo

if (!isset($pdo)) { // Check if database connection is established
    die("<script>alert('Database connection not established. Check db987.php.');</script>");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['username'] = $user['username'];
        echo "<script>alert('Login successful!'); window.location='index.php';</script>";
        exit();
    } else {
        echo "<script>alert('Invalid username or password');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" type="text/css" href="style987.css">
</head>
<body>
    <div class="container">
        <form method="POST">
            <h2>Login</h2>
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
             <button type="submit">Login</button>
             
        </form>
        <p>Don't have an account? <a href="register987.php">Register here</a></p>
    </div>
</body>
</html>
