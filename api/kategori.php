<?php
/**
 * BahariGIS — API Kategori Wisata (KF-03, Menu Admin)
 * Menyediakan endpoint penambahan, pengubahan, penghapusan, dan pengalihan relasi kategori wisata.
 */

require_once __DIR__ . '/../config/db.php';

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];
$db = getDB();

// Helper untuk menyinkronkan data/kategori.json
function syncKategoriStaticFile(PDO $db): void {
    try {
        $stmt = $db->query("
            SELECT k.*, COUNT(w.id_wisata) AS total 
            FROM kategori_wisata k
            LEFT JOIN wisata w ON k.id_kategori = w.id_kategori AND w.status = 'aktif'
            GROUP BY k.id_kategori
            ORDER BY k.id_kategori ASC
        ");
        $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $dataFile = __DIR__ . '/../data/kategori.json';
        if (is_dir(dirname($dataFile))) {
            @file_put_contents($dataFile, json_encode(['status' => true, 'data' => $categories], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
        }
    } catch (Throwable $e) {
        // Abaikan jika sinkronisasi statis gagal
    }
}

// -------------------------------------------------------------
// GET: Ambil daftar kategori atau detail tunggal
// -------------------------------------------------------------
if ($method === 'GET') {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    if ($id > 0) {
        try {
            $stmt = $db->prepare("
                SELECT k.*, COUNT(w.id_wisata) AS total_wisata
                FROM kategori_wisata k
                LEFT JOIN wisata w ON k.id_kategori = w.id_kategori
                WHERE k.id_kategori = ?
                GROUP BY k.id_kategori, k.nama_kategori, k.deskripsi
            ");
            $stmt->execute([$id]);
            $kategori = $stmt->fetch();

            if (!$kategori) {
                jsonResponse(['status' => false, 'message' => 'Kategori tidak ditemukan.'], 404);
            }

            jsonResponse(['status' => true, 'data' => $kategori]);
        } catch (Throwable $e) {
            jsonResponse(['status' => false, 'message' => 'Gagal memuat kategori: ' . $e->getMessage()], 500);
        }
    }

    try {
        $stmt = $db->query("
            SELECT k.*, COUNT(w.id_wisata) AS total_wisata
            FROM kategori_wisata k
            LEFT JOIN wisata w ON k.id_kategori = w.id_kategori
            GROUP BY k.id_kategori, k.nama_kategori, k.deskripsi
            ORDER BY k.id_kategori ASC
        ");
        $categories = $stmt->fetchAll();
        jsonResponse(['status' => true, 'data' => $categories, 'total' => count($categories)]);
    } catch (Throwable $e) {
        jsonResponse(['status' => false, 'message' => 'Gagal memuat kategori: ' . $e->getMessage()], 500);
    }
}

// -------------------------------------------------------------
// POST: Tambah, Ubah, atau Hapus Kategori (Otorisasi Admin)
// -------------------------------------------------------------
if ($method === 'POST') {
    checkAdminAuth();

    $action = $_POST['action'] ?? 'create';

    // 1. TAMBAH KATEGORI BARU
    if ($action === 'create') {
        $nama_kategori = trim($_POST['nama_kategori'] ?? '');
        $deskripsi     = trim($_POST['deskripsi'] ?? '');

        if (empty($nama_kategori)) {
            jsonResponse(['status' => false, 'message' => 'Nama kategori wajib diisi!'], 400);
        }

        if (mb_strlen($nama_kategori) > 100) {
            jsonResponse(['status' => false, 'message' => 'Nama kategori maksimal 100 karakter!'], 400);
        }

        try {
            // Cek duplikasi nama kategori
            $stmtCheck = $db->prepare("SELECT id_kategori FROM kategori_wisata WHERE LOWER(nama_kategori) = LOWER(?)");
            $stmtCheck->execute([$nama_kategori]);
            if ($stmtCheck->fetch()) {
                jsonResponse(['status' => false, 'message' => 'Kategori dengan nama "' . $nama_kategori . '" sudah ada!'], 400);
            }

            $stmt = $db->prepare("INSERT INTO kategori_wisata (nama_kategori, deskripsi) VALUES (?, ?)");
            $stmt->execute([$nama_kategori, $deskripsi]);
            $newId = (int)$db->lastInsertId();

            syncKategoriStaticFile($db);

            jsonResponse([
                'status' => true,
                'message' => 'Kategori berhasil ditambahkan!',
                'data' => [
                    'id_kategori'   => $newId,
                    'nama_kategori' => $nama_kategori,
                    'deskripsi'     => $deskripsi,
                    'total_wisata'  => 0
                ]
            ]);
        } catch (Throwable $e) {
            jsonResponse(['status' => false, 'message' => 'Gagal menambah kategori: ' . $e->getMessage()], 500);
        }

    // 2. EDIT / UPDATE KATEGORI
    } elseif ($action === 'update') {
        $id_kategori   = (int)($_POST['id_kategori'] ?? 0);
        $nama_kategori = trim($_POST['nama_kategori'] ?? '');
        $deskripsi     = trim($_POST['deskripsi'] ?? '');

        if ($id_kategori <= 0 || empty($nama_kategori)) {
            jsonResponse(['status' => false, 'message' => 'ID dan nama kategori wajib diisi!'], 400);
        }

        if (mb_strlen($nama_kategori) > 100) {
            jsonResponse(['status' => false, 'message' => 'Nama kategori maksimal 100 karakter!'], 400);
        }

        try {
            // Cek duplikasi dengan kategori lain
            $stmtCheck = $db->prepare("SELECT id_kategori FROM kategori_wisata WHERE LOWER(nama_kategori) = LOWER(?) AND id_kategori != ?");
            $stmtCheck->execute([$nama_kategori, $id_kategori]);
            if ($stmtCheck->fetch()) {
                jsonResponse(['status' => false, 'message' => 'Kategori lain dengan nama "' . $nama_kategori . '" sudah ada!'], 400);
            }

            $stmt = $db->prepare("UPDATE kategori_wisata SET nama_kategori = ?, deskripsi = ? WHERE id_kategori = ?");
            $stmt->execute([$nama_kategori, $deskripsi, $id_kategori]);

            syncKategoriStaticFile($db);

            jsonResponse([
                'status' => true,
                'message' => 'Kategori berhasil diperbarui!',
                'data' => [
                    'id_kategori'   => $id_kategori,
                    'nama_kategori' => $nama_kategori,
                    'deskripsi'     => $deskripsi
                ]
            ]);
        } catch (Throwable $e) {
            jsonResponse(['status' => false, 'message' => 'Gagal mengubah kategori: ' . $e->getMessage()], 500);
        }

    // 3. HAPUS KATEGORI (DENGAN DUKUNGAN PENGALIHAN / REASSIGN JIKA BERELASI)
    } elseif ($action === 'delete') {
        $id_kategori = (int)($_POST['id_kategori'] ?? 0);
        $reassign_to = isset($_POST['reassign_to']) ? (int)$_POST['reassign_to'] : 0;

        if ($id_kategori <= 0) {
            jsonResponse(['status' => false, 'message' => 'ID kategori tidak valid!'], 400);
        }

        try {
            // Cek apakah kategori ada
            $stmtKat = $db->prepare("SELECT id_kategori, nama_kategori FROM kategori_wisata WHERE id_kategori = ?");
            $stmtKat->execute([$id_kategori]);
            $kategoriData = $stmtKat->fetch();
            if (!$kategoriData) {
                jsonResponse(['status' => false, 'message' => 'Kategori tidak ditemukan!'], 404);
            }

            // Hitung jumlah objek wisata yang menggunakan kategori ini
            $check = $db->prepare("SELECT COUNT(*) AS total FROM wisata WHERE id_kategori = ?");
            $check->execute([$id_kategori]);
            $used = (int)($check->fetch()['total'] ?? 0);

            // Jika kategori masih digunakan objek wisata
            if ($used > 0) {
                // Jika admin memilih untuk memindahkan objek wisata ke kategori lain
                if ($reassign_to > 0 && $reassign_to !== $id_kategori) {
                    $chkTarget = $db->prepare("SELECT id_kategori, nama_kategori FROM kategori_wisata WHERE id_kategori = ?");
                    $chkTarget->execute([$reassign_to]);
                    $targetKat = $chkTarget->fetch();

                    if (!$targetKat) {
                        jsonResponse(['status' => false, 'message' => 'Kategori tujuan pengalihan tidak valid!'], 400);
                    }

                    $db->beginTransaction();

                    // Pindahkan seluruh wisata ke kategori tujuan
                    $stmtMove = $db->prepare("UPDATE wisata SET id_kategori = ? WHERE id_kategori = ?");
                    $stmtMove->execute([$reassign_to, $id_kategori]);

                    // Hapus kategori lama
                    $stmtDel = $db->prepare("DELETE FROM kategori_wisata WHERE id_kategori = ?");
                    $stmtDel->execute([$id_kategori]);

                    $db->commit();

                    syncKategoriStaticFile($db);

                    jsonResponse([
                        'status' => true,
                        'message' => "Kategori '{$kategoriData['nama_kategori']}' berhasil dihapus dan $used objek wisata telah dialihkan ke '{$targetKat['nama_kategori']}'."
                    ]);
                } else {
                    // Beri tahu admin bahwa kategori masih digunakan beserta detail jumlahnya
                    jsonResponse([
                        'status' => false,
                        'message' => "Kategori '{$kategoriData['nama_kategori']}' tidak dapat dihapus langsung karena masih digunakan oleh $used objek wisata.",
                        'used_count' => $used,
                        'requires_reassign' => true
                    ], 400);
                }
            }

            // Jika kategori tidak digunakan oleh objek wisata apapun, langsung hapus
            $stmt = $db->prepare("DELETE FROM kategori_wisata WHERE id_kategori = ?");
            $stmt->execute([$id_kategori]);

            syncKategoriStaticFile($db);

            jsonResponse(['status' => true, 'message' => "Kategori '{$kategoriData['nama_kategori']}' berhasil dihapus!"]);
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            jsonResponse(['status' => false, 'message' => 'Gagal menghapus kategori: ' . $e->getMessage()], 500);
        }
    } else {
        jsonResponse(['status' => false, 'message' => 'Aksi tidak dikenali!'], 400);
    }
}
