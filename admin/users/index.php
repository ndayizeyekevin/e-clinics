<?php 
session_start();
error_reporting(0);

// Make sure only an admin is allowed
if (!isset($_SESSION['damsid']) || $_SESSION['role'] != 'admin') {
  header('location: /dams/logout.php');
  exit;
} else {
	require_once '../../includes/dbconnection.php';
	$connection = $dbh;
  $role = ucwords($_SESSION['role']);
  $title = 'Create User';
	try {
	// Fetch doctor specializations from the database

	$stmt_specialization = $connection->prepare("SELECT ID, Specialization FROM tblspecialization ORDER BY Specialization");
	$stmt_specialization->execute();
	$specialization = $stmt_specialization->fetchAll(PDO::FETCH_ASSOC);
	} catch (PDOException $e) {
	// Log the error and display a generic message
	error_log("Database Error: " . $e->getMessage());
	echo "An error occurred while fetching data. Please try again later.";
	exit();
	}
  // Include the header (which opens the <html> and <body> tags)
  include '../partials/header.php';

  // Include the sidebar
  include '../partials/sidebar.php';
  ?>

    <!-- MAIN WRAPPER (Header, Content, Footer) -->
    <div id="main-wrapper">
      
      <!-- MAIN CONTENT -->
      <div id="main-content" class="mb-5">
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
          <!-- <h2>Main Content Area</h2>
          <p>This is the main content area. Resize your browser to test responsive behavior. In unfolded mode, click on a menu with a submenu to toggle it. In folded mode, hover on any menu to see a pop-out with full details.</p> -->
          
          <div class="container registration-container">
            <h2 class="text-center mb-4">User Registration</h2>
            <!-- The form posts to register.php -->
            <form id="registrationForm" method="post" action="register.php">
            <!-- User ID -->
             <input type="hidden" name="adminId" value="<?= htmlspecialchars($_SESSION['damsid']);?>" class="form-control">
              <div class="mb-3">
                <label for="role" class="form-label">Role  <span class="text-danger">*</span></label>
                <select id="role" name="role" class="form-control" onchange="toggleFields()" required>
                  <option value="" disabled selected>Select Role</option>
                  <option value="admin">Administrator</option>
                  <option value="appointment_verifier">Appointment Confirmation Officer</option>
                  <option value="doctor">Doctor</option>
                </select>
              </div>
              
              <!-- Pharmacy ID (for pharmacy_admin) -->
              <div class="mb-3" id="doctorField" style="display:none;">
                <label for="doctor" class="form-label">Specialization <span class="text-danger">*</span></label>
                <select id="doctor" name="doctor" class="form-control" required>
                  <option value="" disabled selected>Select Specialization</option>
                  <?php
                  if ($specialization) {
                    foreach ($specialization as $special) {
                      echo '<option value="' . htmlspecialchars($special['ID']) . '">' . htmlspecialchars($special['Specialization']) . '</option>';
                    }
                  } else {
                    echo '<option value="" disabled>No Specializations Available</option>';
                  }
                  ?>
                </select>
              </div>
              <!-- Full Name -->
              <div class="mb-3" id="fullNameField" style='display: none;'>
                <label for="fullName" class="form-label">Full Name  <span class="text-danger">*</span></label>
                <input type="text" id="fullName" name="fullName" class="form-control" required>
              </div>
              
              <div class="mb-3" id="firstNameField">
                <label for="firstName" class="form-label">First Name  <span class="text-danger">*</span></label>
                <input type="text" id="firstName" name="firstName" class="form-control" required>
              </div>
              
              <div class="mb-3" id="lastNameField">
                <label for="lastName" class="form-label">Last Name  <span class="text-danger">*</span></label>
                <input type="text" id="lastName" name="lastName" class="form-control" required>
              </div>
              
              <div class="mb-3">
                <label for="dob" class="form-label">Date of Birth  <span class="text-danger">*</span></label>
                <input type="date" id="dob" name="dob" class="form-control" required>
              </div>
              
              <div class="mb-3">
                <label for="gender" class="form-label">Gender  <span class="text-danger">*</span></label>
                <select id="gender" name="gender" class="form-control" required>
                  <option value="" disabled selected class="text-primary">Select Gender</option>
                  <option value="Female">Female</option>
                  <option value="Male">Male</option>
                </select>
              </div>
              
              <div class="mb-3" id="usernameField">
                <label for="username" class="form-label">Username  <span class="text-danger">*</span></label>
                <input type="text" id="username" name="username" class="form-control" required>
              </div>
              
              <div class="mb-3">
                <label for="telephone" class="form-label">Telephone  <span class="text-danger">*</span></label>
                <input type="tel" id="telephone" maxlength="10" name="telephone" placeholder="Enter Phone" class="form-control" required>
                <div id="telephoneFeedback" class="feedback"></div>
              </div>
              
              <div class="mb-3">
                <label for="email" class="form-label">Email  <span class="text-danger">*</span></label>
                <input type="email" id="email" name="email" class="form-control" required>
                <div id="emailFeedback" class="feedback"></div>
              </div>
              
              
              <!-- Hidden resetKey field -->
              <input type="hidden" id="resetKey" name="resetKey" value="">
              
              <div class="d-grid">
                <button type="submit" class="form-control btn btn-primary py-3" id="submit"><i class="fa-solid fa-floppy-disk me-2 fs-5"></i>Register User</button>
              </div>
            </form>
          </div>
          <!-- Spinner overlay (Note: No "d-flex" class here) -->
          <div id="spinnerOverlay" class="spinner-overlay d-none">
            <div class="text-info" role="status" style="font-size: 1rem !important;">
            <i class="fas fa-spinner fa-spin fa-3x text-info me-2"></i> 
            </div>
            <span class="text-info fs-4">Processing ... Please Wait</span>
          </div>
          
        </div>
        
        <!-- Footer -->
        <?php 
          include '../partials/footer.php'; 
        ?>
    
    <script>
      // Toggle Fields Based on Role Selection in Register Admin Modal
      function toggleFields() {
        const role = document.getElementById('role').value;
        const Doctor = document.getElementById('doctorField');
        const FirstName = document.getElementById('firstNameField');
        const LastName = document.getElementById('lastNameField');
        const FullName = document.getElementById('fullNameField');
        

        if (role == 'doctor') {
          // Enable showing doctor's unique field
          Doctor.style.display = 'block';
          FullName.style.display = 'block';
          FirstName.style.display = 'none';
          LastName.style.display = 'none';
          // Disable showing other user's unique field
          document.getElementById('firstName').required = false;
          document.getElementById('lastName').required = false;
          document.getElementById('doctor').required = true;
          document.getElementById('fullName').required = true;
        } else {

          // Disable showing doctor's unique field
          Doctor.style.display = 'none';
          FullName.style.display = 'none';
          document.getElementById('doctor').required = false;
          document.getElementById('fullName').required = false;
          // Enable showing other user's unique field
          FirstName.style.display = 'block';
          LastName.style.display = 'block';
          document.getElementById('firstNameField').required = true;
          document.getElementById('lastNameField').required = true;

        }
    }




    // Auto-hide the session alert after 5 seconds
    window.addEventListener('DOMContentLoaded', function() {
      setTimeout(function() {
        var alertElem = document.getElementById('sessionAlert');
        if (alertElem) {
          alertElem.classList.remove('show');
          // Optionally, remove the element from the DOM after fade out (after 500ms)
          setTimeout(function(){ alertElem.remove(); }, 5000);
        }
      }, 5000);
    });
    // Regular expressions for validations:
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const phonePattern = /^(078|072|079|073)[0-9]{7}$/;
    
    const emailField = document.getElementById('email');
    const emailFeedback = document.getElementById('emailFeedback');
    emailField.addEventListener('input', function() {
      if (!emailPattern.test(emailField.value)) {
        emailFeedback.textContent = "Invalid email address.";
        emailFeedback.classList.remove('success');
        emailFeedback.classList.add('error');
      } else {
        emailFeedback.textContent = "Valid email.";
        emailFeedback.classList.remove('error');
        emailFeedback.classList.add('success');
      }
    });
    
    const telephoneField = document.getElementById('telephone');
    const telephoneFeedback = document.getElementById('telephoneFeedback');
    telephoneField.addEventListener('input', function() {
      this.value = this.value.replace(/[^0-9]/g, '');
      if (!phonePattern.test(telephoneField.value)) {
        telephoneFeedback.textContent = "Enter exactly 10 digits starting with 0";
        telephoneFeedback.classList.remove('success');
        telephoneFeedback.classList.add('error');
      } else {
        telephoneFeedback.textContent = "Valid telephone number.";
        telephoneFeedback.classList.remove('error');
        telephoneFeedback.classList.add('success');
      }
    });
    
    
    
    
    
    document.getElementById('registrationForm').addEventListener('submit', function(event) {
      let valid = true;
      if (!emailPattern.test(emailField.value)) { valid = false; }
      if (!phonePattern.test(telephoneField.value)) { valid = false; }
    
      if (!valid) {
        // event.preventDefault();
      } else {
        // Generate a random reset key
        document.getElementById('resetKey').value = Math.random().toString(36).substring(2, 15);
        // Delay showing the spinner slightly so form submission starts properly
        setTimeout(function() {
          // Add the d-flex class dynamically to show the overlay as flex
          var spinner = document.getElementById('spinnerOverlay');
          spinner.classList.add('d-flex');
          spinner.style.display = "flex";
          setTimeout(function() {
            event.target.submit();
          }, 500);
        }, 100);
      }
    });
</script>
<?php
}
?>