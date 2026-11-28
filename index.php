<?php
$pageTitle = "Peta Wisata Bahari Kabupaten Pamekasan Madura";
require_once __DIR__ . '/config/db.php';

$db = getDB();

// Ambil kategori untuk filter pills
$categories = [];
try {
    $stmtKat = $db->query("
        SELECT k.*, COUNT(w.id_wisata) AS total 
        FROM kategori_wisata k
        LEFT JOIN wisata w ON k.id_kategori = w.id_kategori AND w.status = 'aktif'
        GROUP BY k.id_kategori
        ORDER BY k.id_kategori ASC
    ");
    $categories = $stmtKat->fetchAll();
} catch (Throwable $e) {
    // fallback empty
}

// Ambil total destinasi aktif
$totalWisata = 0;
try {
    $totalWisata = (int)$db->query("SELECT COUNT(*) FROM wisata WHERE status = 'aktif'")->fetchColumn();
} catch (Throwable $e) {}

include __DIR__ . '/includes/header.php';
?>

<!-- Hero Banner -->
<section class="hero-bahari text-center">
    <div class="container position-relative" style="z-index: 2;">
        <span class="badge hero-badge-pill text-white border px-3 py-2 rounded-pill mb-3">
            <i class="bi bi-geo-alt-fill me-1 text-warning"></i> Kawasan Wisata Bahari — Kabupaten Pamekasan, Pulau Madura
        </span>
        <h1 class="hero-title">WebGIS Wisata Bahari Kabupaten Pamekasan</h1>
        <p class="hero-subtitle">
            Sistem Informasi Geografis pemetaan spasial objek wisata bahari di seluruh pesisir <strong>Kabupaten Pamekasan, Madura</strong>: tebing karang Pantai Jumiang, Pantai Talang Siring, gugusan karang Pantai Batu Kerbuy (Pantura), ekowisata mangrove Lembung, pelabuhan nelayan Branta, Pantai The Legend, dan eduwisata garam Bunder.
        </p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="#sectionPeta" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold shadow">
                <i class="bi bi-map-fill me-1"></i> Buka Peta Spasial Pamekasan
            </a>
            <a href="daftar-wisata.php" class="btn btn-outline-light rounded-pill px-4 py-2 fw-semibold">
                <i class="bi bi-grid-fill me-1"></i> Katalog 10 Destinasi Bahari
            </a>
            <button type="button" class="btn btn-warning rounded-pill px-4 py-2 fw-semibold text-dark shadow" data-bs-toggle="modal" data-bs-target="#modalInfoTiket">
                <i class="bi bi-ticket-perforated-fill me-1"></i> Info Tarif Tiket Resmi
            </button>
        </div>
    </div>
</section>

<!-- Floating Search & Filter Section (KF-02, KF-03) -->
<section class="container">
    <div class="search-box-card">
        <div class="row g-3 align-items-center">
            <!-- Search Input -->
            <div class="col-lg-5 position-relative">
                <span class="search-icon-wrap">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" id="searchWisataInput" class="form-control input-search-bahari" 
                       placeholder="Cari wisata bahari Pamekasan... (misal: Jumiang, Talang Siring, Batu Kerbuy, Mangrove)">
            </div>

            <!-- Category Filter Pills -->
            <div class="col-lg-7">
                <div class="category-pills-container">
                    <button type="button" class="category-pill active" data-category="0">
                        <span>Semua Kategori</span>
                        <span class="badge bg-secondary"><?= $totalWisata ?></span>
                    </button>
                    <?php foreach ($categories as $cat): ?>
                        <button type="button" class="category-pill" data-category="<?= $cat['id_kategori'] ?>">
                            <span><?= htmlspecialchars($cat['nama_kategori']) ?></span>
                            <span class="badge bg-light text-dark"><?= $cat['total'] ?></span>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Interactive Map Section & Point Navigator (KF-01, KF-05) -->
<section id="sectionPeta" class="container mt-4 pt-2">
    <!-- Header Bagian Peta -->
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h3 class="font-serif fw-bold text-ocean-primary mb-1">
                <i class="bi bi-pin-map-fill text-danger me-2"></i>Peta Persebaran Titik Lokasi Wisata Bahari Kabupaten Pamekasan
            </h3>
            <p class="text-muted small mb-0">Eksplorasi spasial per-titik lokasi wisata pesisir di Kecamatan Pademawu, Larangan, Pasean (Pantura), Galis, dan Tlanakan.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-primary rounded-pill px-3 py-2" id="totalWisataBadge">
                <?= $totalWisata ?> Titik Lokasi
            </span>
            <span class="badge bg-dark rounded-pill px-3 py-2" id="dbDriverBadge">
                DB: <?= strtoupper(getDBDriver()) ?>
            </span>
        </div>
    </div>

    <!-- Bilah Navigasi Per-Titik Lokasi Cepat (Point Navigator Bar) -->
    <div class="point-navigator-box">
        <div class="row g-3 align-items-center">
            <div class="col-md-6 col-lg-5">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-compass-fill text-primary fs-5"></i>
                    <select id="selectTitikLokasi" class="form-select select-titik-bahari shadow-none">
                        <option value="0">Memuat titik wisata bahari...</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6 col-lg-7">
                <div class="d-flex align-items-center justify-content-md-end gap-2 flex-wrap">
                    <span class="small fw-semibold text-muted d-none d-sm-inline"><i class="bi bi-funnel me-1"></i>Filter Wilayah:</span>
                    <div class="zone-filter-container">
                        <button type="button" class="zone-pill-btn active" data-zone="all">
                            Semua Wilayah
                        </button>
                        <button type="button" class="zone-pill-btn" data-zone="selatan">
                            Pesisir Selatan
                        </button>
                        <button type="button" class="zone-pill-btn" data-zone="timur">
                            Pesisir Timur
                        </button>
                        <button type="button" class="zone-pill-btn" data-zone="pantura">
                            Pantura (Pasean)
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Map Canvas Container -->
    <div class="map-wrapper">
        <div id="mapWisata"></div>

        <!-- Floating Controls Inside Map -->
        <div class="map-floating-overlay">
            <div class="map-layer-toggle" role="group" aria-label="Pilihan Peta Dasar">
                <button type="button" id="btnLayerSatellite" class="map-control-btn active" title="Tampilan Citra Satelit Hybrid">
                    <i class="bi bi-globe-asia-australia"></i> Satelit
                </button>
                <button type="button" id="btnLayerStreet" class="map-control-btn" title="Tampilan Peta Jalan Standar">
                    <i class="bi bi-map"></i> Peta Jalan
                </button>
            </div>
            <button id="btnToggleSatellite" class="d-none" aria-hidden="true"></button>

            <button id="btnLocateUser" class="map-control-btn" title="Deteksi Lokasi Anda & Cari Titik Terdekat">
                <i class="bi bi-crosshair"></i> Lokasi Saya
            </button>
            <button id="btnResetMap" class="map-control-btn" title="Fokuskan Kembali ke Seluruh Wilayah Pamekasan">
                <i class="bi bi-arrows-fullscreen"></i> Reset Peta Kab.
            </button>
        </div>

        <!-- Live Pulse Stats Indicator -->
        <div class="map-stats-badge">
            <div class="pulse-indicator"></div>
            <span id="mapStatusText">Mode Citra Satelit Aktif — Wisata Bahari Kab. Pamekasan</span>
            <span id="mapLoadingIndicator" class="spinner-border spinner-border-sm text-primary ms-2" style="display: none;"></span>
        </div>
    </div>
</section>

<!-- Destination Cards Section (KF-04) -->
<section class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="font-serif fw-bold text-ocean-primary mb-1">Daftar Titik Objek Wisata Bahari Pamekasan</h3>
            <p class="text-muted small mb-0">Menampilkan seluruh destinasi pantai, tebing karang, ekowisata mangrove, dermaga nelayan, dan eduwisata garam di Kabupaten Pamekasan.</p>
        </div>
        <a href="daftar-wisata.php" class="btn btn-outline-primary rounded-pill px-4 btn-sm fw-semibold">
            Buka Katalog Lengkap <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    <div class="row" id="destinationCardsContainer">
        <!-- Rendered dynamically by app.js via fetch('api/wisata.php') -->
        <div class="col-12 text-center py-5">
            <div class="spinner-border text-primary" role="status"></div>
            <p class="mt-2 text-muted">Memuat data titik wisata bahari Kabupaten Pamekasan...</p>
        </div>
    </div>
</section>

<!-- Features Highlights -->
<section class="bg-ocean-soft py-5 mt-5 border-top border-bottom">
    <div class="container">
        <div class="text-center mb-5">
            <h3 class="font-serif fw-bold text-ocean-primary">Keunggulan WebGIS Wisata Bahari Pamekasan</h3>
            <p class="text-muted" style="max-width: 650px; margin: 0 auto;">
                Sistem Informasi Geografis berbasis web terpadu untuk memetakan seluruh daya tarik, aksesibilitas rute, dan fasilitas sarana wisata bahari di Kabupaten Pamekasan, Madura.
            </p>
        </div>
        <div class="row g-4">
            <div class="col-md-3 col-sm-6 text-center">
                <div class="p-4 bg-white rounded-4 shadow-sm border h-100">
                    <div class="brand-icon mx-auto mb-3" style="width: 50px; height: 50px;">
                        <i class="bi bi-geo-alt"></i>
                    </div>
                    <h6 class="fw-bold mb-2">Pemetaan Per-Titik Presisi</h6>
                    <p class="text-muted small mb-0">Setiap objek wisata dipetakan dengan koordinat GPS lintang dan bujur tervalidasi hingga 7 digit desimal.</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 text-center">
                <div class="p-4 bg-white rounded-4 shadow-sm border h-100">
                    <div class="brand-icon mx-auto mb-3" style="width: 50px; height: 50px; background: linear-gradient(135deg, #0096c7, #48cae4);">
                        <i class="bi bi-funnel"></i>
                    </div>
                    <h6 class="fw-bold mb-2">Filter Zonasi & Kategori</h6>
                    <p class="text-muted small mb-0">Eksplorasi spot berdasarkan zona pesisir (Selatan, Timur, Pantura) maupun kategori bahari secara instan.</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 text-center">
                <div class="p-4 bg-white rounded-4 shadow-sm border h-100">
                    <div class="brand-icon mx-auto mb-3" style="width: 50px; height: 50px; background: linear-gradient(135deg, #06d6a0, #2ec4b6);">
                        <i class="bi bi-sign-turn-right"></i>
                    </div>
                    <h6 class="fw-bold mb-2">Navigasi Terintegrasi</h6>
                    <p class="text-muted small mb-0">Satu klik menuju rute petunjuk arah Google Maps Direction API langsung ke titik lokasi tujuan.</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 text-center">
                <div class="p-4 bg-white rounded-4 shadow-sm border h-100">
                    <div class="brand-icon mx-auto mb-3" style="width: 50px; height: 50px; background: linear-gradient(135deg, #f59e0b, #fbbf24);">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h6 class="fw-bold mb-2">Kelola Data Mandiri</h6>
                    <p class="text-muted small mb-0">Dashboard admin intuitif dengan Leaflet Map Picker untuk menambah dan memperbarui titik secara mandiri.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
