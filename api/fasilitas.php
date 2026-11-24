<?php
/**
 * BahariGIS — API Fasilitas Wisata (KF-09, Menu Admin)
 */

require_once __DIR__ . '/../config/db.php';

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];
$db = getDB();

function syncFasilitasStaticFile(PDO $db): void {
    try {
        $stmt = $db->query("SELECT * FROM fasilitas ORDER BY nama_fasilitas ASC");
        $facilities = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $dataFile = __DIR__ . '/../data/fasilitas.json';
        if (is_dir(dirname($dataFile))) {
            @file_put_contents($dataFile, json_encode(['status' => true, 'data' => $facilities], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
        }
    } catch (Throwable $e) {}
}

if ($method === 'GET') {
    try {
        $stmt = $db->query("
            SELECT f.*, COUNT(wf.id_wisata) AS total_wisata
            FROM fasilitas f
            LEFT JOIN wisata_fasilitas wf ON f.id_fasilitas = wf.id_fasilitas
            GROUP BY f.id_fasilitas, f.nama_fasilitas, f.deskripsi
            ORDER BY f.nama_fasilitas ASC
        ");
        $facilities = $stmt->fetchAll();
        jsonResponse(['status' => true, 'data' => $facilities, 'total' => count($facilities)]);
    } catch (Throwable $e) {
        jsonResponse(['status' => false, 'message' => 'Gagal memuat fasilitas: ' . $e->getMessage()], 500);
    }
}

if ($method === 'POST') {
    checkAdminAuth();

    $action = $_POST['action'] ?? 'create';

    if ($action === 'create') {
        $nama_fasilitas = trim($_POST['nama_fasilitas'] ?? '');
        $deskripsi      = trim($_POST['deskripsi'] ?? '');

        if (empty($nama_fasilitas)) {
            jsonResponse(['status' => false, 'message' => 'Nama fasilitas wajib diisi!'], 400);
        }

        if (mb_strlen($nama_fasilitas) > 100) {
            jsonResponse(['status' => false, 'message' => 'Nama fasilitas maksimal 100 karakter!'], 400);
        }

        try {
            $stmtCheck = $db->prepare("SELECT id_fasilitas FROM fasilitas WHERE LOWER(nama_fasilitas) = LOWER(?)");
            $stmtCheck->execute([$nama_fasilitas]);
            if ($stmtCheck->fetch()) {
                jsonResponse(['status' => false, 'message' => 'Fasilitas dengan nama "' . $nama_fasilitas . '" sudah ada!'], 400);
            }

            $stmt = $db->prepare("INSERT INTO fasilitas (nama_fasilitas, deskripsi) VALUES (?, ?)");
            $stmt->execute([$nama_fasilitas, $deskripsi]);
            $newId = (int)$db->lastInsertId();

            syncFasilitasStaticFile($db);

            jsonResponse([
                'status' => true, 
                'message' => 'Fasilitas berhasil ditambahkan!',
                'data' => [
                    'id_fasilitas'   => $newId,
                    'nama_fasilitas' => $nama_fasilitas,
                    'deskripsi'      => $deskripsi,
                    'total_wisata'   => 0
                ]
            ]);
        } catch (Throwable $e) {
            jsonResponse(['status' => false, 'message' => 'Gagal menambah fasilitas: ' . $e->getMessage()], 500);
        }

    } elseif ($action === 'update') {
        $id_fasilitas   = (int)($_POST['id_fasilitas'] ?? 0);
        $nama_fasilitas = trim($_POST['nama_fasilitas'] ?? '');
        $deskripsi      = trim($_POST['deskripsi'] ?? '');

        if ($id_fasilitas <= 0 || empty($nama_fasilitas)) {
            jsonResponse(['status' => false, 'message' => 'ID dan nama fasilitas wajib diisi!'], 400);
        }

        if (mb_strlen($nama_fasilitas) > 100) {
            jsonResponse(['status' => false, 'message' => 'Nama fasilitas maksimal 100 karakter!'], 400);
        }

        try {
            $stmtCheck = $db->prepare("SELECT id_fasilitas FROM fasilitas WHERE LOWER(nama_fasilitas) = LOWER(?) AND id_fasilitas != ?");
            $stmtCheck->execute([$nama_fasilitas, $id_fasilitas]);
            if ($stmtCheck->fetch()) {
                jsonResponse(['status' => false, 'message' => 'Fasilitas lain dengan nama "' . $nama_fasilitas . '" sudah ada!'], 400);
            }

            $stmt = $db->prepare("UPDATE fasilitas SET nama_fasilitas = ?, deskripsi = ? WHERE id_fasilitas = ?");
            $stmt->execute([$nama_fasilitas, $deskripsi, $id_fasilitas]);

            syncFasilitasStaticFile($db);

            jsonResponse(['status' => true, 'message' => 'Fasilitas berhasil diperbarui!']);
        } catch (Throwable $e) {
            jsonResponse(['status' => false, 'message' => 'Gagal mengubah fasilitas: ' . $e->getMessage()], 500);
        }

    } elseif ($action === 'delete') {
        $id_fasilitas = (int)($_POST['id_fasilitas'] ?? 0);
        if ($id_fasilitas <= 0) {
            jsonResponse(['status' => false, 'message' => 'ID fasilitas tidak valid!'], 400);
        }

        try {
            $db->beginTransaction();

            // Hapus relasi di wisata_fasilitas terlebih dahulu
            $stmtRel = $db->prepare("DELETE FROM wisata_fasilitas WHERE id_fasilitas = ?");
            $stmtRel->execute([$id_fasilitas]);

            // Hapus master fasilitas
            $stmt = $db->prepare("DELETE FROM fasilitas WHERE id_fasilitas = ?");
            $stmt->execute([$id_fasilitas]);

            $db->commit();

            syncFasilitasStaticFile($db);

            jsonResponse(['status' => true, 'message' => 'Fasilitas berhasil dihapus!']);
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            jsonResponse(['status' => false, 'message' => 'Gagal menghapus fasilitas: ' . $e->getMessage()], 500);
        }
    } else {
        jsonResponse(['status' => false, 'message' => 'Aksi tidak valid!'], 400);
    }
}
