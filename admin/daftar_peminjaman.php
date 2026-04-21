<?php
require_once '../config.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}
include '../header.php';
?>
<div class="card">
    <h2>Semua Peminjaman</h2>
    <?php
    $query = "SELECT p.*, u.username, u.nama_lengkap, b.judul FROM peminjaman p 
              JOIN users u ON p.user_id = u.id 
              JOIN buku b ON p.buku_id = b.id 
              ORDER BY p.tanggal_pinjam DESC";
    $result = mysqli_query($conn, $query);
    if(mysqli_num_rows($result) > 0){
        echo '<table>';
        echo '<tr><th>Peminjam</th><th>Buku</th><th>Tgl Pinjam</th><th>Rencana Kembali</th><th>Tgl Kembali</th><th>Status</th><th>Aksi</th></tr>';
        while($row = mysqli_fetch_assoc($result)){
            echo '<tr>';
            echo '<td data-label="Peminjam">'.htmlspecialchars($row['nama_lengkap']).' ('.$row['username'].')</td>';
            echo '<td data-label="Buku">'.htmlspecialchars($row['judul']).'</td>';
            echo '<td data-label="Tgl Pinjam">'.$row['tanggal_pinjam'].'</td>';
            echo '<td data-label="Rencana">'.$row['tanggal_kembali_rencana'].'</td>';
            echo '<td data-label="Tgl Kembali">'.($row['tanggal_kembali_aktual'] ? $row['tanggal_kembali_aktual'] : '-').'</td>';
            echo '<td data-label="Status">'.($row['status'] == 'dipinjam' ? 'Dipinjam' : 'Dikembalikan').'</td>';
            echo '<td data-label="Aksi">';
            if($row['status'] == 'dipinjam'){
                echo '<a href="../proses/kembali_buku.php?id='.$row['id'].'" class="btn btn-secondary" onclick="return confirm(\'Konfirmasi pengembalian?\')">Kembalikan</a>';
            } else {
                echo '-';
            }
            echo '</td>';
            echo '</tr>';
        }
        echo '</table>';
    } else {
        echo '<p>Belum ada peminjaman.</p>';
    }
    ?>
</div>
<?php include '../footer.php'; ?>