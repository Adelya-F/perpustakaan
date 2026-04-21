<?php
require_once 'config.php';
if(isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}
$error = '';
$success = '';
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $nama = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $check = mysqli_query($conn, "SELECT id FROM users WHERE username='$username'");
    if(mysqli_num_rows($check) > 0){
        $error = "Username sudah digunakan!";
    } else {
        $query = "INSERT INTO users (username, password, nama_lengkap, email, role) VALUES ('$username', '$password', '$nama', '$email', 'user')";
        if(mysqli_query($conn, $query)){
            $success = "Pendaftaran berhasil! Silakan login.";
        } else {
            $error = "Gagal mendaftar: " . mysqli_error($conn);
        }
    }
}
include 'header.php';
?>
<div class="card" style="max-width:500px; margin:auto;">
    <h2>Pendaftaran Anggota Baru</h2>
    <?php if($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    <?php if($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
        <div style="text-align: center; margin-top: 20px;">
            <a href="login.php" class="btn btn-primary" style="padding: 12px 30px; font-size: 1.1rem;"> Login Sekarang</a>
        </div>
    <?php else: ?>
        <form method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_lengkap" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary">Daftar</button>
            <p style="margin-top:15px;">Sudah punya akun? <a href="login.php">Login</a></p>
        </form>
    <?php endif; ?>
</div>
<?php include 'footer.php'; ?>