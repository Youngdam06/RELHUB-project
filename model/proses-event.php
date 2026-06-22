<?php
session_start();
require '../koneksi.php';

// Proteksi Admin
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../pages/login-user.php");
    exit();
}

$aksi = isset($_GET['aksi']) ? $_GET['aksi'] : '';

// ==========================================
// PROSES CREATE (TAMBAH BENCANA)
// ==========================================
if ($aksi == 'tambah' && $_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_bencana = $_POST['nama_bencana'];
    $lokasi       = $_POST['lokasi'];
    $deskripsi    = $_POST['deskripsi'];

    // Info Gambar
    $nama_file = $_FILES['gambar_event']['name'];
    $tmp_file  = $_FILES['gambar_event']['tmp_name'];
    $error     = $_FILES['gambar_event']['error'];

    if ($error === 0) {
        $ekstensi_file = pathinfo($nama_file, PATHINFO_EXTENSION);
        $nama_file_baru = uniqid() . '.' . $ekstensi_file;
        $path_simpan = '../uploads/' . $nama_file_baru;

        // Pastikan folder 'uploads' sudah kamu buat di root proyek!
        if (move_uploaded_file($tmp_file, $path_simpan)) {
            try {
                // Insert ke tabel bencana
                $sql = "INSERT INTO bencana (nama_bencana, lokasi, gambar_event, deskripsi) VALUES (:nama_bencana, :lokasi, :gambar_event, :deskripsi)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    'nama_bencana' => $nama_bencana,
                    'lokasi'       => $lokasi,
                    'gambar_event' => $nama_file_baru,
                    'deskripsi'    => $deskripsi
                ]);

                $_SESSION['sukses'] = "Data bencana berhasil ditambahkan!";
            } catch (PDOException $e) {
                $_SESSION['error'] = "Gagal menyimpan: " . $e->getMessage();
            }
        } else {
            $_SESSION['error'] = "Gagal memindahkan file gambar.";
        }
    } else {
        $_SESSION['error'] = "Ada masalah saat mengunggah gambar.";
    }

    header("Location: ../pages/admin-buat-event.php");
    exit();
}

// ==========================================
// PROSES DELETE (HAPUS BENCANA)
// ==========================================
if ($aksi == 'hapus' && isset($_GET['id'])) {
    $id_bencana = $_GET['id'];

    try {
        // Cari gambar lama untuk dihapus dari folder
        $stmt = $pdo->prepare("SELECT gambar_event FROM bencana WHERE id_bencana = :id");
        $stmt->execute(['id' => $id_bencana]);
        $data = $stmt->fetch();

        if ($data) {
            $path_gambar = '../uploads/' . $data['gambar_event'];
            if (file_exists($path_gambar)) {
                unlink($path_gambar); // Hapus foto fisik
            }

            // Hapus dari database
            $hapus = $pdo->prepare("DELETE FROM bencana WHERE id_bencana = :id");
            $hapus->execute(['id' => $id_bencana]);

            $_SESSION['sukses'] = "Data bencana berhasil dihapus!";
        }
    } catch (PDOException $e) {
        $_SESSION['error'] = "Gagal menghapus: " . $e->getMessage();
    }

    header("Location: ../pages/admin-buat-event.php");
    exit();
}

// ==========================================
// PROSES UPDATE (EDIT BENCANA)
// ==========================================
if ($aksi == 'edit' && $_SERVER["REQUEST_METHOD"] == "POST") {
    $id_bencana   = $_POST['id_bencana'];
    $nama_bencana = $_POST['nama_bencana'];
    $lokasi       = $_POST['lokasi'];
    $deskripsi    = $_POST['deskripsi'];
    $gambar_lama  = $_POST['gambar_lama'];

    // Cek apakah ada file gambar baru yang diupload
    $nama_file_baru = $_FILES['gambar_event']['name'];

    try {
        // JIKA ADMIN MENGUPLOAD GAMBAR BARU
        if ($nama_file_baru != "") {
            $tmp_file = $_FILES['gambar_event']['tmp_name'];
            $ekstensi = pathinfo($nama_file_baru, PATHINFO_EXTENSION);
            $nama_gambar_final = uniqid() . '.' . $ekstensi;
            $path_simpan = '../uploads/' . $nama_gambar_final;

            if (move_uploaded_file($tmp_file, $path_simpan)) {
                // Hapus gambar lama dari folder uploads agar tidak menumpuk
                if (file_exists('../uploads/' . $gambar_lama)) {
                    unlink('../uploads/' . $gambar_lama);
                }

                // Query Update dengan gambar baru
                $sql = "UPDATE bencana SET nama_bencana = :nama, lokasi = :lokasi, deskripsi = :deskripsi, gambar_event = :gambar WHERE id_bencana = :id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    'nama'      => $nama_bencana,
                    'lokasi'    => $lokasi,
                    'deskripsi' => $deskripsi,
                    'gambar'    => $nama_gambar_final,
                    'id'        => $id_bencana
                ]);
            } else {
                $_SESSION['error'] = "Gagal memindahkan file gambar baru.";
                header("Location: ../pages/admin-buat-event.php");
                exit();
            }
        } 
        // JIKA ADMIN TIDAK MENGUPLOAD GAMBAR BARU (HANYA UBAH TEKS)
        else {
            $sql = "UPDATE bencana SET nama_bencana = :nama, lokasi = :lokasi, deskripsi = :deskripsi WHERE id_bencana = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'nama'      => $nama_bencana,
                'lokasi'    => $lokasi,
                'deskripsi' => $deskripsi,
                'id'        => $id_bencana
            ]);
        }

        $_SESSION['sukses'] = "Data bencana berhasil diperbarui!";
    } catch (PDOException $e) {
        $_SESSION['error'] = "Gagal memperbarui: " . $e->getMessage();
    }

    // Arahkan kembali ke halaman daftar event
    header("Location: ../pages/admin-buat-event.php");
    exit();
}