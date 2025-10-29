<!doctype html>
<html lang="en">
    <head>
        <link rel="icon" href="/dams/images/logo-svg.png" type="image/x-icon">
        <title>Check Appointment</title>
        <!-- CSS FILES -->        
        <!-- FontAwesome CSS (offline copy) -->
        <link rel="stylesheet" href="/dams/assetss/fontawesome/css/all.min.css">
        <!-- CSS FILES -->        
        <link href="/dams/assetss/css/bootstrap.css" rel="stylesheet">        
        <!-- FontAwesome CSS (offline copy) -->
        <link rel="stylesheet" href="/dams/assetss/fontawesome/css/all.min.css">
        <link href="/dams/css/bootstrap-icons.css" rel="stylesheet">
        <link href="/dams/css/owl.carousel.min.css" rel="stylesheet">
        <link href="/dams/css/owl.theme.default.min.css" rel="stylesheet">
        <link href="/dams/css/templatemo-medic-care.css" rel="stylesheet">
        <link href="/dams/css/style.css" rel="stylesheet">
        <script src="/dams/assetss/js/sweetalert2.all.min.js"></script>
        
        <script>
            function getdoctors(val) {
                alert(val);
                $.ajax({
                type: "POST",
                url: "get_doctors.php",
                data: 'sp_id=' + val,
                success: function(data) {
                    $("#doctorlist").html(data);
                }
            });
        }

        // Print only the content of a given modal by ID
        function printModal(modalId) {
            var printContents = document.getElementById(modalId).innerHTML;
            var originalContents = document.body.innerHTML;
            document.body.innerHTML = printContents;
            window.print();
            document.body.innerHTML = originalContents;
            location.reload(); // reload to reinstate event handlers and modal markup
        }
    </script>
    <style>
        body {
            /* font-family: "Open Sans", sans-serif;/ */
        }
        .modal-content p {
            color: #ffffff !important;
        }
        /* Print-specific styling: hide elements with class "no-print" */
        @media print {
            .no-print { display: none !important; }
        }
        </style>
