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
$url        = '/dams/appointment-verifier/profile';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: {$url}");
    exit;
}

// Collect and sanitize inputs
$userId     = $_SESSION['damsid'];
$firstName  = trim($_POST['firstName'] ?? '');
$lastName   = trim($_POST['lastName']  ?? '');
$dateOfBirth= $_POST['dateOfBirth']     ?? '';
$gender     = $_POST['gender']          ?? '';
$password   = $_POST['password']        ?? '';

// Basic validation
if (strlen($firstName) < 3 || strlen($lastName) < 3) {
    $_SESSION['server_response'] = [
        'type'    => 'error',
        'message' => '❗ Names must be at least 3 characters.'
    ];
    header("Location: {$url}");
    exit;
}
if ($password === '') {
    $_SESSION['server_response'] = [
        'type'    => 'error',
        'message' => '❗ You must enter your current password to authorize changes.'
    ];
    header("Location: {$url}");
    exit;
}

// 1) Verify current password
$stmt = $connection->prepare("SELECT password FROM users WHERE userId = :id");
$stmt->execute([':id' => $userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user || !password_verify($password, $user['password'])) {
    $_SESSION['server_response'] = [
        'type'    => 'error',
        'message' => '❗ Current password is incorrect.'
    ];
    header("Location: {$url}");
    exit;
}

// 2) Update profile fields
$update = $connection->prepare("
    UPDATE users
       SET firstName   = :fn,
           lastName    = :ln,
           dateOfBirth = :dob,
           gender      = :g
     WHERE userId     = :id
");
$update->execute([
    ':fn'  => $firstName,
    ':ln'  => $lastName,
    ':dob' => $dateOfBirth,
    ':g'   => $gender,
    ':id'  => $userId
]);

$_SESSION['server_response'] = [
    'type'    => 'success',
    'message' => '✅ Profile updated successfully.'
];
header("Location: {$url}");
exit;
?>