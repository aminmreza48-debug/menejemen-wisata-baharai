<?php
/**
 * PEKAN 13: Data Migration (ETL: Extract, Transform, Load) & Rollback Simulation
 * Menguji migrasi data legacy (CSV kotor) ke basis data produksi serta mekanisme rollback jika terjadi anomali data.
 */

echo "===================================================================\n";
echo " [PEKAN 13] UJI MIGRASI DATA (ETL SCRIPTING) & SIMULASI ROLLBACK\n";
echo "===================================================================\n";

require_once __DIR__ . '/../config/db.php';
$passed = 0;
$total = 0;

function etlAssert($desc, $cond) {
    global $passed, $total;
    $total++;
    if ($cond) {
        $passed++;
        echo "  [PASS] $desc\n";
    } else {
        echo "  [FAIL] $desc\n";
    }
}

$db = getDB();

// 1. EXTRACT: Simulasi Data Legacy Mentah (CSV kotor dengan inkonsistensi format)
$rawLegacyData = [
    [
        'nama' => '  Spot Camping Bukit Karang Sunset  ',
        'kategori_nama' => 'Tebing Karang & Panorama Laut',
        'deskripsi' => 'Area perkemahan di puncak tebing',
        'alamat' => 'Desa Tanjung, Pademawu',
        'lat' => '-7.234500',
        'lng' => '113.549200',
        'tiket' => 'Rp 15.000', // Format string mata uang kotor
        'status' => 'AKTIF '
    ],
    [
        'nama' => 'Pusat Oleh-Oleh Keripik Tette Pamekasan',
        'kategori_nama' => 'Pantai Pasir & Pesisir Landai',
        'deskripsi' => 'Sentra jajanan tradisional pesisir',
        'alamat' => 'Pintu Masuk Wisata Pesisir',
        'lat' => '-7.231000',
        'lng' => '113.547100',
        'tiket' => '0',
        'status' => 'aktif'
    ]
];
etlAssert("ETL-1 [Extract]: Berhasil membaca data sumber legacy (2 record)", count($rawLegacyData) === 2);

// 2. TRANSFORM: Pembersihan, Standardisasi Tipe Data & Validasi Bisnis
$transformed = [];
$catMap = [];
$stmtCats = $db->query("SELECT id_kategori, nama_kategori FROM kategori_wisata");
foreach ($stmtCats->fetchAll() as $c) {
    $catMap[$c['nama_kategori']] = (int)$c['id_kategori'];
}
$stmtCats->closeCursor();
$stmtCats = null;

foreach ($rawLegacyData as $item) {
    // Bersihkan spasi & teks
    $cleanNama = trim($item['nama']);
    $cleanDesc = trim($item['deskripsi']);
    $cleanAlamat = trim($item['alamat']);
    $cleanStatus = strtolower(trim($item['status']));
    $catId = $catMap[$item['kategori_nama']] ?? 1;

    // Bersihkan nilai tiket dari simbol non-digit
    $cleanTiket = (float)preg_replace('/[^0-9]/', '', $item['tiket']);
    $cleanLat = (float)$item['lat'];
    $cleanLng = (float)$item['lng'];

    $transformed[] = [
        'id_kategori' => $catId,
        'nama_wisata' => $cleanNama,
        'deskripsi' => $cleanDesc,
        'alamat' => $cleanAlamat,
        'latitude' => $cleanLat,
        'longitude' => $cleanLng,
        'harga_tiket' => $cleanTiket,
        'status' => $cleanStatus
    ];
}
etlAssert("ETL-2 [Transform]: Pembersihan string, konversi Rupiah ke numeric, dan mapping ID kategori sukses", count($transformed) === 2 && $transformed[0]['harga_tiket'] === 15000.0);

// 3. LOAD & SIMULASI ATOMISITAS TRANSAKSI (COMMIT & ROLLBACK)
echo "\n3. Uji Simulasi Rollback Saat Terjadi Kesalahan Data Transaksional:\n";
$db->beginTransaction();
$rollbackSuccess = false;
try {
    $stmtInsert = $db->prepare("
        INSERT INTO wisata (id_kategori, nama_wisata, deskripsi, alamat, latitude, longitude, harga_tiket, status, id_user, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1, CURRENT_TIMESTAMP)
    ");

    // Baris 1: Data valid
    $stmtInsert->execute([
        $transformed[0]['id_kategori'],
        $transformed[0]['nama_wisata'],
        $transformed[0]['deskripsi'],
        $transformed[0]['alamat'],
        $transformed[0]['latitude'],
        $transformed[0]['longitude'],
        $transformed[0]['harga_tiket'],
        $transformed[0]['status']
    ]);

    // Baris 2: Simulasi Kesalahan Integritas (Foreign Key Kategori Tidak Ditemukan)
    throw new Exception("Simulasi kegagalan integrasi: Foreign key kategori 9999 tidak valid.");

    $db->commit();
} catch (Throwable $e) {
    $db->rollBack();
    $rollbackSuccess = true;
    echo "  [INFO] Exception tertangkap: " . $e->getMessage() . "\n";
    echo "  [INFO] Perintah Rollback dieksekusi dengan aman.\n";
}
etlAssert("ETL-3 [Rollback]: Data parsial berhasil dibatalkan seutuhnya saat terjadi anomali", $rollbackSuccess);

// Verifikasi integritas: Data baris 1 tidak boleh tersisa di database
$checkStmt = $db->query("SELECT COUNT(*) as cnt FROM wisata WHERE nama_wisata = 'Spot Camping Bukit Karang Sunset'");
$orphanCount = $checkStmt->fetch()['cnt'];
$checkStmt->closeCursor();
$checkStmt = null;
etlAssert("ETL-4 [Integrity]: Integritas database terjaga, tidak ada data yatim/piatu (Orphan records = 0)", $orphanCount == 0);

echo "\n-------------------------------------------------------------------\n";
echo " Ringkasan Pekan 13: $passed / $total uji Migrasi Data & Rollback lolos.\n";
echo " STATUS: " . ($passed === $total ? "[SEMPURNA / MEMENUHI SUB-CPMK 12]" : "[PERLU PENYESUAIAN]") . "\n";
echo "===================================================================\n";