</head>
<body id="top">
    <main>
        <?php include_once('../includes/header.php'); ?>
    <?php
    session_start();
    include('../doctor/includes/dbconnection.php');
       
    // Cancel appointment if requested
    if (isset($_GET['cancelid'])) {
        $sql = "SELECT * FROM tblappointment WHERE ID = :cancelid";
        $stmt = $dbh->prepare($sql);
        $stmt->bindParam(':cancelid', $_GET['cancelid'], PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        // echo $row['AppointmentDate'];
        $appointmentDate = $row['AppointmentDate'];
        $terminationDate = date('Y-m-d', strtotime($appointmentDate . ' -3 days'));

        $today = date('Y-m-d');

        // Format dates for comparison

        if ($today > $terminationDate) {
            // Termination date is in the past
           
            ?>
            
            <script>
                Swal.fire({
                    icon: "error",
                    title: "Response From Server",
                    text: "🔒Termination date has passed. You can only cancel your appointment 3 days before the appoitment date.",
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = './'; 
                    }
                });
            </script>
            <?php
            exit;
        } 

        $query = "UPDATE tblappointment SET status='canceled by patient' WHERE ID = :cancelid";
        $stmt = $dbh->prepare($query);
        $stmt->bindParam(':cancelid', $_GET['cancelid'], PDO::PARAM_INT);
        if ($stmt->execute()) {
            ?>
            
            <script>
                Swal.fire({
                    icon: "success",
                    title: "Response From Server",
                    text: "Appointment Successfully Canceled",
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = './'; 
                    }
                });
            </script>
            <?php
        }
    }


    // Security Change
    if (isset($_POST['saveChanges'])) {
        $security           = $_POST['currentSecurity'];
        $newSecurity        = $_POST['newSecurity'];
        $confirmSecurity = $_POST['confirmSecurity'];
        $appointmentNumber = $_POST['appointmentNumber'];
        if ($newSecurity !== $confirmSecurity) {
            ?>
            <script>
                Swal.fire({
                    icon: "error",
                    title: "Response From Server",
                    text: "New Security and Confirm New Security don't match, double check and try again.",
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = './';
                    }
                });
            </script>
            <?php
        }

        $sql = "SELECT security from tblappointment WHERE AppointmentNumber = :apt_num";
        $stmt = $dbh->prepare($sql);
        $stmt->bindParam(':apt_num', $appointmentNumber, PDO::PARAM_INT);
        $stmt->execute();
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        // echo $appointmentNumber .'<br>';
        // echo $data['security'];
        if (!password_verify($security, $data['security'])) {
            ?>
            <script>
                Swal.fire({
                    icon: "error",
                    title: "Response From Server",
                    text: "Incorrect Security Key.",
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = './'; 
                    }
                });
            </script>
            <?php
            exit;
        } 

        $newhashed = password_hash($newSecurity, PASSWORD_BCRYPT);

        $change = "UPDATE tblappointment SET security = :sec WHERE AppointmentNumber = :apt_num";
        $save = $dbh->prepare($change);
        $save->bindParam(':sec', $newhashed, PDO::PARAM_STR);
        $save->bindParam(':apt_num', $appointmentNumber, PDO::PARAM_INT);
        if ($save->execute()) {
            ?>
            <script>
                Swal.fire({
                    icon: "success",
                    title: "Response From Server",
                    text: "Security Key successfully changed.",
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = './'; 
                    }
                });
            </script>
            <?php
            exit;
        } else{
            {
            ?>
            <script>
                Swal.fire({
                    icon: "error",
                    title: "Response From Server",
                    text: "An error occured",
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = './'; 
                    }
                });
            </script>
            <?php
            exit;
        }
        }

    }
    ?>


        <section class="section-padding" id="booking">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 col-12 mx-auto">
                        <div class="booking-form">
                            <h2 class="text-center mb-lg-3 mb-2">Track your appointment</h2>
                            <form role="form" method="post">
                                <div class="row">
                                    <div class="col-lg-6 col-12">
                                        <input id="searchdata" type="text" name="searchdata" required="true" class="form-control" placeholder="Appointment Number">
                                    </div>
                                    <div class="col-lg-6 col-12">
                                        <input id="security" type="password" name="security" required="true" class="form-control" placeholder="Security key">
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-6 mx-auto">
                                        <button type="submit" class="form-control" name="search" id="submit-button">Check</button>
                                        <a class="form-control text-center fs-5 text-danger" href="./security">Forgot Security Key</a>
                                    </div>
                                    
                                </div>
                            </form>
                        </div>
                        
                        <?php
                        if (isset($_POST['search'])) { 
                            $sdata = $_POST['searchdata'];
                            $securityInput = $_POST['security'];
                            ?>
                            <h4 class="text-center text-success mt-5">Result against "<?php echo htmlspecialchars($sdata); ?>" keyword </h4>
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
                                            // Query based on appointment number only
                                            $sql = "SELECT * FROM tblappointment WHERE AppointmentNumber = :sdata";
                                            $query = $dbh->prepare($sql);
                                            $query->bindParam(':sdata', $sdata, PDO::PARAM_STR);
                                            $query->execute();
                                            $results = $query->fetchAll(PDO::FETCH_OBJ);
                                            
                                            $cnt = 1;
                                            $found = false;
                                            if ($query->rowCount() > 0) {
                                                foreach ($results as $row) {
                                                    // Verify the provided security key against the stored hash
                                                    if (password_verify($securityInput, $row->security)) {
                                                        $found = true;
                                                        
                                                        // Fetch doctor information
                                                        $doctorID = $row->Doctor;  // Assuming 'Doctor' column stores doctor's ID
                                                        $sqlDoctor = "SELECT CONCAT(d.Title, ' ', d.FullName) as Doc, d.MobileNumber, d.Email, s.Specialization 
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
                                                            <?php if ($row->Status == "") { ?>
                                                                <td><?php echo "Not reviewed yet"; ?></td>
                                                            <?php } else { ?>
                                                                <td><?php echo htmlentities($row->Status); ?></td>
                                                            <?php } ?>
                                                            <?php if ($row->AppointmentDate == "") { ?>
                                                                <td><?php echo "Not Yet Set"; ?></td>
                                                            <?php } else { ?>
                                                                <td><?php echo htmlentities($row->AppointmentDate); ?></td>
                                                            <?php } ?>
                                                            <?php if ($row->Remark == "") { ?>
                                                                <td><?php echo htmlentities($row->Remark); ?></td>
                                                            <?php } else { ?>
                                                                <td><?php echo htmlentities($row->Remark); ?></td>
                                                            <?php } ?>
                                                            <td>
                                                                <div class="btn-group px-2" role="group">
                                                                    <!-- Button to trigger modal with appointment and doctor details -->
                                                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#detailsModal<?php echo $row->ID; ?>">
                                                                        View Details
                                                                    </button>
                                                                    <!-- Cancel appointment link -->
                                                                    <?php
                                                                    if ($row->Status == 'Pending') {
                                                                        ?>
                                                                        <a href="./?cancelid=<?php echo          $row->ID; ?>" 
                                                                    class="btn btn-danger cancel-btn" 
                                                                    data-id="<?php echo $row->ID; ?>">
                                                                        Cancel
                                                                    </a>
                                                                        <?php
                                                                    }?>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <?php 
                                                        $appointmentTime = new DateTime($row->AppointmentTime);  // Convert string to DateTime
                                                        $formattedTime = $appointmentTime->format('g:i A');      // Format the time
                                                        
                                                        ?>
                                                        <!-- Modal for Appointment & Doctor Details -->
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
                                                                <p><strong>Status:</strong> <?php echo ($row->Status != "") ? htmlentities($row->Status) : "Not updated yet"; ?></p>
                                                                <p><strong>Appointment Time:</strong> <?php echo ($row->AppointmentDate != "") ? htmlentities($row->AppointmentDate) : "Not Yet Set"; ?></p>
                                                                <!-- AppointTime -->
                                                                <p><strong>Appointment Time:</strong> <?php echo ($row->AppointmentTime != "") ? htmlentities($formattedTime) : "Not Yet Set"; ?></p>
                                                                <p><strong>Remark:</strong> <?php echo ($row->Remark != "") ? htmlentities($row->Remark) : htmlentities($row->Remark) ?></p>
                                                                <hr class="border-bottom border-dark">
                                                                <!-- Doctor Information -->
                                                                <h6 class="text-success">Doctor Information</h6>
                                                                <?php if ($doctorInfo): ?>
                                                                    <p><strong>Full Name:</strong> <?php echo htmlentities($doctorInfo->Doc); ?></p>
                                                                    
                                                                    <p><strong>Email:</strong> <?php echo htmlentities($doctorInfo->Email); ?></p>
                                                                    <p><strong>Specialization:</strong> <?php echo htmlentities($doctorInfo->Specialization); ?></p>
                                                                <?php else: ?>
                                                                    <p>Doctor information is not available.</p>
                                                                <?php endif; ?>
                                                              </div>
                                                              <div class="modal-footer no-print">
                                                                <button type="button" class="btn btn-danger" data-bs-dismiss="modal"> <i class="fas fa-xmark"></i> Close
                                                                </button>
                                                                <?php 
                                                                if($row->Status == "Approved") {
                                                                    ?>
                                                                <a class="btn btn-primary" href="../appointment.php?app_id=<?php echo $row->ID; ?>&appNumber=<?php echo $row->AppointmentNumber; ?>" target="_blank"><i class="fas fa-print "></i> Print</a>
                                                                <!-- The download button redirects to generate_pdf.php passing the appointment ID -->
                                                                <a href="../generate_pdf.php?app_id=<?php echo $row->ID; ?>&appNumber=<?php echo $row->AppointmentNumber; ?>" class="btn btn-success" target="_blank"><i class="fas fa-download"></i> Download PDF</a>
                                                                <?php
                                                                }?>
                                                              </div>
                                                            </div>
                                                          </div>
                                                        </div>
                                                        <?php
                                                        $cnt++;
                                                    }
                                                }
                                                if (!$found) {
                                                    ?>
                                                    <tr>
                                                        <td colspan="9" class="text-danger text-center">Invalid appointment number or security key</td>
                                                    </tr>
                                                    <?php
                                                }
                                            } else {
                                                ?>
                                                <tr>
                                                    <td colspan="9" class="text-danger text-center">Invalid appointment number or security key</td>
                                                </tr>
                                                <?php
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="text-center">
                                    <?php if (!empty($row->Status)) {?>
                                    <!-- Trigger Button -->
                                    <button class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#securityModal">
                                    Change Security Key
                                    </button>
                                    <?php
                                    }?>

                                    <!-- Modal -->
                                    <div class="modal fade" id="securityModal" tabindex="-1" aria-labelledby="securityModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content bg-dark text-light">
                                            <div class="modal-header border-primary">
                                                <h5 class="modal-title text-info" id="securityModalLabel">Change Password</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form id="securityForm" method="post">
                                                <div class="modal-body text-start">
                                                <h6 class="text-success">Patient Information</h6>
                                                <input type="hidden" name="appointmentNumber" value="<?php echo htmlentities($row->AppointmentNumber); ?>" readonly >
                                                <!-- Current Key -->
                                                <div class="mb-3">
                                                    <label for="currentSecurity" class="form-label">Current Security Key</label>
                                                    <input id="currentSecurity" type="password" name="currentSecurity" required class="form-control" placeholder="Current Security Key">
                                                    <div id="currentFeedback" class="feedback"></div>
                                                </div>

                                                <!-- New Key -->
                                                <div class="mb-3">
                                                    <label for="newSecurity" class="form-label">New Security Key</label>
                                                    <input id="newSecurity" type="password" name="newSecurity" required class="form-control" placeholder="New Security Key">
                                                    <div id="newFeedback" class="feedback"></div>
                                                </div>

                                                <!-- Confirm Key -->
                                                <div class="mb-3">
                                                    <label for="confirmSecurity" class="form-label">Confirm New Security Key</label>
                                                    <input id="confirmSecurity" type="password" name="confirmSecurity" required class="form-control" placeholder="Confirm New Security Key">
                                                    <div id="confirmFeedback" class="feedback"></div>
                                                </div>
                                                </div>
                                                <div class="modal-footer no-print">
                                                    <button id="saveBtn" type="submit" name="saveChanges" class="btn btn-primary" disabled><i class="fa fa-save"></i> Save Changes</button>
                                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
                                                        <i class="fas fa-xmark"></i> Close
                                                    </button>
                                                </div>
                                            </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php
                        }
                        ?>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <div id="pageSpinner" class="position-fixed top-0 start-0 w-100 h-100 bg-dark bg-opacity-75 d-flex justify-content-center align-items-center d-none" style="z-index: 1050; display: none;">
        <i class="fas fa-spinner fa-spin fa-3x text-info me-3"></i> 
        <span class="text-info fs-4">Processing...</span>
    </div>

    
    <?php include_once('../includes/footer.php'); ?>
    <!-- JAVASCRIPT FILES -->
    <script src="../js/jquery.min.js"></script>
    <script src="../js/bootstrap.bundle.min.js"></script>
    <script src="../js/owl.carousel.min.js"></script>
    <script src="../js/scrollspy.min.js"></script>
    <script src="../js/custom.js"></script>
    <script>
        // Grab elements
        const currentInput = document.getElementById('currentSecurity');
        const newInput     = document.getElementById('newSecurity');
        const confirmInput = document.getElementById('confirmSecurity');
        const currentFB    = document.getElementById('currentFeedback');
        const newFB        = document.getElementById('newFeedback');
        const confirmFB    = document.getElementById('confirmFeedback');
        const saveBtn      = document.getElementById('saveBtn');
        const form         = document.getElementById('securityForm');
        const pageSpinner  = document.getElementById("pageSpinner");

        // Validation function
        function validate() {
            let validCurrent = false, validNew = false, validMatch = false;

            // Current key: at least 4 chars
            if (currentInput.value.length >= 4) {
                currentFB.textContent = '✅ Looks good.';
                currentFB.className = 'feedback text-success fs-6';
                validCurrent = true;
            } else {
                currentFB.textContent = '❗ Must be at least 4 characters.';
                currentFB.className = 'feedback text-danger fs-6';
            }

            // New key: at least 4 chars
            if (newInput.value.length >= 4) {
                newFB.textContent = '✅ Looks good.';
                newFB.className = 'feedback text-success fs-6';
                validNew = true;
            } else {
                newFB.textContent = '❗ Must be at least 4 characters.';
                newFB.className = 'feedback text-danger fs-6';
            }

            // Match check
            if (validNew) {
                if (newInput.value === confirmInput.value && confirmInput.value.length >= 4) {
                    confirmFB.textContent = '✅ Keys match.';
                    confirmFB.className = 'feedback text-success fs-6';
                    validMatch = true;
                } else {
                    confirmFB.textContent = '❗ Keys do not match.';
                    confirmFB.className = 'feedback text-danger fs-6';
                }
            }

            // Enable submit only if all valid
            saveBtn.disabled = !(validCurrent && validNew && validMatch);
        }

        // Attach listeners
        [currentInput, newInput, confirmInput].forEach(el =>
            el.addEventListener('input', validate)
        );

        // Prevent form submit if invalid
        form.addEventListener('submit', e => {
            if (saveBtn.disabled) {
                e.preventDefault();
            } else {
                // Show spinner on valid submit
                pageSpinner.style.display = "flex";
            }
        });


        // Cancel appointment button
        document.addEventListener('DOMContentLoaded', function () {
            const cancelButtons = document.querySelectorAll('.cancel-btn');

            cancelButtons.forEach(button => {
                button.addEventListener('click', function (e) {
                    e.preventDefault(); // Stop the link from immediately navigating

                    const cancelUrl = this.getAttribute('href');

                    Swal.fire({
                        title: 'Are you sure?',
                        text: "You are about to cancel this appointment.",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Yes, cancel it!',
                        cancelButtonText: 'No, keep it'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = cancelUrl; // Redirect only if confirmed
                        }
                    });
                });
            });
        });
    </script>
</body>
</html>
