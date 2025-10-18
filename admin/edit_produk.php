<?php
include('inc/db.php');
include('inc/header.php');
include('inc/navbar.php');

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM produk WHERE id=$id"));

if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $harga = $_POST['harga'];
    $gambar = $data['gambar'];

    if (!empty($_FILES['gambar']['name'])) {
        $file = $_FILES['gambar']['name'];
        $tmp = $_FILES['gambar']['tmp_name'];
        $ext = pathinfo($file, PATHINFO_EXTENSION);
        $new_name = time() . '.' . $ext;
        move_uploaded_file($tmp, "../assets/" . $new_name);
        $gambar = $new_name;
    }

    mysqli_query($conn, "UPDATE produk SET nama='$nama', deskripsi='$deskripsi', harga='$harga', gambar='$gambar' WHERE id=$id");
    echo "<script>alert('Produk berhasil diperbarui!'); window.location='produk.php';</script>";
}
?>

<div class="container py-5">
    <h3 class="fw-bold text-success mb-4">Edit Produk</h3>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Nama Produk</label>
            <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($data['nama']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" rows="4" class="form-control"><?= htmlspecialchars($data['deskripsi']) ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Harga</label>
            <input type="number" name="harga" class="form-control" value="<?= $data['harga'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Gambar Produk</label><br>
            <?php if($data['gambar']): ?>
                <img src="../assets/<?= $data['gambar'] ?>" alt="Gambar Produk" width="100" class="mb-2 rounded"><br>
            <?php endif; ?>
            <input type="file" name="gambar" class="form-control">
        </div>
        <button type="submit" name="update" class="btn btn-warning px-4">Perbarui</button>
        <a href="produk.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<?php include('inc/footer.php'); ?>
