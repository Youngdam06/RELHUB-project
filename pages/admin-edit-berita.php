<?php
session_start();
require '../koneksi.php';

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    header("Location: login-user.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: admin-buat-berita.php");
    exit();
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM berita WHERE id_berita = :id");
$stmt->execute(['id' => $id]);
$berita = $stmt->fetch();

if (!$berita) {
    $_SESSION['error'] = "Berita tidak ditemukan!";
    header("Location: admin-buat-berita.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Berita - RELHUB</title>
    <link rel="stylesheet" href="../css/admin-style.css">
</head>
<body>
<div class="admin-shell">
    <main class="main-content" style="margin-left: 0; max-width: 800px; margin: 40px auto;">
        <div class="page-header">
            <h1>Edit Berita</h1>
            <p>Perbarui informasi berita dan artikel yang dipublikasikan.</p>
        </div>

        <section class="section-block">
            <form action="../model/proses-berita.php?aksi=edit" method="POST" enctype="multipart/form-data" class="form-card">
                <input type="hidden" name="id_berita" value="<?= $berita['id_berita'] ?>">
                <input type="hidden" name="thumbnail_lama" value="<?= $berita['thumbnail'] ?>">

                <div class="form-grid">
                    <div class="form-group span-2">
                        <label for="judul_berita">Judul Berita</label>
                        <input type="text" id="judul_berita" name="judul_berita" value="<?= htmlspecialchars($berita['judul_berita']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="thumbnail">Thumbnail Baru (Opsional)</label>
                        <input type="file" id="thumbnail" name="thumbnail" accept="image/*">
                        <small style="color: #666; display: block; margin-top: 5px;">Biarkan kosong jika tidak ingin mengganti gambar.</small>
                    </div>

                    <div class="form-group">
                        <label for="penulis">Penulis</label>
                        <input type="text" id="penulis" name="penulis" value="<?= htmlspecialchars($berita['penulis']) ?>" required>
                    </div>

                    <div class="form-group span-2">
                        <label for="isi">Isi Berita</label>
                        <textarea id="isi" name="isi" style="min-height: 200px;" required><?= htmlspecialchars($berita['isi']) ?></textarea>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="admin-buat-berita.php" class="btn btn-soft" style="text-decoration:none; padding: 10px 15px;">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </section>
    </main>
</div>
</body>
</html>