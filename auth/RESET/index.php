<?php
session_start();
include_once('../../includes/dbconnection.php');
$pdo = $dbh;

$pageTitle      = 'Reset Password';
$errorMessage   = '';   // local copy
$showForm       = false;
$resetKey       = '';
$email          = '';
$role           = '';

// 1) Validate GET parameters
if (! isset($_GET['token'], $_GET['email'], $_GET['role'])) {
    $errorMessage = 'No activation key provided.';
} else {
    // 2) Fetch & trim
    $resetKey = trim($_GET['token']);
    $email    = trim($_GET['email']);
    $role     = trim($_GET['role']);

    try {
        // 3) Load user record
        if ($role == 2) {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email AND status = 'active'");
        } elseif ($role == 1) {
            $stmt = $pdo->prepare("SELECT * FROM tbldoctor WHERE Email = :email AND Status = 'active'");
        } else {
            throw new Exception('Invalid role.');
        }
        $stmt->execute([':email' => $email]);
        $userRecord = $stmt->fetch(PDO::FETCH_ASSOC);

        if (! $userRecord) {
            throw new Exception('❌ Invalid email or inactive account.');
        }

        // 4) Verify token & expiry
        $expiry = new DateTime($userRecord['passwordRecoveryExpiry']);
        $now    = new DateTime();

        if (! password_verify($resetKey, $userRecord['passwordRecovery'])) {
            throw new Exception('❌ Invalid or expired reset token.');
        }

        if ($expiry < $now) {
            throw new Exception('❌ Reset key expired.');
        }

        // 5) All good, show the form
        $showForm = true;

    } catch (Exception $e) {
        $errorMessage = $e->getMessage();
    }
}

// 6) Store in session so the template can pull it, or use $errorMessage directly
$_SESSION['error_response'] = $errorMessage;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?php echo htmlspecialchars($pageTitle); ?></title>
  <link rel="shortcut icon" href="/dams/images/logo-svg.png" type="image/x-icon">
  <link href="/dams/css/bootstrap.min.css" rel="stylesheet">
 
  <style>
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
<body class="simple-page bg-secondary">
  <div id="back-to-home">
    <a href="/dams/index.php" class="btn btn-outline btn-default">
      <i class="fa fa-home animated zoomIn"></i>
    </a>
  </div>
  <div class="simple-page-wrap mx-3">
    <?php if ($_SESSION['error_response']): ?>
      <div id="sessionAlert" class="alert alert-danger alert-fixed alert-dismissible fade show" role="alert">
        <?php echo htmlspecialchars($_SESSION['error_response']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <?php if ($showForm): ?>
      <div class="container activation-container">
        <p class="text-center"><img src="/dams/images/logo-min.png" width="70%" alt="E-clinics Logo"></p>
        <h2 class="text-center mb-4">Change Your Password</h2>
        <?php if (isset($_SESSION['changes_status'])): ?>
          <div id="sessionAlert" class="alert alert-<?php echo htmlspecialchars($_SESSION['changes_status']['type']); ?> alert-fixed alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($_SESSION['changes_status']['message']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
          <?php unset($_SESSION['changes_status']); ?>
        <?php endif; ?>
        <form method="post" action="change.php" id="registrationForm">
          <!-- Hidden fields with reset key and email -->
          <input type="hidden" name="resetKey" value="<?php echo htmlspecialchars($resetKey); ?>">
          <input type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>">
          <input type="hidden" name="table" value="<?php echo htmlspecialchars($role); ?>">
          <div class="mb-3">
            <label for="username" class="form-label">Confirm Username <span class="text-danger"> *</span></label>
            <input type="text" name="username" id="username" class="form-control" autocomplete="true" required>
          </div>
          <div class="mb-3">
            <label for="password" class="form-label">Password <span class="text-danger"> *</span></label>
            <input type="password" id="password" name="password" class="form-control" required>
          </div>
          <div class="mb-3">
            <label for="confirmPassword" class="form-label">Confirm Password <span class="text-danger"> *</span></label>
            <input type="password" id="confirmPassword" name="confirmPassword" class="form-control" required>
            <div id="passwordFeedback" class="feedback"></div>
          </div>
          <div class="mb-3">
            <label for="role" class="form-label">Select Role <span class="text-danger"> *</span></label>
            <select name="role" id="role" class="form-select" required>
              <option value="">Select Role</option>
              <option value="admin">Administrator</option>
              <option value="appointment_verifier">Appointment Confirmation Officer</option>
              <option value="doctor">Doctor</option>
            </select>
          </div>
          <div class="d-grid">
            <input type="submit" name="save" value="Save Changes" class="btn btn-primary">
          </div>
        </form>
      </div>
    <?php endif; ?>
  </div>
  <!-- Spinner overlay -->
  <div id="spinnerOverlay" class="spinner-overlay">
    <div class="spinner-border text-primary me-2" role="status">
      </div>
      <span class="text-primary">Loading... Please Wait...</span>
  </div>
  <script src="../../js/bootstrap.bundle.min.js"></script>
  <script>
    const passwordField = document.getElementById('password');
    const confirmPasswordField = document.getElementById('confirmPassword');
    const passwordFeedback = document.getElementById('passwordFeedback');

    function validatePasswords() {
      const passVal = passwordField.value;
      const confirmVal = confirmPasswordField.value;

      if (passVal.length < 8) {
        passwordFeedback.textContent = "Password and Confirm Password must be at least 8 characters long.";
        passwordFeedback.classList.remove('text-success');
        passwordFeedback.classList.add('text-danger');
        return false;
      }

      if (passVal !== confirmVal) {
        passwordFeedback.textContent = "Passwords do not match.";
        passwordFeedback.classList.remove('text-success');
        passwordFeedback.classList.add('text-danger');
        return false;
      }

      passwordFeedback.textContent = "Passwords match.";
      passwordFeedback.classList.remove('text-danger');
      passwordFeedback.classList.add('text-success');
      return true;
    }

    if(passwordField && confirmPasswordField && passwordFeedback) {
      passwordField.addEventListener('input', validatePasswords);
      confirmPasswordField.addEventListener('input', validatePasswords);
    }

    document.getElementById('registrationForm')?.addEventListener('submit', function(event) {
      if (!validatePasswords()) {
        event.preventDefault();
      } else {
        // Slight delay before showing the spinner
        setTimeout(function() {
          var spinner = document.getElementById('spinnerOverlay');
          spinner.classList.add('d-flex');
          spinner.style.display = "flex";
        }, 50);
      }
    });
  </script>
</body>
</html>
