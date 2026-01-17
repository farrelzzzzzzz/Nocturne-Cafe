<?php
include 'koneksi.php';
$_SESSION['id'];


$id = $_GET['id'];
mysqli_query($conn,"DELETE FROM orders WHERE id=$id");

header("Location: order.php");
