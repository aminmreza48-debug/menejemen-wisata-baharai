<?php
/**
 * PEKAN 7: Automated E2E Lifecycle Testing & Defect Tracking
 * Menguji siklus hidup lengkap sistem dari sisi Publik hingga Pengelolaan Admin secara otomatis.
 */

echo "===================================================================\n";
echo " [PEKAN 07] UJI OTOMATISASI END-TO-END (E2E) & DEFECT TRACKING\n";
echo "===================================================================\n";

$baseUrl = 'http://127.0.0.1:8000';
$passed = 0;
$total = 0;

function e2eAssert($desc, $cond) {
    global $passed, $total;
    $total++;
    if ($cond) {
        $passed++;
        echo "  [PASS] $desc\n";
    } else {
        echo "  [FAIL] $desc\n";
    }
}

// 1. Publik: Akses Beranda & Detail
$homeHtml = file_get_contents("$baseUrl/");
e2eAssert("E2E-1: Pengunjung berhasil memuat peta interaktif beranda publik", strpos($homeHtml, 'id="mapWisata"') !== false);

$detailHtml = file_get_contents("$baseUrl/detail-wisata.php?id=1");
e2eAssert("E2E-2: Pengunjung berhasil membuka halaman detail destinasi #1", strpos($detailHtml, 'Bukit Tebing Karang Jumiang Atas') !== false);

// 2. Admin: Autentikasi
$ch = curl_init("$baseUrl/api/auth.php?action=login");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(['email' => 'admin@baharigis.id', 'password' => 'Admin@2024']));
curl_setopt($ch, CURLOPT_HEADER, true);
$resLogin = curl_exec($ch);
curl_close($ch);
preg_match('/Set-Cookie:\s*([^;]+)/mi', $resLogin, $matches);
$cookie = $matches[1] ?? '';
e2eAssert("E2E-3: Administrator berhasil login dan menerima sesi terotentikasi", !empty($cookie));

// 3. Admin: Tambah Kategori Uji
$chKat = curl_init("$baseUrl/api/kategori.php");
curl_setopt($chKat, CURLOPT_RETURNTRANSFER, true);
curl_setopt($chKat, CURLOPT_POST, true);
curl_setopt($chKat, CURLOPT_POSTFIELDS, http_build_query(['action' => 'create', 'nama_kategori' => 'Zona Konservasi Uji', 'deskripsi' => 'Testing E2E']));
curl_setopt($chKat, CURLOPT_HTTPHEADER, ['X-Requested-With: XMLHttpRequest']);
curl_setopt($chKat, CURLOPT_COOKIE, $cookie);
$resKat = json_decode(curl_exec($chKat), true);
curl_close($chKat);
e2eAssert("E2E-4: Admin berhasil membuat Kategori baru", ($resKat['status'] ?? false) === true);

// Dapatkan ID Kategori yang baru dibuat
require_once __DIR__ . '/../config/db.php';
$db = getDB();
$stmtK = $db->query("SELECT id_kategori FROM kategori_wisata WHERE nama_kategori = 'Zona Konservasi Uji' LIMIT 1");
$newKatId = $stmtK->fetch()['id_kategori'] ?? 0;
$stmtK->closeCursor();
$stmtK = null;
e2eAssert("E2E-5: Verifikasi ID Kategori baru tercatat di basis data (ID: $newKatId)", $newKatId > 0);

// 4. Admin: Tambah Objek Wisata pada Kategori Tersebut
$chWis = curl_init("$baseUrl/api/wisata.php");
curl_setopt($chWis, CURLOPT_RETURNTRANSFER, true);
curl_setopt($chWis, CURLOPT_POST, true);
curl_setopt($chWis, CURLOPT_POSTFIELDS, http_build_query([
    'action' => 'create',
    'id_kategori' => $newKatId,
    'nama_wisata' => 'Spot Terumbu Karang E2E',
    'deskripsi' => 'Deskripsi lengkap konservasi terumbu karang Pantai Jumiang',
    'alamat' => 'Pesisir Dusun Jumiang, Pademawu, Pamekasan',
    'latitude' => -7.2355000,
    'longitude' => 113.5520000,
    'harga_tiket' => 10000,
    'jam_operasional' => '07:00 - 16:00 WIB',
    'status' => 'aktif'
]));
curl_setopt($chWis, CURLOPT_HTTPHEADER, ['X-Requested-With: XMLHttpRequest']);
curl_setopt($chWis, CURLOPT_COOKIE, $cookie);
$resWis = json_decode(curl_exec($chWis), true);
curl_close($chWis);
e2eAssert("E2E-6: Admin berhasil membuat Objek Wisata baru dengan status aktif", ($resWis['status'] ?? false) === true);

// Dapatkan ID Wisata baru
$stmtW = $db->query("SELECT id_wisata FROM wisata WHERE nama_wisata = 'Spot Terumbu Karang E2E' LIMIT 1");
$newWisId = $stmtW->fetch()['id_wisata'] ?? 0;
$stmtW->closeCursor();
$stmtW = null;
e2eAssert("E2E-7: Verifikasi ID Objek Wisata baru di basis data (ID: $newWisId)", $newWisId > 0);

// 5. Publik: Verifikasi Objek Baru Langsung Terlihat di API Publik
$pubCheck = json_decode(file_get_contents("$baseUrl/api/wisata.php?id=$newWisId"), true);
e2eAssert("E2E-8: Objek wisata baru langsung muncul secara real-time di API publik", ($pubCheck['data']['nama_wisata'] ?? '') === 'Spot Terumbu Karang E2E');

// 6. Admin: Cleanup (Hapus Objek Wisata & Kategori Uji)
$chDelW = curl_init("$baseUrl/api/wisata.php");
curl_setopt($chDelW, CURLOPT_RETURNTRANSFER, true);
curl_setopt($chDelW, CURLOPT_POST, true);
curl_setopt($chDelW, CURLOPT_POSTFIELDS, http_build_query(['action' => 'delete', 'id_wisata' => $newWisId]));
curl_setopt($chDelW, CURLOPT_HTTPHEADER, ['X-Requested-With: XMLHttpRequest']);
curl_setopt($chDelW, CURLOPT_COOKIE, $cookie);
$resDelW = json_decode(curl_exec($chDelW), true);
curl_close($chDelW);
e2eAssert("E2E-9: Admin berhasil menghapus data objek wisata uji (Cleanup)", ($resDelW['status'] ?? false) === true);

$chDelK = curl_init("$baseUrl/api/kategori.php");
curl_setopt($chDelK, CURLOPT_RETURNTRANSFER, true);
curl_setopt($chDelK, CURLOPT_POST, true);
curl_setopt($chDelK, CURLOPT_POSTFIELDS, http_build_query(['action' => 'delete', 'id_kategori' => $newKatId]));
curl_setopt($chDelK, CURLOPT_HTTPHEADER, ['X-Requested-With: XMLHttpRequest']);
curl_setopt($chDelK, CURLOPT_COOKIE, $cookie);
$resDelK = json_decode(curl_exec($chDelK), true);
curl_close($chDelK);
e2eAssert("E2E-10: Admin berhasil menghapus kategori uji setelah relasi kosong", ($resDelK['status'] ?? false) === true);

echo "\n-------------------------------------------------------------------\n";
echo " Ringkasan Pekan 07: $passed / $total alur E2E berhasil dieksekusi.\n";
echo " STATUS: " . ($passed === $total ? "[SEMPURNA / MEMENUHI SUB-CPMK 7]" : "[PERLU INVESTIGASI]") . "\n";
echo "===================================================================\n";
