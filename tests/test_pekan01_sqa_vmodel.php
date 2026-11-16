<?php
/**
 * PEKAN 1: Verification & Validation / SQA & V-Model Audit
 * Standar: ISO/IEC/IEEE 29119 & V-Model Specification
 * Mata Kuliah: Manajemen dan Proyek SI (Universitas Islam Madura)
 */

echo "===================================================================\n";
echo " [PEKAN 01] UJI VERIFIKASI & VALIDASI (SQA & V-MODEL AUDIT)\n";
echo "===================================================================\n";

require_once __DIR__ . '/../config/db.php';

$results = [];
$totalChecks = 0;
$passedChecks = 0;

function checkItem($desc, $condition) {
    global $totalChecks, $passedChecks;
    $totalChecks++;
    if ($condition) {
        $passedChecks++;
        echo "  [PASS] $desc\n";
        return true;
    } else {
        echo "  [FAIL] $desc\n";
        return false;
    }
}

// 1. Verifikasi File & Komponen Arsitektur Inti (Verification)
echo "\n1. Verifikasi Struktur Komponen Sistem:\n";
checkItem("File konfigurasi basis data config/db.php tersedia", file_exists(__DIR__ . '/../config/db.php'));
checkItem("Skema basis data database/baharigis_db.sql tersedia", file_exists(__DIR__ . '/../database/baharigis_db.sql'));
checkItem("Endpoint API Autentikasi api/auth.php tersedia", file_exists(__DIR__ . '/../api/auth.php'));
checkItem("Endpoint API Wisata api/wisata.php tersedia", file_exists(__DIR__ . '/../api/wisata.php'));
checkItem("Endpoint API Kategori api/kategori.php tersedia", file_exists(__DIR__ . '/../api/kategori.php'));
checkItem("Endpoint API Fasilitas api/fasilitas.php tersedia", file_exists(__DIR__ . '/../api/fasilitas.php'));
checkItem("Halaman portal publik index.php tersedia", file_exists(__DIR__ . '/../index.php'));
checkItem("Halaman katalog daftar-wisata.php tersedia", file_exists(__DIR__ . '/../detail-wisata.php'));
checkItem("Halaman autentikasi admin/login.php tersedia", file_exists(__DIR__ . '/../admin/login.php'));

// 2. Validasi Basis Data (Validation terhadap Relasi Entitas / ERD)
echo "\n2. Validasi Integritas Basis Data Relasional:\n";
try {
    $db = getDB();
    $driver = getDBDriver();
    echo "  [INFO] Basis Data aktif terhubung menggunakan driver: $driver\n";

    // Cek tabel users
    $stmtUser = $db->query("SELECT COUNT(*) as count FROM users WHERE role = 'admin'");
    $adminCount = $stmtUser->fetch()['count'];
    checkItem("Tabel 'users' terverifikasi dan memiliki akun admin (Total: $adminCount)", $adminCount > 0);

    // Cek tabel kategori_wisata
    $stmtKat = $db->query("SELECT COUNT(*) as count FROM kategori_wisata");
    $katCount = $stmtKat->fetch()['count'];
    checkItem("Tabel 'kategori_wisata' terverifikasi dengan data awal (Total: $katCount)", $katCount >= 5);

    // Cek tabel fasilitas
    $stmtFas = $db->query("SELECT COUNT(*) as count FROM fasilitas");
    $fasCount = $stmtFas->fetch()['count'];
    checkItem("Tabel 'fasilitas' terverifikasi dengan fasilitas lengkap (Total: $fasCount)", $fasCount >= 10);

    // Cek tabel wisata
    $stmtWis = $db->query("SELECT COUNT(*) as count FROM wisata WHERE status = 'aktif'");
    $wisCount = $stmtWis->fetch()['count'];
    checkItem("Tabel 'wisata' terverifikasi dengan destinasi aktif (Total: $wisCount)", $wisCount >= 10);

    // Cek relasi many-to-many wisata_fasilitas
    $stmtWF = $db->query("SELECT COUNT(*) as count FROM wisata_fasilitas");
    $wfCount = $stmtWF->fetch()['count'];
    checkItem("Relasi 'wisata_fasilitas' terverifikasi terhubung (Total relasi: $wfCount)", $wfCount > 0);

    // Cek foto_wisata
    $stmtFoto = $db->query("SELECT COUNT(*) as count FROM foto_wisata");
    $fotoCount = $stmtFoto->fetch()['count'];
    checkItem("Tabel 'foto_wisata' terverifikasi memiliki data foto (Total: $fotoCount)", $fotoCount > 0);

} catch (Throwable $e) {
    checkItem("Koneksi & Query Basis Data: " . $e->getMessage(), false);
}

echo "\n-------------------------------------------------------------------\n";
echo " Ringkasan Pekan 01: $passedChecks / $totalChecks uji berhasil lolos.\n";
if ($passedChecks === $totalChecks) {
    echo " STATUS: [SEMPURNA / MEMENUHI SUB-CPMK 1]\n";
} else {
    echo " STATUS: [PERLU PERBAIKAN]\n";
}
echo "===================================================================\n";
