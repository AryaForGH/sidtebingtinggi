

<?php
include('inc/header.php'); 
include('inc/navbar.php'); 
include('admin/inc/db.php');

// Ambil pengumuman yang tampil_popup = 1 DAN masih dalam 1 hari sejak dibuat
$popup = mysqli_query($conn, "
    SELECT * FROM pengumuman 
    WHERE tampil_popup = 1 
    AND created_at >= NOW() - INTERVAL 1 DAY
    ORDER BY created_at DESC 
    LIMIT 1
");

$popup_data = mysqli_fetch_assoc($popup);
?>

<?php if($popup_data): ?>
<!-- Modal Pop-up -->
<div class="modal fade" id="popupPengumuman" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content shadow-lg">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title"><?= htmlspecialchars($popup_data['judul']) ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <?= nl2br($popup_data['isi']) ?>
      </div>
    </div>
  </div>
</div>

<script>
window.addEventListener('load', () => {
  var popup = new bootstrap.Modal(document.getElementById('popupPengumuman'));
  popup.show();
});
</script>
<?php endif; ?>


<section class="hero-section text-center text-white d-flex align-items-center justify-content-center">
    <div class="overlay"></div>
    <div class="container position-relative">
        <h1 class="fw-bold display-5">Selamat Datang di Website Tebing Tinggi Pagar Alam</h1>
        <p class="lead">Desa yang maju, mandiri, dan berdaya saing dengan semangat gotong royong.</p>
        <a href="pages/profil_desa.php" class="btn btn-success btn-lg mt-3">Lihat Profil Desa</a>
    </div>
</section>

<div class="container mt-5 mb-5">
<section class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-body text-center p-5">
                        <h2 class="fw-bold text-success mb-2">Tebing Tinggi</h2>
                        <p class="text-muted mb-4">
                            Kecamatan Dempo Selatan — Kota Pagar Alam, Provinsi Sumatera Selatan
                        </p>
                        <hr class="w-25 mx-auto border-success opacity-75">
                        <p class="lead text-secondary mt-4">
                            Tebing Tinggi dikenal sebagai desa dengan keindahan alam. Dengan situs batu Megalith,
                            memberikan sejarah dan cerita yang dapat membuat pengunjung terpesona.   
                            Sistem informasi ini dibuat untuk memudahkan masyarakat dalam mengakses data, berita,
                            dan pelayanan desa secara online.
                        </p>
                        <a href="pages/profil_desa.php" class="btn btn-outline-success mt-3 px-4">
                            Selengkapnya
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container my-5">
    

    <!-- Statistik Desa -->
    <div class="row text-center my-5">
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm p-4">
                <i class="bi bi-people fs-1 text-success mb-3"></i>
                <h3 class="fw-bold">
                    <span class="count" data-target="2171">0</span>+
                </h3>
                <p class="text-muted mb-0">Jumlah Penduduk</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm p-4">
                <i class="bi bi-house-door fs-1 text-primary mb-3"></i>
                <h3 class="fw-bold">
                    <span class="count" data-target="321">0</span> per KM
                </h3>
                <p class="text-muted mb-0">Kepadatan Penduduk</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm p-4">
                <i class="bi bi-tree fs-1 text-success mb-3"></i>
                <h3 class="fw-bold">
                    <span class="count" data-target="675">0</span> Ha
                </h3>
                <p class="text-muted mb-0">Luas Wilayah</p>
            </div>
        </div>
    </div>
</div>


  

       
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
  const counters = document.querySelectorAll('.count');
  const speed = 200;

  const animateCount = () => {
    counters.forEach(counter => {
      const target = +counter.getAttribute('data-target');
      const updateCount = () => {
        const value = +counter.innerText;
        const increment = target / speed;
        if (value < target) {
          counter.innerText = Math.ceil(value + increment);
          setTimeout(updateCount, 10);
        } else {
          counter.innerText = target.toLocaleString();
        }
      };
      updateCount();
    });
  };

  const section = document.querySelector('.row.text-center');
  const observer = new IntersectionObserver(entries => {
    if (entries[0].isIntersecting) {
      animateCount();
      observer.unobserve(section);
    }
  }, { threshold: 0.5 });

  observer.observe(section);
});
</script>


<?php include('inc/footer.php'); ?>
