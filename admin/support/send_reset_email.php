<?php
session_start();
error_reporting(0);

// Only admin
if (!isset($_SESSION['damsid']) || $_SESSION['role'] !== 'admin') {
    header('Location: /dams/logout.php');
    exit;
} 

/*
   * Returns true if we can fetch headers from google.com
 */
function isOnline(): bool {
  return (bool) @get_headers('https://www.google.com');
}

// Usage:
if (!isOnline()) {
  $_SESSION['registration_status'] = [
    'type' => 'error',
    'message' => '✖ Connection timed out. Please reconnect to the internet and try again.'
  ];
  header("Location: {$returnUrl}");
  exit;
}

require_once '../includes/dbconnection.php';
require_once '../contact/config.php';
require_once '../contact/emailHandler.php';

$connection = $dbh;

// Handle password reset requests
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'reset_password') {
  $type = $_POST['type'];
  $idParam = $_POST[$type === 'doctor' ? 'doctorId' : 'userId'];

  // Fetch target email
  $table = $type === 'doctor' ? 'tbldoctor' : 'users';
  $emailField = $type === 'doctor' ? 'Email' : 'email';
  $idField = $type === 'doctor' ? 'ID' : 'userId';
  $stmt = $connection->prepare("SELECT $emailField FROM $table WHERE $idField = :id");
  $stmt->bindParam(':id', $idParam, PDO::PARAM_INT);
  $stmt->execute();
  $row = $stmt->fetch(PDO::FETCH_ASSOC);
  $email = $row[$emailField] ?? '';

  if (empty($email)) {
    $_SESSION['registration_status'] = [
      'type' => 'error',
      'message' => 'Failed to fetch email target email, contact system provider.'
    ];
    header("Location: {$returnUrl}");
    exit;
  }
  // Generate a reset token and link
  $token = bin2hex(random_bytes(16));
  $hashedToken = password_hash($token, PASSWORD_BCRYPT);
  try {

    // BEGIN TRANSACTION
    $connection->beginTransaction();
    $expiry = date('Y-m-d H:i:s', strtotime('+1 hour')); // Set expiry time to 1 hour from now
    // Store password reset email
    $storeToken = $connection->prepare("UPDATE $table SET passwordRecovery = :token, passwordRecoveryExpiry = :expiry WHERE $idField = :identifier");
    $storeToken->bindParam(':token',      $hashedToken, PDO::PARAM_STR);
    $storeToken->bindParam(':identifier', $idParam,     PDO::PARAM_INT);
    $storeToken->bindParam(':expiry',    $expiry,     PDO::PARAM_STR);
    $storeToken->execute();
    $rowsUpdated = $storeToken->rowCount();

    if ($type == 'doctor') {
      $uRole = 1;
    } else if ($type == 'admin' || $type == 'appointment_verifier') {
      $uRole = 2;
    } 

    $resetLink = "https://{$_SERVER['HTTP_HOST']}/dams/auth/reset/index.php?token={$token}&email={$email}&role={$uRole}";

    
    // TODO: store $token and expiry in DB
    if ($rowsUpdated > 0) {
      $receiverEmail = $email;
      $receiverName  = 'John';
      $emailSubject  = 'Subject here';
      $emailBody     = '<p>Your HTML here</p>';

      $companyLocation = "KK 17 Avenue, Kigali, Rwanda";
      require '../../contact/email.php';


      $emailBody = <<<HTML
      <!DOCTYPE html>
      <html>
      <head>
        <meta charset="UTF-8">
        <title>{$emailSubject}</title>
      </head>
      <body style="font-family: Arial, sans-serif; line-height:1.6; margin:20px;">
        <!-- Logo (if you embedded one via emailHandler) -->
        <p style="text-align:center;">
          <img src="cid:logo_cid" width="100" alt="E-Clinics Logo">
        </p>
        
        <h2 style="color:#054866;">Hello, {$receiverEmail}</h2>
        <p>You recently requested to reset your password for your E-Clinics account. Click the button below to reset it. This reset link is only valid for 1 hour.</p>
        
        <p style="text-align:center; margin:30px 0;">
          <!-- Replace with your real reset link -->
          <a href="{$resetLink}" style="
              background-color:#0d6efd;
              color:#fff;
              padding:12px 24px;
              text-decoration:none;
              border-radius:4px;
              display:inline-block;">
            Reset My Password
          </a>
        </p>
        
        <p>If the button above does not work, copy and paste this URL into your browser:</p>
        <p><a href="{$resetLink}">{$resetLink}</a></p>
        
        <hr style="border:none; border-top:1px solid #ccc; margin:30px 0;">
        
        <p style="color:#666; font-size:0.9em;">
          If you did not request a password reset, please ignore this email or reply to let us know.
        </p>
        <p>
          <strong style="color: #dc3545"></strong>This email contains sensitive information. If you are not the intended recipient or have received it by mistake, please let us know by e-mail reply, delete it immediately and do not disclose its contents.

        </p>
        
        <p style="color:#054866; font-weight:bold; margin-top:20px;">
          E-Clinics Team<br>
          {$companyLocation}<br>
          <a href="mailto:{$config['supportAddress']}" style="color:#054866; text-decoration:none;">
            {$config['supportAddress']}
          </a>
        </p>
      </body>
      </html>
      HTML;

      // now call your handler
      $result = emailHandler($receiverEmail, $receiverName, 'New Contact Message', $emailBody);
      if (!$result){
        $_SESSION['registration_status'] = [
          'type' => 'error',
          'message' => "failed to send email"
        ];
        $connection->rollBack();
        header("Location: {$returnUrl}");
        exit;
      }

      $connection->commit();
      
        $_SESSION['registration_status'] = [
            'type' => 'success',
            'message' => "Password reset email sent to {$email}."
        ];
    } else {
        $_SESSION['registration_status'] = [
            'type' => 'danger',
            'message' => "Failed to send reset email to {$email}."
        ];
    }
  } catch (PDOException $e) {
    // Something went wrong, roll back
    $connection->rollBack();
    error_log("Transaction failed: " . $e->getMessage());
    echo "Transaction rolled back due to an error.";
}

  header("Location: {$returnUrl}");
  exit;
}

// If not POST or wrong action, just redirect back
$_SESSION['registration_status'] = [
    'type'    => 'error',
    'message' => 'Bad request.'
  ];
header("Location: /dams/admin/support/");
exit;
?>