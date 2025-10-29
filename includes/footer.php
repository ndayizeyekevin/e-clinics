
  <!-- Footer Section -->
  <footer class="bg-dark text-light py-4 mt-auto shadow-top">

    <div class="container mt-3">
      <!-- Developer Info (if any) can be added here -->
  
      <div class="row g-4 quick-links">
        <!-- Quick Links -->
        <div class="col-md-6 col-lg-4">
          <h2 class="fs-5 mb-3 text-primary">Quick Links</h2>
          <ul class="list-unstyled d-flex flex-column gap-2" id="menu">
            <li><a href="/dams/" class="link-light link-offset-2 text-decoration-underline">Home</a></li>
            <li><a href="/dams/aboutus/#mission" class="link-light link-offset-2 text-decoration-underline">Mission</a></li>
            <li><a href="/dams/aboutus/#about" class="link-light link-offset-2 text-decoration-underline">About Us</a></li>
            <li><a href="/dams/contact" class="link-light link-offset-2 text-decoration-underline">Contact Us</a></li>
            <li><a href="/dams/auth" class="link-light link-offset-2 text-decoration-underline">Login</a></li>
          </ul>
        </div>
  
        <!-- Contact Info -->
        <div class="col-md-6 col-lg-4 contacts">
        <div class='border-bottom mb-5 justify-content-start'>
            <h2 class="fs-5 mb-3 text-primary">Need Help</h2>
            <p class="my-3">
              <a href="tel:+250786591604" class="btn btn-outline-light">
                <i class="bi bi-telephone-fill me-2"></i> (+250) 786 591 604
              </a>
            </p>
            <p>
              <a href="mailto:e-clinics@hotmail.com" class="btn btn-outline-light" target="_blank">
                <i class="bi bi-envelope-fill me-2"></i> e-clinics@hotmail.com
              </a>
            </p>
            <p>
              <a href="https://wa.me/+250786591604" class="btn btn-outline-light" style="text-decoration: none;" target="_blank">
                <i class="bi bi-whatsapp me-2"></i> (+250) 786 591 604
              </a>
            </p>
          </div>
  
          <div class="mt-0 social-icon">
            <!-- Social Media Links -->
            <a href="https://www.facebook.com" class="text-white me-3" style="text-decoration: none;" target="_blank">
              <i class="bi bi-facebook" style="font-size: 24px;"></i>
            </a>
            <a href="https://www.twitter.com" class="text-white me-3" style="text-decoration: none;" target="_blank">
              <i class="bi bi-twitter" style="font-size: 24px;"></i>
            </a>
            <a href="https://www.linkedin.com" class="text-white me-3" style="text-decoration: none;" target="_blank">
              <i class="bi bi-linkedin" style="font-size: 24px;"></i>
            </a>
            <a href="https://www.instagram.com" class="text-white" style="text-decoration: none;" target="_blank">
              <i class="bi bi-instagram" style="font-size: 24px;"></i>
            </a>
          </div>
        </div>
  
        <!-- Google Map -->
        <div class="col-12 col-lg-4">
          <div class="ratio ratio-16x9">
            <iframe 
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d10245.532441156592!2d30.061623!3d-1.946876!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x19ddf899c2d7a27f%3A0x77a4b7302b4e8eb9!2sKK%2017%20Ave%2C%20Kigali!5e0!3m2!1sen!2srw!4v1692802445412!5m2!1sen!2srw"
              allowfullscreen
              loading="lazy"
              referrerpolicy="no-referrer-when-downgrade">
            </iframe>
          </div>
        </div>
      </div>
  
      <!-- Copyright Section -->
      <div class="text-center mt-5 pt-3 border-top border-secondary link-light">
        <h6 class="mb-2 fs-6 text-light text-center">&copy; 
          <?php 
            $date = date('Y');
            if($date > 2024){
              echo "2024 - ". $date;
            } else{
              echo date('Y');
            }
          ?> E-Clinics. All rights reserved.
        </h6>
        <div class="d-flex justify-content-center gap-3" id="menu">
          <a href="/dams/privacypolicy" class="link-light link-offset-2 text-decoration-underline">Privacy Policy</a>
          <a href="/dams/termsandpolicy" target="_blank" class="link-light link-offset-2 text-decoration-underline">Terms of Use</a>
          <a href="#" class="link-light link-offset-2 text-decoration-underline">Licences</a>
        </div>
      </div>
    </div>
  </footer>
  
  <!-- Scroll to Top Button -->
  <div id="scrollToTopBtn" title="Go to top"><i class="fas fa-chevron-up"></i>
  </div>

  <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap/js/bootstrap.bundle.min.js"></script> -->

  <!-- Loading scroll to top button js -->
  <script src="/dams/js/script.js"></script>
  
</body>
</html>
