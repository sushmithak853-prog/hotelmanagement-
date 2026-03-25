<?php
session_start();
if (!isset($_SESSION['username'])) {
    header( window.location.href='http://localhost/Hotel/index.php';</script>";

});
    exit();
}
echo "Welcome, " . $_SESSION['username'];
?>
<a href="logout987.php">Logout</a>