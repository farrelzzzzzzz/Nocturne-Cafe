<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'user') {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

$q = mysqli_real_escape_string($conn, $_GET['q'] ?? '');

$minuman = mysqli_query($conn, "SELECT * FROM menu WHERE kategori='minuman' AND nama LIKE '%$q%'");
$makanan = mysqli_query($conn, "SELECT * FROM menu WHERE kategori='makanan' AND nama LIKE '%$q%'");
?>


<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Menu - Nocturne Café</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/menu_user.css">


</head>

<body>

    <header class="navbar">
        <div class="nav-logo">
            <img src="asset_gambar/logo cafe.png">
            <span>Nocturne Café</span>
        </div>

        <nav class="nav-menu">
            <a href="order.php">Order</a>
            <a href="index_menu.php" class="active">Menu</a>
            <a href="index_user.php#about">Tentang</a>
        </nav>

        <!-- //user kanan -->
        <div class="nav-user" onclick="toggleUserMenu()">
            <img src="https://cdn-icons-png.flaticon.com/512/847/847969.png" alt="user">
            <span><?= $_SESSION['nama']; ?></span>

           <!-- //akun dropdonw -->
            <div class="user-dropdown" id="userDropdown">
                <a href="logout.php">Logout</a>
                <a href="delete_akun.php" class="danger"
                    onclick="return confirm('Yakin ingin menghapus akun? Data tidak bisa dikembalikan!')">
                    Delete Akun
                </a>
            </div>
        </div>
    </header>


    //slider
    <section class="slider">
        <div class="slides">
            <img src="asset_gambar/slide1.jpg" class="slide active">
            <img src="asset_gambar/slide2.jpg" class="slide">
            <img src="asset_gambar/slide3.jpg" class="slide">
        </div>
    </section>


    <div class="divider"></div>

    <form method="GET" class="menu-search">
        <input type="text" name="q" placeholder="Cari Menu" value="<?= $_GET['q'] ?? '' ?>">
    </form>

    <!-- //menu minuman -->
    <section class="menu-section">
        <h2>Menu Minuman</h2>
        <div class="menu-grid">
            <?php while ($m = mysqli_fetch_assoc($minuman)): ?>
                <div class="menu-card">
                    <img src="upload/<?= $m['gambar']; ?>">
                    <h4><?= $m['nama']; ?></h4>
                    <p><?= $m['deskripsi']; ?></p>
                    <span>Tersedia : <?= $m['stok']; ?></span>
                    <strong>Rp <?= number_format($m['harga']); ?></strong>

                    <button onclick="openModal(
    <?= $m['id']; ?>,
    '<?= $m['nama']; ?>',
    '<?= $m['deskripsi']; ?>',
    'upload/<?= $m['gambar']; ?>',
    '<?= number_format($m['harga']); ?>'
)">Pesan Sekarang</button>

                </div>
            <?php endwhile; ?>
        </div>
    </section>

    <div class="divider"></div>

    <!-- menu makanan -->
    <section class="menu-section">
        <h2>Menu Makanan</h2>
        <div class="menu-grid">
            <?php while ($m = mysqli_fetch_assoc($makanan)): ?>
                <div class="menu-card">
                    <img src="upload/<?= $m['gambar']; ?>">
                    <h4><?= $m['nama']; ?></h4>
                    <p><?= $m['deskripsi']; ?></p>
                    <span>Tersedia : <?= $m['stok']; ?></span>
                    <strong>Rp <?= number_format($m['harga']); ?></strong>

                    <button onclick="openModal(
    <?= $m['id']; ?>,
    '<?= $m['nama']; ?>',
    '<?= $m['deskripsi']; ?>',
    'upload/<?= $m['gambar']; ?>',
    '<?= number_format($m['harga']); ?>'
)">Pesan Sekarang</button>

                </div>
            <?php endwhile; ?>
        </div>
    </section>

    <div class="divider"></div>

    <section class="call">
        <h3>Call Service</h3>
        <p>Kami siap membantu Anda</p>
        <button onclick="alert('089666882598')">089666882598</button>
    </section>


   <!-- modal puop -->
    <div class="modal" id="productModal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">×</span>

            <div class="modal-body">
                <img id="modalImg" alt="Product">

                <div class="modal-info">
                    <h2 id="modalTitle"></h2>
                    <p id="modalDesc"></p>
                    <div class="price">Rp <span id="modalPrice"></span></div>
                    <button class="btn-add-cart" onclick="addToCart()">Add to Cart</button>




                </div>
            </div>
        </div>
    </div>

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

    <script>
        let selectedMenuId = null;

function openModal(id, title, desc, img, price) {
    selectedMenuId = id;
    document.getElementById('modalTitle').innerText = title;
    document.getElementById('modalDesc').innerText = desc;
    document.getElementById('modalImg').src = img;
    document.getElementById('modalPrice').innerText = price;
    document.getElementById('productModal').classList.add('show');
    document.body.style.overflow = 'hidden';
}

        function closeModal() {
            document.getElementById('productModal').classList.remove('show');
            document.body.style.overflow = 'auto';
        }

    
        document.getElementById('productModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });

        
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModal();
            }
        });
    </script>

<script>
function addToCart(){
    fetch('add_to_cart.php', {
        method: 'POST',
        headers: {'Content-Type':'application/x-www-form-urlencoded'},
        body: 'menu_id=' + selectedMenuId
    })
    .then(res => res.text())
    .then(data => {
        alert(data);
        window.location.href = 'order.php'; 
    });
}
</script>
<script src="css/slider.js"></script>

</body>

</html>