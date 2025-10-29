<?php
ob_start(); // Enable output buffering
session_start();


// Include the database connection file
include_once('../includes/dbconnection.php');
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
    $rawResetKey    = filter_input(INPUT_POST, 'resetKey',           FILTER_UNSAFE_RAW);
    $rawEmail       = filter_input(INPUT_POST, 'email',              FILTER_UNSAFE_RAW);
    $appointment    = filter_input(INPUT_POST, 'appointment',        FILTER_UNSAFE_RAW);
    $rawPassword    = filter_input(INPUT_POST, 'password',           FILTER_UNSAFE_RAW);
    $rawNewPassword = filter_input(INPUT_POST, 'confirmPassword',    FILTER_UNSAFE_RAW);

    // Initialize current year
    $currentYear = date('Y');
    // 2) Trimming and sanitizing inputs
    $resetKey    = trim($rawResetKey);
    $email       = trim($rawEmail);
    $appointment = trim($appointment);
    $password    = trim($rawPassword);
    $newPassword = trim($rawNewPassword);
    
    // Set url for redirection
    $url         = "./?key=" . urlencode($resetKey) . "&email=" . urlencode($email) . "&apt_num=" . urlencode($appointment);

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

    /**
    * Returns true if we can fetch headers from google.com
    */
    function isOnline(): bool {
        return (bool) @get_headers('https://www.google.com');
    }

    // Usage:
    if (!isOnline()) {
    
        $_SESSION['changes_status'] = [
            'type' => 'danger',
            'message' => "❌ Connection timed out. Please reconnect to the internet and try again.",
        ];
        header("Location: {$url}");
        exit;
    }
    

    if (!$email || !$resetKey || !$appointment || !$newPassword) {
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
        // Select the appointment data
            $stmt = $pdo->prepare("SELECT Email As email, Name AS name, recoveryKey, recoveryKeyExpiry FROM tblappointment WHERE AppointmentNumber = :appt_num AND Email = :email");
       

        // Execute the query with a status of active
        $stmt->execute([
            'email'  => $email,
            'appt_num' => $appointment
        ]);
        $userRecord = $stmt->fetch(PDO::FETCH_ASSOC);
        $name = $userRecord['name'];

        if (!$userRecord) {
            // Redirect with error message if no record is found
            $_SESSION['changes_status'] = [
                'type'    => 'danger',
                'message' => '❌ Invalid email or AppointmentNumber.'
            ];
            header("location: {$url}");
            exit;
        }   

        // Validate the reset key
        if (!password_verify($resetKey, $userRecord['recoveryKey'])) {
            // Redirect with error message if the reset key is invalid or expired
            $_SESSION['changes_status'] = [
                'type'    => 'danger',
                'message' => '❌ Invalid or expired recovery key.'
            ];
            header("location: {$url}");
            exit;
        }

        // Check if the password recovery expiry date is still valid
        $expiryDate = $userRecord['recoveryKeyExpiry'];
        if ($expiryDate && strtotime($expiryDate) < time()) {
            // Redirect with error message if the expiry date has passed
            $_SESSION['changes_status'] = [
                'type'    => 'danger',
                'message' => '❌ Activation key has expired.'
            ];
            header("location: {$url}");
            exit;
        }

        // Including configuration file for email
        $config = require_once '../contact/config.php';

        // Prepare the update statement based on role
        
        $sql = "UPDATE tblappointment SET security = :security, recoveryKey = NULL, recoveryKeyExpiry = NULL WHERE Email = :email AND AppointmentNumber = :apt_num";
        
        
        $updateStmt = $pdo->prepare($sql);

        // Execute the update
        if ($updateStmt->execute([
            'security' => $hashedNewPassword,
            'email'    => $email,
            'apt_num' => $appointment
        ])) {
            // Include the email handler
            require '../contact/email.php';
            // Prepare the email content
            $receiverEmail = $email;
            $receiverName  = $name;  // e.g. fetched from DB
            $emailSubject  = "Appointment {$appointment} Security Key Was Successfully Changed";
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

            <h1 style="color: #054866;">Security Key Change Confirmation</h1>
                    <h2 style="color:#054866;">Hello {$receiverName},</h2>
                    <p>We're writing to confirm that your security key was successfully changed on <strong>{$changeDateTime}</strong>.</p>

                    <p>You can now:</p>
                    <ul>
                        <li>🔐 <strong>Log in</strong> using your appointment number and security key to track your appointment</li>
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
                <strong>{$config['support_name']}</strong>
                <br>
                </p>
            </div>
            <!-- Footer -->
            <footer>
                
                <p>{$config['companyLocation']}</p>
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
                'message' => '✅ Your security key successfully changed, confirmation email is sent to your email. Click OK to track your appointment.'
            ];
            // Commit the transaction
            $pdo->commit();
            $activationStatus = $_SESSION['changes_status'];
            // Optionally clear the session variable after capturing the message
            unset($_SESSION['changes_status']);
            unset($_SESSION['error_response']);
            $redirectURL = "{$config["emailUrl"]}/check-appointment/";
            ?>
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset="UTF-8">
                <title>Activation Successful</title>
                <!-- Include SweetAlert2 via CDN -->
                 <link rel="stylesheet" href="../assetss/css/sweetalert2.min.css">
                </head>
                <body>
                    <script src="../assetss/js/sweetalert2.all.min.js"></script>
                    <script>
                // Display SweetAlert2 message
                Swal.fire({
                    icon: '<?php echo addslashes($activationStatus['type'] === "success" ? "success" : "error"); ?>',
                    title: '<?php echo addslashes($activationStatus['type'] === "success" ? "✅ Security Key Successfully Changed" : "Activation Error"); ?>',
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
                'message' => '❌ Error changing your security key.'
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
