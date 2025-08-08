<?php
include 'config/koneksi.php';
require 'vendor/autoload.php'; // Load PHPWord

// Fungsi untuk mengonversi bulan ke angka Romawi
function monthToRoman($month) {
    $roman = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
    return $roman[$month - 1];
}

// Fungsi untuk memformat tanggal dalam bahasa Indonesia
function formatTanggalIndonesia($date, $lokasi = 'Sindangsuka') {
    $months = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];
    $dateObj = new DateTime($date);
    $day = $dateObj->format('d');
    $month = $months[(int)$dateObj->format('m')];
    $year = $dateObj->format('Y');
    return "$lokasi, $day $month $year";
}

// Proses pengajuan surat
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari form
    $jenis_surat = $_POST['letter_type'] ?? '';
    $nama_lengkap = $_POST['full_name'] ?? '';
    $nik = $_POST['nik'] ?? '';
    $nomor_telepon = $_POST['phone'] ?? '';
    $jabatan = $_POST['jabatan'] ?? '';
    $birth_place_date = $_POST['birth_place_date'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $occupation = $_POST['occupation'] ?? '';
    $marital_status = $_POST['marital_status'] ?? '';
    $address = $_POST['address'] ?? '';
    $religion = $_POST['religion'] ?? '';
    // Field untuk kematian
    $hari_kematian = $_POST['hari_kematian'] ?? '';
    $tanggal_kematian = $_POST['tanggal_kematian'] ?? '';
    $pukul_kematian = $_POST['pukul_kematian'] ?? '';
    $tempat_kematian = $_POST['tempat_kematian'] ?? '';
    $penyebab_kematian = $_POST['penyebab_kematian'] ?? '';
    $nama_md = $_POST['nama_md'] ?? '';
    $gender_md = $_POST['gender_md'] ?? '';
    $religion_md = $_POST['religion_md'] ?? '';
    $alamat_singkat = $_POST['alamat_singkat'] ?? '';
    $rt = $_POST['rt'] ?? '';
    $rw = $_POST['rw'] ?? '';
    $desa = $_POST['desa'] ?? '';
    $kecamatan = $_POST['kecamatan'] ?? '';
    $kabupaten = $_POST['kabupaten'] ?? '';
    $provinsi = $_POST['provinsi'] ?? '';
    $nama_pelapor = $_POST['nama_pelapor'] ?? '';
    $usia_pelapor = $_POST['usia_pelapor'] ?? '';
    $alamat_pelapor = $_POST['alamat_pelapor'] ?? '';
    $hubungan_pelapor = $_POST['hubungan_pelapor'] ?? '';

    // Validasi input wajib
    // if (empty($jenis_surat) || empty($nama_lengkap) || empty($nik)) {
    //     die("Error: Harap lengkapi semua kolom wajib.");
    // }

    // Validasi field tambahan untuk domisili
    if ($jenis_surat === 'domisili' && (empty($birth_place_date) || empty($gender) || empty($occupation) || empty($marital_status) || empty($address))) {
        die("Error: Harap lengkapi semua field untuk surat domisili.");
    }

    // Validasi field tambahan untuk SKU
    if ($jenis_surat === 'sku' && (empty($nama_lengkap) || empty($jabatan) || empty($address))) {
        die("Error: Harap lengkapi semua field untuk surat SKU.");
    }

    // Validasi field tambahan untuk SKCK
    if ($jenis_surat === 'skck' && (empty($birth_place_date) || empty($gender) || empty($marital_status) || empty($religion) || empty($occupation) || empty($address))) {
        die("Error: Harap lengkapi semua field untuk surat SKCK.");
    }

    // Validasi field tambahan untuk kematian
    if ($jenis_surat === 'kematian' && (empty($hari_kematian) || empty($tanggal_kematian) || empty($pukul_kematian) || empty($tempat_kematian) || empty($penyebab_kematian) || empty($nama_md) || empty($gender_md) || empty($religion_md) || empty($alamat_singkat) || empty($rt) || empty($rw) || empty($desa) || empty($kecamatan) || empty($kabupaten) || empty($provinsi) || empty($nama_pelapor) || empty($usia_pelapor) || empty($alamat_pelapor) || empty($hubungan_pelapor))) {
        die("Error: Harap lengkapi semua field untuk surat kematian.");
    }

    // Validasi file upload
    $allowed_types = ['image/jpeg', 'image/png', 'application/pdf'];
    $max_file_size = 5 * 1024 * 1024; // 5MB
    $upload_dir = "uploads/";
    
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    // Validasi KTP
    if (!isset($_FILES['ktp']) || $_FILES['ktp']['error'] !== UPLOAD_ERR_OK) {
        die("Error: Harap unggah berkas KTP.");
    }
    if (!in_array($_FILES['ktp']['type'], $allowed_types) || $_FILES['ktp']['size'] > $max_file_size) {
        die("Error: Berkas KTP tidak valid atau terlalu besar.");
    }

    // Validasi KK
    if (!isset($_FILES['kk']) || $_FILES['kk']['error'] !== UPLOAD_ERR_OK) {
        die("Error: Harap unggah berkas KK.");
    }
    if (!in_array($_FILES['kk']['type'], $allowed_types) || $_FILES['kk']['size'] > $max_file_size) {
        die("Error: Berkas KK tidak valid atau terlalu besar.");
    }

    // Generate kode pengajuan
    $kode_pengajuan = 'SURAT' . date('Y') . str_pad(rand(1, 9999), 5, '0', STR_PAD_LEFT);
    
    // Generate nomor surat untuk domisili
    $nomor_surat = '';
    if ($jenis_surat === 'domisili') {
        $month_roman = monthToRoman(date('n'));
        $nomor_urut = str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
        $year = date('Y');
        $nomor_surat = "474.2004/$month_roman/$nomor_urut/$year";
    }

    // Generate nomor registrasi untuk SKU
    $nomor_registrasi = '';
    if ($jenis_surat === 'sku') {
        $nomor_urut = str_pad(rand(1, 99), 2, '0', STR_PAD_LEFT);
        $nomor_registrasi = "474/$nomor_urut-DES";
    }

    // Generate nomor surat untuk SKCK
    if ($jenis_surat === 'skck') {
        $month_roman = monthToRoman(date('n'));
        $nomor_urut = str_pad(rand(1, 99), 2, '0', STR_PAD_LEFT);
        $year = date('Y');
        $nomor_surat = "474.4/I/$month_roman/$nomor_urut/Ds.$year";
    }

    // Generate nomor surat untuk kematian
    if ($jenis_surat === 'kematian') {
        $month_roman = monthToRoman(date('n'));
        $nomor_urut = str_pad(rand(1, 99), 2, '0', STR_PAD_LEFT);
        $year = date('Y');
        $nomor_surat = "400.12.3.1/2/$month_roman/$nomor_urut/$year";
    }

    // Generate tanggal surat
    $tanggal_surat = $jenis_surat === 'kematian' ? formatTanggalIndonesia(date('Y-m-d'), 'Garut') : formatTanggalIndonesia(date('Y-m-d'));
    
    // Proses upload file
    $berkas_ktp = $upload_dir . time() . '_' . basename($_FILES['ktp']['name']);
    $berkas_kk = $upload_dir . time() . '_' . basename($_FILES['kk']['name']);
    
    if (!move_uploaded_file($_FILES['ktp']['tmp_name'], $berkas_ktp) || 
        !move_uploaded_file($_FILES['kk']['tmp_name'], $berkas_kk)) {
        die("Error: Gagal mengunggah berkas.");
    }
    
    $sql = "INSERT INTO pengajuan (kode_pengajuan, jenis_surat, nama_lengkap, nik, nomor_telepon, berkas_ktp, berkas_kk, status, tanggal_pengajuan, birth_place_date, gender, occupation, marital_status, address, jabatan, agama, hari_kematian, tanggal_kematian, pukul_kematian, tempat_kematian, penyebab_kematian, nama_md, gender_md, religion_md, alamat_singkat, rt, rw, desa, kecamatan, kabupaten, provinsi, nama_pelapor, usia_pelapor, alamat_pelapor, hubungan_pelapor, path_surat)
        VALUES (:kode_pengajuan, :jenis_surat, :nama_lengkap, :nik, :nomor_telepon, :berkas_ktp, :berkas_kk, 'Masuk', NOW(), :birth_place_date, :gender, :occupation, :marital_status, :address, :jabatan, :agama, :hari_kematian, :tanggal_kematian, :pukul_kematian, :tempat_kematian, :penyebab_kematian, :nama_md, :gender_md, :religion_md, :alamat_singkat, :rt, :rw, :desa, :kecamatan, :kabupaten, :provinsi, :nama_pelapor, :usia_pelapor, :alamat_pelapor, :hubungan_pelapor, :path_surat)";

    try {
        $stmt = $conn->prepare($sql);
        $params = [
            ':kode_pengajuan' => $kode_pengajuan,
            ':jenis_surat' => $jenis_surat,
            ':nama_lengkap' => $nama_lengkap,
            ':nik' => $nik,
            ':nomor_telepon' => $nomor_telepon,
            ':berkas_ktp' => $berkas_ktp,
            ':berkas_kk' => $berkas_kk,
            ':birth_place_date' => $birth_place_date,
            ':gender' => $gender,
            ':occupation' => $occupation,
            ':marital_status' => $marital_status,
            ':address' => $address,
            ':jabatan' => $jabatan,
            ':agama' => $religion,
            ':hari_kematian' => $hari_kematian,
            ':tanggal_kematian' => $tanggal_kematian,
            ':pukul_kematian' => $pukul_kematian,
            ':tempat_kematian' => $tempat_kematian,
            ':penyebab_kematian' => $penyebab_kematian,
            ':nama_md' => $nama_md,
            ':gender_md' => $gender_md,
            ':religion_md' => $religion_md,
            ':alamat_singkat' => $alamat_singkat,
            ':rt' => $rt,
            ':rw' => $rw,
            ':desa' => $desa,
            ':kecamatan' => $kecamatan,
            ':kabupaten' => $kabupaten,
            ':provinsi' => $provinsi,
            ':nama_pelapor' => $nama_pelapor,
            ':usia_pelapor' => $usia_pelapor,
            ':alamat_pelapor' => $alamat_pelapor,
            ':hubungan_pelapor' => $hubungan_pelapor,
            ':path_surat' => ''
        ];
        $stmt->execute($params);
        
        // Generate DOCX berdasarkan jenis surat
        $path_surat = '';
        if ($jenis_surat === 'domisili') {
            $path_surat = generateDomisiliDocx($kode_pengajuan, $nama_lengkap, $birth_place_date, $nik, $gender, $occupation, $marital_status, $address, $nomor_surat, $tanggal_surat);
        } elseif ($jenis_surat === 'sku') {
            $path_surat = generateSKUDocx($kode_pengajuan, $nama_lengkap, $jabatan, $address, $nomor_registrasi, $tanggal_surat);
        } elseif ($jenis_surat === 'skck') {
            $path_surat = generateSKCKDocx($kode_pengajuan, $nama_lengkap, $nik, $birth_place_date, $gender, $marital_status, $religion, $occupation, $address, $nomor_surat, $tanggal_surat);
        } elseif ($jenis_surat === 'kematian') {
            $path_surat = generateKematianDocx($kode_pengajuan, $hari_kematian, $tanggal_kematian, $pukul_kematian, $tempat_kematian, $penyebab_kematian, $nama_md, $gender_md, $religion_md, $alamat_singkat, $rt, $rw, $desa, $kecamatan, $kabupaten, $provinsi, $nama_pelapor, $usia_pelapor, $alamat_pelapor, $hubungan_pelapor, $nomor_surat, $tanggal_surat);
        }
        
        if ($path_surat) {
            // Update path_surat di database
            $update_sql = "UPDATE pengajuan SET path_surat = :path_surat WHERE kode_pengajuan = :kode_pengajuan";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->execute([':path_surat' => $path_surat, ':kode_pengajuan' => $kode_pengajuan]);
        }
        
        // Redirect dengan pesan sukses
        header("Location: ajukan.php?success=1&tracking_code=$kode_pengajuan");
        exit();
    } catch(PDOException $e) {
        die("Error: Gagal menyimpan pengajuan: " . $e->getMessage());
    }
} else {
    die("Error: Metode pengajuan tidak valid.");
}

