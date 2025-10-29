<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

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



// Utility function to generate a random key
function generateRandomKey($length = 10) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = 'OAPS-';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}

// Database & Config Setup
include('../doctor/includes/dbconnection.php');  // adjust path as needed

if(isset($_POST['submit'])){
    // Retrieve form data
    $name            = $_POST['name'];
    $mobnum          = $_POST['phone'];
    $email           = $_POST['email'];
    $appdate         = $_POST['date'];
    
    // Instead of getting a single "time" field, build the time from the hour, minute, and AM/PM selects.
    $hour   = isset($_POST['hour']) ? $_POST['hour'] : '';
    $minute = isset($_POST['minute']) ? $_POST['minute'] : '';
    $ampm   = isset($_POST['ampm']) ? $_POST['ampm'] : '';

    // Store POST data in session in case we need to repopulate the form
    $_SESSION['old'] = $_POST;
    
    if(empty($hour) || empty($minute) || empty($ampm)){
        $appointment_message = "Please select a valid appointment time.";
    } else {
        // Format the time as "HH:MM AM/PM"
        $rawTime = sprintf("%02d:%02d %s", $hour, $minute, $ampm);
        $aaptime = date("H:i", strtotime($rawTime)); // Converts to 24-hour format
        
        $specialization  = $_POST['specialization'];
        $doctorlist      = $_POST['doctorlist'];
        $security        = $_POST['security'];
        $verifySecurity  = $_POST['verifySecurity'];
        $message         = $_POST['message'];
        $url             = $_POST['url'];

        // Validate security keys
        if($security !== $verifySecurity){
            $appointment_message = "Security and Verify Security do not match!";
        } else {
            $security = password_hash($verifySecurity, PASSWORD_DEFAULT);
            $aptnumber = mt_rand(100000000, 999999999);
            $cdate     = date('Y-m-d');
            $apointmentId = generateRandomKey(8);

            // Validate appointment date
            if($appdate <= $cdate){
                $appointment_message = "Appointment date must be greater than today’s date.";
            } else {
                try {
                    // Begin a transaction
                    $dbh->beginTransaction();
                
                    // Insert appointment into the database
                    $sql = "INSERT into tblappointment(AppointmentNumber, Name, MobileNumber, Email, AppointmentDate, AppointmentTime, Specialization, Doctor, Message, security)
                            VALUES(:aptnumber, :name, :mobnum, :email, :appdate, :aaptime, :specialization, :doctorlist, :message, :security)";
                    $query = $dbh->prepare($sql);
                    $query->bindParam(':aptnumber',      $aptnumber,        PDO::PARAM_STR);
                    $query->bindParam(':name',           $name,             PDO::PARAM_STR);
                    $query->bindParam(':mobnum',         $mobnum,           PDO::PARAM_STR);
                    $query->bindParam(':email',          $email,            PDO::PARAM_STR);
                    $query->bindParam(':appdate',        $appdate,          PDO::PARAM_STR);
                    $query->bindParam(':aaptime',        $aaptime,          PDO::PARAM_STR);
                    $query->bindParam(':specialization', $specialization,   PDO::PARAM_STR);
                    $query->bindParam(':doctorlist',     $doctorlist,       PDO::PARAM_STR);
                    $query->bindParam(':message',        $message,          PDO::PARAM_STR);
                    $query->bindParam(':security',       $security,         PDO::PARAM_STR);
                    $query->execute();
                    $LastInsertId = $dbh->lastInsertId();
                
                    if ($LastInsertId > 0) {
                        // If save was successful, clear the old data
                        unset($_SESSION['old']);
                        $appointment_message = "Your appointment has been saved.";
                
                        // Load configuration file (assumed to be in the same directory)
                        if (!file_exists(__DIR__ . '/../contact/config.php')) {
                            $appointment_message .= " However, configuration file not found.";
                        } else {
                            $config = require __DIR__ . '/../contact/config.php';
                            // Define the logo image path (adjust if needed)
                            $logoFilePath = 'C:/xampp/htdocs/dams/images/logo.png';

                            // Support Contacts
                            $supportEmail = $config['supportAddress'];
                            $supportPhone = $config['footerPhone'];
                            $companyLocation = $config['companyLocation'];
                            $logoPath = $config['logo_path'];
                            $currentYear = date("Y");
                
                            // Send confirmation email using PHPMailer
                            try {
                                $mail = new PHPMailer(true);
                                $mail->isSMTP();
                                $mail->Host       = 'smtp.gmail.com';
                                $mail->SMTPAuth   = true;
                                $mail->Username   = $config['email_username'];
                                $mail->Password   = $config['email_password'];
                                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                                $mail->Port       = 587;
                
                                $mail->setFrom('no-reply@eclinics.com', 'E-Clinics');
                                $mail->addAddress($email, $name);
                
                                // Embed the logo image if it exists
                                if (file_exists($logoFilePath)) {
                                    $mail->addEmbeddedImage($logoFilePath, 'logo_cid');
                                }
                
                                $mail->isHTML(true);
                                $mail->Subject = "We've Received Your Appointment Request";
                
                                // Create a tracking URL (update with your actual domain/path)
                                $trackUrl = "http://127.0.0.1/dams/check.php?searchdata=" . $aptnumber;
                
                                $mail->Body = <<<HTML
                                    <!DOCTYPE html>
                                    <html>
                                    <head>
                                    <meta charset="UTF-8">
                                    <title>Email</title>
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
                                            background-color: #0d6efd;
                                            color: #ffffff !important;
                                            padding: 12px 24px;
                                            text-decoration: none;
                                            border-radius: 4px;
                                            display: inline-block;
                                        }
                                        .btn:hover {
                                            background-color: #0056b3;
                                        }
                                        </style>
                                    </head>
                                    <body>
                                    <!-- Logo (if you embedded one via emailHandler) -->

                                    <header>
                                        <img src='cid:logo_cid' width='40%' style="text-align: center;" alt='Logo'> 
                                        <h1 style="text-align: center; color: #ffffff !important;">{$config['companyTagline']}</h1>
                                    </header>
                                    <div class="container"> 

                                        <h2 style="color: #054866;">Hello {$name},</h2>
                                        
                                        <p>Your appointment has been scheduled successfully. Here are your appointment details:</p>
                                        <ul>
                                            <li><strong>Appointment Number:</strong> {$aptnumber}</li>
                                            <li><strong>Appointment Date:</strong> {$appdate}</li>
                                            <li><strong>Appointment Time:</strong> {$aaptime}</li>
                                        </ul>
                                        <p>To track your appointment status, please click the button below:</p>
                                        <p>
                                            <a href='{$trackUrl}' class='btn'>Track Your Appointment</a>
                                        </p>
                                        <p> 
                                            If the above button does not directly open, copy and paste the link below in your browser.
                                        </p>
                                        <p><a href='{$trackUrl}'>{$trackUrl}</a></p>

                                        <p>We look forward to serving you!</p>
                                        <br>
                                        <p>
                                            <span style='color: #fa0906;'>Please note:</span> Do not reply to this email. This email is sent from an unattended mailbox. Replies will not be read.</p>

                                        <hr style="border:none; border-top:1px solid #ccc; margin:30px 0;">
                                        
                                        <p>
                                            Thank you for choosing E-Clinics. We're reviewing your request now and will send you an update with your appointment details soon.
                                        </p>
                                        <p>
                                            In the meantime, if you have any questions, feel free to contact our support team at <a href="mailto:{$config['supportAddress']}" style="color:#0d6efd;">{$config['supportAddress']}</a> or call {$config['supportPhoneNumber']}.
                                        <br>
                                        </p>
                                        <p>
                                            Warm regards,
                                        <br>  
                                        <strong>The E-Clinics Team</strong>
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
                
                                $mail->send();
                                $appointment_message .= " A confirmation email has been sent to your email address.";
                
                                // Commit the transaction if everything is successful
                                $dbh->commit();
                            } catch (Exception $e) {
                                // Rollback the transaction if the email sending fails
                                $dbh->rollBack();
                                error_log("Error sending confirmation email: " . $mail->ErrorInfo);
                                $appointment_message = "Something went wrong while sending the confirmation email. The appointment has not been saved. Please check your internet connection and try again.";
                            }
                        }
                    } else {
                        // If the insert was not successful, roll back just in case
                        $dbh->rollBack();
                        $appointment_message = "Something went wrong. Please try again.";
                    }
                } catch (Exception $ex) {
                    // Rollback if any exception occurred during the transaction
                    $dbh->rollBack();
                    error_log("Transaction failed: " . $ex->getMessage());
                    $appointment_message = "An error occurred while processing your appointment. Please try again later.";
                }
                
        }
    }
    }
} else {
    $appointment_message = "Invalid request.";
}
// Define the success phrases to check for:
    $successPhrase1 = " A confirmation email has been sent to your email address.";
    $successPhrase2 = " However, there was an error sending the confirmation email.";
    
    // Check if the $appointment_message does NOT contain either success phrase.
    if (strpos($appointment_message, $successPhrase1) === false && strpos($appointment_message, $successPhrase2) === false) {
        // An error occurred that is not related to email success/failure
        // Save all POST data in session for repopulation
        $_SESSION['old'] = $_POST;
        // Set a generic error message (or customize as needed)
        $_SESSION['appointment_message'] = $appointment_message;
        
        // Redirect back to index.php using PHP header redirection
        header("Location: {$url}?message=" . urlencode($_SESSION['appointment_message']));
        exit();
    } else {
        // Otherwise, if $appointment_message contains one of the success phrases,
        // perform a JavaScript redirect.
        $message = urlencode($appointment_message);
        header('Location: ' . $url . '?message=' . $message);
        exit;
    }
    ?>
