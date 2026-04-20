<?php
require_once 'config.php';
include 'header.php';
$is_user = (isset($_SESSION['user_id']) && $_SESSION['role'] == 'user');
$is_admin = (isset($_SESSION['user_id']) && $_SESSION['role'] == 'admin');
?>

<div class="card">
    <h2>Selamat Datang di PustakaKu</h2>
    <p>Temukan berbagai koleksi buku menarik dan lakukan peminjaman dengan mudah.</p>
</div>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
        <h3>📚 Koleksi Buku Terbaru</h3>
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
                if($row['stok'] > 0){
                    if($is_user){
                        echo '<a href="'.$base_url.'peminjaman.php?buku_id='.$row['id'].'" class="btn btn-primary btn-small">Pinjam</a>';
                    } elseif($is_admin){
                        echo '<span class="btn-disabled">Admin tidak bisa pinjam</span>';
                    } else {
                        echo '<a href="'.$base_url.'login.php" class="btn btn-secondary btn-small">Login untuk Pinjam</a>';
                    }
                } else {
                    echo '<span class="btn-disabled">Stok Habis</span>';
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
.book-slider::-webkit-scrollbar-thumb:hover {
    background: #e91e63;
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
    font-size: 0.8rem;
    margin-top: 10px;
}
@media (max-width: 768px) {
    .book-card {
        flex: 0 0 160px;
    }
    .book-cover {
        font-size: 2.5rem;
    }
    .book-card h4 {
        font-size: 0.9rem;
    }
}
</style>

<?php include 'footer.php'; ?>