<?php
$pageTitle = "Kelola Kategori Wisata Bahari";
require_once __DIR__ . '/../config/db.php';

$db = getDB();

$stmt = $db->query("
    SELECT k.*, COUNT(w.id_wisata) AS total_wisata,
           GROUP_CONCAT(DISTINCT w.wilayah) AS daftar_wilayah
    FROM kategori_wisata k
    LEFT JOIN wisata w ON k.id_kategori = w.id_kategori
    GROUP BY k.id_kategori, k.nama_kategori, k.deskripsi
    ORDER BY k.id_kategori ASC
");
$kategoriList = $stmt->fetchAll();
$totalKategori = count($kategoriList);
$totalWisataTerkategori = array_sum(array_column($kategoriList, 'total_wisata'));

include __DIR__ . '/../includes/admin_header.php';
?>

<!-- Header & Tombol Tambah Kategori -->
<div class="d-flex justify-content-between align-items-sm-center flex-column flex-sm-row mb-3 mb-md-4 gap-2">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <h3 class="font-serif fw-bold text-ocean-primary mb-0 admin-welcome-title">Kategori Wisata Bahari</h3>
            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill px-2 py-1" style="font-size: 0.75rem;">
                <?= $totalKategori ?> Kategori
            </span>
        </div>
        <p class="text-muted small mb-0 admin-welcome-sub">Kelola zona, klasifikasi, dan jenis kegiatan wisata bahari di kawasan Pantai Jumiang.</p>
    </div>
    <div class="d-flex gap-2 align-self-start align-self-sm-auto">
        <button type="button" class="btn btn-primary rounded-pill px-3 btn-sm shadow-sm" onclick="window.openAddKategoriModal()">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kategori Baru
        </button>
    </div>
</div>

<!-- Search Bar Kategori Live -->
<div class="card border-0 shadow-sm rounded-4 p-3 mb-3">
    <div class="row g-2 align-items-center">
        <div class="col-md-8 col-lg-6">
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" id="searchKategoriInput" class="form-control border-start-0 bg-light" 
                       placeholder="Cari nama atau deskripsi kategori...">
            </div>
        </div>
        <div class="col-md-4 col-lg-6 text-md-end text-muted small">
            Menampilkan <strong id="kategoriCountDisplay"><?= $totalKategori ?></strong> kategori aktif (Total <?= $totalWisataTerkategori ?> spot wisata).
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
    <!-- Tampilan Khusus Mobile (d-md-none) -->
    <div class="d-md-none p-3" id="kategoriMobileList">
        <?php if (empty($kategoriList)): ?>
            <div class="text-center py-4 text-muted small empty-kategori-msg">Belum ada data kategori.</div>
        <?php else: ?>
            <div class="d-flex flex-column gap-2" id="kategoriCardsContainer">
                <?php foreach ($kategoriList as $k): ?>
                    <div class="p-3 bg-light bg-opacity-25 rounded-3 border d-flex justify-content-between align-items-center gap-2 kategori-item-row"
                         data-nama="<?= htmlspecialchars(strtolower($k['nama_kategori'])) ?>"
                         data-deskripsi="<?= htmlspecialchars(strtolower($k['deskripsi'] ?? '')) ?>">
                        <div>
                            <div class="fw-bold text-ocean-primary small mb-1"><?= htmlspecialchars($k['nama_kategori']) ?></div>
                            <small class="text-muted d-block mb-1" style="font-size: 0.75rem;"><?= htmlspecialchars($k['deskripsi'] ?: 'Tanpa deskripsi') ?></small>
                            <div class="d-flex align-items-center gap-1 flex-wrap mt-1">
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25" style="font-size: 0.65rem;">
                                    <?= $k['total_wisata'] ?> Destinasi
                                </span>
                                <?php
                                    $wList = array_filter(array_map('trim', explode(',', $k['daftar_wilayah'] ?? '')));
                                    foreach ($wList as $wItem):
                                        $bCls = 'bg-primary bg-opacity-10 text-primary border-primary';
                                        if (stripos($wItem, 'timur') !== false) $bCls = 'bg-success bg-opacity-10 text-success border-success';
                                        elseif (stripos($wItem, 'pantura') !== false) $bCls = 'bg-warning bg-opacity-10 text-dark border-warning';
                                ?>
                                    <span class="badge <?= $bCls ?> border" style="font-size: 0.65rem;">
                                        <i class="bi bi-geo-alt-fill me-1"></i><?= htmlspecialchars($wItem) ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="d-flex gap-1 flex-shrink-0">
                            <button type="button" 
                                    onclick="window.editKategori(<?= $k['id_kategori'] ?>, '<?= htmlspecialchars(addslashes($k['nama_kategori'])) ?>', '<?= htmlspecialchars(addslashes($k['deskripsi'] ?? '')) ?>')" 
                                    class="btn btn-sm btn-outline-primary rounded-circle d-flex align-items-center justify-content-center p-0" 
                                    style="width: 32px; height: 32px;" title="Ubah Kategori">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button type="button" 
                                    onclick="window.openDeleteKategoriModal(<?= $k['id_kategori'] ?>, '<?= htmlspecialchars(addslashes($k['nama_kategori'])) ?>', <?= (int)$k['total_wisata'] ?>)" 
                                    class="btn btn-sm btn-outline-danger rounded-circle d-flex align-items-center justify-content-center p-0" 
                                    style="width: 32px; height: 32px;" title="Hapus Kategori">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Tampilan Desktop: Tabel Lengkap (d-none d-md-block) -->
    <div class="table-responsive d-none d-md-block">
        <table class="table table-hover align-middle mb-0" id="tableKategori">
            <thead class="table-light">
                <tr>
                    <th style="width: 50px;">ID</th>
                    <th style="width: 240px;">Nama Kategori</th>
                    <th style="width: 200px;">Wilayah Terkait</th>
                    <th>Deskripsi Kategori</th>
                    <th style="width: 140px;">Jumlah Wisata</th>
                    <th class="text-end" style="width: 140px;">Aksi</th>
                </tr>
            </thead>
            <tbody id="kategoriTableBody">
                <?php if (empty($kategoriList)): ?>
                    <tr class="empty-kategori-msg">
                        <td colspan="6" class="text-center py-5 text-muted">Belum ada data kategori.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($kategoriList as $k): ?>
                        <tr class="kategori-item-row"
                            data-nama="<?= htmlspecialchars(strtolower($k['nama_kategori'])) ?>"
                            data-deskripsi="<?= htmlspecialchars(strtolower($k['deskripsi'] ?? '')) ?>">
                            <td class="text-muted small">#<?= $k['id_kategori'] ?></td>
                            <td>
                                <span class="fw-bold text-ocean-primary d-block"><?= htmlspecialchars($k['nama_kategori']) ?></span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-1 flex-wrap">
                                    <?php
                                        $wList = array_filter(array_map('trim', explode(',', $k['daftar_wilayah'] ?? '')));
                                        if (empty($wList)) {
                                            echo '<span class="text-muted small fst-italic">Belum ada spot</span>';
                                        } else {
                                            foreach ($wList as $wItem) {
                                                $bCls = 'bg-primary bg-opacity-10 text-primary border-primary';
                                                if (stripos($wItem, 'timur') !== false) $bCls = 'bg-success bg-opacity-10 text-success border-success';
                                                elseif (stripos($wItem, 'pantura') !== false) $bCls = 'bg-warning bg-opacity-10 text-dark border-warning';
                                                echo '<span class="badge ' . $bCls . ' border" style="font-size:0.68rem;"><i class="bi bi-geo-alt-fill me-1"></i>' . htmlspecialchars($wItem) . '</span> ';
                                            }
                                        }
                                    ?>
                                </div>
                            </td>
                            <td class="text-muted small"><?= htmlspecialchars($k['deskripsi'] ?: '-') ?></td>
                            <td>
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-2 py-1">
                                    <i class="bi bi-geo-alt me-1"></i><?= $k['total_wisata'] ?> Destinasi
                                </span>
                            </td>
                            <td class="text-end">
                                <button type="button" 
                                        onclick="window.editKategori(<?= $k['id_kategori'] ?>, '<?= htmlspecialchars(addslashes($k['nama_kategori'])) ?>', '<?= htmlspecialchars(addslashes($k['deskripsi'] ?? '')) ?>')" 
                                        class="btn btn-sm btn-outline-primary rounded-pill px-2 me-1" title="Ubah Kategori">
                                    <i class="bi bi-pencil-square me-1"></i>Edit
                                </button>
                                <button type="button" 
                                        onclick="window.openDeleteKategoriModal(<?= $k['id_kategori'] ?>, '<?= htmlspecialchars(addslashes($k['nama_kategori'])) ?>', <?= (int)$k['total_wisata'] ?>)" 
                                        class="btn btn-sm btn-outline-danger rounded-pill px-2" title="Hapus Kategori">
                                    <i class="bi bi-trash me-1"></i>Hapus
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ============================================================== -->
<!-- 1. MODAL TAMBAH & EDIT KATEGORI                                -->
<!-- ============================================================== -->
<div class="modal fade" id="modalFormKategori" tabindex="-1" aria-labelledby="modalKategoriTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header modal-wisata-header border-0 py-3">
                <h5 class="modal-title font-serif text-white fw-bold d-flex align-items-center gap-2" id="modalKategoriTitle">
                    <i class="bi bi-tags-fill text-warning"></i> Tambah Kategori Baru
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formKategori">
                <input type="hidden" name="action" id="inputKategoriAction" value="create">
                <input type="hidden" name="id_kategori" id="inputIdKategori" value="">

                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Kategori Wisata <span class="text-danger">*</span></label>
                        <input type="text" name="nama_kategori" id="inputNamaKategori" class="form-control" 
                               placeholder="Contoh: Spot Diving & Coral Reef" required maxlength="100">
                        <small class="text-muted" style="font-size: 0.75rem;">Maksimal 100 karakter. Harus unik dan deskriptif.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Deskripsi Kategori</label>
                        <textarea name="deskripsi" id="inputDeskripsiKategori" class="form-control" rows="3" 
                                  placeholder="Jelaskan karakteristik, daya tarik, atau jenis aktivitas pada kategori bahari ini..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0 py-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="btnSubmitKategori" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm">
                        <span id="btnSubmitKategoriText">Simpan Kategori</span>
                        <span id="btnSubmitKategoriSpinner" class="spinner-border spinner-border-sm ms-1 d-none" role="status"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================================== -->
<!-- 2. MODAL KONFIRMASI HAPUS KATEGORI (DENGAN PENGALIHAN RELASI)  -->
<!-- ============================================================== -->
<div class="modal fade" id="modalDeleteKategori" tabindex="-1" aria-labelledby="modalDeleteKategoriTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-danger text-white border-0 py-3">
                <h5 class="modal-title font-serif fw-bold d-flex align-items-center gap-2" id="modalDeleteKategoriTitle">
                    <i class="bi bi-exclamation-triangle-fill text-warning"></i> Konfirmasi Hapus Kategori
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formDeleteKategori">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id_kategori" id="deleteKategoriId" value="">

                <div class="modal-body p-4">
                    <!-- Pesan saat kategori tidak memiliki destinasi -->
                    <div id="deleteSimpleMessage" class="d-none">
                        <p class="mb-2">Apakah Anda yakin ingin menghapus kategori berikut secara permanen?</p>
                        <div class="p-3 bg-light rounded-3 border mb-3">
                            <strong class="text-danger fs-5" id="deleteKategoriNama"></strong>
                        </div>
                        <p class="text-muted small mb-0">Tindakan ini tidak dapat dibatalkan.</p>
                    </div>

                    <!-- Pesan & Opsi saat kategori masih digunakan objek wisata -->
                    <div id="deleteReassignMessage" class="d-none">
                        <div class="alert alert-warning border-0 rounded-3 d-flex gap-2 mb-3">
                            <i class="bi bi-info-circle-fill fs-5 text-warning flex-shrink-0 mt-1"></i>
                            <div class="small">
                                Kategori <strong id="deleteKategoriNamaUsed"></strong> saat ini masih digunakan oleh <strong id="deleteKategoriUsedCount" class="text-danger">0</strong> objek wisata bahari.
                            </div>
                        </div>

                        <label class="form-label small fw-semibold">Pindahkan Objek Wisata Terkait ke Kategori Baru: <span class="text-danger">*</span></label>
                        <select name="reassign_to" id="deleteSelectReassign" class="form-select mb-2" required>
                            <option value="">-- Pilih Kategori Pengganti --</option>
                            <?php foreach ($kategoriList as $kOpt): ?>
                                <option value="<?= $kOpt['id_kategori'] ?>" class="reassign-opt" data-kat-id="<?= $kOpt['id_kategori'] ?>">
                                    <?= htmlspecialchars($kOpt['nama_kategori']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted d-block" style="font-size: 0.75rem;">
                            Seluruh objek wisata yang terikat akan otomatis dialihkan ke kategori baru di atas sebelum kategori lama dihapus.
                        </small>
                    </div>
                </div>

                <div class="modal-footer bg-light border-0 py-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="btnConfirmDeleteKategori" class="btn btn-danger rounded-pill px-4 fw-semibold shadow-sm">
                        <span id="btnDeleteKategoriText">Hapus Kategori</span>
                        <span id="btnDeleteKategoriSpinner" class="spinner-border spinner-border-sm ms-1 d-none" role="status"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Filter Pencarian Kategori Live di Sisi Klien
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchKategoriInput');
    const rows = document.querySelectorAll('.kategori-item-row');
    const countDisplay = document.getElementById('kategoriCountDisplay');

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const query = this.value.toLowerCase().trim();
            let visibleCount = 0;

            rows.forEach(row => {
                const nama = row.getAttribute('data-nama') || '';
                const deskripsi = row.getAttribute('data-deskripsi') || '';
                if (!query || nama.includes(query) || deskripsi.includes(query)) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            if (countDisplay) {
                countDisplay.textContent = visibleCount;
            }
        });
    }
});
</script>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
