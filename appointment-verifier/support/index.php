<?php 
session_start();
error_reporting(0);

// Ensure only admin can access
if (!isset($_SESSION['damsid']) || $_SESSION['role'] != 'appointment_verifier') {
    header('location: /dams/logout.php');
    exit;
} 
    require_once '../../includes/dbconnection.php';
    $connection = $dbh;
    // Get the current URL
    $returnUrl = htmlspecialchars($_SERVER['REQUEST_URI']);
    
    $role = ucwords($_SESSION['role']);
    $title = 'Support Patient';
    $query = "SELECT * FROM tblappointment";
    $query = $connection->prepare($query);  
    $query->execute();
    $result = $query->fetchAll(PDO::FETCH_OBJ);
                                

    // Include header and sidebar
    include '../partials/header.php';
    include '../partials/sidebar.php';
?>

  <div id="main-wrapper">
    <div id="main-content" class="mb-5 mt-5">
      
      <h1 class="text-primary"><?php echo htmlentities($title); ?></h1>
      
      <!-- Displaying The appointments from the database -->        
    
        <div class="mb-5">
            <div class="widget-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover dataTable" id="myTable" style="width:100%">
                        <caption class="text-light bg-dark p-3">Appointment List</caption>
                        <thead>
                            <tr>
                                <th class="text-light bg-dark">#</th>
                                <th class="text-light bg-dark">Appointment Number</th>
                                <th class="text-light bg-dark">Patient Name</th>
                                <th class="text-light bg-dark">Mobile Number</th>
                                <th class="text-light bg-dark">Email</th>
                                <th class="text-light bg-dark">Status</th>
                                <th class="text-light bg-dark">Appointment Date</th>
                                <th class="text-light bg-dark">Application Date</th>
                                <th class="text-light bg-dark">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            
                            <?php

                            $order = 1;
                            $found = false;

                                foreach ($result as $row) {
                                    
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
                                            <td><?php echo htmlentities($order); ?></td>
                                            <td><?php echo htmlentities($row->AppointmentNumber); ?></td>
                                            <td><?php echo htmlentities($row->Name); ?></td>
                                            <td><?php echo htmlentities($row->MobileNumber); ?></td>
                                            <td><?php echo htmlentities($row->Email); ?></td>
                                            <td><?php echo empty($row->Status) ? "Not reviewed yet" : htmlentities($row->Status); ?></td>
                                            <td><?= htmlentities($row->AppointmentDate); ?></td>
                                            <td><?= $row->ApplyDate; ?></td>

                                            <td>
                                                <div>
                                                    <!-- Button to trigger modal with appointment and doctor details -->
                                                    <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#resetSecurityModal<?= htmlspecialchars($row->ID) ?>">
                                                        <i class="fas fa-envelope"></i>
                                                    </button>
                                                    
                                                </div>
                                            </td>
                                        </tr>
                                        <?php
                                        // Prepare the modal content for this appointment
                                        $appointmentTime = new DateTime($row->AppointmentTime);  
                                        $formattedTime = $appointmentTime->format('g:i A');
                                        ?>
                                        <!-- Reset User Modal -->
                                        <div class="modal fade" id="resetSecurityModal<?= htmlspecialchars($row->ID) ?>" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                            <form method="post" class="resetForm" action="send_restore_key_email.php" id="resetForm">
                                                <div class="modal-header bg-warning text-dark">
                                                <h5 class="modal-title">Reset Security for Appointment <?= htmlentities($row->AppointmentNumber) ?></h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                <p>Send security key reset email to <strong><?= htmlentities($row->Email) ?></strong>?</p>
                                                <input type="hidden" name="type" value="appointment">
                                                <input type="hidden" name="appointmentId" value="<?= htmlentities($row->ID) ?>">
                                                <input type="hidden" name="appointmentNumber" value="<?= htmlentities($row->AppointmentNumber) ?>">
                                                <input type="hidden" name="email" value="<?= htmlentities($row->Email) ?>">
                                                <input type="hidden" name="patientName" value="<?= htmlentities($row->Name) ?>">
                                                <input type="hidden" name="returnUrl" value="<?= $returnUrl ?>">
                                                </div>
                                                <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" name="send_restore_key" class="btn btn-warning">Send Email</button>
                                                </div>
                                            </form>
                                            </div>
                                        </div>
                                        </div>
                                        
                                        <?php
                                        $order++;
                                    
                                }
                                if (!$found) {
                                    echo '<tr><td colspan="10" class="text-danger text-center">No data found</td></tr>';
                                }
                            
                            ?>
                        </tbody>
                    </table>
                </div>
                <div class="server-response">
                
                    <?php
                    // Display the registration status alert if set
                    if (isset($_SESSION['server_message'])) {
                        $status = $_SESSION['server_message']['type'];
                        $message = $_SESSION['server_message']['message'];
                        $alertClass = ($status === 'success') ? 'alert-success' : 'alert-danger';
                        echo "<div id='sessionAlert' class='alert $alertClass alert-fixed alert-dismissible fade show' role='alert'>
                        $message
                        <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                        </div>";
                        unset($_SESSION['server_message']);
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
    
    
    

    <?php 
        include '../../admin/partials/footer.php';
    ?>

<script>
    $('#myTable').DataTable({
    // default number of rows per page
    pageLength: 5,

    // [ [values], [labels] ]
    lengthMenu: [
        [ 5, 10, 25, 50, -1 ],    // the actual page‐length values
        [ '5 rows', '10 rows', '25 rows', '50 rows', 'Show all' ] // what the user sees
    ]
    });

    // Show the overlay when the page starts loading
    document.addEventListener("DOMContentLoaded", function () {
    // Get the form element
    const resetForm = document.getElementById("resetForm");

    if (resetForm) {
        // Add event listener to show the overlay only when the form is submitted
        resetForm.addEventListener("submit", function () {
            document.getElementById("pageSpinner").classList.remove("d-none");
            document.getElementById("pageSpinner").classList.add("d-flex");
        });
    }
    });
</script>
