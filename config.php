<?php
session_start();
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'db_perpustakaan';

$conn = mysqli_connect($host, $user, $pass, $dbname);
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$base_url = 'http://localhost/perpustakaan/'; 
?>