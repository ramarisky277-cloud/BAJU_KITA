<?php
session_start();
include_once '../include/tautkan.php'; // Hubungkan ke database
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web Jual Baju</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <header>
        <h1>Toko Baju Online</h1>
        <nav>
            <ul>
                <li><a href="#">Beranda</a></li>
                <li><a href="#">Produk</a></li>
                <li><a href="#">Tentang Kami</a></li>
                <li><a href="#">Kontak</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section class="hero">
            <h2>Selamat Datang di Toko Baju Online</h2>
            <p>Temukan koleksi baju terbaru dan berkualitas tinggi.</p>
        </section>

        <section class="products">
            <h2>Produk Unggulan</h2>
             <div class="product-grid">
            <?php
        $query = mysqli_query($conn, "SELECT * FROM products ORDER BY id_produk DESC");

        while ($data = mysqli_fetch_assoc($query)) {
        ?>
        <div class="product">
            <img src="../admin/gambar_produk/<?= $data['gambar']; ?>" width="150">
            <h3><?= $data['nama_produk']; ?></h3>
            <p>Rp <?= number_format($data['harga']); ?></p>
            <p><?= $data['deskripsi']; ?></p>
            <button class="btn-buy" onclick="openModal('Baju Casual Pria', 'Rp 150.000', 'placeholder.jpg')">Beli Sekarang</button>
        </div>  
        <?php } ?>
        </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2023 Toko Baju Online. Semua hak dilindungi.</p>
    </footer>

  
   
</body>
</html>
