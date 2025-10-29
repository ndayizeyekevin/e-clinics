<?php
ob_start(); // Enable output buffering
session_start();

// Optional: Regenerate session ID on login or other secure points
// session_regenerate_id(true);

// Include the database connection file
include_once('../../includes/dbconnection.php');
$pdo = $dbh;

/**
 * Redirect with a session status message.
 *
 * @param array  $status An array with keys 'type' and 'message'
 * @param string $url    The URL to redirect to
 */
function redirect_with_status(array $status, $url) {
    $_SESSION['activation_status'] = $status;
    header('Location: ' . $url);
    exit;
}

// Check if the form is submitted properly
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['activate'])) {

    // Validate and sanitize inputs
    $resetKey    = trim(filter_input(INPUT_POST, 'resetKey', FILTER_SANITIZE_STRING));
    $email       = trim(filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL));
    $username    = trim(filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING));
    $newPassword = trim(filter_input(INPUT_POST, 'confirmPassword', FILTER_SANITIZE_STRING));
    $role        = trim(filter_input(INPUT_POST, 'role', FILTER_SANITIZE_STRING));

    if (!$email || !$resetKey || !$username || !$newPassword || !$role) {
        redirect_with_status(['type' => 'error', 'message' => 'Invalid input provided.'], './');
    }

    // Build the redirect URL for error handling
    $url = "?key=" . urlencode($resetKey) . "&email=" . urlencode($email);

    // Hash the new password
    $hashedNewPassword = password_hash($newPassword, PASSWORD_BCRYPT);

    try {
        // Select the appropriate table based on role
        if ($role === 'doctor') {
            $stmt = $pdo->prepare("SELECT * FROM tbldoctor WHERE Email = :email AND Status = :status");
        } elseif ($role === 'admin' || $role === 'appointment_verifier') {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email AND status = :status");
        } else {
            redirect_with_status(['type' => 'error', 'message' => 'Invalid role provided.'], './' . $url);
        }

        // Execute the query with a status of inactive
        $stmt->execute([
            'email'  => $email,
            'status' => 'inactive'
        ]);
        $userRecord = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$userRecord) {
            redirect_with_status(['type' => 'error', 'message' => 'Email does not match the activation key.'], './' . $url);
        }

        // For non-doctor roles, check that the record's role matches the provided role
        if ($role !== 'doctor' && isset($userRecord['role']) && $userRecord['role'] !== $role) {
            redirect_with_status(['type' => 'error', 'message' => 'Role does not match email address.'], './' . $url);
        }

        // Use a consistent key for username (adjust if needed based on your DB schema)
        $dbUsername = isset($userRecord['Username']) ? $userRecord['Username'] : $userRecord['username'];
        if ($dbUsername !== $username) {
            redirect_with_status(['type' => 'error', 'message' => 'Username does not match the activation key.'], './' . $url);
        }

        // Validate the reset key
        if (!password_verify($resetKey, $userRecord['resetKey'])) {
            redirect_with_status(['type' => 'error', 'message' => 'Invalid or expired activation key.'], './' . $url);
        }

        // Prepare the update statement based on role
        if ($role === 'doctor') {
            $updateStmt = $pdo->prepare("UPDATE tbldoctor SET Password = :password, Status = :status, resetKey = NULL WHERE Email = :email AND Username = :username");
        } else {
            $updateStmt = $pdo->prepare("UPDATE users SET Password = :password, resetKey = NULL, status = :status WHERE email = :email AND username = :username");
        }

        // Execute the update
        if ($updateStmt->execute([
            'password' => $hashedNewPassword,
            'email'    => $email,
            'username' => $username,
            'status'   => 'active'
        ])) {

            // Set success status in session
            $_SESSION['activation_status'] = [
                'type'    => 'success',
                'message' => 'Your account was successfully activated, click Ok to login.'
            ];
            $activationStatus = $_SESSION['activation_status'];
            // Optionally clear the session variable after capturing the message
            unset($_SESSION['activation_status']);
            $redirectURL = '/dams/auth';
            ?>
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset="UTF-8">
                <title>Activation Successful</title>
                <!-- Include SweetAlert2 via CDN -->
                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            </head>
            <body>
            <script>
                // Display SweetAlert2 message
                Swal.fire({
                    icon: '<?php echo addslashes($activationStatus['type'] === "success" ? "success" : "error"); ?>',
                    title: '<?php echo addslashes($activationStatus['type'] === "success" ? "Account Activated" : "Activation Error"); ?>',
                    text: '<?php echo addslashes($activationStatus["message"]); ?>',
                    confirmButtonText: 'Ok'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "<?php echo $redirectURL; ?>";
                    }
                });
            </script>
            </body>
            </html>
            <?php
            exit;
        } else {
            redirect_with_status(['type' => 'error', 'message' => 'Error activating your account.'], './' . $url);
        }
    } catch (PDOException $e) {
        redirect_with_status(['type' => 'error', 'message' => 'Error: ' . $e->getMessage()], './' . $url);
    }
} else {
    // Handle non-POST requests gracefully
    redirect_with_status(['type' => 'error', 'message' => 'Bad request.'], '/');
}

ob_end_flush();
?>
