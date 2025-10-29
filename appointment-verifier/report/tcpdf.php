<?php
// Include TCPDF
require_once __DIR__ . '/../../contact/packages.php';
require_once $tcpdfPath;      // path to tcpdf.php
include '../../includes/dbconnection.php';
$connection = $dbh;
$config    = require_once __DIR__ . '/../../contact/config.php';

// Custom TCPDF class
class PDF extends TCPDF {
    public $startDate;
    public $endDate;

    // Page header
    public function Header() {
        global $config;
        // Logo
        $this->Image($config['logo_path'], 10, 6, 50, '', '', '', 'T', false, 300);

        // Title
        $this->SetFont('helvetica','B',14);
        $this->SetXY(0, 10);
        $this->Cell(0, 0, 'Pending Appointments Report', 0, 1, 'C');

        // Date range on the right
        $this->SetFont('helvetica','',10);
        $this->SetXY(0, 10);
        $this->Cell(0, 0, "From: {$this->startDate}    To: {$this->endDate}", 0, 1, 'R');

        // Separator line
        $y = $this->GetY() + 10;
        $this->SetDrawColor(50,50,100);
        $this->SetLineWidth(0.5);
        $this->Line(10, $y, $this->getPageWidth() - 10, $y);

        // Move below the line
        $this->Ln(6);
    }

    // Page footer
    public function Footer() {
        // Separator line above footer
        $y = $this->getPageHeight() - 25;
        $this->SetDrawColor(50,50,100);
        $this->SetLineWidth(0.5);
        $this->Line(10, $y, $this->getPageWidth() - 10, $y);

        // Footer text
        $this->SetY(-15);
        $this->SetFont('helvetica','B',10);
        $this->Cell(0, 5, 'Powered By NK Solutions', 0, 1, 'C');
        $this->SetFont('helvetica','I',8);
        $this->Cell(0, 5, 'Page '.$this->getAliasNumPage(), 0, 0, 'C');
    }

    // Colored table
    public function FancyTable($header, $data) {
        // Column widths
        $w = [40, 70, 60, 60, 30];

        // Header
        $this->SetFillColor(200,220,255);
        $this->SetTextColor(0);
        $this->SetDrawColor(50,50,100);
        $this->SetLineWidth(0.3);
        $this->SetFont('helvetica','B',10);
        $rowHeight = 8;
        foreach ($header as $i => $col) {
            $this->Cell($w[$i], $rowHeight, $col, 1, 0, 'C', 1);
        }
        $this->Ln();

        // Data rows
        $this->SetFillColor(255,255,255);
        $this->SetTextColor(0);
        $this->SetFont('helvetica','',9);
        $rowHeight = 10;
        foreach ($data as $row) {
            $this->Cell($w[0], $rowHeight, $row['AppointmentNumber'], 1);
            $this->Cell($w[1], $rowHeight, $row['Name'], 1);
            $this->Cell($w[2], $rowHeight, $row['Title'].' '.$row['FullName'], 1);
            $this->Cell($w[3], $rowHeight, $row['Specialization'], 1);
            $this->Cell($w[4], $rowHeight, $row['Status'], 1);
            $this->Ln();
        }
    }
}

// Fetch data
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

// Create PDF
$pdf = new PDF('L', 'mm', 'A4', true, 'UTF-8', false);
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('NK Solutions');
$pdf->SetTitle('Pending Appointments Report');
$pdf->SetMargins(10, 25, 10);
$pdf->SetHeaderMargin(10);
$pdf->SetFooterMargin(15);
$pdf->setPrintHeader(true);
$pdf->setPrintFooter(true);
$pdf->setFontSubsetting(false);

// Set date range (could pull from GET/POST as needed)
$pdf->startDate = date('Y-m-01');
$pdf->endDate   = date('Y-m-t');

$pdf->AddPage();

// Table
$header = ['Appointment No', 'Patient Name', 'Doctor Name', 'Specialization', 'Status'];
$pdf->FancyTable($header, $appointments);

// Output PDF
$pdf->Output('pending_appointments_report.pdf', 'I');
