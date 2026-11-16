<?php
/**
 * PEKAN 10: Security Testing (OWASP Top 10 Vulnerabilities Assessment)
 * Standar: OWASP Top 10 Web Application Security Risks
 * Menguji ketahanan terhadap SQL Injection, XSS, Broken Auth, dan Insecure Data Storage.
 */

echo "===================================================================\n";
echo " [PEKAN 10] UJI KEAMANAN APLIKASI WEB (OWASP TOP 10 SCAN)\n";
echo "===================================================================\n";

require_once __DIR__ . '/../config/db.php';
$baseUrl = 'http://127.0.0.1:8000';
$passed = 0;
$total = 0;

function secAssert($desc, $cond) {
    global $passed, $total;
    $total++;
    if ($cond) {
        $passed++;
        echo "  [PASS] $desc\n";
    } else {
        echo "  [FAIL] $desc\n";
    }
}

// -------------------------------------------------------------
// 1. A03:2021 - INJECTION (SQL INJECTION TEST)
// -------------------------------------------------------------
echo "\n1. Pengujian Kerentanan SQL Injection (SQLi):\n";

// Serangan 1: Bypass login via ' OR '1'='1
$ch = curl_init("$baseUrl/api/auth.php?action=login");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_FORBID_REUSE, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Connection: close']);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
    'email' => "' OR '1'='1' --",
    'password' => "' OR '1'='1"
]));
$resSqlLogin = json_decode(curl_exec($ch), true);
curl_close($ch);
secAssert("SQLi-1: Serangan bypass login (' OR '1'='1) berhasil digagalkan", ($resSqlLogin['status'] ?? false) === false);

// Serangan 2: Parameter Tampering pada GET ID (?id=1 UNION SELECT...)
$sqliPayload = urlencode("1 UNION SELECT 1,2,3,4,5,6,7,8,9,10,11,12");
$resSqlGet = file_get_contents("$baseUrl/api/wisata.php?id=$sqliPayload");
$jsonSqlGet = json_decode($resSqlGet, true);
// Karena ID dicasting ke (int)$_GET['id'], injection dinetralkan menjadi angka 1
secAssert("SQLi-2: Type casting integer pada parameter URL ID menetralkan SQLi", ($jsonSqlGet['status'] ?? false) === true && ($jsonSqlGet['data']['id_wisata'] ?? 0) === 1);

// Serangan 3: SQLi pada kata kunci pencarian (?search='; DROP TABLE...)
$searchPayload = urlencode("'; DROP TABLE test_dummy; --");
$resSqlSearch = json_decode(file_get_contents("$baseUrl/api/wisata.php?search=$searchPayload"), true);
secAssert("SQLi-3: Prepared statement PDO menetralkan injection pada query pencarian", ($resSqlSearch['status'] ?? false) === true);

// -------------------------------------------------------------
// 2. A07:2021 - IDENTIFICATION & AUTHENTICATION FAILURES
// -------------------------------------------------------------
echo "\n2. Pengujian Penyimpanan Kredensial & Hashing:\n";
$db = getDB();
$users = $db->query("SELECT id_user, nama, email, password FROM users")->fetchAll();

$plainFound = false;
$bcryptValid = true;
foreach ($users as $u) {
    if ($u['password'] === 'admin123' || $u['password'] === 'Admin@2024') {
        $plainFound = true;
    }
    // Cek format prefix bcrypt $2y$ atau $2a$
    if (!str_starts_with($u['password'], '$2y$') && !str_starts_with($u['password'], '$2a$')) {
        $bcryptValid = false;
    }
}
secAssert("Auth-1: Tidak ada password tersimpan dalam bentuk plain-text", $plainFound === false);
secAssert("Auth-2: Semua password pengguna terenkripsi standar industri Bcrypt ($2y$)", $bcryptValid === true);

// -------------------------------------------------------------
// 3. A01:2021 - BROKEN ACCESS CONTROL (HAK AKSES ADMIN)
// -------------------------------------------------------------
echo "\n3. Pengujian Kontrol Akses Terhadap Endpoint Sensitif:\n";
$ch = curl_init("$baseUrl/api/wisata.php");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_FORBID_REUSE, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Connection: close']);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(['action' => 'delete', 'id_wisata' => 1]));
$resNoAuthDel = json_decode(curl_exec($ch), true);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);
secAssert("Access-1: Endpoint mutasi data menolak request tanpa otorisasi admin (HTTP 401)", $httpCode === 401);

echo "\n-------------------------------------------------------------------\n";
echo " Ringkasan Pekan 10: $passed / $total uji Keamanan OWASP lolos.\n";
echo " STATUS: " . ($passed === $total ? "[SEMPURNA / MEMENUHI SUB-CPMK 9]" : "[DITEMUKAN CELAH]") . "\n";
echo "===================================================================\n";
