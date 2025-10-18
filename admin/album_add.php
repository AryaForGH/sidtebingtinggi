<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
include('inc/db.php');

if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $tanggal = date('Y-m-d');
    $cover = null;

    // Folder upload
    $target_dir = "../uploads/";

    // Pastikan folder uploads ada, jika belum maka buat
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    // Upload cover
    if (!empty($_FILES['cover']['name'])) {
        $cover = time() . '_' . basename($_FILES['cover']['name']);
        $target_file = $target_dir . $cover;

        if (!move_uploaded_file($_FILES['cover']['tmp_name'], $target_file)) {
            echo "<div class='alert alert-danger mt-3'>Gagal mengupload cover!</div>";
        }
    }

    // Simpan ke database
    $query = "INSERT INTO albums (nama_album, deskripsi, cover, tanggal) 
              VALUES ('$nama', '$deskripsi', '$cover', '$tanggal')";
    mysqli_query($conn, $query);

    header("Location: albums.php");
    exit;
}

include('inc/header.php');
include('inc/navbar.php');
?>

<div class="container mt-5">
    <h3>Tambah Album</h3>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Nama Album</label>
            <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label>Cover Album</label>
            <input type="file" name="cover" class="form-control">
        </div>
        <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
        <a href="albums.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<?php include('inc/footer.php'); ?>
