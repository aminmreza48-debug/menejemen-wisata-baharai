<?php
/**
 * PEKAN 3: Functional Black-Box Testing (Equivalence Partitioning & Boundary Value Analysis)
 * Standar: ISO/IEC/IEEE 29119-4 (Techniques for Functional Testing)
 * Menguji form login dan API CRUD Wisata dengan partisi ekivalen dan nilai batas.
 */

echo "===================================================================\n";
echo " [PEKAN 03] UJI BLACK-BOX (EQUIVALENCE PARTITIONING & BOUNDARY VALUE)\n";
echo "===================================================================\n";

$baseUrl = 'http://127.0.0.1:8000';
$passed = 0;
$total = 0;

function sendPost($url, $data = [], $cookies = '') {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['X-Requested-With: XMLHttpRequest']);
    if ($cookies) {
        curl_setopt($ch, CURLOPT_COOKIE, $cookies);
    }
    curl_setopt($ch, CURLOPT_HEADER, true);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    $header = substr($response, 0, $headerSize);
    $body = substr($response, $headerSize);
    curl_close($ch);
    return ['code' => $httpCode, 'header' => $header, 'body' => $body, 'json' => json_decode($body, true)];
}

function testAssert($desc, $condition, $notes = '') {
    global $passed, $total;
    $total++;
    if ($condition) {
        $passed++;
        echo "  [PASS] $desc" . ($notes ? " ($notes)" : "") . "\n";
        return true;
    } else {
        echo "  [FAIL] $desc" . ($notes ? " ($notes)" : "") . "\n";
        return false;
    }
}

// -------------------------------------------------------------
// 1. EQUIVALENCE PARTITIONING (EP): FORM LOGIN (api/auth.php)
// -------------------------------------------------------------
echo "\n1. Equivalence Partitioning (EP) - Form Autentikasi Login:\n";

// EP-1: Input Kosong (Invalid Partition)
$res = sendPost("$baseUrl/api/auth.php?action=login", ['email' => '', 'password' => '']);
testAssert("EP-1: Email & password kosong harus ditolak (HTTP 400)", $res['code'] === 400 && ($res['json']['status'] ?? false) === false);

// EP-2: Email Format Salah (Invalid Partition)
$res = sendPost("$baseUrl/api/auth.php?action=login", ['email' => 'bukan-email-valid', 'password' => '12345']);
testAssert("EP-2: Email tidak terdaftar harus ditolak (HTTP 401)", $res['code'] === 401 && ($res['json']['status'] ?? false) === false);

// EP-3: Password Salah (Invalid Partition)
$res = sendPost("$baseUrl/api/auth.php?action=login", ['email' => 'admin@baharigis.id', 'password' => 'passwordsalah123']);
testAssert("EP-3: Kredensial password salah harus ditolak (HTTP 401)", $res['code'] === 401 && ($res['json']['status'] ?? false) === false);

// EP-4: Kredensial Valid (Valid Partition)
$res = sendPost("$baseUrl/api/auth.php?action=login", ['email' => 'admin@baharigis.id', 'password' => 'Admin@2024']);
testAssert("EP-4: Kredensial admin valid harus berhasil login (HTTP 200)", $res['code'] === 200 && ($res['json']['status'] ?? false) === true);

// Dapatkan cookie sesi
preg_match('/Set-Cookie:\s*([^;]+)/mi', $res['header'], $matches);
$sessionCookie = $matches[1] ?? '';
testAssert("Sesi login valid menghasilkan Cookie PHPSESSID", !empty($sessionCookie));

// -------------------------------------------------------------
// 2. BOUNDARY VALUE ANALYSIS (BVA): KOORDINAT & HARGA (api/wisata.php)
// -------------------------------------------------------------
echo "\n2. Boundary Value Analysis (BVA) - Input Geografis & Finansial:\n";

// BVA-1: Latitude Batas Bawah Valid (-90.0)
$res = sendPost("$baseUrl/api/wisata.php", [
    'action' => 'create',
    'nama_wisata' => 'Spot Uji Latitude Min Valid',
    'id_kategori' => 1,
    'deskripsi' => 'Uji batas bawah latitude',
    'alamat' => 'Pantai Jumiang',
    'latitude' => -90.0,
    'longitude' => 113.55,
    'harga_tiket' => 5000,
    'status' => 'draft'
], $sessionCookie);
testAssert("BVA-1: Latitude batas bawah valid (-90.0) diterima", ($res['json']['status'] ?? false) === true);

