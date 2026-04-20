<?php
require_once '../config.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}
$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$nama = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$role = $_POST['role'];
$query = "INSERT INTO users (username, password, nama_lengkap, email, role) VALUES ('$username', '$password', '$nama', '$email', '$role')";
mysqli_query($conn, $query);
header("Location: ../admin/kelola_user.php");
exit;
?>