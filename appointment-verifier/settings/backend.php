<?php
session_start();
error_reporting(0);

// Ensure only admin can access
if (!isset($_SESSION['damsid']) || $_SESSION['role'] != 'appointment_verifier') {
    header('Location: /dams/logout.php');
    exit;
}

require_once '../../includes/dbconnection.php';
$connection = $dbh;
$url = '/dams/appointment-verifier/settings';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $currentPassword = $_POST['currentPassword'] ?? '';
    $newPassword     = $_POST['newPassword'] ?? '';
    $confirmPassword = $_POST['confirmNewPassword'] ?? '';

    // 1) Check new vs confirm
    if ($newPassword !== $confirmPassword) {
        $_SESSION['registration_status'] = [
            'type'    => 'error',
            'message' => "❗ New passwords don't match."
        ];
        header("location: {$url}");
        exit;
    }

    // 2) Check length
    if (strlen($newPassword) < 8) {
        $_SESSION['registration_status'] = [
            'type'    => 'error',
            'message' => '❗ New password must be at least 8 characters.'
        ];
        header("location: {$url}");
        exit;
    }

    // 3) Fetch current hash from DB
    $stmt = $connection->prepare("SELECT password FROM users WHERE userId = :id");
    $stmt->execute([':id' => $_SESSION['damsid']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user || !password_verify($currentPassword, $user['password'])) {
        $_SESSION['registration_status'] = [
            'type'    => 'error',
            'message' => '❗ Current password is incorrect.'
        ];
        header("location: {$url}");
        exit;
    }

    // 4) Hash new password and update
    $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
    $upd = $connection->prepare("UPDATE users SET password = :pw WHERE userId = :id");
    $upd->execute([
        ':pw' => $newHash,
        ':id' => $_SESSION['damsid']
    ]);

    $_SESSION['registration_status'] = [
        'type'    => 'success',
        'message' => '✅ Password changed successfully.'
    ];
    header("location: {$url}");
    exit;
} else {
    // Invalid access
    header("location: {$url}");
    exit;
}
?>