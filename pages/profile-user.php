<?php
session_start();
require '../koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: login-user.php");
    exit();
}

$id_user = $_SESSION['id_user'];

try {
    $query = "SELECT * FROM user WHERE id_user = :id_user";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['id_user' => $id_user]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        exit("Data user tidak ditemukan.");
    }
} catch (PDOException $e) {
    die("Koneksi ke database bermasalah: " . $e->getMessage());
}

$pesan_sukses = isset($_SESSION['sukses']) ? $_SESSION['sukses'] : '';
$pesan_error = isset($_SESSION['error']) ? $_SESSION['error'] : '';

unset($_SESSION['sukses']);
unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - RELHUB</title>
    <link rel="stylesheet" href="../css/profile-user.css">
    <style>
        .alert { padding: 10px; margin-bottom: 15px; border-radius: 5px; font-size: 14px; text-align: center; font-weight: 500; }
        .alert-success { background-color: #d1e7dd; color: #0f5132; border: 1px solid #badbcc; }
        .alert-danger { background-color: #f8d7da; color: #842029; border: 1px solid #f5c2c7; }
        
        input:not([readonly]) { background-color: #fff; border: 1px solid #0d6efd; box-shadow: 0 0 5px rgba(13, 110, 253, 0.2); }
        .btn-simpan { background-color: #28a745; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; display: none; font-weight: bold; }
        .btn-batal { background-color: #dc3545; color: white; text-decoration: none; padding: 10px 20px; border-radius: 5px; display: none; font-size: 14px; font-weight: bold; text-align: center; }
        
        /* Style untuk input file foto profil */
        .upload-box { margin-top: 10px; display: none; text-align: center; }
        .upload-box input { font-size: 12px; }
    </style>
</head>
<body>

<div class="profile-container">
    <a href="dashboard-user.php" class="back-btn">← Kembali ke Dashboard</a>

    <div class="profile-card">
        <h1>Profil Saya</h1>

        <?php if (!empty($pesan_sukses)): ?>
            <div class="alert alert-success"><?= htmlspecialchars($pesan_sukses) ?></div>
        <?php endif; ?>
        <?php if (!empty($pesan_error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($pesan_error) ?></div>
        <?php endif; ?>

        <form action="../model/proses-edit-profile.php" method="POST" enctype="multipart/form-data">

            <div class="profile-picture">
                <img id="avatarPreview" src="<?= !empty($user['pp']) ? '../uploads/'.htmlspecialchars($user['pp']) : '../logo-finance/10.png' ?>" alt="Profile">
            </div>

            <div class="upload-box" id="uploadBox">
                <label for="foto_profil" class="custom-file-upload">
                    Pilih Foto Baru
                </label>
                <input type="file" name="foto_profil" id="foto_profil" accept="image/*" onchange="previewImage(this)">
            </div>

            <div class="form-group">
                <label for="nama_lengkap">Nama Lengkap</label>
                <input type="text" id="nama_lengkap" name="nama_lengkap" value="<?= htmlspecialchars($user['nama_lengkap'] ?? '') ?>" readonly required>
            </div>

            <div class="form-group">
                <label>Username</label>
                <input type="text" value="<?= htmlspecialchars($user['username'] ?? '') ?>" readonly style="background-color: #e9ecef; color: #6c757d; cursor: not-allowed;">
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" readonly required>
            </div>

            <div class="form-group">
                <label for="no_hp">Nomor HP</label>
                <input type="text" id="no_hp" name="no_hp" value="<?= htmlspecialchars($user['no_hp'] ?? '') ?>" readonly required>
            </div>

            <div class="form-group">
                <label for="tanggal_lahir">Tanggal Lahir</label>
                <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="<?= htmlspecialchars($user['tanggal_lahir'] ?? '') ?>" readonly required>
            </div>

            <div class="button-group" style="display: flex; gap: 10px; justify-content: center; margin-top: 20px;">
                <button type="button" class="edit-btn" id="btnEdit" onclick="aktifkanEdit()">Edit Profil</button>
                <button type="submit" class="btn-simpan" id="btnSimpan">Simpan Perubahan</button>
                <a href="profile-user.php" class="btn-batal" id="btnBatal">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
function aktifkanEdit() {
    document.getElementById('nama_lengkap').removeAttribute('readonly');
    document.getElementById('email').removeAttribute('readonly');
    document.getElementById('no_hp').removeAttribute('readonly');
    document.getElementById('tanggal_lahir').removeAttribute('readonly');

    // Munculkan kotak upload file
    document.getElementById('uploadBox').style.display = 'block';

    document.getElementById('btnEdit').style.display = 'none';
    document.getElementById('btnSimpan').style.display = 'inline-block';
    document.getElementById('btnBatal').style.display = 'inline-block';
}

// Fungsi Javascript agar gambar langsung berubah (preview) sebelum disimpan
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('avatarPreview').src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
</body>
</html>