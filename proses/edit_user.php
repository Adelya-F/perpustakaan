<?php
require_once '../config.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}
$id = (int)$_GET['id'];
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $role = $_POST['role'];
    $password_update = "";
    if(!empty($_POST['password'])){
        $pass_hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $password_update = ", password='$pass_hash'";
    }
    $query = "UPDATE users SET username='$username', nama_lengkap='$nama', email='$email', role='$role' $password_update WHERE id=$id";
    mysqli_query($conn, $query);
    header("Location: ../admin/kelola_user.php");
    exit;
}
$query = "SELECT * FROM users WHERE id=$id";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);
include '../header.php';
?>
<div class="card" style="max-width:500px; margin:auto;">
    <h2>Edit User</h2>
    <form method="POST">
        <div class="form-group"><label>Username</label><input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required></div>
        <div class="form-group"><label>Password (kosongkan jika tidak diubah)</label><input type="password" name="password"></div>
        <div class="form-group"><label>Nama Lengkap</label><input type="text" name="nama_lengkap" value="<?php echo htmlspecialchars($user['nama_lengkap']); ?>" required></div>
        <div class="form-group"><label>Email</label><input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required></div>
        <div class="form-group"><label>Role</label>
            <select name="role">
                <option value="user" <?php echo $user['role']=='user'?'selected':''; ?>>User</option>
                <option value="admin" <?php echo $user['role']=='admin'?'selected':''; ?>>Admin</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="<?php echo $base_url; ?>admin/kelola_user.php" class="btn btn-danger">Batal</a>
    </form>
</div>
<?php include '../footer.php'; ?>