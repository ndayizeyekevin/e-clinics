<?php
// check-appointment.php

session_start();
include('../doctor/includes/dbconnection.php');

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
// Note: Adjust the path if your images folder is located elsewhere.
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

        // Embed the logo image if it exists. Specify MIME type as image/jpeg.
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

// ------------------
// PROCESS POST REQUEST
// ------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['securityKey']) && isset($_GET['searchdata'])) {
    $sdata = $_GET['searchdata']; // Appointment Number
    $securityInput = $_POST['securityKey'];

    // Query the appointment based on appointment number
    $sql = "SELECT * FROM tblappointment WHERE AppointmentNumber = :sdata";
    $query = $dbh->prepare($sql);
    $query->bindParam(':sdata', $sdata, PDO::PARAM_STR);
    $query->execute();
    $results = $query->fetchAll(PDO::FETCH_OBJ);
    ?>
    <!doctype html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <link rel="icon" href="images/logo.jpg" type="image/x-icon">
        <title>Check Appointment</title>
        <link rel="icon" href="../images/logo.jpg" type="image/x-icon">
        <!-- CSS FILES -->        
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
        <link href="../css/bootstrap.min.css" rel="stylesheet">
        <link href="../css/bootstrap-icons.css" rel="stylesheet">
        <link href="../css/owl.carousel.min.css" rel="stylesheet">
        <link href="../css/owl.theme.default.min.css" rel="stylesheet">
        <link href="../css/templatemo-medic-care.css" rel="stylesheet">
        <link href="../css/style.css" rel="stylesheet">
        <!-- Include SweetAlert2 from CDN -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>
    <body id="top">
        <?php include_once('../includes/header.php'); ?>
        <section class="section-padding" id="booking">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 col-12 mx-auto">
                        <h4 class="text-center text-success mt-5">Result for "<?php echo htmlspecialchars($sdata); ?>"</h4>
                        <div class="widget-body mt-5">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover js-basic-example dataTable table-custom">
                                    <thead>
                                        <tr>
                                            <th class="text-primary">S.No</th>
                                            <th class="text-primary">Appointment Number</th>
                                            <th class="text-primary">Patient Name</th>
                                            <th class="text-primary">Mobile Number</th>
                                            <th class="text-primary">Email</th>
                                            <th class="text-primary">Status</th>
                                            <th class="text-primary">Appointment Date</th>
                                            <th class="text-primary">Appointment Time</th>
                                            <th class="text-primary">Remark</th>
                                            <th class="text-primary">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $cnt = 1;
                                        $found = false;
                                        if ($query->rowCount() > 0) {
                                            foreach ($results as $row) {
                                                // Verify the provided security key against the stored hash in the appointment record
                                                if (password_verify($securityInput, $row->security)) {
                                                    $found = true;
                                                    ?>
                                                    <tr>
                                                        <td><?php echo htmlentities($cnt); ?></td>
                                                        <td><?php echo htmlentities($row->AppointmentNumber); ?></td>
                                                        <td><?php echo htmlentities($row->Name); ?></td>
                                                        <td>(+250) <?php echo htmlentities($row->MobileNumber); ?></td>
                                                        <td><?php echo htmlentities($row->Email); ?></td>
                                                        <td><?php echo empty($row->Status) ? "Not reviewed yet" : htmlentities($row->Status); ?></td>
                                                        <td><?php echo empty($row->RescheduleDate) ? "Not Yet Set" : htmlentities($row->RescheduleDate); ?></td>
                                                        <td><?php echo empty($row->RescheduleTime) ? "Not Yet Set" : htmlentities($row->RescheduleTime); ?></td>
                                                        <td><?php echo empty($row->Remark) ? "No Remark Yet" : htmlentities($row->Remark); ?></td>
                                                        <td>
                                                            <div class="px-2" role="group">
                                                                <!-- Accept button with proper action parameter -->
                                                                <?php 
                                                                if($row->Status == "Approved") {
                                                                    // Button to be shown when the appoint is already rescheduled
                                                                    echo '<button type="button" class="btn btn-primary" disabled>Already Rescheduled</button>';
                                                                    ?>
                                                                    <!-- Button to download Appointment -->
                                                                    <a class="btn btn-success mt-2" target="_blank" href="<?php echo $website; ?>/generate_pdf.php?app_id=<?php echo $row->ID;?>" >Download Appointment</a>
                                                                    <?php
                                                                    
                                                                } else {
                                                                    ?>
                                                                    <a class="btn btn-success" href="index.php?searchdata=<?php echo $row->AppointmentNumber; ?>&action=accept&security=<?php echo urlencode($securityInput); ?>" onclick="return confirm('Are you sure you want to accept the new appointment date?')">Accept</a>
                                                                    <?php
                                                                }
                                                                ?>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <?php
                                                    $cnt++;
                                                }
                                            }
                                            if (!$found) {
                                                echo '<tr><td colspan="10" class="text-danger text-center">Invalid security key.</td></tr>';
                                            }
                                        } else {
                                            echo '<tr><td colspan="10" class="text-danger text-center">No appointment found for the provided appointment number.</td></tr>';
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <?php include_once('../includes/footer.php'); ?>
        <!-- JAVASCRIPT FILES --> 
        <script src="js/jquery.min.js"></script>
        <script src="js/bootstrap.bundle.min.js"></script>
        <script src="js/custom.js"></script>
    </body>
    </html>
    <?php
    exit;
} // End POST block

