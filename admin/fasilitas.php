<?php
$pageTitle = "Kelola Master Fasilitas";
require_once __DIR__ . '/../config/db.php';

$db = getDB();

$stmt = $db->query("
    SELECT f.*, COUNT(wf.id_wisata) AS total_wisata
    FROM fasilitas f
    LEFT JOIN wisata_fasilitas wf ON f.id_fasilitas = wf.id_fasilitas
    GROUP BY f.id_fasilitas, f.nama_fasilitas, f.deskripsi
    ORDER BY f.nama_fasilitas ASC
");
$fasilitasList = $stmt->fetchAll();
$totalFasilitas = count($fasilitasList);

include __DIR__ . '/../includes/admin_header.php';
?>

<!-- Header & Tombol Tambah Fasilitas -->
<div class="d-flex justify-content-between align-items-sm-center flex-column flex-sm-row mb-3 mb-md-4 gap-2">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <h3 class="font-serif fw-bold text-ocean-primary mb-0 admin-welcome-title">Master Fasilitas Wisata</h3>
            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-2 py-1" style="font-size: 0.75rem;">
                <?= $totalFasilitas ?> Fasilitas
            </span>
        </div>
        <p class="text-muted small mb-0 admin-welcome-sub">Kelola sarana umum dan fasilitas penunjang di kawasan Pantai Jumiang (KF-09).</p>
    </div>
    <div class="d-flex gap-2 align-self-start align-self-sm-auto">
        <button type="button" class="btn btn-primary rounded-pill px-3 btn-sm shadow-sm" onclick="window.openAddFasilitasModal()">
            <i class="bi bi-plus-lg me-1"></i> Tambah Fasilitas Baru
        </button>
    </div>
</div>

<!-- Search Bar Fasilitas Live -->
<div class="card border-0 shadow-sm rounded-4 p-3 mb-3">
    <div class="row g-2 align-items-center">
        <div class="col-md-8 col-lg-6">
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" id="searchFasilitasInput" class="form-control border-start-0 bg-light" 
                       placeholder="Cari nama atau deskripsi fasilitas...">
            </div>
        </div>
        <div class="col-md-4 col-lg-6 text-md-end text-muted small">
            Menampilkan <strong id="fasilitasCountDisplay"><?= $totalFasilitas ?></strong> sarana fasilitas terdaftar.
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
    <!-- Tampilan Khusus Mobile: List Card Rapi (d-md-none) -->
    <div class="d-md-none p-3" id="fasilitasMobileList">
        <?php if (empty($fasilitasList)): ?>
            <div class="text-center py-4 text-muted small empty-fasilitas-msg">Belum ada master fasilitas.</div>
        <?php else: ?>
            <div class="d-flex flex-column gap-2" id="fasilitasCardsContainer">
                <?php foreach ($fasilitasList as $f): ?>
                    <div class="p-3 bg-light bg-opacity-25 rounded-3 border fasilitas-item-row"
                         data-nama="<?= htmlspecialchars(strtolower($f['nama_fasilitas'])) ?>"
                         data-deskripsi="<?= htmlspecialchars(strtolower($f['deskripsi'] ?? '')) ?>">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <div class="fw-bold text-ocean-primary small">
                                <i class="bi bi-check2-circle text-success me-1"></i> <?= htmlspecialchars($f['nama_fasilitas']) ?>
                            </div>
                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25" style="font-size: 0.65rem;">
                                <?= $f['total_wisata'] ?> Wisata
                            </span>
                        </div>
                        <?php if ($f['deskripsi']): ?>
                            <small class="text-muted d-block mb-2" style="font-size: 0.75rem;"><?= htmlspecialchars($f['deskripsi']) ?></small>
                        <?php endif; ?>
                        <div class="d-flex justify-content-end gap-1 pt-2 border-top">
                            <button type="button" 
                                    onclick="window.editFasilitas(<?= $f['id_fasilitas'] ?>, '<?= htmlspecialchars(addslashes($f['nama_fasilitas'])) ?>', '<?= htmlspecialchars(addslashes($f['deskripsi'] ?? '')) ?>')" 
                                    class="btn btn-sm btn-outline-primary rounded-circle d-flex align-items-center justify-content-center p-0" 
                                    style="width: 32px; height: 32px;" title="Ubah Fasilitas">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button type="button" 
                                    onclick="window.openDeleteFasilitasModal(<?= $f['id_fasilitas'] ?>, '<?= htmlspecialchars(addslashes($f['nama_fasilitas'])) ?>', <?= (int)$f['total_wisata'] ?>)" 
                                    class="btn btn-sm btn-outline-danger rounded-circle d-flex align-items-center justify-content-center p-0" 
                                    style="width: 32px; height: 32px;" title="Hapus Fasilitas">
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
        <table class="table table-hover align-middle mb-0" id="tableFasilitas">
            <thead class="table-light">
                <tr>
                    <th style="width: 60px;">ID</th>
                    <th style="width: 260px;">Nama Fasilitas</th>
                    <th>Deskripsi Fasilitas</th>
                    <th style="width: 160px;">Digunakan Pada</th>
                    <th class="text-end" style="width: 140px;">Aksi</th>
                </tr>
            </thead>
            <tbody id="fasilitasTableBody">
                <?php if (empty($fasilitasList)): ?>
                    <tr class="empty-fasilitas-msg">
                        <td colspan="5" class="text-center py-5 text-muted">Belum ada master fasilitas.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($fasilitasList as $f): ?>
                        <tr class="fasilitas-item-row"
                            data-nama="<?= htmlspecialchars(strtolower($f['nama_fasilitas'])) ?>"
                            data-deskripsi="<?= htmlspecialchars(strtolower($f['deskripsi'] ?? '')) ?>">
                            <td class="text-muted small">#<?= $f['id_fasilitas'] ?></td>
                            <td>
                                <span class="fw-bold text-ocean-primary d-block">
                                    <i class="bi bi-check2-circle text-success me-1"></i> <?= htmlspecialchars($f['nama_fasilitas']) ?>
                                </span>
                            </td>
                            <td class="text-muted small"><?= htmlspecialchars($f['deskripsi'] ?: '-') ?></td>
                            <td>
                                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1">
                                    <i class="bi bi-box-seam me-1"></i> <?= $f['total_wisata'] ?> Objek Wisata
                                </span>
                            </td>
                            <td class="text-end">
                                <button type="button" 
                                        onclick="window.editFasilitas(<?= $f['id_fasilitas'] ?>, '<?= htmlspecialchars(addslashes($f['nama_fasilitas'])) ?>', '<?= htmlspecialchars(addslashes($f['deskripsi'] ?? '')) ?>')" 
                                        class="btn btn-sm btn-outline-primary rounded-pill px-2 me-1" title="Ubah Fasilitas">
                                    <i class="bi bi-pencil-square me-1"></i>Edit
                                </button>
                                <button type="button" 
                                        onclick="window.openDeleteFasilitasModal(<?= $f['id_fasilitas'] ?>, '<?= htmlspecialchars(addslashes($f['nama_fasilitas'])) ?>', <?= (int)$f['total_wisata'] ?>)" 
                                        class="btn btn-sm btn-outline-danger rounded-pill px-2" title="Hapus Fasilitas">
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
<!-- 1. MODAL FORM TAMBAH / EDIT FASILITAS                          -->
<!-- ============================================================== -->
<div class="modal fade" id="modalFormFasilitas" tabindex="-1" aria-labelledby="modalFasilitasTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header modal-wisata-header border-0 py-3">
                <h5 class="modal-title font-serif text-white fw-bold d-flex align-items-center gap-2" id="modalFasilitasTitle">
                    <i class="bi bi-box-seam text-warning"></i> Tambah Fasilitas Baru
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formFasilitas">
                <input type="hidden" name="action" id="inputFasilitasAction" value="create">
                <input type="hidden" name="id_fasilitas" id="inputIdFasilitas" value="">

                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Fasilitas <span class="text-danger">*</span></label>
                        <input type="text" name="nama_fasilitas" id="inputNamaFasilitas" class="form-control" 
                               placeholder="Contoh: Kamar Mandi Bilas Air Tawar" required maxlength="100">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Deskripsi Fasilitas</label>
                        <textarea name="deskripsi" id="inputDeskripsiFasilitas" class="form-control" rows="3" 
                                  placeholder="Penjelasan tentang ketersediaan dan fungsi fasilitas ini..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0 py-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="btnSubmitFasilitas" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm">
                        <span id="btnSubmitFasilitasText">Simpan Fasilitas</span>
                        <span id="btnSubmitFasilitasSpinner" class="spinner-border spinner-border-sm ms-1 d-none" role="status"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================================== -->
<!-- 2. MODAL KONFIRMASI HAPUS FASILITAS                            -->
<!-- ============================================================== -->
<div class="modal fade" id="modalDeleteFasilitas" tabindex="-1" aria-labelledby="modalDeleteFasTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-danger text-white border-0 py-3">
                <h5 class="modal-title font-serif fw-bold d-flex align-items-center gap-2" id="modalDeleteFasTitle">
                    <i class="bi bi-exclamation-triangle-fill text-warning"></i> Konfirmasi Hapus Fasilitas
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formDeleteFasilitas">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id_fasilitas" id="deleteFasilitasId" value="">

                <div class="modal-body p-4">
                    <p class="mb-2">Apakah Anda yakin ingin menghapus fasilitas berikut secara permanen?</p>
                    <div class="p-3 bg-light rounded-3 border mb-3">
                        <strong class="text-danger fs-5" id="deleteFasilitasNama"></strong>
                    </div>
                    <div class="alert alert-info border-0 rounded-3 small mb-0" id="deleteFasilitasRelasiAlert">
                        <i class="bi bi-info-circle me-1"></i> Tautan fasilitas ini pada seluruh objek wisata terkait akan otomatis dibersihkan.
                    </div>
                </div>

                <div class="modal-footer bg-light border-0 py-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="btnConfirmDeleteFasilitas" class="btn btn-danger rounded-pill px-4 fw-semibold shadow-sm">
                        <span id="btnDeleteFasilitasText">Hapus Fasilitas</span>
                        <span id="btnDeleteFasilitasSpinner" class="spinner-border spinner-border-sm ms-1 d-none" role="status"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Filter Pencarian Fasilitas Live di Sisi Klien
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchFasilitasInput');
    const rows = document.querySelectorAll('.fasilitas-item-row');
    const countDisplay = document.getElementById('fasilitasCountDisplay');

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
