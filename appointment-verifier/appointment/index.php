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
    $role = ucwords($_SESSION['role']);
    $title = 'Check Appointment';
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
      
      <!-- Form to change password -->
      
        
        <div class="server-response">
                
            <?php
              // Display the registration status alert if set
              if (isset($_SESSION['registration_status'])) {
                $status = $_SESSION['registration_status']['type'];
                $message = $_SESSION['registration_status']['message'];
                $alertClass = ($status === 'success') ? 'alert-success' : 'alert-danger';
                echo "<div id='sessionAlert' class='alert $alertClass alert-fixed alert-dismissible fade show' role='alert'>
                $message
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                </div>";
                unset($_SESSION['registration_status']);
              }
            ?>
        </div>
    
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
                                        $sqlDoctor = "SELECT CONCAT(d.Title, ' ', d.FullName) AS Doctor, d.MobileNumber, d.Email, s.Specialization 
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
                                            <td><?php echo empty($row->AppointmentDate) ? "Not Confirmed yet" : htmlentities($row->AppointmentDate); ?></td>
                                            <td><?= $row->ApplyDate; ?></td>

                                            <td>
                                                <div>
                                                    <!-- Button to trigger modal with appointment and doctor details -->
                                                    <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#detailsModal<?php echo $row->ID; ?>">
                                                        View Details
                                                    </button>
                                                    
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
                                                    <h6 class="text-info">Patient Information</h6>
                                                    <p><strong>Patient Name:</strong> <?php echo htmlentities($row->Name); ?></p>
                                                    <p><strong>Mobile Number: </strong><?php echo htmlentities($row->MobileNumber); ?></p>
                                                    <p><strong>Email:</strong> <?php echo htmlentities($row->Email); ?></p>
                                                    <p><strong>Status:</strong> <?php echo empty($row->Status) ? "Not updated yet" : htmlentities($row->Status); ?></p>
                                                    <p><strong>Appointment Date:</strong> <?php echo empty($row->AppointmentDate) ? "Not Yet Set" : htmlentities($row->AppointmentDate); ?></p>
                                                    <p><strong>Appointment Time:</strong> <?php echo empty($row->AppointmentTime) ? "Not Yet Set" : htmlentities($formattedTime); ?></p>
                                                    <p><strong>Remark:</strong> <?php echo empty($row->Remark) ? "No remark yet" : htmlentities($row->Remark); ?></p>
                                                    <hr class="border-bottom border-dark">
                                                    <!-- Doctor Information --> 
                                                    <h6 class="text-info">Doctor Information</h6>
                                                    <?php if ($doctorInfo): ?>
                                                        <p><strong>Full Name:</strong> <?php echo htmlentities($doctorInfo->Doctor); ?></p>
                                                        <p><strong>Email:</strong> <?php echo htmlentities($doctorInfo->Email); ?></p>
                                                        <p><strong>Specialization:</strong> <?php echo htmlentities($doctorInfo->Specialization); ?></p>
                                                    <?php else: ?>
                                                        <p>Doctor information is not available.</p>
                                                    <?php endif; ?>
                                                    </div>
                                                    <div class="modal-footer no-print">
                                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                                    <?php if (strtolower(trim($row->Status)) === 'approved'): ?>
                                                        <a class="btn btn-primary" href="../../appointment.php?app_id=<?php echo $row->ID; ?>&appNumber=<?php echo $row->AppointmentNumber; ?>"  target="_blank">Print</a>
                                                        <a href="../../generate_pdf.php?app_id=<?php echo $row->ID; ?>&appNumber=<?php echo $row->AppointmentNumber; ?>" class="btn btn-success" target="_blank">Download PDF</a>
                                                    <?php endif; ?>
                                                    
                                                    </div>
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
</script>
