<?php
require_once '../config.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}
include '../header.php';
?>
<div class="card">
    <div style="display:flex; justify-content:space-between;">
        <h2>Manajemen User</h2>
        <a href="#" class="btn btn-primary" onclick="showTambahUser()">+ Tambah User</a>
    </div>
    <?php
    $query = "SELECT * FROM users ORDER BY id DESC";
    $result = mysqli_query($conn, $query);
    if(mysqli_num_rows($result) > 0){
        echo '<table>';
        echo '<tr><th>ID</th><th>Username</th><th>Nama Lengkap</th><th>Email</th><th>Role</th><th>Aksi</th></tr>';
        while($row = mysqli_fetch_assoc($result)){
            echo '<tr>';
            echo '<td data-label="ID">'.$row['id'].'</td>';
            echo '<td data-label="Username">'.htmlspecialchars($row['username']).'</td>';
            echo '<td data-label="Nama">'.htmlspecialchars($row['nama_lengkap']).'</td>';
            echo '<td data-label="Email">'.htmlspecialchars($row['email']).'</td>';
            echo '<td data-label="Role">'.$row['role'].'</td>';
            echo '<td data-label="Aksi">
                    <a href="../proses/edit_user.php?id='.$row['id'].'" class="btn btn-secondary">Edit</a>
                    <a href="../proses/hapus_user.php?id='.$row['id'].'" class="btn btn-danger" onclick="return confirm(\'Yakin hapus user?\')">Hapus</a>
                  </td>';
            echo '</tr>';
        }
        echo '</table>';
    } else {
        echo '<p>Tidak ada user.</p>';
    }
    ?>
</div>

<script>
function showTambahUser() {
    let formHtml = `
    <div id="modalUser" style="position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); display:flex; justify-content:center; align-items:center; z-index:1000;">
        <div style="background:white; padding:20px; border-radius:15px; width:90%; max-width:500px;">
            <h3>Tambah User Baru</h3>
            <form method="POST" action="../proses/tambah_user.php">
                <div class="form-group"><label>Username</label><input type="text" name="username" required></div>
                <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
                <div class="form-group"><label>Nama Lengkap</label><input type="text" name="nama_lengkap" required></div>
                <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
                <div class="form-group"><label>Role</label>
                    <select name="role">
                        <option value="user">User</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
                <button type="button" class="btn btn-danger" onclick="closeModalUser()">Batal</button>
            </form>
        </div>
    </div>`;
    document.body.insertAdjacentHTML('beforeend', formHtml);
}
function closeModalUser() {
    let modal = document.getElementById('modalUser');
    if(modal) modal.remove();
}
</script>
<?php include '../footer.php'; ?>