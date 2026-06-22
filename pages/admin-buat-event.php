<?php
session_start();
require '../koneksi.php';

// PAKSA BROWSER UNTUK TIDAK MENYIMPAN CACHE HALAMAN INI
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// Proteksi Admin
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    $_SESSION['error'] = "Akses ditolak! Halaman ini khusus Admin.";
    header("Location: login-user.php");
    exit();
}

// READ: Ambil semua data dari tabel bencana
$stmt = $pdo->query("SELECT * FROM bencana ORDER BY id_bencana DESC");
$events = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RELHUB Admin - Buat Event Bencana</title>
    <link rel="stylesheet" href="../css/admin-style.css">
    
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    
    <style>
        .dataTables_wrapper {
            padding: 15px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .dataTables_wrapper .dataTables_filter input, 
        .dataTables_wrapper .dataTables_length select {
            border: 1px solid #ccc;
            border-radius: 4px;
            padding: 6px;
            margin-bottom: 10px;
        }
        table.dataTable tbody td {
            vertical-align: middle;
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
            <a href="transparansi-dana.php">Transparansi Dana</a>
            <a href="admin-buat-berita.php">Buat Berita</a>
            <a class="active" href="admin-buat-event.php">Buat Event Bencana</a>
        </nav>

        <a class="logout" href="../model/proses-logout.php" onclick="return confirm('Apakah Anda yakin ingin keluar?')">Keluar</a>
    </aside>

    <main class="main-content">
        <div class="page-header">
            <h1>Buat Event Bencana</h1>
            <p>Tambah event baru agar tampil di dashboard user untuk donasi dan relawan.</p>
        </div>

        <?php if (isset($_SESSION['sukses'])): ?>
            <div style="color: green; background: #d4edda; padding: 10px; margin-bottom: 15px; border-radius: 5px;">
                <?= $_SESSION['sukses']; unset($_SESSION['sukses']); ?>
            </div>
        <?php endif; ?>
        <?php if (isset($_SESSION['error'])): ?>
            <div style="color: red; background: #f8d7da; padding: 10px; margin-bottom: 15px; border-radius: 5px;">
                <?= $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <section class="section-block">
            <h2 class="section-title">Tambah Event</h2>
            
            <form action="../model/proses-event.php?aksi=tambah" method="POST" enctype="multipart/form-data" class="form-card">
                <div class="form-grid">
                    <div class="form-group span-2">
                        <label for="nama_bencana">Nama Bencana</label>
                        <input type="text" id="nama_bencana" name="nama_bencana" placeholder="Contoh: Banjir Jakarta Selatan" required>
                    </div>

                    <div class="form-group">
                        <label for="lokasi">Lokasi</label>
                        <input type="text" id="lokasi" name="lokasi" placeholder="Contoh: Jakarta Selatan" required>
                    </div>

                    <div class="form-group">
                        <label for="gambar_event">Gambar Event</label>
                        <input type="file" id="gambar_event" name="gambar_event" accept="image/*" required>
                    </div>

                    <div class="form-group span-2">
                        <label for="deskripsi">Deskripsi Event</label>
                        <textarea id="deskripsi" name="deskripsi" placeholder="Jelaskan kondisi bencana dan kebutuhan bantuan" required></textarea>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="reset" class="btn">Reset</button>
                    <button type="submit" class="btn btn-primary">Simpan Event</button>
                </div>
            </form>
        </section>

        <section class="section-block">
            <h2 class="section-title">Daftar Event</h2>
            <div class="table-wrap">
                <table id="tableEvent" class="display" style="width:100%">
                    <thead>
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th>Nama Bencana</th>
                            <th>Lokasi</th>
                            <th>Deskripsi</th>
                            <th style="width: 15%; text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($events) > 0): ?>
                            <?php 
                                $no = 1; 
                                foreach ($events as $row): 
                            ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td style="font-weight: 600;"><?= htmlspecialchars($row['nama_bencana']) ?></td>
                                    <td><?= htmlspecialchars($row['lokasi']) ?></td>
                                    <td><?= htmlspecialchars(substr($row['deskripsi'], 0, 80)) ?>...</td>
                                    <td style="text-align: center;">
                                        <div class="data-item-actions" style="display: flex; gap: 5px; justify-content: center;">
                                            <a href="admin-edit-event.php?id=<?= $row['id_bencana'] ?>" class="btn btn-soft" style="text-decoration:none; padding: 4px 8px; font-size: 12px;">Edit</a>
                                            <a href="../model/proses-event.php?aksi=hapus&id=<?= $row['id_bencana'] ?>" class="btn btn-danger" style="text-decoration:none; padding: 4px 8px; font-size: 12px;" onclick="return confirm('Yakin ingin menghapus bencana ini?');">Hapus</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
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
    $('#tableEvent').DataTable({
        "pageLength": 5, // Batasi 5 baris per halaman mengingat form di atasnya cukup panjang
        "language": {
            "search": "Cari Event:",
            "lengthMenu": "Tampilkan _MENU_ data per halaman",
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