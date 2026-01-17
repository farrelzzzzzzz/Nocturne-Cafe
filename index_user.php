<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'user') {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Nocturne Café</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/index_user.css">
</head>

<script>
    function toggleUserMenu() {
        document.getElementById("userDropdown").classList.toggle("show");
    }

    // tutup dropdown jika klik di luar
    document.addEventListener("click", function(e) {
        const user = document.querySelector(".nav-user");
        const dropdown = document.getElementById("userDropdown");

        if (!user.contains(e.target)) {
            dropdown.classList.remove("show");
        }
    });
</script>

<body>

   
    <header class="navbar">

        
        <div class="nav-logo">
            <img src="asset_gambar/logo cafe.png"
                alt="Nocturne Logo">
            <span>Nocturne Café</span>
        </div>

        <!-- MENU TENGAH -->
        <nav class="nav-menu">
            <a href="order.php">Order</a>
            <a href="index_menu.php">Menu</a>
            <a href="#about">Tentang</a>
        </nav>

        <!-- USER KANAN -->
        <div class="nav-user" onclick="toggleUserMenu()">
            <img src="https://cdn-icons-png.flaticon.com/512/847/847969.png" alt="user">
            <span><?= $_SESSION['nama']; ?></span>

            <!-- DROPDOWN -->
            <div class="user-dropdown" id="userDropdown">
                <a href="logout.php">Logout</a>
                <a href="delete_akun.php" class="danger"
                    onclick="return confirm('Yakin ingin menghapus akun? Data tidak bisa dikembalikan!')">
                    Delete Akun
                </a>
            </div>
        </div>


    </header>


    <!-- SLIDER -->
    <section class="slider">
        <div class="slides">
            <img src="asset_gambar/slide1.jpg" class="slide active">
            <img src="asset_gambar/slide2.jpg" class="slide">
            <img src="asset_gambar/slide3.jpg" class="slide">
        </div>
    </section>

    <div class="divider"></div>

    <section class="slider-page"></section>
    
    <section class="welcome">
        <h1>Selamat Datang</h1>
        <h2><?= $_SESSION['nama']; ?></h2>
        <p>
            Nocturne adalah kafe yang hidup saat malam mulai berbicara.
            Terinspirasi dari keheningan dan keindahan suasana malam,
            Nocturne menghadirkan ruang hangat dengan pencahayaan temaram,
            alunan musik lembut, dan aroma kopi yang menenangkan.
            Setiap cangkir disajikan sebagai teman refleksi, obrolan pelan,
            maupun waktu sendiri yang berharga. <br>
        </p>
    </section>

    <div class="divider"></div>


    
    <section class="about" id="about">
        <div class="about-img">
            <img src="asset_gambar/about cafe.png">
        </div>
        <div class="about-text">
            <h3>TENTANG CAFÉ</h3>
            <p>
                Nocturne menghadirkan pengalaman ngopi di suasana malam yang hangat dan tenang.
                Dengan pencahayaan lembut dan aroma kopi yang menenangkan, kami menciptakan ruang
                untuk berbagi cerita, bekerja dalam sunyi, atau sekadar menikmati waktu sendiri.
            </p>
        </div>
    </section>

    <div class="divider"></div>


    <!-- service -->

    <section class="our-service">

        <h2 class="section-title">Our Service</h2>

        <div class="service-wrapper">

            
            <div class="service-left">
                <div class="service-item">
                    <span class="number">01</span>
                    <p>
                        Racikan kopi pilihan dengan karakter rasa yang seimbang.
                        Diseduh dengan teknik terbaik untuk menghadirkan aroma
                        dan cita rasa yang menemani setiap momen malam Anda.
                    </p>
                </div>

                <div class="service-item">
                    <span class="number">02</span>
                    <p>
                        Ruang nyaman dengan pencahayaan temaram dan desain hangat.
                        Cocok untuk bekerja, berbincang santai, atau menikmati
                        waktu sendiri tanpa gangguan.
                    </p>
                </div>
            </div>

         
            <div class="service-center">
                <div class="service-image">
                    <img src="asset_gambar/service cafe.png" alt="Our Service">
                </div>
            </div>

           
            <div class="service-right">
                <div class="service-item">
                    <span class="number">03</span>
                    <p>
                        Setiap sudut dirancang untuk menghadirkan pengalaman yang
                        bermakna. Nikmati kopi, suasana, dan waktu berharga tanpa
                        terburu-buru.
                    </p>
                </div>

                <div class="service-item">
                    <span class="number">04</span>
                    <p>
                        Lebih dari sekadar kafe, Nocturne adalah teman malam Anda.
                        Tempat bertemu cerita, ide, dan refleksi di tengah suasana
                        yang tenang dan intim.
                    </p>
                </div>
            </div>

        </div>

    </section>




    <div class="divider"></div>

   
    <section class="call">
        <h3>Call Service</h3>
        <p>
            Kami siap mendengarkan setiap pertanyaan, saran, dan kebutuhan Anda.
            Hubungi Nocturne untuk reservasi, kerja sama, atau sekadar berbagi
            cerita — kami akan merespons dengan hangat dan sepenuh perhatian.
        </p>
        <button onclick="alert('089666882598')">089666882598</button>
    </section>

    <script src="css/slider.js"></script>
    <script src="css/pilihan.js"></script>
</body>

</html>