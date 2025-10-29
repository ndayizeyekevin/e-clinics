<?php 
session_start();
error_reporting(0);

// Make sure only an admin is allowed
if (!isset($_SESSION['damsid']) || $_SESSION['role'] != 'admin') {
  header('location: /dams/logout.php');
  exit;
} else {
	require_once '../includes/dbconnection.php';
	$connection = $dbh;
	$role = ucwords($_SESSION['role']);
	$title = 'Dashboard';

	// Fetch user roles count
	try {
		$stmt_users = $connection->prepare("
      SELECT role, COUNT(*) AS count 
      FROM users 
      WHERE role IN ('admin', 'appointment_verifier')
      GROUP BY role
    ");
		$stmt_users->execute();
		$users_by_role = $stmt_users->fetchAll(PDO::FETCH_ASSOC);
	} catch (PDOException $e) {
		error_log("Database Error (Users): " . $e->getMessage());
		$users_by_role = [];
	}

	// Fetch doctor count
	try {
		$stmt_doctors = $connection->prepare("SELECT COUNT(*) AS count FROM tbldoctor");
		$stmt_doctors->execute();
		$doctors_count = $stmt_doctors->fetch(PDO::FETCH_ASSOC)['count'];
    $totalDoctors = $doctors_count;
	} catch (PDOException $e) {
		error_log("Database Error (Doctors): " . $e->getMessage());
		$doctors_count = 0;
	}

	// Fetch users count by status (e.g., Active, Pending, Suspended, etc.)
	try {
		$stmt_status = $connection->prepare("SELECT status, role, COUNT(*) AS count
      FROM users
      GROUP BY status, role;
      ");
		$stmt_status->execute();
		$users_by_status = $stmt_status->fetchAll(PDO::FETCH_ASSOC);
	} catch (PDOException $e) {
		error_log("Database Error (Status): " . $e->getMessage());
		$users_by_status = [];
	}

  // Fetch users count by status (e.g., Active, Pending, Suspended, etc.)
	try {
		$stmt_doctor_status = $connection->prepare("SELECT Specialization, status, COUNT(*) AS count
      FROM tbldoctor, tblspecialization WHERE tbldoctor.SpecializationID = tblspecialization.ID 
      GROUP BY Specialization, status;
      ");
		$stmt_doctor_status->execute();
		$doctor_by_status = $stmt_doctor_status->fetchAll(PDO::FETCH_ASSOC);
	} catch (PDOException $e) {
		error_log("Database Error (Status): " . $e->getMessage());
		$doctor_by_status = [];
	}

	// Include the header (which opens the <html> and <body> tags)
	include 'partials/header.php';
	// Include the sidebar
	include 'partials/sidebar.php';
?>

    <!-- MAIN WRAPPER (Header, Content, Footer) -->
    <div id="main-wrapper">
      
      <!-- MAIN CONTENT -->
      <div id="main-content" class="mb-5 mt-5">
        
        <h1 class="text-primary">Dashboard</h1>

        <!-- User Summary Table by Role -->
        <div class="row mt-4">
          <div class="col-md-10">
            <h3 class="mb-3 text-primary">User Summary by Role</h3>
          <table class="table table-bordered table-hover datatable">
              <thead>
                <tr>
                  <th class="text-primary">Role</th>
                  <th class="text-primary">Count</th>
                </tr>
              </thead>
              <tbody>
                <?php 
                  if (!empty($users_by_role)) {
                    foreach ($users_by_role as $userRole) {
                      $roleName = ucfirst($userRole['role']);
                      $count = $userRole['count'];
                      // Set badge color based on role
                      $badgeColor = 'primary';
                      if ($userRole['role'] === 'appointment_verifier') {
                        $badgeColor = 'warning';
                      }
                      echo '<tr>';
                      echo '<td>' . $roleName . '</td>';
                      // Instead of a badge, you can simply display the number with colored text if you like:
                      echo '<td><span class="badge bg-' . $badgeColor . '">' . $count . '</span></td>';
                      echo '</tr>';
                    }
                  } else {
                    echo '<tr><td colspan="3">No user data available.</td></tr>';
                  }
                ?>
              </tbody>
            </table>

          </div>
        </div>

        <!-- User Summary Table by Status -->
        <div class="row mt-4">
          <div class="col-md-10">
            <h3 class="mb-3 text-primary">User Summary by Status</h3>
            <table class="table table-bordered table-hover datatable">
              <thead>
                <tr>
                  <th class="text-primary">Role</th>
                  <th class="text-primary">Status</th>
                  <th class="text-primary">Count</th>
                </tr>
              </thead>
              <tbody>
                <?php 
                  if (!empty($users_by_status)) {
                    foreach ($users_by_status as $userStatus) {
                      echo '<tr>';
                      echo '<td>' . ucfirst($userStatus['role']) . '</td>';
                      echo '<td>' . ucfirst($userStatus['status']) . '</td>';
                      echo '<td>' . $userStatus['count'] . '</td>';
                      echo '</tr>';
                    }
                  } else {
                    echo '<tr><td colspan="2">No status data available.</td></tr>';
                  }
                ?>
              </tbody>
            </table>
          </div>
        </div>
        <!-- Legend for Users Chart -->
        <div class="row mt-4">
          <div class="col-md-10">
            <h3 class="mb-3 text-primary">Users Chart Legend</h3>
            <table class="table table-bordered table-hover datatable">
              <thead>
                <tr>
                  <th style="width: 50px;" class="text-primary">Color</th>
                  <th class="text-primary">User Type</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td style="background-color: #0d6efd;">&nbsp;</td>
                  <td>Admin</td>
                </tr>
                <tr>
                  <td style="background-color: #ffc107;">&nbsp;</td>
                  <td>Appointment Verifier</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>


        <!-- Chart Containers -->
        <div class="row mt-4">
          <h3 class="text-primary">Users Statistics</h3>
          <div class="col-md-10">
            <canvas id="usersChart"></canvas>
          </div>
        </div>

        <!-- Doctors summary -->
        <div class="row mt-4">
          <div class="col-md-10">
            <h3 class="mb-3 text-success">Doctors Summary</h3>
            <table class="table table-bordered table-hover datatable mt-3 mb-3">
              <thead>
                <tr>
                  <th class="text-success">User Type</th>
                  <th class="text-success">Total</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Doctors</td>
                  <td><span class="badge bg-success"><?php echo $doctors_count; ?></span></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Doctor Table by Status and Specialization -->
        <div class="row mt-4">
          <div class="col-md-10">
            <h3 class="mb-3 text-success">Doctors Summary by Status</h3>
            <table class="table table-bordered table-hover datatable">
              <thead>
                <tr>
                  <th class="text-success">Specialization</th>
                  <th class="text-success">Status</th>
                  <th class="text-success">Count</th>
                </tr>
              </thead>
              <tbody>
                <?php
                  if (!empty($doctor_by_status)) {
                    foreach ($doctor_by_status as $doctorStatus) {
                      echo '<tr>';
                      echo '<td>' . ucfirst($doctorStatus['Specialization']) . '</td>';
                      echo '<td>' . ucfirst($doctorStatus['status']) . '</td>';
                      echo '<td>' . $doctorStatus['count'] . '</td>';
                      echo '</tr>';
                     
                      
                    }
                  } else {
                    echo '<tr><td colspan="2">No status data available.</td></tr>';
                  }
                ?>
              </tbody>
              <tfoot>
                <th colspan="2" class="text-white bg-dark">Total Doctors</th>
                <th class="text-white bg-dark"><?= htmlspecialchars($totalDoctors); ?></th>
              </tfoot>
            </table>
          </div>
        </div>


        <!-- Legend for Users Chart
        <div class="row mt-4">
          <div class="col-md-10">
            <h3 class="mb-3 text-success">Doctor Chart Legend</h3>
            <table class="table table-bordered table-hover datatable">
              <thead>
                <tr>
                  <th style="width: 50px;" class="text-success">Color</th>
                  <th class="text-success">User Type</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td style="background-color: #28a745;">&nbsp;</td>
                  <td>Doctor</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div> -->
        
        <!-- Doctors summary -->
        <div class="row mt-4">
          <div class="col-md-12">
            <h3 class="mb-3 text-success">Doctors Statistics</h3>
            
            <canvas id="doctorChart"></canvas>
          </div>
        </div>
        

      </div>

      <!-- Pass PHP data to JavaScript -->
      <script>
        const usersByRole = <?php echo json_encode($users_by_role); ?>;
        const doctorsCount = <?php echo $doctors_count; ?>;
        const rawData = <?php echo json_encode($doctor_by_status); ?>;
      </script>

      <!-- Footer -->
      <?php include 'partials/footer.php'; ?>

      <!-- Chart.js and DataTables Scripts, plus Custom JS -->
      <script>
        // Extract counts for each role
        const adminData = usersByRole.find(item => item.role === 'admin');
        const verifierData = usersByRole.find(item => item.role === 'appointment_verifier');

        const adminCount = adminData ? adminData.count : 0;
        const verifierCount = verifierData ? verifierData.count : 0;

        // Create a chart with separate datasets
        const ctxUsers = document.getElementById('usersChart').getContext('2d');
        new Chart(ctxUsers, {
          type: 'bar',
          data: {
            // Use an array of labels for the x-axis (can be a single grouped category or more if needed)
            labels: ['Users'],
            datasets: [
              {
                label: 'Admin',
                data: [adminCount],
                backgroundColor: '#0d6efd'
              },
              {
                label: 'Appointment Verifier',
                data: [verifierCount],
                backgroundColor: '#ffc107'
              }
            ]
          },
          options: {
            responsive: true,
            scales: {
              y: {
                beginAtZero: true
              }
            }
          }
        });


        // Get unique specializations and statuses
        const specializations = [...new Set(rawData.map(item => item.Specialization))];
        const statuses = [...new Set(rawData.map(item => item.status))];

        // Organize data for Chart.js
        const datasets = statuses.map(status => {
            return {
                label: status,
                data: specializations.map(spec => {
                    const match = rawData.find(item => item.Specialization === spec && item.status === status);
                    return match ? parseInt(match.count) : 0;
                }),
                backgroundColor: '#' + Math.floor(Math.random()*16777215).toString(16)
            };
        });

        // Render chart
        const ctx = document.getElementById('doctorChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: specializations,
                datasets: datasets
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Number of Doctors'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Specialization'
                        }
                    }
                }
            }
        });

        // Initialize the DataTable for the sample table
        $(document).ready(function () {
            $('#sampleTable').DataTable({
              pagingType: 'simple_numbers',
              pageLength: 5,
              lengthChange: false,
              searching: true,
              ordering: true
            });
        });

        $(document).ready(function(){
          $('.datatable').DataTable({
            "pageLength": 5,
            lengthChange: true,
            "lengthMenu": [       // Sets the dropdown options
              [5, 10, 25, 50, 100, 150, 200],    // Values for the dataTables to use
              [5, 10, 25, 50, 100, 150, 200]     // Display text for those values
            ],
            "ordering": true,   // Enables column ordering
            "paging": true,     // Enables pagination
            "searching": true   // Enables the search/filter box
          });
        });

      </script>
  
    </div>
  </body>
</html>
    
<?php
}
?>
