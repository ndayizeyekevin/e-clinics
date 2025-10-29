<?php
include_once('../../includes/dbconnection.php');
$pdo = $dbh;

if (isset($_GET['key'], $_GET['email'])) {
    $resetKey = trim($_GET['key']);
    $email = trim($_GET['email']);

    try {
        // First, check the 'users' table.
        $stmtUsers = $pdo->prepare("SELECT * FROM users WHERE email = :email AND status = :status");
        $stmtUsers->execute([
            'email'  => $email,
            'status' => 'active'
        ]);
        $userRecord = $stmtUsers->fetch(PDO::FETCH_ASSOC);

        // If not found in 'users', check the 'tbldoctor' table.
        if (!$userRecord) {
            $stmtDoctor = $pdo->prepare("SELECT * FROM tbldoctor WHERE Email = :email AND Status = :status");
            $stmtDoctor->execute([
                'email'  => $email,
                'status' => 'active'
            ]);
            $userRecord = $stmtDoctor->fetch(PDO::FETCH_ASSOC);
        }

        if ($userRecord) {
            echo "found <br>";
            // Verify the reset key; assumes the key stored in the database is hashed.
            if (password_verify($resetKey, $userRecord['resetKey'])) {
                echo 'Activation key is valid. Proceed with activation.';
            } else {
                echo $userRecord['resetKey'];
            }
        } else {
            echo 'Invalid email or the account is already activated. Please contact the system administrator.';
        }
    } catch (PDOException $e) {
        $errorMessage = "Error: " . $e->getMessage();
    }
}
?>