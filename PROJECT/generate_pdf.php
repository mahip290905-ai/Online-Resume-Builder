<?php
require('fpdf/fpdf.php');

$name = $_POST['name'];
$job_title = $_POST['job_title'];
$skills = $_POST['skills'];
$template_name = $_POST['template_name'];

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'Resume - ' . $template_name, 0, 1, 'C');
$pdf->Ln(10);

$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 10, 'Name: ' . $name, 0, 1);
$pdf->Cell(0, 10, 'Job Title: ' . $job_title, 0, 1);
$pdf->MultiCell(0, 10, 'Skills: ' . $skills);

$file_name = 'resume_' . strtolower(str_replace(' ', '_', $name)) . '.pdf';
$pdf->Output('D', $file_name);
?>