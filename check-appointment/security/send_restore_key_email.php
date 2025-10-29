<?php 
session_start();
error_reporting(0);
/**
   * Returns true if we can fetch headers from google.com
   */
  function isOnline(): bool {
    return (bool) @get_headers('https://www.google.com');
}

// Usage:
if (!isOnline()) {
   
    $_SESSION['server_message'] = [
        'type' => 'error',
        'message' => "✖ Connection timed out. Please reconnect to the internet and try again.",
    ];
    header("Location: ./");
    exit;
}


    // Load PHPMailer
    if (file_exists(__DIR__ . '/vendor/autoload.php')) {
        require __DIR__ . '/vendor/autoload.php';
    } else {
        // tell packages.php to load PHPMailer
        $loadPHPMailer = true;
        require_once "../../contact/packages.php";
        // Load PHPMailer classes
        foreach ($phpMailerPaths as $file) {
            require_once $file;
        }
    }
    // Check if PHPMailer classes are loaded
    if (!class_exists('PHPMailer\PHPMailer\PHPMailer')) {
        $_SESSION['server_message'] = [
            'type' => 'error',
            'message' => "PHPMailer classes not found.",
        ];
        header("Location: ./");
        exit;
    }
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;

    // Load database connection
    require_once '../../includes/dbconnection.php';
    $connection = $dbh;


    if (isset($_POST['send_restore_key'])) {
        $appointmentNumber = filter_input(INPUT_POST, 'appointmentNumber', FILTER_SANITIZE_STRING);

        // Validate appointment number and ID
        if (empty($appointmentNumber)) {
            $_SESSION['server_message'] = [
                'type' => 'danger',
                'message' => "Appointment number can not be empty.",
            ];
            header("Location: ./");
            exit;
        }
        // Validate appointment number and ID format
        if (!preg_match('/^[0-9]+$/', $appointmentNumber)) {
            $_SESSION['server_message'] = [
                'type' => 'danger',
                'message' => "Invalid appointment number format.",
            ];
            header("Location: ./");
            exit;
        }   
        
        // Check if the appointment number and ID exist in the database
        $stmt = $connection->prepare("SELECT * FROM tblappointment WHERE AppointmentNumber = :appointmentNumber"); 
        $stmt->bindParam(':appointmentNumber', $appointmentNumber);
        $stmt->execute();
        $appointment = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$appointment) {
            $_SESSION['server_message'] = [
                'type' => 'danger',
                'message' => "Appointment not found.",
            ];
            header("Location: ./");
            exit;
        }
        // Set email from the database
        $email       = $appointment['Email'];
        // Set the patientName from the database
        $patientName = $appointment['Name'];
        
        

        // Generate a random restore key
        $restore_key = bin2hex(random_bytes(16)); 

        // Hash the restore key
        $hashed_restore_key = password_hash($restore_key, PASSWORD_DEFAULT);

        // Set the expiration time for the restore key (1 hour from now)
        $expiration_time = date('Y-m-d H:i:s', strtotime('+1 hour'));
        // Begin a transaction
        $connection->beginTransaction();

        // Storing the restore key in the database 
        try {

            // $stmt = $connection->prepare("UPDATE tblappointment (security ,recoveryKey, recoveryKeyEpiry) SET (:email, :restore_key, :key, :expiration_time)");
            $stmt = $connection->prepare("UPDATE tblappointment SET recoveryKey = :restore_key, recoveryKeyExpiry = :expiration_time WHERE AppointmentNumber = :appointmentNumber");
            $stmt->bindParam(':restore_key', $hashed_restore_key);
            $stmt->bindParam(':expiration_time', $expiration_time);
            $stmt->bindParam(':appointmentNumber', $appointmentNumber);
            $stmt->execute();
            // Check if the restore key was successfully stored
            if ($stmt->rowCount() == 0) {
                throw new Exception("Failed to store restore key.");
                $connection->rollback();
            }
            // Load the configuration file
            if (!file_exists(__DIR__ . '/../../contact/config.php')) {
                $_SESSION['server_message'] = [
                    'type' => 'danger',
                    'message' => "Configuration file not found.",
                ];
                header("Location: ./");
                exit;
            } else {
                $config = require __DIR__ . '/../../contact/config.php';
            }
            // Check if the configuration file was loaded successfully
            if (!$config) {
                $_SESSION['server_message'] = [
                    'type' => 'danger',
                    'message' => "Failed to load configuration file.",
                ];
                header("Location: ./");
                exit;
            }
            
            // Common config
            $logoFilePath    = $config['logo_path'];
            $supportAddress  = $config['email_username'];
            $supportName     = $config['support_name'];
            $companyLocation = $config['companyLocation'];
            $supportEmail    = $config['supportAddress'];
            $emailSubject    = 'Restore Key requested for Appointment ' . $appointmentNumber;
            $companyWebsite = $config['companyOfficialWebsite'];
            $phone           = $config['supportPhoneNumber'];
            // Load the email template
            if(!file_exists(__DIR__ . '/../../contact/emailtemplate.php')) {
                $_SESSION['server_message'] = [
                    'type' => 'danger',
                    'message' => "Email template file not found.",
                ];
                header("Location: ./");
                exit;
            } else {
                $body = require_once __DIR__ . '/../../contact/emailtemplate.php';
            }
            // Check if the email template was loaded successfully
            if (!$body) {
                $_SESSION['server_message'] = "Failed to load email template.";
                header("Location: ./");
                exit;
            }
            $resetLink = "{$companyWebsite}/reset_security_key/?key={$restore_key}&email={$email}&apt_num={$appointmentNumber}";

            // Create the email content with a link and button to reset key for the appointment
            $emailContent = "
                    <h2>Below are instructions to reset the security key</h2>
                    
                    <p>We have received a request to reset the security key for your appointment <strong>{$appointmentNumber}</strong>.</p>
                    <p>Use the button below to reset the security key:</p>

                    <p><a href='$resetLink' class='btn' style='color: #ffffff;'>Reset Key</a></p>
                    <p>If the button does not work, copy and paste the following link into your browser:</p>
                    <p><a href='$resetLink'>$resetLink</a></p>
                    <p><strong>Please Note: </strong>This reset link is only valid until <strong>$expiration_time</strong></p>
                    <p>If you did not request this key, please ignore this email.</p>
                    <p>Thank you!</p>

                    ";
           
            $body = buildEmailTemplate($config, $emailSubject, $patientName, $emailContent);


            // Set up PHPMailer
            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = $config['email_username'];
            $mail->Password   = $config['email_password'];
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;
            $mail->setFrom($config['email_username'], $config['support_name']);
            $mail->addAddress($email, $patientName);
            $mail->addReplyTo($config['reply_to'], $config['reply_to_name']);
            $mail->addCC($config['reply_to'], $config['reply_to_name']);
            $mail->addEmbeddedImage($logoFilePath, 'logo_cid');
            $mail->isHTML(true);
            $mail->Subject = $emailSubject;
            $mail->Body    = $body;
            // $mail->AltBody = strip_tags($body); // For email clients that do not support HTML
            if ($mail->send()) {
                // send() returned true, so commit:
                $connection->commit();
                $_SESSION['server_message'] = [
                    'type'    => 'success',
                    'message' => 'Email successfully sent'
                ];
            } else {
                // normally never hit because send() throws…
                throw new Exception('Unknown mailing error');
            }
        } catch (Exception $e) {
            // Rollback the transaction if something goes wrong
            $connection->rollBack();
            $_SESSION['server_message'] = [
                'type' => 'danger',
                'message' => "Failed to send restore key email: " . $e->getMessage(),
            ];
            header("Location: ./");
            exit;
        }
    } else {
        $_SESSION['server_message'] = [
            'type' => 'danger',
            'message' => 'Invalid request.',
        ];
        header("Location: ./");
        exit;
    }
    header("location: ./");
    ?>
