<?php
session_start();
include_once('../../includes/dbconnection.php');
$pdo = $dbh;

$pageTitle = 'Activate Account';

$errorMessage = '';
$showForm = false;
$resetKey = '';
$email = '';

if (isset($_GET['key'], $_GET['email'])) {
    $resetKey = trim($_GET['key']);
    $email = trim($_GET['email']);

    try {
        // First, check the 'users' table.
        $stmtUsers = $pdo->prepare("SELECT * FROM users WHERE email = :email AND status = :status");
        $stmtUsers->execute([
            'email'  => $email,
            'status' => 'inactive'
        ]);
        $userRecord = $stmtUsers->fetch(PDO::FETCH_ASSOC);

        // If not found in 'users', check the 'tbldoctor' table.
        if (!$userRecord) {
            $stmtDoctor = $pdo->prepare("SELECT * FROM tbldoctor WHERE Email = :email AND Status = :status");
            $stmtDoctor->execute([
                'email'  => $email,
                'status' => 'inactive'
            ]);
            $userRecord = $stmtDoctor->fetch(PDO::FETCH_ASSOC);
        }

        if ($userRecord) {
            // Verify the reset key; assumes the key stored in the database is hashed.
            if (password_verify($resetKey, $userRecord['resetKey'])) {
                $showForm = true;
            } else {
                $errorMessage = 'Invalid or expired activation key.';
            }
        } else {
            $errorMessage = 'Invalid email or the account is already activated. Please contact the system administrator.';
        }
    } catch (PDOException $e) {
        $errorMessage = "Error: " . $e->getMessage();
    }
} else if (isset($_SESSION['activation_status'])) {
    // If there is a status message stored in the session, use it.
    $status = $_SESSION['activation_status']['type'];
    $message = $_SESSION['activation_status']['message'];
    $errorMessage = $message;
    unset($_SESSION['activation_status']);
} else {
    $errorMessage = 'No activation key provided.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?php echo htmlspecialchars($pageTitle); ?></title>
  <link rel="shortcut icon" href="/dams/images/logo.jpg" type="image/x-icon">
  <link href="/dams/css/bootstrap.min.css" rel="stylesheet">
 
  <style>
    body {
      font-family: 'Raleway', sans-serif;
      background-color:rgb(22, 84, 145);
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
<body>
  <div class="container mt-3">
    <div class="simple-page-wrap">
      <?php if ($errorMessage): ?>
        <div id="sessionAlert" class="alert alert-danger alert-fixed alert-dismissible fade show" role="alert">
          <?php echo htmlspecialchars($errorMessage); ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php endif; ?>

      <?php if ($showForm): ?>
        
        <div class="container activation-container">
          <p class="text-center"><img src="/dams/images/logo-min.png" width="70%" alt="E-clinics Logo"></p>
          <h2 class="text-center mb-4">Activate Your Account</h2>
          <form method="post" action="activate.php" id="registrationForm">
            <!-- Hidden fields with reset key and email -->
            <input type="hidden" name="resetKey" value="<?php echo htmlspecialchars($resetKey); ?>">
            <input type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>">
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
              <input type="submit" name="activate" value="Activate Account" class="btn btn-primary">
            </div>
          </form>
        </div>
      <?php endif; ?>
    </div>
  </div>
  <!-- Spinner overlay -->
  <div id="spinnerOverlay" class="spinner-overlay">
    <div class="spinner-border text-primary" role="status">
      <span class="visually-hidden">Loading...</span>
    </div>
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
