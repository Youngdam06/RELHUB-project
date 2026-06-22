<?php
$host     = 'localhost';
$port     = '3307'; // Definisikan port di variabel terpisah
$db_name  = 'relhub';
$username = 'root';
$password = '';

try {
    // Tambahkan ;port=$port ke dalam string DSN PDO
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db_name;charset=utf8mb4", $username, $password);
    
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}
?>