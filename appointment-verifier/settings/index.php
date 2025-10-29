<?php 
session_start();
error_reporting(0);

// Ensure only admin can access
if (!isset($_SESSION['damsid']) || $_SESSION['role'] != 'appointment_verifier') {
    header('location: /dams/logout.php');
    exit;
} else {
    require_once '../../includes/dbconnection.php';
    $connection = $dbh;
    $role = ucwords($_SESSION['role']);
    $title = 'Account Settings';

    // Include header and sidebar
    include '../partials/header.php';
    include '../partials/sidebar.php';
?>

<div id="main-wrapper">
  <div id="main-content" class="mb-5 mt-5 col-md-6">
      
      <h1 class="text-primary"><?php echo htmlentities($title); ?></h1>
      
      <!-- Form to change password -->
      <form action="backend.php" id="userPassword" method="post">
          <div class="mb-3">
                <label for="currentPassword" class="form-label">Current Password <span class="text-danger">*</span></label>
                <input type="password" id="currentPassword" name="currentPassword" placeholder="Enter Current Password" class="form-control" required>
            </div>
            
            <div class="mb-3">
                <label for="newPassword" class="form-label">New Password <span class="text-danger">*</span></label>
                <input type="password" id="newPassword" name="newPassword" placeholder="Enter New Password" class="form-control" required>
                <div id="passwordFeedback" class="feedback"></div>
            </div>
            
            <div class="mb-3">
                <label for="confirmNewPassword" class="form-label">Confirm New Password <span class="text-danger">*</span></label>
                <input type="password" id="confirmNewPassword" name="confirmNewPassword" placeholder="Confirm New Password" class="form-control" required>
                <div id="newPasswordFeedback" class="feedback"></div>
            </div>
            
            <div class="d-grid mb-5">
                <button type="submit" class="form-control btn btn-primary py-3" id="submit" disabled>
                    <i class="fa-solid fa-floppy-disk me-2 fs-5"></i>Change Password
                </button>
            </div>
        </form>
        
        <div class="server-response">
                
            <?php
              // Display the registration status alert if set
              if (isset($_SESSION['registration_status'])) {
                $status = $_SESSION['registration_status']['type'];
                $message = $_SESSION['registration_status']['message'];
                $alertClass = ($status === 'success') ? 'alert-success' : 'alert-danger';
                echo "<div id='sessionAlert' class='alert $alertClass alert-fixed alert-dismissible fade show' role='alert'>
                $message
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                </div>";
                unset($_SESSION['registration_status']);
              }
            ?>
        </div>
    </div>
    <div class="mb-5"></div>

    <?php 
        include '../../admin/partials/footer.php';
    ?>

<script>
    const newPassword       = document.getElementById('newPassword');
    const passwordFeedback  = document.getElementById('passwordFeedback');
    const confirmPassword   = document.getElementById('confirmNewPassword');
    const confirmFeedback   = document.getElementById('newPasswordFeedback');
    const submit         = document.getElementById('submit');

    function validatePasswords() {
        const pwd   = newPassword.value;
        const match = confirmPassword.value;
        let isValidLength = pwd.length >= 8 && match.length >= 8;
        let isMatch = pwd === match;

        // New password length check
        if (pwd.length >= 8) {
            passwordFeedback.textContent = '✅Valid Password.';
            passwordFeedback.classList.remove('text-danger');
            passwordFeedback.classList.add('text-success', 'fs-5');
        } else {
            passwordFeedback.textContent = '❗Enter 8 or more characters.';
            passwordFeedback.classList.remove('text-success');
            passwordFeedback.classList.add('text-danger', 'fs-5');
        }

        // Confirm password length check
        if (match.length >= 8) {
            confirmFeedback.textContent = '✅Verification Password Valid.';
            confirmFeedback.classList.remove('text-danger');
            confirmFeedback.classList.add('text-success', 'fs-5');
        } else {
            confirmFeedback.textContent = '❗Enter 8 or more characters.';
            confirmFeedback.classList.remove('text-success');
            confirmFeedback.classList.add('text-danger', 'fs-5');
        }

        // Match check (only if both lengths ok)
        if (isValidLength) {
            if (isMatch) {
                confirmFeedback.textContent = '✅Passwords match.';
                confirmFeedback.classList.remove('text-danger');
                confirmFeedback.classList.add('text-success', 'fs-5');
            } else {
                confirmFeedback.textContent = '❗Passwords don\'t match.';
                confirmFeedback.classList.remove('text-success');
                confirmFeedback.classList.add('text-danger', 'fs-5');
            }
        }

        // Enable submit only if valid and matching
        submit.disabled = !(isValidLength && isMatch);
    }

    // Initial disable
    submit.disabled = true;

    // Event listeners
    newPassword.addEventListener('input', validatePasswords);
    confirmPassword.addEventListener('input', validatePasswords);

    document.getElementById('userPassword').addEventListener('submit', function(event) {
        // Generate a random reset key
        // Delay showing the spinner slightly so form submission starts properly
        setTimeout(function() {
          // Add the d-flex class dynamically to show the overlay as flex
          var spinner = document.getElementById('pageSpinner');
          spinner.classList.add('d-flex');
          spinner.style.display = "flex";
          setTimeout(function() {
            event.target.submit();
          }, 500);
        }, 100);
    });

    const alertElement = document.getElementById('sessionAlert');
    let hideTimeout;

    function startHideTimer() {
        hideTimeout = setTimeout(() => {
        alertElement.classList.remove('show');
        }, 5000);
    }

    function stopHideTimer() {
        clearTimeout(hideTimeout);
    }

    // Start the initial timer
    startHideTimer();

    // When the mouse enters the alert, stop the timer
    alertElement.addEventListener('mouseenter', stopHideTimer);

    // When the mouse leaves the alert, start a new timer
    alertElement.addEventListener('mouseleave', startHideTimer);
    
</script>

<?php 
} 
?>