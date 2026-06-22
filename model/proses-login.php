<?php
session_start();
require '../koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    if (!empty($email) && !empty($password)) {
        try {
            // 1. Cari user di database berdasarkan email
            $sql = "SELECT * FROM user WHERE email = :email LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['email' => $email]);
            
            $user = $stmt->fetch();

            // 2. Jika user ditemukan, verifikasi password-nya
            if ($user && password_verify($password, $user['password'])) {
                
                // 3. Simpan data ke session untuk digunakan di halaman dashboard
                $_SESSION['id_user'] = $user['id_user']; // Pastikan nama primary key kamu di database adalah 'id'
                $_SESSION['email']   = $user['email'];
                $_SESSION['role']    = $user['role'];
                $_SESSION['nama']    = $user['nama_lengkap'];

                // 4. Cek ROLE dan arahkan ke dashboard yang sesuai
                if ($user['role'] === 'admin') {
                    header("Location: ../pages/dashboard-admin.php");
                    exit();
                } else {
                    // Default untuk 'reguler' atau role lain
                    header("Location: ../pages/dashboard-user.php");
                    exit();
                }

            } else {
                $_SESSION['error'] = "Email atau password salah!";
            }
        } catch (PDOException $e) {
            $_SESSION['error'] = "Error Database: " . $e->getMessage();
        }
    } else {
        $_SESSION['error'] = "Harap isi email dan password!";
    }

    // Jika gagal, kembalikan ke halaman login
    header("Location: ../pages/login-user.php");
    exit();
}
?>