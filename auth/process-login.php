<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('../includes/dbconnection.php'); // Ensure this file sets $dbh

if (isset($_POST['login'])) {
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role     = trim($_POST['role']);
    // For admin and appointment_verifier, we use email as username.
    $username = $email; 

    if ($role == 'admin' || $role == 'appointment_verifier') {
        $query = "SELECT * FROM users WHERE (username = :username OR email = :email) AND role = :role";
        $stmt = $dbh->prepare($query);
        $stmt->execute([
            'username' => $username,
            'email'    => $email,
            'role'     => $role
        ]);
    } elseif ($role == 'doctor') {
        $query = "SELECT * FROM tbldoctor WHERE (Email = :email OR Username = :username)";
        $stmt = $dbh->prepare($query);
        $stmt->execute([
            'email'    => $email,
            'username' => $username
        ]);
    } else {
        $_SESSION['error_message'] = 'Invalid role selected!';
        header("Location: ./");
        exit;
    }

    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) { // Check if user exists
        if (password_verify($password, $row['Password'])) {
            // Successful login
            if ($role == 'admin') {
                $_SESSION['damsid'] = $row['userId'];
                $_SESSION['role']   = $row['role'];
                $redirectURL      = "/dams/admin/";
                $successMessage   = "Login Successful! Redirecting to Admin Dashboard...";
            } elseif ($role == 'appointment_verifier') {
                $_SESSION['damsAppoint'] = $row['userId'];
                $_SESSION['role']        = $row['role'];
                $redirectURL             = "/dams/appointment-verifier/";
                $successMessage          = "Login Successful! Redirecting to Appointment Verifier Dashboard...";
            } elseif ($role == 'doctor') {
                $_SESSION['damsid'] = $row['ID'];
                $_SESSION['role']   = $role;
                $redirectURL      = "/dams/doctor/dashboard.php";
                $successMessage   = "Login Successful! Redirecting to Doctor Dashboard...";
            } else {
                $_SESSION['error_message'] = 'Invalid role.';
                header("Location: ./");
                exit;
            }
            // Use SweetAlert to display success and redirect
            echo '<!DOCTYPE html>
            <html lang="en">
            <head>
              <meta charset="UTF-8">
              <title>Login Success</title>
                <link rel="stylesheet" href="../assetss/css/sweetalert2.min.css">
            </head>
            <body>
            
            <!-- SweetAlert2 JS -->
            <script src="/dams/assetss/js/sweetalert2.all.min.js"></script>
            <script>
              Swal.fire({
                icon: "success",
                title: "'.$successMessage.'",
                showConfirmButton: false,
                timer: 2000
              }).then(function() {
                window.location.href = "'.$redirectURL.'";
              });
            </script>
            </body>
            </html>';
            exit;
        } else {
            $_SESSION['error_message'] = 'Incorrect login information! Please check your username and password.';
            header("Location: ./");
            exit;
        }
    } else {
        $_SESSION['error_message'] = 'Incorrect login information! Please check your username and password.';
        header("Location: ./");
        exit;
    }
} else {
    $_SESSION['error_message'] = 'Invalid request.';
    header("Location: ./");
    exit;
}
?>
