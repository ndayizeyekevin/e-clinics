<?php
session_start();
?>
<!doctype html>
<html lang="en">
    <head>
        <title>ContactUs</title>
        <!-- Favicon -->
        <link rel="icon" href="../images/logo-svg.png" type="image/x-icon">
        <!-- FontAwesome CSS (offline copy) -->
        <link rel="stylesheet" href="/dams/assetss/fontawesome/css/all.min.css">

        
       
        <link href="/dams/assetss/css/bootstrap.css" rel="stylesheet">

        <link href="../css/bootstrap-icons.css" rel="stylesheet">

        <link href="../css/owl.carousel.min.css" rel="stylesheet">

        <link href="../css/owl.theme.default.min.css" rel="stylesheet">

        <link href="../css/templatemo-medic-care.css" rel="stylesheet">
        <link href="../css/style.css" rel="stylesheet">
        
    </head>
    
    <body id="top">

              <!-- Loader Overlay (hidden by default) -->
              <div id="loaderOverlay"
                style = "display: none;
                        position: fixed;
                        top: 0;
                        left: 0;
                        width: 100%;
                        height: 100%;
                        background: rgba(255,255,255,0.8); 
                        align-items: center;
                        justify-content: center;
                        flex-direction: column;
                        z-index: 10000;
                        font-size: 1.25em;
                        font-weight: bold !important;">
            
            <!-- Font Awesome spinner -->
            <i class="fas fa-spinner fa-spin fa-3x text-primary" aria-hidden="true"></i>
            <span class="visually-hidden">Sending...</span>

            <!-- Loader message -->
            <p id="loaderMessage" class="text-primary" style="margin-top: 1rem;">
              Sending your message...
            </p>
          </div>
        <main>

            <?php include_once('../includes/header.php');?>
          <div class="container mt-5 mb-5">
            
            
            <div class="contact-header">
                <h1>Contact Us</h1>
                <p>Have questions or feedback? We're here to help! Reach out to us using the form below, and we'll get back to you as soon as possible.</p>
                </div>
                
                <!-- Display Success or Error Message -->
                <?php
                if (isset($_SESSION['contact_message'])) {
                    echo $_SESSION['contact_message'];
                    unset($_SESSION['contact_message']);
                }
                ?>

                <div class="row mt-3">
                  <h3>Fields indicated with <b class="text-danger">*</b> are required</h3>
                  <!-- Contact Form -->
                  <div class="col-md-8">
                    <form id="contactForm" action="contact_submit.php" method="POST">
                      <div class="mb-3">
                        <label for="name" class="form-label">Your Name <b class="text-danger">*</b></label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="John Doe" required>
                      </div>
                      <div class="mb-3">
                        <label for="email" class="form-label">Email Address <b class="text-danger">*</b></label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="john@example.com" required>
                      </div>
                      <div class="mb-3">
                        <label for="subject" class="form-label">Subject <b class="text-danger">*</b></label>
                        <input type="text" class="form-control" id="subject" name="subject" placeholder="Subject" required>
                      </div>
                      <div class="mb-3">
                        <label for="message" class="form-label">Message <b class="text-danger">*</b></label>
                        <textarea class="form-control" id="message" name="message" rows="6" placeholder="Your message here..." required></textarea>
                      </div>
                      <!-- Terms Checkbox & Submit -->
                      <div class="col-12 mt-3 mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="terms" id="terms" required>
                            <label class="form-check-label" for="terms">
                                I've read and agree to the <a href="http://127.0.0.1/dams/privacypolicy/" target="_blank">Terms of Service</a> and 
                                <a href="#" target="_blank">Privacy Policy</a>.<b class="text-danger">*</b>
                            </label>
                        </div>
                    </div>
                      <button type="submit" class="btn btn-primary p-3"><i class="fas fa-paper-plane fa-lg me-2"></i>Send Message</button>
                    </form>
                  </div>
                  <!-- Contact Information -->
                  <div class="col-md-4">
                    <div class="contact-info">
                      <h3>Get in Touch</h3>
                      <p><i class="fas fa-map-marker-alt me-2"></i> KK 17 Ave, Kigali, Rwanda</p>
                      <p><i class="fas fa-phone me-2"></i> (+250) 781 474 454</p>
                      <p><i class="fas fa-envelope me-2"></i> teamfromdams@outlook.com</p>
                    </div>
                  </div>
                </div>

            
          </div>
            
        </main>
        
  <!-- Footer -->
  <?php include '../includes/footer.php'; ?>
  
  <!-- Place scripts at the bottom for faster loading -->
  <script src="../js/bootstrap.bundle.min.js" defer></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const contactForm = document.getElementById('contactForm');
      const loaderOverlay = document.getElementById('loaderOverlay');
      
      contactForm.addEventListener('submit', function(e) {
        // Show the loader overlay immediately upon form submission
        loaderOverlay.style.display = 'flex';
      });
    });
  </script>

        <!-- Place your JavaScript code just before the closing body tag -->
        <script>
          document.addEventListener('DOMContentLoaded', function() {
            const contactForm = document.getElementById('contactForm');
            const loaderOverlay = document.getElementById('loaderOverlay');
            const loaderMessage = document.getElementById('loaderMessage');
            
            contactForm.addEventListener('submit', function(e) {
              // Show the overlay immediately when the form is submitted
              loaderOverlay.style.display = 'flex';
              
              // Update the message if the sending process takes longer than 5 seconds
              setTimeout(function(){
                loaderMessage.textContent = "Still processing, please wait...";
              }, 5000);
            });
          });
        </script>
        
        <!-- JAVASCRIPT FILES -->
        <script src="../js/jquery.min.js"></script>
    </body>
</html>