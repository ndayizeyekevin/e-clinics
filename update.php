<?php
$hashedValue = password_hash('25490', PASSWORD_DEFAULT);

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "damsmsdb";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Prepare the SQL query
$sql = "UPDATE `tblappointment` SET `security` = ? WHERE `ID` = 10";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $hashedValue);

// Execute the query
if ($stmt->execute()) {
    echo "Record updated successfully.";
} else {
    echo "Error updating record: " . $stmt->error;
}

// Close connections
$stmt->close();
$conn->close();
?>
