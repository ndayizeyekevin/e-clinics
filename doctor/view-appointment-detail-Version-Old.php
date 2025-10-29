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
if (strlen($_SESSION['damsid']) == 0 || $_SESSION["role"] != 'doctor') {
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

$emailSent   = false;
$emailMessage = "";
$alertScript  = ""; // Will hold the SweetAlert2 script to be output in the HTML

if (isset($_POST['update_submit'])) {
    try {
        // Begin transaction
        $dbh->beginTransaction();
        
        // Sanitize GET and POST data using FILTER_DEFAULT
        $eid             = filter_input(INPUT_GET, 'editid', FILTER_DEFAULT);
        $aptid           = filter_input(INPUT_GET, 'aptid', FILTER_DEFAULT);
        $status          = filter_input(INPUT_POST, 'status', FILTER_DEFAULT);
        $cancel_reason   = filter_input(INPUT_POST, 'cancel_reason', FILTER_DEFAULT);
        $reschedule_date = filter_input(INPUT_POST, 'reschedule_date', FILTER_DEFAULT);
        $reschedule_time = filter_input(INPUT_POST, 'reschedule_time', FILTER_DEFAULT);

        // For remark, remove any HTML tags.
        $remark         = strip_tags(filter_input(INPUT_POST, 'remark', FILTER_DEFAULT));


        // Update the appointment record.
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

        // Fetch updated appointment record to get patient details.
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
        $configFile = __DIR__ . '/../contact/config.php';
        if (!file_exists($configFile)) {
            throw new Exception("Configuration file not found.");
        }
        $config = require $configFile;

        // Define additional required variables.
        $supportPhone  = isset($config['supportPhone']) ? $config['supportPhone'] : '(+250) 786591604';
        $supportEmail  = isset($config['supportEmail']) ? $config['supportEmail'] : 'teamfromdams@outlook.com';
        $logoFilePath  = isset($config['logoFilePath']) ? $config['logoFilePath'] : __DIR__ . '/../images/logo.jpg';

        // Check for required session variables and set default values if not available.
        $doctor          = isset($_SESSION['doctor']) ? $_SESSION['doctor'] : 'Doctor';
        $appointmentDate = isset($_SESSION['date']) ? $_SESSION['date'] : 'Date not set';
        $appointmentTime = isset($_SESSION['time']) ? $_SESSION['time'] : 'Time not set';

        // Prepare email content based on appointment status.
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
        } else {
            // For other statuses, no email is sent.
            $emailMessage = "No email sent.";
        }

        // If the email failed to send (when expected), roll back the transaction.
        if (($status === "Canceled" || $status === "Approved") && !$emailSent) {
            throw new Exception("Email sending failed. Transaction will be rolled back.");
        }
        
        // Commit the transaction if everything was successful.
        $dbh->commit();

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
        // Rollback if any exception occurred during the transaction.
        $dbh->rollBack();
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
<!DOCTYPE html>
<html lang="en">
<head>
    <title>View Appointment Detail</title>
    <link rel="icon" href="../images/icon.svg" type="image/x-icon"> 
    <link rel="shortcut icon" href="../images/logo.jpg" type="image/x-icon">
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"> -->
    <link rel="stylesheet" href="libs/bower/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="libs/bower/material-design-iconic-font/dist/css/material-design-iconic-font.css">
    <link rel="stylesheet" href="libs/bower/animate.css/animate.min.css">
    <link rel="stylesheet" href="libs/bower/fullcalendar/dist/fullcalendar.min.css">
    <link rel="stylesheet" href="libs/bower/perfect-scrollbar/css/perfect-scrollbar.css">
    <link rel="stylesheet" href="assets/css/bootstrap.css">
    <link rel="stylesheet" href="assets/css/core.css">
    <link rel="stylesheet" href="assets/css/app.css">
    <!-- <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Raleway:400,500,600,700,800,900,300"> -->
    <!-- SweetAlert2 JS -->
    <script src="/dams/assetss/js/sweetalert2.all.min.js"></script>
    <script src="libs/bower/breakpoints.js/dist/breakpoints.min.js"></script>
    <script>
        Breakpoints();
    </script>
    <style>
      /* Overlay style for processing data */
      #overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        display: none;
        justify-content: center;
        align-items: center;
        z-index: 2000;
        font-size: 1.25em;
      }
      b { font-size: 30px; }
      .spinner-box { text-align: center; color: white; }
    </style>
</head>
<body class="menubar-left menubar-unfold menubar-light theme-primary">
    <?php include_once('includes/header.php'); ?>
    <?php include_once('includes/sidebar.php'); ?>
    <!-- APP MAIN -->
    <main id="app-main" class="app-main">
      <div class="wrap">
        <section class="app-content">
            <div class="row">
                <!-- Appointment Details Table -->
                <div class="col-md-12">
                    <div class="widget">
                        <header class="widget-header">
                            <h4 class="widget-title" style="color: blue">Appointment Details</h4>
                        </header>
                        <hr class="widget-separator">
                        <div class="widget-body">
                            <div class="table-responsive">
                                <?php
                                $eid = filter_input(INPUT_GET, 'editid', FILTER_SANITIZE_SPECIAL_CHARS);

                                $sql = "SELECT * FROM tblappointment WHERE ID = :eid";
                                $query = $dbh->prepare($sql);
                                $query->bindParam(':eid', $eid, PDO::PARAM_STR);
                                $query->execute();
                                $results = $query->fetchAll(PDO::FETCH_OBJ);
                                if ($query->rowCount() > 0) {
                                    foreach ($results as $row) { ?>
                                        <table border="1" class="table table-bordered mg-b-0">
                                            <tr>
                                                <th>Appointment Number</th>
                                                <td><?php echo htmlspecialchars($row->AppointmentNumber); ?></td>
                                                <th>Patient Name</th>
                                                <td><?php echo htmlspecialchars($row->Name); ?></td>
                                            </tr>
                                            <tr>
                                                <th>Mobile Number</th>
                                                <td><?php echo htmlspecialchars($row->MobileNumber); ?></td>
                                                <th>Email</th>
                                                <td><?php echo htmlspecialchars($row->Email); ?></td>
                                            </tr>
                                            <tr>
                                                <th>Appointment Date</th>
                                                <td>
                                                  <?php 
                                                      echo htmlspecialchars($row->AppointmentDate); 
                                                      $_SESSION['date'] = $row->AppointmentDate;
                                                  ?>
                                                </td>
                                                <th>Appointment Time</th>
                                                <td>
                                                  <?php 
                                                      echo htmlspecialchars($row->AppointmentTime); 
                                                      $_SESSION['time'] = $row->AppointmentTime;
                                                  ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>Application Date</th>
                                                <td><?php echo htmlspecialchars($row->ApplyDate); ?></td>
                                                <th>Appointment Status</th>
                                                <td colspan="4"><?php echo htmlspecialchars($row->Status); ?></td>
                                            </tr>
                                            <tr>
                                                <th>Patient Message</th>
                                                <?php if (empty($row->Message)) { ?>
                                                    <td colspan="3">No Message</td>
                                                <?php } else { ?>
                                                    <td colspan="3" class="text-primary">
                                                        <?php echo htmlspecialchars($row->Message); ?>
                                                    </td>
                                                <?php } ?>
                                            </tr>
                                            <tr>
                                                <th>Remark</th>
                                                <?php if (empty($row->Remark)) { ?>
                                                    <td colspan="3" class="text-success">No Remark So Far</td>
                                                <?php } else { ?>
                                                    <td colspan="3"><?php echo htmlspecialchars($row->Remark); ?></td>
                                                <?php } ?>
                                            </tr>
                                        </table>
                                <?php }
                                } ?>
                            </div>
                            <br>
                            <?php
                            // Show "Take Action" button if status is "Pending"
                            if (isset($row->Status) && $row->Status === "Pending") { ?>
                                <p align="center" style="padding-top: 20px">
                                    <button class="btn btn-primary waves-effect waves-light w-lg" data-toggle="modal" data-target="#myModal">
                                        Take Action
                                    </button>
                            <?php } ?>
                            <!-- Modal for Take Action -->
                            <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                              <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Take Action</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                      <span aria-hidden="true">&times;</span>
                                    </button>
                                  </div>
                                  <div class="modal-body">
                                    <form method="post" action="" name="update_form" id="actionForm" onsubmit="combineTime()">
                                      <h3>All fields marked <b class="text-danger">*</b> are required</h3>  
                                      <table class="table table-bordered table-hover data-tables">
                                        <tr>
                                          <th>Remark :</th>
                                          <td>
                                            <textarea name="remark" placeholder="Remark" rows="3" class="form-control wd-450"></textarea>
                                          </td>
                                        </tr>
                                        <tr>
                                          <th>Status : <b class="text-danger">*</b></th>
                                          <td>
                                            <select name="status" id="status" class="form-control wd-450" required>
                                              <option value="">Select Status</option>
                                              <option value="Approved">Approve</option>
                                              <option value="Canceled">Cancel</option>
                                            </select>
                                          </td>
                                        </tr>
                                        <tr id="cancelReasonRow" style="display: none;">
                                          <th>Cancellation Reason: <b class="text-danger">*</b></th>
                                          <td>
                                            <textarea name="cancel_reason" id="cancel_reason" placeholder="Enter reason for cancellation" rows="3" class="form-control wd-450" required></textarea>
                                          </td>
                                        </tr>
                                        <tr id="rescheduleRow" style="display: none;">
                                          <th>Reschedule Date:</th>
                                          <td>
                                            <input type="date" name="reschedule_date" id="reschedule_date" class="form-control wd-450">
                                          </td>
                                        </tr>
                                        <tr id="rescheduleTimeRow" style="display: none;">
                                          <th>Reschedule Time:</th>
                                          <td style="white-space: nowrap;">
                                            <div style="display: flex; align-items: center;">
                                                <select name="hour" id="hour" class="form-control form-control-sm bg-dark" style="width: auto; margin-right: 5px;">
                                                    <option value="">Hour</option>
                                                    <?php for ($h = 1; $h <= 12; $h++) { echo "<option value='{$h}'>{$h}</option>"; } ?>
                                                </select>
                                                <b style="margin-right: 5px;">:</b>
                                                <select name="minute" id="minute" class="form-control form-control-sm bg-dark" style="width: auto; margin-right: 5px;">
                                                    <option value="">Minute</option>
                                                    <?php for ($m = 0; $m < 60; $m += 5) { $formatted = str_pad($m, 2, '0', STR_PAD_LEFT); echo "<option value='{$formatted}'>{$formatted}</option>"; } ?>
                                                </select>
                                                <select name="ampm" id="ampm" class="form-control form-control-sm bg-dark" style="width: auto;">
                                                    <option value="">AM/PM</option>
                                                    <option value="AM">AM</option>
                                                    <option value="PM">PM</option>
                                                </select>
                                            </div>
                                          </td>
                                        </tr>
                                        <!-- Hidden field to store the combined reschedule time -->
                                        <input type="hidden" name="reschedule_time" id="final_time" value="">
                                      </table>
                                  </div>
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                    <button type="submit" name="update_submit" class="btn btn-primary">Update</button>
                                    </form>
                                  </div>
                                </div>
                              </div>
                            </div>
                        </div><!-- .widget-body -->
                    </div><!-- .widget -->
                </div><!-- END column -->
            </div><!-- .row -->
        </section><!-- .app-content -->
      </div><!-- .wrap -->
      <!-- Processing Overlay -->
      <div id="overlay">
          <div class="spinner-box">
              <div class="spinner-border text-info" role="status">
                <span class="visually-hidden"><i class="fa fa-spinner fa-spin fa-3x"></i></span>
                <span id="loaderMessage">Processing... Please wait..</span>
              </div>
          </div>
      </div>
      <!-- APP FOOTER -->
      <?php include_once('includes/footer.php'); ?>
    </main>
    <!-- APP CUSTOMIZER -->
    <?php include_once('includes/customizer.php'); ?>
    <!-- build:js assets/js/core.min.js -->
    <script src="libs/bower/jquery/dist/jquery.js"></script>
    <script src="libs/bower/jquery-ui/jquery-ui.min.js"></script>
    <script src="libs/bower/jQuery-Storage-API/jquery.storageapi.min.js"></script>
    <script src="libs/bower/bootstrap-sass/assets/javascripts/bootstrap.js"></script>
    <script src="libs/bower/jquery-slimscroll/jquery.slimscroll.js"></script>
    <script src="libs/bower/perfect-scrollbar/js/perfect-scrollbar.jquery.js"></script>
    <script src="libs/bower/PACE/pace.min.js"></script>
    <!-- endbuild -->
    <!-- build:js assets/js/app.min.js -->
    <script src="assets/js/library.js"></script>
    <script src="assets/js/plugins.js"></script>
    <script src="assets/js/app.js"></script>
    <!-- endbuild -->
    <script src="libs/bower/moment/moment.js"></script>
    <script src="libs/bower/fullcalendar/dist/fullcalendar.min.js"></script>
    <script src="assets/js/fullcalendar.js"></script>
    <script>
        // Combine hour, minute, and AM/PM into a single string for the hidden field.
        function combineTime() {
            const hour   = document.getElementById('hour').value;
            const minute = document.getElementById('minute').value;
            const ampm   = document.getElementById('ampm').value;
            let finalTime = '';
            if (hour && minute && ampm) {
                finalTime = hour + ':' + minute + ' ' + ampm;
            }
            document.getElementById('final_time').value = finalTime;
            // Return true to allow form submission.
            return true;
        }

        // Show or hide cancellation/reschedule fields based on status selection.
        document.getElementById("status").addEventListener("change", function() {
            const cancelReasonRow = document.getElementById("cancelReasonRow");
            const cancelReasonField = document.getElementById("cancel_reason");
            const rescheduleRow = document.getElementById("rescheduleRow");
            const rescheduleTimeRow = document.getElementById("rescheduleTimeRow");

            if (this.value === "Canceled") {
                cancelReasonRow.style.display = "table-row";
                cancelReasonField.required = true;
                rescheduleRow.style.display = "table-row";
                rescheduleTimeRow.style.display = "table-row";
            } else {
                cancelReasonRow.style.display = "none";
                cancelReasonField.required = false;
                rescheduleRow.style.display = "none";
                rescheduleTimeRow.style.display = "none";
            }
        });

        // Processing overlay activation on form submit.
        document.addEventListener("DOMContentLoaded", function() {
            document.getElementById("actionForm").addEventListener("submit", function() {
                document.getElementById("overlay").style.display = "flex";
                const loaderMessage = document.getElementById('loaderMessage');
                setTimeout(function(){
                    loaderMessage.textContent = "Still processing, please wait...";
                }, 5000);
            });
        });
    </script>
    
    <?php
    // Output the SweetAlert2 alert script if set during processing.
    if (!empty($alertScript)) {
        echo $alertScript;
    }
    ?>
</body>
</html>
