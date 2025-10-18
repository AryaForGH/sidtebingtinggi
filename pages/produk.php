<?php
include('../inc/header.php');
include('../inc/navbar.php');
include('../admin/inc/db.php');

// Ambil semua produk dari database (urutkan dari terbaru)
$produk = mysqli_query($conn, "SELECT * FROM produk ORDER BY created_at DESC");
?>

<section class="hero-section2 d-flex align-items-center justify-content-center">
    <div class="overlay"></div>
    <div class="container position-relative text-center">
        <h1 class="fw-bold display-5">Produk Desa Tebing Tinggi</h1>
        <p class="lead">Temukan berbagai produk unggulan hasil karya masyarakat desa.</p>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h3 class="fw-bold text-success">🛍️ Daftar Produk</h3>
            <p class="text-muted">Produk-produk lokal dengan kualitas terbaik dari Desa Tebing Tinggi</p>
        </div>

        <div class="row g-4">
            <?php if (mysqli_num_rows($produk) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($produk)): ?>
                    <div class="col-md-4 col-sm-6">
                        <div class="card shadow-sm border-0 h-100">
                            <?php if ($row['gambar']): ?>
                                <img src="../assets/<?= htmlspecialchars($row['gambar']) ?>" 
                                     class="card-img-top" 
                                     alt="<?= htmlspecialchars($row['nama']) ?>" 
                                     style="height: 220px; object-fit: cover;">
                            <?php else: ?>
                                <img src="../assets/default.png" 
                                     class="card-img-top" 
                                     alt="Tidak ada gambar" 
                                     style="height: 220px; object-fit: cover;">
                            <?php endif; ?>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title fw-bold text-success"><?= htmlspecialchars($row['nama']) ?></h5>
                                <p class="card-text text-muted small flex-grow-1">
                                    <?= nl2br(substr($row['deskripsi'], 0, 100)) ?>...
                                </p>
                                <div class="mt-3">
                                    <p class="fw-bold text-primary mb-2">Rp <?= number_format($row['harga'], 0, ',', '.') ?></p>
                                    <a href="#" class="btn btn-outline-success w-100" data-bs-toggle="modal" data-bs-target="#detail<?= $row['id'] ?>">Lihat Detail</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Detail Produk -->
                    <div class="modal fade" id="detail<?= $row['id'] ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title"><?= htmlspecialchars($row['nama']) ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <?php if ($row['gambar']): ?>
                                        <img src="../assets/<?= htmlspecialchars($row['gambar']) ?>" 
                                             class="img-fluid rounded mb-3" 
                                             alt="<?= htmlspecialchars($row['nama']) ?>">
                                    <?php endif; ?>
                                    <p><?= nl2br(htmlspecialchars($row['deskripsi'])) ?></p>
                                    <p class="fw-bold text-primary">Harga: Rp <?= number_format($row['harga'], 0, ',', '.') ?></p>
                                    <p class="text-muted small">Diterbitkan pada: <?= date('d M Y', strtotime($row['created_at'])) ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="bi bi-box-seam display-6 text-muted"></i>
                    <h5 class="mt-3 text-muted">Belum ada produk yang ditambahkan</h5>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include('../inc/footer.php'); ?>
