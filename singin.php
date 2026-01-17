<?php
include 'koneksi.php';
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username  = mysqli_real_escape_string($conn, $_POST['username']);
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email     = mysqli_real_escape_string($conn, $_POST['email']);
    $password  = $_POST['password'];
    $age       = $_POST['age'];
    $role      = "user";

    if (empty($username) || empty($full_name) || empty($email) || empty($password) || empty($age)) {
        $message = "Semua field wajib diisi";
    } else {
        $cek = mysqli_query($conn, "
            SELECT * FROM users 
            WHERE username='$username' OR email='$email'
        ");

        if (mysqli_num_rows($cek) > 0) {
            $message = "Username atau Email sudah terdaftar";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = mysqli_query($conn, "
                INSERT INTO users (username, full_name, email, password, age, role)
                VALUES ('$username', '$full_name', '$email', '$hash', '$age', '$role')
            ");

            if ($insert) {
                $message = "Sign in berhasil!";
            } else {
                $message = "Gagal menyimpan data";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sign In | Coffee Shop</title>


    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

  
    <link rel="stylesheet" href="css/style_signin.css">
</head>

<body>


<div class="bg-blur"></div>


<div class="auth-container">

    
    <div class="left-panel">
        <h2>Homemade Coffee</h2>
        <p>
            Get access your personal hub <br>
            for clarity and productivity ☕
        </p>
    </div>

    
    <div class="right-panel">
        <h1>Buat Akun</h1>
        <p class="subtext">Homemade Coffee with Amazing Vibes</p>

        <?php if ($message): ?>
            <div class="message <?= strpos($message, 'berhasil') !== false ? 'success' : 'error'; ?>">
                <?= $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <label>Username</label>
            <input type="text" name="username" required>

            <label>Nama Lengkap</label>
            <input type="text" name="full_name" required>

            <label>Email (Gmail)</label>
            <input type="email" name="email" placeholder="example@gmail.com" required>

            <label>Password</label>
            <input type="password" name="password" minlength="6" required>

            <label>Umur</label>
            <input type="number" name="age" min="10" required>

            <button type="submit">Sign In</button>
        </form>

        <a href="login.php" class="login-btn">Login</a>
    </div>

</div>

</body>
</html>
