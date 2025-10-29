<?php 
// Include TCPDF library (ensure the tcpdf folder is correctly located in your project)


// Include tcpdf library
require_once __DIR__ . '/contact/packages.php';
require_once $tcpdfPath;

include('doctor/includes/dbconnection.php');

// Extend the TCPDF class to create custom Header and Footer
class MYPDF extends TCPDF {
    // Page header
    public function Header() {
        // Set font for header text
        $this->SetFont('helvetica', 'B', 12);
        // Set text color (e.g., dark blue: RGB for #2a7ae2)
        $this->SetTextColor(7, 76, 166);
        // Get current date and time for the generated date
        $date = date('Y-m-d');
        date_default_timezone_set('Africa/Kigali'); 
        $dateTime = $date .' '.date('g:i A');
        // Prepare header text
        $header_text = 'Date Generated: ' . $dateTime;
        // Print header text at the top center and move to next line
        $this->SetY($this->GetY() - 16);
        $this->SetX($this->GetX() + 95);
        $this->Cell(0, 0, $header_text, 0, 1, 'L', 0, '', 0, false, 'T', 'M');
        $this->SetX($this->GetX() + 95);
        $this->Cell(0, 0, 'Source: E-Clinics Appointment MIS', 0, 1, 'L', 0, '', 0, false, 'T', 'M');
        $this->SetX($this->GetX() + 95);
        $this->Cell(0, 0, 'Powered By: NK Solutions', 0, 1, 'L', 0, '', 0, false, 'T', 'M');
        // Add some vertical spacing
        $this->Ln(2);
        // Draw a horizontal line below the header text
        $this->SetLineWidth(0.3);
        $y = $this->GetY() + 10; // current Y position
        $this->Line($this->lMargin, $y, $this->getPageWidth() - $this->rMargin, $y);
        // Extra spacing after the line
        $this->Ln(5);
    }
    
    // Page footer
    public function Footer() {
        // Add some vertical spacing
        $this->Ln(2);
        // Draw a horizontal line below the header text
        $this->SetLineWidth(0.3);
        $y = $this->GetY() -10; // current Y position
        $this->Line($this->lMargin, $y, $this->getPageWidth() - $this->rMargin, $y);
        // Extra spacing after the line
        $this->Ln(5);
        
        // Position at 15 mm from bottom
        $this->SetY(-20);
        // Set font for footer text
        $this->SetFont('helvetica', 'I', 10);
        // Set text color to a gray shade for footer (optional)
        $this->SetTextColor(0, 0, 48);
        // Footer text for contact support
        $footer_text = 'For support contact: e-clinics@outlook.com | (+250) 786 591 604';
        // Print centered footer text
        $this->Cell(0, 10, $footer_text, 0, false, 'C', 0, '', 0, false, 'T', 'M');
        $this->SetY(-18);
        $this->SetFont('helvetica', 'B', 10);
        $this->Cell(0, 15, 'Powered By: NK Solutions', 0, false, 'C', 0, '', 0, false, 'T', 'M');
    }
}

// Function to show a JavaScript alert and close the window
// Get appointment id and number from URL
if (!isset($_GET['app_id']) || empty($_GET['app_id'])) {
    echo "
        <script>
            alert('Appointment ID not specified.');
            window.location.href = 'about:blank';
            setTimeout(() => window.close(), 500);
        </script>
        ";
    exit;
} elseif (!isset($_GET['appNumber']) || empty($_GET['appNumber'])) {
    echo "
    <script>
        alert('Appointment Number not specified.');
        window.location.href = 'about:blank';
        setTimeout(() => window.close(), 500);
    </script>";
exit;
}

// Continue processing if the parameters are valid
$app_id = $_GET['app_id'];
$appNumber = $_GET['appNumber'];

// Proceed with your database query...

