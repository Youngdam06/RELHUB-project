<?php
session_start();
require '../koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: ../pages/login-user.php");
    exit();
}

$id_user = $_SESSION['id_user'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_lengkap  = trim($_POST['nama_lengkap']);
    $email         = trim($_POST['email']);
    $no_hp         = trim($_POST['no_hp']);
    $tanggal_lahir = $_POST['tanggal_lahir'];

    if (empty($nama_lengkap) || empty($email) || empty($no_hp) || empty($tanggal_lahir)) {
        $_SESSION['error'] = "Semua bidang data wajib diisi!";
        header("Location: ../pages/profile-user.php");
        exit();
    }

    try {
        // Ambil data user lama untuk mengetahui nama foto profil lama
        $query_lama = "SELECT pp FROM user WHERE id_user = :id";
        $stmt_lama = $pdo->prepare($query_lama);
        $stmt_lama->execute(['id' => $id_user]);
        $user_lama = $stmt_lama->fetch(PDO::FETCH_ASSOC);
        $nama_file_foto = $user_lama['pp']; // Default pakai foto lama

        // LOGIKA HANDLER UPLOAD FOTO PROFIL
        if (isset($_FILES['foto_profil']) && $_FILES['foto_profil']['error'] === 0) {
            $file_tmp     = $_FILES['foto_profil']['tmp_name'];
            $file_name    = $_FILES['foto_profil']['name'];
            $file_size    = $_FILES['foto_profil']['size'];
            
            // Ambil ekstensi file
            $file_ext     = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $ext_allowed  = ['jpg', 'jpeg', 'png', 'gif'];

            // Validasi format file
            if (!in_array($file_ext, $ext_allowed)) {
                $_SESSION['error'] = "Format file tidak valid! Gunakan JPG, JPEG, PNG, atau GIF.";
                header("Location: ../pages/profile-user.php");
                exit();
            }

            // Validasi ukuran file (Maksimal 2MB)
            if ($file_size > 2 * 1024 * 1024) {
                $_SESSION['error'] = "Ukuran file terlalu besar! Maksimal berekstensi 2MB.";
                header("Location: ../pages/profile-user.php");
                exit();
            }

            // Acak nama file baru agar tidak bentrok di server
            $nama_file_foto = "user_" . $id_user . "_" . time() . "." . $file_ext;
            $upload_dir     = "../uploads/";

            // Buat folder otomatis jika folder uploads belum ada
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }

            // Hapus foto profil lama dari folder server jika ada (agar file sampah tidak menumpuk)
            if (!empty($user_lama['pp']) && file_exists($upload_dir . $user_lama['pp'])) {
                unlink($upload_dir . $user_lama['pp']);
            }

            // Pindahkan file dari temporary ke folder uploads asli
            move_uploaded_file($file_tmp, $upload_dir . $nama_file_foto);
        }

        // Eksekusi query UPDATE data beserta kolom foto profil ('pp')
        $sql = "UPDATE user SET 
                    nama_lengkap = :nama_lengkap, 
                    email = :email, 
                    no_hp = :no_hp, 
                    tanggal_lahir = :tanggal_lahir,
                    pp = :pp
                WHERE id_user = :id_user";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'nama_lengkap'  => $nama_lengkap,
            'email'         => $email,
            'no_hp'         => $no_hp,
            'tanggal_lahir' => $tanggal_lahir,
            'pp'            => $nama_file_foto,
            'id_user'       => $id_user
        ]);

        $_SESSION['sukses'] = "Profil dan foto Anda berhasil diperbarui!";
        header("Location: ../pages/profile-user.php");
        exit();

    } catch (PDOException $e) {
        $_SESSION['error'] = "Gagal memperbarui profil: " . $e->getMessage();
        header("Location: ../pages/profile-user.php");
        exit();
    }
} else {
    header("Location: ../pages/profile-user.php");
    exit();
}