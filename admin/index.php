<?php
$pageTitle = "Dashboard Ringkasan Sistem";
require_once __DIR__ . '/../config/db.php';

$db = getDB();

// Query KPI Ringkasan
$totalWisata = (int)$db->query("SELECT COUNT(*) FROM wisata")->fetchColumn();
$totalAktif = (int)$db->query("SELECT COUNT(*) FROM wisata WHERE status = 'aktif'")->fetchColumn();
$totalDraft = (int)$db->query("SELECT COUNT(*) FROM wisata WHERE status = 'draft'")->fetchColumn();
$totalKategori = (int)$db->query("SELECT COUNT(*) FROM kategori_wisata")->fetchColumn();
$totalFasilitas = (int)$db->query("SELECT COUNT(*) FROM fasilitas")->fetchColumn();
$totalFoto = (int)$db->query("SELECT COUNT(*) FROM foto_wisata")->fetchColumn();

// Query KPI per Wilayah Pesisir Kabupaten Pamekasan
$totalSelatan = (int)$db->query("SELECT COUNT(*) FROM wisata WHERE wilayah = 'Pesisir Selatan'")->fetchColumn();
$totalTimur   = (int)$db->query("SELECT COUNT(*) FROM wisata WHERE wilayah = 'Pesisir Timur'")->fetchColumn();
$totalPantura = (int)$db->query("SELECT COUNT(*) FROM wisata WHERE wilayah = 'Pantura'")->fetchColumn();

