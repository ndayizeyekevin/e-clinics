<?php
if ($role == 'Appointment_verifier') {
  $role = "Appointment Officer";
} 
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?php echo $title; ?></title>
  <link rel="icon" href="/dams/images/logo-svg.png" type="image/x-icon">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap 5 CSS -->
  <link href="/dams/assetss/css/bootstrap.css" rel="stylesheet">
  <!-- DataTables CSS -->
  <link rel="stylesheet" href="/dams/assetss/css/dataTables.bootstrap5.min.css">
  <!-- SweetAlert2 CSS -->
  <link rel="stylesheet" href="/dams/assetss/css/sweetalert2.min.css">
  <!-- FontAwesome CSS (offline copy) -->
  <link rel="stylesheet" href="/dams/assetss/fontawesome/css/all.min.css">
  <link rel="stylesheet" href="/dams/assetss/css/style.css">  
  <!-- Sidbar-active JS -->
  <script src="/dams/assetss/js/sidebar-active.js" defer></script>
  <style>
    .datatable thead th {
      background-color: #000 !important;  /* black background */
      color:            #fff !important;  /* white text */
    }
    /* 1) Button container—no animation here */
    #customizerToggle {
      position: fixed;
      top: 26%;
      left: 95.08vw;
      transform: translate(50%, -50%);
      width: 40px;
      height: 40px;
      background: #ffffff;
      border: 1px solid #ddd;
      border-radius: 2px;
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 1150;
      cursor: pointer;


      /* REMOVE any animation on the button itself! */
      animation: none !important;
    }

    /* 2) Gear icon spins in place */
    #customizerToggle .fa-gear {
      font-size: 14px !important;
      animation: spin 2s linear infinite;
      transform-origin: center center;
    }

    /* 3) Pure rotation keyframes */
    @keyframes spin {
      from { transform: rotate(0deg); }
      to   { transform: rotate(360deg); }
    }

    
  </style>
</head>
<body class="d-flex flex-column min-vh-100">
  <!-- HEADER (NAVBAR) -->
  <header id="header" class="navbar navbar-expand-lg navbar-custom bg-primary fixed-top text-white navbar-dark">
    <div class="container-fluid">
      
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent"
              aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarContent">
        <ul class="navbar-nav me-auto">
          <!-- Fold/Unfold Button -->
          <li class="nav-item d-none d-lg-block">
            <a href="#" id="sidebarFoldBtn" class="nav-link"><i class="fa fa-bars"></i></a>
          </li>
          <li class="nav-item"><span class="nav-link text-inherit"><?php echo $role; ?></span></li>
        </ul>
        <ul class="navbar-nav ms-auto">
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="navbarUserDropdown" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="fa fa-user fa-lg"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarUserDropdown">
              <li><a class="dropdown-item" href="/dams/appointment-verifier/profile"><i class="fa-solid fa-id-card-clip me-2"></i> My Profile</a></li>
              <li><a class="dropdown-item" href="/dams/appointment-verifier/settings"><i class="fa-solid fa-gear me-2"></i> Settings</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-danger" href="/dams/logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </header>