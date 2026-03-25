<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'src/PHPMailer.php';
require 'src/SMTP.php';
require 'src/Exception.php';


require 'vendor/autoload.php'; // Include PHPMailer (If installed via Composer)

function sendEmail($toEmail, $toName, $subject, $body) {
    $mail = new PHPMailer(true);

    try {
        // SMTP Configuration
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com'; // Change this if using another provider
        $mail->SMTPAuth   = true;
        $mail->Username   = getenv('EMAIL_USERNAME'); 
        $mail->Password   = getenv('EMAIL_PASSWORD'); 

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Email Headers
        $mail->setFrom('your-email@gmail.com', 'Hotel Booking System');
        $mail->addAddress($toEmail, $toName);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;

        // Send Email
        $mail->send();
        return "Email sent successfully to $toEmail!";
    } catch (Exception $e) {
        return "Error: Could not send email. Mailer Error: {$mail->ErrorInfo}";
    }
}
?>