/**
 * Fungsi untuk generate DOCX surat domisili dari template
 */
function generateDomisiliDocx($kode_pengajuan, $nama_lengkap, $birth_place_date, $nik, $gender, $occupation, $marital_status, $address, $nomor_surat, $tanggal_surat) {
    $templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor('templates/Surat Domisili.docx');
    
    $templateProcessor->setValue('NAMA_LENGKAP', $nama_lengkap);
    $templateProcessor->setValue('TEMPAT_TANGGAL_LAHIR', $birth_place_date);
    $templateProcessor->setValue('NIK', $nik);
    $templateProcessor->setValue('JENIS_KELAMIN', $gender);
    $templateProcessor->setValue('PEKERJAAN', $occupation);
    $templateProcessor->setValue('STATUS_PERKAWINAN', $marital_status);
    $templateProcessor->setValue('ALAMAT', $address);
    $templateProcessor->setValue('KODE_PENGAJUAN', $kode_pengajuan);
    $templateProcessor->setValue('NOMOR_SURAT', $nomor_surat);
    $templateProcessor->setValue('TANGGAL_SURAT', $tanggal_surat);
    
    $surat_dir = 'uploads/surat/';
    if (!file_exists($surat_dir)) {
        mkdir($surat_dir, 0777, true);
    }
    $path = $surat_dir . 'Surat_Domisili_' . $kode_pengajuan . '.docx';
    $templateProcessor->saveAs($path);
    
    return $path;
}

