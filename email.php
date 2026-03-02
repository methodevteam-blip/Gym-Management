<?php

// SMTP Configuration
$smtpHost = 'ssl://mail.fitnessbasis.sa';
$smtpPort = 465;
$username = 'info@fitnessbasis.sa';
$password = 'fitnessbasis123!@#';

// Email details
$to = 'nizam@methologik.com';
$subject = 'Test Email from Fitness Basis';
$message = '<p>This is a test email sent using SMTP configuration in PHP.</p>';

// Headers
$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
$headers .= "From: Fitness Basis <info@fitnessbasis.sa>" . "\r\n";

// Sending email
ini_set('SMTP', $smtpHost);
ini_set('smtp_port', $smtpPort);
ini_set('sendmail_from', $username);

// Create SMTP connection
$smtp = fsockopen($smtpHost, $smtpPort, $errno, $errstr, 30);

if (!$smtp) {
    echo "Failed to connect to SMTP: $errstr ($errno)";
    exit;
}

// Sending the email using PHP mail function
if (mail($to, $subject, $message, $headers)) {
    echo 'Email sent successfully.';
} else {
    echo 'Failed to send email.';
}

?>

