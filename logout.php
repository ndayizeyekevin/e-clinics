<?php
session_start();
session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Logging Out</title>
  <link rel="shortcut icon" href="/dams/images/logo.jpg" type="image/x-icon">
  <!-- FontAwesome CSS (offline copy) -->
  <link rel="stylesheet" href="/dams/assetss/fontawesome/css/all.min.css">
  <link rel="stylesheet" href="/dams/assetss/css/bootstrap.css">
  <style>
    /* Center the content vertically & horizontally using Flexbox */
    body {
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
      margin: 0;
      background-color: #f5f5f5;
      font-family: Arial, sans-serif;
    }
    .logout-container {
      text-align: center;
    }
    .spinner {
      font-size: 3rem;
      /* color: #0d6efd; */
      margin-bottom: 1rem;
    }
  </style>
  <script>
    // Clear localStorage keys upon logout.
    localStorage.removeItem('headerColor');
    localStorage.removeItem('menubarColor');

    // Redirect after a delay (2 seconds in this case)
    setTimeout(function() {
      window.location.href = "/dams/auth";
    }, 1000);
  </script>
</head>
<body>
  <div class="logout-container">
    <div class="spinner">
      <i class="fas fa-spinner fa-spin text-primary"></i>
    </div>
    <h1 class="text-primary">Logging Out...</h1>
    <p class="text-primary">Please wait.</p>
  </div>
</body>
</html>
