<?php
session_start();
include 'config/koneksi.php';
require 'vendor/autoload.php'; // Untuk PHPWord dan QRCode

use PhpOffice\PhpWord\IOFactory;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

// Cek login dan peran kades
if (!isset($_SESSION['user_id']) || $_SESSION['peran'] !== 'kades') {
    header("Location: login.php");
    exit();
}

// Ambil ID pengajuan
$id = $_GET['id'] ?? 0;
$sql = "SELECT * FROM pengajuan WHERE id = :id AND status = 'Diverifikasi'";
$stmt = $conn->prepare($sql);
$stmt->execute([':id' => $id]);
$pengajuan = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pengajuan) {
    die("Pengajuan tidak ditemukan atau belum diverifikasi.");
}

// Fungsi untuk generate QR code dengan data autentik
function generateQRCode($data) {
    $qrCode = new QrCode(json_encode($data));
    $writer = new PngWriter();
    $result = $writer->write($qrCode);
    $qrPath = 'uploads/qr/' . uniqid() . '.png';
    if (!file_exists('uploads/qr')) {
        mkdir('uploads/qr', 0777, true);
    }
    file_put_contents($qrPath, $result->getString());
    return $qrPath;
}

// Data untuk QR code
$verificationData = [
    'id' => $pengajuan['id'],
    'kode' => $pengajuan['kode_pengajuan'],
    'tanggal' => date('Y-m-d H:i:s'),
    'hash' => hash('sha256', $pengajuan['id'] . $pengajuan['kode_pengajuan'] . time())
];
$qrPath = generateQRCode($verificationData);

// Load dokumen yang sudah ada di uploads/surat
$suratFile = $pengajuan['path_surat'];
if (empty($suratFile) || !file_exists($suratFile)) {
    die("Dokumen surat tidak ditemukan di uploads/surat.");
}

// Load dokumen menggunakan TemplateProcessor
try {
    $templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor($suratFile);
} catch (Exception $e) {
    die("Gagal memuat dokumen: " . $e->getMessage());
}

// Update placeholder jika ada (opsional, tergantung kebutuhan)
$templateProcessor->setValue('NAMA', $pengajuan['nama_lengkap']);
$templateProcessor->setValue('NIK', $pengajuan['nik']);
// Tambahkan placeholder lain jika diperlukan (misalnya tanda tangan digital)
$templateProcessor->setValue('TANGGAL_TTD', date('d-m-Y')); // Contoh: Tanggal tanda tangan

// Ganti ${BARCODE} dengan gambar QR code
$templateProcessor->setImageValue('BARCODE', ['path' => $qrPath, 'width' => 50, 'height' => 50]);

// Simpan kembali ke lokasi yang sama
try {
    $templateProcessor->saveAs($suratFile);
} catch (Exception $e) {
    die("Gagal menyimpan dokumen: " . $e->getMessage());
}

// Update status ke Selesai
$sql = "UPDATE pengajuan SET status = 'Selesai' WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->execute([':id' => $id]);

// Hapus QR temporer
unlink($qrPath);

header("Location: view_submission.php?id=$id");
exit();
?>