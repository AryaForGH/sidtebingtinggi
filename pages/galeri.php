<?php
include('../inc/header.php');
include('../inc/navbar.php');
include('../config/koneksi.php');

$query_album = mysqli_query($koneksi, "SELECT * FROM albums ORDER BY tanggal DESC");

if (!$query_album) {
  die("Query Error: " . mysqli_error($koneksi));
}
?>

<style>
  .album-card {
    border: none;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border-radius: 15px;
    background: #fff;
  }

  .album-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
  }

  .album-card img {
    height: 240px;
    object-fit: cover;
    width: 100%;
    transition: transform 0.4s ease;
  }

  .album-card:hover img {
    transform: scale(1.05);
  }

  .album-overlay {
    position: absolute;
    bottom: 0;
    width: 100%;
    height: 60%;
    background: linear-gradient(to top, rgba(0,0,0,0.6), transparent);
    border-bottom-left-radius: 15px;
    border-bottom-right-radius: 15px;
    pointer-events: none; /* ✅ biar tombol bisa diklik */
  }

  .card-body h5 {
    font-weight: 600;
  }

  .btn-view {
    border-radius: 50px;
    padding: 6px 18px;
    font-size: 0.9rem;
  }
</style>

<section class="hero-section2 text-center text-white d-flex align-items-center justify-content-center">
  <div class="overlay"></div>
  <div class="container position-relative">
      <h1 class="fw-bold display-5">Galeri Kegiatan</h1>
      <p class="lead">Dokumentasi berbagai kegiatan di Desa Tebing Tinggi.</p>
  </div>
</section>

<div class="container my-5">
  <div class="text-center mb-5">
    <h2 class="fw-bold text-primary">Album Kegiatan</h2>
    <p class="text-muted">Kumpulan dokumentasi dari berbagai momen penting di Desa Tebing Tinggi.</p>
  </div>

  <div class="row g-4">
    <?php while ($album = mysqli_fetch_assoc($query_album)) { ?>
      <div class="col-md-6 col-lg-4">
        <div class="album-card position-relative shadow-sm">
          <img src="../uploads/<?php echo $album['cover']; ?>" 
               alt="Album Cover" 
               onerror="this.src='../assets/img/noimage.jpg'">
          <div class="album-overlay"></div>
          <div class="card-body text-center p-4">
            <h5 class="card-title text-dark mb-2"><?php echo $album['nama_album']; ?></h5>
            <p class="card-text text-muted small mb-3">
              <?php echo substr($album['deskripsi'], 0, 90); ?>...
            </p>
            <a href="galeri_detail.php?id=<?php echo $album['id']; ?>" 
               class="btn btn-primary btn-view">
               <i class="bi bi-images me-1"></i> Lihat Foto
            </a>
          </div>
        </div>
      </div>
    <?php } ?>
  </div>
</div>

<?php include('../inc/footer.php'); ?>
