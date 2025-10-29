<?php
session_start();
error_reporting(0);
// Only admin
if (!isset($_SESSION['damsid']) || $_SESSION['role'] !== 'admin') {
    header('Location: /dams/logout.php');
    exit;
}

require_once '../../includes/dbconnection.php';
$connection = $dbh;
$role = ucwords($_SESSION['role']);
$title      = 'Manage Users & Doctors';

// Fetch specializations, users, doctors
try {
    $specialStmt = $connection->prepare("SELECT ID, Specialization FROM tblspecialization ORDER BY Specialization");
    $specialStmt->execute();
    $specializations = $specialStmt->fetchAll(PDO::FETCH_ASSOC);

    $userStmt = $connection->prepare(
        "SELECT userId, firstName, lastName, dateOfBirth, gender, username, telephone, email, role, status
         FROM users ORDER BY username"
    );
    $userStmt->execute();
    $users = $userStmt->fetchAll(PDO::FETCH_ASSOC);

    $docStmt = $connection->prepare(
        "SELECT d.ID, d.FullName, s.Specialization, d.MobileNumber, d.Gender, d.DateOfBirth, d.Email, d.Username, d.status
         FROM tbldoctor d
         JOIN tblspecialization s ON d.SpecializationID = s.ID
         ORDER BY d.ID"
    );
    $docStmt->execute();
    $doctors = $docStmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    error_log('DB Error: ' . $e->getMessage());
    echo '<div class="alert alert-danger">An error occurred. Please try again later.</div>';
    exit;
}

