<?php
session_start();
include('../includes/dbconnection.php');

// Check if an appointment id is provided
if (!isset($_GET['app_id']) || empty($_GET['app_id'])) {
    echo "No appointment specified.";
    exit;
}

$app_id = $_GET['app_id'];

// Retrieve the appointment details using a prepared statement
$sql = "SELECT * FROM tblappointment WHERE ID = :app_id";
$query = $dbh->prepare($sql);
$query->bindParam(':app_id', $app_id, PDO::PARAM_INT);
$query->execute();
$appointment = $query->fetch(PDO::FETCH_OBJ);

if (!$appointment) {
    echo "Appointment not found.";
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Appointment Details - <?php echo htmlentities($appointment->AppointmentNumber); ?></title>
    <!-- CSS FILES -->
     
    <link rel="icon" href="images/logo.jpg" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/bootstrap-icons.css" rel="stylesheet">
    <link href="css/owl.carousel.min.css" rel="stylesheet">
    <link href="css/owl.theme.default.min.css" rel="stylesheet">
    <link href="css/templatemo-medic-care.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <style>
        body {
            padding-top: 60px;
        }
        .card-header {
            background-color: #0d6efd;
            color: #ffffff;
        }
        .detail-label {
            font-weight: 600;
        }
        .card-body p {
            color: #ffffff !important;
        }
        /* Print-specific styling: Hide elements with the "no-print" class */
        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>
    <?php include_once('includes/header.php'); ?>

    <div class="container mt-5 mb-5">
        <h2 class="mb-4 mt-5">Appointment Details</h2>
        <div class="card">
            <div class="card-header">
                <h5 class="text-light">Appointment Number: <?php echo htmlentities($appointment->AppointmentNumber); ?></h5>
            </div>
            <div class="card-body bg-secondary">
                <p><span class="detail-label">Patient Name:</span> <?php echo htmlentities($appointment->Name); ?></p>
                <p><span class="detail-label">Mobile Number:</span> <?php echo htmlentities($appointment->MobileNumber); ?></p>
                <p><span class="detail-label">Email:</span> <?php echo htmlentities($appointment->Email); ?></p>
                <p><span class="detail-label">Status:</span> <?php echo ($appointment->Status != "") ? htmlentities($appointment->Status) : "Not updated yet"; ?></p>
                <p>
                    <span class="detail-label">Appointment Date & Time:</span>
                    <?php echo ($appointment->UpdationDate != "") ? htmlentities($appointment->UpdationDate) : "Not Yet Set"; ?>
                </p>
                <p>
                    <span class="detail-label">Remark:</span>
                    <?php echo ($appointment->Remark != "") ? htmlentities($appointment->Remark) : "No remark yet"; ?>
                </p>
            </div>
        </div>
        <div class="mt-3 no-print">
            <!-- Print Button -->
            <button class="btn btn-primary px-4" onclick="window.print()">Print Appointment</button>
            <!-- Exit Link -->
            <a href="./check-appointment.php" class="btn btn-success px-4">Exit</a>
        </div>
    </div>

    <?php include_once('includes/footer.php'); ?>

    <!-- JAVASCRIPT FILES -->
    <script src="js/script.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
