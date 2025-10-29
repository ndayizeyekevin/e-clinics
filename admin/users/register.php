<?php
session_start();
if (!isset($_SESSION['damsid']) || $_SESSION['role'] != 'admin') {
    header('location: /dams/logout.php');
    exit;
  }
// Load PHPMailer via Composer autoload if available; otherwise, manually require PHPMailer files.
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require __DIR__ . '/vendor/autoload.php';
} else {
    require_once 'C:/xampp/htdocs/phpmailer/src/Exception.php';
    require_once 'C:/xampp/htdocs/phpmailer/src/PHPMailer.php';
    require_once 'C:/xampp/htdocs/phpmailer/src/SMTP.php';
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/**
 * Returns true if we can fetch headers from google.com
 */
function isOnline(): bool {
    return (bool) @get_headers('https://www.google.com');
}

// Usage:
if (!isOnline()) {
    $_SESSION['registration_status'] = [
        'type' => 'error',
        'message' => "Connection timed out. Please reconnect to the internet and try again."
    ];
    header('Location: ./');
    exit;
} 

include_once('../../includes/dbconnection.php');
// Initializing the db connection file
$pdo = $dbh;

// Initialize appointment message
$appointment_message = '';


// Support Contacts
$supportEmail = "teamfromdams@outlook.com";
$supportPhone = "(+250) 786 591 604";
if (trim($_POST['role']) === 'admin' || trim($_POST['role']) == 'appointment_verifier'){
    // Retrieve and sanitize POST data
    $firstName = trim($_POST['firstName']);
    $lastName  = trim($_POST['lastName']);
    $dob       = trim($_POST['dob']);
    $gender    = trim($_POST['gender']);
    $username  = trim($_POST['username']);
    $telephone = trim($_POST['telephone']);
    $email     = trim($_POST['email']);
    $role      = trim($_POST['role']);
    $adminId   = trim($_POST['adminId']);
    $name      = $firstName;

    if (empty($adminId)) {
        $_SESSION['registration_status'] = [
            'type' => 'error',
            'message' => "admin Id not set!"
        ];
        header('Location: ./');
        exit;
    }

} else if(trim($_POST['role']) =='doctor') {
    // Retrieve and sanitize POST data
    $fullName         = trim($_POST['fullName']);
    $dob              = trim($_POST['dob']);
    $specializationId = trim($_POST['doctor']);
    $gender           = trim($_POST['gender']);
    $username         = trim($_POST['username']);
    $telephone        = trim($_POST['telephone']);
    $email            = trim($_POST['email']);
    $role             = trim($_POST['role']);
    $name             = $fullName;
}
// Generate a secure reset key (for initial activation)
$activationKey = bin2hex(random_bytes(16));
$resetKey = password_hash($activationKey, PASSWORD_DEFAULT);


if (trim($_POST['role']) !=="") {
    $pdo->beginTransaction();
    try {
        if (trim($_POST['role']) === 'admin' || trim($_POST['role']) == 'appointment_verifier') {

            // Check if the email already exists
            $stmt = $pdo->prepare("SELECT userId FROM users WHERE email = :email");
            $stmt->execute(['email' => $email]);
            if ($stmt->rowCount() > 0) {
                $_SESSION['registration_status'] = [
                    'type' => 'error',
                    'message' => "Email already registered!"
                ];
                header('Location: ./');
                exit;
            } else {
                $stmt = $pdo->prepare("SELECT userId FROM users WHERE username = :username");
                $stmt->execute(['username' => $username]);
                if ($stmt->rowCount() > 0) {
                    $_SESSION['registration_status'] = [
                        'type' => 'error',
                        'message' => "Username taken! Choose a different one and try again!"
                    ];
                    header('Location: ./');
                    exit;
                }

            }

            // Check if the email already exists in the tempusers table
            $query = $pdo->prepare("
                SELECT email, username
                FROM tempusers
                WHERE username = :username
                    OR email    = :email
                LIMIT 1
            ");
            $query->execute([
                ':username' => $username,
                ':email'    => $email
            ]);

            $row = $query->fetch(PDO::FETCH_ASSOC);  // one row or false

            if ($row) {
                if ($row['username'] === $username) {
                    $_SESSION['registration_status'] = [
                        'type'    => 'error',
                        'message' => '❌ A user with that username already exists in the temporary deleted users, please choose a different one.'
                    ];
                }
                else {  // it's not the username, so must be the email
                    $_SESSION['registration_status'] = [
                        'type'    => 'error',
                        'message' => '❌ A user with that email already exists in the temporary deleted users, please choose a different one.'
                    ];
                }
                header("Location: ./");
                exit;
            }

            // Insert the new user into a users table with status inactive to be activated later
            // Note: The password is not set here, as the user will set it during activation.
            $sql = "INSERT INTO users (firstName, lastName, dateOfBirth, gender, username, telephone, email, role, resetKey, created_by)
                    VALUES (:firstName, :lastName, :dob, :gender, :username, :telephone, :email, :role, :resetKey, :creator)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
            'firstName'        => $firstName,
            'lastName'         => $lastName,
            'dob'              => $dob,
            'gender'           => $gender,
            'username'         => $username,
            'telephone'        => $telephone,
            'email'            => $email,
            'role'             => $role,
            'resetKey'         => $resetKey,
            'creator'          => $_SESSION['damsid']
            ]);
            
        } else if (trim($_POST['role']) === 'doctor') {
                // Check if the email already exists
                $stmt = $pdo->prepare("SELECT ID FROM tbldoctor WHERE email = :email");
                $stmt->execute(['email' => $email]);
                if ($stmt->rowCount() > 0) {
                    $_SESSION['registration_status'] = [
                        'type' => 'error',
                        'message' => "Email already registered!"
                    ];
                    header('Location: ./');
                    exit;
                } else {
                    $stmt = $pdo->prepare("SELECT ID FROM tbldoctor WHERE username = :username");
                    $stmt->execute(['username' => $username]);
                    if ($stmt->rowCount() > 0) {
                        $_SESSION['registration_status'] = [
                            'type' => 'error',
                            'message' => "Username taken! Choose a different one and try again!"
                        ];
                        header('Location: ./');
                        exit;
                    }
    
                }

                // Check if the email already exists in the tempdoctors table
                
                $query = $pdo->prepare("
                    SELECT Email, Username
                    FROM tempdoctors
                    WHERE Username = :username
                        OR Email    = :email
                    LIMIT 1
                ");
                $query->execute([
                    ':username' => $username,
                    ':email'    => $email
                ]);

                $row = $query->fetch(PDO::FETCH_ASSOC);  // one row or false

                if ($row) {
                    if ($row['Username'] === $username) {
                        $_SESSION['registration_status'] = [
                            'type'    => 'error',
                            'message' => '❌ Doctor with that username already exists in the temporary deleted doctors, please choose a different one.'
                        ];
                    }
                    else {  // it's not the username, so must be the email
                        $_SESSION['registration_status'] = [
                            'type'    => 'error',
                            'message' => '❌ Doctor with that email already exists in the temporary deleted doctors, please choose a different one.'
                        ];
                    }
                    header("Location: ./");
                    exit;
                }

    
                // Insert the new user into a temporary "users" table
                $sql = "INSERT INTO tbldoctor (FullName, DateOfBirth, Gender, Username, MobileNumber, Email, SpecializationID, resetKey, createdBy)
                        VALUES (:fullName, :dob, :gender, :username, :telephone, :email, :specializationId, :resetKey, :creator)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                'fullName'         => $fullName,
                'dob'              => $dob,
                'gender'           => $gender,
                'username'         => $username,
                'telephone'        => $telephone,
                'email'            => $email,
                'specializationId' => $specializationId,
                'resetKey'         => $resetKey,
                'creator'          => $_SESSION['damsid']
                ]);
            }
    } catch (PDOException $e) {
        $pdo->rollBack();
        $_SESSION['registration_status'] = [
            'type' => 'error',
            'message' => "Registration failed: " . $e->getMessage()
        ];
        header('Location: ./');
        exit;
    }

    // Prepare the activation link – note that activation requires the reset key.
    $activationLink = "http://127.0.0.1/dams/auth/activate/?email={$email}&key={$activationKey}";

    // Load the configuration file if available
    if (!file_exists(__DIR__ . '/../../contact/config.php')) {
        $appointment_message = " However, configuration file not found.";
    } else {
        $config = require __DIR__ . '/../../contact/config.php';
        // Define the logo image path (adjust if needed)
        $logoFilePath = $config['logo_path'];
        
    }

    // Send email with reset key using PHPMailer
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = $config['email_username'];
        $mail->Password   = $config['email_password'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        
        // Embed the logo image if it exists
        if (isset($logoFilePath) && file_exists($logoFilePath)) {
            $mail->addEmbeddedImage($logoFilePath, 'logo_cid');
        }

        $mail->isHTML(true);
        $mail->setFrom($config['email_username'], 'E-Clinics');
        $mail->addAddress($email, $name);
        $mail->Subject = 'Activate Your Account';
        $mail->Body    = <<<HTML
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

                
                footer {
                text-align: center;
                color: #ffffff;
                }
                .container {
                padding: 20px;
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
                .footer {
                color: #666;
                font-size: 0.9em;
                }
                .btn {
                    display: inline-block;
                    padding: 10px 20px;
                    background-color: #0d6efd;
                    color: #ffffff !important;  
                    text-align: center;
                    text-decoration: none;
                    border-radius: 5px;
                    font-weight: bold;
                    transition: background-color 0.3s ease;
                }
                .btn:hover {
                    background-color: #0056b3;
                    text-decoration: none;
                }
                </style>
            </head>
            <body>
            <!-- Logo (if you embedded one via emailHandler) -->

            <header>
                <img src='cid:logo_cid' width='40%' style="text-align: center;" alt='E-Clincs Logo'> 
                <h1 style="text-align: center; color: #ffffff !important">{$config['companyTagline']}</h1>
            </header>
            <div class="container"> 

                <h1 style="color: #054866;">Activate Your Account</h1>
                <h3>Hello {$name}, Thank you for registering.</h3>
                <p>To complete your account activation, please click the link or button below. On the activation page, you will be asked to confirm your username, choose a new password, confirm password, and select your role.</p>
                <p><a href='{$activationLink}' class='btn'>Activate Your Account</a></p>
                <p>If the button above does not directly open, click on this link: <a href='{$activationLink}'>{$activationLink}</a></p>
                <p>
                    If you have any questions or concerns, please contact us at <a href="mailto:{$config['supportAddress']}" style="color:#0d6efd;">{$config['supportAddress']}</a> or call {$config['supportPhoneNumber']}.
                <br>
                </p>
                <p>
                Best regards,
                <br>  
                <strong>E-Clinics Team</strong>
                <br>
                </p>
            </div>
            <!-- Footer -->
            <footer>
                
                <p>KK 17 Ave, Kigali, Rwanda</p>
                <p>For further inquiries, please contact us at:<br>
                E-mail: <a href='mailto:{$config["footerEmail"]}'>{$config["footerEmail"]}</a> | Phone: <a href="tel:{$config['supportPhoneNumber']}">{$config["supportPhoneNumber"]}</p>
                <!-- Company Website and other socials -->
                <p style='color: #ffffff;'>For more information, visit our website: <a href='{$config["companyOfficialWebsite"]}' target='_blank'>{$config["companyName"]}</a></p>
                <p style='color: #ffffff;'>Follow us on social media: 
                <a href='{$config["facebook"]}' target='_blank'>Facebook</a> | <a href='{$config["twitter"]}' target='_blank'>Twitter</a> | <a href='{$config["instagram"]}' target='_blank'>Instagram</a> | <a href='{$config["linkedin"]}' target='_blank'>LinkedIn</a></p>
                </p>
                <p style='color: #ffffff;'>Copyright &copy; {$currentYear} {$config["companyName"]}. All rights reserved.</p>
                <p>Powered by <a href='{$config["systemDeveloperWebsite"]}' target='_blank' style='color: #ffffff;'>{$config['systemDeveloper']}</a></p>
                <p style='color: #ffffff;'>This email is generated automatically. Please do not reply.</p>

                <p style='color: #ffffff;'> <strong style="color: #dc3545;">Disclaimer:</strong> This email contains sensitive information. If you are not the intended recipient or have received it by mistake, please delete it immediately and do not disclose its contents.</p>
            </footer>
            
            
            </body>
            </html>
            HTML;
        
        if ($mail->send()) {
            $pdo->commit();
            $_SESSION['registration_status'] = [
                'type' => 'success',
                'message' => "Registration successful! Check your email to activate your account."
            ];
            header('Location: ./');
        } else {
            $pdo->rollBack();
            $_SESSION['registration_status'] = [
                'type' => 'error',
                'message' => "Error sending activation email. User not registered."
            ];
            header('Location: ./');
        }
    } catch (Exception $e) {
        $_SESSION['registration_status'] = [
            'type' => 'error',
            'message' => "User not registered, because activation email could not be sent. Mailer Error: {$mail->ErrorInfo}"
        ];
        $pdo->rollBack();
        header('Location: ./');
    } 

} else {
    $_SESSION['registration_status'] = [
        'type' => 'error',
        'message' => "Bad Request"
    ];
    header('Location: ./');
    exit;
}
?>