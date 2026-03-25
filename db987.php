<?php
$host = 'localhost';
$db_name = 'hotel_db';
$user = 'root';
$pass = '';

try {
    // Create a PDO instance for database connection
    $pdo = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8", $user, $pass);

    // Set PDO to throw exceptions on errors
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Handle database connection error
    die("<script>alert('Database Connection Failed: " . addslashes($e->getMessage()) . "');</script>");
}
?>
