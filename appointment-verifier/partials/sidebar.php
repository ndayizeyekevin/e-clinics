<?php
  $eid = $_SESSION['damsid'];
  $sql = "SELECT * FROM users WHERE userId = :eid";
  $query = $dbh -> prepare($sql);
  $query->bindParam(':eid', $eid, PDO::PARAM_STR);
  $query->execute();
  $results = $query->fetchAll(PDO::FETCH_OBJ);

  foreach($results as $row) {    
    $email = $row->email;   
    $firstName = $row->firstName;  
    $lastName = $row->lastName; 
    $role = ucwords($row->role);
    if ($role == 'Appointment_verifier') {
      $role = "Appointment Officer";
    } 
  }   
?>
  <!-- SIDEBAR -->
  <div id="sidebar" class="bg-dark text-light">
    <!-- Mobile Close Button -->
    <button class="btn btn-outline-secondary d-lg-none w-100 mb-3" id="sidebarToggleBtn">
      <i class="fa fa-times"></i> Close
    </button>
    <h1 class="mt-4">
      <a class="navbar-brand text-center mx-3 px-4 nav-text" href="/dams/appointment-verifier">
        <img src="/dams/images/logo-svg.png" style="width: 45px; height: 45px;" alt=""> DAMS
      </a>
    </h1>
    
    <!-- Sidebar User Info (Unfolded) -->
    <div  id="sidebar-unfolded" class="text-center mb-4 sidebar-unfolded profile">
      
      <a href="javascript:void(0)">
        <img class="img-responsive" src="/dams/images/user.png" alt="User Avatar">
      </a>
      <h6 class="mt-2 nav-text text-info"><?php echo $firstName. ' '. $lastName; ?></h6>
      <a class="dropdown-toggle text-inherit profile sidebar-user-profile" href="#" id="navbarUserDropdown2" data-bs-toggle="dropdown" aria-expanded="false"> <small><?php echo $email; ?></small>
      </a>
      <ul class="dropdown-menu dropdown-menu-end profile" aria-labelledby="navbarUserDropdown2">
        <li><a class="dropdown-item" href="/dams/appointment-verifier"><i class="fa-solid fa-home me-2"></i> Home</a></li>
        <li><a class="dropdown-item" href="/dams/appointment-verifier/profile"><i class="fa-solid fa-id-card me-2"></i> My Profile</a></li>
        <li><a class="dropdown-item" href="/dams/appointment-verifier/settings"><i class="fa-solid fa-gear me-2"></i> Settings</a></li>
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item text-danger" href="/dams/logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</a></li>
      </ul>
      <h6 class="mt-2 nav-text custom-account-type">
        <span class="badge bg-info fs-6 px-3 py-1"><?php echo $role; ?></span>
      </h6>
      
    </div>
    <!-- Compact view for folded state -->
    <div class="text-center sidebar-compact">
      <a class="navbar-brand text-center" href="/dams/appointment-verifier">
        <img src="/dams/images/logo-svg.png" style="width: 45px; height: 45px;" alt="E-Clinics Logo">
      </a>
      <!-- <i class="fa fa-user"></i> -->
    </div>
    <!-- Sidebar Navigation Items -->
    <!-- Home (no submenu) -->
    <div class="menu-item">
      <a href="/dams/appointment-verifier" class="sidebar-link main-link">
        <i class="fa fa-home fa-lg me-2"></i>
        <span class="nav-text">Dashboard</span>
      </a>
      <!-- Hover popout for folded state -->
      <div class="hover-menu text-white text-uppercase">
        <a href="/dams/appointment-verifier" class="sidebar-link text-uppercase single-link">
          <i class="fa fa-home fa-lg me-2"></i>
          <span>Home</span>
        </a>
      </div>
    </div>
    
    <!-- Users (with submenu) -->
    <div class="menu-item">
      <a href="#" class="sidebar-link main-link">
        <i class="fa fa-calendar-check fa-lg me-3"></i>
        <span class="nav-text">Appointment</span>
        <i class="fa fa-chevron-right float-end fa-lg toggle-icon mt-3"></i>
      </a>
      <!-- Inline submenu -->
      <div class="inline-submenu">
        <a href="/dams/appointment-verifier/appointment" class="sidebar-link">Check Appointment</a>
        <a href="/dams/appointment-verifier/appointment/create" class="sidebar-link">Create Appointment</a>
      </div>
      <!-- Hover popout -->
      <div class="hover-menu text-white">
        <a href="#" class="sidebar-link text-uppercase text-primary disabled no-hover" tabindex="-1" aria-disabled="true">
          <i class="fa fa-calendar-check fa-lg me-2"></i>
          <span>Appointment</span>
        </a>
        <div class="hover-submenu">
          <a href="/dams/appointment-verifier/appointment" class="sidebar-link ms-3">Check Appointment</a>
          <a href="/dams/appointment-verifier/appointment/create" class="sidebar-link ms-3">Create Appointment</a>
        </div>
      </div>
    </div>
    
    <!-- Deleted Users & Doctors -->
    <div class="menu-item">
      <a href="/dams/appointment-verifier/report" class="sidebar-link main-link">
        <i class="fa fa-clipboard-list fa-lg me-3"></i>
        <span class="nav-text">Reports</span>
      </a>
      <!-- Hover popout for folded state (optional) -->
      <div class="hover-menu text-white">
        <a href="/dams/appointment-verifier/report" class="sidebar-link text-uppercase single-link">
          <i class="fa fa-clipboard-list fa-lg me-2"></i>
          <span>Reports</span>
        </a>
      </div>
    </div>

    
    <!-- Report (no submenu) -->
    <div class="menu-item">
      <a href="/dams/appointment-verifier/support" class="sidebar-link main-link">
        <i class="fa fa-user-cog fa-lg  me-2"></i>
        <span class="nav-text">Support Patient</span>
      </a>
     
      <!-- Hover popout -->
      <div class="hover-menu text-white">
        <a href="/dams/appointment-verifier/support" class="sidebar-link text-uppercase single-link">
          <i class="fa fa-user-cog fa-lg me-2"></i>
          <span>Support Patient</span>
        </a>
        
      </div>
      
    </div>
  </div>