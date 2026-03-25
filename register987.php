<?php
require 'db987.php';  // Ensure db.php is included

if (!isset($pdo)) { // Check if the PDO connection exists
    die("<script>alert('Database connection not established. Check db987.php.');</script>");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    try {
        $stmt = $pdo->prepare("INSERT INTO users (firstname, lastname, email, mobile, username, password) 
                               VALUES (:firstname, :lastname, :email, :mobile, :username, :password)");
        $stmt->execute([
            ':firstname' => $firstname,
            ':lastname' => $lastname,
            ':email' => $email,
            ':mobile' => $mobile,
            ':username' => $username,
            ':password' => $password
        ]);

        echo "<script>alert('Registration Successful'); window.location='login987.php';</script>";
    } catch (PDOException $e) {
        echo "<script>alert('Error: " . addslashes($e->getMessage()) . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" type="text/css" href="style987.css">
</head>
<body>
    <div class="container">
        <form method="POST">
            <h2>Register</h2>
            <input type="text" name="firstname" placeholder="First Name" required>
            <input type="text" name="lastname" placeholder="Last Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="mobile" placeholder="Mobile No" required>
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Register</button>
        </form>
        <p>Already registered? <a href="login987.php">Login here</a></p>
    </div>
</body>
</html>
