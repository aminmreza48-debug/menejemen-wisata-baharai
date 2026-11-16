<?php
/**
 * PEKAN 6: Integration Testing & REST API Testing
 * Menguji seluruh endpoint API sistem: status code, header, payload JSON, dan response time.
 */

echo "===================================================================\n";
echo " [PEKAN 06] UJI INTEGRASI & REST API TESTING (POSTMAN / NEWMAN SPEC)\n";
echo "===================================================================\n";

$baseUrl = 'http://127.0.0.1:8000';
$passed = 0;
$total = 0;

function callApi($method, $path, $data = [], $cookie = '') {
    global $baseUrl;
    $ch = curl_init("$baseUrl$path");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    curl_setopt($ch, CURLOPT_FORBID_REUSE, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Connection: close', 'X-Requested-With: XMLHttpRequest']);
    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    }
    if ($cookie) {
        curl_setopt($ch, CURLOPT_COOKIE, $cookie);
    }
    $start = microtime(true);
    $response = curl_exec($ch);
    $duration = round((microtime(true) - $start) * 1000, 2);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ['code' => $code, 'body' => $response, 'json' => json_decode($response, true), 'latency_ms' => $duration];
}

function apiAssert($desc, $cond, $latency = null) {
    global $passed, $total;
    $total++;
    $latencyStr = $latency !== null ? " [{$latency}ms]" : "";
    if ($cond) {
        $passed++;
        echo "  [PASS] $desc$latencyStr\n";
    } else {
        echo "  [FAIL] $desc$latencyStr\n";
    }
}

// 1. GET /api/wisata.php (Semua Wisata Aktif)
$r = callApi('GET', '/api/wisata.php');
apiAssert("GET /api/wisata.php mengembalikan HTTP 200 & status true", $r['code'] === 200 && ($r['json']['status'] ?? false) === true, $r['latency_ms']);
apiAssert("Payload memiliki array destinasi wisata", is_array($r['json']['data'] ?? null) && count($r['json']['data']) > 0);

// 2. GET /api/wisata.php?id=1 (Detail Wisata Tunggal)
$r = callApi('GET', '/api/wisata.php?id=1');
apiAssert("GET /api/wisata.php?id=1 mengembalikan detail Bukit Tebing Karang", $r['code'] === 200 && ($r['json']['data']['id_wisata'] ?? 0) === 1, $r['latency_ms']);
apiAssert("Detail menyertakan relasi fasilitas dan foto", isset($r['json']['data']['fasilitas']) && isset($r['json']['data']['foto']));

// 3. GET /api/wisata.php?search=tebing (Filter Pencarian)
$r = callApi('GET', '/api/wisata.php?search=tebing');
apiAssert("GET /api/wisata.php?search=tebing berhasil memfilter hasil", $r['code'] === 200 && count($r['json']['data'] ?? []) >= 1, $r['latency_ms']);

// 4. GET /api/kategori.php
$r = callApi('GET', '/api/kategori.php');
apiAssert("GET /api/kategori.php mengembalikan daftar kategori", $r['code'] === 200 && count($r['json']['data'] ?? []) >= 5, $r['latency_ms']);

// 5. GET /api/fasilitas.php
$r = callApi('GET', '/api/fasilitas.php');
apiAssert("GET /api/fasilitas.php mengembalikan daftar fasilitas", $r['code'] === 200 && count($r['json']['data'] ?? []) >= 10, $r['latency_ms']);

// 6. POST /api/auth.php (Login Admin)
$r = callApi('POST', '/api/auth.php?action=login', ['email' => 'admin@baharigis.id', 'password' => 'Admin@2024']);
apiAssert("POST /api/auth.php login berhasil mengembalikan role admin", $r['code'] === 200 && ($r['json']['user']['role'] ?? '') === 'admin', $r['latency_ms']);

// 7. Security: POST tanpa autentikasi ke endpoint terproteksi
$rNoAuth = callApi('POST', '/api/kategori.php', ['action' => 'create', 'nama_kategori' => 'Kategori Liar']);
apiAssert("Endpoint CRUD kategori menolak request tanpa otorisasi (HTTP 401)", $rNoAuth['code'] === 401);

echo "\n-------------------------------------------------------------------\n";
echo " Ringkasan Pekan 06: $passed / $total uji Integrasi REST API lolos.\n";
echo " STATUS: " . ($passed === $total ? "[SEMPURNA / MEMENUHI SUB-CPMK 6]" : "[PERLU PERBAIKAN]") . "\n";
echo "===================================================================\n";
