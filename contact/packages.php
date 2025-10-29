<?php
// libs.php

// 1. Define your include paths
$phpMailerPaths = [
    __DIR__ . '/../../phpmailer/src/Exception.php',
    __DIR__ . '/../../phpmailer/src/PHPMailer.php',
    __DIR__ . '/../../phpmailer/src/SMTP.php',
];

$tcpdfPath = __DIR__ . '/../../vendor/tecnickcom/tcpdf/tcpdf.php';

// 2. Decide which one you want to load:
//    set one of these flags before including libs.php
//    (you could also pass via GET/POST or any other condition)
$loadPHPMailer = false;
$loadTCPDF      = false;

// Example: turn on PHPMailer
// $loadPHPMailer = true;

// Example: turn on TCPDF
// $loadTCPDF = true;

if ($loadPHPMailer) {
    foreach ($phpMailerPaths as $file) {
        require_once $file;
    }
}


?>