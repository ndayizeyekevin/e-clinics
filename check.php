<?php
session_start();
include('doctor/includes/dbconnection.php');

// If this is a POST request and we have a security key and the appointment number from URL, process the query.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['securityKey']) && isset($_GET['searchdata'])) {
    $sdata = $_GET['searchdata'];
    $securityInput = $_POST['securityKey'];

    // Query the appointment based on appointment number
    $sql = "SELECT * FROM tblappointment WHERE AppointmentNumber = :sdata";
    $query = $dbh->prepare($sql);
    $query->bindParam(':sdata', $sdata, PDO::PARAM_STR);
    $query->execute();
    $results = $query->fetchAll(PDO::FETCH_OBJ);
    ?>
    <!doctype html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <link rel="icon" href="/dams/images/logo-svg.png" type="image/x-icon">
        <title>Check Appointment</title>
        <!-- FontAwesome CSS (offline copy) -->
        <link rel="stylesheet" href="/dams/assetss/fontawesome/css/all.min.css">
        <link href="css/bootstrap.min.css" rel="stylesheet">
        <link href="css/templatemo-medic-care.css" rel="stylesheet">
        <link href="css/style.css" rel="stylesheet">
        <!-- Include SweetAlert2 from CDN (for consistency if needed later) -->
        <script src="/dams/assetss/js/sweetalert2.all.min.js"></script>
    </head>
    <body id="top">
        <?php include_once('includes/header.php'); ?>

        <section class="section-padding" id="booking">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 col-12 mx-auto">
                        <h4 class="text-center text-success mt-5">Result against "<?php echo htmlspecialchars($sdata); ?>" keyword</h4>
                        <div class="widget-body mt-5">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover js-basic-example dataTable table-custom">
                                    <thead>
                                        <tr>
                                            <th class="text-primary">S.No</th>
                                            <th class="text-primary">Appointment Number</th>
                                            <th class="text-primary">Patient Name</th>
                                            <th class="text-primary">Mobile Number</th>
                                            <th class="text-primary">Email</th>
                                            <th class="text-primary">Status</th>
                                            <th class="text-primary">Appointment Date</th>
                                            <th class="text-primary">Remark</th>
                                            <th class="text-primary">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $cnt = 1;
                                        $found = false;
                                        if ($query->rowCount() > 0) {
                                            foreach ($results as $row) {
                                                // Verify the provided security key against the stored hash in the appointment record
                                                if (password_verify($securityInput, $row->security)) {
                                                    $found = true;
                                                    // Fetch doctor information
                                                    $doctorID = $row->Doctor;  // Assuming 'Doctor' column stores doctor's ID
                                                    $sqlDoctor = "SELECT d.FullName, d.MobileNumber, d.Email, s.Specialization 
                                                                  FROM tbldoctor d 
                                                                  JOIN tblspecialization s ON d.SpecializationID = s.ID 
                                                                  WHERE d.ID = :doctorID";
                                                    $queryDoctor = $dbh->prepare($sqlDoctor);
                                                    $queryDoctor->bindParam(':doctorID', $doctorID, PDO::PARAM_INT);
                                                    $queryDoctor->execute();
                                                    $doctorInfo = $queryDoctor->fetch(PDO::FETCH_OBJ);
                                                    ?>
                                                    <tr>
                                                        <td><?php echo htmlentities($cnt); ?></td>
                                                        <td><?php echo htmlentities($row->AppointmentNumber); ?></td>
                                                        <td><?php echo htmlentities($row->Name); ?></td>
                                                        <td><?php echo htmlentities($row->MobileNumber); ?></td>
                                                        <td><?php echo htmlentities($row->Email); ?></td>
                                                        <td><?php echo empty($row->Status) ? "Not reviewed yet" : htmlentities($row->Status); ?></td>
                                                        <td><?php echo empty($row->UpdationDate) ? "Not Yet Set" : htmlentities($row->AppointmentDate); ?></td>
                                                        <td><?php echo empty($row->Remark) ? "No Remark Yet" : htmlentities($row->Remark); ?></td>
                                                        <td>
                                                            <div class="btn-group px-2" role="group">
                                                                <!-- Button to trigger modal with appointment and doctor details -->
                                                                <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#detailsModal<?php echo $row->ID; ?>">
                                                                    View Details
                                                                </button>
                                                                <!-- Cancel appointment link -->
                                                                <a class="btn btn-danger" href="check-appointment.php?cancelid=<?php echo $row->ID; ?>" onclick="return confirm('Are you sure you want to cancel this appointment?')">
                                                                    Cancel
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <?php
                                                    // Prepare the modal content for this appointment
                                                    $appointmentTime = new DateTime($row->AppointmentTime);  
                                                    $formattedTime = $appointmentTime->format('g:i A');
                                                    ?>
                                                    <div class="modal fade" id="detailsModal<?php echo $row->ID; ?>" tabindex="-1" aria-labelledby="detailsModalLabel<?php echo $row->ID; ?>" aria-hidden="true">
                                                      <div class="modal-dialog modal-lg">
                                                        <div class="modal-content bg-dark text-light">
                                                          <div class="modal-header border-primary">
                                                            <h5 class="modal-title text-primary" id="detailsModalLabel<?php echo $row->ID; ?>">Appointment Details - <?php echo htmlentities($row->AppointmentNumber); ?></h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                          </div>
                                                          <div class="modal-body">
                                                            <!-- Appointment (Patient) Information -->
                                                            <h6 class="text-success">Patient Information</h6>
                                                            <p><strong>Patient Name:</strong> <?php echo htmlentities($row->Name); ?></p>
                                                            <p><strong>Mobile Number:</strong> <?php echo htmlentities($row->MobileNumber); ?></p>
                                                            <p><strong>Email:</strong> <?php echo htmlentities($row->Email); ?></p>
                                                            <p><strong>Status:</strong> <?php echo empty($row->Status) ? "Not updated yet" : htmlentities($row->Status); ?></p>
                                                            <p><strong>Appointment Date:</strong> <?php echo empty($row->AppointmentDate) ? "Not Yet Set" : htmlentities($row->AppointmentDate); ?></p>
                                                            <p><strong>Appointment Time:</strong> <?php echo empty($row->AppointmentTime) ? "Not Yet Set" : htmlentities($formattedTime); ?></p>
                                                            <p><strong>Remark:</strong> <?php echo empty($row->Remark) ? "No remark yet" : htmlentities($row->Remark); ?></p>
                                                            <hr class="border-bottom border-dark">
                                                            <!-- Doctor Information --> 
                                                            <h6 class="text-success">Doctor Information</h6>
                                                            <?php if ($doctorInfo): ?>
                                                                <p><strong>Full Name:</strong> <?php echo htmlentities($doctorInfo->FullName); ?></p>
                                                                <p><strong>Email:</strong> <?php echo htmlentities($doctorInfo->Email); ?></p>
                                                                <p><strong>Specialization:</strong> <?php echo htmlentities($doctorInfo->Specialization); ?></p>
                                                            <?php else: ?>
                                                                <p>Doctor information is not available.</p>
                                                            <?php endif; ?>
                                                          </div>
                                                          <div class="modal-footer no-print">
                                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                                            <?php if (strtolower(trim($row->Status)) === 'approved'): ?>
                                                                <a class="btn btn-primary" href="appointment.php?app_id=<?php echo $row->ID; ?>&appNumber=<?php echo $row->AppointmentNumber; ?>"  target="_blank">Print</a>
                                                                <a href="generate_pdf.php?app_id=<?php echo $row->ID; ?>&appNumber=<?php echo $row->AppointmentNumber; ?>" class="btn btn-success" target="_blank">Download PDF</a>
                                                            <?php endif; ?>
                                                            
                                                          </div>
                                                        </div>
                                                      </div>
                                                    </div>
                                                    <?php
                                                    $cnt++;
                                                }
                                            }
                                            if (!$found) {
                                                echo '<tr><td colspan="9" class="text-danger text-center">Invalid or security key</td></tr>';
                                            }
                                        } else {
                                            echo '<tr><td colspan="9" class="text-danger text-center">Invalid appointment number or security key</td></tr>';
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <?php include_once('includes/footer.php'); ?>
        <!-- JAVASCRIPT FILES --> 
        <script src="js/jquery.min.js"></script>
        <script src="js/bootstrap.bundle.min.js"></script>
        <script src="js/custom.js"></script>
        <!-- JavaScript for print modal functionality -->
        <script>
            function printModal(modalId) {
                var printContents = document.getElementById(modalId).innerHTML;
                var originalContents = document.body.innerHTML;
                document.body.innerHTML = printContents;
                window.print();
                document.body.innerHTML = originalContents;
                location.reload();
            }
        </script>
    </body>
    </html>
    <?php
    exit;
} // End of POST processing block.
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Check Appointment</title>
    <!-- CSS FILES -->        
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/templatemo-medic-care.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link rel="icon" href="/dams/images/logo-svg.png" type="image/x-icon">
    <link rel="stylesheet" href="/dams/assetss/fontawesome/css/all.min.css">
    <!-- Include SweetAlert2 from CDN -->
    <script src="/dams/assetss/js/sweetalert2.all.min.js"></script>
