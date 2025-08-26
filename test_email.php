<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/PHPMailer/src/Exception.php';
require 'vendor/PHPMailer/src/PHPMailer.php';
require 'vendor/PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);

try {
    // Server settings
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'dmonishait@gmail.com';          // ✅ Your Gmail
    $mail->Password   = 'your-app-password-here';        // ❗Use your Gmail App Password (NOT normal password)
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    // ❗Bypass SSL verification for localhost (XAMPP)
    $mail->SMTPOptions = [
        'ssl' => [
            'verify_peer'       => false,
            'verify_peer_name'  => false,
            'allow_self_signed' => true,
        ]
    ];

    // Recipients
    $mail->setFrom('dmonishait@gmail.com', 'Blood Bank System');
    $mail->addAddress('m14692696@gmail.com', 'Recipient');

    // Content
    $mail->isHTML(true);
    $mail->Subject = 'Test Email from Blood Bank Management System';
    $mail->Body    = '<b>This is a test email sent from your local Blood Bank System using PHPMailer!</b>';
    $mail->AltBody = 'This is a test email from Blood Bank System.';

    $mail->send();
    echo '✅ Message has been sent successfully!';
} catch (Exception $e) {
    echo "❌ Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
?>
