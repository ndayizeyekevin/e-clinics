<?php 
session_start();
error_reporting(0);

// Ensure only admin can access
if (!isset($_SESSION['damsid']) || $_SESSION['role'] != 'appointment_verifier') {
    header('location: /dams/logout.php');
    exit;
} else {

    // Data holders when an error occurs
    $old = isset($_SESSION['old']) ? $_SESSION['old'] : [];

    // Now use $old to set default values:
    $name      = isset($old['name']) ? htmlspecialchars($old['name']) : '';
    $mobnum    = isset($old['phone']) ? htmlspecialchars($old['phone']) : '';
    $oldEmail     = isset($old['email']) ? htmlspecialchars($old['email']) : '';
    $appdate   = isset($old['date']) ? htmlspecialchars($old['date']) : '';
    $message   = isset($old['message']) ? htmlspecialchars($old['message']) : '';

    // For time fields:
    $selectedHour   = isset($old['hour']) ? htmlspecialchars($old['hour']) : '';
    $selectedMinute = isset($old['minute']) ? htmlspecialchars($old['minute']) : '';
    $selectedAmpm   = isset($old['ampm']) ? htmlspecialchars($old['ampm']) : '';


    require_once '../../../includes/dbconnection.php';
    $connection = $dbh;
    $role = ucwords($_SESSION['role']);
    $title = 'Create Appointment';

    // Include header and sidebar
    include '../../partials/header.php';
    ?>
    <script>
        function getdoctors(val) {
            $.ajax({
                type: "POST",
                url: "../../../get_doctors.php",
                data: 'sp_id=' + val,
                success: function(data){
                    $("#doctorlist").html(data);
                }
            });
        }
    </script>

    <?php
    include '../../partials/sidebar.php';
?>

<div id="main-wrapper">
  <div id="main-content" class="mb-5 mt-5 col-md-12">
      
      <h1 class="text-primary"><?php echo htmlentities($title); ?></h1>
      
      <!-- Form to change password -->
      
        
      <!-- Booking Section -->
      <section>
              <div class="row">
                  <div class="col-lg-12 col-12 mx-auto">
                      <div class="booking-form">
                          <h4 class="text-primary">Fields indicated with <b class='text-danger'>*</b> are required</h4>
                          <!-- The form posts data to save_appointment.php -->
                          <form role="form" id="appointmentForm" method="post" action="../../../home/save_appointment.php" autocomplete="on">
                              <div class="row">
                                  <!-- Full Name -->
                                  <div class="col-lg-6 col-12">
                                      <div class="mt-3">
                                          <label>Full Name <b class="text-danger">*</b></label>
                                      </div>
                                      <input type="text" name="name" id="name" class="form-control" placeholder="Full name" required autocomplete="name"
                                          value="<?= $name ?>">
                                  </div>

                                  <!-- URL -->
                                  <input type="text" name="url" value="http://127.0.0.1/dams/appointment-verifier/appointment/create/" hidden>

                                  <!-- Email Address -->
                                  <div class="col-lg-6 col-12">
                                      <div class="mt-3">
                                          <label>Email Address <b class="text-danger">*</b></label>
                                      </div>
                                      <input type="email" name="email" id="email" pattern="[^ @]*@[^ @]*" class="form-control" placeholder="Email address" required autocomplete="email"
                                          value="<?= $oldEmail ?>">
                                      <div id="emailFeedback" class="feedback"></div>
                                  </div>
                                  
                                  <!-- Phone Number -->
                                  <div class="col-lg-6 col-12">
                                      <div class="mt-3">
                                          <label>Phone Number <b class="text-danger">*</b></label>
                                      </div>
                                      <input type="tel" name="phone" id="phone" class="form-control" placeholder="Enter Phone Number" maxlength="10" autocomplete="tel"
                                          value="<?= $mobnum ?>" required>
                                          <div id="phoneFeedback" class="feedback"></div>
                                  </div>
                                  
                                  <!-- Appointment Date -->
                                  <div class="col-lg-6 col-12">
                                      <div class="mt-3">
                                          <label>Date <b class="text-danger">*</b></label>
                                      </div>
                                      <input type="date" name="date" id="date" class="form-control" autocomplete="bday"
                                          value="<?= $appdate ?>" required>
                                  </div>
                                  
                                  <!-- Appointment Time -->
                                  <div class="col-lg-6 col-12">
                                      <div class="mt-3">
                                          <label>Appointment Time <b class="text-danger">*</b></label>
                                      </div>
                                      <div class="text-nowrap border border-secondary rounded px-2 pb-1">
                                          <div class="d-flex align-items-center p-2">
                                              <label for="hour" class="visually-hidden">Hour</label>
                                              <select name="hour" id="hour" class="form-control form-control-sm w-auto me-2 bg-dark text-light py-2 px-3 rounded-5" required>
                                                  <option value="">Hour</option>
                                                  <?php for ($h = 1; $h <= 12; $h++): ?>
                                                      <option value="<?= $h ?>" <?= ($selectedHour == $h) ? 'selected' : '' ?>><?= $h ?></option>
                                                  <?php endfor; ?>
                                              </select>

                                              <b class="me-2 pt-0">:</b>

                                              <label for="minute" class="visually-hidden">Minute</label>
                                              <select name="minute" id="minute" class="form-control form-control-sm w-auto me-2 bg-dark text-light py-2 px-3 rounded-5" required>
                                                  <option value="">Minute</option>
                                                  <?php for ($m = 0; $m < 60; $m += 5):
                                                      $formatted = str_pad($m, 2, '0', STR_PAD_LEFT);
                                                  ?>
                                                      <option value="<?= $formatted ?>" <?= ($selectedMinute == $formatted) ? 'selected' : '' ?>><?= $formatted ?></option>
                                                  <?php endfor; ?>
                                              </select>

                                              <label for="ampm" class="visually-hidden">AM/PM</label>
                                              <select name="ampm" id="ampm" class="form-control form-control-sm w-auto bg-dark text-light py-2 px-3 rounded-5" required>
                                                  <option value="">AM/PM</option>
                                                  <option value="AM" <?= ($selectedAmpm == 'AM') ? 'selected' : '' ?>>AM</option>
                                                  <option value="PM" <?= ($selectedAmpm == 'PM') ? 'selected' : '' ?>>PM</option>
                                              </select>
                                          </div>
                                      </div>
                                  </div>
                                  
                                  <!-- Specialization -->
                                  <div class="col-lg-6 col-12">
                                      <div class="mt-3">
                                          <label>Select Specialization <b class="text-danger">*</b></label>
                                      </div>
                                      <select onChange="getdoctors(this.value);" name="specialization" id="specialization" class="form-control" required autocomplete="off">
                                          <option value="">Select specialization</option>
                                          <?php
                                          // Assuming you fetched the list of specializations from the database
                                          $sql = "SELECT DISTINCT specialization.ID ID, Specialization from tblspecialization specialization, tbldoctor WHERE tbldoctor.SpecializationID = specialization.ID AND tbldoctor.Status = 'active' ORDER BY specialization.Specialization ASC"; 
                                          $stmt = $dbh->query($sql);
                                          $stmt->setFetchMode(PDO::FETCH_ASSOC);
                                          while($row = $stmt->fetch()){
                                              $selected = ($specialization == $row['ID']) ? "selected" : "";
                                              echo "<option value='" . $row['ID'] . "' $selected>" . $row['Specialization'] . "</option>";
                                          }
                                          ?>
                                      </select>
                                  </div>
                                  
                                  <!-- Doctor Selection -->
                                  <div class="col-lg-6 col-12">
                                      <div class="mt-3">
                                          <label>Select Doctor <b class="text-danger">*</b></label>
                                      </div>
                                      <select name="doctorlist" id="doctorlist" class="form-control" required autocomplete="off">
                                          <option value="">Select Doctor</option>
                                          <!-- Option values should be populated by your get_doctors.php via AJAX -->
                                      </select>
                                  </div>
                                  
                                  <!-- Security Key -->
                                  <div class="col-lg-6 col-12">
                                      <div class="mt-3">
                                          <label>Create Security Key <b class="text-danger">*</b></label>
                                      </div>
                                      <input type="password" name="security" id="security" class="form-control" placeholder="Create Security Key" required autocomplete="new-password">
                                      <div id="securityFeedback" class="feedback"></div>
                                  </div>
                                  
                                  <!-- Confirm Security Key -->
                                  <div class="col-lg-6 col-12">
                                      <div class="mt-3">
                                          <label>Confirm Security Key <b class="text-danger">*</b></label>
                                      </div>
                                      <input type="password" name="verifySecurity" id="verifySecurity" class="form-control" placeholder="Confirm Security Key" required autocomplete="new-password">
                                      <div id="verifySecurityFeedback" class="feedback"></div>
                                  </div>
                                  
                                  <!-- Message / Symptoms -->
                                  <div class="col-12">
                                      <div class="mt-3">
                                          <label>Describe How You Feel (Optional)</label>
                                      </div>
                                      <textarea class="form-control" rows="5" id="message" name="message" placeholder="Describe your symptoms, pain level, or any previous medications..."><?= $message ?></textarea>
                                  </div>
                                  
                                  <!-- Terms Checkbox & Submit -->
                                  <div class="col-12 mt-3">
                                      <div class="form-check">
                                          <input class="form-check-input" type="checkbox" name="terms" id="terms" required>
                                          <label class="form-check-label" for="terms">
                                              I've read and agree to the <a href="/dams/privacypolicy/" target="_blank">Terms of Service</a> and 


                                              <a href="#" target="_blank">Privacy Policy</a>.<b class="text-danger">*</b>
                                          </label>
                                      </div>
                                  </div>
                                  
                                  <div class="col-lg-3 col-md-4 col-6 mx-auto mt-3">
                                      <button type="submit" class="form-control" name="submit" id="submit-button">Book Now</button>
                                  </div>
                              </div>
                          </form>
                          <!-- Clearing the Data After Repopulation -->
                          <?php unset($_SESSION['old']); ?>



                          
                      </div>
                  </div>
              </div>
         
      </section>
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
    <!-- Spinner overlay (Note: No "d-flex" class here) -->
    <div id="spinnerOverlay" class="spinner-overlay d-none">
            <div class="text-info" role="status" style="font-size: 1rem !important;">
            <i class="fas fa-spinner fa-spin fa-3x text-info me-2"></i> 
            </div>
            <span class="text-info fs-4">Processing ... Please Wait</span>
    </div>

    <?php 
        include '../../../admin/partials/footer.php';
    ?>

    <script>

        // Regular expressions for validations:
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        const phonePattern = /^(078|072|079|073)[0-9]{7}$/;
        
        const emailField = document.getElementById('email');
        const emailFeedback = document.getElementById('emailFeedback');
        emailField.addEventListener('input', function() {
            if (!emailPattern.test(emailField.value)) {
            emailFeedback.textContent = "❗Invalid email address.";
            emailFeedback.classList.remove('text-success');
            emailFeedback.classList.add('text-danger', 'fs-5');
            } else {
            emailFeedback.textContent = "✅Valid email.";
            emailFeedback.classList.remove('text-danger');
            emailFeedback.classList.add('text-success', 'fs-5');
            }
        });

        const telephoneField = document.getElementById('phone');
        const telephoneFeedback = document.getElementById('phoneFeedback');
        telephoneField.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
            if (!phonePattern.test(telephoneField.value)) {
                phoneFeedback.textContent = "❗Enter exactly 10 digits starting with 07";
                phoneFeedback.classList.remove('text-success');
                phoneFeedback.classList.add('text-danger', 'fs-5');
            } else {
                phoneFeedback.textContent = "✅Valid telephone number.";
                phoneFeedback.classList.remove('text-danger');
                phoneFeedback.classList.add('text-success', 'fs-5');
            }
        });

        const securityKey             = document.getElementById('security');
        const securityFeedback        = document.getElementById('securityFeedback');
        const verifySecurityKey       = document.getElementById('verifySecurity');
        const verifySecurityFeedback  = document.getElementById('verifySecurityFeedback');

        function validate() {
            const key    = securityKey.value;
            const verify = verifySecurityKey.value;

            // 1) Length checks
            if (key.length >= 4) {
                securityFeedback.textContent = "✅Security key looks good.";
                securityFeedback.classList.remove('text-danger');
                securityFeedback.classList.add('text-success', 'fs-5');
            } else {
                securityFeedback.textContent = "❗Enter 4 or more characters";
                securityFeedback.classList.remove('text-success');
                securityFeedback.classList.add('text-danger', 'fs-5');
            }

            if (verify.length >= 4) {
                verifySecurityFeedback.textContent = "✅Verification key looks good.";
                verifySecurityFeedback.classList.remove('text-danger');
                verifySecurityFeedback.classList.add('text-success');
            } else {
                verifySecurityFeedback.textContent = "❗Enter 4 or more characters";
                verifySecurityFeedback.classList.remove('text-success');
                verifySecurityFeedback.classList.add('text-danger', 'fs-5');
            }

            // 2) Match check (only once both are long enough)
            if (key.length >= 4 && verify.length >= 4) {
                if (key === verify) {
                    verifySecurityFeedback.textContent = "✅Security keys match.";
                    verifySecurityFeedback.classList.remove('text-danger');
                    verifySecurityFeedback.classList.add('text-success', 'fs-5');
                } else {
                    verifySecurityFeedback.textContent = "❗Security keys don't match.";
                    verifySecurityFeedback.classList.remove('text-success');
                    verifySecurityFeedback.classList.add('text-danger', 'fs-5');
                }
            }
        }

        // wire up both inputs
        securityKey.addEventListener('input',  validate);
        verifySecurityKey.addEventListener('input', validate);
        

        

        // Show the overlay when the page starts loading
        document.addEventListener("DOMContentLoaded", function () {
        // Get the form element
        const appointmentForm = document.getElementById("appointmentForm");

        if (appointmentForm) {
            // Add event listener to show the overlay only when the form is submitted
            appointmentForm.addEventListener("submit", function () {
                document.getElementById("spinnerOverlay").classList.remove("d-none");
                document.getElementById("spinnerOverlay").classList.add("d-flex");
            });
        }
        });

        // Function to get URL parameters
        function getQueryParam(param) {
            const urlParams = new URLSearchParams(window.location.search);
            return urlParams.get(param);
        }

        // Check if there's a message in the URL
        const message = getQueryParam("message");

        if (message) {
            document.getElementById("spinnerOverlay").classList.add("d-none");
            window.addEventListener("load", function () {
                // Convert message to lowercase for a case-insensitive check
                const lowerMessage = message.toLowerCase();
                // Define the success phrase
                const successPhrase = "a confirmation email has been sent to your email address.";
                // Determine if the message is a success message
                const isSuccess = lowerMessage.includes(successPhrase);
                
                Swal.fire({
                    icon: isSuccess ? "success" : "error",
                    title: isSuccess ? "Response From Server" : "Error",
                    text: message,
                    confirmButtonText: 'OK'
                }).then((result) => {
                    // Hide the overlay after the alert
                    document.getElementById("spinnerOverlay").classList.remove("d-flex");
                    document.getElementById("spinnerOverlay").classList.add("d-none");

                    // Remove the message from URL after displaying the alert
                    window.history.replaceState({}, document.title, window.location.pathname);
                });
            });
        } else {
            // If there's no message, hide the overlay immediately
            document.getElementById("spinnerOverlay").classList.remove("d-flex");
            document.getElementById("spinnerOverlay").classList.add("d-none");
        }
    </script>

<?php 
} 
?>