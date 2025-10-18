<?php
// inc/footer.php

$base_url = str_replace($_SERVER['DOCUMENT_ROOT'], '', str_replace('\\', '/', __DIR__ . '/../'));
$base_url = rtrim($base_url, '/');
?>
<footer class="bg-light border-top shadow-sm mt-5 py-4">
    <div class="container">
        <div class="row align-items-center">
            
            <div class="col-md-6 d-flex align-items-center mb-3 mb-md-0">
                <img src="<?= $base_url; ?>/assets/img/logomain.png" alt="Logo Kelompok 3 KKN" class="me-3" style="height: 60px;">
                <div class="text-start">
                    <h6 class="fw-bold text-success mb-1">Tim Pengembang Sistem Informasi</h6>
                    <p class="mb-0 text-muted">Tebing Tinggi — Kelompok 3 KKN ITPA</p>
                </div>
            </div>

            <div class="col-md-6 text-md-end text-center">
                <p class="mb-0 fw-bold text-success">© <?= date('Y'); ?> Tebing Tinggi</p>
                <small class="text-muted d-block mb-2">
                    Semua Hak Dilindungi. Dibangun dengan ❤️ oleh Tim Pengembang.
                </small>
                <p class="text-secondary mb-0" style="font-size: 0.9rem;">
                    <i class="bi bi-geo-alt-fill text-success"></i>
                    Tebing Tinggi, Kec. Dempo Selatan, Kota Pagar Alam, Prov. Sumatera Selatan
                </p>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
