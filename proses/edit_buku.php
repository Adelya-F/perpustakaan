<?php
require_once '../config.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}
$id = (int)$_GET['id'];
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $penulis = mysqli_real_escape_string($conn, $_POST['penulis']);
    $penerbit = mysqli_real_escape_string($conn, $_POST['penerbit']);
    $tahun = (int)$_POST['tahun'];
    $stok = (int)$_POST['stok'];
    $query = "UPDATE buku SET judul='$judul', penulis='$penulis', penerbit='$penerbit', tahun=$tahun, stok=$stok WHERE id=$id";
    mysqli_query($conn, $query);
    header("Location: ../buku.php");
    exit;
}
$query = "SELECT * FROM buku WHERE id=$id";
$result = mysqli_query($conn, $query);
$buku = mysqli_fetch_assoc($result);
include '../header.php';
?>
<div class="card" style="max-width:500px; margin:auto;">
    <h2>Edit Buku</h2>
    <form method="POST">
        <div class="form-group"><label>Judul</label><input type="text" name="judul" value="<?php echo htmlspecialchars($buku['judul']); ?>" required></div>
        <div class="form-group"><label>Penulis</label><input type="text" name="penulis" value="<?php echo htmlspecialchars($buku['penulis']); ?>" required></div>
        <div class="form-group"><label>Penerbit</label><input type="text" name="penerbit" value="<?php echo htmlspecialchars($buku['penerbit']); ?>"></div>
        <div class="form-group"><label>Tahun</label><input type="number" name="tahun" value="<?php echo $buku['tahun']; ?>"></div>
        <div class="form-group"><label>Stok</label><input type="number" name="stok" value="<?php echo $buku['stok']; ?>" required></div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="<?php echo $base_url; ?>buku.php" class="btn btn-danger">Batal</a>
    </form>
</div>
<?php include '../footer.php'; ?>