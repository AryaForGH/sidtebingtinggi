<?php
include('../inc/header.php');
include('../inc/navbar.php');
?>

<!-- Hero Section -->
<section class="hero-section2 d-flex align-items-center justify-content-center text-white text-center">
    <div class="overlay"></div>
    <div class="container position-relative">
        <h1 class="fw-bold display-5">Pertanyaan yang Sering Diajukan (FAQ)</h1>
        <p class="lead">Temukan jawaban atas pertanyaan umum seputar website dan pelayanan Desa Tebing Tinggi.</p>
    </div>
</section>

<!-- FAQ Content -->
<section class="py-5">
    <div class="container">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body p-5">
                <h3 class="mb-4 text-success"><i class="bi bi-question-circle"></i> Daftar Pertanyaan</h3>
                <div class="accordion" id="faqAccordion">

                    <!-- FAQ 1 -->
                    <div class="accordion-item mb-3">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true">
                                Apa tujuan dari Website Sistem Informasi Desa Tebing Tinggi?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Website ini dibuat untuk memberikan kemudahan kepada masyarakat dalam mengakses informasi, data desa, berita, dan layanan publik secara digital. 
                                Tujuannya adalah untuk meningkatkan transparansi dan pelayanan kepada warga Desa Tebing Tinggi.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 2 -->
                    <div class="accordion-item mb-3">
                        <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false">
                                Siapa yang mengelola website ini?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Website ini dikelola oleh <strong>Admin Desa ak</strong> bersama tim pengembang dari <strong>Kelompok 3 KKN Institut Teknologi Pagar Alam</strong>. 
                                Admin desa bertanggung jawab memperbarui konten dan informasi yang tersedia.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 3 -->
                    <div class="accordion-item mb-3">
                        <h2 class="accordion-header" id="headingThree">
                            <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false">
                                Bagaimana jika saya menemukan kesalahan informasi?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Anda dapat langsung menghubungi pengembang atau admin melalui halaman <a href="bantuan.php" class="text-success fw-semibold">Bantuan</a> 
                                untuk melaporkan kesalahan atau memberikan saran perbaikan.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 4 -->
                    <div class="accordion-item mb-3">
                        <h2 class="accordion-header" id="headingFour">
                            <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false">
                                Apakah data pengguna disimpan secara aman?
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Ya, kami menjamin keamanan data pengguna dengan sistem enkripsi dan pembatasan akses hanya untuk pihak berwenang. 
                                Website ini bersifat <strong>privasi</strong> dan hanya dapat dikelola oleh admin resmi desa.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 5 -->
                    <div class="accordion-item mb-3">
                        <h2 class="accordion-header" id="headingFive">
                            <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false">
                                Bagaimana cara menampilkan informasi desa saya di website ini?
                            </button>
                        </h2>
                        <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Jika Anda merupakan bagian dari perangkat desa atau memiliki informasi penting untuk ditampilkan, 
                                silakan hubungi admin desa melalui kontak yang tersedia di halaman <a href="bantuan.php" class="text-success fw-semibold">Bantuan</a>.
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<?php include('../inc/footer.php'); ?>
