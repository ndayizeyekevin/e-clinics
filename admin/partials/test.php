<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>E-Clinics</title>

  <!-- Bootstrap CSS -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
    rel="stylesheet"
  />

  <!-- Font Awesome -->
  <link
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
    rel="stylesheet"
  />

  <style>
    /* ===== About Us & Process Spacing ===== */
    main { padding-top: 2rem; }
    .section-title { margin-bottom: 1rem; }
    .mx-3 { margin-left: 1rem !important; margin-right: 1rem !important; }

    /* ===== Customizer PANEL ===== */
    #app-customizer {
      position: fixed;
      top: 45%;
      right: -280px;           /* hide all but 40px */
      transform: translateY(-50%);
      width: 320px;
      background: #fff;
      border: 1px solid #dee2e6;
      border-radius: 8px 0 0 8px;
      z-index: 1200;
      transition: right 0.3s ease;
      overflow: hidden;
    }
    #app-customizer.open {
      right: 0;               /* fully into view */
    }

    /* ===== Gear TAB ===== */
    #customizerToggle {
      position: absolute;
      top: 0;
      left: -40px;            /* sit outside the panel by its own width */
      width: 40px;
      height: 40px;
      background: #fff;
      border: 1px solid #dee2e6;
      border-top-left-radius: 8px;
      border-bottom-left-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      z-index: 1201;
    }
    #customizerToggle .fa-gear {
      font-size: 18px;
      animation: spin 2s linear infinite;
      transform-origin: center;
    }
    @keyframes spin {
      from { transform: rotate(0deg); }
      to   { transform: rotate(360deg); }
    }

    /* keep your existing color-radio styling */
    .color-radio label {
      display: block;
      margin-bottom: 8px;
      cursor: pointer;
    }
  </style>
</head>
<body>

  <!-- Main Content -->
  <main class="container" id="mission">
    <!-- About Us -->
    <div class="row">
      <div class="col-12 mx-3">
        <h2 class="section-title text-start">About Us</h2>
      </div>
    </div>
    <div class="row my-5">
      <div class="col-12 mb-4 mx-3">
        <h3>Our Mission</h3>
        <p>
          At E-clinics, our mission declares why we exist: to bring real, accessible healthcare
          to you by cutting through the clutter. We’re committed to delivering exceptional service,
          personalized care, and a user-friendly experience that exceeds expectations.
        </p>
      </div>
      <div class="col-12 mb-4 mx-3">
        <h3>What We Offer Today</h3>
        <p>
          A streamlined appointment scheduler that makes booking a doctor’s visit fast and simple.
          Search by specialty or location, pick your slot, and confirm your visit in under a minute.
        </p>
      </div>
      <div class="col-12 mb-4 mx-3">
        <h3>What’s Coming Next</h3>
        <ul>
          <li>High-quality video consultations</li>
          <li>Secure messaging for confidential medical chats</li>
          <li>Seamless sharing of images and test results</li>
        </ul>
      </div>
      <div class="col-12 mb-4 mx-3">
        <h3>Who We Serve</h3>
        <p>
          We focus on connecting underserved communities with top-tier specialists, making sure
          even remote areas can access the care they deserve.
        </p>
      </div>
      <div class="col-12 mx-3">
        <h3>Our Promise</h3>
        <p>
          With E-clinics, you’re not just scheduling an appointment; you’re stepping into a future
          of empowered, accessible healthcare. We keep improving our platform to meet the demands
          of today’s fast-paced world and protect your privacy every step of the way.
        </p>
      </div>
    </div>

    <!-- Appointment Scheduling Process -->
    <div class="row">
      <div class="col-12 mx-3">
        <h3 class="text-primary mb-4">Appointment Scheduling Process</h3>
        <div class="accordion" id="howItWorksAccordion">
          <!-- Steps 1–7 here, identical to previous full snippet -->
          <!-- ... -->
        </div>
      </div>
    </div>
  </main>

  <!-- Customizer PANEL with Gear TAB attached -->
  <div id="app-customizer">
    <button id="customizerToggle">
      <i class="fa fa-gear text-danger"></i>
    </button>

    <!-- Your tabbed content -->
    <ul class="nav nav-tabs" id="customizerTabs" role="tablist">
      <!-- … -->
    </ul>
    <div class="tab-content border border-top-0 p-3">
      <!-- Menubar & Header panes… -->
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const panel = document.getElementById('app-customizer');
    const btn   = document.getElementById('customizerToggle');
    btn.addEventListener('click', () => panel.classList.toggle('open'));
  </script>
</body>
</html>