// BVA-2: Latitude di Bawah Batas Minimum (-90.0001 - Invalid)
$res = sendPost("$baseUrl/api/wisata.php", [
    'action' => 'create',
    'nama_wisata' => 'Spot Uji Latitude Out-of-bounds',
    'id_kategori' => 1,
    'latitude' => -90.0001,
    'longitude' => 113.55,
    'status' => 'draft'
], $sessionCookie);
testAssert("BVA-2: Latitude melampaui batas (-90.0001) ditolak (HTTP 400)", $res['code'] === 400 && ($res['json']['status'] ?? false) === false);

// BVA-3: Longitude Batas Atas Valid (+180.0)
$res = sendPost("$baseUrl/api/wisata.php", [
    'action' => 'create',
    'nama_wisata' => 'Spot Uji Longitude Max Valid',
    'id_kategori' => 1,
    'deskripsi' => 'Uji batas atas longitude',
    'alamat' => 'Pantai Jumiang',
    'latitude' => -7.23,
    'longitude' => 180.0,
    'harga_tiket' => 0,
    'status' => 'draft'
], $sessionCookie);
testAssert("BVA-3: Longitude batas atas valid (+180.0) diterima", ($res['json']['status'] ?? false) === true);

// BVA-4: Longitude di Atas Batas Maksimum (+180.0001 - Invalid)
$res = sendPost("$baseUrl/api/wisata.php", [
    'action' => 'create',
    'nama_wisata' => 'Spot Uji Longitude Overflow',
    'id_kategori' => 1,
    'latitude' => -7.23,
    'longitude' => 180.0001,
    'status' => 'draft'
], $sessionCookie);
testAssert("BVA-4: Longitude melampaui batas (+180.0001) ditolak (HTTP 400)", $res['code'] === 400 && ($res['json']['status'] ?? false) === false);

// BVA-5: Harga Tiket = 0 (Batas Masuk Gratis - Valid)
$res = sendPost("$baseUrl/api/wisata.php", [
    'action' => 'create',
    'nama_wisata' => 'Spot Uji Tiket Gratis 0 Rupiah',
    'id_kategori' => 1,
    'deskripsi' => 'Fasilitas umum bebas biaya',
    'alamat' => 'Pantai Jumiang',
    'latitude' => -7.234,
    'longitude' => 113.548,
    'harga_tiket' => 0,
    'status' => 'draft'
], $sessionCookie);
testAssert("BVA-5: Harga tiket batas nol (Rp 0 / Gratis) diterima", ($res['json']['status'] ?? false) === true);

// BVA-6: Harga Tiket Negatif (-1 - Invalid)
$res = sendPost("$baseUrl/api/wisata.php", [
    'action' => 'create',
    'nama_wisata' => 'Spot Uji Tiket Negatif',
    'id_kategori' => 1,
    'deskripsi' => 'Test invalid ticket',
    'alamat' => 'Pantai Jumiang',
    'latitude' => -7.234,
    'longitude' => 113.548,
    'harga_tiket' => -1,
    'status' => 'draft'
], $sessionCookie);
testAssert("BVA-6: Harga tiket negatif (-1) ditolak (HTTP 400)", $res['code'] === 400 && ($res['json']['status'] ?? false) === false);

// Bersihkan data uji draft
try {
    require_once __DIR__ . '/../config/db.php';
    $db = getDB();
    $db->exec("DELETE FROM wisata WHERE nama_wisata LIKE 'Spot Uji %'");
} catch (Throwable $e) {}

echo "\n-------------------------------------------------------------------\n";
echo " Ringkasan Pekan 03: $passed / $total uji Black-Box berhasil lolos.\n";
echo " STATUS: " . ($passed === $total ? "[SEMPURNA / MEMENUHI SUB-CPMK 3]" : "[PERLU PENYESUAIAN]") . "\n";
echo "===================================================================\n";
