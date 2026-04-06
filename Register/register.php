<?php
session_start();
// Sertakan file koneksi database Anda
include_once '../include/tautkan.php'; // Sesuaikan path koneksi Anda

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validasi Input
    if (empty($username)) {
        $error = "Username tidak boleh kosong.";
    } elseif (strlen($username) < 3) {
        $error = "Username minimal 3 karakter.";
    } elseif (!preg_match("/^[a-zA-Z0-9_]+$/", $username)) {
        $error = "Username hanya boleh mengandung huruf, angka, dan underscore.";
    } elseif (empty($password)) {
        $error = "Password tidak boleh kosong.";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter.";
    } elseif ($password !== $confirm_password) {
        $error = "Konfirmasi password tidak cocok.";
    } else {
        // Cek apakah username sudah ada di database
        $sql_check_username = "SELECT id_users FROM users WHERE username = ?";
        $stmt_check = mysqli_prepare($conn, $sql_check_username);
        if (!$stmt_check) {
        die("Error SQL: " . mysqli_error($conn));
        }

        mysqli_stmt_bind_param($stmt_check, "s", $username);
        mysqli_stmt_bind_param($stmt_check, "s", $username);
        mysqli_stmt_execute($stmt_check);
        mysqli_stmt_store_result($stmt_check);

        if (mysqli_stmt_num_rows($stmt_check) > 0) {
            $error = "Username ini sudah terdaftar.";
        } else {
            // Hashing password sebelum menyimpannya ke database
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);

            // Query untuk menyimpan data pengguna baru
            $sql_register = "INSERT INTO users (username, password, role) VALUES (?, ?, 'users')";
            $stmt = mysqli_prepare($conn, $sql_register);
            mysqli_stmt_bind_param($stmt, "ss", $username, $hashed_password);

            if (mysqli_stmt_execute($stmt)) {
                $success = "Registrasi berhasil! Anda akan diarahkan ke halaman login.";
                // Redirect ke halaman login setelah beberapa detik atau langsung
                header("Location:../user/home_page.php"); // Atau header("Location: login.php"); exit();
                exit();
            } else {
                $error = "Gagal melakukan registrasi. Silakan coba lagi.";
            }
            mysqli_stmt_close($stmt);
        }
        mysqli_stmt_close($stmt_check);
    }
}


?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Akun Baru</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; display: flex; justify-content: center; align-items: center; 
min-height: 100vh; margin: 0; }
        .register-container { background-color: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); 
width: 350px; text-align: center; }
        h2 { margin-bottom: 20px; color: #333; }
        input[type="text"],
        input[type="password"] { width: calc(100% - 20px); padding: 10px; margin-bottom: 15px; border: 1px solid #ddd; 
border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: 
        pointer; font-size: 16px; }
        button:hover { background-color: #0056b3; }
        .error-message { color: red; margin-bottom: 15px; }
        .success-message { color: green; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="register-container">
        <h2>Registrasi Akun Baru</h2>
        <?php if ($error) : ?>
            <p class="error-message"><?php echo $error; ?></p>
        <?php endif; ?>
        <?php if ($success) : ?>
            <p class="success-message"><?php echo $success; ?></p>
        <?php endif; ?>
        <form action="register.php" method="POST">
            <input type="text" name="username" placeholder="Username" required value="<?php echo 
            htmlspecialchars($username ?? ''); ?>"><br>
            <input type="password" name="password" placeholder="Password" required><br>
            <input type="password" name="confirm_password" placeholder="Konfirmasi Password" required><br>
            <button type="submit">Daftar</button>
        </form>
        <p>Sudah punya akun? <a href="../login/login.php">Login di sini</a>.</p>
    </div>
</body>
</html>