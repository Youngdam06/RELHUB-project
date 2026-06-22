<?php
session_start();
// Pastikan user login
if (!isset($_SESSION['id_user'])) {
    header("Location: login-user.php");
    exit();
}

// Ambil id_bencana dari URL
$id_bencana = isset($_GET['id_bencana']) ? $_GET['id_bencana'] : '';

if (empty($id_bencana)) {
    echo "Event tidak valid!";
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Relawan - RELHUB</title>
    <link rel="stylesheet" href="../css/registrasi-user.css">
</head>
<body>

<div class="container">
    <div class="volunteer-card">
        <h1>Pendaftaran Relawan</h1>
        <p>Lengkapi data berikut untuk menjadi relawan RELHUB.</p>

        <form id="formRegistrasi" enctype="multipart/form-data">
            <input type="hidden" name="id_bencana" value="<?= htmlspecialchars($id_bencana) ?>">
            
            <div class="form-group">
                <label>Foto KTP</label>
                <input type="file" name="ktp_image" accept="image/*" required>
            </div>

            <div class="form-group">
                <label>Foto Sertifikat Keahlian</label>
                <input type="file" name="certificate_image" accept="image/*" required>
            </div>

            <div class="form-group">
                <label>Keahlian 1</label>
                <input type="text" name="skill_1" placeholder="Contoh: Pertolongan Pertama" required>
            </div>

            <div class="form-group">
                <label>Keahlian 2</label>
                <input type="text" name="skill_2" placeholder="Contoh: Komunikasi">
            </div>

            <div class="form-group">
                <label>Keahlian 3</label>
                <input type="text" name="skill_3" placeholder="Contoh: Logistik">
            </div>

            <button type="submit" class="register-btn">Daftar Relawan</button>
        </form>
    </div>
</div>

<div id="successModal" class="modal">
    <div class="modal-content">
        <div class="success-icon">✓</div>
        <h2>Pendaftaran Berhasil</h2>
        <p id="modalMessage">
            Terima kasih telah mendaftar sebagai relawan di RELHUB.<br>
            Permintaan Anda sedang diproses dan menunggu verifikasi admin.
        </p>
        <button type="button" class="modal-btn" onclick="goToDashboard()">
            Kembali ke Dashboard
        </button>
    </div>
</div>

<script>
    document.getElementById('formRegistrasi').addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);

        fetch('../model/proses-daftar.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                if(data.message) {
                    document.getElementById("modalMessage").innerHTML = data.message + "<br>Bantuan Anda akan sangat berarti bagi mereka.";
                }
                document.getElementById("successModal").style.display = "flex";
            } else {
                alert("Gagal melakukan pendaftaran: " + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert("Terjadi kesalahan koneksi atau konfigurasi sistem.");
        });
    });

    function goToDashboard() {
        window.location.href = "dashboard-user.php";
    }
</script>

</body>
</html>