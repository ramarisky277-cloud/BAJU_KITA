<?php
session_start();
include_once '../include/tautkan.php'; // Hubungkan ke database



if (isset($_POST['nama_produk']))  {

    $nama_produk = $_POST['nama_produk'];
    $stok = $_POST['stok'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];

    // Ambil file
    $nama_file = basename($_FILES['gambar']['name']);
    $tmp = $_FILES['gambar']['tmp_name'];

    // Folder menyimpan gambar
    $upload_dir = 'gambar_produk/';

    // Buat folder jika belum ada
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    // Path lengkap
    $target_file = $upload_dir . $nama_file;

    // Upload file (HANYA SEKALI!)
    if (move_uploaded_file($tmp, $target_file)) {

        $sql = "INSERT INTO products (nama_produk, stok, harga, deskripsi, gambar)
                VALUES ('$nama_produk', '$stok', '$harga', '$deskripsi', '$nama_file')";

        if (mysqli_query($conn, $sql)) {
            echo "Produk berhasil ditambahkan.";
        } else {
            echo "Error DB: " . mysqli_error($conn);
        }

    } else {
        echo "Upload gagal!";
        print_r($_FILES);
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin - Toko Baju</title>
  <link rel="stylesheet" href="dasboard.css">
</head>
<body>
 
  <!-- SIDEBAR -->
  <div class="sidebar">
    <div class="logo"> Toko<span>Baju</span></div>
    <nav>
      <ul>
        <li><a href="#" class="active"><span class="icon"></span> Dashboard</a></li>
        <li><a href="#produk"><span class="icon"></span> Produk</a></li>
        <li><a href="#pesanan"><span class="icon"></span> Pesanan</a></li>
        <li><a href="#"><span class="icon"></span> Pengguna</a></li>
        <li><a href="#"><span class="icon"></span> Logout</a></li>
      </ul>
    </nav>
  </div>
 
  <!-- MAIN -->
  <div class="main">
 
    <!-- TOPBAR -->
    <div class="topbar">
      <h1>Dashboard Admin</h1>
      <div class="user-info">
        Halo, <span>Admin</span>
        <button class="btn-logout">Logout</button>
      </div>
    </div>
 
    <!-- CONTENT -->
    <div class="content">
 
      <!-- Notifikasi -->
      <div class="notif" id="notif"></div>
 
      <!-- STAT CARDS -->
      <div class="stat-cards">
        <div class="card">
          <h3>Total Produk</h3>
          <div class="value" id="totalProduk">4</div>
        </div>
        <div class="card green">
          <h3>Pesanan Masuk</h3>
          <div class="value">6</div>
        </div>
        <div class="card orange">
          <h3>Total Pengguna</h3>
          <div class="value">12</div>
        </div>
      </div>
 
      <!-- TABEL PRODUK -->
      <div id="produk">
        <div class="section-header">
          <h2>Daftar Produk</h2>
          <a href="#tambah_produk" class="btn-tambah" onclick="tampilFormTambah()">+ Tambah Produk</a>
        </div>
        <div class="table-wrapper">
          <table>
            <thead>
              <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody id="tabelProduk">
              <tbody>
<?php
$query = mysqli_query($conn, "SELECT * FROM products");

$no = 1;
while ($data = mysqli_fetch_assoc($query)) {
?>
<tr>
  <td><?= $no++; ?></td>
  <td class="td-gambar">
    <?php if ($data['gambar']) { ?>
      <img src="gambar_produk/<?= $data['gambar']; ?>" class="img-produk-tabel">
    <?php } else { ?>
      <span style="color:#aaa;font-size:12px;">Tidak ada gambar</span>
    <?php } ?>
  </td>
  <td><?= $data['nama_produk']; ?></td>
  <td>Rp <?= number_format($data['harga']); ?></td>
  <td><?= $data['stok']; ?></td>
  <td>
    <a href="edit.php" class="btn-edit">Edit</button>
  <a href="delate.php?id=<?= $data['id_produk']; ?>" 
   onclick="return confirm('Yakin mau hapus?')" 
   class="btn-hapus">
   Hapus
  </a>
   
</form>
</a></button>
  </td>
</tr>
<?php } ?>
</tbody>
            </tbody>
          </table>
        </div>
      </div>
 
      <!-- TABEL PESANAN -->
      <div id="pesanan">
        <div class="section-header">
          <h2>Daftar Pesanan</h2>
        </div>
        <div class="table-wrapper">
          <table>
            <thead>
              <tr>
                <th>No</th>
                <th>Pelanggan</th>
                <th>Produk</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>1</td>
                <td>Budi Santoso</td>
                <td>Kaos Polos Putih x2</td>
                <td>Rp 150.000</td>
                <td><span class="badge selesai">Selesai</span></td>
                <td>
                  <select class="select-status" onchange="ubahStatus(this)">
                    <option>Ubah Status</option>
                    <option>Pending</option>
                    <option>Dikirim</option>
                    <option>Selesai</option>
                  </select>
                </td>
              </tr>
              <tr>
                <td>2</td>
                <td>Siti Rahayu</td>
                <td>Kemeja Flannel Merah x1</td>
                <td>Rp 150.000</td>
                <td><span class="badge dikirim">Dikirim</span></td>
                <td>
                  <select class="select-status" onchange="ubahStatus(this)">
                    <option>Ubah Status</option>
                    <option>Pending</option>
                    <option>Dikirim</option>
                    <option>Selesai</option>
                  </select>
                </td>
              </tr>
              <tr>
                <td>3</td>
                <td>Andi Wijaya</td>
                <td>Jaket Hoodie Abu x1</td>
                <td>Rp 220.000</td>
                <td><span class="badge pending">Pending</span></td>
                <td>
                  <select class="select-status" onchange="ubahStatus(this)">
                    <option>Ubah Status</option>
                    <option>Pending</option>
                    <option>Dikirim</option>
                    <option>Selesai</option>
                  </select>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
 
    </div>
  </div>
 
  <!-- MODAL TAMBAH PRODUK -->
  <!-- Form Tambah Produk -->
<form action="" method="post" enctype="multipart/form-data" id="tambah_produk"  >
    <label for="nama_produk">Nama Produk:</label>
    <input type="text" id="nama_produk" name="nama_produk" required><br>
    
    <label for="stok">Stok:</label>
    <input type="number" id="stok" name="stok" required><br>

    <label for="harga">Harga:</label>
    <input type="number" id="harga" name="harga" required><br>


    <label for="deskripsi">Deskripsi:</label>
    <textarea id="deskripsi" name="deskripsi"></textarea><br>

    <label for="gambar">Gambar Produk:</label>
    <input type="file" id="gambar" name="gambar" accept="image/*"><br>

    <button type="submit">Tambah Produk</button>
</form>
 
  

</body>
</html>