// ------------------
// PROCESS GET REQUEST FOR ACTIONS
// ------------------
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['searchdata']) && isset($_GET['action']) && isset($_GET['security'])) {
    $sdata = $_GET['searchdata'];
    $action = $_GET['action']; // Expected: 'accept' or 'reject'
    $securityInput = $_GET['security'];

    // Query the appointment based on appointment number
    $sql = "SELECT * FROM tblappointment WHERE AppointmentNumber = :sdata";
    $query = $dbh->prepare($sql);
    $query->bindParam(':sdata', $sdata, PDO::PARAM_STR);
    $query->execute();
    $appointment = $query->fetch(PDO::FETCH_OBJ);
    if (!$appointment) {
        die("Appointment not found.");
    }
    // Verify the security key
    if (!password_verify($securityInput, $appointment->security)) {
        die("Invalid security key.");
    }
    
    // Process the action
    if (strtolower($action) === 'accept') {
        // Update appointment with proposed reschedule date and time.
        $sql_update = "UPDATE tblappointment 
                       SET AppointmentDate = RescheduleDate,
                           AppointmentTime = RescheduleTime,
                           Status = 'Approved'
                       WHERE AppointmentNumber = :sdata";
        $query_update = $dbh->prepare($sql_update);
        $query_update->bindParam(':sdata', $sdata, PDO::PARAM_STR);
        $query_update->execute();

        // Retrieve patient details from the appointment record
        $patient_email = $appointment->Email;
        $patient_name  = $appointment->Name;

        // Load email configuration (assumed to be in ../appointment/config.php)
        $configFile = __DIR__ . '/../appointment/config.php';
        if (!file_exists($configFile)) {
            die("Configuration file not found.");
        }
        $config = require $configFile;
        $supportEmail = isset($config['supportEmail']) ? $config['supportEmail'] : 'support@example.com';
        $supportPhone = isset($config['supportPhone']) ? $config['supportPhone'] : '123-456-7890';
        $logoFilePath = isset($config['logoFilePath']) ? $config['logoFilePath'] : __DIR__ . '/../images/logo.jpg';
        $website = $config['companyOfficialWebsite'];

        // Compose the approval email message
        $subject = "Appointment Approval Message";
        $body = "
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset='UTF-8'>
                <title>Appointment Approved</title>
                <style>
                    .btn { display: inline-block; padding: 10px 20px; background-color: #28a745; color: #ffffff; text-decoration: none; border-radius: 5px; margin: 5px; }
                </style>
            </head>
            <body style='font-family: Arial, sans-serif; line-height: 1.6; margin: 20px;'>
                <img src='cid:logo_cid' width='80px' alt='Logo'>
                <h2>Hello {$patient_name},</h2>
                <p>Your appointment has been approved.</p>
                <p>We look forward to seeing you.</p>
                <p>
                    <a href='{$website}/generate_pdf.php?app_id={$appointment->ID}' class='btn' style='background-color: #17a2b8; color: #ffffff;'>Download/View Your Appointment</a>
                </p>
                <hr>
                <br>
                <p style='color: #fa0906;'>Please note: Do not reply to this email. This email is sent from an unattended mailbox. Replies will not be read.</p>
                <br>
                <p style='color: #000000;'>This email contains sensitive information. If you are not the intended recipient or have received it by mistake, please delete it immediately and do not disclose its contents.</p>
                <br>
                <p>If you have any questions, please contact our support:
                <br>
                  E-mail: <a href='mailto:{$supportEmail}'>{$supportEmail}</a> 
                  <br>
                  Phone: {$supportPhone}
                </p>
                <p>Best regards,<br>E-Clinics Team</p>
            </body>
            </html>";
        $emailSent = sendEmail($patient_email, $patient_name, $subject, $body, $config, $logoFilePath);
        $emailMessage = $emailSent ? "Approval email sent successfully." : "Approval email failed to send.";
        $message = "Your appointment has been successfully rescheduled. " . $emailMessage;
    } else {
        die("Invalid action.");
    }
    ?>
    <!doctype html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <link rel="icon" href="images/logo.jpg" type="image/x-icon">
        <title>Appointment Update</title>
        <link href="css/bootstrap.min.css" rel="stylesheet">
        <link href="css/templatemo-medic-care.css" rel="stylesheet">
        <link href="css/style.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>
    <body id="top">
        <?php include_once('../includes/header.php'); ?>
        <section class="section-padding" id="booking">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 col-12 mx-auto">
                        <h4 class="text-center text-success mt-5"><?php echo htmlspecialchars($message); ?></h4>
                    </div>
                </div>
            </div>
        </section>
        <?php include_once('../includes/footer.php'); ?>
        <script src="../js/jquery.min.js"></script>
        <script src="../js/bootstrap.bundle.min.js"></script>
        <script src="../js/custom.js"></script>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: '<?php echo addslashes($message); ?>',
                confirmButtonText: 'OK'
            }).then(() => {
                window.location.href = './';
            });
        </script>
    </body>
    </html>
    <?php
    exit;
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Doctor Appointment Management System || Check Appointment</title>
    <!-- CSS FILES -->        
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/templatemo-medic-care.css" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet">
    <!-- Include SweetAlert2 from CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body id="top">
    <?php include_once('../includes/header.php'); ?>

    <!-- Prompt for security key if not present -->
    <script>
        document.addEventListener('DOMContentLoaded', function(){
            if (window.location.search.indexOf('security=') === -1) {
                Swal.fire({
                    icon: 'question',
                    title: 'Enter Security Key',
                    input: 'password',
                    inputPlaceholder: 'Enter your security key',
                    showCancelButton: true,
                    confirmButtonText: 'Submit'
                }).then((result) => {
                    if (result.isConfirmed && result.value) {
                        var securityKey = result.value;
                        // Create a hidden form to POST the security key along with the appointment number in the URL
                        var form = document.createElement('form');
                        form.method = 'POST';
                        form.action = window.location.href;

                        var input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'securityKey';
                        input.value = securityKey;
                        form.appendChild(input);

                        document.body.appendChild(form);
                        form.submit();
                    } else {
                        Swal.fire('Cancelled', 'Security key is required to view appointment details', 'error');
                    }
                });
            }
        });
    </script>

    <?php include_once('../includes/footer.php'); ?>

    <script src="../js/jquery.min.js"></script>
    <script src="../js/bootstrap.bundle.min.js"></script>
    <script src="../js/custom.js"></script>
</body>
</html>
