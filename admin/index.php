<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
include('inc/db.php');
include('inc/header.php');
include('inc/navbar.php');
?>

<div class="container mt-5">
    <h3 class="mb-4">Selamat Datang, <?= $_SESSION['admin']; ?>!</h3>
    <div class="row">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3 text-center">
                <h5>Kelola Album</h5>
                <a href="albums.php" class="btn btn-primary mt-2">Lihat Album</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3 text-center">
                <h5>Kelola Foto</h5>
                <a href="photos.php" class="btn btn-success mt-2">Lihat Foto</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3 text-center">
                <h5>Kelola Pengumuman</h5>
                <a href="pengumuman.php" class="btn btn-warning mt-2">Lihat Pengumuman</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3 text-center">
                <h5>Kelola Produk</h5>
                <a href="produk.php" class="btn btn-warning mt-2">Lihat Produk</a>
            </div>
        </div>
    </div>
</div>

<?php include('inc/footer.php'); ?>
