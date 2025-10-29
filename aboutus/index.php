<?php
session_start();
include('../doctor/includes/dbconnection.php'); // adjust path as needed
?>
<!doctype html>
<html lang="en">
<head>
    <title>About Us</title>
    <link rel="icon" href="../images/logo-svg.png" type="image/x-icon">
    <!-- CSS FILES -->        
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/bootstrap-icons.css" rel="stylesheet">
    <link href="../css/owl.carousel.min.css" rel="stylesheet">
    <link href="../css/owl.theme.default.min.css" rel="stylesheet">
    <link href="../css/templatemo-medic-care.css" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet">
      <!-- FontAwesome CSS (offline copy) -->
      <link rel="stylesheet" href="/dams/assetss/fontawesome/css/all.min.css">
    <style>
        .mission-statement, .how-it-works {
            color: #202124;
            font-family: Arial, sans-serif;
            font-size: 16px;
            line-height: 1.6;
            text-align: justify;
            margin-bottom: 2rem;
        }
        .section-title {
            text-align: center;
            margin-bottom: 2rem;
            color: #0d6efd;
        }
        .step {
            margin-bottom: 1.5rem;
        }
        .step h5 {
            color: #0d6efd;
        }
        p {
          text-align: justify;
          margin-bottom: 1rem;
          color: #000000;
        }
    </style>
