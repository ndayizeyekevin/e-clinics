<?php
session_start();
if(!isset($_SESSION['damsid'])) {
    header('location:logout.php');
    exit;
}

// Enable full error reporting for development (adjust for production as needed)
error_reporting(E_ALL);
ini_set('display_errors', 1);

require('includes/dbconnection.php');
if (!isset($_SESSION['damsid']) || strlen($_SESSION['damsid']) == 0) {
    header('location:logout.php');
    exit;
}

// Load PHPMailer (using Composer autoload if available, otherwise include manually)
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require __DIR__ . '/vendor/autoload.php';
} else {
    require_once 'C:/xampp/htdocs/phpmailer/src/Exception.php';
    require_once 'C:/xampp/htdocs/phpmailer/src/PHPMailer.php';
    require_once 'C:/xampp/htdocs/phpmailer/src/SMTP.php';
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Define the path to the logo image (using relative path)
$logoFilePath = __DIR__ . '/../images/logo.jpg';

// Set contact support variables (update these with your actual support details)
$supportEmail = "teamfromdams@outlook.com";
$supportPhone = "(+250) 786 591 604";

/**
 * Sends an email using PHPMailer.
 *
 * @param string $to Recipient email address.
 * @param string $toName Recipient name.
 * @param string $subject Email subject.
 * @param string $body HTML body of the email.
 * @param array  $config Email configuration (credentials).
 * @param string $logoFilePath Path to the logo image.
 * @return bool True on success, false on failure.
 */
function sendEmail($to, $toName, $subject, $body, $config, $logoFilePath) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = $config['email_username'];
        $mail->Password   = $config['email_password'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom($config['email_username'], 'E-Clinics');
        $mail->addAddress($to, $toName);

        // Embed the logo image if it exists.
        if (file_exists($logoFilePath)) {
            $mail->addEmbeddedImage($logoFilePath, 'logo_cid', 'logo.jpg', 'base64', 'image/jpeg');
        }

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Mailer Error: " . $mail->ErrorInfo);
        return false;
    }
}

$emailSent = false;
$emailMessage = "";
$alertScript = ""; // Will hold the SweetAlert2 script to be output in the HTML