/**
 * Fungsi untuk generate DOCX surat SKU dari template
 */
function generateSKUDocx($kode_pengajuan, $nama_lengkap, $jabatan, $address, $nomor_registrasi, $tanggal_surat) {
    $templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor('templates/Surat S_K_U.docx');
    
    $templateProcessor->setValue('NAMA_LENGKAP', $nama_lengkap);
    $templateProcessor->setValue('JABATAN', $jabatan);
    $templateProcessor->setValue('ALAMAT', $address);
    $templateProcessor->setValue('KODE_PENGAJUAN', $kode_pengajuan);
    $templateProcessor->setValue('NOMOR_REGISTRASI', $nomor_registrasi);
    $templateProcessor->setValue('TANGGAL_SURAT', $tanggal_surat);
    
    $surat_dir = 'Uploads/surat/';
    if (!file_exists($surat_dir)) {
        mkdir($surat_dir, 0777, true);
    }
    $path = $surat_dir . 'Surat_SKU_' . $kode_pengajuan . '.docx';
    $templateProcessor->saveAs($path);
    
    return $path;
}

/**
 * Fungsi untuk generate DOCX surat SKCK dari template
 */
function generateSKCKDocx($kode_pengajuan, $nama_lengkap, $nik, $birth_place_date, $gender, $marital_status, $religion, $occupation, $address, $nomor_surat, $tanggal_surat) {
    $templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor('templates/Surat SKCK.docx');
    
    $templateProcessor->setValue('NAMA_LENGKAP', $nama_lengkap);
    $templateProcessor->setValue('NIK', $nik);
    $templateProcessor->setValue('TEMPAT_TANGGAL_LAHIR', $birth_place_date);
    $templateProcessor->setValue('JENIS_KELAMIN', $gender);
    $templateProcessor->setValue('STATUS_PERKAWINAN', $marital_status);
    $templateProcessor->setValue('AGAMA', $religion);
    $templateProcessor->setValue('PEKERJAAN', $occupation);
    $templateProcessor->setValue('ALAMAT', $address);
    $templateProcessor->setValue('KODE_PENGAJUAN', $kode_pengajuan);
    $templateProcessor->setValue('NOMOR_SURAT', $nomor_surat);
    $templateProcessor->setValue('TANGGAL_SURAT', $tanggal_surat);
    
    $surat_dir = 'Uploads/surat/';
    if (!file_exists($surat_dir)) {
        mkdir($surat_dir, 0777, true);
    }
    $path = $surat_dir . 'Surat_SKCK_' . $kode_pengajuan . '.docx';
    $templateProcessor->saveAs($path);
    
    return $path;
}

