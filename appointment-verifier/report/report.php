<?php
// report.php

// 1) Bootstrap your environment
require_once __DIR__ . '/../../../vendor/autoload.php';  // Composer autoload (FPDF & PhpSpreadsheet)
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

include '../../includes/dbconnection.php';
$connection = $dbh;
$config    = require_once __DIR__ . '/../../contact/config.php';

// 2) Read & validate inputs
$start   = $_GET['startdate'] ?? '';
$end     = $_GET['enddate']   ?? '';
$status  = $_GET['status']    ?? '';
$format  = strtolower($_GET['format'] ?? 'pdf');

$errors = [];
if (!strtotime($start)) $errors[] = 'Invalid start date.';
if (!strtotime($end))   $errors[] = 'Invalid end date.';
if (!in_array($status, ['pending','approved','canceled','rescheduled'], true)) {
    $errors[] = 'Invalid status.';
}
if (!in_array($format, ['pdf','excel'], true)) {
    $errors[] = 'Invalid format.';
}
if ($errors) {
    header('HTTP/1.1 400 Bad Request');
    echo implode("\n", $errors);
    exit;
}

// 3) Fetch filtered data
$sql = "
    SELECT
        ROW_NUMBER() OVER (ORDER BY ta.ID)    AS RowNum,
        ta.AppointmentNumber,
        ta.Name,
        CONCAT(d.Title, ' ', d.FullName)       AS DoctorName,
        s.Specialization,
        ta.Status,
        ta.AppointmentDate,
        COUNT(*) OVER ()                       AS TotalMatches
    FROM tblappointment ta
    INNER JOIN tbldoctor d
        ON ta.Doctor = d.ID
    INNER JOIN tblspecialization s
        ON d.SpecializationID = s.ID
    WHERE ta.Status = :status
        AND ta.AppointmentDate BETWEEN :start AND :end
    ORDER BY ta.ID
";
$stmt = $connection->prepare($sql);
$stmt->execute([
    ':status' => ucfirst($status),
    ':start'  => $start,
    ':end'    => $end
]);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 4a) PDF branch
if ($format === 'pdf') {
    // FPDF
    require_once __DIR__ . '/../../../vendor/fpdf/fpdf.php';

    class PDF extends FPDF {
        public $logo, $startDate, $endDate, $status;
        function Header() {
            // Logo + Title
            $this->Image($this->logo,10,6,50);
            $this->SetFont('Arial','B',14);
            $this->Cell(0,10, $this->status . ' Appointments Report',0,1,'C');
            // Date range
            $this->SetFont('Arial','',10);
            $this->SetX(-80);
            $this->Cell(70,5,"From: {$this->startDate}",0,1,'R');
            $this->SetX(-80);
            $this->Cell(70,5,"To:   {$this->endDate}",0,1,'R');
            // Line
            $y = $this->GetY()+2;
            $this->SetDrawColor(50,50,100);
            $this->Line(10,$y,$this->w-10,$y);
            $this->Ln(6);
        }
        function Footer() {
            $this->SetY(-20);
            $this->SetDrawColor(50,50,100);
            $y = $this->GetY();
            $this->Line(10,$y,$this->w-10,$y);
            $this->SetY(-20);
            $this->SetFont('Arial','B',10);
            $this->Cell(0,10,'Powered By NK solutions ',0,0,'C');
            $this->SetY(-15);
            $this->SetFont('Arial','I',8);
            $this->Cell(0,10,'Page '.$this->PageNo(),0,0,'C');
        }
        function Table($header, $data) {
            // widths
            $w = [10, 30, 63, 63, 50, 30, 30];
            // header
            $this->SetFont('','B');
            foreach($header as $i=>$col) {
                $this->Cell($w[$i], 7, $col, 1, 0, 'C', true);
            }
            $this->Ln();
            // data
            $this->SetFont('');
            foreach($data as $row) {
                $this->Cell($w[0], 8, $row['RowNum'], 1);
                $this->Cell($w[1], 8, $row['AppointmentNumber'], 1);
                $this->Cell($w[2], 8, $row['Name'], 1);
                $this->Cell($w[3], 8, $row['DoctorName'], 1);
                $this->Cell($w[4], 8, $row['Specialization'], 1);
                $this->Cell($w[5], 8, $row['Status'], 1);
                $this->Cell($w[5], 8, $row['AppointmentDate'], 1);
                $this->Ln(); 
            } 
        } 
    } 
 
    // instantiate
    $pdf = new PDF('L','mm','A4');
    $pdf->logo      = $config['logo_path'];
    $pdf->startDate = $start;
    $pdf->endDate   = $end;
    $pdf->status   = ucwords($status);
    $pdf->AddPage();
    $pdf->SetFont('Arial','',12);
    $pdf->SetFillColor(200,  220,  255);
    $pdf->Table(
        ['#', 'Appt No', 'Patient', 'Doctor', 'Specialization', 'Status', 'Appt Date'],
        $data
    );
    $pdf->Output('I','appointment_report.pdf');
    exit;
}

// 4b) Excel branch
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
// Header row
$sheet->fromArray(
    ['AppointmentNumber','Name','DoctorName','Specialization','Status','AppointmentDate'], 
    NULL, 
    'A1'
);
// Data rows
$rowNum = 2;
foreach ($data as $r) {
    $sheet->setCellValue("A{$rowNum}", $r['AppointmentNumber'])
          ->setCellValue("B{$rowNum}", $r['Name'])
          ->setCellValue("C{$rowNum}", $r['DoctorName'])
          ->setCellValue("D{$rowNum}", $r['Specialization'])
          ->setCellValue("E{$rowNum}", $r['Status'])
          ->setCellValue("F{$rowNum}", $r['AppointmentDate']);
    $rowNum++;
}
// Auto-size columns
foreach (range('A','F') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}
// Output
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="appointment_report.xlsx"');
$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
