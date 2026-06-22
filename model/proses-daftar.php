<?php
session_start();
require '../koneksi.php';

// Atur header agar merespons dalam format JSON
header('Content-Type: application/json');

if (!isset($_SESSION['id_user'])) {
    echo json_encode(['status' => 'error', 'message' => 'Sesi Anda telah habis. Silakan login kembali.']);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_user    = $_SESSION['id_user'];
    $id_bencana = $_POST['id_bencana'];
    
    // --- LOGIKA BARU: Cek apakah user sudah terdaftar di event bencana ini ---
    try {
        $sql_cek = "SELECT COUNT(*) FROM pendaftaran_relawan_bencana WHERE id_user = :id_user AND id_bencana = :id_bencana";
        $stmt_cek = $pdo->prepare($sql_cek);
        $stmt_cek->execute([
            'id_user'    => $id_user,
            'id_bencana' => $id_bencana
        ]);
        $sudah_mendaftar = $stmt_cek->fetchColumn();

        if ($sudah_mendaftar > 0) {
            echo json_encode([
                'status'  => 'error', 
                'message' => 'Anda sudah mendaftar sebagai relawan dalam program bantuan ini sebelumnya.'
            ]);
            exit();
        }
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Gagal melakukan validasi data: ' . $e->getMessage()]);
        exit();
    }
    // --- AKHIR LOGIKA BARU ---

    $skills = [
        $_POST['skill_1'],
        $_POST['skill_2'],
        $_POST['skill_3']
    ];

    $filtered_skills = array_filter($skills, function($value) {
        return !empty(trim($value));
    });

    $keahlian = implode(", ", $filtered_skills);

    function uploadGambar($file) {
        if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }
        $nama_file = $file['name'];
        $tmp_file  = $file['tmp_name'];
        $ekstensi  = pathinfo($nama_file, PATHINFO_EXTENSION);
        $nama_baru = 'relawan_' . uniqid() . '.' . $ekstensi;
        $tujuan    = '../uploads/' . $nama_baru;
        
        if (move_uploaded_file($tmp_file, $tujuan)) {
            return $nama_baru;
        }
        return null;
    }

    $foto_ktp   = uploadGambar($_FILES['ktp_image']);
    $foto_sertif = uploadGambar($_FILES['certificate_image']);

    if (!$foto_ktp || !$foto_sertif) {
        echo json_encode(['status' => 'error', 'message' => 'Gagal mengunggah berkas KTP atau Sertifikat.']);
        exit();
    }

    try {
        $sql = "INSERT INTO pendaftaran_relawan_bencana (id_user, id_bencana, foto_ktp, foto_sertif, keahlian, status) 
                VALUES (:id_user, :id_bencana, :foto_ktp, :foto_sertif, :keahlian, 'pending')";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'id_user'     => $id_user,
            'id_bencana'  => $id_bencana,
            'foto_ktp'    => $foto_ktp,
            'foto_sertif' => $foto_sertif,
            'keahlian'    => $keahlian
        ]);

        // Berikan respons sukses dalam bentuk JSON
        echo json_encode(['status' => 'success', 'message' => 'Pendaftaran berhasil! Tunggu verifikasi admin.']);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Gagal mendaftar ke database: ' . $e->getMessage()]);
    }
    exit();
}