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
    if ($type === 'user' && $action === 'activate') {
        // Begin transaction for user delete
        $conn->beginTransaction();
        $query = $conn->prepare("SELECT email, username FROM users WHERE username = :username OR email = :email");
        $query->execute([
            ':username' => $_POST['username'],
            ':email'    => $_POST['email']
        ]);
        $user = $query->fetch(PDO::FETCH_ASSOC);
        if ($user['username'] === $_POST['username']) {
            $_SESSION['registration_status'] = [
              'type'    => 'error',
              'message' => '❌ User with username already exist in the users table, delete that user to restore this user account.'
            ];
            header("Location: {$returnUrl}");
            exit;
        } else if ($user['email'] === $_POST['email']) {
            $_SESSION['registration_status'] = [
              'type'    => 'error',
              'message' => '❌ User with email already exist in the users table, delete that user to restore this user account.'
            ];
            header("Location: {$returnUrl}");
            exit;
        }

        // Query to store user account in another table before deleting it
        $activateUserAccount = $conn->prepare("INSERT INTO users (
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
            restoredBy, 
            restoreDate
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
        FROM tempusers 
        WHERE userId = :id"
        );
        $activateUserAccount->execute([
            ':adminId' => $_SESSION['adminId'],
            ':id' => $_POST['userId']
        ]);

        $stmt = $conn->prepare("DELETE FROM tempusers WHERE userId = :id");
        $stmt->execute([':id' => $_POST['userId']]);

        $conn->commit();
        $_SESSION['registration_status'] = [
          'type'    => 'success',
          'message' => 'User account restored successfully.'
        ];

    } elseif ($type === 'doctor' && $action === 'doctorRestore') {
        // Begin transaction for doctor delete
        $conn->beginTransaction();

        $query = $conn->prepare("SELECT Email, Username FROM tbldoctor WHERE Username = :username OR Email = :email");
        $query->execute([
            ':username' => $_POST['username'],
            ':email'    => $_POST['email']
        ]);
        
        $rows = $query->fetchAll(PDO::FETCH_ASSOC);
        $rowCount = count($rows);
        
        // echo $rowCount;
        if ($rowCount > 0) { 
            if ($rows['Username'] === $_POST['username']) {
                $_SESSION['registration_status'] = [
                'type'    => 'error',
                'message' => '❌ Doctor with username already exist in the users table, delete that user to restore this user account.'
                ];
                header("Location: {$returnUrl}");
                exit;
            } else if ($rows['Email'] === $_POST['email']) {
                $_SESSION['registration_status'] = [
                'type'    => 'error',
                'message' => '❌ Doctor with email already exist in the users table, delete that user to restore this user account.'
                ];
                header("Location: {$returnUrl}");
                exit;
            }
        }
        // Query to store doctor account in another table before deleting it


        // Archive doctor info
        $storeDoctorInfo = $conn->prepare("INSERT INTO tbldoctor(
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
                restoredBy,
                restoreDate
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
            FROM tempdoctors
            WHERE ID = :id;");

        $storeDoctorInfo->execute([
            ':adminId' => $_SESSION['adminId'],
            ':id'      => $_POST['doctorId']
        ]);

        // Delete the doctor
        $stmt = $conn->prepare("DELETE FROM tempdoctors WHERE ID = :id");
        $stmt->execute([':id' => $_POST['doctorId']]);

        $conn->commit();
        $_SESSION['registration_status'] = [
          'type'    => 'success',
          'message' => 'Doctor account restored successfully.'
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