<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['login'])) {
    echo "Silakan login terlebih dahulu";
    exit;
}

if (!isset($_SESSION['id'])) {
    echo "Session user tidak ditemukan";
    exit;
}

$user_id = (int) $_SESSION['id'];      
$menu_id = (int) $_POST['menu_id'];

// cek apakah sudah ada di cart
$cek = mysqli_query(
    $conn,
    "SELECT * FROM orders 
     WHERE user_id = $user_id 
     AND menu_id = $menu_id"
);

if (mysqli_num_rows($cek) > 0) {
    mysqli_query(
        $conn,
        "UPDATE orders 
         SET qty = qty + 1 
         WHERE user_id = $user_id 
         AND menu_id = $menu_id"
    );
} else {
    mysqli_query(
        $conn,
        "INSERT INTO orders (user_id, menu_id, qty) 
         VALUES ($user_id, $menu_id, 1)"
    );
}

echo "Berhasil ditambahkan ke keranjang";
