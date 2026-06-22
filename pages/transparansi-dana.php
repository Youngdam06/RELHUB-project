<?php
session_start();
require '../koneksi.php';

// PAKSA BROWSER UNTUK TIDAK MENYIMPAN CACHE HALAMAN INI
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// Pastikan hanya admin yang bisa mengakses halaman ini
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login-admin.php");
    exit();
}

try {
    // Query untuk mengambil nama_bencana dan menjumlahkan nominal dari tabel donasi_dana
    // Digabungkan (JOIN) berdasarkan id_bencana, lalu dikelompokkan (GROUP BY) per bencana
    $sql = "SELECT b.nama_bencana, SUM(d.nominal) AS total_dana 
            FROM bencana b
            LEFT JOIN donasi_dana d ON b.id_bencana = d.id_bencana
            GROUP BY b.id_bencana, b.nama_bencana";
            
    $stmt = $pdo->query($sql);
    $data_transparansi = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Gagal mengambil data transparansi: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RELHUB Admin - Transparansi Dana</title>
    <link rel="stylesheet" href="../css/admin-style.css">
    
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    
    <style>
        .dataTables_wrapper {
            padding: 15px;
        }
        .dataTables_wrapper .dataTables_filter input, 
        .dataTables_wrapper .dataTables_length select {
            border: 1px solid #ccc;
            border-radius: 4px;
            padding: 6px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<div class="admin-shell">

    <aside class="sidebar">
        <div class="brand">
            <img src="../assets/logo.png" alt="RELHUB">
            <div>
                <h2>RELHUB</h2>
                <p>Admin Console</p>
            </div>
        </div>

        <div class="admin-profile">
            <div class="admin-avatar">A</div>
            <h3>Admin RELHUB</h3>
            <p>Administrator</p>
        </div>

        <nav class="sidebar-nav">
            <a href="dashboard-admin.php">Verifikasi Relawan</a>
            <a class="active" href="transparansi-dana.php">Transparansi Dana</a>
            <a href="admin-buat-berita.php">Buat Berita</a>
            <a href="admin-buat-event.php">Buat Event Bencana</a>
        </nav>

        <a class="logout" href="../model/proses-logout.php" onclick="return confirm('Apakah Anda yakin ingin keluar?')">Keluar</a>
    </aside>

    <main class="main-content">
        <div class="page-header">
            <h1>Transparansi Dana</h1>
            <p>Data dana ditampilkan per event agar mudah dikelola dan dihubungkan ke database.</p>
        </div>

        <section class="content-card">
            <div class="table-wrap">
                <table id="tableDana" class="display" style="width:100%">
                    <thead>
                        <tr>
                            <th style="width: 8%;">No</th>
                            <th>Nama Event / Bencana</th>
                            <th>Dana Terkumpul</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($data_transparansi)): ?>
                            <?php 
                                $no = 1; 
                                foreach ($data_transparansi as $row): 
                            ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($row['nama_bencana']) ?></td>
                                    <td>
                                        <?= "Rp " . number_format($row['total_dana'] ?? 0, 0, ',', '.') ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" style="text-align: center;">Belum ada data bencana atau donasi.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function() {
    $('#tableDana').DataTable({
        "pageLength": 10,
        "language": {
            "search": "Cari Event:",
            "lengthMenu": "Tampilkan _MENU_ event per halaman",
            "zeroRecords": "Data event tidak ditemukan",
            "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
            "infoEmpty": "Tidak ada data tersedia",
            "infoFiltered": "(difilter dari _MAX_ total data)",
            "paginate": {
                "first": "Pertama",
                "last": "Terakhir",
                "next": "Selanjutnya",
                "previous": "Sebelumnya"
            }
        }
    });
});
</script>

</body>
</html>