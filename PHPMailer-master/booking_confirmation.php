<?php
require 'send_email.php'; // Include the email function

$customerEmail = "customer@example.com"; // Customer's Email
$customerName = "John Doe"; // Customer's Name
$subject = "Booking Confirmation";
$body = "
    <h2>Dear $customerName,</h2>
    <p>Thank you for booking with us. Your booking has been confirmed.</p>
    <p><strong>Check-in:</strong> 2025-04-10</p>
    <p><strong>Check-out:</strong> 2025-04-15</p>
    <p><strong>Room:</strong> Luxury Suite</p>
    <br>
    <p>We look forward to welcoming you!</p>
    <br>
    <p><strong>Hotel Management</strong></p>
";

echo sendEmail($customerEmail, $customerName, $subject, $body);
?>