// Fetch appointment details
$sql = "SELECT * FROM tblappointment WHERE ID = :app_id AND AppointmentNumber = :appNumber AND Status = 'Approved'";
$query = $dbh->prepare($sql);
$query->bindParam(':app_id', $app_id, PDO::PARAM_INT);
$query->bindParam(':appNumber', $appNumber, PDO::PARAM_INT);
$query->execute();
$appointment = $query->fetch(PDO::FETCH_OBJ);

if (!$appointment) {
    die('Appointment not found.');
}

// Fetch doctor details
$doctorID = $appointment->Doctor;  // Assuming 'Doctor' column stores doctor's ID
$sqlDoctor = "SELECT d.FullName, d.MobileNumber, d.Email, s.Specialization 
              FROM tbldoctor d 
              JOIN tblspecialization s ON d.SpecializationID = s.ID 
              WHERE d.ID = :doctorID";
$queryDoctor = $dbh->prepare($sqlDoctor);
$queryDoctor->bindParam(':doctorID', $doctorID, PDO::PARAM_INT);
$queryDoctor->execute();
$doctorInfo = $queryDoctor->fetch(PDO::FETCH_OBJ);

// Assuming $appointment->AppointmentTime is in 'H:i:s' format
$appointmentTime = $appointment->AppointmentTime;

// Create a DateTime object from the appointment time
$dateTime = DateTime::createFromFormat('H:i:s', $appointmentTime);

// Check if the DateTime object was created successfully
if ($dateTime !== false) {
    // Format the time to 12-hour format with AM/PM
    $formattedTime = $dateTime->format('g:i A');
} else {
    // Handle the error if the time format is incorrect
    $formattedTime = 'Invalid time format';
}

// Determine status display with dynamic colors
$status = $appointment->Status;
$color = ($status == "Approved") ? "#0d6efd" : (($status == "Canceled") ? "#ffc107" : "#dc3545"); 
$statusDisplay =  htmlentities($status ? $status : "Pending");

// Create HTML content for the PDF
$html = '
<h1 style="color:rgb(7, 76, 166);">Appointment Details</h1>
<h3 style="color: #2a7ae2;">Appointment Number: ' . htmlentities($appointment->AppointmentNumber) . '</h3>
<h3 style="color: #2a7ae2;">Patient Information</h3>
<table border="1" cellpadding="3" cellspacing="0" style="width: 100%;">
    <tr>
        <td width="25%"><strong>Patient Name</strong></td>
        <td width="75%">' . htmlentities($appointment->Name) . '</td>
    </tr>
    <tr>
        <td width="25%"><strong>Mobile Number</strong></td>
        <td width="75%">' . htmlentities($appointment->MobileNumber) . '</td>
    </tr>
    <tr>
        <td width="25%"><strong>Email</strong></td>
        <td width="75%">' . htmlentities($appointment->Email) . '</td>
    </tr>
    <tr>
        <td width="25%"><strong>Status</strong></td>
        <td width="75%" style="color:' . $color .';">' . htmlentities($appointment->Status) . '</td>
    </tr>
    <tr>
        <td width="25%"><strong>Appointment Date</strong></td>
        <td width="75%">' . (($appointment->AppointmentDate != "") ? htmlentities($appointment->AppointmentDate) : "Not Yet Set") . '</td>
    </tr>
    <tr>
        <td width="25%"><strong>Appointment Time</strong></td>
        <td width="75%">' . (($appointment->AppointmentTime != "") ? htmlentities($formattedTime) : "Not Yet Set") . '</td>
    </tr>
    <tr>
        <td width="25%"><strong>Symptoms</strong></td>
        <td width="75%" style="text-align: justify;">' . (($appointment->Message != "") ? htmlentities($appointment->Message) : "No symptoms") . '</td>
    </tr>
    <tr>
        <td width="25%"><strong>Remark</strong></td>
        <td width="75%">' . (($appointment->Remark != "") ? htmlentities($appointment->Remark) : "No remark yet") . '</td>
    </tr>
</table>
<br/><hr/>
<h3 style="color: #2a7ae2;">Doctor Information</h3>';

