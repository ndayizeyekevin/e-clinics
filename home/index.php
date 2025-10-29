<?php
session_start();
//error_reporting(0);

// Data holders when an error occurs

// Data holders when an error occurs
$old = isset($_SESSION['old']) ? $_SESSION['old'] : [];

// Now use $old to set default values:
$name      = isset($old['name']) ? htmlspecialchars($old['name']) : '';
$mobnum    = isset($old['phone']) ? htmlspecialchars($old['phone']) : '';
$email     = isset($old['email']) ? htmlspecialchars($old['email']) : '';
$appdate   = isset($old['date']) ? htmlspecialchars($old['date']) : '';
$message   = isset($old['message']) ? htmlspecialchars($old['message']) : '';

// For time fields:
$selectedHour   = isset($old['hour']) ? htmlspecialchars($old['hour']) : '';
$selectedMinute = isset($old['minute']) ? htmlspecialchars($old['minute']) : '';
$selectedAmpm   = isset($old['ampm']) ? htmlspecialchars($old['ampm']) : '';

// Check if session data exists and display in alert box
// if (!empty($_SESSION['old'])) {
//     echo "<script>alert('Session contains old form data.{$name}');</script>";
// }


/*------------------------------------------------
  Utility function to generate a random key
------------------------------------------------*/
function generateRandomKey($length = 10) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = 'OAPS-';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}

/*-------------------------
  Database & Config Setup
-------------------------*/
include('../includes/dbconnection.php');  // adjust path as needed


?>
<!doctype html>
<html lang="en">
<head>
    <title>Home Page</title>
    <link rel="icon" href="../images/logo-svg.png" type="image/x-icon">
    <!-- CSS FILES -->        
    <link href="/dams/assetss/css/bootstrap.css" rel="stylesheet">        
    <!-- FontAwesome CSS (offline copy) -->
    <link rel="stylesheet" href="/dams/assetss/fontawesome/css/all.min.css">
    <link href="/dams/css/bootstrap-icons.css" rel="stylesheet">
    <link href="/dams/css/owl.carousel.min.css" rel="stylesheet">
    <link href="/dams/css/owl.theme.default.min.css" rel="stylesheet">
    <link href="/dams/css/templatemo-medic-care.css" rel="stylesheet">
    <link href="/dams/css/style.css" rel="stylesheet">
    <script src="/dams/assetss/js/sweetalert2.all.min.js"></script>

    <!-- CSS for Overlay -->
    <style>
        #loadingOverlay {
            position: fixed;
            display: none;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 20px;
            z-index: 9999;
        }

        /* AboutUs Section */
        .mission-statement {
            color: #202124;
            font-family: Arial, sans-serif;
            font-size: 16px;
            line-height: 1.6;
            text-align: justify;
        }

        .center-message {
            text-align: center;
            color: white;
            font-size: 1.2rem;
        }

         
         /* Container for the slider with rounded corners */
        .carousel-container {
            width: 90vw;    /* Set desired width */
            height: 100vh;   /* Set desired height */
            overflow: hidden;
            position: relative;
            margin: auto;
            border: 1px solid #cccccc;
            border-radius: 15px !important; /* Rounded corners on container */
            }
        /* All images inside the slider with rounded corners */
        .carousel-slides img {
            width: 100%;
            height: 100%;
            object-fit: cover; /* Ensures image covers the container without distortion */
            position: absolute;
            top: 0;
            left: 0;
            opacity: 0;
            transition: opacity 1s ease-in-out;
            border-radius: 10px; /* Rounded corners on images */
            mouse
            }
        /* The active image */
        .carousel-slides img.active {
        opacity: 1;
        }
        .carousel-slides img:hover {
            transform: scale(1.05) !important;
            border-color: 4px solid #0d6efd;
            

        }

        @media (max-width: 600px) {
            .carousel-slides img {
                /* display: none !important; */
            }
        }

        #about p{
            color: #000000 !important;
        }

    </style>
    

    <script>
        function getdoctors(val) {
            $.ajax({
                type: "POST",
                url: "../get_doctors.php",
                data: 'sp_id=' + val,
                success: function(data){
                    $("#doctorlist").html(data);
                }
            });
        }
    </script>
