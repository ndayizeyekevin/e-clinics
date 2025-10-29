<?php
ob_start(); // Enable output buffering
session_start();


// Include the database connection file
include_once('../../includes/dbconnection.php');
$pdo = $dbh;

/**
 * Redirect with a session status message.
 *
 * @param array  $status An array with keys 'type' and 'message'
 * @param string $url    The URL to redirect to
 */
function redirect_with_status(array $status, $url) {
    $_SESSION['changes_status'] = $status;
    header('Location: ' . $url);
    exit;
}

// Check if the form is submitted properly
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {

    // 1) Fetching raw (unsanitized) inputs
    $rawResetKey    = filter_input(INPUT_POST, 'resetKey',        FILTER_UNSAFE_RAW);
    $rawEmail       = filter_input(INPUT_POST, 'email',           FILTER_UNSAFE_RAW);
    $rawUsername    = filter_input(INPUT_POST, 'username',        FILTER_UNSAFE_RAW);
    $rawPassword    = filter_input(INPUT_POST, 'password',        FILTER_UNSAFE_RAW);
    $rawNewPassword = filter_input(INPUT_POST, 'confirmPassword', FILTER_UNSAFE_RAW);
    $rawRole        = filter_input(INPUT_POST, 'role',            FILTER_UNSAFE_RAW);

    // Initialize current year
    $currentYear = date('Y');
    // 2) Trimming and sanitizing inputs
    $resetKey    = trim($rawResetKey);
    $email       = trim($rawEmail);
    $username    = trim($rawUsername);
    $password    = trim($rawPassword);
    $newPassword = trim($rawNewPassword);
    $role        = trim($rawRole);
    $table      = trim($_POST['table']);
    
    // Set url for redirection
    $url         = "./?token=" . urlencode($resetKey) . "&email=" . urlencode($email) . "&role=" . urlencode($table);

    // Checking if the new password and confirm password match
    if ($newPassword !== $password) {
        // Redirect with error message if passwords do not match
        $_SESSION['changes_status'] = [
            'type'    => 'danger',
            'message' => '❌ Passwords do not match.'
        ];
        header("location: {$url}");
        exit;   
    }
    

    if (!$email || !$resetKey || !$username || !$newPassword || !$role) {
        // Redirect with error message if any input is invalid
        $_SESSION['changes_status'] = [
            'type'    => 'danger',
            'message' => '❌ Invalid input provided.'
        ];
        header("location: {$url}");
        exit;   
    }

    // Hash the new password
    $hashedNewPassword = password_hash($newPassword, PASSWORD_BCRYPT);

    try {
        // Begin a transaction
        $pdo->beginTransaction();
        // Select the appropriate table based on role
        if ($role === 'doctor') {
            $stmt = $pdo->prepare("SELECT Email As email, Username AS username, FullName AS name, passwordRecovery, passwordRecoveryExpiry FROM tbldoctor WHERE Email = :email AND Status = :status");
        } elseif ($role === 'admin' || $role === 'appointment_verifier') {
            $stmt = $pdo->prepare("SELECT email, username, role, firstName AS name, passwordRecovery, passwordRecoveryExpiry FROM users WHERE email = :email AND status = :status");
        } else {
            // Redirect with error message if the role is invalid
            $_SESSION['changes_status'] = [
                'type'    => 'danger',
                'message' => '❌ Invalid role provided.'
            ];
            header("location: {$url}");
            exit;
        }

        // Execute the query with a status of active
        $stmt->execute([
            'email'  => $email,
            'status' => 'active'
        ]);
        $userRecord = $stmt->fetch(PDO::FETCH_ASSOC);
        $name = $userRecord['name'];

        if (!$userRecord) {
            // Redirect with error message if no record is found
            $_SESSION['changes_status'] = [
                'type'    => 'danger',
                'message' => '❌ Invalid email or the account is already activated. Please contact the system administrator.'
            ];
            header("location: {$url}");
            exit;
        }   

        // For non-doctor roles, check that the record's role matches the provided role
        if ($role !== 'doctor' && isset($userRecord['role']) && $userRecord['role'] !== $role) {
            $_SESSION['changes_status'] = [
                'type'    => 'danger',
                'message' => '❌ Role does not match email address.'
            ];
            // Redirect with error message if the role does not match   
            header("location: {$url}");
            exit;
        }

        // Check if the username matches the record in the database
        // Note: Adjust the key based on your database schema
        $dbUsername = $userRecord['username'];
        // print $dbUsername;
        // print $username;
        // exit;
        if ($dbUsername !== $username) {
            // Redirect with error message if the username does not match
            $_SESSION['changes_status'] = [
                'type'    => 'danger',
                'message' => '❌ Username does not match the activation key.'
            ];
            header("location: {$url}");
            exit;
        }

        // Validate the reset key
        if (!password_verify($resetKey, $userRecord['passwordRecovery'])) {
            // Redirect with error message if the reset key is invalid or expired
            $_SESSION['changes_status'] = [
                'type'    => 'danger',
                'message' => '❌ Invalid or expired activation key.'
            ];
            header("location: {$url}");
            exit;
        }

        // Check if the password recovery expiry date is still valid
        $expiryDate = $userRecord['passwordRecoveryExpiry'];
        if ($expiryDate && strtotime($expiryDate) < time()) {
            // Redirect with error message if the expiry date has passed
            $_SESSION['changes_status'] = [
                'type'    => 'danger',
                'message' => '❌ Activation key has expired.'
            ];
            header("location: {$url}");
            exit;
        }

        // Prepare the update statement based on role
        if ($role === 'doctor') {
            $sql = "UPDATE tbldoctor SET Password = :password, passwordRecovery = NULL, passwordRecoveryExpiry = NULL WHERE Email = :email AND Username = :username";
        } elseif ($role === 'admin' || $role === 'appointment_verifier') {
            $sql = "UPDATE users SET Password = :password, passwordRecovery = NULL, passwordRecoveryExpiry = NULL WHERE email = :email AND username = :username";
        }

        $updateStmt = $pdo->prepare($sql);
        // Execute the update
        if ($updateStmt->execute([
            'password' => $hashedNewPassword,
            'email'    => $email,
            'username' => $username
        ])) {
            // Include the email handler
            require '../../contact/email.php';
            // Prepare the email content
            $receiverEmail = $email;
            $receiverName  = $name;  // e.g. fetched from DB
            $emailSubject  = 'Your Password Was Successfully Changed';
            $companyLocation = "KK 17 Avenue, Kigali, Rwanda";
            $changeDateTime  = date('F j, Y \a\t g:i A');  // e.g. “April 30, 2025 at 3:45 PM”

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
                </style>
            </head>
            <body>
            <!-- Logo (if you embedded one via emailHandler) -->

            <header>
                <img src='cid:logo_cid' width='40%' style="text-align: center;" alt='Logo'> 
                <h1 style="text-align: center; color: #ffffff !important">{$config['companyTagline']}</h1>
            </header>
            <div class="container"> 

            <h1 style="color: #054866;">Password Change Confirmation</h1>
                    <h2 style="color:#054866;">Hello {$receiverName},</h2>
                    <p>We're writing to confirm that your password was successfully changed on <strong>{$changeDateTime}</strong>.</p>

                    <p>You can now:</p>
                    <ul>
                        <li>🔐 <strong>Log in</strong> to your account with your new password</li>
                        <li>👤 <strong>Review or update</strong> your profile and security settings</li>
                        <li>📧 <strong>Contact our support team</strong> if you did not authorize this change</li>
                    </ul>

                    <hr style="border:none; border-top:1px solid #ccc; margin:30px 0;">

                    <p style="color:#666; font-size:0.9em;">
                        If you did not perform this action, please <a href="mailto:{$config['supportAddress']}">reply to this email</a> immediately or call our support line.
                    </p>
                <p>
                    <strong style="color: #054866;">Note:</strong>We will never ask for your password or personal information via email.
                </p>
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

            // now send
            $result = emailHandler($receiverEmail, $receiverName, $emailSubject, $emailBody);
            if ($result !== true) {
                // Handle email sending error
                $_SESSION['changes_status'] = [
                    'type'    => 'danger',
                    'message' => '❌ Error sending confirmation email: ' . $result
                ];
                // Rollback the transaction in case of error
                $pdo->rollBack();
                header("location: {$url}");
                exit;
            }
            // Set success status in session
            $_SESSION['changes_status'] = [
                'type'    => 'success',
                'message' => '✅ Your password successfully changed, confirmation email is sent to your email. Click OK to login.'
            ];
            // Commit the transaction
            $pdo->commit();
            $activationStatus = $_SESSION['changes_status'];
            // Optionally clear the session variable after capturing the message
            unset($_SESSION['changes_status']);
            unset($_SESSION['error_response']);
            $redirectURL = '/dams/auth';
            ?>
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset="UTF-8">
                <title>Activation Successful</title>
                <!-- Include SweetAlert2 via CDN -->
                 <link rel="stylesheet" href="../../assetss/css/sweetalert2.min.css">
                </head>
                <body>
                    <script src="../../assetss/js/sweetalert2.all.min.js"></script>
                    <script>
                // Display SweetAlert2 message
                Swal.fire({
                    icon: '<?php echo addslashes($activationStatus['type'] === "success" ? "success" : "error"); ?>',
                    title: '<?php echo addslashes($activationStatus['type'] === "success" ? "✅ Password Successfully Changed" : "Activation Error"); ?>',
                    text: '<?php echo addslashes($activationStatus["message"]); ?>',
                    confirmButtonText: 'Ok'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "<?php echo $redirectURL; ?>";
                    }
                });
            </script>
            </body>
            </html>
            <?php
            exit;
        } else {
            // Redirect with error message if the update fails
            $_SESSION['changes_status'] = [
                'type'    => 'danger',
                'message' => '❌ Error changing your password.'
            ];  
            header("location: {$url}");
            exit;
        }
    } catch (PDOException $e) {
        // Handle database errors gracefully
        $_SESSION['changes_status'] = [
            'type'    => 'danger',
            'message' => '❌ Database error: ' . $e->getMessage()
        ];
        // Rollback the transaction in case of error
        $pdo->rollBack();
        // Redirect with error message
        header("location: {$url}");
        exit;
    }
} else {
    // Handle non-POST requests gracefully
    $_SESSION['changes_status'] = [
        'type'    => 'danger',
        'message' => '❌ Bad request.'
    ];
    // Redirect with error message
    header("location: {$url}");
    exit;
}

ob_end_flush();
?>
