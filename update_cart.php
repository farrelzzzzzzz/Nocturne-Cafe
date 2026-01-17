<?php
include 'koneksi.php';

$_SESSION['id'];

$id  = $_POST['id'];
$qty = $_POST['qty'];

mysqli_query($conn,"UPDATE orders SET qty=$qty WHERE id=$id");
header("Location: order.php");
