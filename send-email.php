<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

// Only process POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// Validate required fields
$required_fields = ['recipient', 'subject', 'message'];
foreach ($required_fields as $field) {
    if (empty($_POST[$field])) {
        http_response_code(400);
        echo json_encode(['error' => "Missing required field: $field"]);
        exit;
    }
}

// Sanitize inputs
$recipient = filter_var($_POST['recipient'], FILTER_SANITIZE_EMAIL);
$subject = htmlspecialchars($_POST['subject'], ENT_QUOTES, 'UTF-8');
$message = htmlspecialchars($_POST['message'], ENT_QUOTES, 'UTF-8');

// Validate email format
if (!filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid recipient email format']);
    exit;
}

// Sender credentials
$sender_email = 'zulqarnainabbasu@gmail.com';
$sender_password = 'Zullugee@7890';
$sender_name = 'Zulqarnain';

$mail = new PHPMailer(true);

try {
    // Enable debugging (remove in production)
    $mail->SMTPDebug = 2;
    $mail->Debugoutput = 'html';
    
    // Server settings
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = $sender_email;
    $mail->Password = $sender_password;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;
    
    // Set timeouts
    $mail->Timeout = 10;
    $mail->SMTPKeepAlive = true;

    // Recipients
    $mail->setFrom($sender_email, $sender_name);
    $mail->addAddress($recipient);
    
    // Content
    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body = $message;

    $mail->send();
    http_response_code(200);
    echo json_encode(['success' => 'Email sent successfully']);
} catch (Exception $e) {
    error_log("PHPMailer Error: " . $mail->ErrorInfo);
    http_response_code(500);
    echo json_encode([
        'error' => 'Message could not be sent',
        'details' => $mail->ErrorInfo,
        'exception' => $e->getMessage()
    ]);
}

?>