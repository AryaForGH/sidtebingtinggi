<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
include('inc/db.php');

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM albums WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $cover = $data['cover'];

    if (!empty($_FILES['cover']['name'])) {
        $cover = time() . '_' . $_FILES['cover']['name'];
        move_uploaded_file($_FILES['cover']['tmp_name'], 'uploads/' . $cover);
    }

    mysqli_query($conn, "UPDATE albums SET nama_album='$nama', deskripsi='$deskripsi', cover='$cover' WHERE id='$id'");
    header("Location: albums.php");
    exit;
}

include('inc/header.php');
include('inc/navbar.php');
?>

<div class="container mt-5">
    <h3>Edit Album</h3>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Nama Album</label>
            <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($data['nama_album']); ?>" required>
        </div>
        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control"><?= htmlspecialchars($data['deskripsi']); ?></textarea>
        </div>
        <div class="mb-3">
            <label>Cover Album</label><br>
            <?php if ($data['cover']): ?>
                <img src="uploads/<?= $data['cover']; ?>" width="100" class="mb-2"><br>
            <?php endif; ?>
            <input type="file" name="cover" class="form-control">
        </div>
        <button type="submit" name="update" class="btn btn-primary">Perbarui</button>
        <a href="albums.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<?php include('inc/footer.php'); ?>
