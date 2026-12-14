<?php
session_start();

if (isset($_SESSION['login'])) {
    header("Location: dashboard.php");
    exit;
}

$pesan = $_GET['pesan'] ?? "";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Data Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login-container">
    <h2>Login Admin</h2>
    <p>Aplikasi Data Mahasiswa</p>

    <?php if ($pesan == "gagal"): ?>
        <div class="alert error">
            Username atau password salah!
        </div>
    <?php endif; ?>

    <form action="proses_login.php" method="POST">
        <label>Username</label>
        <input type="text" name="username"
               placeholder="Masukkan username" required>

        <label>Password</label>
        <input type="password" name="password"
               placeholder="Masukkan password" required>

        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>
