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
   
  $role = ucwords($_SESSION['role']);
  $title = 'Check Appointment';
  $query = "SELECT * FROM tblappointment";
  $query = $connection->prepare($query);  
  $query->execute();
  $results = $query->fetchAll(PDO::FETCH_OBJ);
  
  // $data = $query->fetchAll(PDO::FETCH_ASSOC);
  // echo json_encode($results);
} catch (PDOException $e) {
  echo json_encode(['error' => $e->getMessage()]);
}


    foreach ($results as $row) {
      echo json_encode($row);
    }
    
    ?>
 