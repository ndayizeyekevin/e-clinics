<?php
// emailHandler.php - Configuration & function only

// Load PHPMailer via Composer or manual
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require __DIR__ . '/vendor/autoload.php';
} else {
    $loadPHPMailer = true;
    // Load PHPMailer from packages.php
    require_once "packages.php";
    foreach ($phpMailerPaths as $file) {
        require_once $file;
    }
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load unified configuration
// config.php should return an associative array with keys:
// smtp_host, smtp_port, email_username, email_password,
// supportAddress (the site-owner recipient), supportName (sender display name),
// logo_path (optional), companyLocation (optional for email templates)
$config = require __DIR__ . '/config.php';

/**
 * Sends an email to the provided receiver.
 *
 * @param string $receiverEmail   Recipient email address
 * @param string $receiverName    Recipient display name
 * @param string $emailSubject    Subject of the email
 * @param string $emailBody       HTML body of the email
 * @return bool|string            True on success; error message on failure
 */
function emailHandler(string $receiverEmail, string $receiverName, string $emailSubject, string $emailBody)
{
    global $config;

    try {
        // Initialize PHPMailer
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host       = $config['smtp_host'];
        $mail->SMTPAuth   = true;
        $mail->CharSet = 'UTF-8';
        $mail->Encoding = 'base64'; 
        $mail->Username   = $config['email_username'];
        $mail->Password   = $config['email_password'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = $config['smtp_port'];

        // Sender & recipient
        $mail->setFrom($config['email_username'], $config['supportName']);
        $mail->addAddress($receiverEmail, $receiverName);

        // Embed logo if provided
        if (!empty($config['logo_path']) && file_exists($config['logo_path'])) {
            $mail->addEmbeddedImage($config['logo_path'], 'logo_cid');
            // Use <img src="cid:logo_cid" alt="Logo"> in $emailBody to display
        }

        // Email settings
        $mail->isHTML(true);
        $mail->Subject = $emailSubject;
        $mail->Body    = $emailBody;

        // Send email
        $mail->send();
        return true;

    } catch (Exception $e) {
        // Log error and return message
        error_log('EmailHandler Error: ' . $e->getMessage());
        return $e->getMessage();
    }
}
?>