<?php
session_start();
require '../koneksi.php';

// Proteksi Admin
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    header("Location: login-user.php");
    exit();
}

// Cek apakah ada ID di URL
if (!isset($_GET['id'])) {
    header("Location: admin-buat-event.php");
    exit();
}

$id = $_GET['id'];

// Ambil data bencana berdasarkan ID
$stmt = $pdo->prepare("SELECT * FROM bencana WHERE id_bencana = :id");
$stmt->execute(['id' => $id]);
$event = $stmt->fetch();

// Jika data tidak ditemukan, kembalikan ke halaman sebelumnya
if (!$event) {
    $_SESSION['error'] = "Data bencana tidak ditemukan!";
    header("Location: admin-buat-event.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Event Bencana</title>
    <link rel="stylesheet" href="../css/admin-style.css">
</head>
<body>
<div class="admin-shell">
    <main class="main-content" style="margin-left: 0; max-width: 800px; margin: 40px auto;">
        <div class="page-header">
            <h1>Edit Event Bencana</h1>
            <p>Ubah informasi event bencana yang sudah ada.</p>
        </div>

        <section class="section-block">
            <form action="../model/proses-event.php?aksi=edit" method="POST" enctype="multipart/form-data" class="form-card">
                <input type="hidden" name="id_bencana" value="<?= $event['id_bencana'] ?>">
                <input type="hidden" name="gambar_lama" value="<?= $event['gambar_event'] ?>">

                <div class="form-grid">
                    <div class="form-group span-2">
                        <label for="nama_bencana">Nama Bencana</label>
                        <input type="text" id="nama_bencana" name="nama_bencana" value="<?= htmlspecialchars($event['nama_bencana']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="lokasi">Lokasi</label>
                        <input type="text" id="lokasi" name="lokasi" value="<?= htmlspecialchars($event['lokasi']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="gambar_event">Gambar Event Baru (Opsional)</label>
                        <input type="file" id="gambar_event" name="gambar_event" accept="image/*">
                        <small style="color: #666; margin-top: 5px; display: block;">Biarkan kosong jika tidak ingin mengubah gambar.</small>
                    </div>

                    <div class="form-group span-2">
                        <label for="deskripsi">Deskripsi Event</label>
                        <textarea id="deskripsi" name="deskripsi" required><?= htmlspecialchars($event['deskripsi']) ?></textarea>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="admin-buat-event.php" class="btn btn-soft" style="text-decoration:none; padding: 10px 15px;">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </section>
    </main>
</div>
</body>
</html>