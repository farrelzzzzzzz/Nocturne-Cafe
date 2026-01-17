<?php
session_start();
include 'koneksi.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $message = "Username dan Password wajib diisi";
    } else {
        $query = mysqli_query($conn, "
            SELECT * FROM users 
            WHERE username='$username'
        ");

        if (mysqli_num_rows($query) == 1) {
            $user = mysqli_fetch_assoc($query);

            if (password_verify($password, $user['password'])) {

                // SET SESSION
                $_SESSION['login'] = true;
                $_SESSION['id']    = $user['id'];
                $_SESSION['nama']  = $user['full_name'];
                $_SESSION['role']  = $user['role'];

                // REDIRECT BERDASARKAN ROLE
                if ($user['role'] == 'admin') {
                    header("Location: index_admin.php");
                } else {
                    header("Location: index_user.php");
                }
                exit;

            } else {
                $message = "Password salah";
            }
        } else {
            $message = "Username tidak ditemukan";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | Coffee Shop</title>

    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

   
    <link rel="stylesheet" href="css/style_login.css">
</head>

<body>

<div class="bg-blur"></div>

<div class="auth-container">

   
    <div class="left-panel">
        <h2>Welcome Back ☕</h2>
        <p>
            Login to enjoy your coffee journey <br>
            with us.
        </p>
    </div>

   
    <div class="right-panel">
        <h1>Login</h1>
        <p class="subtext">Masuk ke akun Anda</p>

        <?php if ($message): ?>
            <div class="message error"><?= $message; ?></div>
        <?php endif; ?>

        <form method="POST">
            <label>Username</label>
            <input type="text" name="username" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit">Login</button>
        </form>

        <a href="singin.php" class="login-btn">Sign-In</a>
    </div>

</div>

</body>
</html>
