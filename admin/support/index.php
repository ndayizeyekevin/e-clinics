<?php
session_start();
error_reporting(0);
// Only admin
if (!isset($_SESSION['damsid']) || $_SESSION['role'] !== 'admin') {
    header('Location: /dams/logout.php');
    exit;
}


require_once '../includes/dbconnection.php';
$connection = $dbh;
$role = ucwords($_SESSION['role']);
$title = 'Manage Users & Doctors';
$returnUrl = htmlspecialchars($_SERVER['REQUEST_URI']);

// Handle password reset requests
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'reset_password') {

  /**
   * Returns true if we can fetch headers from google.com
   */
  function isOnline(): bool {
      return (bool) @get_headers('https://www.google.com');
  }

  // Usage:
  if (!isOnline()) {
      $_SESSION['registration_status'] = [
          'type' => 'error',
          'message' => "Connection timed out. Please reconnect to the internet and try again."
      ];
      header("Location: {$returnUrl}");
      exit;
  }



    $type = $_POST['type'];
    $idParam = $_POST[$type === 'doctor' ? 'doctorId' : 'userId'];
    $name = trim($_POST['name']);

    // Fetch target email
    $table = $type === 'doctor' ? 'tbldoctor' : 'users';
    $emailField = $type === 'doctor' ? 'Email' : 'email';
    $idField = $type === 'doctor' ? 'ID' : 'userId';
    $nameField = $type === 'doctor' ? 'FullName' : 'firstName';
    $stmt = $connection->prepare("SELECT $emailField, $nameField FROM $table WHERE $idField = :id");
    $stmt->bindParam(':id', $idParam, PDO::PARAM_INT);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $email = $row[$emailField] ?? '';

    // Fetching name from DB
    $name = $row[$nameField]; 

    if (empty($email)) {
      $_SESSION['registration_status'] = [
        'type' => 'error',
        'message' => 'Failed to fetch email target email, contact system provider.'
      ];
      header("Location: {$returnUrl}");
      exit;
    }
    // Generate a reset token and link
    $token = bin2hex(random_bytes(16));
    $hashedToken = password_hash($token, PASSWORD_BCRYPT);
    try {

      // BEGIN TRANSACTION
      $connection->beginTransaction();
  
      // Store password reset email
      $expiry = date('Y-m-d H:i:s', strtotime('+1 hour')); // Set expiry time to 1 hour from now
      // Store password reset email
      $storeToken = $connection->prepare("UPDATE $table SET passwordRecovery = :token, passwordRecoveryExpiry = :expiry WHERE $idField = :identifier");
      $storeToken->bindParam(':token',      $hashedToken, PDO::PARAM_STR);
      $storeToken->bindParam(':identifier', $idParam,     PDO::PARAM_INT);
      $storeToken->bindParam(':expiry',    $expiry,     PDO::PARAM_STR);
      $storeToken->execute();
      $rowsUpdated = $storeToken->rowCount();

      if ($table == 'tbldoctor') {
        $uRole = 1;
      } else if ($table == 'users') {
        $uRole = 2;
      } 

      $resetLink = "http://{$_SERVER['HTTP_HOST']}/dams/auth/reset/?token={$token}&email={$email}&role={$uRole}";
  
      // TODO: store $token and expiry in DB
      if ($rowsUpdated > 0) {
        $receiverEmail = $email;
        $receiverName  = $name;
        $emailSubject  = 'Reset Password Email';
        $emailBody     = '';
        // Current Year for footer copyright
        $currentYear = date('Y');
        // Company details
        $companyLocation = "KK 17 Avenue, Kigali, Rwanda";
        require '../../contact/email.php';


        $emailBody = <<<HTML
        <!DOCTYPE html>
        <html>
        <head>
          <meta charset="UTF-8">
          <title>{$emailSubject}</title>
          <style>
            .container, header, footer {
              font-family: Arial, sans-serif;
              line-height: 1.6;
              margin: 0 auto;
              padding: 20px;
              width: 600px;
              
            }
            header, footer {
              padding: 20px;
              background-color: #000000;
              border-bottom: 1px solid #ccc;
            }

            
            footer {
              text-align: center;
              color: #ffffff;
            }
            .container {
              padding: 20px;
              background-color: #ffffff;
              border-radius: 8px;
              box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            }
            h1 {
              color: #0d6efd;
              font-size: 2rem;
            }
            h2 {
              color: #0d6efd;
            }
            a {
              color: #0d6efd !important;
              text-decoration: none;
            }
            a:hover {
              text-decoration: underline;
            }
            hr {
              border: none;
              border-top: 1px solid #ccc;
              margin: 30px 0;
            }
            .footer {
              color: #666;
              font-size: 0.9em;
            }
            </style>
        </head>
        <body>
          <!-- Logo (if you embedded one via emailHandler) -->

          <header>
              <img src='cid:logo_cid' width='40%' style="text-align: center;" alt='Logo'> 
              <h1 style="text-align: center; color: #ffffff !important">{$config['companyTagline']}</h1>
          </header>
          <div class="container"> 

            <h2 style="color: #054866;">Hello {$name},</h2>
            <p>You recently requested to reset your password for your E-Clinics account. Click the button below to reset it.</p>
            
            <p style="text-align:center; margin:30px 0;">
              <!-- Replace with your real reset link -->
              <a href="{$resetLink}" style="
                  background-color: #0d6efd;
                  color: #ffffff !important;
                  padding:12px 24px;
                  text-decoration:none;
                  border-radius:4px;
                  display:inline-block;">
                Reset My Password
              </a>
            </p>
            
            <p>If the button above does not work, copy and paste this URL into your browser:</p>
            <p><a href="{$resetLink}">{$resetLink}</a></p>
            <p><strong>Please Note:</strong> This reset link is only valid until <strong>{$expiry}</strong>.</p>
            <hr style="border:none; border-top:1px solid #ccc; margin:30px 0;">
            
            <p style="color:#666; font-size:0.9em;">
              If you did not request a password reset, please ignore this email.
            </p>
            <p>
              We will never ask for your password or personal information via email.
            </p>
            <p>
              If you have any questions or concerns, please contact us at <a href="mailto:{$config['supportAddress']}" style="color:#0d6efd;">{$config['supportAddress']}</a> or call {$config['supportPhoneNumber']}.
              <br>
            </p>
            <p>
              Best regards,
              <br>  
              <strong>E-Clinics Team</strong>
              <br>
            </p>
          </div>
          <!-- Footer -->
          <footer>
            
            <p>KK 17 Ave, Kigali, Rwanda</p>
            <p>For further inquiries, please contact us at:<br>
            E-mail: <a href='mailto:{$config["footerEmail"]}'>{$config["footerEmail"]}</a> | Phone: <a href="tel:{$config['supportPhoneNumber']}">{$config["supportPhoneNumber"]}</p>
            <!-- Company Website and other socials -->
            <p style='color: #ffffff;'>For more information, visit our website: <a href='{$config["companyOfficialWebsite"]}' target='_blank'>{$config["companyName"]}</a></p>
            <p style='color: #ffffff;'>Follow us on social media: 
              <a href='{$config["facebook"]}' target='_blank'>Facebook</a> | <a href='{$config["twitter"]}' target='_blank'>Twitter</a> | <a href='{$config["instagram"]}' target='_blank'>Instagram</a> | <a href='{$config["linkedin"]}' target='_blank'>LinkedIn</a></p>
            </p>
            <p style='color: #ffffff;'>Copyright &copy; {$currentYear} {$config["companyName"]}. All rights reserved.</p>
            <p>Powered by <a href='{$config["systemDeveloperWebsite"]}' target='_blank' style='color: #ffffff;'>{$config['systemDeveloper']}</a></p>
            <p style='color: #ffffff;'>This email is generated automatically. Please do not reply.</p>

            <p style='color: #ffffff;'> <strong style="color: #dc3545;">Disclaimer:</strong> This email contains sensitive information. If you are not the intended recipient or have received it by mistake, please delete it immediately and do not disclose its contents.</p>
          </footer>
          
          
        </body>
        </html>
        HTML;
        
        // now call your handler
        $result = emailHandler($receiverEmail, $receiverName, $emailSubject, $emailBody);
        if (!$result){
          $_SESSION['registration_status'] = [
            'type' => 'error',
            'message' => "failed to send email"
          ];
          $connection->rollBack();
          header("Location: {$returnUrl}");
          exit;
        }

        $connection->commit();
        
          $_SESSION['registration_status'] = [
              'type' => 'success',
              'message' => "Password reset email sent to {$email}."
          ];
      } else {
          $_SESSION['registration_status'] = [
              'type' => 'danger',
              'message' => "Failed to send reset email to {$email}."
          ];
      }
    } catch (PDOException $e) {
      // Something went wrong, roll back
      $connection->rollBack();
      error_log("Transaction failed: " . $e->getMessage());
      echo "Transaction rolled back due to an error.";
    }

    header("Location: {$returnUrl}");
    exit;
}

