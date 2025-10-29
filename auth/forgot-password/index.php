<?php
session_start();
if (!isset($_SESSION['reset_email_status'])) {
	$_SESSION['reset_email_status'] = null; // Initialize if not set
} 
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password Page</title>
    <link rel="icon" href="/dams/images/logo-svg.png" type="image/x-icon">

    <link rel="stylesheet" href="../../doctor/libs/bower/material-design-iconic-font/dist/css/material-design-iconic-font.min.css">
    <link rel="stylesheet" href="../../doctor/libs/bower/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="../../doctor/libs/bower/animate.css/animate.min.css">
    <link rel="stylesheet" href="/dams/assetss/css/bootstrap.css">
    <link rel="stylesheet" href="../../doctor/assets/css/core.css">
    <link rel="stylesheet" href="../../doctor/assets/css/misc-pages.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Raleway:400,500,600,700,800,900,300">

    <style>
        .my-large-text {
            font-size: 1.2rem;
        }
        /* Updated selector to target the link itself */
        a.my-large-text:hover {
            text-decoration: none;
            color: green;
        }
		.activation-container {
			max-width: 500px;
			margin: 50px auto;
			background: #fff;
			padding: 30px;
			border-radius: 8px;
			box-shadow: 0 2px 10px rgba(0,0,0,0.1);
		}
		.spinner-overlay {
			position: fixed;
			top: 0;
			left: 0;
			width: 100%;
			height: 100%;
			background: rgba(255, 255, 255, 0.7);
			display: none;
			align-items: center;
			justify-content: center;
			z-index: 1000;
		}
		
    </style>
</head>
<body class="simple-page">
    <div id="back-to-home">
        <a href="/dams" class="btn btn-outline btn-default">
            <i class="fa fa-home animated zoomIn"></i>
        </a>
    </div>

    <div class="simple-page-wrap">
        <div class="simple-page-logo animated swing">
			<p class="text-center"><img src="/dams/images/logo-min.png" width="70%" alt="E-clinics Logo"></p>
        </div>
		
		<?php if ($_SESSION['reset_email_status']): ?>
			<div id="sessionAlert" class="alert alert-<?php echo htmlspecialchars($_SESSION['reset_email_status']['type']); ?> text-<?php echo htmlspecialchars($_SESSION['reset_email_status']['type']); ?> alert-fixed alert-dismissible fade show" role="alert">
        <?php echo htmlspecialchars($_SESSION['reset_email_status']['message']); ?>
				<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
			</div>
		<?php endif;?>
		<?php unset($_SESSION['reset_email_status']); ?>

        <div class="simple-page-form animated flipInY" >
            <h4 class="form-title m-b-xl text-center text-success">Request Password Reset Email</h4>
            <form method="post" action="send.php" id="forgotPasswordForm">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control"
                        placeholder="Enter your email"
                        required>
						<div id="emailFeedback"></div>
                </div>

                <div class="form-group">
                    <label for="role">Select Role</label>
                    <select
                        id="role"
                        name="role"
                        class="form-control"
                        required>
                        <option value="" disabled selected class="text-danger">Role</option>
                        <option value="appointment_verifier">Appointment Verifier</option>
                        <option value="doctor">Doctor</option>
                        <option value="admin">System Administrator</option>
                    </select>
					<div id="roleFeedback"></div>
                </div>

                <div class="form-group">
                    <input
                        type="submit"
                        name="reset_password"
                        value="REQUEST RESET EMAIL"
                        class="btn btn-primary btn-block">
                </div>

                <div class="mt-3 text-center">
                    <a href="/dams/auth" class="my-large-text">
                        Click Here to Sign In
                    </a>
                </div><!-- .simple-page-footer -->
            </form>
        </div><!-- #login-form -->
    </div><!-- .simple-page-wrap -->

	
	<!-- Spinner overlay -->
	<div id="spinnerOverlay" class="spinner-overlay">
		<div class="spinner-border text-info me-2" role="status">
		
		</div>
		<span class="text-info fs-4">Loading... Please Wait...</span>
	</div>

	<script src="/dams/assetss/js/bootstrap.bundle.min.js"></script>
	<script>
		// validate email format
		document.getElementById('email').addEventListener('input', function() {
			var email = this.value;
			var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
			var feedback = document.getElementById('emailFeedback');
			
			if (!emailPattern.test(email)) {
				feedback.textContent = 'Please enter a valid email address.';
				feedback.style.color = 'red';
			} else {
				feedback.textContent = '✅ Valid email address.';
				feedback.style.color = 'green';
			}
		});

		 // Show spinner on submit
		 document.getElementById('forgotPasswordForm').addEventListener('submit', function() {
			document.getElementById('spinnerOverlay').style.display = 'flex';
		});


		
		
	</script>
</body>
</html>
