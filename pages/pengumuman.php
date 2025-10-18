<?php
include('../inc/header.php');
include('../inc/navbar.php');
include('../admin/inc/db.php'); // Path ke db.php

// Ambil semua pengumuman, urut dari terbaru
$query = "SELECT * FROM pengumuman ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengumuman Desa Tebing Tinggi</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- Header -->
<div class="container py-5">
    <h1 class="mb-4">📢 Semua Pengumuman</h1>
    
    <?php if(mysqli_num_rows($result) > 0): ?>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="card mb-3 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($row['judul']) ?></h5>
                    <p class="card-text"><?= nl2br(htmlspecialchars($row['isi'])) ?></p>
                    <p class="text-muted mb-0">
                        <small>Diposting pada: <?= date('d M Y, H:i', strtotime($row['created_at'])) ?></small>
                        <?php if($row['tampil_popup']): ?>
                            <span class="badge bg-success ms-2">Pop-up</span>
                        <?php endif; ?>
                    </p>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p class="text-muted">Belum ada pengumuman tersedia.</p>
    <?php endif; ?>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php include('../inc/footer.php'); ?>
