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

// Set contact support variables (update these with your actual support details)
$supportEmail = "teamfromdams@outlook.com";
$supportPhone = "(+250) 786 591 604";

// Select the doctor name from the database
$doctorInfo = $dbh->prepare("SELECT Title, FullName FROM tbldoctor WHERE ID = :id");
$doctorInfo->bindParam(':id', $_SESSION['damsid'], PDO::PARAM_STR);
$doctorInfo->execute();
$doctor = $doctorInfo->fetch(PDO::FETCH_ASSOC);
if ($doctor) {
    $doctorName =  htmlspecialchars($doctor['Title']) . ' ' . htmlspecialchars($doctor['FullName']);
} else {
    $doctorName = "Unknown Doctor";
}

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
        $mail->isHTML(true);
        $mail->CharSet = 'UTF-8';
        $mail->Encoding = 'base64'; 
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = $config['email_username'];
        $mail->Password   = $config['email_password'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom($config['email_username'], 'E-Clinics');
        $mail->addAddress($to, $toName);
        // Define the path to the logo image (using relative path)
        $logoFilePath = $config['logo_path'];
        // Check if the logo file exists before embedding it
        if (!file_exists($logoFilePath)) {
            throw new Exception("Logo file not found: " . $logoFilePath);
        }
        $mail->addReplyTo($config['email_username'], 'E-Clinics Support');
        $mail->addEmbeddedImage($logoFilePath, 'logo_cid'); // Embed logo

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
        if (!empty($reschedule_date) && !empty($reschedule_time)) {
            $status = "Rescheduled";
        }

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
        $appointmentDate = isset($_SESSION['date']) ? $_SESSION['date'] : 'Date not set';
        $appointmentTime = isset($_SESSION['time']) ? $_SESSION['time'] : 'Time not set';

        // Prepare email content based on appointment status.
        // Common setup for both:
        $receiverEmail = $patient_email;
        $receiverName  = $patient_name;

        // Load config once:
        $config = require __DIR__ . '/../contact/config.php';
        $emailUrl = $config['emailUrl'];
        // After loading $appointment from the database:

        // Build the two links:
        $detailLink   = "{$emailUrl}appointment.php?app_id=". urlencode($appointment->ID) . "&appNumber=" . urlencode($appointment->AppointmentNumber);
        $acceptLink   = "{$emailUrl}appointment.php?app_id=" . urlencode($appointment->ID) . "&appNumber=" . urlencode($appointment->AppointmentNumber) . "&reschedule=1";
        

        $downloadLink = "{$emailUrl}generate_pdf.php?app_id=" . urlencode($appointment->ID). "&appNumber=" . urlencode($appointment->AppointmentNumber);

        // Then inside your if/elseif:

        if ($status === "Canceled" || $status === "Rescheduled") {
            $emailSubject = "Appointment Cancellation Notice";

            // build just the *inner* part:
            $emailBodyInner = <<<HTML
            <p>We regret to inform you that your upcoming appointment with <strong>{$doctorName}</strong>
            on {$appointmentDate} at {$appointmentTime} has been <strong>canceled</strong>.</p>
            <p><strong>Reason (Message from the doctor):</strong> {$cancel_reason}</p>
            <!-- optional reschedule block -->
            HTML;
            if ($reschedule_date && $reschedule_time) {
                $emailBodyInner .= <<<HTML
                <p><strong>New Proposed Date & Time:</strong>
                {$reschedule_date} at {$reschedule_time}</p>
                <p style="text-align:center;">
                <a href="{$acceptLink}" class="btn" style="color: #ffffff !important;">Accept Reschedule</a>
                </p>
                HTML;
            }
            $emailBodyInner .= <<<HTML
            <p style="text-align:center;">
            <a href="{$detailLink}" class="btn" style="background-color:rgb(13, 36, 71); color: #ffffff !important;">
                View Appointment Details
            </a>
            </p>
            HTML;

            // generate full HTML with header/footer:
            $body = require __DIR__ . '/../contact/emailTemplate.php';

            
            $body = buildEmailTemplate($config, $emailSubject, $receiverName, $emailBodyInner);
            // echo $body; // For debugging, remove in production.
            // exit;
            $emailSent = sendEmail($receiverEmail, $receiverName, $emailSubject, $body, $config, $logoFilePath);

        } elseif ($status === "Approved") {
            $emailSubject = "Appointment Approval Notification";

            $emailBodyInner = <<<HTML
            <p>Your appointment with <strong>{$doctorName}</strong> has been <strong>approved</strong>. We look forward to seeing you.</p>
            <p style="text-align:center;">
            <a href="{$detailLink}" class="btn" style="background-color: #17a2b8; color: #ffffff !important;">
                View | Print Your Appointment
            </a>
            <a href="{$downloadLink}" class="btn" style="background-color: #198754; color: #ffffff !important;">
                Download Your Appointment
            </a>
            </p>
            <hr>
            <p style="color:#fa0906;">Please do not reply—this mailbox is unattended.</p>
            HTML;

            $body = require __DIR__ . '/../contact/emailTemplate.php';
            $body = buildEmailTemplate($config, $emailSubject, $receiverName, $emailBodyInner);

            
            // echo $body; // For debugging, remove in production.

            // exit;
            $emailSent = sendEmail($receiverEmail, $receiverName, $emailSubject, $body, $config, $logoFilePath);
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
    <link rel="shortcut icon" href="../images/logo.png" type="image/x-icon">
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
