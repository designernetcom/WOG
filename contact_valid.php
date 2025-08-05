<?php
// Use Composer or manual include
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Collect and sanitize inputs
$name    = isset($_POST['name']) ? trim($_POST['name']) : '';
$email   = isset($_POST['email']) ? trim($_POST['email']) : '';
$phone   = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

$error = "";

// ✅ Name validation
if ($name == "" || !preg_match('/^[a-zA-Z\s]+$/', $name)) {
    $error .= "\nEnter a valid Name.";
}

// ✅ Email validation
if ($email == "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error .= "\nEnter a valid Email Id.";
}

// ✅ Phone validation (10 to 15 digits)
if ($phone == "" || !preg_match('/^[0-9]{10,15}$/', $phone)) {
    $error .= "\nEnter a valid Phone Number.";
}

// ✅ Message validation
if ($message == "") {
    $error .= "\nMessage is required.";
}

if ($error == "") {
    require 'PHPMailer/src/Exception.php';
    require 'PHPMailer/src/PHPMailer.php';
    require 'PHPMailer/src/SMTP.php';

    $mail = new PHPMailer(true);
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'designernetcom@gmail.com';  // 🔐 Use environment variables in production
        $mail->Password = 'ghyawntdxubcnkhr';          // 🔐 App password (don’t expose in real apps)
        $mail->SMTPSecure = 'ssl';
        $mail->Port = 465;

        // Email Content
        $mail->setFrom('project@wogroup.in', 'WO Group');
        $mail->addAddress('project@wogroup.in'); // Admin Email
        $mail->isHTML(true);
        $mail->Subject = 'WO Group - New Contact Request';
        
        $body = "
        <html><body>
        <h3 style='color:#C50B33;'>Contact Request</h3>
        <table border='1' cellpadding='8'>
            <tr><td><strong>Name</strong></td><td>{$name}</td></tr>
            <tr><td><strong>Email</strong></td><td>{$email}</td></tr>
            <tr><td><strong>Phone</strong></td><td>{$phone}</td></tr>
            <tr><td><strong>Message</strong></td><td>{$message}</td></tr>
        </table>
        </body></html>
        ";

        $mail->Body = $body;

        // Send admin mail
        $mail->send();

        // Send confirmation to user
        $mail->clearAllRecipients();
        $mail->addAddress($email);
        $mail->Subject = 'WO Group - Thank You';
        $mail->Body = "<p>Thank you for contacting us. We’ll get back to you shortly.</p>";
        $mail->send();

        echo 'sent';
    } catch (Exception $e) {
        echo "Mail Error: " . $mail->ErrorInfo;
    }
} else {
    echo $error;
}
?>
