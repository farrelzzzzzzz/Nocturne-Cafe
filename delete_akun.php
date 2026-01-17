<?php
session_start();
include 'koneksi.php'; 

// cek login
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'user') {
    header("Location: login.php");
    exit;
}

$id = $_SESSION['id'];

// hapus user dari db
$query = mysqli_query($conn, "DELETE FROM users WHERE id='$id'");

if ($query) {
    // hapus session setelah akun terhapus
    $_SESSION = [];
    session_destroy();

    header("Location: login.php");
    exit;
} else {
    echo "Gagal menghapus akun!";
}
