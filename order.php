<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['id'];

// LIST ORDER
$data = mysqli_query($conn, "
    SELECT o.*, m.nama, m.harga
    FROM orders o
    JOIN menu m ON o.menu_id = m.id
    WHERE o.user_id = $user_id
    ORDER BY o.created_at DESC
");

// REPORTING
$report = mysqli_query($conn, "
    SELECT 
        SUM(o.qty) AS total_item,
        COUNT(o.id) AS total_pesanan,
        SUM(o.qty * m.harga) AS total_bayar
    FROM orders o
    JOIN menu m ON o.menu_id = m.id
    WHERE o.user_id = $user_id
");
$r = mysqli_fetch_assoc($report);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Order & Report</title>
<link rel="stylesheet" href="css/order.css">

<!-- STYLE CETAK -->
<style>
@media print {
    .no-print { display: none; }
    body { font-size: 12px; }
    table { width:100%; border-collapse: collapse; }
    th, td { border:1px solid #000; padding:6px; }
}
</style>
</head>
<body>

<h1>🛒 Pesanan Saya</h1>

<!-- reporting -->
<div class="report-box">
    <div class="report-item">
        <h2><?= $r['total_item'] ?? 0 ?></h2>
        <p>Total Item</p>
    </div>
    <div class="report-item">
        <h2><?= $r['total_pesanan'] ?? 0 ?></h2>
        <p>Total Menu</p>
    </div>
    <div class="report-item highlight">
        <h2>Rp <?= number_format($r['total_bayar'] ?? 0) ?></h2>
        <p>Total Bayar</p>
    </div>
</div>

<!-- TOMBOL CETAK -->
<button onclick="window.print()" class="no-print">
    🖨 Cetak Laporan
</button>

<br><br>

<!-- table order -->
<table>
<tr>
    <th>Menu</th>
    <th>Harga</th>
    <th>Qty</th>
    <th>Total</th>
    <th>Tanggal</th>
    <th class="no-print">Aksi</th>
</tr>

<?php while($d=mysqli_fetch_assoc($data)): ?>
<tr>
    <td><?= $d['nama']; ?></td>
    <td>Rp <?= number_format($d['harga']); ?></td>
    <td><?= $d['qty']; ?></td>
    <td>Rp <?= number_format($d['qty'] * $d['harga']); ?></td>
    <td><?= date('d-m-Y H:i', strtotime($d['created_at'])); ?></td>
    <td>
        <div class="aksi">
            <form action="update_cart.php" method="POST">
                <input type="hidden" name="id" value="<?= $d['id']; ?>">
                <input type="number" name="qty" value="<?= $d['qty']; ?>" min="1">
                <button>Update</button>
            </form>

            <a href="delete_cart.php?id=<?= $d['id']; ?>"
               class="delete"
               onclick="return confirm('Hapus pesanan ini?')">
               Hapus
            </a>
        </div>
    </td>
</tr>
<?php endwhile; ?>
</table>

<br>

<a href="index_menu.php" class="back no-print">← Kembali ke Menu</a>

</body>
</html>