</head>
<body id="top">
    <main>
        <?php include_once('../includes/header.php'); ?>
        
        <!-- Hero Section -->
        <section class="hero" id="hero">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div id="myCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
                        <?php
                        // Reset appointment message variable for carousel
                        $appointment_message = "";
                        ?>
                            <div class="carousel-container">
                                <div class="carousel-slides">
                                <img src="../images/slider/portrait-successful-mid-adult-doctor-with-crossed-arms.jpg" alt="Doctor with crossed arms">
                                <img src="../images/slider/53602188576_e570b22f66_b.jpg" alt="Army Doctor Treating Baby">
                                <img src="../images/slider/msheventphotos_25-1024x683.jpg" alt="Medical Students">
                                <img src="../images/slider/0l8a8057.jpg" alt="King Faisal Hospital">
                                <img src="../images/slider/8532.jpg" alt="Surgery">
                                <img src="../images/slider/s11-2-c3998.jpg" alt="Army Major & General">
                                <img src="../images/slider/young-asian-female-dentist-white-coat-posing-clinic-equipment.jpg" alt="Female dentist">
                                <img src="../images/slider/doctor-s-hand-holding-stethoscope-closeup.jpg" alt="Doctor with stethoscope">
                                <img src="../images/slider/12577.jpg" alt="Army Optician">
                                <img src="../images/slider/46826.jpg" alt="Medical Team">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- About Us Section -->
        <!-- About Us Section on Landing Page -->
        <section class="section-padding container" id="about">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-12">
                        <div class="mission-statement">
                            <h3>About Us</h3>
                            <p>Our mission declares our purpose of existence as a company and our objectives.</p>
                            <p>At E-clinics, we&apos;re cutting through the clutter to bring real, accessible healthcare to you. Our journey begins with a streamlined appointment scheduler that makes booking a doctor&apos;s visit fast and simple. But we&apos;re just getting started. Soon, you&apos;ll experience a broader suite of services lsuch as: high-quality video consultations, secure messaging for confidential medical exchanges, and seamless sharing of images and test results. We&apos;re committed to connecting underserved communities with top-tier specialists and delivering care that meets the demands of today&apos;s fast-paced world. With E-clinics, you&apos;re not just scheduling an appointment; you&apos;re stepping into a future of empowered, accessible healthcare.</p>
                            <a href="../aboutus" class="btn btn-primary py-3 px-5 mt-3"><i class="fas fa-circle-info me-2"></i>Learn More</a>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-5 col-12 mx-auto">
                        <div class="featured-circle bg-white shadow-lg d-flex justify-content-center align-items-center">
                            <p class="featured-text"><span class="featured-number">#</span> Just<br> getting started</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Gallery Section -->
        <section class="gallery">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 col-6 ps-0">
                        <img src="../images/gallery/medium-shot-man-getting-vaccine.jpg" class="img-fluid galleryImage" alt="get a vaccine" title="get a vaccine for yourself">
                    </div>
                    <div class="col-lg-6 col-6 pe-0">
                        <img src="../images/gallery/female-doctor-with-presenting-hand-gesture.jpg" class="img-fluid galleryImage" alt="wear a mask" title="wear a mask to protect yourself">
                    </div>
                </div>
            </div>
        </section>

        
        <div id="loadingOverlay" class="d-none text-info">
            <div class="spinner-border text-info" role="status">
                <span class="visually-hidden">Sending...</span>
            </div>
            Processing... Please wait.
        </div>


        <!-- Message from the server -->
         <div id="server-message">
        <?php 
        // Optionally, display any appointment status message passed in session
        if(isset($_SESSION['appointment_message'])) {
            echo '<div class="container mt-3">
                    <div class="alert alert-info" role="alert">' . $_SESSION['appointment_message'] . '</div>
                  </div>';
            unset($_SESSION['appointment_message']);
        }
        ?>
        </div>

        <!-- Booking Section -->
        <section class="section-padding" id="booking">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 col-12 mx-auto">
                        <div class="booking-form">
                            <h2 class="text-center mb-lg-3 mb-2 text-primary">Book an appointment</h2>
                            <h4 class="text-primary">Fields indicated with <b class='text-danger'>*</b> are required</h4>
                            <!-- The form posts data to save_appointment.php -->
                            <form role="form" id="appointmentForm" method="post" action="save_appointment.php" autocomplete="on">
                                <div class="row">
                                    <!-- Full Name -->
                                    <div class="col-lg-6 col-12">
                                        <div class="mt-3">
                                            <label>Full Name <b class="text-danger">*</b></label>
                                        </div>
                                        <input type="text" name="name" id="name" class="form-control" placeholder="Full name" required autocomplete="name"
                                            value="<?= $name ?>">
                                    </div>
                                    <input type="text" name="url" value="http://127.0.0.1/dams/home" hidden>
                                    
                                    <!-- Email Address -->
                                    <div class="col-lg-6 col-12">
                                        <div class="mt-3">
                                            <label>Email Address <b class="text-danger">*</b></label>
                                        </div>
                                        <input type="email" name="email" id="email" pattern="[^ @]*@[^ @]*" class="form-control" placeholder="Email address" required autocomplete="email"
                                            value="<?= $email ?>">
                                        <div id="emailFeedback" class="feedback"></div>
                                    </div>
                                    
                                    <!-- Phone Number -->
                                    <div class="col-lg-6 col-12">
                                        <div class="mt-3">
                                            <label>Phone Number <b class="text-danger">*</b></label>
                                        </div>
                                        <input type="tel" name="phone" id="phone" class="form-control" placeholder="Enter Phone Number" maxlength="10" autocomplete="tel"
                                            value="<?= $mobnum ?>" required>
                                            <div id="phoneFeedback" class="feedback"></div>
                                    </div>
                                    
                                    <!-- Appointment Date -->
                                    <div class="col-lg-6 col-12">
                                        <div class="mt-3">
                                            <label>Date <b class="text-danger">*</b></label>
                                        </div>
                                        <input type="date" name="date" id="date" class="form-control" autocomplete="bday"
                                            value="<?= $appdate ?>" required>
                                    </div>
                                    
                                    <!-- Appointment Time -->
                                    <div class="col-lg-6 col-12">
                                        <div class="mt-3">
                                            <label>Appointment Time <b class="text-danger">*</b></label>
                                        </div>
                                        <div class="text-nowrap border border-secondary rounded px-2 pb-1">
                                            <div class="d-flex align-items-center">
                                                <label for="hour" class="visually-hidden">Hour</label>
                                                <select name="hour" id="hour" class="form-control form-control-sm w-auto me-2" required>
                                                    <option value="">Hour</option>
                                                    <?php for ($h = 1; $h <= 12; $h++): ?>
                                                        <option value="<?= $h ?>" <?= ($selectedHour == $h) ? 'selected' : '' ?>><?= $h ?></option>
                                                    <?php endfor; ?>
                                                </select>

                                                <b class="me-2 pt-3">:</b>

                                                <label for="minute" class="visually-hidden">Minute</label>
                                                <select name="minute" id="minute" class="form-control form-control-sm w-auto me-2" required>
                                                    <option value="">Minute</option>
                                                    <?php for ($m = 0; $m < 60; $m += 5):
                                                        $formatted = str_pad($m, 2, '0', STR_PAD_LEFT);
                                                    ?>
                                                        <option value="<?= $formatted ?>" <?= ($selectedMinute == $formatted) ? 'selected' : '' ?>><?= $formatted ?></option>
                                                    <?php endfor; ?>
                                                </select>

                                                <label for="ampm" class="visually-hidden">AM/PM</label>
                                                <select name="ampm" id="ampm" class="form-control form-control-sm w-auto" required>
                                                    <option value="">AM/PM</option>
                                                    <option value="AM" <?= ($selectedAmpm == 'AM') ? 'selected' : '' ?>>AM</option>
                                                    <option value="PM" <?= ($selectedAmpm == 'PM') ? 'selected' : '' ?>>PM</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Specialization -->
                                    <div class="col-lg-6 col-12">
                                        <div class="mt-3">
                                            <label>Select Specialization <b class="text-danger">*</b></label>
                                        </div>
                                        <select onChange="getdoctors(this.value);" name="specialization" id="specialization" class="form-control" required autocomplete="off">
                                            <option value="">Select specialization</option>
                                            <?php
                                            // Assuming you fetched the list of specializations from the database
                                            $sql = "SELECT DISTINCT specialization.ID ID, Specialization from tblspecialization specialization JOIN tbldoctor ON tbldoctor.SpecializationID = specialization.ID ORDER BY specialization.Specialization ASC"; 
                                            $stmt = $dbh->query($sql);
                                            $stmt->setFetchMode(PDO::FETCH_ASSOC);
                                            while($row = $stmt->fetch()){
                                                $selected = ($specialization == $row['ID']) ? "selected" : "";
                                                echo "<option value='" . $row['ID'] . "' $selected>" . $row['Specialization'] . "</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    
                                    <!-- Doctor Selection -->
                                    <div class="col-lg-6 col-12">
                                        <div class="mt-3">
                                            <label>Select Doctor <b class="text-danger">*</b></label>
                                        </div>
                                        <select name="doctorlist" id="doctorlist" class="form-control" required autocomplete="off">
                                            <option value="">Select Doctor</option>
                                            <!-- Option values should be populated by your get_doctors.php via AJAX -->
                                        </select>
                                    </div>
                                    
                                    <!-- Security Key -->
                                    <div class="col-lg-6 col-12">
                                        <div class="mt-3">
                                            <label>Create Security Key <b class="text-danger">*</b></label>
                                        </div>
                                        <input type="password" name="security" id="security" class="form-control" placeholder="Create Security Key" required autocomplete="new-password">
                                        <div id="securityFeedback" class="feedback"></div>
                                    </div>
                                    
                                    <!-- Confirm Security Key -->
                                    <div class="col-lg-6 col-12">
                                        <div class="mt-3">
                                            <label>Confirm Security Key <b class="text-danger">*</b></label>
                                        </div>
                                        <input type="password" name="verifySecurity" id="verifySecurity" class="form-control" placeholder="Confirm Security Key" required autocomplete="new-password">
                                        <div id="verifySecurityFeedback" class="feedback"></div>
                                    </div>
                                    
                                    <!-- Message / Symptoms -->
                                    <div class="col-12">
                                        <div class="mt-3">
                                            <label>Describe How You Feel (Optional)</label>
                                        </div>
                                        <textarea class="form-control" rows="5" id="message" name="message" placeholder="Describe your symptoms, pain level, or any previous medications..."><?= $message ?></textarea>
                                    </div>
                                    
                                    <!-- Terms Checkbox & Submit -->
                                    <div class="col-12 mt-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="terms" id="terms" required>
                                            <label class="form-check-label" for="terms">
                                                I've read and agree to the <a href="/dams/privacypolicy/" target="_blank">Terms of Service</a> and 


                                                <a href="#" target="_blank">Privacy Policy</a>.<b class="text-danger">*</b>
                                            </label>
                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-3 col-md-4 col-6 mx-auto mt-3">
                                        <button type="submit" class="form-control" name="submit" id="submit-button">Book Now</button>
                                    </div>
                                </div>
                            </form>
                            <!-- Clearing the Data After Repopulation -->
                            <?php unset($_SESSION['old']); ?>



                            
                        </div>
                    </div>
                </div>
            </div>

            
        </section>
    </main>
    <?php include_once('../includes/footer.php'); ?>
    

    <script>

        // Regular expressions for validations:
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        const phonePattern = /^(078|072|079|073)[0-9]{7}$/;
        
        const emailField = document.getElementById('email');
        const emailFeedback = document.getElementById('emailFeedback');
        emailField.addEventListener('input', function() {
            if (!emailPattern.test(emailField.value)) {
                emailFeedback.textContent = "❗Invalid email address.";
                emailFeedback.classList.remove('text-success');
                emailFeedback.classList.add('text-danger', 'fs-5');
            } else {
                emailFeedback.textContent = "✅Valid email.";
                emailFeedback.classList.remove('text-danger');
                emailFeedback.classList.add('text-success', 'fs-5');
            }
        });

        const telephoneField = document.getElementById('phone');
        const telephoneFeedback = document.getElementById('phoneFeedback');
        telephoneField.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
            if (!phonePattern.test(telephoneField.value)) {
                phoneFeedback.textContent = "❗Enter exactly 10 digits starting with 07";
                phoneFeedback.classList.remove('text-success');
                phoneFeedback.classList.add('text-danger', 'fs-5');
            } else {
                phoneFeedback.textContent = "✅Valid telephone number.";
                phoneFeedback.classList.remove('text-danger');
                phoneFeedback.classList.add('text-success', 'fs-5');
            }
        });

        const securityKey             = document.getElementById('security');
        const securityFeedback        = document.getElementById('securityFeedback');
        const verifySecurityKey       = document.getElementById('verifySecurity');
        const verifySecurityFeedback  = document.getElementById('verifySecurityFeedback');

        function validate() {
            const key    = securityKey.value;
            const verify = verifySecurityKey.value;

            // 1) Length checks
            if (key.length >= 4) {
                securityFeedback.textContent = "✅Security key looks good.";
                securityFeedback.classList.remove('text-danger');
                securityFeedback.classList.add('text-success', 'fs-5');
            } else {
                securityFeedback.textContent = "❗Enter 4 or more characters";
                securityFeedback.classList.remove('text-success');
                securityFeedback.classList.add('text-danger', 'fs-5');
            }

            if (verify.length >= 4) {
                verifySecurityFeedback.textContent = "✅Verification key looks good.";
                verifySecurityFeedback.classList.remove('text-danger');
                verifySecurityFeedback.classList.add('text-success');
            } else {
                verifySecurityFeedback.textContent = "❗Enter 4 or more characters";
                verifySecurityFeedback.classList.remove('text-success');
                verifySecurityFeedback.classList.add('text-danger', 'fs-5');
            }

            // 2) Match check (only once both are long enough)
            if (key.length >= 4 && verify.length >= 4) {
                if (key === verify) {
                    verifySecurityFeedback.textContent = "✅Security keys match.";
                    verifySecurityFeedback.classList.remove('text-danger');
                    verifySecurityFeedback.classList.add('text-success', 'fs-5');
                } else {
                    verifySecurityFeedback.textContent = "❗Security keys don't match.";
                    verifySecurityFeedback.classList.remove('text-success');
                    verifySecurityFeedback.classList.add('text-danger', 'fs-5');
                }
            }
        }

        // wire up both inputs
        securityKey.addEventListener('input',  validate);
        verifySecurityKey.addEventListener('input', validate);
        

        // Images slide
        document.addEventListener("DOMContentLoaded", function() {
        const slides = document.querySelectorAll('.carousel-slides img');
        let currentSlide = 0;
        
        // Show the first image initially
        slides[currentSlide].classList.add('active');
        
        // Change the active image every 1.5 seconds
        setInterval(function() {
            slides[currentSlide].classList.remove('active');
            currentSlide = (currentSlide + 1) % slides.length;
            slides[currentSlide].classList.add('active');
        }, 1500); // 1500 milliseconds = 1.5 seconds
        });

        // Show the overlay when the page starts loading
        document.addEventListener("DOMContentLoaded", function () {
        // Get the form element
        const appointmentForm = document.getElementById("appointmentForm");

        if (appointmentForm) {
            // Add event listener to show the overlay only when the form is submitted
            appointmentForm.addEventListener("submit", function () {
                document.getElementById("loadingOverlay").classList.remove("d-none");
            });
        }
        });

        // Function to get URL parameters
        function getQueryParam(param) {
            const urlParams = new URLSearchParams(window.location.search);
            return urlParams.get(param);
        }

        // Check if there's a message in the URL
        const message = getQueryParam("message");

        if (message) {
            document.getElementById("loadingOverlay").classList.add("d-none");
            window.addEventListener("load", function () {
                // Convert message to lowercase for a case-insensitive check
                const lowerMessage = message.toLowerCase();
                // Define the success phrase
                const successPhrase = "a confirmation email has been sent to your email address.";
                // Determine if the message is a success message
                const isSuccess = lowerMessage.includes(successPhrase);
                
                Swal.fire({
                    icon: isSuccess ? "success" : "error",
                    title: isSuccess ? "Response From Server" : "Error",
                    text: message,
                    confirmButtonText: 'OK'
                }).then((result) => {
                    // Hide the overlay after the alert
                    document.getElementById("loadingOverlay").classList.add("d-none");

                    // Remove the message from URL after displaying the alert
                    window.history.replaceState({}, document.title, window.location.pathname);
                });
            });
        } else {
            // If there's no message, hide the overlay immediately
            document.getElementById("loadingOverlay").classList.add("d-none");
        }
    </script>

    
    <!-- JAVASCRIPT FILES -->
    <script src="../js/jquery.min.js"></script>
    <script src="../js/bootstrap.bundle.min.js"></script>
    <script src="../js/owl.carousel.min.js"></script>
    <script src="../js/scrollspy.min.js"></script>
    <script src="../js/custom.js"></script>
</body>
</html>
