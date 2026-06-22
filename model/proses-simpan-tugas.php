<?php
session_start();
require '../koneksi.php';

// Pastikan yang mengakses adalah admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    exit("Akses ditolak");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_pendaftaran   = $_POST['id_pendaftaran'];
    $instruksi_tugas  = $_POST['instruksi_tugas'];

    try {
        // Langsung UPDATE kolom penugasan berdasarkan id_pendaftaran
        $sql = "UPDATE pendaftaran_relawan_bencana 
                SET penugasan = :instruksi 
                WHERE id_pendaftaran = :id";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'instruksi' => $instruksi_tugas,
            'id'        => $id_pendaftaran
        ]);

        $_SESSION['sukses'] = "Penugasan berhasil diberikan!";
    } catch (PDOException $e) {
        $_SESSION['error'] = "Gagal menyimpan tugas: " . $e->getMessage();
    }

    header("Location: ../pages/dashboard-admin.php");
    exit();
}
?>