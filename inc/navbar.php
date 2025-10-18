<?php
// inc/navbar.php
include(__DIR__ . '/../config.php'); 
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold text-white" href="<?= $BASE_URL; ?>">
            Tebing Tinggi
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav ms-auto">
        <li class="nav-item">
            <a class="nav-link text-white" href="<?= $BASE_URL; ?>">Beranda</a>
        </li>

        <li class="nav-item">
            <a class="nav-link text-white" href="<?= $BASE_URL; ?>pages/profil_desa.php">Profil </a>
        </li>

        <li class="nav-item">
            <a class="nav-link text-white" href="<?= $BASE_URL; ?>pages/pengumuman.php">Pengumuman</a>
        </li>

        <li class="nav-item">
            <a class="nav-link text-white" href="<?= $BASE_URL; ?>pages/sejarah.php">Sejarah</a>
        </li>

        <li class="nav-item">
            <a class="nav-link text-white" href="<?= $BASE_URL; ?>pages/galeri.php">Galeri</a>
        </li>

        

        

        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-white" href="#" id="tentangDesaDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                Lainnya
            </a>
            <ul class="dropdown-menu dropdown-menu-end bg-dark border-0 shadow">
                <li>
                    <a class="dropdown-item text-white" href="<?= $BASE_URL; ?>pages/peta.php">Peta</a>
                </li>
                <li>
                    <a class="dropdown-item text-white" href="<?= $BASE_URL; ?>pages/produk.php">Produk</a>
                </li>
                <li>
                    <a class="dropdown-item text-white" href="<?= $BASE_URL; ?>pages/pengembang.php">Pengembang</a>
                </li>
                <li>
                    <a class="dropdown-item text-white" href="<?= $BASE_URL; ?>pages/bantuan.php">Bantuan</a>
                </li>
                <li>
                    <a class="dropdown-item text-white" href="<?= $BASE_URL; ?>pages/faq.php">FAQ</a>
                </li>
                <li>
                    <a class="dropdown-item text-white" href="<?= $BASE_URL; ?>admin/login.php">ADMIN</a>
                </li>
            </ul>
        </li>
    </ul>
</div>

    </div>
</nav>
