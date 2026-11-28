<?php
/**
 * BahariGIS — Public Footer Template
 */
?>
<!-- Footer Bahari -->
<footer class="footer-bahari">
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-4 col-md-6">
                <div class="footer-brand d-flex align-items-center gap-2">
                    <img src="assets/img/logo_pantai_jumiang.jpg" alt="Logo WebGIS Wisata Bahari Pamekasan" class="brand-logo-img">
                    <div class="d-flex flex-column">
                        <span class="fs-4 fw-bold text-white lh-1">Bahari<span class="text-info">GIS</span> Pamekasan</span>
                        <small class="text-white-50 mt-1" style="font-size: 0.72rem;"><i class="bi bi-geo-alt-fill text-warning me-1"></i>Kabupaten Pamekasan, Pulau Madura</small>
                    </div>
                </div>
                <p class="text-secondary small" style="line-height: 1.8;">
                    Sistem Informasi Geografis (WebGIS) pemetaan spasial komprehensif seluruh titik destinasi wisata bahari dan pesisir di Kabupaten Pamekasan, Madura: Pantai Jumiang, Pantai Talang Siring, Pantai Batu Kerbuy (Pantura), Pantai The Legend, Ekowisata Mangrove Lembung, Pelabuhan Branta, dan Eduwisata Garam Bunder.
                </p>
                <div class="d-flex gap-2 mt-3">
                    <span class="badge bg-secondary bg-opacity-25 text-light px-3 py-2 rounded-pill small">
                        <i class="bi bi-database me-1"></i> <?= getDBStatus() ?>
                    </span>
                </div>
            </div>

            <div class="col-lg-2 col-md-3 col-6">
                <h6 class="text-white fw-bold mb-3">Eksplorasi</h6>
                <a href="index.php" class="footer-link">Beranda</a>
                <a href="index.php#sectionPeta" class="footer-link">Peta Persebaran</a>
                <a href="daftar-wisata.php" class="footer-link">Katalog Destinasi</a>
                <a href="tentang.php" class="footer-link">Dokumentasi SDD</a>
            </div>

            <div class="col-lg-3 col-md-3 col-6">
                <h6 class="text-white fw-bold mb-3">Kategori Wisata Bahari</h6>
                <a href="daftar-wisata.php?kategori=1" class="footer-link">Pantai Pasir & Pesisir</a>
                <a href="daftar-wisata.php?kategori=2" class="footer-link">Tebing Karang & Panorama</a>
                <a href="daftar-wisata.php?kategori=3" class="footer-link">Karang Pantura (Pasean)</a>
                <a href="daftar-wisata.php?kategori=4" class="footer-link">Ekowisata Mangrove</a>
                <a href="daftar-wisata.php?kategori=5" class="footer-link">Dermaga & Nelayan</a>
                <a href="daftar-wisata.php?kategori=6" class="footer-link">Eduwisata Garam</a>
            </div>

            <div class="col-lg-3 col-md-12">
                <h6 class="text-white fw-bold mb-3">Teknologi Web GIS</h6>
                <p class="text-secondary small mb-2">Tugas Akademik S1 Sistem Informasi — Manajemen Web GIS.</p>
                <div class="d-flex flex-wrap gap-2">
                    <span class="badge bg-dark border border-secondary text-info">Leaflet.js 1.9</span>
                    <span class="badge bg-dark border border-secondary text-light">OpenStreetMap & Esri</span>
                    <span class="badge bg-dark border border-secondary text-warning">PHP <?= PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION ?></span>
                    <span class="badge bg-dark border border-secondary text-primary">MySQL / SQLite WAL</span>
                    <span class="badge bg-dark border border-secondary text-danger">Bootstrap 5.3</span>
                </div>
            </div>
        </div>

        <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <div>
                &copy; <?= date('Y') ?> <strong>BahariGIS Pamekasan</strong> — SIG Wisata Bahari Kabupaten Pamekasan. Hak Cipta Dilindungi.
            </div>
            <div class="text-secondary small">
                Disporapar Kabupaten Pamekasan & Pokdarwis Pesisir Madura
            </div>
        </div>
    </div>
</footer>

<!-- Modal Detail Wisata (KF-04) -->
<div class="modal fade" id="detailWisataModal" tabindex="-1" aria-labelledby="detailWisataModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header modal-wisata-header border-0 py-3">
                <h5 class="modal-title font-serif text-white d-flex align-items-center gap-2" id="detailWisataModalLabel">
                    <i class="bi bi-geo-alt-fill text-warning"></i> Detail Titik Lokasi Wisata Bahari Pamekasan
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4" id="detailWisataContent">
                <!-- Konten dinamis dimuat via app.js -->
            </div>
        </div>
    </div>
</div>

