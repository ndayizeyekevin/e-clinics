<?php

// Include fpdf library
require_once __DIR__ . '/../../../vendor/fpdf/fpdf.php';
include('../../includes/dbconnection.php');
$connection = $dbh;
$config = require_once __DIR__ . '/../../contact/config.php';

class PDF extends FPDF {
    public $startDate;
    public $endDate;
    function Header() {
        global $config;
        $this->Image($config['logo_path'], 10, 2, 50);
        $this->SetFont('Arial','B',14);
        $this->Cell(0,10,'Pending Appointments Report',0,1,'C');
        // Add Start & End Dates on the right
        $this->SetFont('Arial','',10);
        $this->SetY(10); // Move up a bit
        $this->SetX(-100); // Align right (100mm from right edge)
        $this->MultiCell(90, 5, "From: " . $this->startDate . "\nTo: " . $this->endDate, 0, 'R');

        // Draw a line beneath the header:
        $y = $this->GetY()+4;                      // current Y position (just below title)
        $this->SetDrawColor(50,50,100);          // line color
        $this->SetLineWidth(0.5);                // thickness in mm
        $this->Line(10, $y, $this->w - 10, $y);  // from left margin to right margin
        $this->Ln(5);  
    }

    function Footer() {
        // Draw a line above the footer
        $this->SetY(-20);                        // position Y 25mm from bottom
        $this->SetDrawColor(50,50,100);
        $this->SetLineWidth(0.5);
        $this->Line(10, $this->GetY(), $this->w - 10, $this->GetY());

        $this->SetY(-15);
        $this->SetFont('Arial','B',10);
        $this->Cell(0,0,'Powered By NK Solutions',0,2,'C');
        $this->SetFont('Arial','I',8);
        $this->Cell(0,10,'Page '.$this->PageNo(),0,0,'C');
    }

    function FancyTable($header, $data) {
    // colors, line width and bold font for header
    $this->SetFillColor(200,220,255);
    $this->SetTextColor(0);
    $this->SetDrawColor(50,50,100);
    $this->SetLineWidth(.3);
    $this->SetFont('','B');

    // column widths
    $w = [40, 70, 60, 60, 30];

    // header
    $rowHeight = 8; // header row height
    foreach($header as $i => $col) {
        $this->Cell($w[$i], $rowHeight, $col, 1, 0, 'C', true);
    }
    $this->Ln();

    // reset colors and font for data rows
    $this->SetFillColor(255,255,255);
    $this->SetTextColor(0);
    $this->SetFont('');

    $rowHeight = 10; // taller for padding

    // data
    for($i = 1; $i <= 10; $i++){
    foreach($data as $row) {
        // each cell gets a full border (1) so rows are separated
        $this->Cell($w[0], $rowHeight, $row['AppointmentNumber'],          1);
        $this->Cell($w[1], $rowHeight, $row['Name'],                       1);
        $this->Cell($w[2], $rowHeight, $row['Title'].' '.$row['FullName'], 1);
        $this->Cell($w[3], $rowHeight, $row['Specialization'],             1);
        $this->Cell($w[4], $rowHeight, $row['Status'],                     1);
        $this->Ln();
    }
}
}

        
}

try {
    $stmt = $connection->prepare("
        SELECT 
            ta.AppointmentNumber, 
            ta.Name, 
            d.Title, 
            d.FullName, 
            s.Specialization, 
            ta.Status
        FROM tblappointment AS ta
        INNER JOIN tbldoctor AS d ON ta.Doctor = d.ID
        INNER JOIN tblspecialization AS s ON d.SpecializationID = s.ID
        WHERE LOWER(ta.Status) = 'pending'
        ORDER BY ta.ID
    ");
    $stmt->execute();
    $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $pdf = new PDF('L','mm','A4');
    $pdf->startDate = '2024-05-01';  // You can get these from GET/POST/DB too          
    $pdf->endDate   = '2024-05-31';
    $pdf->SetFont('Arial','',12);
    $pdf->AddPage();

    $header = ['Appointment No', 'Patient Name', 'Doctor Name', 'Specialization', 'Status'];
    $pdf->FancyTable($header, $appointments);
    $pdf->Output('pending_appointments_report.pdf', 'I');

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
