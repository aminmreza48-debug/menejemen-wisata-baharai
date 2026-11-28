<?php
$pageTitle = "Kelola Data Wisata Bahari";
require_once __DIR__ . '/../config/db.php';

$db = getDB();

// Ambil master kategori
$stmtKat = $db->query("SELECT * FROM kategori_wisata ORDER BY nama_kategori ASC");
$kategoriList = $stmtKat->fetchAll();

// Ambil master fasilitas
$stmtFas = $db->query("SELECT * FROM fasilitas ORDER BY nama_fasilitas ASC");
$fasilitasList = $stmtFas->fetchAll();

// Filter list
$search = trim($_GET['search'] ?? '');
$kategoriFilter = isset($_GET['kategori']) ? (int)$_GET['kategori'] : 0;
$wilayahFilter = trim($_GET['wilayah'] ?? '');
$statusFilter = trim($_GET['status'] ?? '');

$sql = "
    SELECT w.*, k.nama_kategori,
        (SELECT COUNT(*) FROM wisata_fasilitas wf WHERE wf.id_wisata = w.id_wisata) AS total_fasilitas,
        (SELECT COUNT(*) FROM foto_wisata fw WHERE fw.id_wisata = w.id_wisata) AS total_foto
    FROM wisata w
    JOIN kategori_wisata k ON w.id_kategori = k.id_kategori
    WHERE 1=1
";
$params = [];

if (!empty($search)) {
    $sql .= " AND (w.nama_wisata LIKE ? OR w.alamat LIKE ?)";
    $st = "%{$search}%";
    $params[] = $st;
    $params[] = $st;
}

if ($kategoriFilter > 0) {
    $sql .= " AND w.id_kategori = ?";
    $params[] = $kategoriFilter;
}

if (!empty($wilayahFilter)) {
    $sql .= " AND w.wilayah = ?";
    $params[] = $wilayahFilter;
}

if (!empty($statusFilter)) {
    $sql .= " AND w.status = ?";
    $params[] = $statusFilter;
}

$sql .= " ORDER BY w.id_wisata DESC";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$wisataList = $stmt->fetchAll();

include __DIR__ . '/../includes/admin_header.php';
?>

<!-- Header & Action Button -->
<div class="d-flex justify-content-between align-items-sm-center flex-column flex-sm-row mb-3 mb-md-4 gap-2">
    <div>
        <h3 class="font-serif fw-bold text-ocean-primary mb-1 admin-welcome-title">Kelola Data Wisata Bahari</h3>
        <p class="text-muted small mb-0 admin-welcome-sub">Kelola koordinat GPS, detail info, foto, & fasilitas.</p>
    </div>
    <div class="d-flex gap-2 align-self-start align-self-sm-auto flex-wrap">
        <a href="kategori.php" class="btn btn-outline-primary rounded-pill px-3 btn-sm shadow-sm" title="Kelola Master Kategori">
            <i class="bi bi-tags-fill me-1"></i> Kelola Kategori
        </a>
        <button type="button" class="btn btn-primary rounded-pill px-3 btn-sm shadow-sm" onclick="window.openAddWisataModal()">
            <i class="bi bi-plus-lg me-1"></i> Tambah Wisata Baru
        </button>
    </div>
</div>

