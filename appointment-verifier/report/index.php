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
    $title = 'Report';

    // Include header and sidebar
    include '../partials/header.php';
    include '../partials/sidebar.php';
?>

<div id="main-wrapper">
  <div id="main-content" class="mb-5 mt-5 col-md-12">
      
      <h1 class="text-primary"><?php echo htmlentities($title); ?></h1>
      
      <!-- Form to change password -->
      
        
       <div class="row justify-content-center">
      <div class="col-md-8 col-lg-12">
        <div class="card shadow-lg">
          <div class="card-header bg-primary text-white">
            <h5 class="my-2">Appointment Report Generator</h5>
          </div>
          <div class="card-body">
            <form action="report.php" method="GET">
              <div class="mb-3">
                <label for="startdate" class="form-label">Start Date</label>
                <input
                  type="date"
                  class="form-control"
                  id="startdate"
                  name="startdate"
                  required
                />
              </div>
              <div class="mb-3">
                <label for="enddate" class="form-label">End Date</label>
                <input
                  type="date"
                  class="form-control"
                  id="enddate"
                  name="enddate"
                  required
                />
              </div>
              <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                  <option value="pending" selected>Pending</option>
                  <option value="approved">Approved</option>
                  <option value="rescheduled">Rescheduled</option>
                  <option value="canceled">Cancelled</option>
                </select>
              </div>
              <div class="mb-4">
                <label class="form-label">File Format</label>
                <div>
                  <div class="form-check form-check-inline">
                    <input
                      class="form-check-input"
                      type="radio"
                      name="format"
                      id="formatPdf"
                      value="pdf"
                      checked
                    />
                    <label class="form-check-label" for="formatPdf">
                      PDF
                    </label>
                  </div>
                  <div class="form-check form-check-inline">
                    <input
                      class="form-check-input"
                      type="radio"
                      name="format"
                      id="formatExcel"
                      value="excel"
                    />
                    <label class="form-check-label" for="formatExcel">
                      Excel
                    </label>
                  </div>
                </div>
              </div>
              <div class="d-grid">
                <button type="submit" class="btn" id="submit-button">
                    <i class="fas fa-download fa-lg me-2"></i>
                  Generate Report
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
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
            passwordFeedback.textContent = '✅Security key looks good.';
            passwordFeedback.classList.remove('text-danger');
            passwordFeedback.classList.add('text-success', 'fs-5');
        } else {
            passwordFeedback.textContent = '❗Enter 8 or more characters.';
            passwordFeedback.classList.remove('text-success');
            passwordFeedback.classList.add('text-danger', 'fs-5');
        }

        // Confirm password length check
        if (match.length >= 8) {
            confirmFeedback.textContent = '✅Verification key looks good.';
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
                confirmFeedback.textContent = '✅Security keys match.';
                confirmFeedback.classList.remove('text-danger');
                confirmFeedback.classList.add('text-success', 'fs-5');
            } else {
                confirmFeedback.textContent = '❗Security keys don\'t match.';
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