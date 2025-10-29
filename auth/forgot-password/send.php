<?php
session_start();
require '../../includes/dbconnection.php';
require '../../contact/config.php';
require '../../contact/email.php';

$connection = $dbh;

// Quick online check
function isOnline(): bool {
  return (bool) @get_headers('https://www.google.com');
}
if (!isOnline()) {
  $_SESSION['reset_email_status'] = [
    'type'=>'danger',
    'message'=>'✖ Connection timed out. Please reconnect and try again.'
  ];
  header('Location: ./');
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset_password'])) {
  // sanitize
  $roleInput = strtolower(filter_input(INPUT_POST, 'role', FILTER_SANITIZE_STRING));
  $email     = strtolower(filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL));

  // map role
  if ($roleInput === 'doctor') {
    $table      = 'tbldoctor'; $emailCol='Email'; $nameCol='FullName'; $roleCode=1;
  } elseif (in_array($roleInput, ['admin','appointment_verifier'], true)) {
    $table      = 'users';     $emailCol='email'; $nameCol='firstName'; $roleCode=2;
  } else {
    $_SESSION['reset_email_status'] = ['type'=>'danger','message'=>'Invalid role selected.'];
    header('Location: ./'); exit;
  }

  $columns = "{$emailCol}, {$nameCol}";
  if ($roleInput !== 'doctor') {
    $columns .= ", role";
  }
  // fetch user
  $stmt = $connection->prepare("
    SELECT {$columns}
      FROM {$table}
     WHERE {$emailCol} = :email
       AND status      = 'active'
    LIMIT 1
  ");
  $stmt->execute([':email'=>$email]);
  $row = $stmt->fetch(PDO::FETCH_ASSOC);


  if (!$row) {
    $_SESSION['reset_email_status'] = [
      'type'=>'danger',
      'message'=>'No active account found for that email.'
    ];
    header('Location: ./');
    exit;
  }

  if ($roleInput == 'admin' || $roleInput == 'appointment_verifier') {
    $userRole = $row['role'];
    if ($userRole !== $roleInput) {
        $_SESSION['reset_email_status'] = [
            'type'=>'danger',
            'message'=>"The role you selected does not match the email."
        ];
        header('Location: ./');
        exit;
    }
  }
 
  

  $receiverEmail = $row[$emailCol];
  $receiverName  = $row[$nameCol];

  // create token
  $token       = bin2hex(random_bytes(16));
  $hashedToken = password_hash($token, PASSWORD_BCRYPT);
  $expiry      = date('Y-m-d H:i:s', strtotime('+1 hour'));

  try {
    $connection->beginTransaction();

    // store token
    $upd = $connection->prepare("
      UPDATE {$table}
         SET passwordRecovery       = :token,
             passwordRecoveryExpiry = :expiry
       WHERE {$emailCol} = :email
    ");
    $upd->execute([
      ':token'=>$hashedToken,
      ':expiry'=>$expiry,
      ':email'=>$receiverEmail
    ]);
    if ($upd->rowCount() === 0) {
      throw new Exception('Failed to store reset token.');
    }

    // build reset link
    $resetLink = "http://{$_SERVER['HTTP_HOST']}/dams/auth/reset/?token={$token}&email={$receiverEmail}&role={$roleCode}";
    

    // prepare email
    $emailSubject    = 'Password Reset Request';
    $companyLocation = "KK 17 Avenue, Kigali, Rwanda";
    $expReadable     = date('F j, Y g:i A', strtotime($expiry));

    $emailBody = <<<HTML
            <!DOCTYPE html>
            <html>
            <head>
            <meta charset="UTF-8">
            <title>{$emailSubject}</title>
            <style>
                .container, header, footer {
                  font-family: Arial, sans-serif;
                  line-height: 1.6;
                  margin: 0 auto;
                  padding: 20px;
                  width: 600px;
                }
                header, footer {
                  padding: 20px;
                  background-color: #000000;
                  border-bottom: 1px solid #ccc;
                }
                .container {
                  background-color: #ffffff;
                  border-radius: 8px;
                  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                }
                h1 {
                  color: #0d6efd;
                  font-size: 2rem;
                }
                h2 {
                  color: #0d6efd;
                }
                a {
                  color: #0d6efd !important;
                  text-decoration: none;
                }
                a:hover {
                  text-decoration: underline;
                }
                hr {
                  border: none;
                  border-top: 1px solid #ccc;
                  margin: 30px 0;
                }
                footer {
                  color: #ffffff;
                  font-size: 0.9em;
                  text-align: center;
                }
                .btn {
                  display: inline-block;
                  padding: 10px 20px;
                  background-color: #0d6efd;
                  color: #ffffff !important;
                  text-decoration: none;
                  border-radius: 5px;
                }
                .btn:hover {
                  box-shadow: 0 2px 5px rgba(0,0,0,0.2) !important;
                }
            </style>
            </head>
            <body>
              <header>
                <img src="cid:logo_cid" width="40%" alt="Logo">
                <h1 style="text-align:center; color: #ffffff!important">{$config['companyTagline']}</h1>
              </header>
                <div class="container">

                    <h2 style="color: #054866;">Hello {$receiverName},</h2>

                    <p>You requested a password reset. This link is valid until <strong>{$expReadable}</strong>.</p>

                    <p class="text-center">
                    <a href="{$resetLink}" class="btn">Reset My Password</a>
                    </p>

                    <p>If the button doesn't work, copy and paste the link below into your browser:</p>
                    <p>{$resetLink}</a></p>

                    <hr>

                    <p>If you didn't request this, ignore this email or <a href="mailto:{$config['supportAddress']}">contact us</a>.</p>

                </div>
                <footer>
                  <p>{$companyLocation}</p>
                  <p>For further inquiries:
                    <br>
                    E-mail: <a href="mailto:{$config['footerEmail']}">{$config['footerEmail']}</a> |
                    Phone: <a href="tel:{$config['supportPhoneNumber']}">{$config['supportPhoneNumber']}</a>
                  </p>
                  <p style="color: #ffffff;">
                    For more information, visit:
                    <a href="{$config['companyOfficialWebsite']}" target="_blank">
                      {$config['companyName']}
                    </a>
                  </p>
                  <p style="color: #ffffff;">
                    Follow us:
                    <a href="{$config['facebook']}" target="_blank">Facebook</a> |
                    <a href="{$config['twitter']}" target="_blank">Twitter</a> |
                    <a href="{$config['instagram']}" target="_blank">Instagram</a> |
                    <a href="{$config['linkedin']}" target="_blank">LinkedIn</a>
                  </p>
                  <p style="color: #ffffff;">&copy; {$currentYear} {$config['companyName']}. All rights reserved.</p>
                  <p style="color: #ffffff;">
                    Powered by
                    <a href="{$config['systemDeveloperWebsite']}" target="_blank" style="color: #ffffff;">
                      {$config['systemDeveloper']}
                    </a>
                  </p>
                  <p style="color: #ffffff;">
                    This email is generated automatically. Please do not reply.
                  </p>
                  <p style="color: #ffffff;">
                    <strong style="color: #dc3545;">Disclaimer:</strong>
                    This email contains sensitive information. If you are not the intended recipient, please delete it immediately.
                  </p>
                </footer>
            </body>
            </html>

        HTML;

    // send
    if (!emailHandler($receiverEmail,$receiverName,$emailSubject,$emailBody)) {
      throw new Exception('Failed to send email.');
    }

    $connection->commit();
    $_SESSION['reset_email_status'] = [
      'type'=>'success',
      'message'=>"Reset email sent to {$receiverEmail}."
    ];

  } catch (Exception $e) {
    $connection->rollBack();
    $_SESSION['reset_email_status'] = [
      'type'=>'danger',
      'message'=>$e->getMessage()
    ];
  }

  header('Location: index.php');
  exit;
}

// fallback
$_SESSION['reset_email_status'] = ['type'=>'danger','message'=>'Invalid request.'];
header('Location: index.php');
exit;
?>