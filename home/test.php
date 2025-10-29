<?php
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

if (class_exists(PHPMailer::class)) {
    echo "✅ PHPMailer is working and accessible.";
} else {
    echo "❌ PHPMailer class not found.";
}
?>