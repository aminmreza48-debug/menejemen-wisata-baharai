<?php
require_once __DIR__ . '/../config/db.php';
$db = getDB();

echo "Exporting database to static data for GitHub Pages..." . PHP_EOL;

// 1. Wisata
$stmt = $db->query("
    SELECT w.*, k.nama_kategori, k.deskripsi AS deskripsi_kategori, u.nama AS nama_pengelola
    FROM wisata w
    JOIN kategori_wisata k ON w.id_kategori = k.id_kategori
    LEFT JOIN users u ON w.id_user = u.id_user
    WHERE w.status = 'aktif'
    ORDER BY w.id_wisata DESC
");
$wisata = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($wisata as &$item) {
    // Foto
    $stmtFoto = $db->prepare("SELECT id_foto, nama_file, keterangan FROM foto_wisata WHERE id_wisata = ? ORDER BY id_foto ASC");
    $stmtFoto->execute([$item['id_wisata']]);
    $fotos = $stmtFoto->fetchAll(PDO::FETCH_ASSOC);
    $item['foto'] = $fotos;
    $item['total_foto'] = count($fotos);
    $item['foto_utama'] = !empty($fotos) ? $fotos[0]['nama_file'] : 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80';

    // Fasilitas
    $stmtFas = $db->prepare("
        SELECT f.id_fasilitas, f.nama_fasilitas, f.deskripsi, wf.keterangan
        FROM wisata_fasilitas wf
        JOIN fasilitas f ON wf.id_fasilitas = f.id_fasilitas
        WHERE wf.id_wisata = ?
        ORDER BY f.nama_fasilitas ASC
    ");
    $stmtFas->execute([$item['id_wisata']]);
    $item['fasilitas'] = $stmtFas->fetchAll(PDO::FETCH_ASSOC);

    // Formatted attributes
    $item['harga_tiket_format'] = formatRupiah((float)$item['harga_tiket']);
    $item['latitude'] = (float)$item['latitude'];
    $item['longitude'] = (float)$item['longitude'];
    $item['google_maps_url'] = "https://www.google.com/maps/dir/?api=1&destination=" . $item['latitude'] . "," . $item['longitude'];
}
unset($item);

if (!file_exists(__DIR__ . '/../data')) {
    mkdir(__DIR__ . '/../data', 0777, true);
}

file_put_contents(
    __DIR__ . '/../data/wisata.json',
    json_encode(['status' => true, 'total' => count($wisata), 'database_driver' => 'GitHub Pages (Static JSON)', 'data' => $wisata], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
);

// 2. Kategori
$kategori = $db->query("
    SELECT k.*, COUNT(w.id_wisata) AS total 
    FROM kategori_wisata k
    LEFT JOIN wisata w ON k.id_kategori = w.id_kategori AND w.status = 'aktif'
    GROUP BY k.id_kategori
    ORDER BY k.id_kategori ASC
")->fetchAll(PDO::FETCH_ASSOC);
file_put_contents(__DIR__ . '/../data/kategori.json', json_encode(['status' => true, 'data' => $kategori], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

// 3. Fasilitas
$fasilitas = $db->query("SELECT * FROM fasilitas ORDER BY nama_fasilitas ASC")->fetchAll(PDO::FETCH_ASSOC);
file_put_contents(__DIR__ . '/../data/fasilitas.json', json_encode(['status' => true, 'data' => $fasilitas], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

echo "Data JSON successfully exported! Total wisata: " . count($wisata) . PHP_EOL;

// 4. Generate Static HTML Pages via in-process rendering
$pages = [
    'index.php' => 'index.html',
    'daftar-wisata.php' => 'daftar-wisata.html',
    'tentang.php' => 'tentang.html'
];

$clientScriptDaftar = <<<'JS'
<script>
// Client-side search, category, and regional filtering for static GitHub Pages hosting
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const searchParam = (urlParams.get('search') || '').toLowerCase().trim();
    const katParam = parseInt(urlParams.get('kategori')) || 0;
    const wilayahParam = (urlParams.get('wilayah') || '').trim();
    const sortParam = urlParams.get('sort') || 'terbaru';

    const searchInput = document.querySelector('input[name="search"]');
    const katSelect = document.querySelector('select[name="kategori"]');
    const wilayahSelect = document.querySelector('select[name="wilayah"]');
    const sortSelect = document.querySelector('select[name="sort"]');

    if (searchInput && searchParam) searchInput.value = searchParam;
    if (katSelect && katParam) katSelect.value = katParam;
    if (wilayahSelect && wilayahParam) wilayahSelect.value = wilayahParam;
    if (sortSelect && sortParam) sortSelect.value = sortParam;

    function runFilter() {
        const q = (searchInput ? searchInput.value : '').toLowerCase().trim();
        const k = katSelect ? parseInt(katSelect.value) : 0;
        const wVal = (wilayahSelect ? wilayahSelect.value : '').toLowerCase().trim();
        const cards = document.querySelectorAll('.card-wisata');
        let visibleCount = 0;

        cards.forEach(card => {
            const parent = card.closest('.col-md-6') || card.parentElement;
            const title = (card.querySelector('.card-wisata-title')?.textContent || '').toLowerCase();
            const desc = (card.querySelector('.card-wisata-desc')?.textContent || '').toLowerCase();
            const loc = (card.querySelector('.card-wisata-location')?.textContent || '').toLowerCase();
            const categoryText = (card.querySelector('.card-wisata-category')?.textContent || '').toLowerCase();
            const zoneText = (card.querySelector('.badge-zone-tag')?.textContent || '').toLowerCase();

            let matchKeyword = !q || title.includes(q) || desc.includes(q) || loc.includes(q);
            let matchCat = true;
            if (k > 0 && katSelect) {
                const selectedText = (katSelect.options[katSelect.selectedIndex]?.text || '').toLowerCase().trim();
                const prefix = selectedText.split('(')[0].trim().toLowerCase();
                matchCat = prefix && categoryText.includes(prefix);
            }

            let matchWilayah = true;
            if (wVal) {
                if (wVal.includes('pantura')) {
                    matchWilayah = zoneText.includes('pantura') || loc.includes('pasean');
                } else if (wVal.includes('timur')) {
                    matchWilayah = zoneText.includes('timur') || loc.includes('galis') || loc.includes('larangan');
                } else if (wVal.includes('selatan')) {
                    matchWilayah = zoneText.includes('selatan') || loc.includes('pademawu') || loc.includes('tlanakan');
                }
            }

            if (matchKeyword && matchCat && matchWilayah) {
                parent.style.display = '';
                visibleCount++;
            } else {
                parent.style.display = 'none';
            }
        });

        const countEl = document.querySelector('.text-muted.small strong');
        if (countEl) countEl.textContent = visibleCount;
    }

    if (searchParam || katParam || wilayahParam) {
        runFilter();
    }

    const filterForm = document.querySelector('form[action="daftar-wisata.html"]');
    if (filterForm) {
        filterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            runFilter();
            const q = searchInput ? searchInput.value.trim() : '';
            const k = katSelect ? katSelect.value : 0;
            const w = wilayahSelect ? wilayahSelect.value : '';
            const s = sortSelect ? sortSelect.value : 'terbaru';
            const newUrl = 'daftar-wisata.html?search=' + encodeURIComponent(q) + '&wilayah=' + encodeURIComponent(w) + '&kategori=' + k + '&sort=' + s;
            window.history.pushState({}, '', newUrl);
        });
    }
});
</script>
JS;

foreach ($pages as $srcPhp => $outFile) {
    ob_start();
    $_SERVER['REQUEST_METHOD'] = 'GET';
    $_SERVER['REQUEST_URI'] = '/' . $srcPhp;
    $_GET = [];
    require __DIR__ . '/../' . $srcPhp;
    $html = ob_get_clean();

    // Convert internal PHP links to static HTML links
    $html = str_replace('href="index.php"', 'href="index.html"', $html);
    $html = str_replace('href="index.php#sectionPeta"', 'href="index.html#sectionPeta"', $html);
    $html = str_replace('href="daftar-wisata.php"', 'href="daftar-wisata.html"', $html);
    $html = str_replace('href="daftar-wisata.php?', 'href="daftar-wisata.html?', $html);
    $html = str_replace('href="tentang.php"', 'href="tentang.html"', $html);
    $html = str_replace('action="daftar-wisata.php"', 'action="daftar-wisata.html"', $html);

    // Detail button linking
    $html = preg_replace('/href="detail-wisata\.php\?id=(\d+)"/', 'href="javascript:void(0)" onclick="window.viewDetailWisata($1)"', $html);

    // Admin dashboard notice on static version
    $html = str_replace('href="admin/index.php"', 'href="https://github.com/aminmreza48-debug/menejemen-wisata-baharai#dashboard-admin" title="Dashboard Admin memerlukan server PHP/MySQL lokal"', $html);

    if ($outFile === 'daftar-wisata.html') {
        $html = str_replace('</body>', $clientScriptDaftar . "\n</body>", $html);
    }

    // Save
    file_put_contents(__DIR__ . '/../' . $outFile, $html);
    echo "Generated static HTML: $outFile (" . strlen($html) . " bytes)" . PHP_EOL;
}

echo "Static export completed successfully!" . PHP_EOL;