/**
 * Fungsi untuk generate DOCX surat kematian dari template
 */
function generateKematianDocx($kode_pengajuan, $hari_kematian, $tanggal_kematian, $pukul_kematian, $tempat_kematian, $penyebab_kematian, $nama_md, $gender_md, $religion_md, $alamat_singkat, $rt, $rw, $desa, $kecamatan, $kabupaten, $provinsi, $nama_pelapor, $usia_pelapor, $alamat_pelapor, $hubungan_pelapor, $nomor_surat, $tanggal_surat) {
    $templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor('templates/SURAT Kematian.docx');
    
    $templateProcessor->setValue('HARI', $hari_kematian);
    $templateProcessor->setValue('TANGGAL', $tanggal_kematian);
    $templateProcessor->setValue('PUKUL', $pukul_kematian);
    $templateProcessor->setValue('TEMPAT', $tempat_kematian);
    $templateProcessor->setValue('KARENA', $penyebab_kematian);
    $templateProcessor->setValue('NAMA_MD', $nama_md);
    $templateProcessor->setValue('JENIS_KELAMIN', $gender_md);
    $templateProcessor->setValue('AGAMA', $religion_md);
    $templateProcessor->setValue('ALAMAT_SINGKAT', $alamat_singkat);
    $templateProcessor->setValue('RT', $rt);
    $templateProcessor->setValue('RW', $rw);
    $templateProcessor->setValue('DESA', $desa);
    $templateProcessor->setValue('KECAMATAN', $kecamatan);
    $templateProcessor->setValue('KABUPATEN', $kabupaten);
    $templateProcessor->setValue('PROVINSI', $provinsi);
    $templateProcessor->setValue('PELAPOR', $nama_pelapor);
    $templateProcessor->setValue('USIA', $usia_pelapor);
    $templateProcessor->setValue('ALAMAT_PELAPOR', $alamat_pelapor);
    $templateProcessor->setValue('HUBUNGAN', $hubungan_pelapor);
    $templateProcessor->setValue('KODE_PENGAJUAN', $kode_pengajuan);
    $templateProcessor->setValue('NOMOR_SURAT', $nomor_surat);
    $templateProcessor->setValue('TANGGAL_SURAT', $tanggal_surat);
    
    $surat_dir = 'uploads/surat/';
    if (!file_exists($surat_dir)) {
        mkdir($surat_dir, 0777, true);
    }
    $path = $surat_dir . 'Surat_Kematian_' . $kode_pengajuan . '.docx';
    $templateProcessor->saveAs($path);
    
    return $path;
}
?>