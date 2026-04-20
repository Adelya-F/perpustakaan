<?php
require_once 'config.php';
include 'header.php';
$is_admin = (isset($_SESSION['user_id']) && $_SESSION['role'] == 'admin');
$is_logged_in = isset($_SESSION['user_id']);
?>

<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h2>📖 Daftar Semua Buku</h2>
        <?php if($is_admin): ?>
            <a href="#" class="btn btn-primary" onclick="showTambahForm()">+ Tambah Buku</a>
        <?php endif; ?>
    </div>
    
    <?php
    $query = "SELECT * FROM buku ORDER BY id DESC";
    $result = mysqli_query($conn, $query);
    if(mysqli_num_rows($result) > 0){
        echo '<table>';
        echo '<tr><th>ID</th><th>Judul</th><th>Penulis</th><th>Penerbit</th><th>Tahun</th><th>Stok</th><th>Aksi</th></tr>';
        while($row = mysqli_fetch_assoc($result)){
            echo '<tr>';
            echo '<td data-label="ID">'.$row['id'].'</td>';
            echo '<td data-label="Judul">'.htmlspecialchars($row['judul']).'</td>';
            echo '<td data-label="Penulis">'.htmlspecialchars($row['penulis']).'</td>';
            echo '<td data-label="Penerbit">'.htmlspecialchars($row['penerbit']).'</td>';
            echo '<td data-label="Tahun">'.$row['tahun'].'</td>';
            echo '<td data-label="Stok">'.$row['stok'].'</td>';
            echo '<td data-label="Aksi">';
            
            if($is_admin){
                // Admin: hanya edit dan hapus (tidak ada pinjam)
                echo '<a href="proses/edit_buku.php?id='.$row['id'].'" class="btn btn-secondary btn-small">Edit</a>';
                echo ' <a href="proses/hapus_buku.php?id='.$row['id'].'" class="btn btn-danger btn-small" onclick="return confirm(\'Yakin hapus?\')">Hapus</a>';
            } else {
                // Bukan admin (user biasa atau belum login)
                if($is_logged_in){
                    // User sudah login
                    if($row['stok'] > 0){
                        echo '<a href="'.$base_url.'peminjaman.php?buku_id='.$row['id'].'" class="btn btn-primary btn-small">Pinjam</a>';
                    } else {
                        echo '<button class="btn btn-disabled" disabled>Stok Habis</button>';
                    }
                } else {
                    // Belum login
                    echo '<a href="'.$base_url.'login.php" class="btn btn-secondary btn-small">Login untuk Pinjam</a>';
                }
            }
            echo '</td>';
            echo '</tr>';
        }
        echo '</table>';
    } else {
        echo '<p>Belum ada buku.</p>';
    }
    ?>
</div>

<style>
.btn-small {
    padding: 4px 10px;
    font-size: 0.75rem;
    margin: 2px;
}
.btn-disabled {
    background-color: #ccc;
    color: #666;
    cursor: not-allowed;
    padding: 4px 10px;
    border-radius: 25px;
    font-size: 0.75rem;
    display: inline-block;
}
</style>

<?php if($is_admin): ?>
<script>
function showTambahForm() {
    let formHtml = `
    <div id="modalForm" style="position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); display:flex; justify-content:center; align-items:center; z-index:1000;">
        <div style="background:white; padding:20px; border-radius:15px; width:90%; max-width:500px;">
            <h3>Tambah Buku Baru</h3>
            <form method="POST" action="proses/tambah_buku.php">
                <div class="form-group"><label>Judul</label><input type="text" name="judul" required></div>
                <div class="form-group"><label>Penulis</label><input type="text" name="penulis" required></div>
                <div class="form-group"><label>Penerbit</label><input type="text" name="penerbit"></div>
                <div class="form-group"><label>Tahun</label><input type="number" name="tahun"></div>
                <div class="form-group"><label>Stok</label><input type="number" name="stok" value="1" required></div>
                <button type="submit" class="btn btn-primary">Simpan</button>
                <button type="button" class="btn btn-danger" onclick="closeModal()">Batal</button>
            </form>
        </div>
    </div>`;
    document.body.insertAdjacentHTML('beforeend', formHtml);
}
function closeModal() {
    let modal = document.getElementById('modalForm');
    if(modal) modal.remove();
}
</script>
<?php endif; ?>

<?php include 'footer.php'; ?>