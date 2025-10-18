<?php
include('inc/header.php');
include('inc/navbar.php');
include('inc/db.php');

$result = mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC");
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-success">Daftar Produk</h3>
        <a href="tambah_produk.php" class="btn btn-success"><i class="bi bi-plus-circle"></i> Tambah Produk</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-success">
                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Deskripsi</th>
                    <th>Harga</th>
                    <th>Gambar</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['nama']) ?></td>
                    <td><?= nl2br(substr($row['deskripsi'], 0, 80)) ?>...</td>
                    <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                    <td>
                        <?php if($row['gambar']): ?>
                            <img src="../assets/<?= $row['gambar'] ?>" alt="Gambar Produk" width="70" class="rounded">
                        <?php else: ?>
                            <span class="text-muted">Tidak ada</span>
                        <?php endif; ?>
                    </td>
                    <td><?= $row['created_at'] ?></td>
                    <td>
                        <a href="edit_produk.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil">Edit</i></a>
                        <a href="hapus_produk.php?id=<?= $row['id'] ?>" onclick="return confirm('Hapus produk ini?')" class="btn btn-danger btn-sm"><i class="bi bi-trash">Hapus</i></a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include('inc/footer.php'); ?>
