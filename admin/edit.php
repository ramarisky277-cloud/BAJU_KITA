<?php
include_once '../include/tautkan.php';

$product_id = $_GET['id'] ?? 0; // Ambil ID produk dari URL

// Ambil data produk yang akan diedit
$sql_select = "SELECT * FROM products WHERE id = $product_id";
$result_select = mysqli_query($conn, $sql_select);
$product = mysqli_fetch_assoc($result_select);

if (!$product) {
    echo "Produk tidak ditemukan.";
    exit();

}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_produk = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];
    $gambar_lama = $product['gambar']; // Gambar lama

    $gambar_baru = $_FILES['gambar']['name'];
    $target_dir = "../uploads/";
    $gambar_final = $gambar_lama;

    // Jika ada gambar baru diupload
    if (!empty($gambar_baru)) {
        $target_file = $target_dir . basename($gambar_baru);
        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target_file)) {
            $gambar_final = $gambar_baru;
            // Opsional: hapus gambar lama dari server jika tidak lagi digunakan
        } else {
            echo "Gagal mengupload gambar baru.";
        }
    }

    $sql_update = "UPDATE products SET
                    nama_produk = '$nama_produk',
                    harga = '$harga',
                    stok = '$stok',
                    deskripsi = '$deskripsi',
                    gambar = '$gambar_final'
                    WHERE id = $product_id";

    if (mysqli_query($conn, $sql_update)) {
        echo "Produk berhasil diperbarui.";
        // Refresh data produk setelah update
        $sql_select = "SELECT * FROM products WHERE id = $product_id";
        $result_select = mysqli_query($conn, $sql_select);
        $product = mysqli_fetch_assoc($result_select);
    } else {
        echo "Error: " . $sql_update . "<br>" . mysqli_error($conn);
    }

}

?>

<!-- Form Edit Produk -->
<form action="edit_produk.php?id=<?= $product_id; ?>" method="post" enctype="multipart/form-data">
    <label for="nama_produk">Nama Produk:</label>
    <input type="text" id="nama_produk" name="nama_produk" value="<?= htmlspecialchars($product['nama_produk']); ?>" 
required><br>

    <label for="harga">Harga:</label>
    <input type="number" id="harga" name="harga" value="<?= htmlspecialchars($product['harga']); ?>" required><br>

    <label for="stok">Stok:</label>
    <input type="number" id="stok" name="stok" value="<?= htmlspecialchars($product['stok']); ?>" required><br>

    <label for="deskripsi">Deskripsi:</label>
    <textarea id="deskripsi" name="deskripsi"><?= htmlspecialchars($product['deskripsi']); ?></textarea><br>

    <label for="gambar">Gambar Produk (biarkan kosong jika tidak berubah):</label>
    <input type="file" id="gambar" name="gambar" accept="image/*"><br>
    <p>Gambar saat ini: <img src="../uploads/<?= htmlspecialchars($product['gambar']); ?>" width="100"></p>

    <button type="submit">Perbarui Produk</button>
</form>