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
$title      = 'Deleted Users & Doctors';

// Fetch specializations, users, doctors
try {
    $specialStmt = $connection->prepare("SELECT ID, Specialization FROM tblspecialization ORDER BY Specialization");
    $specialStmt->execute();
    $specializations = $specialStmt->fetchAll(PDO::FETCH_ASSOC);

    $userStmt = $connection->prepare(
        "SELECT
          t.userId,
          t.firstName,
          t.lastName,
          t.dateOfBirth,
          t.gender,
          t.username,
          t.telephone,
          t.email,
          t.role,
          t.status,
          u.firstName  AS deletedByFirstName,
          u.lastName   AS deletedByLastName
        FROM
          tempusers AS t
          INNER JOIN users AS u
            ON t.deleted_by = u.userId
        ORDER BY
          t.username;
        "
    );
    $userStmt->execute();
    $users = $userStmt->fetchAll(PDO::FETCH_ASSOC);

    $docStmt = $connection->prepare(
        "SELECT
          d.ID,
          d.FullName,
          s.Specialization,
          d.MobileNumber,
          d.Gender,
          d.DateOfBirth,
          d.Email,
          d.Username,
          d.status,
          u.firstName  AS deletedByFirstName,
          u.lastName   AS deletedByLastName
        FROM
          tempdoctors AS d
          JOIN tblspecialization AS s
            ON d.SpecializationID = s.ID
          INNER JOIN users AS u
            ON d.deletedBy = u.userId
        ORDER BY
          d.ID;
      "
    );
    $docStmt->execute();
    $doctors = $docStmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    error_log('DB Error: ' . $e->getMessage());
    echo '<div class="alert alert-danger">An error occurred. Please try again later.</div>';
    exit;
}

include '../partials/header.php';
include '../partials/sidebar.php';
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
            <th rowspan="2">ID</th>
            <th rowspan="2">First</th>
            <th rowspan="2">Last</th>
            <th rowspan="2">Birthdate</th>
            <th rowspan="2">Gender</th>
            <th rowspan="2">Username</th>
            <th rowspan="2">Phone</th>
            <th rowspan="2">Email</th>
            <th rowspan="2">Role</th>
            <th rowspan="2">Status</th>
            <th colspan="2" class="text-center">Deleted By</th>
            <th rowspan="2">Action</th>
          </tr>
          <tr>
            <th>First Name</th>
            <th>Last Name</th>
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
            <td><?= htmlspecialchars(ucwords($u['deletedByFirstName'])) ?></td>
            <td><?= htmlspecialchars(ucwords($u['deletedByLastName'])) ?></td>
            <td class="d-flex gap-1">
              <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#UserModal<?= $u['userId'] ?>">
                <i class="fas fa-undo me-1"></i> Restore
              </button>
              
            </td>
          </tr>

          

          <!-- Restore User Modal -->
          <div class="modal fade" id="UserModal<?= $u['userId'] ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
              <div class="modal-content bg-white">
                <form action="entityHandler.php" class="UserForm" method="post">
                  <div class="modal-header">
                    <h5 class="modal-title text-primary">Confirm Account Activation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>
                  <div class="modal-body">
                    <p>Delete <strong><?= htmlspecialchars($u['username']) ?></strong> (ID <?= $u['userId'] ?>)?</p>
                    <input type="hidden" name="type" value="user">
                    <input type="hidden" name="action" value="activate">
                    <input type="hidden" name="email" value="<?= $u['email'] ?>">
                    <input type="hidden" name="username" value="<?= $u['username'] ?>">
                    <input type="hidden" name="userId" value="<?= $u['userId'] ?>">
                    <input type="hidden" name="returnUrl" value="<?= $returnUrl ?>">
                  </div>
                  <div class="modal-footer d-flex gap-2 justify-content-end">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                    <button type="submit" class="btn btn-primary">Yes, Reactivate</button>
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
    <div class="table-responsive mt-5">
      <table id="doctorsTable" class="table table-bordered table-striped table-hover datatable">
        <thead>
            <tr>
              <th rowspan="2">ID</th>
              <th rowspan="2">Name</th>
              <th rowspan="2">Specialization</th>
              <th rowspan="2">Mobile</th>
              <th rowspan="2">Gender</th>
              <th rowspan="2">Birthdate</th>
              <th rowspan="2">Username</th>
              <th rowspan="2">Email</th>
              <th rowspan="2">Status</th>
              <th colspan="2" class="text-center">Deleted By</th>
              <th rowspan="2">Action</th>
            </tr>
            <tr>
              <th>First Name</th>
              <th>Last Name</th>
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
            <td><?= htmlspecialchars(ucwords($d['deletedByFirstName'])) ?></td>
            <td><?= htmlspecialchars(ucwords($d['deletedByLastName'])) ?></td>
            <td class="d-flex gap-1">
              
              <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#DoctorModal<?= $d['ID'] ?>">
                <i class="fas fa-undo me-1"></i> Restore
              </button>
            </td>
          </tr>

          

          <!-- Restore Doctor Modal -->
          <div class="modal fade" id="DoctorModal<?= $d['ID'] ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
              <div class="modal-content bg-white">
                <form action="entityHandler.php" class="DoctorForm" method="post">
                  <div class="modal-header">
                    <h5 class="modal-title text-primary">
                      <i class="fas fa-undo me-2"></i> Confirm Account Activation
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>
                  <div class="modal-body">
                    <p>Restore <strong><?= htmlspecialchars($d['FullName']) ?></strong> (ID <?= $d['ID'] ?>)?</p>
                    <input type="hidden" name="type" value="doctor">
                    <input type="hidden" name="action" value="doctorRestore">
                    <input type="hidden" name="doctorId" value="<?= $d['ID'] ?>">
                    <input type="hidden" name="returnUrl" value="<?= $returnUrl ?>">
                  </div>
                  <div class="modal-footer d-flex gap-2 justify-content-end">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                    <button type="submit" name="doctorRestore" class="btn btn-primary">
                      <i class="fas fa-undo me-1"></i> Yes, Reactivate
                    </button>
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

  <?php include '../partials/footer.php'; ?>


  <script>
    $(document).ready(function(){
      $('.datatable').DataTable();
    });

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
    
    // Spinner Handler for User Modal Action
    document.querySelectorAll('.UserForm, .DoctorForm').forEach(form => {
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

