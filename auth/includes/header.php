<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) : 'HASS'; ?></title>
  <link rel="shortcut icon" href="/dams/images/icon.svg" type="image/x-icon">
  <link rel="stylesheet" href="/dams/doctor/assets/libs/bower/font-awesome/css/font-awesome.min.css">
  <link rel="stylesheet" href="/dams/doctor/assets/libs/bower/material-design-iconic-font/dist/css/material-design-iconic-font.min.css">
  <link rel="stylesheet" href="/dams/doctor/assets/libs/bower/animate.css/animate.min.css">
  <link rel="stylesheet" href="/dams/doctor/assets/assets/css/bootstrap.css">
  <link rel="stylesheet" href="/dams/doctor/assets/assets/css/core.css">
  <link rel="stylesheet" href="/dams/doctor/assets/assets/css/misc-pages.css">
  <!-- SweetAlert2 CSS -->
  <link rel="stylesheet" href="/dams/assetss/css/sweetalert2.min.css">
  <!-- SweetAlert2 JS -->
  <script src="/dams/assetss/js/sweetalert2.all.min.js"></script>
</head>
<body class="simple-page">
