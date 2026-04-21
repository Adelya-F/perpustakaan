<?php
require_once '../config.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user'){
    header("Location: ../login.php");
    exit;
}
$user_id = $_SESSION['user_id'];
$buku_id = (int)$_POST['buku_id'];
$tanggal_pinjam = $_POST['tanggal_pinjam'];
$tanggal_kembali_rencana = $_POST['tanggal_kembali_rencana'];

$cek_stok = mysqli_query($conn, "SELECT stok FROM buku WHERE id=$buku_id");
$stok = mysqli_fetch_assoc($cek_stok)['stok'];
if($stok > 0){
    mysqli_begin_transaction($conn);
    mysqli_query($conn, "UPDATE buku SET stok = stok - 1 WHERE id=$buku_id");
    mysqli_query($conn, "INSERT INTO peminjaman (user_id, buku_id, tanggal_pinjam, tanggal_kembali_rencana) VALUES ($user_id, $buku_id, '$tanggal_pinjam', '$tanggal_kembali_rencana')");
    mysqli_commit($conn);
} else {
    $_SESSION['error'] = "Stok buku habis!";
}
header("Location: ../peminjaman.php");
exit;
?>