<?php
session_start();
if (!isset($_SESSION['server_message'])) {
	$_SESSION['server_message'] = null; // Initialize if not set
} 
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Security Key</title>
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
		
		<?php if ($_SESSION['server_message']): ?>
			<div id="sessionAlert" class="alert alert-<?php echo htmlspecialchars($_SESSION['server_message']['type']); ?> text-<?php echo htmlspecialchars($_SESSION['server_message']['type']); ?> alert-fixed alert-dismissible fade show" role="alert">
        <?php echo htmlspecialchars($_SESSION['server_message']['message']); ?>
				<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
			</div>
		<?php endif;?>
		<?php unset($_SESSION['server_message']); ?>

        <div class="simple-page-form animated flipInY" >
            <h5 class="form-title m-b-xl text-center text-success">Request Security Key Reset security</h5>
            <form method="post" action="send_restore_key_email.php" id="forgotPasswordForm">
                <div class="form-group">
                    <label for="security">Enter Appointment Number</label>
                    <input
                        type="text"
                        id="appointmentNumber"
                        name="appointmentNumber"
                        class="form-control"
                        placeholder="Enter Appointment Number"
                        maxlength="9"
                        required>
						<div id="Feedback"></div>
                </div>


                <div class="form-group">
                    <input
                        type="submit"
                        name="send_restore_key"
                        value="REQUEST RESET security"
                        class="btn btn-primary btn-block">
                </div>

                <div class="mt-3 text-center">
                    <a href="../" class="my-large-text">
                        Click Here Check Your Appointment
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
		// validate security format
        var securityPattern = /^[0-9]{9}$/;
		

        const Field = document.getElementById('appointmentNumber');
        const Feedback = document.getElementById('Feedback');
        Field.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
            if (!securityPattern.test(Field.value)) {
                Feedback.textContent = "❗Enter exactly 9 digits";
                Feedback.classList.remove('text-success');
                Feedback.classList.add('text-danger', 'fs-6');
            } else {
                Feedback.textContent = "✅Valid appointment number.";
                Feedback.classList.remove('text-danger');
                Feedback.classList.add('text-success', 'fs-6');
            }
        });

		 // Show spinner on submit
		 document.getElementById('forgotPasswordForm').addEventListener('submit', function() {
			document.getElementById('spinnerOverlay').style.display = 'flex';
		});


		
		
	</script>
</body>
</html>
