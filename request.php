<?php
session_start();
include('doctor/includes/dbconnection.php');

// Check if the user is logged in. Adjust this to your actual login session check.
$loggedIn = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
if (!$loggedIn) {
    echo "<script>alert('Please login first.'); window.location.href='login.php';</script>";
    exit;
}

// Process the POST submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aptid'], $_POST['action'], $_POST['security'])) {
    $aptid = $_POST['aptid'];
    $action = $_POST['action']; // Expected values: 'accept' or 'cancel'
    $securityInput = $_POST['security'];

    // Query the appointment record using its unique ID
    $sql = "SELECT * FROM tblappointment WHERE id = :aptid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':aptid', $aptid, PDO::PARAM_INT);
    $query->execute();
    $appointment = $query->fetch(PDO::FETCH_OBJ);

    if ($appointment) {
        // Verify the provided security key against the stored hash
        if (password_verify($securityInput, $appointment->security)) {
            if ($action === 'accept') {
                $newStatus = 'accepted';
            } elseif ($action === 'cancel') {
                $newStatus = 'canceled by patient';
            } else {
                $newStatus = '';
            }
            if ($newStatus !== '') {
                $sqlUpdate = "UPDATE tblappointment SET status = :newStatus WHERE id = :aptid";
                $stmt = $dbh->prepare($sqlUpdate);
                $stmt->bindParam(':newStatus', $newStatus, PDO::PARAM_STR);
                $stmt->bindParam(':aptid', $aptid, PDO::PARAM_INT);
                if ($stmt->execute()) {
                    $message = "Appointment has been {$newStatus} successfully.";
                } else {
                    $message = "Failed to update the appointment. Please try again.";
                }
            } else {
                $message = "Invalid action.";
            }
        } else {
            $message = "Invalid security key.";
        }
    } else {
        $message = "Appointment not found.";
    }
} else {
    // If accessed via GET with aptid and action, prompt for the security key.
    if (isset($_GET['aptid'], $_GET['action'])) {
        $aptid = htmlspecialchars($_GET['aptid'], ENT_QUOTES);
        $action = htmlspecialchars($_GET['action'], ENT_QUOTES);
        ?>
        <!doctype html>
        <html lang="en">
        <head>
            <title>Handle Appointment Action</title>
            <script src="js/jquery.min.js"></script>
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    var securityKey = prompt("Please enter the security key:");
                    if (securityKey !== null && securityKey.trim() !== "") {
                        // Create a hidden form and submit the data via POST.
                        var form = document.createElement("form");
                        form.method = "POST";
                        form.action = window.location.pathname;

                        var inputAptid = document.createElement("input");
                        inputAptid.type = "hidden";
                        inputAptid.name = "aptid";
                        inputAptid.value = "<?php echo $aptid; ?>";
                        form.appendChild(inputAptid);

                        var inputAction = document.createElement("input");
                        inputAction.type = "hidden";
                        inputAction.name = "action";
                        inputAction.value = "<?php echo $action; ?>";
                        form.appendChild(inputAction);

                        var inputSecurity = document.createElement("input");
                        inputSecurity.type = "hidden";
                        inputSecurity.name = "security";
                        inputSecurity.value = securityKey;
                        form.appendChild(inputSecurity);

                        document.body.appendChild(form);
                        form.submit();
                    } else {
                        alert("Action canceled by user.");
                        window.history.back();
                    }
                });
            </script>
        </head>
        <body>
            <p>Processing your request...</p>
        </body>
        </html>
        <?php
        exit;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<link rel="icon" href="images/logo.jpg" type="image/x-icon">
    <title>Appointment Action Result</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <?php if (isset($message)): ?>
        <div class="alert alert-info">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>
    <!-- You can add more links here (for example, to return to a dashboard or list of appointments) -->
    <a href="dashboard.php" class="btn btn-primary">Return to Dashboard</a>
</div>
<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
