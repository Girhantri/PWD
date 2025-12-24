<?php
include_once("koneksi.php");
require('pdf/fpdf.php');

$id = $_GET['id'];

$query = mysqli_query($con, "SELECT * FROM mahasiswa WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

// Buat object PDF
$pdf = new FPDF('P','mm','A4');
$pdf->AddPage();

// Judul
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'DATA MAHASISWA',0,1,'C');
$pdf->Ln(5);

// Isi
$pdf->SetFont('Arial','',12);

$pdf->Cell(50,8,'NIM',0,0);
$pdf->Cell(5,8,':',0,0);
$pdf->Cell(0,8,$data['nim'],0,1);

$pdf->Cell(50,8,'Nama',0,0);
$pdf->Cell(5,8,':',0,0);
$pdf->Cell(0,8,$data['nama'],0,1);

$pdf->Cell(50,8,'Jenis Kelamin',0,0);
$pdf->Cell(5,8,':',0,0);
$pdf->Cell(0,8,$data['jenis_kelamin'],0,1);

$pdf->Cell(50,8,'Alamat',0,0);
$pdf->Cell(5,8,':',0,0);
$pdf->MultiCell(0,8,$data['alamat']);

$pdf->Cell(50,8,'Tanggal Lahir',0,0);
$pdf->Cell(5,8,':',0,0);
$pdf->Cell(0,8,$data['tgl_lahir'],0,1);

// Output
$pdf->Output();
