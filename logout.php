<?php
session_start();

// hapus semua session
$_SESSION = [];
session_destroy();

// ke login
header("Location: login.php");
exit;
