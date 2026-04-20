<?php
require_once '../config.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}
$id = (int)$_GET['id'];
if($id != $_SESSION['user_id']){
    mysqli_query($conn, "DELETE FROM users WHERE id=$id");
}
header("Location: ../admin/kelola_user.php");
exit;
?>