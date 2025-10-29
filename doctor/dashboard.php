<?php
session_start();
if(!isset($_SESSION['damsid'])) {
    header('location:logout.php');
    exit;
}
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['damsid']==0) || $_SESSION["role"] != 'doctor') {
  header('location:logout.php');
} else {

  // Fetch appointment statistics for the logged-in doctor
  $docid = $_SESSION['damsid'];

  // Total New (Pending) Appointments
  $sql = "SELECT * FROM tblappointment WHERE Status = 'Pending' AND Doctor = :docid";
  $query = $dbh->prepare($sql);
  $query->bindParam(':docid', $docid, PDO::PARAM_STR);
  $query->execute();
  $totnewapt = $query->rowCount();

  // Total Approved Appointments
  $sql = "SELECT * FROM tblappointment WHERE Status = 'Approved' AND Doctor = :docid";
  $query = $dbh->prepare($sql);
  $query->bindParam(':docid', $docid, PDO::PARAM_STR);
  $query->execute();
  $totappapt = $query->rowCount();

  // Total Canceled Appointments
  $sql = "SELECT * FROM tblappointment WHERE Status = 'Canceled' AND Doctor = :docid";
  $query = $dbh->prepare($sql);
  $query->bindParam(':docid', $docid, PDO::PARAM_STR);
  $query->execute();
  $totncanapt = $query->rowCount();

  // Total Appointments (All)
  $sql = "SELECT * FROM tblappointment WHERE Doctor = :docid";
  $query = $dbh->prepare($sql);
  $query->bindParam(':docid', $docid, PDO::PARAM_STR);
  $query->execute();
  $totapt = $query->rowCount();

  // Query to get appointment counts grouped by month for the logged-in doctor.
  // Only months with appointments will be returned.
  $sql = "SELECT DATE_FORMAT(AppointmentDate, '%M') AS month, COUNT(*) AS total 
          FROM tblappointment 
          WHERE Doctor = :docid 
          GROUP BY MONTH(AppointmentDate) 
          HAVING total > 0 
          ORDER BY MONTH(AppointmentDate)";
  $query = $dbh->prepare($sql);
  $query->bindParam(':docid', $docid, PDO::PARAM_STR);
  $query->execute();
  $histResults = $query->fetchAll(PDO::FETCH_OBJ);

  // Build arrays for chart labels and data
  $histLabels = [];
  $histData = [];
  foreach ($histResults as $result) {
      $histLabels[] = $result->month;
      $histData[] = $result->total;
  }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Dashboard</title>
  <link rel="icon" href="../images/icon.svg" type="image/x-icon">
  <link rel="stylesheet" href="libs/bower/font-awesome/css/font-awesome.min.css">
  <link rel="stylesheet" href="libs/bower/material-design-iconic-font/dist/css/material-design-iconic-font.css">
  <!-- build:css assets/css/app.min.css -->
  <link rel="stylesheet" href="libs/bower/animate.css/animate.min.css">
  <link rel="stylesheet" href="libs/bower/fullcalendar/dist/fullcalendar.min.css">
  <link rel="stylesheet" href="libs/bower/perfect-scrollbar/css/perfect-scrollbar.css">
  <link rel="stylesheet" href="assets/css/bootstrap.css">
  <link rel="stylesheet" href="assets/css/core.css">
  <link rel="stylesheet" href="assets/css/app.css">
  <!-- endbuild -->
  <!-- <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Raleway:400,500,600,700,800,900,300"> -->
  <script src="libs/bower/breakpoints.js/dist/breakpoints.min.js"></script>
  <script>
    Breakpoints();
  </script>
  <!-- Chart.js -->
  <script src="/dams/assetss/js/chart.umd.min.js"></script>
  <style>
    /* Additional styles to separate charts */
    .chart-panel {
      margin-top: 30px;
    }
    /* Fix the size of the pie chart if needed */
    #appointmentPieChart {
      width: 600px !important;
      height: 600px !important;
    }
    /* Full width for histogram */
    #appointmentHistogram {
      width: 100% !important;
      height: 60vh !important;
    }
  </style>
</head>
  