// Search handling
$search = trim($_GET['q'] ?? '');
$like = "%$search%";

// Fetch specializations
$specialStmt = $connection->prepare("SELECT ID, Specialization FROM tblspecialization ORDER BY Specialization");
$specialStmt->execute();
$specializations = $specialStmt->fetchAll(PDO::FETCH_ASSOC);

// Prepare user query
$userSql = "SELECT userId, firstName, lastName, username, email, role, status
            FROM users";
if ($search !== '') {
    $userSql .= " WHERE firstName LIKE :like OR lastName LIKE :like OR username LIKE :like OR email LIKE :like";
}
$userSql .= " ORDER BY username";
$userStmt = $connection->prepare($userSql);
if ($search !== '') {
    $userStmt->bindParam(':like', $like, PDO::PARAM_STR);
}
$userStmt->execute();
$users = $userStmt->fetchAll(PDO::FETCH_ASSOC);

// Prepare doctor query
$docSql = "SELECT d.ID, d.FullName, s.Specialization, d.Username, d.Email, d.status
           FROM tbldoctor d
           JOIN tblspecialization s ON d.SpecializationID = s.ID";
if ($search !== '') {
    $docSql .= " WHERE d.FullName LIKE :like OR d.Username LIKE :like OR d.Email LIKE :like";
}
$docSql .= " ORDER BY d.ID";
$docStmt = $connection->prepare($docSql);
if ($search !== '') {
    $docStmt->bindParam(':like', $like, PDO::PARAM_STR);
}
$docStmt->execute();
$doctors = $docStmt->fetchAll(PDO::FETCH_ASSOC);