include '../../partials/header.php';
include '../../partials/sidebar.php';
$returnUrl = htmlspecialchars($_SERVER['REQUEST_URI']);
?>
<div id="main-wrapper">
  <div id="main-content" class="mt-5 mb-5">
  
    <!-- Session-based response popup -->
    <div id="response" class="server-response">
      <?php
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
  
    <h1 class="text-primary"><?= htmlspecialchars($title) ?></h1>

    <!-- Users Table -->
    <h2>Users</h2>
    <div class="table-responsive">
      <table id="usersTable" class="table table-bordered table-striped table-hover datatable">
        <thead>
          <tr>
            <th>ID</th>
            <th>First</th>
            <th>Last</th>
            <th>Birthdate</th>
            <th>Gender</th>
            <th>Username</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Role</th>
            <th>Status</th>
            <th>Action</th>
            
          </tr>
        </thead>
        <tbody>
        <?php foreach ($users as $u): ?>
          <tr>
            <td><?= htmlspecialchars($u['userId']) ?></td>
            <td><?= htmlspecialchars($u['firstName']) ?></td>
            <td><?= htmlspecialchars($u['lastName']) ?></td>
            <td><?= htmlspecialchars($u['dateOfBirth']) ?></td>
            <td><?= htmlspecialchars($u['gender']) ?></td>
            <td><?= htmlspecialchars($u['username']) ?></td>
            <td><?= htmlspecialchars($u['telephone']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><?= htmlspecialchars($u['role']) ?></td>
            <td><?= htmlspecialchars(ucwords($u['status'])) ?></td>
            <td class="d-flex gap-1">
              <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editUserModal<?= $u['userId'] ?>">
                <i class="fas fa-edit"></i>
              </button>
              <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteUserModal<?= $u['userId'] ?>">
                <i class="fas fa-trash-alt"></i>
              </button>
            </td>
          </tr>

          <!-- Edit User Modal -->
          <div class="modal fade" id="editUserModal<?= $u['userId'] ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
              <div class="modal-content bg-success text-white">
                <form action="entityHandler.php" class="editUserForm" method="post">
                  <div class="modal-header">
                    <h5 class="modal-title">Edit User #<?= $u['userId'] ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>
                  <div class="modal-body">
                    <input type="hidden" name="type" value="user">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="userId" value="<?= $u['userId'] ?>">
                    <input type="hidden" name="returnUrl" value="<?= $returnUrl ?>">

                    <!-- Fields -->
                    <?php foreach (
                      ['firstName'=>'First Name','lastName'=>'Last Name','dateOfBirth'=>'DOB',
                       'gender'=>'Gender','username'=>'Username','telephone'=>'Telephone',
                       'email'=>'Email','role'=>'Role','status'=>'Status']
                      as $field => $label
                    ): ?>
                    <div class="mb-3">
                      <label class="form-label"><?= $label ?></label>
                      <?php if ($field==='gender'): ?>
                        <select name="gender" class="form-select" required>
                          <option value="Male"   <?= $u['gender']==='Male'   ? 'selected':'' ?>>Male</option>
                          <option value="Female" <?= $u['gender']==='Female' ? 'selected':'' ?>>Female</option>
                        </select>
                      <?php elseif ($field==='role'): ?>
                        <select name="role" class="form-select" required>
                          <option value="admin" <?= $u['role']==='admin'? 'selected':'' ?>>Admin</option>
                          <option value="appointment_verifier" <?= $u['role']==='appointment_verifier'? 'selected':'' ?>>Appointment Verifier</option>
                        </select>
                      <?php elseif ($field==='status'): ?>
                        <select name="status" class="form-select" required>
                          <option value="active"   <?= strtolower($u['status'])==='active'?   'selected':'' ?>>Active</option>
                          <option value="inactive" <?= strtolower($u['status'])==='inactive'? 'selected':'' ?>>Inactive</option>
                          <option value="disabled" <?= strtolower($u['status'])==='disabled'? 'selected':'' ?>>Disabled</option>
                        </select>
                      <?php elseif ($field==='username'): ?>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($u['username'])?>" disabled>
                      <?php else:
                        $type = $field==='email' ? 'email' : ($field==='dateOfBirth'?'date':'text');
                      ?>
                        <input type="<?= $type?>" name="<?= $field?>" class="form-control"
                               value="<?= htmlspecialchars($u[$field])?>" required>
                      <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                  </div>
                  <div class="modal-footer d-flex gap-2 justify-content-end">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">🚫 Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Save Changes</button>
                  </div>
                </form>
              </div>
            </div>
          </div>

          <!-- Delete User Modal -->
          <div class="modal fade" id="deleteUserModal<?= $u['userId'] ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
              <div class="modal-content bg-white">
                <form action="entityHandler.php" class="deleteUserForm" method="post">
                  <div class="modal-header">
                    <h5 class="modal-title text-danger">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>
                  <div class="modal-body">
                    <p>Delete <strong><?= htmlspecialchars($u['username']) ?></strong> (ID <?= $u['userId'] ?>)?</p>
                    <input type="hidden" name="type" value="user">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="userId" value="<?= $u['userId'] ?>">
                    <input type="hidden" name="role" value="<?= $u['role'] ?>">
                    <input type="hidden" name="returnUrl" value="<?= $returnUrl ?>">
                  </div>
                  <div class="modal-footer d-flex gap-2 justify-content-end">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                    <button type="submit" class="btn btn-danger">Yes, Delete</button>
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
    <h2 class="mt-5">Doctors</h2>
    <div class="table-responsive">
      <table id="doctorsTable" class="table table-bordered table-striped table-hover datatable">
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Specialization</th>
            <th>Mobile</th>
            <th>Gender</th>
            <th>Birthdate</th>
            <th>Username</th>
            <th>Email</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($doctors as $d): ?>
          <tr>
            <td><?= htmlspecialchars($d['ID']) ?></td>
            <td><?= htmlspecialchars($d['FullName']) ?></td>
            <td><?= htmlspecialchars($d['Specialization']) ?></td>
            <td><?= htmlspecialchars($d['MobileNumber']) ?></td>
            <td><?= htmlspecialchars($d['Gender']) ?></td>
            <td><?= htmlspecialchars($d['DateOfBirth']) ?></td>
            <td><?= htmlspecialchars($d['Username']) ?></td>
            <td><?= htmlspecialchars($d['Email']) ?></td>
            <td><?= htmlspecialchars(ucwords($d['status'])) ?></td>
            <td class="d-flex gap-1">
              <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editDoctorModal<?= $d['ID'] ?>">
                <i class="fas fa-edit"></i>
              </button>
              <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteDoctorModal<?= $d['ID'] ?>">
                <i class="fas fa-trash-alt"></i>
              </button>
            </td>
          </tr>

          <!-- Edit Doctor Modal -->
          <div class="modal fade" id="editDoctorModal<?= $d['ID'] ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
              <div class="modal-content bg-white">
                <form action="entityHandler.php" class="editDoctorForm" method="post">
                  <div class="modal-header">
                    <h5 class="modal-title">Edit Doctor #<?= $d['ID'] ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>
                  <div class="modal-body">
                    <input type="hidden" name="type" value="doctor">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="doctorId" value="<?= $d['ID'] ?>">
                    <input type="hidden" name="returnUrl" value="<?= $returnUrl ?>">

                    <!-- Name -->
                    <div class="mb-3">
                      <label class="form-label">Full Name</label>
                      <input type="text" name="FullName" class="form-control" value="<?= htmlspecialchars($d['FullName']) ?>" required>
                    </div>
                    <!-- Specialization -->
                    <div class="mb-3">
                      <label class="form-label">Specialization</label>
                      <select name="SpecializationID" class="form-select" required>
                        <?php foreach ($specializations as $spec): ?>
                          <option value="<?= $spec['ID'] ?>" <?= $spec['Specialization']===$d['Specialization']?'selected':''?>>
                            <?= htmlspecialchars($spec['Specialization']) ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                    <!-- Mobile -->
                    <div class="mb-3">
                      <label class="form-label">Mobile Number</label>
                      <input type="text" name="MobileNumber" class="form-control" value="<?= htmlspecialchars($d['MobileNumber']) ?>"
                      pattern="^(078|079|072|073)\d{7}$"
                      inputmode="numeric"
                      oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                      maxlength="10"
                      title="Enter a 10-digit number starting with 078, 079, 072, or 073"
                      required>
                    <!-- Gender -->
                    <div class="mb-3">
                      <label class="form-label">Gender</label>
                      <select name="Gender" class="form-select" required>
                        <option value="Male" <?= $d['Gender']==='Male'?'selected':''?>>Male</option>
                        <option value="Female" <?= $d['Gender']==='Female'?'selected':''?>>Female</option>
                      </select>
                    </div>
                    <!-- DOB -->
                    <div class="mb-3">
                      <label class="form-label">Date of Birth</label>
                      <input type="date" name="DateOfBirth" class="form-control" value="<?= htmlspecialchars($d['DateOfBirth']) ?>" required>
                    </div>
                    <!-- Username (disabled) -->
                    <div class="mb-3">
                      <label class="form-label">Username</label>
                      <input type="text" class="form-control" value="<?= htmlspecialchars($d['Username']) ?>" disabled>
                    </div>
                    <!-- Email -->
                    <div class="mb-3">
                      <label class="form-label">Email</label>
                      <input type="email" name="Email" class="form-control" value="<?= htmlspecialchars($d['Email']) ?>" required>
                    </div>
                    <!-- Status -->
                    <div class="mb-3">
                      <label class="form-label">Status</label>
                      <select name="status" class="form-select" required>
                        <option value="active" <?= strtolower($d['status'])==='active'?'selected':''?>>Active</option>
                        <option value="inactive" <?= strtolower($d['status'])==='inactive'?'selected':''?>>Inactive</option>
                        <option value="disabled" <?= strtolower($d['status'])==='disabled'?'selected':''?>>Disabled</option>
                      </select>
                    </div>
                  </div>
                  <div class="modal-footer d-flex gap-2 justify-content-end">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">🚫 Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Save</button>
                  </div>
                </form>
              </div>
            </div>
          </div>

          <!-- Delete Doctor Modal -->
          <div class="modal fade" id="deleteDoctorModal<?= $d['ID'] ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
              <div class="modal-content bg-white">
                <form action="entityHandler.php" class="deleteDoctorForm" method="post">
                  <div class="modal-header">
                    <h5 class="modal-title text-danger">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>
                  <div class="modal-body">
                    <p>Delete <strong><?= htmlspecialchars($d['FullName']) ?></strong> (ID <?= $d['ID'] ?>)?</p>
                    <input type="hidden" name="type" value="doctor">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="doctorId" value="<?= $d['ID'] ?>">
                    <input type="hidden" name="returnUrl" value="<?= $returnUrl ?>">
                  </div>
                  <div class="modal-footer d-flex gap-2 justify-content-end">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                    <button type="submit" class="btn btn-danger">Yes, Delete</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>

  </div> <!-- #main-content -->

  <?php include '../../partials/footer.php'; ?>


  <script>
    $(document).ready(function(){
      $('#usersTable').DataTable();
      $('#doctorsTable').DataTable();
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
    
    // Spinner Handler for User Modal Action
    document.querySelectorAll('.editUserForm, .editDoctorForm, .deleteUserForm, .deleteDoctorForm').forEach(form => {
      form.addEventListener('submit', function(e) {
        e.preventDefault();                       // stop immediate navigation

        const spinner = document.getElementById('pageSpinner');
        spinner.classList.remove('d-none');
        spinner.classList.add('d-flex');

        // wait 1000ms so the spinner is visible, then submit for real
        setTimeout(() => form.submit(), 1000);
      });
    });

    



  </script>

