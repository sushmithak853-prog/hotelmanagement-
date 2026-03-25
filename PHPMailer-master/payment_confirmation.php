<?php
require 'send_email.php'; // Include the email function

$customerEmail = "customer@example.com"; // Customer's Email
$customerName = "John Doe"; // Customer's Name
$subject = "Payment Confirmation";
$body = "
    <h2>Dear $customerName,</h2>
    <p>Your payment has been successfully received.</p>
    <p><strong>Booking ID:</strong> BKG12345</p>
    <p><strong>Amount Paid:</strong> $200.00</p>
    <p><strong>Payment Method:</strong> Credit Card</p>
    <br>
    <p>Thank you for choosing our hotel.</p>
    <br>
    <p><strong>Hotel Management</strong></p>
";

echo sendEmail($customerEmail, $customerName, $subject, $body);
?>
