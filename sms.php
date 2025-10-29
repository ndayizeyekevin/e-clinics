<?php
require_once 'vendor/autoload.php'; // Use the full path to vendor

use Twilio\Rest\Client;

// Load Twilio credentials from config file
$config = require 'includes/sms-config.php'; 

$sid    = $config['sid'];
$token  = $config['token'];
$from   = $config['from'];

$to = '+250786591604'; // Recipient's phone number
$messageBody = `
Your Notification from E-clinics
Dear Francis MUHIRWA,
We regret to inform you that your upcoming appointment with Doctor on 2025-04-05 at 10:40:00 has been canceled.

Reason for cancellation: XXX. We apologize for any inconvenience this may cause. Please contact us at (+250) 786591604 or teamfromdams@outlook.com to reschedule.

New Proposed Date & Time: 2025-04-10 at 8:10 AM`;

try {
    $twilio = new Client($sid, $token);
    $message = $twilio->messages->create(
        $to,
        [
            "body" => $messageBody,
            "from" => $from
        ]
    );
    echo "Message sent! SID: " . $message->sid;
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>