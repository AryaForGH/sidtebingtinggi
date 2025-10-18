<?php
include('inc/db.php');

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM produk WHERE id=$id"));

if ($data['gambar'] && file_exists("../assets/".$data['gambar'])) {
    unlink("../assets/".$data['gambar']);
}

mysqli_query($conn, "DELETE FROM produk WHERE id=$id");
echo "<script>alert('Produk berhasil dihapus!'); window.location='produk.php';</script>";
