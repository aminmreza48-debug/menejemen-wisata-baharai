<?php
/**
 * PEKAN 4: Advanced Black-Box: Decision Table & State Transition Testing
 * Standar: ISO/IEC/IEEE 29119-4
 * Menguji kombinasi kondisi aturan bisnis (BR-05, BR-06, BR-10) dan transisi status.
 */

echo "===================================================================\n";
echo " [PEKAN 04] UJI DECISION TABLE & STATE TRANSITION TESTING\n";
echo "===================================================================\n";

require_once __DIR__ . '/../config/db.php';
$baseUrl = 'http://127.0.0.1:8000';
$passed = 0;
$total = 0;

function runAssert($desc, $cond) {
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
// 1. DECISION TABLE: ATURAN VALIDASI DATA AKTIF (BR-05)
// -------------------------------------------------------------
echo "\n1. Matriks Tabel Keputusan (Decision Table) Aturan Publikasi:\n";
echo "   Kondisi C1: Status == 'aktif'\n";
echo "   Kondisi C2: Deskripsi terisi\n";
echo "   Kondisi C3: Alamat terisi\n";
echo "   Aksi A1   : Simpan Berhasil (True/False)\n\n";

// Login admin untuk dapat token
$ch = curl_init("$baseUrl/api/auth.php?action=login");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(['email' => 'admin@baharigis.id', 'password' => 'Admin@2024']));
curl_setopt($ch, CURLOPT_HEADER, true);
$resLogin = curl_exec($ch);
curl_close($ch);
preg_match('/Set-Cookie:\s*([^;]+)/mi', $resLogin, $matches);
$cookie = $matches[1] ?? '';

function postWisata($data, $cookie) {
    global $baseUrl;
    $ch = curl_init("$baseUrl/api/wisata.php");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['X-Requested-With: XMLHttpRequest']);
    curl_setopt($ch, CURLOPT_COOKIE, $cookie);
    $res = curl_exec($ch);
    curl_close($ch);
    return json_decode($res, true);
}

// DT-Rule 1: Status=aktif, Deskripsi='', Alamat='' => Ditolak
$res = postWisata(['action' => 'create', 'nama_wisata' => 'DT Rule 1', 'id_kategori' => 1, 'latitude' => -7.23, 'longitude' => 113.55, 'status' => 'aktif', 'deskripsi' => '', 'alamat' => ''], $cookie);
runAssert("DT-Rule 1 (Status: Aktif, Deskripsi: Kosong, Alamat: Kosong) => Ditolak", ($res['status'] ?? false) === false);

// DT-Rule 2: Status=aktif, Deskripsi='Ada', Alamat='' => Ditolak
$res = postWisata(['action' => 'create', 'nama_wisata' => 'DT Rule 2', 'id_kategori' => 1, 'latitude' => -7.23, 'longitude' => 113.55, 'status' => 'aktif', 'deskripsi' => 'Deskripsi ada', 'alamat' => ''], $cookie);
runAssert("DT-Rule 2 (Status: Aktif, Deskripsi: Ada, Alamat: Kosong) => Ditolak", ($res['status'] ?? false) === false);

// DT-Rule 3: Status=aktif, Deskripsi='Ada', Alamat='Ada' => Diterima
$res = postWisata(['action' => 'create', 'nama_wisata' => 'DT Rule 3', 'id_kategori' => 1, 'latitude' => -7.23, 'longitude' => 113.55, 'status' => 'aktif', 'deskripsi' => 'Deskripsi lengkap', 'alamat' => 'Alamat lengkap Pantai Jumiang'], $cookie);
runAssert("DT-Rule 3 (Status: Aktif, Deskripsi: Ada, Alamat: Ada) => Diterima Sukses", ($res['status'] ?? false) === true);

// DT-Rule 4: Status=draft, Deskripsi='', Alamat='' => Diterima (karena masih draft)
$res = postWisata(['action' => 'create', 'nama_wisata' => 'DT Rule 4 Draft', 'id_kategori' => 1, 'latitude' => -7.23, 'longitude' => 113.55, 'status' => 'draft', 'deskripsi' => '', 'alamat' => ''], $cookie);
runAssert("DT-Rule 4 (Status: Draft, Deskripsi: Kosong, Alamat: Kosong) => Diterima Sebagai Draft", ($res['status'] ?? false) === true);

// -------------------------------------------------------------
// 2. STATE TRANSITION TESTING (DRAFT -> AKTIF -> NONAKTIF)
// -------------------------------------------------------------
echo "\n2. State Transition Testing (Siklus Hidup Status Data Wisata):\n";

$db = getDB();
$stmt = $db->query("SELECT id_wisata FROM wisata WHERE nama_wisata = 'DT Rule 4 Draft' LIMIT 1");
$row = $stmt->fetch();
$stmt->closeCursor();
$stmt = null;
$testId = $row['id_wisata'] ?? 0;

if ($testId > 0) {
    // Transisi 1: Draft -> Aktif (dengan melengkapi deskripsi & alamat)
    $resTrans1 = postWisata([
        'action' => 'update',
        'id_wisata' => $testId,
        'nama_wisata' => 'DT Rule 4 Dipublikasikan',
        'id_kategori' => 1,
        'latitude' => -7.23,
        'longitude' => 113.55,
        'deskripsi' => 'Kini sudah lengkap deskripsinya',
        'alamat' => 'Dusun Jumiang, Desa Tanjung',
        'status' => 'aktif'
    ], $cookie);
    runAssert("Transisi Status 1: Draft -> Aktif (Sukses)", ($resTrans1['status'] ?? false) === true);

    // Transisi 2: Aktif -> Nonaktif
    $resTrans2 = postWisata([
        'action' => 'update',
        'id_wisata' => $testId,
        'nama_wisata' => 'DT Rule 4 Dipublikasikan',
        'id_kategori' => 1,
        'latitude' => -7.23,
        'longitude' => 113.55,
        'deskripsi' => 'Kini sudah lengkap deskripsinya',
        'alamat' => 'Dusun Jumiang, Desa Tanjung',
        'status' => 'nonaktif'
    ], $cookie);
    runAssert("Transisi Status 2: Aktif -> Nonaktif (Sukses)", ($resTrans2['status'] ?? false) === true);

    // Verifikasi Aturan BR-10: Publik tidak dapat melihat data nonaktif
    $chPub = curl_init("$baseUrl/api/wisata.php");
    curl_setopt($chPub, CURLOPT_RETURNTRANSFER, true);
    $pubRes = json_decode(curl_exec($chPub), true);
    curl_close($chPub);

    $foundInPublic = false;
    foreach ($pubRes['data'] ?? [] as $item) {
        if ($item['id_wisata'] == $testId) {
            $foundInPublic = true;
            break;
        }
    }
    runAssert("Isolasi Akses Publik (BR-10): Data nonaktif TIDAK muncul di daftar publik", $foundInPublic === false);
} else {
    runAssert("Inisialisasi Data State Transition", false);
}

// Bersihkan data uji
$db->exec("DELETE FROM wisata WHERE nama_wisata LIKE 'DT Rule%'");

echo "\n-------------------------------------------------------------------\n";
echo " Ringkasan Pekan 04: $passed / $total uji Decision Table & State Transition lolos.\n";
echo " STATUS: " . ($passed === $total ? "[SEMPURNA / MEMENUHI SUB-CPMK 4]" : "[PERLU EVALUASI]") . "\n";
echo "===================================================================\n";