</head>
<body id="top">
    <?php include_once('includes/header.php'); ?>

    <!-- If this page is accessed via GET (or if no security key has been posted), prompt for security key -->
    <script>
        // Only prompt if the URL doesn't already include a security key (or if it hasn't been submitted via POST)
        if (window.location.search.indexOf('security=') === -1) {
            Swal.fire({
                icon: 'question',
                title: 'Enter Security Key',
                input: 'password',
                inputPlaceholder: 'Enter your security key',
                showCancelButton: true,
                confirmButtonText: 'Submit'
            }).then((result) => {
                if (result.isConfirmed && result.value) {
                    var securityKey = result.value;
                    // Create a hidden form to POST the security key along with the appointment number in the URL
                    var form = document.createElement('form');
                    form.method = 'POST';
                    form.action = window.location.href;
    
                    var input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'securityKey';
                    input.value = securityKey;
                    form.appendChild(input);
    
                    document.body.appendChild(form);
                    form.submit();
                } else {
                    Swal.fire('Cancelled', 'Security key is required to view appointment details', 'error');
                }
            });
        }
    </script>

    <!-- (Optional) You can include additional content here if needed -->

    <?php include_once('includes/footer.php'); ?>

    <!-- JAVASCRIPT FILES -->
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/custom.js"></script>
</body>
</html>