// 10 Wisata Terbaru
$stmtRecent = $db->query("
    SELECT w.*, k.nama_kategori,
        (SELECT fw.nama_file FROM foto_wisata fw WHERE fw.id_wisata = w.id_wisata LIMIT 1) AS foto_utama
    FROM wisata w
    JOIN kategori_wisata k ON w.id_kategori = k.id_kategori
    ORDER BY w.id_wisata DESC
    LIMIT 10
");
$recentWisata = $stmtRecent->fetchAll();

include __DIR__ . '/../includes/admin_header.php';
?>

<!-- Sambutan & Tombol Navigasi Cepat -->
<div class="d-flex justify-content-between align-items-sm-center flex-column flex-sm-row mb-3 mb-md-4 gap-3 flex-wrap">
    <div>
        <h3 class="font-serif fw-bold text-ocean-primary mb-1 admin-welcome-title">Selamat Datang, <?= htmlspecialchars($userName) ?>! 👋</h3>
        <p class="text-muted small mb-0 admin-welcome-sub">Kelola koordinat GPS, fasilitas, kategori, & galeri Wisata Bahari Kabupaten Pamekasan.</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="wisata.php" class="btn btn-primary rounded-pill px-3 btn-sm shadow-sm">
            <i class="bi bi-plus-circle me-1"></i> Tambah Wisata
        </a>
        <a href="kategori.php" class="btn btn-outline-primary rounded-pill px-3 btn-sm shadow-sm">
            <i class="bi bi-tags-fill me-1"></i> Kategori
        </a>
        <a href="../index.php" target="_blank" class="btn btn-outline-secondary rounded-pill px-3 btn-sm shadow-sm">
            <i class="bi bi-box-arrow-up-right me-1"></i> Web Publik
        </a>
    </div>
</div>

<!-- KPI Stat Cards (Responsif: 2 Kolom di Tablet, 4 Kolom di Desktop) -->
<div class="row g-2 g-md-3 mb-3 mb-md-4">
    <div class="col-6 col-md-6 col-xl-3">
        <div class="stat-card">
            <div>
                <small class="stat-label">TOTAL SPOT</small>
                <h3 class="stat-value"><?= $totalWisata ?></h3>
                <div class="stat-badge-wrap d-flex flex-wrap gap-1">
                    <span class="badge bg-success bg-opacity-10 text-success"><?= $totalAktif ?> Aktif</span>
                    <span class="badge bg-warning bg-opacity-10 text-warning"><?= $totalDraft ?> Draft</span>
                </div>
            </div>
            <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-pin-map-fill"></i>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-6 col-xl-3">
        <div class="stat-card">
            <div>
                <small class="stat-label">KATEGORI</small>
                <h3 class="stat-value"><?= $totalKategori ?></h3>
                <small class="text-muted stat-sub">Jenis kegiatan</small>
            </div>
            <div class="stat-icon bg-info bg-opacity-10 text-info">
                <i class="bi bi-tags-fill"></i>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-6 col-xl-3">
        <div class="stat-card">
            <div>
                <small class="stat-label">FASILITAS</small>
                <h3 class="stat-value"><?= $totalFasilitas ?></h3>
                <small class="text-muted stat-sub">Sarana umum</small>
            </div>
            <div class="stat-icon bg-success bg-opacity-10 text-success">
                <i class="bi bi-box-seam"></i>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-6 col-xl-3">
        <div class="stat-card">
            <div>
                <small class="stat-label">GALERI FOTO</small>
                <h3 class="stat-value"><?= $totalFoto ?></h3>
                <small class="text-muted stat-sub">Dokumentasi</small>
            </div>
            <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                <i class="bi bi-images"></i>
            </div>
        </div>
    </div>
</div>

<!-- KARTU ZONASI PESISIR KABUPATEN PAMEKASAN (INTERAKTIF & FILTER CEPAT) -->
<div class="row g-2 g-md-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm rounded-4 p-3 h-100 cursor-pointer wilayah-card border-start border-4 border-primary" 
             style="cursor: pointer; transition: all 0.2s;" onclick="filterWilayahDashboard('Pesisir Selatan')">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <span class="badge bg-primary bg-opacity-10 text-primary fw-semibold px-2 py-1 mb-1" style="font-size: 0.72rem;">
                        <i class="bi bi-compass-fill me-1"></i>ZONA SELATAN
                    </span>
                    <h5 class="fw-bold text-ocean-primary mb-0">Pesisir Selatan</h5>
                </div>
                <h3 class="fw-bold text-primary mb-0"><?= $totalSelatan ?></h3>
            </div>
            <p class="text-muted small mb-2" style="font-size: 0.8rem; line-height: 1.35;">
                Kecamatan Pademawu & Tlanakan (Tebing Jumiang, The Legend, Dermaga Branta, Eduwisata Garam Bunder).
            </p>
            <div class="d-flex align-items-center justify-content-between mt-auto pt-2 border-top">
                <span class="badge bg-light text-muted border" style="font-size: 0.68rem;">Menghadap Selat Madura</span>
                <span class="text-primary small fw-semibold" style="font-size: 0.75rem;">Fokuskan Peta &raquo;</span>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm rounded-4 p-3 h-100 cursor-pointer wilayah-card border-start border-4 border-success" 
             style="cursor: pointer; transition: all 0.2s;" onclick="filterWilayahDashboard('Pesisir Timur')">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <span class="badge bg-success bg-opacity-10 text-success fw-semibold px-2 py-1 mb-1" style="font-size: 0.72rem;">
                        <i class="bi bi-compass-fill me-1"></i>ZONA TIMUR
                    </span>
                    <h5 class="fw-bold text-ocean-primary mb-0">Pesisir Timur</h5>
                </div>
                <h3 class="fw-bold text-success mb-0"><?= $totalTimur ?></h3>
            </div>
            <p class="text-muted small mb-2" style="font-size: 0.8rem; line-height: 1.35;">
                Kecamatan Larangan & Galis (Pantai Talang Siring, Gazebo Karang, Ekowisata Mangrove Lembung).
            </p>
            <div class="d-flex align-items-center justify-content-between mt-auto pt-2 border-top">
                <span class="badge bg-light text-muted border" style="font-size: 0.68rem;">Jalur Lintas Madura</span>
                <span class="text-success small fw-semibold" style="font-size: 0.75rem;">Fokuskan Peta &raquo;</span>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm rounded-4 p-3 h-100 cursor-pointer wilayah-card border-start border-4" 
             style="border-color: #7c3aed !important; cursor: pointer; transition: all 0.2s;" onclick="filterWilayahDashboard('Pantura')">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <span class="badge fw-semibold px-2 py-1 mb-1" style="background-color: rgba(124, 58, 237, 0.1); color: #7c3aed; font-size: 0.72rem;">
                        <i class="bi bi-compass-fill me-1"></i>ZONA PANTURA
                    </span>
                    <h5 class="fw-bold text-ocean-primary mb-0">Pantura Pasean</h5>
                </div>
                <h3 class="fw-bold mb-0" style="color: #7c3aed;"><?= $totalPantura ?></h3>
            </div>
            <p class="text-muted small mb-2" style="font-size: 0.8rem; line-height: 1.35;">
                Kecamatan Pasean (Pantai Batu Kerbuy gugusan karang alami 5 Ha menyerupai kerbau, deburan Laut Jawa).
            </p>
            <div class="d-flex align-items-center justify-content-between mt-auto pt-2 border-top">
                <span class="badge bg-light text-muted border" style="font-size: 0.68rem;">Menghadap Laut Jawa</span>
                <span class="small fw-semibold" style="color: #7c3aed; font-size: 0.75rem;">Fokuskan Peta &raquo;</span>
            </div>
        </div>
    </div>
</div>

<!-- Peta Sebaran Admin & Tabel Data Terbaru -->
<div class="row g-3 g-md-4 mb-4">
    <!-- Peta Ringkasan Admin -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                <h6 class="fw-bold text-ocean-primary mb-0 small d-flex align-items-center gap-1">
                    <i class="bi bi-map-fill text-danger"></i> Persebaran Spasial Terdaftar
                </h6>
                <span id="badgeTitikSpasial" class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 small px-2 py-1">
                    <?= $totalWisata ?> Titik Spasial
                </span>
            </div>

            <!-- Bilah Tombol Filter Wilayah Peta & Tabel -->
            <div class="d-flex gap-1 flex-wrap mb-3 p-1 bg-light rounded-pill border" id="btnGroupWilayahDashboard">
                <button type="button" class="btn btn-sm rounded-pill px-3 py-1 fw-semibold btn-primary shadow-sm" data-wilayah="all" onclick="filterWilayahDashboard('all', this)">
                    Semua (<?= $totalWisata ?>)
                </button>
                <button type="button" class="btn btn-sm rounded-pill px-3 py-1 fw-semibold btn-light text-ocean-primary" data-wilayah="Pesisir Selatan" onclick="filterWilayahDashboard('Pesisir Selatan', this)">
                    Selatan (<?= $totalSelatan ?>)
                </button>
                <button type="button" class="btn btn-sm rounded-pill px-3 py-1 fw-semibold btn-light text-ocean-primary" data-wilayah="Pesisir Timur" onclick="filterWilayahDashboard('Pesisir Timur', this)">
                    Timur (<?= $totalTimur ?>)
                </button>
                <button type="button" class="btn btn-sm rounded-pill px-3 py-1 fw-semibold btn-light text-ocean-primary" data-wilayah="Pantura" onclick="filterWilayahDashboard('Pantura', this)">
                    Pantura (<?= $totalPantura ?>)
                </button>
            </div>

            <div id="adminOverviewMap" style="height: 310px; width: 100%; border-radius: 12px; overflow: hidden; border: 1px solid #cbd5e1;"></div>
        </div>
    </div>

    <!-- Data Wisata Terbaru -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2 mb-md-3">
                <h6 class="fw-bold text-ocean-primary mb-0 small d-flex align-items-center gap-1">
                    <i class="bi bi-clock-history text-primary"></i> Destinasi Terbaru Ditambahkan
                </h6>
                <a href="wisata.php" class="small text-decoration-none fw-semibold">Kelola Semua &raquo;</a>
            </div>

            <!-- Tampilan Khusus Mobile: List Card Rapi & Sederhana (d-md-none) -->
            <div class="d-md-none">
                <?php if (empty($recentWisata)): ?>
                    <div class="text-center py-4 text-muted small">Belum ada data wisata.</div>
                <?php else: ?>
                    <div class="d-flex flex-column gap-2" id="recentListMobile">
                        <?php foreach ($recentWisata as $w): 
                            $foto = $w['foto_utama'] ?: 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=150&q=80';
                            if (!preg_match('/^https?:\/\//i', $foto) && !str_starts_with($foto, '../')) {
                                $foto = '../' . ltrim($foto, '/');
                            }
                        ?>
                            <div class="p-2 bg-light bg-opacity-50 rounded-3 border d-flex align-items-center gap-2 recent-item-row" data-wilayah="<?= htmlspecialchars($w['wilayah']) ?>">
                                <img src="<?= htmlspecialchars($foto) ?>" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=150&q=80';" class="rounded-3 flex-shrink-0" style="width: 48px; height: 48px; object-fit: cover;" alt="Foto">
                                <div class="flex-grow-1 min-w-0" style="overflow: hidden;">
                                    <div class="fw-bold text-dark text-truncate small mb-1"><?= htmlspecialchars($w['nama_wisata']) ?></div>
                                    <div class="d-flex align-items-center gap-1 flex-wrap">
                                        <span class="badge bg-primary bg-opacity-10 text-primary border py-1 px-2" style="font-size: 0.65rem;"><?= htmlspecialchars($w['wilayah']) ?></span>
                                        <span class="badge bg-light text-dark border py-1 px-2" style="font-size: 0.65rem;"><?= htmlspecialchars($w['nama_kategori']) ?></span>
                                        <span class="badge <?= $w['status'] === 'aktif' ? 'bg-success bg-opacity-10 text-success' : ($w['status'] === 'draft' ? 'bg-warning bg-opacity-10 text-warning' : 'bg-secondary') ?> py-1 px-2" style="font-size: 0.65rem;">
                                            <?= htmlspecialchars(ucfirst($w['status'])) ?>
                                        </span>
                                    </div>
                                </div>
                                <button type="button" onclick="window.location.href='wisata.php'" class="btn btn-sm btn-outline-primary rounded-circle d-flex align-items-center justify-content-center p-0 flex-shrink-0" style="width: 32px; height: 32px;" title="Lihat Wisata">
                                    <i class="bi bi-arrow-right"></i>
                                </button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Tampilan Desktop: Tabel Lengkap Responsif (d-none d-md-block) -->
            <div class="table-responsive d-none d-md-block">
                <table class="table table-hover align-middle small mb-0" id="recentTableDesktop">
                    <thead class="table-light">
                        <tr>
                            <th style="min-width: 160px;">Wisata</th>
                            <th style="min-width: 105px;">Wilayah</th>
                            <th style="min-width: 110px;">Kategori</th>
                            <th style="width: 75px;">Status</th>
                            <th class="text-end" style="width: 50px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recentWisata)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Belum ada data wisata.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($recentWisata as $w): 
                                $foto = $w['foto_utama'] ?: 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=150&q=80';
                                if (!preg_match('/^https?:\/\//i', $foto) && !str_starts_with($foto, '../')) {
                                    $foto = '../' . ltrim($foto, '/');
                                }
                            ?>
                                <tr class="recent-item-row" data-wilayah="<?= htmlspecialchars($w['wilayah']) ?>">
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="<?= htmlspecialchars($foto) ?>" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=150&q=80';" class="rounded-2 flex-shrink-0" style="width: 40px; height: 40px; object-fit: cover;" alt="Foto">
                                            <div class="min-w-0">
                                                <div class="fw-bold text-dark text-truncate" style="max-width: 170px;" title="<?= htmlspecialchars($w['nama_wisata']) ?>"><?= htmlspecialchars($w['nama_wisata']) ?></div>
                                                <small class="text-muted text-truncate d-block" style="max-width: 170px; font-size: 0.73rem;"><?= htmlspecialchars($w['alamat']) ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if ($w['wilayah'] === 'Pesisir Selatan'): ?>
                                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25" style="font-size: 0.70rem;">
                                                <i class="bi bi-geo-alt-fill me-1"></i>Selatan
                                            </span>
                                        <?php elseif ($w['wilayah'] === 'Pesisir Timur'): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25" style="font-size: 0.70rem;">
                                                <i class="bi bi-geo-alt-fill me-1"></i>Timur
                                            </span>
                                        <?php else: ?>
                                            <span class="badge border" style="background-color: rgba(124, 58, 237, 0.1); color: #7c3aed; border-color: rgba(124, 58, 237, 0.25) !important; font-size: 0.70rem;">
                                                <i class="bi bi-geo-alt-fill me-1"></i>Pantura
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border text-truncate d-inline-block" style="max-width: 110px;" title="<?= htmlspecialchars($w['nama_kategori']) ?>">
                                            <?= htmlspecialchars($w['nama_kategori']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge <?= $w['status'] === 'aktif' ? 'bg-success bg-opacity-10 text-success border border-success border-opacity-25' : ($w['status'] === 'draft' ? 'bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25' : 'bg-secondary') ?>">
                                            <?= htmlspecialchars(ucfirst($w['status'])) ?>
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a href="wisata.php" class="btn btn-sm btn-outline-primary py-0 px-2" title="Kelola di Halaman Wisata">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const mapEl = document.getElementById('adminOverviewMap');
    if (!mapEl) return;

    // Inisialisasi peta Dashboard terpusat di Kabupaten Pamekasan
    const map = L.map('adminOverviewMap').setView([-7.1550, 113.5200], 11);

    const satAdmin = L.tileLayer('https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
        maxZoom: 20,
        subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
        attribution: '&copy; Citra Satelit Google'
    }).addTo(map);

    const osmAdmin = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 19
    });

    L.control.layers({
        "Satelit": satAdmin,
        "Peta Jalan": osmAdmin
    }, null, { position: 'topright' }).addTo(map);

    // Poligon Delimitasi Wilayah Bahari Pamekasan
    const zonePolygons = {
        'Pesisir Selatan': L.polygon([
            [-7.2000, 113.4100],
            [-7.2000, 113.5700],
            [-7.2600, 113.5700],
            [-7.2600, 113.4100]
        ], { color: '#0284c7', weight: 2, fillOpacity: 0.08 }),
        'Pesisir Timur': L.polygon([
            [-7.1200, 113.5500],
            [-7.1200, 113.6200],
            [-7.1900, 113.6200],
            [-7.1900, 113.5500]
        ], { color: '#059669', weight: 2, fillOpacity: 0.08 }),
        'Pantura': L.polygon([
            [-6.8800, 113.5600],
            [-6.8800, 113.6300],
            [-6.9400, 113.6300],
            [-6.9400, 113.5600]
        ], { color: '#7c3aed', weight: 2, fillOpacity: 0.08 })
    };

    Object.values(zonePolygons).forEach(poly => poly.addTo(map));

    const markerDataList = [];
    const markerLayer = L.layerGroup().addTo(map);

    fetch('../api/wisata.php')
        .then(res => res.json())
        .then(res => {
            if (res.status && res.data.length > 0) {
                const group = [];
                res.data.forEach(item => {
                    if (item.latitude && item.longitude) {
                        const wilayahColor = item.wilayah === 'Pesisir Timur' ? '#059669' : (item.wilayah === 'Pantura' ? '#7c3aed' : '#0284c7');
                        const m = L.circleMarker([item.latitude, item.longitude], {
                            radius: 8,
                            fillColor: item.status === 'aktif' ? wilayahColor : '#94a3b8',
                            color: '#ffffff',
                            weight: 2,
                            opacity: 1,
                            fillOpacity: 0.9
                        });

                        const popupHtml = `
                            <div style="font-family: inherit; min-width: 180px;">
                                <span class="badge py-1 px-2 mb-1" style="background-color: ${wilayahColor}22; color: ${wilayahColor}; font-size: 0.70rem; border: 1px solid ${wilayahColor}44;">
                                    ${item.wilayah || 'Pesisir Pamekasan'}
                                </span>
                                <div style="font-weight: 700; color: #0f4c81; font-size: 0.95rem; margin-bottom: 2px;">${item.nama_wisata}</div>
                                <div style="font-size: 0.75rem; color: #64748b; margin-bottom: 6px;">${item.nama_kategori}</div>
                                <div style="font-size: 0.73rem; background: #f8fafc; padding: 4px 6px; border-radius: 4px; border: 1px solid #e2e8f0;">
                                    <b>Koordinat:</b> ${item.latitude}, ${item.longitude}
                                </div>
                            </div>
                        `;
                        m.bindPopup(popupHtml);
                        markerLayer.addLayer(m);

                        markerDataList.push({
                            item: item,
                            marker: m,
                            wilayah: item.wilayah || 'Pesisir Selatan',
                            lat: item.latitude,
                            lng: item.longitude
                        });

                        group.push([item.latitude, item.longitude]);
                    }
                });

                if (group.length > 0) {
                    map.fitBounds(group, { padding: [30, 30] });
                }
            }
        });

    // Fungsi Global Filter Wilayah Dashboard (Peta + List/Tabel)
    window.filterWilayahDashboard = function (wilayah, btnElement) {
        // 1. Update tombol aktif
        const btns = document.querySelectorAll('#btnGroupWilayahDashboard button');
        btns.forEach(b => {
            b.classList.remove('btn-primary', 'shadow-sm');
            b.classList.add('btn-light', 'text-ocean-primary');
            if (b.getAttribute('data-wilayah') === wilayah) {
                b.classList.add('btn-primary', 'shadow-sm');
                b.classList.remove('btn-light', 'text-ocean-primary');
            }
        });

        // 2. Filter Marker Peta
        markerLayer.clearLayers();
        const activeCoords = [];
        let visibleCount = 0;

        markerDataList.forEach(obj => {
            if (wilayah === 'all' || obj.wilayah === wilayah) {
                markerLayer.addLayer(obj.marker);
                activeCoords.push([obj.lat, obj.lng]);
                visibleCount++;
            }
        });

        // 3. Update Badge Jumlah Titik
        const badge = document.getElementById('badgeTitikSpasial');
        if (badge) {
            badge.textContent = wilayah === 'all' 
                ? `${visibleCount} Titik Spasial Terdaftar` 
                : `${visibleCount} Titik Spasial (${wilayah})`;
        }

        // 4. Pergerakan Kamera Peta Cerdas (Fly-To per Wilayah)
        if (wilayah === 'all') {
            if (activeCoords.length > 0) {
                map.fitBounds(activeCoords, { padding: [30, 30] });
            } else {
                map.setView([-7.1550, 113.5200], 11);
            }
        } else if (wilayah === 'Pesisir Selatan') {
            map.flyTo([-7.2280, 113.5200], 12.5, { duration: 1.2 });
        } else if (wilayah === 'Pesisir Timur') {
            map.flyTo([-7.1520, 113.5820], 13, { duration: 1.2 });
        } else if (wilayah === 'Pantura') {
            map.flyTo([-6.9005, 113.5995], 14, { duration: 1.2 });
        }

        // 5. Filter Baris Tabel & List Destinasi Terbaru
        const rows = document.querySelectorAll('.recent-item-row');
        rows.forEach(r => {
            const rowWilayah = r.getAttribute('data-wilayah');
            if (wilayah === 'all' || rowWilayah === wilayah) {
                r.style.display = '';
            } else {
                r.style.display = 'none';
            }
        });
    };
});
</script>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