<!-- Filter Bar -->
<div class="card border-0 shadow-sm rounded-4 p-3 mb-4">
    <form method="GET" action="wisata.php" class="row g-2 align-items-center">
        <div class="col-md-3">
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" name="search" class="form-control border-start-0 bg-light" 
                       placeholder="Cari nama atau alamat..." value="<?= htmlspecialchars($search) ?>">
            </div>
        </div>
        <div class="col-md-3">
            <select name="wilayah" class="form-select bg-light">
                <option value="">Semua Wilayah Zonasi</option>
                <option value="Pesisir Selatan" <?= $wilayahFilter === 'Pesisir Selatan' ? 'selected' : '' ?>>Pesisir Selatan (Pademawu & Tlanakan)</option>
                <option value="Pesisir Timur" <?= $wilayahFilter === 'Pesisir Timur' ? 'selected' : '' ?>>Pesisir Timur (Larangan & Galis)</option>
                <option value="Pantura" <?= $wilayahFilter === 'Pantura' ? 'selected' : '' ?>>Pantura (Pasean)</option>
            </select>
        </div>
        <div class="col-md-2">
            <select name="kategori" class="form-select bg-light">
                <option value="0">Semua Kategori</option>
                <?php foreach ($kategoriList as $k): ?>
                    <option value="<?= $k['id_kategori'] ?>" <?= $kategoriFilter == $k['id_kategori'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($k['nama_kategori']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select bg-light">
                <option value="">Semua Status</option>
                <option value="aktif" <?= $statusFilter === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                <option value="draft" <?= $statusFilter === 'draft' ? 'selected' : '' ?>>Draft</option>
                <option value="nonaktif" <?= $statusFilter === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary rounded-pill w-100 fw-semibold">Filter</button>
            <a href="wisata.php" class="btn btn-outline-secondary rounded-pill" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
        </div>
    </form>
</div>

<!-- Table Data Wisata (Responsive: Card List di Mobile, Tabel Lengkap di Desktop) -->
<div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
    <!-- Tampilan Khusus Mobile (d-md-none) -->
    <div class="d-md-none p-3">
        <?php if (empty($wisataList)): ?>
            <div class="text-center py-4 text-muted small">Tidak ada data wisata bahari yang ditemukan.</div>
        <?php else: ?>
            <div class="d-flex flex-column gap-2">
                <?php foreach ($wisataList as $idx => $w): ?>
                    <div class="card border rounded-3 p-3 shadow-none bg-light bg-opacity-25">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <div class="fw-bold text-dark" style="font-size: 0.95rem;"><?= htmlspecialchars($w['nama_wisata']) ?></div>
                            <span class="badge <?= $w['status'] === 'aktif' ? 'bg-success bg-opacity-10 text-success' : ($w['status'] === 'draft' ? 'bg-warning bg-opacity-10 text-warning' : 'bg-secondary') ?> flex-shrink-0" style="font-size: 0.70rem;">
                                <?= htmlspecialchars(ucfirst($w['status'])) ?>
                            </span>
                        </div>
                        <small class="text-muted d-block mb-2" style="font-size: 0.76rem;"><i class="bi bi-geo-alt me-1 text-danger"></i><?= htmlspecialchars($w['alamat']) ?></small>
                        <div class="d-flex align-items-center justify-content-between pt-2 border-top flex-wrap gap-2">
                            <div class="d-flex align-items-center gap-1 flex-wrap">
                                <span class="badge bg-primary bg-opacity-10 text-primary border" style="font-size: 0.68rem;"><?= htmlspecialchars($w['wilayah'] ?? 'Pesisir Selatan') ?></span>
                                <span class="badge bg-light text-dark border" style="font-size: 0.68rem;"><?= htmlspecialchars($w['nama_kategori']) ?></span>
                                <span class="fw-semibold text-success small" style="font-size: 0.78rem;"><?= formatRupiah((float)$w['harga_tiket']) ?></span>
                            </div>
                            <div class="d-flex gap-1">
                                <button type="button" onclick="window.editWisata(<?= $w['id_wisata'] ?>)" class="btn btn-sm btn-outline-primary rounded-pill px-2 py-1" style="font-size: 0.75rem;" title="Edit">
                                    <i class="bi bi-pencil-square me-1"></i> Edit
                                </button>
                                <button type="button" onclick="window.deleteWisata(<?= $w['id_wisata'] ?>, '<?= htmlspecialchars(addslashes($w['nama_wisata'])) ?>')" class="btn btn-sm btn-outline-danger rounded-pill px-2 py-1" style="font-size: 0.75rem;" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Tampilan Desktop: Tabel Lengkap (d-none d-md-block) -->
    <div class="table-responsive d-none d-md-block">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 50px;">#</th>
                    <th style="min-width: 200px;">Nama Objek Wisata</th>
                    <th style="min-width: 140px;">Wilayah Pesisir</th>
                    <th style="min-width: 150px;">Kategori</th>
                    <th style="min-width: 170px;">Koordinat (Lat, Long)</th>
                    <th style="min-width: 110px;">Tiket Masuk</th>
                    <th style="min-width: 100px;">Relasi</th>
                    <th style="width: 90px;">Status</th>
                    <th class="text-end" style="min-width: 110px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($wisataList)): ?>
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-2 d-block mb-2 text-muted"></i>
                            Tidak ada data wisata bahari yang ditemukan.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($wisataList as $idx => $w): ?>
                        <tr>
                            <td><?= $idx + 1 ?></td>
                            <td>
                                <div class="fw-bold text-dark"><?= htmlspecialchars($w['nama_wisata']) ?></div>
                                <small class="text-muted"><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars(mb_strimwidth($w['alamat'], 0, 36, '...')) ?></small>
                            </td>
                            <td>
                                <?php if ($w['wilayah'] === 'Pesisir Selatan'): ?>
                                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25">
                                        <i class="bi bi-geo-alt-fill me-1"></i>Pesisir Selatan
                                    </span>
                                <?php elseif ($w['wilayah'] === 'Pesisir Timur'): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">
                                        <i class="bi bi-geo-alt-fill me-1"></i>Pesisir Timur
                                    </span>
                                <?php else: ?>
                                    <span class="badge border" style="background-color: rgba(124, 58, 237, 0.1); color: #7c3aed; border-color: rgba(124, 58, 237, 0.25) !important;">
                                        <i class="bi bi-geo-alt-fill me-1"></i>Pantura
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border"><?= htmlspecialchars($w['nama_kategori']) ?></span>
                            </td>
                            <td>
                                <code><?= $w['latitude'] ?>, <?= $w['longitude'] ?></code>
                            </td>
                            <td>
                                <span class="fw-semibold text-success"><?= formatRupiah((float)$w['harga_tiket']) ?></span>
                            </td>
                            <td>
                                <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25" title="Total Fasilitas Terhubung">
                                    <i class="bi bi-box-seam me-1"></i><?= $w['total_fasilitas'] ?>
                                </span>
                                <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25" title="Total Foto Galeri">
                                    <i class="bi bi-images me-1"></i><?= $w['total_foto'] ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge <?= $w['status'] === 'aktif' ? 'bg-success' : ($w['status'] === 'draft' ? 'bg-warning text-dark' : 'bg-secondary') ?>">
                                    <?= htmlspecialchars(ucfirst($w['status'])) ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <button type="button" onclick="window.editWisata(<?= $w['id_wisata'] ?>)" class="btn btn-sm btn-outline-primary rounded-pill px-2" title="Edit Wisata">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button type="button" onclick="window.deleteWisata(<?= $w['id_wisata'] ?>, '<?= htmlspecialchars(addslashes($w['nama_wisata'])) ?>')" class="btn btn-sm btn-outline-danger rounded-pill px-2" title="Hapus Wisata">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL FORM TAMBAH / EDIT WISATA (KF-08, KF-09, KF-10) -->
<div class="modal fade" id="modalFormWisata" tabindex="-1" aria-labelledby="modalWisataTitle" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header modal-wisata-header border-0 py-3">
                <h5 class="modal-title font-serif text-white fw-bold" id="modalWisataTitle">Tambah Wisata Bahari Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="formWisata">
                <input type="hidden" name="action" id="inputWisataAction" value="create">
                <input type="hidden" name="id_wisata" id="inputIdWisata" value="">

                <div class="modal-body p-4">
                    <div class="row g-4">
                        <!-- Kolom Data Dasar -->
                        <div class="col-lg-6">
                            <h6 class="fw-bold text-ocean-primary mb-3">Informasi Utama Destinasi</h6>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Nama Objek Wisata <span class="text-danger">*</span></label>
                                <input type="text" name="nama_wisata" id="inputNamaWisata" class="form-control" placeholder="Contoh: Pantai Tanjung Tinggi" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Wilayah Zonasi Pesisir Pamekasan <span class="text-danger">*</span></label>
                                <select name="wilayah" id="selectWilayah" class="form-select" required>
                                    <option value="Pesisir Selatan">Pesisir Selatan (Pademawu & Tlanakan)</option>
                                    <option value="Pesisir Timur">Pesisir Timur (Larangan & Galis)</option>
                                    <option value="Pantura">Pantura (Pasean)</option>
                                </select>
                                <small class="text-muted">Pilih zonasi geografis pesisir Kabupaten Pamekasan.</small>
                            </div>

                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="form-label small fw-semibold mb-0">Kategori Wisata Bahari <span class="text-danger">*</span></label>
                                    <button type="button" class="btn btn-link btn-sm text-decoration-none p-0 fw-semibold text-ocean-primary" style="font-size: 0.78rem;" onclick="window.openQuickAddKategoriModal('selectKategori')">
                                        <i class="bi bi-plus-circle me-1"></i>+ Tambah Kategori Baru
                                    </button>
                                </div>
                                <select name="id_kategori" id="selectKategori" class="form-select" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    <?php foreach ($kategoriList as $k): ?>
                                        <option value="<?= $k['id_kategori'] ?>"><?= htmlspecialchars($k['nama_kategori']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Alamat Lengkap / Wilayah Administratif <span class="text-danger">*</span></label>
                                <textarea name="alamat" id="inputAlamat" class="form-control" rows="2" placeholder="Desa, Kecamatan, Kabupaten, Provinsi" required></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Deskripsi Wisata Bahari <span class="text-danger">*</span></label>
                                <textarea name="deskripsi" id="inputDeskripsi" class="form-control" rows="4" placeholder="Jelaskan daya tarik, keindahan laut, sejarah singkat atau aktivitas..." required></textarea>
                            </div>

                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <label class="form-label small fw-semibold">Harga Tiket (Rp) <span class="text-danger">*</span></label>
                                    <input type="number" step="1000" min="0" name="harga_tiket" id="inputHargaTiket" class="form-control" value="0" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label small fw-semibold">Status Publikasi <span class="text-danger">*</span></label>
                                    <select name="status" id="selectStatus" class="form-select">
                                        <option value="aktif">Aktif (Dipublikasikan)</option>
                                        <option value="draft">Draft (Disembunyikan)</option>
                                        <option value="nonaktif">Nonaktif</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Jam Operasional</label>
                                <input type="text" name="jam_operasional" id="inputJamOperasional" class="form-control" value="08:00 - 17:00 WIB">
                            </div>

                            <!-- Relasi Fasilitas (KF-09) -->
                            <div class="mb-3">
                                <label class="form-label small fw-semibold d-block">Pilihan Fasilitas yang Tersedia (KF-09)</label>
                                <div class="p-3 border rounded-3 bg-light" style="max-height: 140px; overflow-y: auto;">
                                    <div class="row g-2">
                                        <?php foreach ($fasilitasList as $fas): ?>
                                            <div class="col-6">
                                                <div class="form-check small">
                                                    <input class="form-check-input check-fasilitas" type="checkbox" name="fasilitas[]" value="<?= $fas['id_fasilitas'] ?>" id="fas_<?= $fas['id_fasilitas'] ?>">
                                                    <label class="form-check-label" for="fas_<?= $fas['id_fasilitas'] ?>">
                                                        <?= htmlspecialchars($fas['nama_fasilitas']) ?>
                                                    </label>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Kolom Koordinat Spasial (Peta Picker) & Foto -->
                        <div class="col-lg-6">
                            <h6 class="fw-bold text-ocean-primary mb-3">
                                <i class="bi bi-geo-alt-fill text-danger me-1"></i>Penetapan Koordinat Spasial (Peta Interaktif)
                            </h6>
                            <p class="text-muted small mb-2">
                                Klik pada peta di bawah ini atau geser pin marker untuk menentukan koordinat secara akurat (KF-05, KF-08).
                            </p>

                            <!-- Peta Picker -->
                            <div id="mapPicker"></div>
                            <div class="coordinate-helper d-flex justify-content-between">
                                <span><i class="bi bi-info-circle me-1"></i>Klik pada peta untuk menaruh marker</span>
                                <span class="text-primary fw-bold">Presisi: 7 Desimal</span>
                            </div>

                            <div class="row g-2 mt-2">
                                <div class="col-6">
                                    <label class="form-label small fw-semibold">Latitude <span class="text-danger">*</span></label>
                                    <input type="text" name="latitude" id="inputLatitude" class="form-control" placeholder="-7.2335225" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label small fw-semibold">Longitude <span class="text-danger">*</span></label>
                                    <input type="text" name="longitude" id="inputLongitude" class="form-control" placeholder="113.5492742" required>
                                </div>
                            </div>

                            <hr class="my-4">

                            <!-- Pengelolaan Foto (KF-10) -->
                            <h6 class="fw-bold text-ocean-primary mb-2">Foto Destinasi (KF-10)</h6>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Tambah URL Foto Baru</label>
                                <input type="url" name="new_photo_url" class="form-control" placeholder="https://images.unsplash.com/...">
                                <small class="text-muted">Masukkan tautan URL foto beresolusi tinggi (Unsplash/Imgur/dsb).</small>
                            </div>

                            <div id="existingPhotosSection">
                                <label class="form-label small fw-semibold">Galeri Foto Tersimpan:</label>
                                <div id="existingPhotosContainer" class="p-2 border rounded-3 bg-light min-height-50">
                                    <small class="text-muted">Foto tersimpan akan ditampilkan di sini.</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer bg-light border-0 py-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-5 shadow-sm fw-semibold">
                        <i class="bi bi-save me-1"></i> Simpan Data Wisata
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Quick Modal: Tambah Kategori Baru Cepat -->
<div class="modal fade" id="modalQuickAddKategori" tabindex="-1" aria-labelledby="modalQuickKatTitle" aria-hidden="true" style="z-index: 1060;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header modal-wisata-header border-0 py-3">
                <h5 class="modal-title font-serif text-white fw-bold d-flex align-items-center gap-2" id="modalQuickKatTitle">
                    <i class="bi bi-tags-fill text-warning"></i> Tambah Kategori Baru Cepat
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formQuickAddKategori">
                <input type="hidden" name="action" value="create">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Kategori Wisata <span class="text-danger">*</span></label>
                        <input type="text" name="nama_kategori" id="quickNamaKategori" class="form-control" placeholder="Contoh: Spot Diving & Coral Reef" required maxlength="100">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Deskripsi Singkat</label>
                        <textarea name="deskripsi" id="quickDeskripsiKategori" class="form-control" rows="3" placeholder="Penjelasan tentang kategori kegiatan bahari ini..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0 py-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="btnQuickSubmitKategori" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm">
                        <span id="btnQuickSubmitKategoriText">Simpan & Pilih</span>
                        <span id="btnQuickSubmitKategoriSpinner" class="spinner-border spinner-border-sm ms-1 d-none" role="status"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
