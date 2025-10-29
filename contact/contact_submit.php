<?php
// contactHandler.php
session_start();
header('Content-Type: application/json');

/**
   * Returns true if we can fetch headers from google.com
   */
  function isOnline(): bool {
    return (bool) @get_headers('https://www.google.com');
}

// Usage:
if (!isOnline()) {
    $_SESSION['contact_message'] = 
      "<div class='alert alert-danger' role='alert'>
         ✖ Connection timed out. Please reconnect to the internet and try again.
       </div>";
    header("Location: ./");
    exit;
}

// Load PHPMailer
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require __DIR__ . '/vendor/autoload.php';
} else {
  // tell packages.php to load PHPMailer
  $loadPHPMailer = true;
  require_once "packages.php";
    foreach ($phpMailerPaths as $file) {
        require_once $file;
    }
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Required POST fields
$name    = filter_input(INPUT_POST, 'name',    FILTER_SANITIZE_STRING);
$email   = filter_input(INPUT_POST, 'email',   FILTER_VALIDATE_EMAIL);
$subject = filter_input(INPUT_POST, 'subject', FILTER_SANITIZE_STRING);
$message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_STRING);

$receiverName = $name;
if (! $name || ! $email || ! $subject || ! $message) {
  $_SESSION['contact_message'] = 
    '<div class="alert alert-danger" role="alert">
       Please fill in all fields with valid information.
     </div>';
  header('Location: ./');
  exit;
}


// Load configuration file (assumed to be in the same directory)
if (!file_exists(__DIR__ . '/./config.php')) {
  $_SESSION['contact_message'] = " Configuration file not found.";
} else {
  $config = require __DIR__ . '/./config.php';
}

// Common config
$logoFilePath    = $config['logo_path'];
$supportAddress  = $config['email_username'];
$supportName     = $config['support_name'];
$companyLocation = $config['companyLocation'];
$supportEmail    = $config['supportAddress'];
$emailSubject    = 'New Contact: ' . $subject;
$phone           = $config['supportPhoneNumber'];

try {
    // 1) Send to site owner
    $mailOwner = new PHPMailer(true);
    $mailOwner->isSMTP();
    $mailOwner->Host       = 'smtp.gmail.com';
    $mailOwner->SMTPAuth   = true;
    $mailOwner->Username   = $config['email_username'];
    $mailOwner->Password   = $config['email_password'];
    $mailOwner->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mailOwner->Port       = 587;

    $mailOwner->setFrom($config['email_username'], $config['companyName']);
    $mailOwner->addAddress($supportAddress, $supportName);
    $mailOwner->addEmbeddedImage($logoFilePath, 'logo_cid');

    $mailOwner->isHTML(true);
    $mailOwner->Subject = "{$emailSubject}";
    $mailOwner->addReplyTo($config['reply_to'], $config['reply_to_name']);
    $mailOwner->addCC($config['reply_to'], $config['reply_to_name']);
    $emailBodyInner= "
          
        
          <p style='font-size: 1.3em; color: #054866;'>New message from the contact form</p>
          <h2>New message from: <span style='color: #054866;'>$name</span></h2>
          <h4>Name: <span style='color: #054866;'>$name</span></h4>
          <h4>Email: <span style='color: #054866;'>$email</span></h4>
          <blockquote style='border-left: 7px solid #ccc; margin-left: 0; padding-left: 1em; color: #054866;'>
            <p style='font-size: 1.2em; font-weight: bold;'>Message</p>
            " . nl2br($message) . "
          </blockquote>
          <div style='border-top: 4px solid #054866; margin-top: 20px; padding-top: 10px;'>
            <p style='color: #054866; font-weight: bold;'>Received from E-Clinics Website.</p>
          </div>
          
        ";
    // generate full HTML with header/footer:
    $body = require __DIR__ . '/./emailTemplate.php';
    
    
    $body = buildEmailTemplate($config, $emailSubject, '', $emailBodyInner);
    $mailOwner->Body = $body;
    $mailOwner->send();
    $ownerSent = true;

    // 2) Send confirmation to user
    $mailUser = new PHPMailer(true);
    $mailUser->isSMTP();
    $mailUser->Host       = 'smtp.gmail.com';
    $mailUser->SMTPAuth   = true;
    $mailUser->Username   = $config['email_username'];
    $mailUser->Password   = $config['email_password'];
    $mailUser->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mailUser->Port       = 587;

    $mailUser->setFrom($config['email_username'], 'E-Clinics Website');
    $mailUser->addAddress($email, $name);
    $mailUser->addEmbeddedImage($logoFilePath, 'logo_cid');
    $mailUser->addReplyTo($config['reply_to'], $config['reply_to_name']);
    $mailUser->addCC($config['reply_to'], $config['reply_to_name']);
    $mailUser->isHTML(true);
    $mailUser->Subject = "We've Received Your Message";
    $userMailBody  = "
      
          

            <p style='font-size: 1.3em; color: #000;'>Thank you for contacting E-Clinics. We have received your message and will get back to you shortly.</p>
            <p style='font-size: 1em; color: #000;'>If you did not fill out our form or this email was not intended for you, please ignore this message.</p>
            ";
    $userBody = buildEmailTemplate($config, 'Confirmation Email', $receiverName, $userMailBody);
    $mailUser->Body = $userBody;
    $mailUser->send();
    $userSent = true;

    // 4) Both emails succeeded
    $_SESSION['contact_message'] = 
      "<div class='alert alert-success' role='alert'>
         ✔ Thanks for contacting us {$name}, We will get back to you soon! 
       </div>";

} catch (Exception $e) {
    // 5) Something went wrong
    error_log('ContactHandler Error: ' . $e->getMessage());
    $_SESSION['contact_message'] = 
      '<div class="alert alert-danger" role="alert">
         ✖ An error occurred while sending your message: '
         . htmlspecialchars($e->getMessage()) .
      ' </div>';
}
// 6) Redirect back to your form page
header('Location: ./');
exit;

?>