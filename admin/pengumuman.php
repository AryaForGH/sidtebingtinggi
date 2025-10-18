<?php
include('inc/header.php');
include('inc/navbar.php');
include('inc/db.php');

// Handle tambah pengumuman
if (isset($_POST['tambah'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi = mysqli_real_escape_string($conn, $_POST['isi']);
    $popup = isset($_POST['popup']) ? 1 : 0;

    $query = "INSERT INTO pengumuman (judul, isi, tampil_popup) VALUES ('$judul', '$isi', '$popup')";
    mysqli_query($conn, $query);
    header("Location: pengumuman.php");
}

// Handle edit pengumuman
if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi = mysqli_real_escape_string($conn, $_POST['isi']);
    $popup = isset($_POST['popup']) ? 1 : 0;

    $query = "UPDATE pengumuman SET judul='$judul', isi='$isi', tampil_popup='$popup' WHERE id=$id";
    mysqli_query($conn, $query);
    header("Location: pengumuman.php");
}

// Handle hapus pengumuman
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM pengumuman WHERE id=$id");
    header("Location: pengumuman.php");
}

// Ambil semua pengumuman
$pengumuman = mysqli_query($conn, "SELECT * FROM pengumuman ORDER BY created_at DESC");
?>

<div class="container py-5">
    <h2 class="mb-4">📢 Kelola Pengumuman</h2>

    <!-- Form Tambah/Edit -->
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h5 class="card-title">Tambah Pengumuman Baru</h5>
            <form method="POST">
                <div class="mb-3">
                    <label>Judul</label>
                    <input type="text" name="judul" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Isi Pengumuman</label>
                    <textarea name="isi" class="form-control" rows="4" required></textarea>
                </div>
                <div class="form-check mb-3">
                    <input type="checkbox" class="form-check-input" name="popup" id="popupCheck">
                    <label class="form-check-label" for="popupCheck">Tampilkan sebagai pop-up</label>
                </div>
                <button type="submit" name="tambah" class="btn btn-primary">Tambah Pengumuman</button>
            </form>
        </div>
    </div>

    <!-- Tabel Pengumuman -->
    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title mb-3">Daftar Pengumuman</h5>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Judul</th>
                        <th>Isi</th>
                        <th>Popup</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while($row = mysqli_fetch_assoc($pengumuman)): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $row['judul'] ?></td>
                            <td><?= $row['isi'] ?></td>
                            <td><?= $row['tampil_popup'] ? 'Ya' : 'Tidak' ?></td>
                            <td>
                                <!-- Edit Modal Trigger -->
                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id'] ?>">Edit</button>
                                <a href="?hapus=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin hapus?')">Hapus</a>
                            </td>
                        </tr>

                        <!-- Modal Edit -->
                        <div class="modal fade" id="editModal<?= $row['id'] ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form method="POST">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Pengumuman</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                            <div class="mb-3">
                                                <label>Judul</label>
                                                <input type="text" name="judul" class="form-control" value="<?= $row['judul'] ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label>Isi</label>
                                                <textarea name="isi" class="form-control" rows="4" required><?= $row['isi'] ?></textarea>
                                            </div>
                                            <div class="form-check">
                                                <input type="checkbox" class="form-check-input" name="popup" id="popupCheck<?= $row['id'] ?>" <?= $row['tampil_popup'] ? 'checked' : '' ?>>
                                                <label class="form-check-label" for="popupCheck<?= $row['id'] ?>">Tampilkan sebagai pop-up</label>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" name="edit" class="btn btn-primary">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include('../inc/footer.php'); ?>