if ($doctorInfo) {
    // Ensure the doctor's name starts with 'Dr. '
    $doctorName = htmlentities($doctorInfo->FullName);
    if (strpos($doctorName, 'Dr. ') !== 0) {
        $doctorName = 'Dr. ' . $doctorName;
    }
    $html .= '
    <table border="1" cellpadding="3" cellspacing="" style="width:100%;">
        <tr>
            <td><strong>Full Name</strong></td>
            <td>' . $doctorName . '</td>
        </tr>
        <tr>
            <td><strong>Email</strong></td>
            <td>' . htmlentities($doctorInfo->Email) . '</td>
        </tr>
        <tr>
            <td><strong>Specialization</strong></td>
            <td>' . htmlentities($doctorInfo->Specialization) . '</td>
        </tr>
    </table>';
} else {
    $html .= '<p>Doctor information is not available.</p>';
}

// Create new PDF document using our custom class
$pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// Set document information
$pdf->SetCreator('DAMS');
$pdf->SetAuthor('NK Solutions');
$pdf->SetTitle('Appointment Details');
$pdf->SetSubject('Appointment Details PDF');

// Set margins: left, top, and right margins (in mm)
$pdf->SetMargins(15, 37, 15);
// Set header margin
$pdf->SetHeaderMargin(22);
// Set footer margin
$pdf->SetFooterMargin(10);

// Enable our custom header and footer
$pdf->setPrintHeader(true);
$pdf->setPrintFooter(true);

// Set auto page breaks
$pdf->SetAutoPageBreak(TRUE, 25);

// Add a page
$pdf->AddPage();

// Write the HTML content
$pdf->writeHTML($html, true, false, true, false, '');

// ----------------------------
// Add QR Code to the document (placed before the footer)
// ----------------------------
// Define style for the QR code
$style = array(
    'border' => 2,
    'vpadding' => 'auto',
    'hpadding' => 'auto',
    'fgcolor' => array(0,0,0),
    'bgcolor' => false, // No background color
    'module_width' => 1, // Width of a single module in points
    'module_height' => 1 // Height of a single module in points
);
// Calculate Y position so that the QR code appears above the footer
// Here we set it to 10mm above the footer margin
$qrHeight = 30; // Height of the QR code in mm
$y = 240; // Y position
$x = 15; // X position remains as desired
$w = 30;  // Width of the QR code in mm
$h = 30;  // Height of the QR code in mm
$config = require_once('contact/config.php');;
$logoPath = $config['logo_path'];
$link = $config['companyOfficialWebsite'];

// Define the content for the QR code using the appointment ID
$qrContent = $link . '/generate_pdf.php?app_id=' . $app_id;

// Add the logo at the top
$pdf->Image($logoPath, 15, 3, 70, 30, '', '', 'T', false, 300, '', false, false, 0, false, false, false);

// Write the QR code on the PDF
$pdf->write2DBarcode($qrContent, 'QRCODE,H', $x, $y, $w, $h, $style, 'N');

// Define additional content (this can be any HTML or plain text)
$additionalContent = '<p style="font-size: 10px; text-align: justify;"><strong>Scan this QR code to verify this document </strong> or use 
<strong>this unique ID: </strong> <b style="color: blue;">' . htmlentities($appointment->AppointmentNumber) . ' </b></p>';

// Calculate the starting X position for the additional content (e.g., to the right of the QR code)
$cellX = $x + 35; // 5mm padding from the QR code
$cellY = $y;         // Align it with the QR code's top
$cellWidth = 50;     // Adjust width as needed
$cellHeight = $h;    // Use the same height as the QR code

// Write the additional content cell next to the QR code
$pdf->writeHTMLCell($cellWidth, $cellHeight, $cellX, $cellY, $additionalContent, 0, 0, false, true, '', true);

// Output the PDF (D for download, I for inline display)
$pdf->Output(htmlentities($appointment->Name).' '. htmlentities($appointment->AppointmentDate). ' at '. htmlentities($appointment->AppointmentTime). ' ' .'appointment details.pdf', 'D');
?>
