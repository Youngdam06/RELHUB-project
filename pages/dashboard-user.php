<?php
session_start();
require '../koneksi.php'; // Hubungkan ke database

// Jika tidak ada session id_user, artinya user belum login. Tendang ke halaman login!
if (!isset($_SESSION['id_user'])) {
    $_SESSION['error'] = "Anda harus login terlebih dahulu untuk mengakses halaman ini.";
    header("Location: login-user.php");
    exit();
}

$id_user = $_SESSION['id_user']; // Ambil ID user yang sedang login

// Ambil data event bencana dari database
$stmt_event = $pdo->query("SELECT * FROM bencana ORDER BY id_bencana DESC");
$events = $stmt_event->fetchAll();

// Ambil semua ID bencana yang SUDAH DIDAFTARI oleh user ini ---

$stmt_terdaftar = $pdo->prepare("SELECT id_bencana FROM pendaftaran_relawan_bencana WHERE id_user = ?");
$stmt_terdaftar->execute([$id_user]);
// Mengambil semua id_bencana dalam bentuk Array satu dimensi, misal: [1, 4, 7]
$bencana_diikuti = $stmt_terdaftar->fetchAll(PDO::FETCH_COLUMN);

// Ambil data berita dari database
$stmt_berita = $pdo->query("SELECT * FROM berita ORDER BY id_berita DESC LIMIT 3"); 
$berita_list = $stmt_berita->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User - RELHUB</title>
    <link rel="stylesheet" href="../css/dashboard-user-style.css">
</head>
<body>

<header class="navbar">
    <div class="logo-section">
        <img src="../assets/logo.png" alt="Logo">
        <div>
            <h2>REL<span>HUB</span></h2>
            <p>Volunteer Platform</p>
        </div>
    </div>
    <div class="nav-actions">
        <a href="profile-user.php" class="nav-btn">👤 Profile</a>
        <a href="tugas-saya.php" class="nav-btn">📋 Tugas Saya</a>
        <a href="../model/proses-logout.php" class="nav-btn btn-logout" onclick="return confirm('Apakah Anda yakin ingin keluar?')">🚪 Logout</a>
    </div>
</header>

<section class="hero">
    <h1>Selamat Datang di RELHUB</h1>
    <p>Bersama membantu masyarakat yang membutuhkan.</p>
</section>

<section class="section">
    <h2 class="section-title">Program Saat Ini</h2>
    <div class="card-grid">
        <?php if (count($events) > 0): ?>
            <?php foreach ($events as $event): ?>
                <div class="card">
                    <img src="../uploads/<?= htmlspecialchars($event['gambar_event']) ?>" alt="Gambar Bencana" onerror="this.src='../assets/1.png'">
                    
                    <div class="card-content">
                        <h3><?= htmlspecialchars($event['nama_bencana']) ?></h3>
                        <p>
                            <strong><?= htmlspecialchars($event['lokasi']) ?></strong><br>
                            <?= htmlspecialchars(substr($event['deskripsi'], 0, 80)) ?>...
                        </p>

                        <div class="card-buttons">
                            <a href="metode-pembayaran.php?id_bencana=<?= $event['id_bencana'] ?>" class="btn-donate">Donasi</a>
                            
                            <?php if (in_array($event['id_bencana'], $bencana_diikuti)): ?>
                                <button class="btn-volunteer" style="background-color: #666; cursor: not-allowed;" disabled>✓ Terdaftar</button>
                            <?php else: ?>
                                <a href="registrasi-relawan.php?id_bencana=<?= $event['id_bencana'] ?>" class="btn-volunteer">Daftar Relawan</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="text-align: center; width: 100%; color: #666;">Belum ada program bantuan yang aktif saat ini.</p>
        <?php endif; ?>
    </div>
</section>

<section class="section">
    <h2 class="section-title">News</h2>
    <div class="card-grid">
        <?php if (count($berita_list) > 0): ?>
            <?php foreach ($berita_list as $berita): ?>
                <div class="card">
                    <img src="../uploads/<?= htmlspecialchars($berita['thumbnail']) ?>" alt="Thumbnail Berita" onerror="this.src='../assets/1.png'">
                    
                    <div class="card-content">
                        <h3><?= htmlspecialchars($berita['judul_berita']) ?></h3>
                        <p><?= htmlspecialchars(substr($berita['isi'], 0, 80)) ?>...</p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="text-align: center; width: 100%; color: #666;">Belum ada berita terbaru.</p>
        <?php endif; ?>
    </div>
</section>

<section class="motivation">
    <h2 id="typing"></h2>
</section>

<footer>
    © 2026 RELHUB Volunteer Platform
</footer>

<script src="../js/dashboard-user-main.js"></script>

</body>
</html>