</head>
<body id="top">
    <!-- Header Include -->
    <?php include_once('../includes/header.php'); ?>

    <!-- Main Content -->
    <main class="py-5 mt-5" id="mission">
        <div class="container">
            <!-- About Us Title -->
            <!-- About Us Title -->
            <div class="row">
              <div class="col-12 mx-3">
                <h2 class="section-title text-start text-align-justify">About Us</h2>
              </div>
            </div>

            <!-- About Us Breakdown Sections -->
            <div class="row mb-5">
              <!-- 1. Our Mission -->
              <div class="col-12 mb-4 mx-3">
                <h3>Our Mission</h3>
                <p>
                  At E-clinics, our mission declares why we exist: to bring real, accessible healthcare
                  to you by cutting through the clutter. We’re committed to delivering exceptional service,
                  personalized care, and a user-friendly experience that exceeds expectations.
                </p>
              </div>

              <!-- 2. What We Offer Today -->
              <div class="col-12 mb-4 mx-3">
                <h3>What We Offer Today</h3>
                <p>
                  A streamlined appointment scheduler that makes booking a doctor’s visit fast and simple.
                  Search by specialty or location, pick your slot, and confirm your visit in under a minute.
                </p>
              </div>

              <!-- 3. What’s Coming Next -->
              <div class="col-12 mb-4 mx-3">
                <h3>What’s Coming Next</h3>
                <ul>
                  <li>High-quality video consultations</li>
                  <li>Secure messaging for confidential medical chats</li>
                  <li>Seamless sharing of images and test results</li>
                </ul>
              </div>

              <!-- 4. Who We Serve -->
              <div class="col-12 mb-4 mx-3">
                <h3>Who We Serve</h3>
                <p>
                  We focus on connecting underserved communities with top-tier specialists, making sure
                  even remote areas can access the care they deserve.
                </p>
              </div>

              <!-- 5. Our Promise -->
              <div class="col-12 mx-3">
                <h3>Our Promise</h3>
                <p>
                  With E-clinics, you’re not just scheduling an appointment; you’re stepping into a future
                  of empowered, accessible healthcare. We keep improving our platform to meet the demands
                  of today’s fast-paced world and protect your privacy every step of the way.
                </p>
              </div>
            </div>

            </section>

            <!-- How Our Website Works Section -->
            <!-- How Our Website Works Section -->
            <div class="container my-5">
              <h3 class="mb-4 text-primary">Appointment Scheduling Process</h3>
              <div class="accordion" id="howItWorksAccordion">

                <!-- Step 1 -->
                <div class="accordion-item">
                  <h2 class="accordion-header" id="headingOne">
                    <button
                      class="accordion-button"
                      type="button"
                      data-bs-toggle="collapse"
                      data-bs-target="#collapseOne"
                      aria-expanded="true"
                      aria-controls="collapseOne"
                    >
                      Step 1: Enter Your Personal Details
                    </button>
                  </h2>
                  <div
                    id="collapseOne"
                    class="accordion-collapse collapse show"
                    aria-labelledby="headingOne"
                    data-bs-parent="#howItWorksAccordion"
                  >
                    <div class="accordion-body">
                      Fill in <strong>Full Name</strong>, <strong>Email Address</strong>, and <strong>Phone Number</strong> so we can confirm your booking and send reminders.
                    </div>
                  </div>
                </div>

                <!-- Step 2 -->
                <div class="accordion-item">
                  <h2 class="accordion-header" id="headingTwo">
                    <button
                      class="accordion-button collapsed"
                      type="button"
                      data-bs-toggle="collapse"
                      data-bs-target="#collapseTwo"
                      aria-expanded="false"
                      aria-controls="collapseTwo"
                    >
                      Step 2: Select Your Specialization
                    </button>
                  </h2>
                  <div
                    id="collapseTwo"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo"
                    data-bs-parent="#howItWorksAccordion"
                  >
                    <div class="accordion-body">
                      Pick a medical specialty (e.g., “Cardiology”, “Dermatology”) from the dropdown. This helps narrow down the right doctors for your needs.
                    </div>
                  </div>
                </div>

                <!-- Step 3 -->
                <div class="accordion-item">
                  <h2 class="accordion-header" id="headingThree">
                    <button
                      class="accordion-button collapsed"
                      type="button"
                      data-bs-toggle="collapse"
                      data-bs-target="#collapseThree"
                      aria-expanded="false"
                      aria-controls="collapseThree"
                    >
                      Step 3: Choose a Doctor
                    </button>
                  </h2>
                  <div
                    id="collapseThree"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingThree"
                    data-bs-parent="#howItWorksAccordion"
                  >
                    <div class="accordion-body">
                      From the filtered list, select the doctor you’d like to see. If you’re not sure, you can review profiles or ratings.
                    </div>
                  </div>
                </div>

                <!-- Step 4 -->
                <div class="accordion-item">
                  <h2 class="accordion-header" id="headingFour">
                    <button
                      class="accordion-button collapsed"
                      type="button"
                      data-bs-toggle="collapse"
                      data-bs-target="#collapseFour"
                      aria-expanded="false"
                      aria-controls="collapseFour"
                    >
                      Step 4: Pick Date & Time
                    </button>
                  </h2>
                  <div
                    id="collapseFour"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingFour"
                    data-bs-parent="#howItWorksAccordion"
                  >
                    <div class="accordion-body">
                      Use the date picker to choose your appointment day, then select an available hour and minute slot and AM/PM.
                    </div>
                  </div>
                </div>

                <!-- Step 5 -->
                <div class="accordion-item">
                  <h2 class="accordion-header" id="headingFive">
                    <button
                      class="accordion-button collapsed"
                      type="button"
                      data-bs-toggle="collapse"
                      data-bs-target="#collapseFive"
                      aria-expanded="false"
                      aria-controls="collapseFive"
                    >
                      Step 5: Create a Security Key
                    </button>
                  </h2>
                  <div
                    id="collapseFive"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingFive"
                    data-bs-parent="#howItWorksAccordion"
                  >
                    <div class="accordion-body">
                      Enter a secret key and then confirm it. This keeps your booking secure and lets you manage it later.
                    </div>
                  </div>
                </div>

                <!-- Step 6 -->
                <div class="accordion-item">
                  <h2 class="accordion-header" id="headingSix">
                    <button
                      class="accordion-button collapsed"
                      type="button"
                      data-bs-toggle="collapse"
                      data-bs-target="#collapseSix"
                      aria-expanded="false"
                      aria-controls="collapseSix"
                    >
                      Step 6: Describe How You Feel (Optional)
                    </button>
                  </h2>
                  <div
                    id="collapseSix"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingSix"
                    data-bs-parent="#howItWorksAccordion"
                  >
                    <div class="accordion-body">
                      Tell us about your symptoms, pain level, or any medications you’re on—this helps your doctor prepare.
                    </div>
                  </div>
                </div>

                <!-- Step 7 -->
                <div class="accordion-item">
                  <h2 class="accordion-header" id="headingSeven">
                    <button
                      class="accordion-button collapsed"
                      type="button"
                      data-bs-toggle="collapse"
                      data-bs-target="#collapseSeven"
                      aria-expanded="false"
                      aria-controls="collapseSeven"
                    >
                      Step 7: Agree & Submit
                    </button>
                  </h2>
                  <div
                    id="collapseSeven"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingSeven"
                    data-bs-parent="#howItWorksAccordion"
                  >
                    <div class="accordion-body">
                      Check the Terms of Service & Privacy Policy box, then hit “Submit”. You’ll get an instant confirmation and reminders by email.
                    </div>
                  </div>
                </div>

              </div>
            </div>


          </div>
    </main>

    <!-- Footer Include -->
    <?php include_once('../includes/footer.php'); ?>

    <!-- JAVASCRIPT FILES -->
    <script src="../js/jquery.min.js"></script>
    <script src="../js/bootstrap.bundle.min.js"></script>
    <script src="../js/custom.js"></script>
</body>
</html>
