<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load Composer's autoloader if you used Composer
require 'vendor/autoload.php';

// OR if downloaded manually
// require 'PHPMailer/src/PHPMailer.php';
// require 'PHPMailer/src/SMTP.php';
// require 'PHPMailer/src/Exception.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userEmail = $_POST['email'];
    $userName = $_POST['name'];

    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'yourgmail@gmail.com';       // Your Gmail
        $mail->Password   = 'your_app_password';         // Your Gmail App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Recipients
        $mail->setFrom('yourgmail@gmail.com', 'Feedback Team');
        $mail->addAddress($userEmail, $userName); // Send to user's email

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Feedback Form Confirmation';
        $mail->Body    = "Hi <strong>$userName</strong>,<br>Thank you for submitting the feedback form. We have received your response successfully.";

        $mail->send();
        echo "<script>alert('Form submitted and email sent successfully!'); window.location.href='index.html';</script>";
    } catch (Exception $e) {
        echo "Message could not be sent. Error: {$mail->ErrorInfo}";
    }
}
?>
