<?php 
session_start();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password Page</title>
    <link rel="icon" href="/dams/images/logo-svg.png" type="image/x-icon">

    <link rel="stylesheet" href="../doctor/libs/bower/material-design-iconic-font/dist/css/material-design-iconic-font.min.css">
    <link rel="stylesheet" href="../doctor/libs/bower/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="/dams/assetss/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="../doctor/libs/bower/animate.css/animate.min.css">
    <link rel="stylesheet" href="/dams/css/bootstrap.min.css">
    <link rel="stylesheet" href="../doctor/assets/css/core.css">
    <link rel="stylesheet" href="../doctor/assets/css/misc-pages.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Raleway:400,500,600,700,800,900,300">
</head>
<body class="simple-page">
<div id="back-to-home">
  <a href="../index.php" class="btn btn-outline btn-default"><i class="fa fa-home animated zoomIn"></i></a>
</div>
<div class="simple-page-wrap">
  
  <div class="simple-page-logo animated swing">
		<p class="text-center"><img src="/dams/images/logo-min.png" width="70%" alt="E-clinics Logo"></p>
  </div>
  <div class="simple-page-form animated flipInY" id="login-form">
    <h4 class="form-title m-b-xl text-center">Sign In With User Account</h4>
    <?php
    // Display error message from session (if any)
    if (isset($_SESSION['error_message'])) {
			echo '<div class="alert alert-danger" role="alert">'
				. htmlspecialchars($_SESSION['error_message']) .
				'</div>';
			unset($_SESSION['error_message']);
		}
		?>

    <form action="process-login.php" method="post">
      <div class="form-group">
        <label for="email">Email</label>
        <input type="text" class="form-control" placeholder="Enter Registered Email or Username" required name="email">
      </div>
      <div class="form-group position-relative">
        <label for="Password">Password</label>
        <input type="password" class="form-control" placeholder="Enter Password" id="password" name="password" required>
        <!-- Eye icon -->
        <span class="position-absolute top-50 end-0 translate-middle-y me-3 pt-4" onclick="togglePassword()" style="cursor: pointer;">
          <i id="eyeIcon" class="fa-solid fa-eye-slash"></i>
        </span>
      </div>
      <div class="form-group">
        <label for="role">Login As</label>
        <select name="role" required class="form-control">
          <option value="" selected disabled class="text-danger">Login As</option>
          <option value="appointment_verifier">Appointment Verifier</option>
          <option value="doctor">Doctor</option>
          <option value="admin">System Administrator</option>
        </select>
      </div>
      <input type="submit" class="btn btn-primary" name="login" value="Sign In">
    </form>
    <hr />
    <div class="text-center">
		  <p><a href="/dams/auth/forgot-password">FORGOT YOUR PASSWORD?</a></p>
	  </div>
  </div>
  
</div>

<script>
        function togglePassword() {
            const passwordInput = document.getElementById("password");
            const eyeIcon = document.getElementById("eyeIcon");

            if (passwordInput.type === "password") {
            passwordInput.type = "text";
            eyeIcon.classList.remove("fa-eye-slash");
            eyeIcon.classList.add("fa-eye");
            } else {
            passwordInput.type = "password";
            eyeIcon.classList.remove("fa-eye");
            eyeIcon.classList.add("fa-eye-slash");
            }
        }
    </script>