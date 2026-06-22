<?php
session_start();
require '../koneksi.php';

// 1. Hapus semua data di dalam session
$_SESSION = array();

// 2. Hancurkan session yang ada di server
if (session_id() != "" || isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 2592000, '/');
}
session_destroy();

header("Location: ../portal-website.html");
exit();
?>