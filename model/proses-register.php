<?php
// proses-register.php (Letakkan di root folder)
session_start();

ini_set('display_errors',1);
error_reporting(E_ALL);

require '../koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username     = trim($_POST['username']);
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $email        = trim($_POST['email']);
    $no_hp      = trim($_POST['no_hp']);
    $tanggal_lahir    = $_POST['tanggal_lahir'];
    $password     = $_POST['password'];
    $role         = 'admin'; 

    if (!empty($username) && !empty($nama_lengkap) && !empty($email) && !empty($password)) {
        // Hash password secara aman
        $password_hashed = password_hash($password, PASSWORD_BCRYPT);

        try {
            $sql = "INSERT INTO user (username, nama_lengkap, email, no_hp, tanggal_lahir, password, role) 
                    VALUES (:username, :nama_lengkap, :email, :no_hp, :tanggal_lahir, :password, :role)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'username'     => $username,
                'nama_lengkap' => $nama_lengkap,
                'email'        => $email,
                'no_hp'      => $no_hp,
                'tanggal_lahir'    => $tanggal_lahir,
                'password'     => $password_hashed,
                'role'         => $role
            ]);

            // Set session sukses dan redirect kembali ke halaman signin/login
            $_SESSION['sukses'] = "Registrasi berhasil! Silakan login.";
            header("Location: ../pages/login-user.php"); 
            exit();
            
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $_SESSION['error'] = "Username atau Email sudah digunakan!";
            } else {
                $_SESSION['error'] = "Terjadi kesalahan: " . $e->getMessage();
            }
        }
    } else {
        $_SESSION['error'] = "Harap isi semua field yang wajib!";
    }
    
    // Jika gagal, kembali ke halaman register sambil membawa pesan error
    header("Location: ../pages/signin-user.html");
    exit();
}