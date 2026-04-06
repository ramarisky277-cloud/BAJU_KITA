<?php
// Tambahkan ini sebelum move_uploaded_file()
$upload_dir = '../uploads/';

if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true); // Buat folder otomatis
}

if (move_uploaded_file($_FILES['gambar']['tmp_name'], $upload_dir . $nama_file)) {
    echo "Upload berhasil!";
} else {
    echo "Upload gagal!";
}