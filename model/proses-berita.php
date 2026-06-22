<?php
session_start();
require '../koneksi.php';

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../pages/login-user.php");
    exit();
}

$aksi = isset($_GET['aksi']) ? $_GET['aksi'] : '';

// ==========================================
// PROSES CREATE (TAMBAH BERITA)
// ==========================================
if ($aksi == 'tambah' && $_SERVER["REQUEST_METHOD"] == "POST") {
    $judul_berita = $_POST['judul_berita'];
    $penulis      = $_POST['penulis'];
    $isi          = $_POST['isi'];

    $nama_file = $_FILES['thumbnail']['name'];
    $tmp_file  = $_FILES['thumbnail']['tmp_name'];
    $error     = $_FILES['thumbnail']['error'];

    if ($error === 0) {
        $ekstensi = pathinfo($nama_file, PATHINFO_EXTENSION);
        $nama_file_baru = 'berita_' . uniqid() . '.' . $ekstensi;
        $path_simpan = '../uploads/' . $nama_file_baru;

        if (move_uploaded_file($tmp_file, $path_simpan)) {
            try {
                $sql = "INSERT INTO berita (judul_berita, penulis, thumbnail, isi) VALUES (:judul_berita, :penulis, :thumbnail, :isi)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    'judul_berita' => $judul_berita,
                    'penulis'      => $penulis,
                    'thumbnail'    => $nama_file_baru,
                    'isi'          => $isi
                ]);
                $_SESSION['sukses'] = "Berita berhasil ditambahkan!";
            } catch (PDOException $e) {
                $_SESSION['error'] = "Gagal menyimpan: " . $e->getMessage();
            }
        } else {
            $_SESSION['error'] = "Gagal memindahkan file thumbnail.";
        }
    } else {
        $_SESSION['error'] = "Ada masalah saat mengunggah thumbnail.";
    }
    header("Location: ../pages/admin-buat-berita.php");
    exit();
}

// ==========================================
// PROSES DELETE (HAPUS BERITA)
// ==========================================
if ($aksi == 'hapus' && isset($_GET['id'])) {
    $id = $_GET['id'];
    try {
        $stmt = $pdo->prepare("SELECT thumbnail FROM berita WHERE id_berita = :id");
        $stmt->execute(['id' => $id]);
        $data = $stmt->fetch();

        if ($data) {
            $path_gambar = '../uploads/' . $data['thumbnail'];
            if (file_exists($path_gambar)) unlink($path_gambar); // Hapus foto fisik

            $hapus = $pdo->prepare("DELETE FROM berita WHERE id_berita = :id");
            $hapus->execute(['id' => $id]);
            $_SESSION['sukses'] = "Berita berhasil dihapus!";
        }
    } catch (PDOException $e) {
        $_SESSION['error'] = "Gagal menghapus: " . $e->getMessage();
    }
    header("Location: ../pages/admin-buat-berita.php");
    exit();
}

// ==========================================
// PROSES UPDATE (EDIT BERITA)
// ==========================================
if ($aksi == 'edit' && $_SERVER["REQUEST_METHOD"] == "POST") {
    $id_berita      = $_POST['id_berita'];
    $judul_berita   = $_POST['judul_berita'];
    $penulis        = $_POST['penulis'];
    $isi            = $_POST['isi'];
    $thumbnail_lama = $_POST['thumbnail_lama'];

    $nama_file_baru = $_FILES['thumbnail']['name'];

    try {
        if ($nama_file_baru != "") {
            $tmp_file = $_FILES['thumbnail']['tmp_name'];
            $ekstensi = pathinfo($nama_file_baru, PATHINFO_EXTENSION);
            $nama_gambar_final = 'berita_' . uniqid() . '.' . $ekstensi;
            $path_simpan = '../uploads/' . $nama_gambar_final;

            if (move_uploaded_file($tmp_file, $path_simpan)) {
                if (file_exists('../uploads/' . $thumbnail_lama)) {
                    unlink('../uploads/' . $thumbnail_lama);
                }
                $sql = "UPDATE berita SET judul_berita = :judul_berita, penulis = :penulis, isi = :isi, thumbnail = :thumbnail WHERE id_berita = :id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    'judul_berita' => $judul_berita,
                    'penulis'      => $penulis,
                    'isi'          => $isi,
                    'thumbnail'    => $nama_gambar_final,
                    'id'           => $id_berita
                ]);
            }
        } else {
            $sql = "UPDATE berita SET judul_berita = :judul_berita, penulis = :penulis, isi = :isi WHERE id_berita = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'judul_berita' => $judul_berita,
                'penulis'      => $penulis,
                'isi'          => $isi,
                'id'           => $id_berita
            ]);
        }
        $_SESSION['sukses'] = "Berita berhasil diperbarui!";
    } catch (PDOException $e) {
        $_SESSION['error'] = "Gagal memperbarui: " . $e->getMessage();
    }
    header("Location: ../pages/admin-buat-berita.php");
    exit();
}