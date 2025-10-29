<?php 
header('Content-Type: application/json');
session_start();
error_reporting(0);

// Make sure only an admin is allowed
if (!isset($_SESSION['damsAppoint']) || $_SESSION['role'] != 'appointment_verifier') {
  header('location: /dams/logout.php');
  exit;
}

// Initiate database connection
require_once '../includes/dbconnection.php';
$connection = $dbh;

try {
  $stmt = $connection->prepare("SELECT status, COUNT(*) as count FROM tblappointment GROUP BY status");
  $stmt->execute();
  $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
  echo json_encode($data);

  

} catch (PDOException $e) {
  echo json_encode(['error' => $e->getMessage()]);
}

?>

