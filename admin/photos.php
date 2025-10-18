<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
include('inc/db.php');
include('inc/header.php');
include('inc/navbar.php');

$query = "SELECT photos.*, albums.nama_album 
          FROM photos 
          JOIN albums ON photos.album_id = albums.id 
          ORDER BY photos.id DESC";
$result = mysqli_query($conn, $query);
?>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Daftar Foto</h3>
        <a href="photo_add.php" class="btn btn-primary">+ Tambah Foto</a>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Album</th>
                <th>Judul Foto</th>
                <th>Gambar</th>
                <th>Tanggal Upload</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($row['nama_album']); ?></td>
                <td><?= htmlspecialchars($row['judul_foto']); ?></td>
                <td><img src="uploads/<?= $row['file_foto']; ?>" width="80"></td>
                <td><?= $row['tanggal_upload']; ?></td>
                <td>
                    <a href="photo_delete.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus foto ini?')">Hapus</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include('inc/footer.php'); ?>
