<?php
require 'mailer.php';  // This file contains the Mailer class

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['email'])) {
    $to = trim($_POST['email']);
    $subject = "Test Email";
    $body = "Hello! This is a test email.";

    $Mailer = new Mailer();
    $sendResult = $Mailer->smtp_mailer($to, $subject, $body);

    if ($sendResult === 'Sent') {
        $message = "Email successfully sent to $to";
    } else {
        $message = "Failed to send email. Error: $sendResult";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Send Test Email</title>
</head>
<body>
    <h2>Send Test Email</h2>
    <form method="post" action="">
        <label for="email">Email Address:</label><br>
        <input type="email" id="email" name="email" required><br><br>
        <button type="submit">Send Email</button>
    </form>

    <?php if($message): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>
</body>
</html>