<body class="menubar-left menubar-unfold menubar-light theme-primary">
  <!--============= start main area -->
  <?php include_once('includes/header.php');?>
  <?php include_once('includes/sidebar.php');?>

  <!-- APP MAIN ==========-->
  <main id="app-main" class="app-main">
    <div class="wrap">
      <section class="app-content">
        <!-- Dashboard Widgets -->
        <div class="row">
          <div class="col-md-6 col-sm-6">
            <div class="widget stats-widget">
              <div class="widget-body clearfix">
                <div class="pull-left">
                  <h3 class="widget-title text-warning">
                    <span class="counter" data-plugin="counterUp"><?php echo htmlentities($totnewapt);?></span>
                  </h3>
                  <small class="text-color">Total New Appointment</small>
                </div>
                <span class="pull-right big-icon watermark"><i class="fa fa-paperclip"></i></span>
              </div>
              <footer class="widget-footer bg-warning">
                <a href="new-appointment.php"><small> View Detail</small></a>
                <span class="small-chart pull-right" data-plugin="sparkline" data-options="[4,3,5,2,1], { type: 'bar', barColor: '#ffffff', barWidth: 5, barSpacing: 2 }"></span>
              </footer>
            </div><!-- .widget -->
          </div>

          <div class="col-md-6 col-sm-6">
            <div class="widget stats-widget">
              <div class="widget-body clearfix">
                <div class="pull-left">
                  <h3 class="widget-title text-success">
                    <span class="counter" data-plugin="counterUp"><?php echo htmlentities($totappapt);?></span>
                  </h3>
                  <small class="text-color">Total Approved</small>
                </div>
                <span class="pull-right big-icon watermark"><i class="fa fa-ban"></i></span>
              </div>
              <footer class="widget-footer bg-success">
                <a href="approved-appointment.php"><small> View Detail</small></a>
                <span class="small-chart pull-right" data-plugin="sparkline" data-options="[1,2,3,5,4], { type: 'bar', barColor: '#ffffff', barWidth: 5, barSpacing: 2 }"></span>
              </footer>
            </div><!-- .widget -->
          </div>

          <div class="col-md-6 col-sm-6">
            <div class="widget stats-widget">
              <div class="widget-body clearfix">
                <div class="pull-left">
                  <h3 class="widget-title text-danger">
                    <span class="counter" data-plugin="counterUp"><?php echo htmlentities($totncanapt);?></span>
                  </h3>
                  <small class="text-color">Canceled Appointment</small>
                </div>
                <span class="pull-right big-icon watermark"><i class="fa fa-unlock-alt"></i></span>
              </div>
              <footer class="widget-footer bg-danger">
                <a href="cancelled-appointment.php"><small> View Detail</small></a>
                <span class="small-chart pull-right" data-plugin="sparkline" data-options="[2,4,3,4,3], { type: 'bar', barColor: '#ffffff', barWidth: 5, barSpacing: 2 }"></span>
              </footer>
            </div><!-- .widget -->
          </div>

          <div class="col-md-6 col-sm-6">
            <div class="widget stats-widget">
              <div class="widget-body clearfix">
                <div class="pull-left">
                  <h3 class="widget-title text-primary">
                    <span class="counter" data-plugin="counterUp"><?php echo htmlentities($totapt);?></span>
                  </h3>
                  <small class="text-color">Total Appointment</small>
                </div>
                <span class="pull-right big-icon watermark"><i class="fa fa-file-text-o"></i></span>
              </div>
              <footer class="widget-footer bg-primary">
                <a href="all-appointment.php"><small> View Detail</small></a>
                <span class="small-chart pull-right" data-plugin="sparkline" data-options="[5,4,3,5,2], { type: 'bar', barColor: '#ffffff', barWidth: 5, barSpacing: 2 }"></span>
              </footer>
            </div><!-- .widget -->
          </div>
        </div><!-- .row -->

        <!-- Chart Section: Pie Chart for Appointment Distribution -->
        <div class="row chart-panel">
          <div class="col-md-12">
            <div class="panel panel-default">
              <div class="panel-heading">
                <h3 class="panel-title">Appointment Distribution (Pie Chart)</h3>
              </div>
              <div class="panel-body text-center">
                <canvas id="appointmentPieChart" height="150"></canvas>
              </div>
            </div>
          </div>
        </div><!-- .row -->

        <!-- Chart Section: Histogram for Monthly Appointments -->
        <div class="row chart-panel">
          <div class="col-md-12">
            <div class="panel panel-default">
              <div class="panel-heading">
                <h3 class="panel-title">Monthly Appointment Histogram</h3>
              </div>
              <div class="panel-body">
                <canvas id="appointmentHistogram"></canvas>
              </div>
            </div>
          </div>
        </div><!-- .row -->

      </section><!-- #dash-content -->
    </div><!-- .wrap -->

    <!-- APP FOOTER -->
    <?php include_once('includes/footer.php');?>
    <!-- /#app-footer -->
  </main>
  <!--========== END app main -->

  <?php include_once('includes/customizer.php');?>

  <!-- build:js assets/js/core.min.js -->
  <script src="libs/bower/jquery/dist/jquery.js"></script>
  <script src="libs/bower/jquery-ui/jquery-ui.min.js"></script>
  <script src="libs/bower/jQuery-Storage-API/jquery.storageapi.min.js"></script>
  <script src="libs/bower/bootstrap-sass/assets/javascripts/bootstrap.js"></script>
  <script src="libs/bower/jquery-slimscroll/jquery.slimscroll.js"></script>
  <script src="libs/bower/perfect-scrollbar/js/perfect-scrollbar.jquery.js"></script>
  <script src="libs/bower/PACE/pace.min.js"></script>
  <!-- endbuild -->

  <!-- build:js assets/js/app.min.js -->
  <script src="assets/js/library.js"></script>
  <script src="assets/js/plugins.js"></script>
  <script src="assets/js/app.js"></script>
  <!-- endbuild -->
  <script src="libs/bower/moment/moment.js"></script>
  <script src="libs/bower/fullcalendar/dist/fullcalendar.min.js"></script>
  <script src="assets/js/fullcalendar.js"></script>

  <!-- Chart.js code to render the charts -->
  <script>
    // Pie Chart Configuration
    var pieData = {
      labels: ['Pending', 'Approved', 'Canceled'],
      datasets: [{
        label: 'Appointments',
        data: [<?php echo $totnewapt; ?>, <?php echo $totappapt; ?>, <?php echo $totncanapt; ?>],
        backgroundColor: [
          'rgba(255, 193, 7, 0.7)',   // Pending (warning)
          'rgba(40, 167, 69, 0.7)',    // Approved (success)
          'rgba(220, 53, 69, 0.7)'     // Canceled (danger)
        ],
        borderColor: [
          'rgba(255, 193, 7, 1)',
          'rgba(40, 167, 69, 1)',
          'rgba(220, 53, 69, 1)'
        ],
        borderWidth: 1
      }]
    };

    var pieConfig = {
      type: 'pie',
      data: pieData,
      options: {
        responsive: true,
        plugins: {
          legend: { position: 'top' },
          title: { display: true, text: 'Appointment Distribution' }
        }
      }
    };

    // Histogram (Bar Chart) Configuration
    var histLabels = <?php echo json_encode($histLabels); ?>;
    var histData = <?php echo json_encode($histData); ?>;
    var histConfig = {
      type: 'bar',
      data: {
        labels: histLabels,
        datasets: [{
          label: 'Appointments',
          data: histData,
          backgroundColor: 'rgba(54, 162, 235, 0.7)',
          borderColor: 'rgba(54, 162, 235, 1)',
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
          y: { beginAtZero: true }
        },
        plugins: {
          legend: { position: 'top' },
          title: { display: true, text: 'Monthly Appointment Histogram' }
        }
      }
    };

    window.onload = function() {
      // Render the pie chart
      var pieCtx = document.getElementById('appointmentPieChart').getContext('2d');
      new Chart(pieCtx, pieConfig);

      // Render the histogram chart
      var histCtx = document.getElementById('appointmentHistogram').getContext('2d');
      new Chart(histCtx, histConfig);
    };
  </script>
</body>
</html>
<?php } ?>
