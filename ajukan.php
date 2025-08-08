<?php
include 'config/koneksi.php';

function getStatusIcon($status) {
    $status = strtolower($status);
    switch ($status) {
        case 'masuk':
            return ['📥', 'border-secondary'];
        case 'diverifikasi':
            return ['🔍', 'border-info'];
        case 'menunggu tanda tangan':
            return ['✍️', 'border-warning'];
        case 'selesai':
            return ['✅', 'border-success'];
        case 'ditolak':
            return ['❌', 'border-danger'];
        default:
            return ['ℹ️', 'border-secondary'];
    }
}

// Proses pencarian kode pengajuan
$status_message = '';
$download_link = '';
$kode_pengajuan = $_GET['tracking_code'] ?? '';

if (!empty($kode_pengajuan)) {
    $sql = "SELECT kode_pengajuan, jenis_surat, nama_lengkap, status, tanggal_pengajuan
            FROM pengajuan
            WHERE kode_pengajuan = :kode_pengajuan";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':kode_pengajuan' => $kode_pengajuan]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($result) {
        $icon = getStatusIcon($result['status']);
        $status = $result['status'];
        
        $status_message = "
            <div class='card border-0 shadow-sm {$icon[1]} mb-4'>
                <div class='card-body'>
                    <div class='d-flex align-items-center mb-3'>
                        <span class='fs-3 me-2'>{$icon[0]}</span>
                        <h5 class='card-title mb-0'>Status: <strong>$status</strong></h5>
                    </div>
                    <div class='row g-3'>
                        <div class='col-md-6'>
                            <p class='mb-1'><small class='text-muted'>Kode Pengajuan</small></p>
                            <p class='fw-bold mb-0'>{$result['kode_pengajuan']}</p>
                        </div>
                        <div class='col-md-6'>
                            <p class='mb-1'><small class='text-muted'>Jenis Surat</small></p>
                            <p class='fw-bold mb-0'>{$result['jenis_surat']}</p>
                        </div>
                        <div class='col-md-6'>
                            <p class='mb-1'><small class='text-muted'>Nama Lengkap</small></p>
                            <p class='fw-bold mb-0'>{$result['nama_lengkap']}</p>
                        </div>
                        <div class='col-md-6'>
                            <p class='mb-1'><small class='text-muted'>Tanggal Pengajuan</small></p>
                            <p class='fw-bold mb-0'>{$result['tanggal_pengajuan']}</p>
                        </div>
                    </div>
                </div>
            </div>
        ";
    
        if ($status == 'Selesai') {
            $download_link = "<a href='download_surat.php?kode=$kode_pengajuan' class='btn btn-success w-100 mb-3'><i class='bi bi-file-earmark-pdf me-2'></i>Unduh Surat (Docx)</a>";
        }
    } else {
        $status_message = "<div class='alert alert-danger shadow-sm border-0'><i class='bi bi-exclamation-circle me-2'></i>Kode pengajuan <strong>$kode_pengajuan</strong> tidak ditemukan.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Permohonan Surat Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }
        
        .hero-section {
            background: linear-gradient(135deg, #2c3e50 0%, #2c3e50 100%);
            padding: 4rem 0;
            margin-bottom: 2rem;
            color: white;
        }

        .form-container {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.08);
            transition: transform 0.2s;
        }

        .form-control, .form-select {
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
            border: 1px solid #e5e7eb;
            transition: all 0.2s;
        }

        .form-control:focus, .form-select:focus {
            border-color: #2c3e50;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 500;
            transition: all 0.2s;
        }

        .btn-primary {
            background: #2c3e50;
            border: none;
        }

        .card {
            border-radius: 1rem;
            transition: all 0.2s;
        }

        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 2rem;
            font-size: 0.875rem;
            font-weight: 500;
        }

        @media (min-width: 768px) {
            .form-layout {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <div class="hero-section">
        <div class="container text-center">
            <h1 class="display-4 fw-bold mb-3">Layanan Surat Online</h1>
            <p class="lead mb-0">Ajukan dan pantau status surat Anda secara digital</p>
        </div>
    </div>

    <div class="container py-4">
        <div class="form-layout">
            <!-- Formulir Pengajuan -->
            <div class="form-container p-4">
                <h2 class="h3 text-center mb-4">Formulir Pengajuan Surat</h2>

                <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
                    <div class="alert alert-success border-0 shadow-sm">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        Pengajuan berhasil! Kode pengajuan Anda: <strong><?php echo htmlspecialchars($_GET['tracking_code']); ?></strong>
                    </div>
                <?php endif;?>

                <form action="proses_pengajuan.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-4">
                        <label for="letter_type" class="form-label">Jenis Surat</label>
                        <select class="form-select" id="letter_type" name="letter_type" required>
                            <option value="">Pilih Jenis Surat</option>
                            <option value="domisili">Surat Keterangan Domisili</option>
                            <option value="sku">Surat SKU</option>
                            <option value="kematian">Surat Keterangan Kematian</option>
                            <option value="skck">Surat SKCK</option>
                        </select>
                    </div>

                    <!-- Bagian field dinamis -->
                    <div id="dynamic_fields"></div>

                    <div class="mb-4">
                        <label for="ktp" class="form-label">Upload KTP</label>
                        <input type="file" class="form-control" id="ktp" name="ktp" accept=".pdf,.jpg,.png" required>
                    </div>

                    <div class="mb-4">
                        <label for="kk" class="form-label">Upload KK</label>
                        <input type="file" class="form-control" id="kk" name="kk" accept=".pdf,.jpg,.png" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100" id="submit_button" disabled>
                        <i class="bi bi-send me-2"></i>Ajukan Surat
                    </button>
                </form>
            </div>

            <!-- Status Pengajuan -->
            <div class="form-container p-4">
                <h3 class="h3 text-center mb-4">Cek Status Pengajuan</h3>
                <form action="" method="GET">
                    <div class="mb-4">
                        <label for="tracking_code" class="form-label">Kode Tracking</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-search"></i></span>
                            <input type="text" class="form-control" id="tracking_code" name="tracking_code"
                                   value="<?php echo htmlspecialchars($kode_pengajuan); ?>" 
                                   placeholder="Contoh: SURAT20250012" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-arrow-right-circle me-2"></i>Cek Status
                    </button>
                </form>

                <?php if (!empty($status_message)): ?>
                    <div class="mt-4">
                        <?php echo $status_message; ?>
                        <?php echo $download_link; ?>
                    </div>
                <?php endif;?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
document.getElementById('letter_type').addEventListener('change', function() {
    const type = this.value;
    const dynamicFields = document.getElementById('dynamic_fields');
    const submitButton = document.getElementById('submit_button');
    
    // Aktifkan atau nonaktifkan tombol berdasarkan pilihan
    submitButton.disabled = type === '';
    
    dynamicFields.innerHTML = '';

    if (type === 'domisili') {
        dynamicFields.innerHTML = `
            <div class="mb-4">
                <label for="full_name" class="form-label">Nama</label>
                <input type="text" class="form-control" id="full_name" name="full_name" required>
            </div>
            <div class="mb-4">
                <label for="birth_place_date" class="form-label">Tempat, Tanggal Lahir</label>
                <input type="text" class="form-control" id="birth_place_date" name="birth_place_date" required>
            </div>
            <div class="mb-4">
                <label for="nik" class="form-label">No NIK</label>
                <input type="text" class="form-control" id="nik" name="nik" required>
            </div>
            <div class="mb-4">
                <label for="gender" class="form-label">Jenis Kelamin</label>
                <select class="form-select" id="gender" name="gender" required>
                    <option value="">Pilih</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>
            <div class="mb-4">
                <label for="occupation" class="form-label">Pekerjaan</label>
                <input type="text" class="form-control" id="occupation" name="occupation" required>
            </div>
            <div class="mb-4">
                <label for="marital_status" class="form-label">Status Perkawinan</label>
                <select class="form-select" id="marital_status" name="marital_status" required>
                    <option value="">Pilih</option>
                    <option value="Belum Kawin">Belum Kawin</option>
                    <option value="Kawin">Kawin</option>
                    <option value="Cerai">Cerai</option>
                </select>
            </div>
            <div class="mb-4">
                <label for="address" class="form-label">Alamat</label>
                <textarea class="form-control" id="address" name="address" required></textarea>
            </div>
        `;
    } else if (type === 'sku') {
        dynamicFields.innerHTML = `
            <div class="mb-4">
                <label for="full_name" class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control" id="full_name" name="full_name" required>
            </div>
            <div class="mb-4">
                <label for="jabatan" class="form-label">Jabatan</label>
                <input type="text" class="form-control" id="jabatan" name="jabatan" required>
            </div>
            <div class="mb-4">
                <label for="address" class="form-label">Alamat</label>
                <textarea class="form-control" id="address" name="address" required></textarea>
            </div>
            <div class="mb-4">
                <label for="nik" class="form-label">NIK</label>
                <input type="text" class="form-control" id="nik" name="nik" required>
            </div>
        `;
    } else if (type === 'skck') {
        dynamicFields.innerHTML = `
            <div class="mb-4">
                <label for="full_name" class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control" id="full_name" name="full_name" required>
            </div>
            <div class="mb-4">
                <label for="nik" class="form-label">No NIK</label>
                <input type="text" class="form-control" id="nik" name="nik" required>
            </div>
            <div class="mb-4">
                <label for="birth_place_date" class="form-label">Tempat, Tanggal Lahir</label>
                <input type="text" class="form-control" id="birth_place_date" name="birth_place_date" required>
            </div>
            <div class="mb-4">
                <label for="gender" class="form-label">Jenis Kelamin</label>
                <select class="form-select" id="gender" name="gender" required>
                    <option value="">Pilih</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>
            <div class="mb-4">
                <label for="marital_status" class="form-label">Status Perkawinan</label>
                <select class="form-select" id="marital_status" name="marital_status" required>
                    <option value="">Pilih</option>
                    <option value="Belum Kawin">Belum Kawin</option>
                    <option value="Kawin">Kawin</option>
                    <option value="Cerai">Cerai</option>
                </select>
            </div>
            <div class="mb-4">
                <label for="religion" class="form-label">Agama</label>
                <select class="form-select" id="religion" name="religion" required>
                    <option value="">Pilih</option>
                    <option value="Islam">Islam</option>
                    <option value="Kristen">Kristen</option>
                    <option value="Katolik">Katolik</option>
                    <option value="Hindu">Hindu</option>
                    <option value="Buddha">Buddha</option>
                    <option value="Konghucu">Konghucu</option>
                </select>
            </div>
            <div class="mb-4">
                <label for="occupation" class="form-label">Pekerjaan</label>
                <input type="text" class="form-control" id="occupation" name="occupation" required>
            </div>
            <div class="mb-4">
                <label for="address" class="form-label">Alamat</label>
                <textarea class="form-control" id="address" name="address" required></textarea>
            </div>
        `;
    } else if (type === 'kematian') {
        dynamicFields.innerHTML = `
            <h5 class="mb-3">Informasi Kematian</h5>
            <div class="mb-4">
                <label for="hari_kematian" class="form-label">Hari Kematian</label>
                <select class="form-select" id="hari_kematian" name="hari_kematian" required>
                    <option value="">Pilih</option>
                    <option value="Senin">Senin</option>
                    <option value="Selasa">Selasa</option>
                    <option value="Rabu">Rabu</option>
                    <option value="Kamis">Kamis</option>
                    <option value="Jumat">Jumat</option>
                    <option value="Sabtu">Sabtu</option>
                    <option value="Minggu">Minggu</option>
                </select>
            </div>
            <div class="mb-4">
                <label for="tanggal_kematian" class="form-label">Tanggal Kematian</label>
                <input type="text" class="form-control" id="tanggal_kematian" name="tanggal_kematian" placeholder="Contoh: 14 Juli 2025" required>
            </div>
            <div class="mb-4">
                <label for="pukul_kematian" class="form-label">Pukul Kematian</label>
                <input type="text" class="form-control" id="pukul_kematian" name="pukul_kematian" placeholder="Contoh: 14:30 WIB" required>
            </div>
            <div class="mb-4">
                <label for="tempat_kematian" class="form-label">Tempat Kematian</label>
                <input type="text" class="form-control" id="tempat_kematian" name="tempat_kematian" required>
            </div>
            <div class="mb-4">
                <label for="penyebab_kematian" class="form-label">Penyebab Kematian</label>
                <input type="text" class="form-control" id="penyebab_kematian" name="penyebab_kematian" required>
            </div>
            <h5 class="mb-3">Informasi Almarhum/Almarhumah</h5>
            <div class="mb-4">
                <label for="nama_md" class="form-label">Nama Almarhum/Almarhumah</label>
                <input type="text" class="form-control" id="nama_md" name="nama_md" required>
            </div>
            <div class="mb-4">
                <label for="gender_md" class="form-label">Jenis Kelamin</label>
                <select class="form-select" id="gender_md" name="gender_md" required>
                    <option value="">Pilih</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>
            <div class="mb-4">
                <label for="religion_md" class="form-label">Agama</label>
                <select class="form-select" id="religion_md" name="religion_md" required>
                    <option value="">Pilih</option>
                    <option value="Islam">Islam</option>
                    <option value="Kristen">Kristen</option>
                    <option value="Katolik">Katolik</option>
                    <option value="Hindu">Hindu</option>
                    <option value="Buddha">Buddha</option>
                    <option value="Konghucu">Konghucu</option>
                </select>
            </div>
            <div class="mb-4">
                <label for="alamat_singkat" class="form-label">Alamat Singkat</label>
                <input type="text" class="form-control" id="alamat_singkat" name="alamat_singkat" required>
            </div>
            <div class="mb-4 row">
                <div class="col-md-6">
                    <label for="rt" class="form-label">RT</label>
                    <input type="text" class="form-control" id="rt" name="rt" required>
                </div>
                <div class="col-md-6">
                    <label for="rw" class="form-label">RW</label>
                    <input type="text" class="form-control" id="rw" name="rw" required>
                </div>
            </div>
            <div class="mb-4">
                <label for="desa" class="form-label">Desa/Kelurahan</label>
                <input type="text" class="form-control" id="desa" name="desa" required>
            </div>
            <div class="mb-4">
                <label for="kecamatan" class="form-label">Kecamatan</label>
                <input type="text" class="form-control" id="kecamatan" name="kecamatan" required>
            </div>
            <div class="mb-4">
                <label for="kabupaten" class="form-label">Kabupaten</label>
                <input type="text" class="form-control" id="kabupaten" name="kabupaten" required>
            </div>
            <div class="mb-4">
                <label for="provinsi" class="form-label">Provinsi</label>
                <input type="text" class="form-control" id="provinsi" name="provinsi" required>
            </div>
            <h5 class="mb-3">Informasi Pelapor</h5>
            <div class="mb-4">
                <label for="nama_pelapor" class="form-label">Nama Pelapor</label>
                <input type="text" class="form-control" id="nama_pelapor" name="nama_pelapor" required>
            </div>
            <div class="mb-4">
                <label for="usia_pelapor" class="form-label">Umur Pelapor</label>
                <input type="text" class="form-control" id="usia_pelapor" name="usia_pelapor" placeholder="Contoh: 30" required>
            </div>
            <div class="mb-4">
                <label for="alamat_pelapor" class="form-label">Alamat Pelapor</label>
                <textarea class="form-control" id="alamat_pelapor" name="alamat_pelapor" required></textarea>
            </div>
            <div class="mb-4">
                <label for="hubungan_pelapor" class="form-label">Hubungan dengan Almarhum/Almarhumah</label>
                <input type="text" class="form-control" id="hubungan_pelapor" name="hubungan_pelapor" required>
            </div>
        `;
    }
});
    </script>
</body>
</html>