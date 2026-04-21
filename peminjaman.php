<?php
require_once 'config.php';
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}
if($_SESSION['role'] != 'user'){
    header("Location: admin/daftar_peminjaman.php");
    exit;
}
$user_id = $_SESSION['user_id'];
include 'header.php';
?>

<div class="card">
    <h2>Form Peminjaman Buku</h2>
    <form method="POST" action="<?php echo $base_url; ?>proses/tambah_peminjaman.php">
        <div class="form-group">
            <label>Pilih Buku</label>
            <select name="buku_id" required>
                <option value="">-- Pilih Buku --</option>
                <?php
                $query_buku = "SELECT * FROM buku WHERE stok > 0";
                $res_buku = mysqli_query($conn, $query_buku);
                $selected = isset($_GET['buku_id']) ? (int)$_GET['buku_id'] : 0;
                while($buku = mysqli_fetch_assoc($res_buku)){
                    $sel = ($buku['id'] == $selected) ? 'selected' : '';
                    echo "<option value='{$buku['id']}' $sel>{$buku['judul']} (Stok: {$buku['stok']})</option>";
                }
                ?>
            </select>
        </div>
        <div class="form-group">
            <label>Tanggal Pinjam</label>
            <input type="date" name="tanggal_pinjam" value="<?php echo date('Y-m-d'); ?>" readonly>
        </div>
        <div class="form-group">
            <label>Tanggal Kembali Rencana (7 hari kemudian)</label>
            <input type="date" name="tanggal_kembali_rencana" value="<?php echo date('Y-m-d', strtotime('+7 days')); ?>" readonly>
        </div>
        <button type="submit" class="btn btn-primary">Pinjam Buku</button>
    </form>
</div>

<div class="card">
    <h3>Riwayat Peminjaman Saya</h3>
    <?php
    $query = "SELECT p.*, b.judul, b.penulis FROM peminjaman p JOIN buku b ON p.buku_id = b.id WHERE p.user_id = $user_id ORDER BY p.tanggal_pinjam DESC";
    $result = mysqli_query($conn, $query);
    if(mysqli_num_rows($result) > 0){
        echo '<table>';
        echo '<tr><th>Judul Buku</th><th>Tanggal Pinjam</th><th>Rencana Kembali</th><th>Tanggal Kembali</th><th>Status</th></tr>';
        while($row = mysqli_fetch_assoc($result)){
            echo '<tr>';
            echo '<td data-label="Judul">'.htmlspecialchars($row['judul']).'</td>';
            echo '<td data-label="Tgl Pinjam">'.$row['tanggal_pinjam'].'</td>';
            echo '<td data-label="Rencana">'.$row['tanggal_kembali_rencana'].'</td>';
            echo '<td data-label="Tgl Kembali">'.($row['tanggal_kembali_aktual'] ? $row['tanggal_kembali_aktual'] : '-').'</td>';
            echo '<td data-label="Status">'.($row['status'] == 'dipinjam' ? 'Dipinjam' : 'Dikembalikan').'</td>';
            echo '</tr>';
        }
        echo '</table>';
    } else {
        echo '<p>Belum ada peminjaman.</p>';
    }
    ?>
</div>

<?php include 'footer.php'; ?>