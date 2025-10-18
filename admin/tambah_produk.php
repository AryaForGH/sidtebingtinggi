<?php
include('inc/db.php');
include('inc/header.php');
include('inc/navbar.php');

if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $harga = $_POST['harga'];
    $gambar = '';

    if (!empty($_FILES['gambar']['name'])) {
        $file = $_FILES['gambar']['name'];
        $tmp = $_FILES['gambar']['tmp_name'];
        $ext = pathinfo($file, PATHINFO_EXTENSION);
        $new_name = time() . '.' . $ext;
        move_uploaded_file($tmp, "../assets/" . $new_name);
        $gambar = $new_name;
    }

    $query = "INSERT INTO produk (nama, deskripsi, harga, gambar) VALUES ('$nama', '$deskripsi', '$harga', '$gambar')";
    mysqli_query($conn, $query);
    echo "<script>alert('Produk berhasil ditambahkan!'); window.location='produk.php';</script>";
}
?>

<div class="container py-5">
    <h3 class="fw-bold text-success mb-4">Tambah Produk</h3>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Nama Produk</label>
            <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" rows="4" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Harga</label>
            <input type="number" name="harga" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Gambar Produk</label>
            <input type="file" name="gambar" class="form-control">
        </div>
        <button type="submit" name="simpan" class="btn btn-success px-4">Simpan</button>
        <a href="produk.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<?php include('inc/footer.php'); ?>
