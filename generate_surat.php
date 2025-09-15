<?php
require('vendor/autoload.php'); 
use FPDF;

$nama = 'Jeremiah Jacob Hartadhi';
$nim = '412022008';
$jumlah_ibadah = 10;
$tanggal = '24 November 2023'; // Pakai tanggal sesuai surat asli
$nomor_surat = '707/UKKW/UPS/XI/2023';
$tempat = 'Jakarta';

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetMargins(20, 15, 20);

// === LOGO UTAMA KIRI ATAS ===
$pdf->Image('ukrida-logo.png', 20, 10, 25);

// === LOGO BUNDAR KANAN ATAS ===
$pdf->Image('logo-kanan.png', 170, 10, 25); // Pastikan file ini ada

// === JUDUL UKRIDA ===
$pdf->SetFont('Arial', 'B', 16);
$pdf->SetXY(50, 15);
$pdf->Cell(0, 10, 'UKRIDA', 0, 1);
$pdf->SetFont('Arial', '', 11);
$pdf->SetX(50);
$pdf->Cell(0, 5, 'Universitas Kristen Krida Wacana', 0, 1);
$pdf->Ln(15);

// === SURAT KETERANGAN ===
$pdf->SetFont('Arial', 'BU', 12); // Underline judul
$pdf->Cell(0, 10, 'SURAT KETERANGAN', 0, 1, 'C');
$pdf->SetFont('Arial', '', 11);
$pdf->Cell(0, 7, "No. $nomor_surat", 0, 1, 'C');
$pdf->Ln(5);

// === ISI SURAT ===
$pdf->SetFont('Arial', '', 11);
$pdf->MultiCell(0, 7, "Kepala Unit Pengembangan Spiritualitas Ukrida dengan ini menerangkan bahwa mahasiswa yang ada di bawah ini :");
$pdf->Ln(3);

$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(30, 7, 'NAMA', 0, 0);
$pdf->SetFont('Arial', '', 11);
$pdf->Cell(3, 7, ':', 0, 0);
$pdf->Cell(0, 7, $nama, 0, 1);

$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(30, 7, 'NIM', 0, 0);
$pdf->SetFont('Arial', '', 11);
$pdf->Cell(3, 7, ':', 0, 0);
$pdf->Cell(0, 7, $nim, 0, 1);

$pdf->Ln(3);
$pdf->MultiCell(0, 7, "Telah mengikuti kegiatan Ibadah sivitas sebanyak $jumlah_ibadah kali sebagaimana yang ditentukan untuk melengkapi persyaratan mendaftar meja hijau.");
$pdf->Ln(3);
$pdf->MultiCell(0, 7, "Demikian surat keterangan ini dibuat dengan sebenarnya agar dapat digunakan sebagaimana mestinya.");
$pdf->Ln(15);

// === TANGGAL & TTD ===
$pdf->Cell(0, 7, "Dikeluarkan di  : $tempat", 0, 1, 'R');
$pdf->Cell(0, 7, "Pada tanggal    : $tanggal", 0, 1, 'R');
$pdf->Ln(5);
$pdf->Cell(0, 7, 'Ka. Unit Pengembangan Spiritualitas', 0, 1, 'R');
$pdf->Ln(5);

// === TTD ===
$pdf->Image('ttd.png', 145, $pdf->GetY(), 40); 
$pdf->Ln(20);

// === NAMA KEPALA UNIT ===
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 7, 'Yanny Yeski Mokorowu, S. Th., M. Hum.', 0, 1, 'R');
$pdf->Ln(10);

// === FOOTER KAMPUS ===
$pdf->SetFont('Arial', '', 8);
$pdf->SetY(-35);
$pdf->Cell(0, 5, 'Krida Wacana Christian University    |    ukrida.ac.id', 0, 1, 'C');
$pdf->Cell(0, 5, 'Campus 1: Jl. Tanjung Duren Raya No.4, West Jakarta    T: 021 - 566 6952    F: 021 - 566 6956', 0, 1, 'C');
$pdf->Cell(0, 5, 'Campus 2: Jl. Arjuna Utara No. 6, West Jakarta    T: 021 - 5694 2051    F: 021 - 5694 1731', 0, 1, 'C');
$pdf->Cell(0, 5, 'Campus 3: Kokan Permata Blok A No.6-8    Jl. Boulevard Bukit Gading Raya, Kelapa Gading – North Jakarta', 0, 1, 'C');
$pdf->Cell(0, 5, 'T: 021 - 294 59 100    F: 021 - 294 51 374', 0, 1, 'C');

// === OUTPUT ===
$pdf->Output('I', 'Surat_Keterangan_Ibadah.pdf');
