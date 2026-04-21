<?php
require_once '../config.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $penulis = mysqli_real_escape_string($conn, $_POST['penulis']);
    $penerbit = mysqli_real_escape_string($conn, $_POST['penerbit']);
    $tahun = (int)$_POST['tahun'];
    $stok = (int)$_POST['stok'];
    $query = "INSERT INTO buku (judul, penulis, penerbit, tahun, stok) VALUES ('$judul', '$penulis', '$penerbit', $tahun, $stok)";
    mysqli_query($conn, $query);
}
header("Location: ../buku.php");
exit;
?>