<?php
session_start();
error_reporting(0);

// Only admin allowed
if (!isset($_SESSION['damsid']) || $_SESSION['role'] !== 'admin') {
    header('Location: /dams/logout.php');
    exit;
}

require_once '../../includes/dbconnection.php';
$conn      = $dbh;
$type      = $_POST['type']      ?? '';
$action    = $_POST['action']    ?? '';
$returnUrl = $_POST['returnUrl'] ?? '/';

// Admin ID
$_SESSION['adminId'] = $_SESSION['damsid']; 
 
try {
    if ($type === 'user' && $action === 'update') {
        // Begin transaction for user update
        $conn->beginTransaction();

        $sql = "UPDATE users SET
                  firstName   = :fn,
                  lastName    = :ln,
                  dateOfBirth = :dob,
                  gender      = :g,
                  telephone   = :tel,
                  email       = :em,
                  role        = :rl,
                  status      = :st
                WHERE userId = :id";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
          ':fn'  => $_POST['firstName'],
          ':ln'  => $_POST['lastName'],
          ':dob' => $_POST['dateOfBirth'],
          ':g'   => $_POST['gender'],
          ':tel' => $_POST['telephone'],
          ':em'  => $_POST['email'],
          ':rl'  => $_POST['role'],
          ':st'  => $_POST['status'],
          ':id'  => $_POST['userId']
        ]);

        $conn->commit();
        $_SESSION['registration_status'] = [
          'type'    => 'success',
          'message' => 'Changes successfully saved.'
        ];

    } elseif ($type === 'user' && $action === 'delete') {
        // Begin transaction for user delete
        $conn->beginTransaction();
        
        // Query to Store user account before deleting it
        // INSERT INTO tempusers (userId, firstName, lastName, dateOfBirth, gender, username, telephone, email, role, Password, resetKey, passwordRecovery, status, created_by, created_at, deleted_by, deleted_at) SELECT userId, firstName, lastName, dateOfBirth, gender, username, telephone, email, role, Password, resetKey, passwordRecovery, status, created_by, created_at, :adminId, CURRENT_TIMESTAMP FROM users WHERE userId = :id
        if($_POST['role'] === 'admin') {
            $_SESSION['registration_status'] = [
                'type' => 'error',
                'message' => "You can't delete an Admin user account, disable it instead or contact system provider to help you delete the account if that is what you want."
            ];
            header("Location: {$returnUrl}");
            exit;

        }
        // Query to store user account in another table before deleting it
        $storeUserAccount = $conn->prepare("INSERT INTO tempusers (
            userId, 
            firstName, 
            lastName, 
            dateOfBirth, 
            gender, 
            username, 
            telephone, 
            email, 
            role, 
            Password, 
            resetKey, 
            passwordRecovery, 
            status, 
            created_by, 
            created_at, 
            deleted_by, 
            deleted_at
        ) 
        SELECT 
            userId, 
            firstName, 
            lastName, 
            dateOfBirth, 
            gender, 
            username, 
            telephone, 
            email, 
            role, 
            Password, 
            resetKey, 
            passwordRecovery, 
            status, 
            created_by, 
            created_at, 
            :adminId, 
            CURRENT_TIMESTAMP 
        FROM users 
        WHERE userId = :id"
        );
        $storeUserAccount->execute([
            ':adminId' => $_SESSION['adminId'],
            ':id' => $_POST['userId']
        ]);

        $stmt = $conn->prepare("DELETE FROM users WHERE userId = :id AND role != 'admin'");
        $stmt->execute([':id' => $_POST['userId']]);

        $conn->commit();
        $_SESSION['registration_status'] = [
          'type'    => 'success',
          'message' => 'User deleted successfully.'
        ];

    } elseif ($type === 'doctor' && $action === 'update') {
        // Begin transaction for doctor update
        $conn->beginTransaction();

        $sql = "UPDATE tbldoctor SET
                  FullName         = :nm,
                  SpecializationID = :sp,
                  MobileNumber     = :mb,
                  Gender           = :g,
                  DateOfBirth      = :dob,
                  Email            = :em,
                  status           = :st
                WHERE ID = :id";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
          ':nm'  => $_POST['FullName'],
          ':sp'  => $_POST['SpecializationID'],
          ':mb'  => $_POST['MobileNumber'],
          ':g'   => $_POST['Gender'],
          ':dob' => $_POST['DateOfBirth'],
          ':em'  => $_POST['Email'],
          ':st'  => $_POST['status'],
          ':id'  => $_POST['doctorId']
        ]);

        $conn->commit();
        $_SESSION['registration_status'] = [
          'type'    => 'success',
          'message' => 'Changes successfully saved.'
        ];

    } elseif ($type === 'doctor' && $action === 'delete') {
        // Check for existing appointments first (no transaction needed)
        $check = $conn->prepare("SELECT COUNT(*) AS count FROM tblappointment WHERE Doctor = :id");
        $check->execute([':id' => $_POST['doctorId']]);
        $count = $check->fetch(PDO::FETCH_ASSOC)['count'];
        if ($count > 0) {
            $_SESSION['registration_status'] = [
                'type'    => 'error',
                'message' => "You can't delete a doctor with appointments, disable their account instead."
            ];
            header("Location: {$returnUrl}");
            exit;
        }

        // Begin transaction for doctor delete
        $conn->beginTransaction();

        // Archive doctor info
        $storeDoctorInfo = $conn->prepare("INSERT INTO tempdoctors(
                ID,
                Title,
                FullName,
                MobileNumber,
                Gender,
                DateOfBirth,
                Email,
                Username,
                SpecializationID,
                Password,
                Status,
                createdBy,
                CreationDate,
                deletedBy,
                dateOfDeletion
            )
            SELECT
                ID,
                Title,
                FullName,
                MobileNumber,
                Gender,
                DateOfBirth,
                Email,
                Username,
                SpecializationID,
                Password,
                Status,
                createdBy,
                CreationDate,
                :adminId,
                CURRENT_TIMESTAMP
            FROM tbldoctor
            WHERE ID = :id;");

        $storeDoctorInfo->execute([
            ':adminId' => $_SESSION['adminId'],
            ':id'      => $_POST['doctorId']
        ]);

        // Delete the doctor
        $stmt = $conn->prepare("DELETE FROM tbldoctor WHERE ID = :id");
        $stmt->execute([':id' => $_POST['doctorId']]);

        $conn->commit();
        $_SESSION['registration_status'] = [
          'type'    => 'success',
          'message' => 'Doctor deleted successfully.'
        ];

    } else {
        // Unknown operation
        $_SESSION['registration_status'] = [
          'type'    => 'error',
          'message' => 'Invalid operation requested.'
        ];
    }

} catch (PDOException $e) {
    // Roll back transaction if active
    if ($conn->inTransaction()) {
        $conn->rollback();
    }
    error_log('EntityHandler Error: ' . $e->getMessage());
    $_SESSION['registration_status'] = [
      'type'    => 'error',
      'message' => 'A database error occurred. Please try again.'
    ];
}


// Redirect back to the manage page, where your session‑popup snippet will display it
header("Location: {$returnUrl}");
exit;
?>