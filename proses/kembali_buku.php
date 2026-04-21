<?php
require_once '../config.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}
$id = (int)$_GET['id'];
$query = "SELECT buku_id FROM peminjaman WHERE id=$id";
$result = mysqli_query($conn, $query);
$pinjam = mysqli_fetch_assoc($result);
$buku_id = $pinjam['buku_id'];
mysqli_begin_transaction($conn);
mysqli_query($conn, "UPDATE peminjaman SET status='dikembalikan', tanggal_kembali_aktual=CURDATE() WHERE id=$id");
mysqli_query($conn, "UPDATE buku SET stok = stok + 1 WHERE id=$buku_id");
mysqli_commit($conn);
header("Location: ../admin/daftar_peminjaman.php");
exit;
?>