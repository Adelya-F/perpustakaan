<?php
require_once 'config.php';
include 'header.php';
?>

<div class="card">
    <h2>Selamat Datang di Pustaka13</h2>
    <p>Selamat datamg di Website Perpustakaan digital SMK Negeri 13 Bandung!</p>
    <p>Temukan koleksi buku terbaru hanya di Pustaka13</p>
</div>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
        <h3>Koleksi Buku Terbaru</h3>
        <a href="<?php echo $base_url; ?>buku.php" class="btn btn-secondary">Lihat Selengkapnya &rarr;</a>
    </div>
    
    <div class="book-slider">
        <?php
        $query = "SELECT * FROM buku ORDER BY created_at DESC LIMIT 10";
        $result = mysqli_query($conn, $query);
        if(mysqli_num_rows($result) > 0){
            while($row = mysqli_fetch_assoc($result)){
                echo '<div class="book-card">';
                echo '<div class="book-cover">📖</div>';
                echo '<h4>' . htmlspecialchars($row['judul']) . '</h4>';
                echo '<p>' . htmlspecialchars($row['penulis']) . '</p>';
                echo '<p class="stock">Stok: ' . $row['stok'] . '</p>';
                
                if(isset($_SESSION['user_id'])){
                    if($_SESSION['role'] == 'admin'){
                        echo '<a href="'.$base_url.'proses/edit_buku.php?id='.$row['id'].'" class="btn btn-secondary btn-small"> Edit</a>';
                    } else {
 
                        if($row['stok'] > 0){
                            echo '<a href="'.$base_url.'peminjaman.php?buku_id='.$row['id'].'" class="btn btn-primary btn-small">Pinjam</a>';
                        } else {
                            echo '<button class="btn btn-disabled" disabled>Stok Habis</button>';
                        }
                    }
                } else {
                    echo '<a href="'.$base_url.'login.php" class="btn btn-secondary btn-small">Login untuk Pinjam</a>';
                }
                echo '</div>';
            }
        } else {
            echo '<p>Belum ada buku.</p>';
        }
        ?>
    </div>
</div>

<style>
.book-slider {
    display: flex;
    overflow-x: auto;
    gap: 20px;
    padding: 10px 0 20px;
    scroll-behavior: smooth;
    -webkit-overflow-scrolling: touch;
    min-height: 280px;
}
.book-slider::-webkit-scrollbar {
    height: 10px;
}
.book-slider::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}
.book-slider::-webkit-scrollbar-thumb {
    background: #f06292;
    border-radius: 10px;
}
.book-card {
    flex: 0 0 200px;
    background: #fff0f5;
    border-radius: 15px;
    padding: 15px;
    text-align: center;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    transition: transform 0.3s;
}
.book-card:hover {
    transform: translateY(-5px);
}
.book-cover {
    font-size: 3rem;
    margin-bottom: 10px;
}
.book-card h4 {
    font-size: 1rem;
    margin: 10px 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.book-card p {
    font-size: 0.8rem;
    color: #666;
}
.stock {
    font-weight: bold;
    color: #4caf50;
}
.btn-small {
    padding: 5px 12px;
    font-size: 0.8rem;
    margin-top: 10px;
}
.btn-disabled {
    background-color: #ccc;
    color: #666;
    cursor: not-allowed;
    padding: 5px 12px;
    border-radius: 25px;
    display: inline-block;
}
@media (max-width: 768px) {
    .book-card {
        flex: 0 0 160px;
    }
    .book-cover {
        font-size: 2.5rem;
    }
}
</style>
<div class="card">
    <h3>Pinjaman saya</h3>
    <?php
    if(isset($_SESSION['user_id'])){
        $user_id = $_SESSION['user_id'];
        if($_SESSION['role'] == 'user'){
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
            echo '<td data-label="Tgl Kembali">'.($row['tanggal_kembali_aktual'] ? $row['tanggal_kembali_aktual'] : '-').'</td>';            echo '<td data-label="Status">'.($row['status'] == 'dipinjam' ? 'Dipinjam' : 'Dikembalikan').'</td>';
            echo '</tr>';
        }
        echo '</table>';
    } else {
        echo '<p>Belum ada peminjaman.</p>';
    }
}
    }else {
        echo '<p>Kamu belum Terdaftar</p>';
    }
    ?>
</div>
<?php include 'footer.php'; ?>