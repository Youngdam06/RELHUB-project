<?php
session_start();
require '../koneksi.php';

// Pastikan user sudah login
if (!isset($_SESSION['id_user'])) {
    header("Location: login-user.php");
    exit();
}

$id_user = $_SESSION['id_user'];

// Query untuk mengambil data pendaftaran user yang digabungkan (JOIN) dengan tabel bencana
$query = "SELECT p.*, b.nama_bencana 
            FROM pendaftaran_relawan_bencana p 
            JOIN bencana b ON p.id_bencana = b.id_bencana 
            WHERE p.id_user = :id_user 
            ORDER BY p.id_pendaftaran DESC";

$stmt = $pdo->prepare($query);
$stmt->execute(['id_user' => $id_user]);
$tugas_list = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas Saya - RELHUB</title>
    <link rel="stylesheet" href="../css/tugas-saya.css">
</head>
<body>

<div class="container">
    <h1>Tugas Saya</h1>

    <?php if (count($tugas_list) > 0): ?>
        <?php foreach ($tugas_list as $row): ?>
            <div class="task-card">
                <span class="status <?= $row['status'] ?>">
                    <?= ucfirst($row['status']) ?>
                </span>

                <h3><?= htmlspecialchars($row['nama_bencana']) ?></h3>
                
                <p>
                    Terdaftar pada: <?= htmlspecialchars($row['tgl_daftar']) ?><br>
                    Keahlian: <?= htmlspecialchars($row['keahlian']) ?>
                </p>

                <?php if (!empty($row['penugasan'])): ?>
                    <div class="instruksi-box" style="margin-top: 10px; padding: 10px; background: #eef7ff; border-left: 4px solid #0d6efd; border-radius: 4px;">
                        <strong>Instruksi Tugas:</strong>
                        <p style="margin: 5px 0 0 0; color: #333;"><?= htmlspecialchars($row['penugasan']) ?></p>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>Anda belum memiliki riwayat pendaftaran relawan.</p>
    <?php endif; ?>
</div>

</body>
</html>