<?php
require_once 'config.php';
include 'header.php';
?>

<div class="card">
    <h2>Selamat Datang di PustakaKu</h2>
    <p>Temukan berbagai koleksi buku menarik dan lakukan peminjaman dengan mudah.</p>
</div>

<div class="card">
    <h3>Buku Terbaru</h3>
    <?php
    $query = "SELECT * FROM buku ORDER BY created_at DESC LIMIT 4";
    $result = mysqli_query($conn, $query);
    if(mysqli_num_rows($result) > 0){
        echo '<div style="display:flex; flex-wrap:wrap; gap:20px;">';
        while($row = mysqli_fetch_assoc($result)){
            echo '<div style="background:#fff0f5; padding:15px; border-radius:15px; flex:1; min-width:200px;">';
            echo '<h4>' . htmlspecialchars($row['judul']) . '</h4>';
            echo '<p>Penulis: ' . htmlspecialchars($row['penulis']) . '</p>';
            echo '<p>Stok: ' . $row['stok'] . '</p>';
            echo '</div>';
        }
        echo '</div>';
    } else {
        echo '<p>Belum ada buku.</p>';
    }
    ?>
</div>

<?php include 'footer.php'; ?>