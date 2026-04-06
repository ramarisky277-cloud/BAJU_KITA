<?php
include_once '../include/tautkan.php'; // koneksi DB

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    // Query hapus
    $sql = "DELETE FROM products WHERE id_produk = '$id'";

    if (mysqli_query($conn, $sql)) {
        // kembali ke dashboard
        header("Location: dasboard.php?hapus=berhasil");
        exit();
    } else {
        echo "Gagal hapus: " . mysqli_error($conn);
    }

} else {
    echo "ID Produk tidak ditemukan.";
}
?>