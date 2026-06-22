<?php
session_start();
require '../koneksi.php';

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    $_SESSION['error'] = "Akses ditolak! Halaman ini khusus untuk Admin.";
    header("Location: login-user.php");
    exit();
}

// Tambahkan JOIN ke tabel user untuk mengambil nama relawan
$query = "SELECT p.*, b.nama_bencana, u.nama_lengkap AS nama_relawan 
            FROM pendaftaran_relawan_bencana p 
            JOIN bencana b ON p.id_bencana = b.id_bencana 
            JOIN user u ON p.id_user = u.id_user 
            ORDER BY p.id_pendaftaran DESC";

$stmt = $pdo->query($query);
$relawan_list = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RELHUB Admin - Verifikasi Relawan</title>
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
            <a class="active" href="dashboard-admin.php">Verifikasi Relawan</a>
            <a href="transparansi-dana.php">Transparansi Dana</a>
            <a href="admin-buat-berita.php">Buat Berita</a>
            <a href="admin-buat-event.php">Buat Event Bencana</a>
        </nav>

        <a class="logout" href="../model/proses-logout.php" onclick="return confirm('Apakah Anda yakin ingin keluar?')">Keluar</a>
    </aside>

    <main class="main-content">
        <div class="page-header">
            <h1>Verifikasi Relawan</h1>
            <p>Kelola pendaftaran relawan untuk event bencana yang dibuat admin.</p>
        </div>

        <section class="content-card">
            <div class="table-wrap">
                <table id="tableRelawan" class="display" style="width:100%">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Event</th>
                            <th>Nama Relawan</th>
                            <th>Keahlian</th>
                            <th>Tanggal Daftar</th>
                            <th>Foto KTP</th>
                            <th>Sertifikat Keahlian</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                            $no = 1; 
                            foreach ($relawan_list as $row): 
                        ?>
                        <tr>
                            <td><?= $no++ ?></td> 
                            <td><?= htmlspecialchars($row['nama_bencana']) ?></td>
                            <td><?= htmlspecialchars($row['nama_relawan']) ?></td>
                            <td><?= htmlspecialchars($row['keahlian']) ?></td>
                            <td><?= $row['tgl_daftar'] ?></td>
                            <td><a href="../uploads/<?= $row['foto_ktp'] ?>" target="_blank">Lihat</a></td>
                            <td><a href="../uploads/<?= $row['foto_sertif'] ?>" target="_blank">Lihat</a></td>
                            <td>
                                <span class="badge <?= $row['status'] ?>"><?= ucfirst($row['status']) ?></span>
                            </td>
                            <td>
                                <div class="data-item-actions">
                                    <?php if ($row['status'] === 'pending'): ?>
                                        <a href="../model/proses-verifikasi.php?id=<?= $row['id_pendaftaran'] ?>&status=diterima" class="btn btn-success">Terima</a>
                                        <a href="../model/proses-verifikasi.php?id=<?= $row['id_pendaftaran'] ?>&status=ditolak" class="btn btn-danger">Tolak</a>
                                    
                                    <?php elseif ($row['status'] === 'diterima'): ?>
                                        <a href="admin-beri-tugas.php?id=<?= $row['id_pendaftaran'] ?>" class="btn btn-primary" style="background-color: #0d6efd; color: white; border-radius: 4px; padding: 6px 12px; text-decoration: none; text-align: center; font-size: 12px; font-weight: bold;">Beri Tugas</a>
                                    
                                    <?php else: ?>
                                        <span style="color: #6c757d; font-size: 12px; font-style: italic;">Tidak ada aksi</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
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
    $('#tableRelawan').DataTable({
        "pageLength": 10, // Menampilkan 10 data per halaman secara default
        "language": {
            "search": "Cari Relawan:",
            "lengthMenu": "Tampilkan _MENU_ data per halaman",
            "zeroRecords": "Data tidak ditemukan",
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