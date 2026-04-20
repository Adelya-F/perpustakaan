<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Digital</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="navbar">
    <div class="logo"><a href="index.php">📚 PustakaKu</a></div>
    <div class="nav-links">
        <a href="index.php">Beranda</a>
        <a href="buku.php">Daftar Buku</a>
        <?php if(isset($_SESSION['user_id'])): ?>
            <?php if($_SESSION['role'] == 'admin'): ?>
                <a href="admin/daftar_peminjaman.php">Semua Peminjaman</a>
                <a href="admin/kelola_user.php">Kelola User</a>
            <?php else: ?>
                <a href="peminjaman.php">Peminjaman Saya</a>
            <?php endif; ?>
            <a href="logout.php">Logout (<?php echo $_SESSION['username']; ?>)</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </div>
</div>
<div class="container">