if (isset($_POST['update_submit'])) {
    try {
        // Sanitize GET and POST data.
        $eid           = filter_input(INPUT_GET, 'editid', FILTER_SANITIZE_STRING);
        $aptid         = filter_input(INPUT_GET, 'aptid', FILTER_SANITIZE_STRING);
        $status        = filter_input(INPUT_POST, 'status', FILTER_SANITIZE_STRING);
        $remark        = filter_input(INPUT_POST, 'remark', FILTER_SANITIZE_STRING);
        $cancel_reason = filter_input(INPUT_POST, 'cancel_reason', FILTER_SANITIZE_STRING);
        $reschedule_date = filter_input(INPUT_POST, 'reschedule_date', FILTER_SANITIZE_STRING);
        $reschedule_time = filter_input(INPUT_POST, 'reschedule_time', FILTER_SANITIZE_STRING);

        // Update the appointment record
        $sql = "UPDATE tblappointment
                SET Status = :status,
                    Remark = :remark,
                    CancelReason = :cancel_reason,
                    RescheduleDate = :reschedule_date,
                    RescheduleTime = :reschedule_time
                WHERE ID = :eid";
        $query = $dbh->prepare($sql);
        $query->bindParam(':status', $status, PDO::PARAM_STR);
        $query->bindParam(':remark', $remark, PDO::PARAM_STR);
        $query->bindParam(':cancel_reason', $cancel_reason, PDO::PARAM_STR);
        $query->bindParam(':reschedule_date', $reschedule_date, PDO::PARAM_STR);
        $query->bindParam(':reschedule_time', $reschedule_time, PDO::PARAM_STR);
        $query->bindParam(':eid', $eid, PDO::PARAM_STR);
        $query->execute();

        // Fetch updated appointment record to get patient details
        $sql_fetch = "SELECT * FROM tblappointment WHERE ID = :eid";
        $query_fetch = $dbh->prepare($sql_fetch);
        $query_fetch->bindParam(':eid', $eid, PDO::PARAM_STR);
        $query_fetch->execute();
        $appointment = $query_fetch->fetch(PDO::FETCH_OBJ);
        if (!$appointment) {
            throw new Exception("Appointment not found.");
        }
        $patient_email = htmlspecialchars($appointment->Email);
        $patient_name  = htmlspecialchars($appointment->Name);

        // Load email configuration (assumed to be in ../appointment/config.php)
        $configFile = __DIR__ . '/../appointment/config.php';
        if (!file_exists($configFile)) {
            throw new Exception("Configuration file not found.");
        }
        $config = require $configFile;

        // Define additional required variables
        $supportPhone  = isset($config['supportPhone']) ? $config['supportPhone'] : '(+250) 786591604';
        $supportEmail  = isset($config['supportEmail']) ? $config['supportEmail'] : 'teamfromdams@outlook.com';
        $logoFilePath  = isset($config['logoFilePath']) ? $config['logoFilePath'] : __DIR__ . '/../images/logo.jpg';

        // Check for required session variables and set default values if not available
        $doctor          = isset($_SESSION['doctor']) ? $_SESSION['doctor'] : 'Doctor';
        $appointmentDate = isset($_SESSION['date']) ? $_SESSION['date'] : 'Date not set';
        $appointmentTime = isset($_SESSION['time']) ? $_SESSION['time'] : 'Time not set';

        // Prepare email content based on appointment status
        if ($status === "Canceled") {
            $subject = "Appointment Cancellation Notice";
            $body = "
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset='UTF-8'>
                <title>Appointment Cancellation</title>
                <style>
                    .btn { display: inline-block; padding: 10px 20px; color: #ffffff; text-decoration: none; border-radius: 5px; margin: 5px; }
                    .btn-danger { background-color: #dc3545; }
                    .btn-success { background-color: #28a745; }
                    .email-footer {
                        margin-top: 30px;
                        border-top: 1px solid #6c757d;
                        padding-top: 15px;
                        font-size: 12px;
                        color: #6c757d;
                    }
                </style>
            </head>
            <body style='font-family: Arial, sans-serif; line-height: 1.6; margin: 20px;'>
                <img src='cid:logo_cid' width='80px' alt='Logo'>
                <h2>Dear {$patient_name},</h2>
                <p>We regret to inform you that your upcoming appointment with {$doctor} on {$appointmentDate} at {$appointmentTime} has been canceled.</p>
                <p><strong>Reason for cancellation:</strong> " . htmlspecialchars($cancel_reason) . ". We apologize for any inconvenience this may cause. Please contact us at {$supportPhone} or {$supportEmail} to reschedule.</p>";
            // Include reschedule info if provided.
            if (!empty($reschedule_date) && !empty($reschedule_time)) {
                $acceptLink = "http://127.0.0.1/dams/appointmentReschedule/?searchdata=" . urlencode($appointment->AppointmentNumber) . "&action=accept";
                $body .= "
                    <p><strong>New Proposed Date & Time:</strong> " . htmlspecialchars($reschedule_date) . " at " . htmlspecialchars($reschedule_time) . "</p>
                    <p>Please click one of the following options:</p>
                    <a href='{$acceptLink}' class='btn btn-success'>Accept Reschedule</a>";
            }
            $body .= "
                <p>View your appointment details by clicking the button below:</p>
                <a href='http://127.0.0.1/dams/check.php?searchdata=" . urlencode($appointment->AppointmentNumber) . "' class='btn' style='background-color:#007bff;'>View Appointment Details</a>
                <hr>
                <p>If you have any questions, please contact our support:
                  <br>
                  E-mail: <a href='mailto:" . htmlspecialchars($supportEmail) . "'>" . htmlspecialchars($supportEmail) . "</a>
                  <br>
                  Phone: " . htmlspecialchars($supportPhone) . "
                </p>
                <p>Best regards,<br>E-Clinics Team</p>
                <div class='email-footer'>
                    <p><strong>E-Clinics Headquarters</strong></p>
                    <p>KK 17 Ave,<br>Kigali, Rwanda</p>
                    <p>For further inquiries, please contact us at:<br>
                    E-mail: <a href='mailto:" . htmlspecialchars($supportEmail) . "'>" . htmlspecialchars($supportEmail) . "</a> | Phone: " . htmlspecialchars($supportPhone) . "</p>
                </div>
            </body>
            </html>";
            $emailSent = sendEmail($patient_email, $patient_name, $subject, $body, $config, $logoFilePath);
            $emailMessage = $emailSent ? "Cancellation email sent successfully." : "Cancellation email failed to send.";
        } elseif ($status === "Approved") {
            $subject = "Appointment Approval Message";
            $body = "
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset='UTF-8'>
                <title>Appointment Approved</title>
                <style>
                    .btn { display: inline-block; padding: 10px 20px; background-color: #28a745; color: #ffffff; text-decoration: none; border-radius: 5px; margin: 5px; }
                    .email-footer {
                        margin-top: 30px;
                        border-top: 1px solid #6c757d;
                        padding-top: 15px;
                        font-size: 12px;
                        color: #6c757d;
                    }
                </style>
            </head>
            <body style='font-family: Arial, sans-serif; line-height: 1.6; margin: 20px;'>
                <img src='cid:logo_cid' width='80px' alt='Logo'>
                <h2>Hello {$patient_name},</h2>
                <p>Your appointment has been approved. We look forward to seeing you.</p>
                <p>
                    <a href='http://127.0.0.1/dams/appointment.php?app_id=" . urlencode($appointment->ID) . "&appNumber=" . urlencode($appointment->AppointmentNumber) . "' class='btn' style='background-color: #17a2b8;'>View | Print Your Appointment</a>
                    <a href='http://127.0.0.1/dams/generate_pdf.php?app_id=" . urlencode($appointment->ID) . "&appNumber=" . urlencode($appointment->AppointmentNumber) . "' class='btn' style='background-color: #198754;'>Download Your Appointment</a>
                </p>
                <hr>
                <br>
                <p style='color: #fa0906;'>Please note: Do not reply to this email. This email is sent from an unattended mailbox.</p>
                <br>
                <p style='color: #000000;'>This email contains sensitive information. If you are not the intended recipient, please delete it immediately.</p>
                <br>
                <p>If you have any questions, please contact our support:
                <br>
                  E-mail: <a href='mailto:" . htmlspecialchars($supportEmail) . "'>" . htmlspecialchars($supportEmail) . "</a>
                  <br>
                  Phone: " . htmlspecialchars($supportPhone) . "
                </p>
                <p>Best regards,<br>E-Clinics Team</p>
                <div class='email-footer'>
                    <p><strong>E-Clinics Headquarters</strong></p>
                    <p>KK 17 Ave,<br>Kigali, Rwanda</p>
                    <p>For further inquiries, please contact us at:<br>
                    E-mail: <a href='mailto:" . htmlspecialchars($supportEmail) . "'>" . htmlspecialchars($supportEmail) . "</a> | Phone: " . htmlspecialchars($supportPhone) . "</p>
                </div>
            </body>
            </html>";
            $emailSent = sendEmail($patient_email, $patient_name, $subject, $body, $config, $logoFilePath);
            $emailMessage = $emailSent ? "Approval email sent successfully." : "Approval email failed to send.";
        }

        // Build final message including update confirmation and email status.
        $finalMessage = "Remark and status have been updated. " . $emailMessage;
        $alertIcon = $emailSent ? "success" : "error";
        $alertScript = "<script>
                            document.addEventListener('DOMContentLoaded', function(){
                                Swal.fire({
                                    title: 'Update Status',
                                    text: '" . addslashes($finalMessage) . "',
                                    icon: '" . $alertIcon . "',
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    window.location.href = 'all-appointment.php';
                                });
                            });
                        </script>";
    } catch (Exception $ex) {
        error_log('Error processing appointment update: ' . $ex->getMessage());
        $alertScript = "<script>
                            document.addEventListener('DOMContentLoaded', function(){
                                Swal.fire({
                                    title: 'Error',
                                    text: 'An error occurred: " . addslashes($ex->getMessage()) . "',
                                    icon: 'error',
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    window.location.href = 'all-appointment.php';
                                });
                            });
                        </script>";
    }
}
?>