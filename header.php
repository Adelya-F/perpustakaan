<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Digital SMKN 13 BANDUNG</title>
    <link rel="stylesheet" href="<?php echo $base_url; ?>style.css">
</head>
<body>
<div class="navbar">
    <div class="logo"><a href="<?php echo $base_url; ?>index.php">Pustaka13</a></div>
    <div class="nav-links">
        <a href="<?php echo $base_url; ?>index.php">Beranda</a>
        <a href="<?php echo $base_url; ?>buku.php">Daftar Buku</a>
        <?php if(isset($_SESSION['user_id'])): ?>
            <?php if($_SESSION['role'] == 'admin'): ?>
                <a href="<?php echo $base_url; ?>admin/daftar_peminjaman.php">Semua Peminjaman</a>
                <a href="<?php echo $base_url; ?>admin/kelola_user.php">Kelola User</a>
            <?php else: ?>
                <a href="<?php echo $base_url; ?>peminjaman.php">Peminjaman Saya</a>
            <?php endif; ?>
            <a href="<?php echo $base_url; ?>logout.php">Logout (<?php echo $_SESSION['username']; ?>)</a>
        <?php else: ?>
            <a href="<?php echo $base_url; ?>login.php">Login</a>
            <a href="<?php echo $base_url; ?>register.php">Daftar</a>
        <?php endif; ?>
    </div>
</div>
<div class="container"></div>