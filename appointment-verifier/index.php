<?php 
session_start();
error_reporting(0);

// Make sure only an admin is allowed
if (!isset($_SESSION['damsAppoint']) || $_SESSION['role'] != 'appointment_verifier') {
  header('location: /dams/logout.php');
  exit;
}

	require_once '../includes/dbconnection.php';
	$connection = $dbh;
  $role = ucwords($_SESSION['role']);
  $title = 'Dashboard';
  $_SESSION['damsid'] = $_SESSION['damsAppoint'];
  try {

    $doctors = $connection->prepare("SELECT Title, FullName, tblspecialization.Specialization AS DoctorSpecialization, COUNT(Doctor) AS number FROM tblappointment INNER JOIN tbldoctor ON tblappointment.Doctor = tbldoctor.ID JOIN tblspecialization ON tblappointment.Specialization = tblspecialization.ID GROUP BY Doctor");
    $doctors->execute();
    $doctorData = $doctors->fetchAll(PDO::FETCH_ASSOC);
    
  } catch (Exception $e) {
    error_log("Fetching doctor statistics failed: " . $ex->getMessage());
  }

  // Include the header (which opens the <html> and <body> tags)
  include './partials/header.php';

  // Include the sidebar
  include './partials/sidebar.php';
  ?>

    <!-- MAIN WRAPPER (Header, Content, Footer) -->
    <div id="main-wrapper">
      
      <!-- MAIN CONTENT -->
      <div id="main-content" class="mb-5 mt-5">
      <h1 class="text-primary mb-3">Appointments Statistics</h1>
        <div class="table-responsive mb-5">
          <table class="table table-bordered table-hover datatable" id="myTable">
            <caption class="bg-dark text-light px-3">Appointments Statistics</caption>
            <thead>
              <th>#</th>
              <th>Doctor Name</th>
              <th>Doctor Specialization</th>
              <th>Number of Appointment</th>
            </thead>
            <tbody>
            <?php
            // echo json_encode($doctorData);
            $count = 1;
            foreach ($doctorData as $row) {
              ?>
              <tr>

                <td><?= $count; ?></td> 
                <td><?= $row['Title'] . ' ' . $row['FullName']; ?></td>
                <td><?= $row['DoctorSpecialization']; ?></td>
                <td><?= $row['number']; ?></td>
              </tr>
             
            <?php
            $count ++;
            }
            ?>
            </tbody>

          </table>
        </div>

        <h2 class="text-primary">Status of Appointments</h2>
        <canvas id="statusChart" width="300" height="150"></canvas>
      </div>

        
        <!-- Footer -->
        <?php 
          include '../admin/partials/footer.php'; 
        ?>
        
      <script>
        $('#myTable').DataTable({

          pageLength: 5,

          // [ [values], [labels] ]
          lengthMenu: [
              [ 5, 10, 25, 50, 100, -1 ],    
              [ '5 rows', '10 rows', '25 rows', '50 rows', '100 rows', 'Show all' ] 
          ]
        });

        fetch('data.php')
          .then(response => response.json())
          .then(data => {
            const labels = data.map(item => item.status);
            const counts = data.map(item => item.count);

            const ctx = document.getElementById('statusChart').getContext('2d');
            const statusChart = new Chart(ctx, {
              type: 'bar',
              data: {
                labels: labels,
                datasets: [{
                  label: 'Number of Appointments',
                  data: counts,
                  backgroundColor: [
                    'rgba(236,185,55,0.6)',
                    'rgba(5,203,111,0.6)',
                    'rgba(255,22,0,0.6)',
                    'rgba(75,192,192,0.6)'
                  ],
                  borderColor: [
                    'rgba(236,185,55,1)',
                    'rgba(5,203,111,1)',
                    'rgba(255,22,0,1)',
                    'rgba(75,192,192,1)'
                  ],
                  borderWidth: 1,
                  _origBackground: [],
                  _hiddenMap: {}
                }]
              },
              options: {
                responsive: true,
                scales: {
                  x: {
                    title: {
                      display: true,
                      text: 'Status'       // ← X-axis label
                    }
                  },
                  y: {
                    beginAtZero: true,
                    title: {
                      display: true,
                      text: 'Number of Appointments'  // ← Y-axis label
                    }
                  }
                },
                plugins: {
                  legend: {
                    display: true,
                    position: 'top',
                    labels: {
                      generateLabels: (chart) => {
                        const ds = chart.data.datasets[0];
                        if (!ds._origBackground.length) {
                          ds._origBackground = ds.backgroundColor.slice();
                        }
                        return chart.data.labels.map((label, i) => ({
                          text:  label,
                          fillStyle: ds._origBackground[i],
                          hidden:    !!ds._hiddenMap[i],
                          index:     i
                        }));
                      }
                    },
                    onClick: (e, legendItem, legend) => {
                      const chart = legend.chart;
                      const ds    = chart.data.datasets[0];
                      const i     = legendItem.index;

                      if (ds._hiddenMap[i]) {
                        delete ds._hiddenMap[i];
                        ds.backgroundColor[i] = ds._origBackground[i];
                      } else {
                        ds._hiddenMap[i] = true;
                        ds.backgroundColor[i] = 'rgba(0,0,0,0)';
                      }
                      chart.update();
                    }
                  }
                }
              }
            });
          })
          .catch(error => console.error('Error fetching data:', error));

      </script>
    