include '../partials/header.php';
include '../partials/sidebar.php';
?>
<div id="main-wrapper">
  <div id="main-content" class="mt-5 mb-5">

    <!-- Search Form -->
    <form method="get" class="mb-4">
      <div class="input-group">
        <input type="text" name="q" class="form-control" placeholder="Search users or doctors..." value="<?= htmlspecialchars($search) ?>">
        <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i> Search</button>
      </div>
    </form>

    <?php if ($search !== ''): ?>
      <!-- Session-based response popup -->
      <?php if (isset($_SESSION['registration_status'])):
        $status = $_SESSION['registration_status']['type'];
        $message = $_SESSION['registration_status']['message'];
        $alertClass = $status === 'success' ? 'alert-success' : 'alert-danger'; ?>
        <div class="alert <?= $alertClass ?> alert-dismissible fade show" role="alert">
          <?= htmlspecialchars($message) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php unset($_SESSION['registration_status']); endif; ?>

      <h1 class="text-primary"><?= htmlspecialchars($title) ?></h1>

      <!-- Users Table -->
      <h2>Users (<?= count($users) ?> results)</h2>
      <div class="table-responsive">
        <table id="usersTable" class="table table-bordered table-striped table-hover">
          <thead>
            <tr>
              <th>ID</th><th>Name</th><th>Username</th><th>Email</th><th>Role</th><th>Status</th><th>Action</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($users as $u): ?>
            <tr>
              <td><?= $u['userId'] ?></td>
              <td><?= htmlspecialchars($u['firstName'] . ' ' . $u['lastName']) ?></td>
              <td><?= htmlspecialchars($u['username']) ?></td>
              <td><?= htmlspecialchars($u['email']) ?></td>
              <td><?= htmlspecialchars($u['role']) ?></td>
              <td><?= htmlspecialchars(ucwords($u['status'])) ?></td>
              <td>
                <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#resetUserModal<?= $u['userId'] ?>">
                  <i class="fas fa-envelope"></i>
                </button>
              </td>
            </tr>

            <!-- Reset User Modal -->
            <div class="modal fade" id="resetUserModal<?= $u['userId'] ?>" tabindex="-1">
              <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                  <form method="post" class="resetForm">
                    <div class="modal-header bg-warning text-dark">
                      <h5 class="modal-title">Reset Password for <?= htmlspecialchars($u['username']) ?></h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                      <p>Send password reset email to <strong><?= htmlspecialchars($u['email']) ?></strong>?</p>
                      <input type="hidden" name="type" value="user">
                      <input type="hidden" name="action" value="reset_password">
                      <input type="hidden" name="userId" value="<?= $u['userId'] ?>">
                      <input type="hidden" name="name" value="<?= htmlspecialchars($u['firstName'] . ' ' . $u['lastName']) ?>">
                      <input type="hidden" name="returnUrl" value="<?= $returnUrl ?>">
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                      <button type="submit" class="btn btn-warning">Send Email</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <!-- Doctors Table -->
      <h2 class="mt-5">Doctors (<?= count($doctors) ?> results)</h2>
      <div class="table-responsive">
        <table id="doctorsTable" class="table table-bordered table-striped table-hover">
          <thead>
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Specialization</th>
              <th>Username</th>
              <th>Email</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($doctors as $d): ?>
            <tr>
              <td><?= $d['ID'] ?></td>
              <td><?= htmlspecialchars($d['FullName']) ?></td>
              <td><?= htmlspecialchars($d['Specialization']) ?></td>
              <td><?= htmlspecialchars($d['Username']) ?></td>
              <td><?= htmlspecialchars($d['Email']) ?></td>
              <td><?= htmlspecialchars(ucwords($d['status'])) ?></td>
              <td>
                <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#resetDoctorModal<?= $d['ID'] ?>">
                  <i class="fas fa-envelope"></i>
                </button>
              </td>
            </tr>

            <!-- Reset Doctor Modal -->
            <div class="modal fade" id="resetDoctorModal<?= $d['ID'] ?>" tabindex="-1">
              <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                  <form method="post" class="resetForm">
                    <div class="modal-header bg-warning text-dark">
                      <h5 class="modal-title">Reset Password for <?= htmlspecialchars($d['FullName']) ?></h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                      <p>Send password reset email to <strong><?= htmlspecialchars($d['Email']) ?></strong>?</p>
                      <input type="hidden" name="type" value="doctor">
                      <input type="hidden" name="action" value="reset_password">
                      <input type="hidden" name="doctorId" value="<?= $d['ID'] ?>">
                      <input type="hidden" name="name" value="<?= htmlspecialchars($d['FullName']) ?>">
                      <input type="hidden" name="returnUrl" value="<?= $returnUrl ?>">
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                      <button type="submit" class="btn btn-warning">Send Email</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <p class="text-muted">Enter a search term to display results.</p>
    <?php endif; ?>

  </div> <!-- #main-content -->

  <?php include '../partials/footer.php'; ?>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      if (typeof $ === 'function') {
        $('#usersTable').DataTable();
        $('#doctorsTable').DataTable();
      }

      // Spinner for reset action
      document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function(e) {
          const btn = form.querySelector('button[type="submit"]');
          if (btn) btn.disabled = true;
        });
      });
    });

    // Enabling spinner
    document.querySelectorAll('.resetForm').forEach(form => {
      form.addEventListener('submit', function(event) {
        // stop immediate navigation so the spinner can render
        event.preventDefault();

        // show your overlay
        const spinner = document.getElementById('pageSpinner');
        spinner.classList.add('d-flex');
        spinner.style.display = 'flex';

        // delay actual submit so user sees the spinner
        setTimeout(() => {
          form.submit();
        }, 500);
      });
    });

    
  </script>