<!-- Modal Informasi Tiket Masuk & Tarif Wisata Bahari Pamekasan -->
<div class="modal fade" id="modalInfoTiket" tabindex="-1" aria-labelledby="modalInfoTiketLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-ocean-gradient text-white border-0 py-3">
                <h5 class="modal-title font-serif d-flex align-items-center gap-2" id="modalInfoTiketLabel">
                    <i class="bi bi-ticket-perforated-fill text-warning"></i> Rincian Tarif Tiket Wisata Bahari Pamekasan
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="alert alert-info border-0 rounded-3 d-flex align-items-center gap-3 mb-3">
                    <i class="bi bi-info-circle-fill fs-3 text-primary"></i>
                    <div class="small">
                        <strong>Tarif Wisata Bahari Resmi:</strong> Tarif retribusi berkisar antara <strong>Rp 2.000 s/d Rp 5.000 / orang</strong> sesuai ketentuan Pokdarwis dan Dinas Pariwisata Pamekasan.
                    </div>
                </div>

                <h6 class="fw-bold text-ocean-primary mb-2"><i class="bi bi-card-checklist me-1"></i> Rincian Tarif per Destinasi:</h6>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-3 small">
                        <thead class="table-light">
                            <tr>
                                <th>Objek Wisata Bahari</th>
                                <th>Kecamatan</th>
                                <th class="text-end">Tarif Tiket</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Pantai Jumiang (Tebing & Pasir)</strong></td>
                                <td>Pademawu</td>
                                <td class="text-end text-success fw-bold">Rp 5.000</td>
                            </tr>
                            <tr>
                                <td><strong>Pantai Talang Siring</strong></td>
                                <td>Larangan</td>
                                <td class="text-end text-success fw-bold">Rp 5.000</td>
                            </tr>
                            <tr>
                                <td><strong>Pantai Batu Kerbuy</strong></td>
                                <td>Pasean (Pantura)</td>
                                <td class="text-end text-success fw-bold">Rp 5.000</td>
                            </tr>
                            <tr>
                                <td><strong>Pantai The Legend Padelegan</strong></td>
                                <td>Pademawu</td>
                                <td class="text-end text-success fw-bold">Rp 5.000</td>
                            </tr>
                            <tr>
                                <td><strong>Ekowisata Mangrove Lembung</strong></td>
                                <td>Galis</td>
                                <td class="text-end text-success fw-bold">Rp 3.000</td>
                            </tr>
                            <tr>
                                <td><strong>Pantai & Dermaga Branta</strong></td>
                                <td>Tlanakan</td>
                                <td class="text-end text-success fw-bold">Rp 2.000</td>
                            </tr>
                            <tr>
                                <td><strong>Eduwisata Garam Bunder</strong></td>
                                <td>Pademawu</td>
                                <td class="text-end text-success fw-bold">Rp 5.000</td>
                            </tr>
                            <tr>
                                <td><strong>Pantai Padelegan</strong></td>
                                <td>Pademawu</td>
                                <td class="text-end text-success fw-bold">Rp 3.000</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="p-3 bg-light rounded-3 text-muted small">
                    <i class="bi bi-clock-fill text-primary me-1"></i> <strong>Jam Operasional Umum:</strong> Setiap hari mulai pukul <strong>06:00 - 18:00 WIB</strong>.
                </div>
            </div>
            <div class="modal-footer border-0 bg-light py-2 px-4">
                <button type="button" class="btn btn-secondary rounded-pill px-4 btn-sm" data-bs-dismiss="modal">Tutup</button>
                <a href="index.php#sectionPeta" class="btn btn-primary rounded-pill px-4 btn-sm" data-bs-dismiss="modal">Buka Peta Spasial</a>
            </div>
        </div>
    </div>
</div>

<!-- Mobile Bottom Navigation (Responsive Bar) -->
<div class="mobile-bottom-nav">
    <div class="container-fluid d-flex justify-content-around">
        <a href="index.php" class="mobile-bottom-nav-item <?= $currentPage === 'index.php' ? 'active' : '' ?>">
            <i class="bi bi-house-door"></i>
            <span>Beranda</span>
        </a>
        <a href="index.php#sectionPeta" class="mobile-bottom-nav-item">
            <i class="bi bi-map"></i>
            <span>Peta</span>
        </a>
        <a href="daftar-wisata.php" class="mobile-bottom-nav-item <?= $currentPage === 'daftar-wisata.php' ? 'active' : '' ?>">
            <i class="bi bi-compass"></i>
            <span>Wisata</span>
        </a>
        <a href="tentang.php" class="mobile-bottom-nav-item <?= $currentPage === 'tentang.php' ? 'active' : '' ?>">
            <i class="bi bi-info-circle"></i>
            <span>Tentang</span>
        </a>
        <a href="admin/index.php" class="mobile-bottom-nav-item">
            <i class="bi bi-person-lock"></i>
            <span>Admin</span>
        </a>
    </div>
</div>

<!-- JavaScript Dependencies -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script src="assets/js/app.js?v=<?= filemtime(__DIR__ . '/../assets/js/app.js') ?>"></script>

</body>
</html>
