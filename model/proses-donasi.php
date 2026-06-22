<?php
session_start();
require '../koneksi.php';

header('Content-Type: application/json');

// Proteksi akses
if (!isset($_SESSION['id_user'])) {
    echo json_encode(['status' => 'error', 'message' => 'Sesi Anda telah habis. Silakan login kembali.']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_user           = $_SESSION['id_user'];
    $id_bencana        = isset($_POST['id_bencana']) ? intval($_POST['id_bencana']) : 0;
    $nominal           = isset($_POST['nominal']) ? intval($_POST['nominal']) : 0;
    $metode_bayar = isset($_POST['metode_bayar']) ? trim($_POST['metode_bayar']) : 'gopay';

    if ($id_bencana <= 0 || $nominal <= 0) {
        echo json_encode(['status' => 'error', 'message' => 'Data input tidak valid.']);
        exit();
    }

    try {
        // Menyimpan data donasi ke tabel donasi_dana
        // Sesuaikan nama kolom jika tabel Anda punya kolom khusus untuk mencatat jenis e-wallet/bank.
        $sql = "INSERT INTO donasi_dana (id_user, id_bencana, nominal, metode_bayar) 
                VALUES (:id_user, :id_bencana, :nominal, :metode_bayar)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'id_user'    => $id_user,
            'id_bencana' => $id_bencana,
            'nominal'    => $nominal,
            'metode_bayar' => $metode_bayar
        ]);

        // Kembalikan response sukses berformat JSON ke JavaScript
        echo json_encode(['status' => 'success', 'message' => 'Donasi berhasil dicatat']);
        exit();

    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
        exit();
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Metode request tidak diizinkan.']);
    exit();
}