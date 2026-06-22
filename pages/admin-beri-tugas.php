<?php
session_start();
require '../koneksi.php';

// Cek autentikasi admin
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    $_SESSION['error'] = "Akses ditolak!";
    header("Location: login-user.php");
    exit();
}

// Ambil ID pendaftaran dari URL
$id_pendaftaran = isset($_GET['id']) ? $_GET['id'] : '';

if (empty($id_pendaftaran)) {
    header("Location: dashboard-admin.php");
    exit();
}

// Ambil data relawan untuk ditampilkan di form (agar admin tidak salah orang)
$query = "SELECT p.*, b.nama_bencana, u.nama_lengkap AS nama_relawan 
            FROM pendaftaran_relawan_bencana p
            JOIN bencana b ON p.id_bencana = b.id_bencana
            JOIN user u ON p.id_user = u.id_user
            WHERE p.id_pendaftaran = :id";
$stmt = $pdo->prepare($query);
$stmt->execute(['id' => $id_pendaftaran]);
$data = $stmt->fetch();

if (!$data) {
    echo "Data pendaftaran tidak ditemukan!";
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beri Tugas Relawan - RELHUB</title>
    <link rel="stylesheet" href="../css/admin-style.css">
    <style>
        .form-container { max-width: 600px; margin: 40px auto; padding: 20px; background: #fff; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 5px; }
        .form-group input, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .meta-info { background: #f8f9fa; padding: 10px; border-radius: 4px; margin-bottom: 20px; font-size: 14px; }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Form Input Penugasan Relawan</h2>
    <p>Berikan instruksi kerja atau informasi lokasi posko untuk relawan berikut.</p>

    <div class="meta-info">
        <strong>Nama Relawan:</strong> <?= htmlspecialchars($data['nama_relawan']) ?><br>
        <strong>Event Bencana:</strong> <?= htmlspecialchars($data['nama_bencana']) ?><br>
        <strong>Keahlian:</strong> <?= htmlspecialchars($data['keahlian']) ?>
    </div>

    <form action="../model/proses-simpan-tugas.php" method="POST">
        <input type="hidden" name="id_pendaftaran" value="<?= $id_pendaftaran ?>">

        <div class="form-group">
            <label for="instruksi_tugas">Instruksi Tugas / Informasi Posko</label>
            <textarea id="instruksi_tugas" name="instruksi_tugas" rows="5" placeholder="Contoh: Datang ke Posko Utama pada tanggal 15 Juli 2026 pukul 08.00 WIB membawa perlengkapan medis." required></textarea>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-success" style="background-color: #28a745; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer;">Simpan Tugas</button>
            <a href="dashboard-admin.php" style="background-color: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; font-size: 14px; display: inline-block;">Kembali</a>
        </div>
    </form>
</div>

</body>
</html>