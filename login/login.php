<?php
session_start();
include_once '../include/tautkan.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id_users, password, role FROM users WHERE username = ?");
    
    if (!$stmt) {
        die("Prepare gagal: " . $conn->error);
    }

    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->bind_result($id_users, $hashed_password, $role);
    $stmt->fetch();
    $stmt->close();

    if ($hashed_password && password_verify($password, $hashed_password)) {
        $_SESSION['id_users'] = $id_users;
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $role;

        if (strtolower($role) == 'admin') {
            header('Location: ../admin/dasboard.php');
        } else {
            header('Location: ../user/home_page.php');
        }
        exit();
    } else {
        $error = "Username atau password salah.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Register/index.css">
    <title>Login</title>
</head>
<body>
    <div class="container">
        <h2>Login</h2>
        <br><hr>
        <div class="card"><br>
            <?php if (!empty($error)): ?>
                <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
            <?php endif; ?>
            <form action="login.php" method="POST">
                <label for="username">Username: </label><br>
                <input type="text" id="username" name="username" required><br><br>
                <label for="password">Password: </label><br>
                <input type="password" id="password" name="password" required><br><br>
                <button type="submit">Login</button>
            </form>
            <p>Belum punya akun? <a href="../Register/register.php">Daftar di sini</a></p>
        </div>
    </div>
</body>
</html>