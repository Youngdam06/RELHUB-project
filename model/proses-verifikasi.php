<?php
session_start();
require '../koneksi.php';

// Pastikan yang akses adalah admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    exit("Akses ditolak");
}

if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = $_GET['id'];
    $status = $_GET['status']; // 'diterima' atau 'ditolak'

    // Update status di database
    try {
        $stmt = $pdo->prepare("UPDATE pendaftaran_relawan_bencana SET status = :status WHERE id_pendaftaran = :id");
        $stmt->execute(['status' => $status, 'id' => $id]);
        
        $_SESSION['sukses'] = "Status berhasil diperbarui!";
    } catch (PDOException $e) {
        $_SESSION['error'] = "Gagal: " . $e->getMessage();
    }
}

header("Location: ../pages/dashboard-admin.php");
exit();