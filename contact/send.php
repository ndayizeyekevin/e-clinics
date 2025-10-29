<?php
$receiverEmail = 'ndayizeye.kevin@outlook.com';
$receiverName  = 'John';
$emailSubject  = 'Subject here';
$emailBody     = '<p>Your HTML here</p>';

$companyLocation = "KK 17 Avenue, Kigali, Rwanda";
require '../contact/email.php';


$emailBody = <<<HTML
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>New Contact Message</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; margin: 20px;">
  <img src="cid:logo_cid" width="80px" alt="Logo">
  <h2>New message from: <span style="color: #054866;">Kevin NDAYIZEYE</span></h2>
  <h4>Name: <span style="color: #054866;">Kevin NDAYIZEYE</span></h4>
  <h4>Email: <span style="color: #054866;">ndayizeyekevin6@gmail.com</span></h4>
  <blockquote style="border-left: 7px solid #ccc; margin-left: 0; padding-left: 1em; color: #054866;">
    <p style="font-size: 1.2em; font-weight: bold;">Message</p>
    {nl2br(htmlspecialchars("Muraho neza!", ENT_QUOTES, 'UTF-8'))}
  </blockquote>
  <div style="border-top: 4px solid #054866; margin-top: 20px; padding-top: 10px;">
    <p style="color: #054866; font-weight: bold;">Received from E-Clinics Website.</p>
  </div>
  <div style="margin-top: 10px; color: #054866">
    <h2>Contact Support</h2>
    <h4>Email: {$config['supportAddress']}</h4>
    <h4>Phone: 0786 591 604</h4>
    <h4>Location: {$companyLocation}</h4>
  </div>
</body>
</html>
HTML;

// now call your handler
$result = emailHandler($receiverEmail, $receiverName, 'New Contact Message', $emailBody);
?>
