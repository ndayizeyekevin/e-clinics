<?php
session_start();
error_reporting(0);

// Ensure only admin can access
if (!isset($_SESSION['damsid']) || $_SESSION['role'] !== 'appointment_verifier') {
    header('Location: /dams/logout.php');
    exit;
}

require_once '../../includes/dbconnection.php';
$connection = $dbh;
$url        = '/dams/appointment_verifier/settings';
$title      = 'Profile';

// Fetch current user's data
$stmt = $connection->prepare("SELECT userId, firstName, lastName, dateOfBirth, gender, username, email, telephone, created_at FROM users WHERE userId = :id");
$stmt->execute([':id' => $_SESSION['damsid']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Populate variables
$firstName      = $user['firstName'] ?? '';
$lastName       = $user['lastName'] ?? '';
$dateOfBirth    = $user['dateOfBirth'] ?? '';
$gender         = $user['gender'] ?? '';
$username       = ucwords($user['username'] ?? '');
$email          = $user['email'] ?? '';
$phone          = $user['telephone'] ?? '';
$dateOfCreation = $user['created_at'] ?? '';

// Include header and sidebar
include '../partials/header.php';
include '../partials/sidebar.php';
?>



<div id="main-wrapper">
  <div id="main-content" class="mb-5 mt-5">
    <h1 class="text-primary"><?php echo htmlentities($title); ?></h1>
    <h5 class="text-success">Fields marked with <span class="text-danger">*</span> are required.</h5>
    <h5 class="text-success">Fields with a black background are disabled and cannot be modified.</h5>

    <form action="backend.php" id="userAccount" method="post" class="col-md-9">
      <div class="mb-3">
        <label for="firstName" class="form-label">First Name <span class="text-danger">*</span></label>
        <input type="text" id="firstName" name="firstName" placeholder="eg: John" class="form-control" value="<?php echo htmlspecialchars($firstName); ?>" required>
        <div id="firstFeedback" class="feedback"></div>
      </div>

      <div class="mb-3">
        <label for="lastName" class="form-label">Last Name <span class="text-danger">*</span></label>
        <input type="text" id="lastName" name="lastName" placeholder="eg: Doe" class="form-control" value="<?php echo htmlspecialchars($lastName); ?>" required>
        <div id="lastFeedback" class="feedback"></div>
      </div>

      <div class="mb-3">
        <label for="dateOfBirth" class="form-label">Date Of Birth <span class="text-danger">*</span></label>
        <input type="date" id="dateOfBirth" name="dateOfBirth" class="form-control" value="<?php echo htmlspecialchars($dateOfBirth); ?>" required>
      </div>

      <div class="mb-3">
        <label for="gender" class="form-label">Gender <span class="text-danger">*</span></label>
        <select id="gender" name="gender" class="form-control" required>
          <option value="Male" <?php echo ($gender === 'Male')   ? 'selected' : ''; ?>>Male</option>
          <option value="Female" <?php echo ($gender === 'Female') ? 'selected' : ''; ?>>Female</option>
        </select>
      </div>

      <div class="mb-3">
        <label for="role" class="form-label">Role <span class="text-danger">*</span></label>
        <input type="text" id="role" name="role" class="form-control bg-dark text-white" value="<?php echo htmlspecialchars(ucwords($_SESSION['role'])); ?>" disabled>
      </div>

      <div class="mb-3">
        <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
        <input type="text" id="username" name="username" class="form-control bg-dark text-white" value="<?php echo htmlspecialchars($username); ?>" disabled>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
        <input type="email" id="email" name="email" class="form-control bg-dark text-white" value="<?php echo htmlspecialchars($email); ?>" disabled>
      </div>

      <div class="mb-3">
        <label for="phone" class="form-label">Phone <span class="text-danger">*</span></label>
        <input type="text" id="phone" name="phone" class="form-control bg-dark text-white" value="<?php echo htmlspecialchars($phone); ?>" disabled>
      </div>

      <div class="mb-3">
        <label for="createdOn" class="form-label">Account Created <span class="text-danger">*</span></label>
        <input type="text" id="createdOn" name="createdOn" class="form-control bg-dark text-white" value="<?php echo htmlspecialchars($dateOfCreation); ?>" disabled>
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Enter Password To Save Changes <span class="text-danger">*</span></label>
        <input type="password" id="password" placeholder="Enter Your Password" name="password" class="form-control" required>
      </div>

      <div class="d-grid">
        <button type="submit" class="form-control btn btn-primary py-3" id="submit" disabled>
          <i class="fa-solid fa-floppy-disk me-2 fs-5"></i>Save Changes
        </button>
      </div>
    </form>

    <div class="server-response">
      <?php if (isset($_SESSION['server_response'])):
        $status  = $_SESSION['server_response']['type'];
        $message = $_SESSION['server_response']['message'];
        $alertClass = $status === 'success' ? 'alert-success' : 'alert-danger';
      ?>
        <div id="sessionAlert" class="alert <?php echo $alertClass; ?> alert-fixed alert-dismissible fade show" role="alert">
          <?php echo htmlspecialchars($message); ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php unset($_SESSION['server_response']); endif; ?>
    </div>
  </div>
  
  <?php include '../../admin/partials/footer.php'; ?>

</div>


<script>
  const firstName     = document.getElementById('firstName');
  const lastName      = document.getElementById('lastName');
  const passwordInput = document.getElementById('password');
  const firstFeedback = document.getElementById('firstFeedback');
  const lastFeedback  = document.getElementById('lastFeedback');
  const submitBtn     = document.getElementById('submit');

  function validateForm() {
    const first = firstName.value.trim();
    const last  = lastName.value.trim();
    const pass  = passwordInput.value.trim();
    const isValid = first.length >= 3 && last.length >= 3 && pass.length > 0;

    if (first.length >= 3) {
      firstFeedback.textContent = '✅Valid Name.';
      firstFeedback.classList.remove('text-danger');
      firstFeedback.classList.add('text-success', 'fs-5');
    } else {
      firstFeedback.textContent = '❗Enter 3 or more characters.';
      firstFeedback.classList.remove('text-success');
      firstFeedback.classList.add('text-danger', 'fs-5');
    }

    if (last.length >= 3) {
      lastFeedback.textContent = '✅Valid Name';
      lastFeedback.classList.remove('text-danger');
      lastFeedback.classList.add('text-success', 'fs-5');
    } else {
      lastFeedback.textContent = '❗Enter 3 or more characters.';
      lastFeedback.classList.remove('text-success');
      lastFeedback.classList.add('text-danger', 'fs-5');
    }

    submitBtn.disabled = !isValid;
  }

  firstName.addEventListener('input', validateForm);
  lastName.addEventListener('input',  validateForm);
  passwordInput.addEventListener('input', validateForm);

  // Show spinner overlay on submit
  document.getElementById('userAccount').addEventListener('submit', function(event) {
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

  // Auto-hide server alert with hover-pause
  const alertElement = document.getElementById('sessionAlert');
  if (alertElement) {
    let hideTimeout;
    function startHideTimer() {
      hideTimeout = setTimeout(() => {
        alertElement.classList.remove('show');
      }, 5000);
    }
    function stopHideTimer() {
      clearTimeout(hideTimeout);
    }
    startHideTimer();
    alertElement.addEventListener('mouseenter', stopHideTimer);
    alertElement.addEventListener('mouseleave', startHideTimer);
  }
</script>
