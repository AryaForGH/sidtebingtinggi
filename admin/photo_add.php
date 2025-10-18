<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include('inc/db.php');

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$albums = mysqli_query($conn, "SELECT * FROM albums ORDER BY nama_album ASC");

if (isset($_POST['simpan'])) {
    $album_id = $_POST['album_id'];
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);

    // Pastikan folder upload tersedia
    $upload_dir = 'uploads/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    // Proses upload file
    $file_name = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];
    $file_new = time() . '_' . basename($file_name);
    $target_file = $upload_dir . $file_new;

    if (move_uploaded_file($file_tmp, $target_file)) {
        $query = "INSERT INTO photos (album_id, judul_foto, file_foto) 
                  VALUES ('$album_id', '$judul', '$file_new')";
        $result = mysqli_query($conn, $query);

        if ($result) {
            header("Location: photos.php?success=1");
            exit;
        } else {
            echo "<div class='alert alert-danger mt-3'>Gagal menyimpan ke database: " . mysqli_error($conn) . "</div>";
        }
    } else {
        echo "<div class='alert alert-warning mt-3'>Gagal mengupload file. Periksa folder uploads/.</div>";
    }
}

include('inc/header.php');
include('inc/navbar.php');
?>

<div class="container mt-5">
    <h3>Tambah Foto</h3>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Pilih Album</label>
            <select name="album_id" class="form-control" required>
                <option value="">-- Pilih Album --</option>
                <?php while ($row = mysqli_fetch_assoc($albums)): ?>
                    <option value="<?= $row['id']; ?>"><?= htmlspecialchars($row['nama_album']); ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Judul Foto</label>
            <input type="text" name="judul" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>File Foto</label>
            <input type="file" name="file" class="form-control" accept="image/*" required>
        </div>

        <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
        <a href="photos.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<?php include('inc/footer.php'); ?>
