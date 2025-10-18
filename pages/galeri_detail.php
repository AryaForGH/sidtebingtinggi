<?php
include('../inc/header.php');
include('../inc/navbar.php');
include('../config/koneksi.php');

// Ambil ID album dari URL
$id_album = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Ambil data album
$query_album = mysqli_query($koneksi, "SELECT * FROM albums WHERE id = $id_album");
$album = mysqli_fetch_assoc($query_album);

if (!$album) {
  echo "<div class='container my-5'><div class='alert alert-danger'>Album tidak ditemukan.</div></div>";
  include('../inc/footer.php');
  exit;
}

// Ambil semua foto berdasarkan album_id
$query_foto = mysqli_query($koneksi, "SELECT * FROM photos WHERE album_id = $id_album ORDER BY id DESC");

// Debug jika query error
if (!$query_foto) {
  die("<div class='container my-5'><div class='alert alert-danger'>Query foto gagal: " . mysqli_error($koneksi) . "</div></div>");
}
?>

<style>
  .photo-card {
    border-radius: 10px;
    overflow: hidden;
    position: relative;
    transition: transform 0.3s ease;
    cursor: pointer;
  }
  .photo-card:hover {
    transform: scale(1.03);
  }
  .photo-card img {
    width: 100%;
    height: 220px;
    object-fit: cover;
  }
  .photo-overlay {
    position: absolute;
    bottom: 0;
    width: 100%;
    height: 60%;
    background: linear-gradient(to top, rgba(0,0,0,0.5), transparent);
    pointer-events: none;
  }
  .modal img {
    width: 100%;
    border-radius: 10px;
  }
</style>

<section class="hero-section2 text-center text-white d-flex align-items-center justify-content-center">
  <div class="overlay"></div>
  <div class="container position-relative">
      <h1 class="fw-bold display-5"><?= htmlspecialchars($album['nama_album']); ?></h1>
      <p class="lead"><?= htmlspecialchars($album['deskripsi']); ?></p>
  </div>
</section>

<div class="container my-5">
  <div class="mb-4 text-center">
    <h3 class="fw-bold text-primary">Foto dalam Album</h3>
    <p class="text-muted">Kegiatan dari album <b><?= htmlspecialchars($album['nama_album']); ?></b></p>
  </div>

  <div class="row g-4">
    <?php if (mysqli_num_rows($query_foto) > 0) { ?>
      <?php while ($foto = mysqli_fetch_assoc($query_foto)) { 
        // Pastikan file foto ada di folder admin/uploads/foto/
        $path_foto = "../admin/uploads/" . htmlspecialchars($foto['file_foto']);
        if (!file_exists($path_foto) || empty($foto['file_foto'])) {
          $path_foto = "../assets/img/noimage.png"; 
        }
      ?>
        <div class="col-md-4 col-lg-3">
          <div class="photo-card shadow-sm">
            <img src="<?= $path_foto; ?>" 
                 alt="<?= htmlspecialchars($foto['judul_foto']); ?>" 
                 data-bs-toggle="modal" 
                 data-bs-target="#fotoModal<?= $foto['id']; ?>">
            <div class="photo-overlay"></div>
          </div>
        </div>

        <div class="modal fade" id="fotoModal<?= $foto['id']; ?>" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content bg-dark text-center">
              <div class="modal-body p-0">
                <img src="<?= $path_foto; ?>" alt="<?= htmlspecialchars($foto['judul_foto']); ?>">
              </div>
              <div class="p-3 text-white">
                <h5><?= htmlspecialchars($foto['judul_foto']); ?></h5>
              </div>
            </div>
          </div>
        </div>
      <?php } ?>
    <?php } else { ?>
      <div class="text-center text-muted">
        <p>Belum ada foto untuk album ini.</p>
      </div>
    <?php } ?>
  </div>

  <div class="text-center mt-5">
    <a href="galeri.php" class="btn btn-secondary">
      <i class="bi bi-arrow-left"></i> Kembali ke Galeri
    </a>
  </div>
</div>

<?php include('../inc/footer.php'); ?>
