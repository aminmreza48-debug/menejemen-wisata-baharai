<?php
/**
 * BahariGIS — Database Connection & Utilities
 * Mendukung MySQL (default XAMPP) dengan auto-setup & fallback cerdas ke SQLite jika MySQL belum aktif.
 */

if (php_sapi_name() !== 'cli' && session_status() === PHP_SESSION_NONE && !headers_sent()) {
    @session_start();
}

// Konfigurasi MySQL XAMPP
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'baharigis_db');

// Path database SQLite fallback
define('SQLITE_FILE', __DIR__ . '/../database/baharigis_db.sqlite');
define('SQL_SCHEMA_FILE', __DIR__ . '/../database/baharigis_db.sql');

class Database {
    private static ?PDO $pdo = null;
    private static string $driver = 'none';
    private static string $statusMessage = '';

    public static function getConnection(): PDO {
        if (self::$pdo !== null) {
            return self::$pdo;
        }

        // 1. Coba sambungkan ke MySQL
        try {
            // Pertama cek koneksi ke server MySQL tanpa database
            $dsnCheck = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";charset=utf8mb4";
            $tempPdo = new PDO($dsnCheck, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_TIMEOUT => 2
            ]);

            // Cek apakah database baharigis_db sudah ada
            $stmt = $tempPdo->query("SHOW DATABASES LIKE '" . DB_NAME . "'");
            $dbExists = $stmt->fetch();

            if (!$dbExists) {
                // Auto create database & import schema
                $tempPdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
                $pdo = new PDO("mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]);

                if (file_exists(SQL_SCHEMA_FILE)) {
                    $sqlContent = file_get_contents(SQL_SCHEMA_FILE);
                    // Filter USE dan CREATE DATABASE dari SQL file
                    $sqlContent = preg_replace('/CREATE DATABASE.*?;/is', '', $sqlContent);
                    $sqlContent = preg_replace('/USE.*?;/is', '', $sqlContent);
                    $pdo->exec($sqlContent);
                }
            } else {
                $pdo = new PDO("mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]);
            }

            self::$pdo = $pdo;
            self::$driver = 'mysql';
            self::$statusMessage = 'Terhubung ke MySQL (baharigis_db)';
            return self::$pdo;

        } catch (Throwable $e) {
            // 2. Jika MySQL tidak aktif, fallback otomatis ke SQLite
            try {
                $sqliteDir = dirname(SQLITE_FILE);
                if (!is_dir($sqliteDir)) {
                    mkdir($sqliteDir, 0777, true);
                }

                $needInit = !file_exists(SQLITE_FILE) || filesize(SQLITE_FILE) === 0;
                $pdo = new PDO("sqlite:" . SQLITE_FILE, null, null, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]);

                // Aktifkan Foreign Keys & Mode WAL untuk konkurensi aman di SQLite
                $pdo->exec("PRAGMA foreign_keys = ON;");
                $pdo->exec("PRAGMA journal_mode = WAL;");
                $pdo->exec("PRAGMA busy_timeout = 5000;");

                if ($needInit) {
                    self::initSQLiteDatabase($pdo);
                } else {
                    self::migrateSQLiteDatabase($pdo);
                }

                self::$pdo = $pdo;
                self::$driver = 'sqlite';
                self::$statusMessage = 'Terhubung ke SQLite (Standalone Fallback). Aktifkan MySQL di XAMPP untuk beralih.';
                return self::$pdo;

            } catch (Throwable $sqle) {
                die("Gagal inisialisasi basis data: " . htmlspecialchars($sqle->getMessage()));
            }
        }
    }

    public static function getDriver(): string {
        return self::$driver;
    }

    public static function getStatusMessage(): string {
        return self::$statusMessage;
    }

    private static function initSQLiteDatabase(PDO $pdo): void {
        // Tabel Users
        $pdo->exec("CREATE TABLE IF NOT EXISTS users (
            id_user INTEGER PRIMARY KEY AUTOINCREMENT,
            nama TEXT NOT NULL,
            email TEXT NOT NULL UNIQUE,
            password TEXT NOT NULL,
            role TEXT DEFAULT 'admin',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );");

        // Tabel Kategori Wisata
        $pdo->exec("CREATE TABLE IF NOT EXISTS kategori_wisata (
            id_kategori INTEGER PRIMARY KEY AUTOINCREMENT,
            nama_kategori TEXT NOT NULL,
            deskripsi TEXT
        );");

        // Tabel Fasilitas
        $pdo->exec("CREATE TABLE IF NOT EXISTS fasilitas (
            id_fasilitas INTEGER PRIMARY KEY AUTOINCREMENT,
            nama_fasilitas TEXT NOT NULL,
            deskripsi TEXT
        );");

        // Tabel Wisata
        $pdo->exec("CREATE TABLE IF NOT EXISTS wisata (
            id_wisata INTEGER PRIMARY KEY AUTOINCREMENT,
            id_kategori INTEGER NOT NULL,
            nama_wisata TEXT NOT NULL,
            deskripsi TEXT NOT NULL,
            alamat TEXT NOT NULL,
            wilayah TEXT DEFAULT 'Pesisir Selatan',
            latitude REAL NOT NULL,
            longitude REAL NOT NULL,
            harga_tiket REAL DEFAULT 0,
            jam_operasional TEXT DEFAULT '08:00 - 17:00 WIB',
            status TEXT DEFAULT 'aktif',
            id_user INTEGER NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (id_kategori) REFERENCES kategori_wisata(id_kategori) ON DELETE RESTRICT,
            FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE RESTRICT
        );");

        // Tabel Wisata Fasilitas
        $pdo->exec("CREATE TABLE IF NOT EXISTS wisata_fasilitas (
            id_wisata INTEGER NOT NULL,
            id_fasilitas INTEGER NOT NULL,
            keterangan TEXT DEFAULT 'Tersedia',
            PRIMARY KEY (id_wisata, id_fasilitas),
            FOREIGN KEY (id_wisata) REFERENCES wisata(id_wisata) ON DELETE CASCADE,
            FOREIGN KEY (id_fasilitas) REFERENCES fasilitas(id_fasilitas) ON DELETE CASCADE
        );");

        // Tabel Foto Wisata
        $pdo->exec("CREATE TABLE IF NOT EXISTS foto_wisata (
            id_foto INTEGER PRIMARY KEY AUTOINCREMENT,
            id_wisata INTEGER NOT NULL,
            nama_file TEXT NOT NULL,
            keterangan TEXT DEFAULT '',
            FOREIGN KEY (id_wisata) REFERENCES wisata(id_wisata) ON DELETE CASCADE
        );");

        // Seed Default Users (Password: 'Admin@2024')
        $hashed = password_hash('Admin@2024', PASSWORD_BCRYPT);
        $pdo->exec("INSERT INTO users (id_user, nama, email, password, role) VALUES 
            (1, 'Administrator BahariGIS Pamekasan', 'admin@baharigis.id', '$hashed', 'admin'),
            (2, 'Disporapar & Pokdarwis Pamekasan', 'operator@baharigis.id', '$hashed', 'operator');");

        // Seed Kategori Wisata Bahari Kabupaten Pamekasan
        $pdo->exec("INSERT INTO kategori_wisata (id_kategori, nama_kategori, deskripsi) VALUES
            (1, 'Pantai Pasir & Pesisir Landai', 'Area pesisir pantai berpasir landai, ombak tenang, dan deretan pohon cemara untuk rekreasi keluarga.'),
            (2, 'Tebing Karang & Panorama Laut', 'Kawasan tebing batu karang tinggi menghadap Selat Madura dengan spot sunset/sunrise dan gardu pandang.'),
            (3, 'Pantai Karang Unik Pantura', 'Kawasan pesisir utara Pamekasan dengan gugusan batuan karang alami eksotis di tepi Laut Jawa.'),
            (4, 'Ekowisata Mangrove & Konservasi', 'Hutan bakau pesisir dengan jembatan titian kayu, menara pantau burung, dan budidaya kepiting/kerapu.'),
            (5, 'Dermaga & Pangkalan Nelayan', 'Pelabuhan perikanan tradisional, dermaga pesisir, perahu jukung Madura, dan sentra kuliner ikan bakar.'),
            (6, 'Eduwisata Bahari & Tambak Garam', 'Sentra edukasi pembuatan garam rakyat pesisir Madura dengan teknologi prisma geomembran dan kristalisasi.');");

        // Seed Fasilitas
        $pdo->exec("INSERT INTO fasilitas (id_fasilitas, nama_fasilitas, deskripsi) VALUES
            (1, 'Gazebo & Saung Santai Tepi Laut', 'Deretan saung kayu/bambu di tepi pantai untuk berteduh menikmati hembusan angin laut.'),
            (2, 'Gardu Pandang Sunset & Sunrise', 'Balkon elevasi tinggi untuk menikmati panorama cakrawala laut lepas 360 derajat.'),
            (3, 'Jembatan Titian Kayu / Trek Mangrove', 'Jalur titian jembatan kayu di atas air payau melintasi rimbunnya hutan mangrove pesisir.'),
            (4, 'Kamar Mandi & Bilas Air Tawar', 'Fasilitas kamar mandi bilas air tawar bersih dan toilet umum setelah bermain di pantai.'),
            (5, 'Mushola Wisata Pesisir', 'Tempat ibadah bersih dan nyaman bagi pengunjung muslim di kawasan wisata.'),
            (6, 'Sentra Kuliner Ikan Bakar & Rujak Petis', 'Warung kuliner khas pesisir Madura: seafood segar, ikan bakar, rujak petis, & es kelapa muda.'),
            (7, 'Sewa Perahu Tradisional Nelayan', 'Perahu jukung bermesin khas Madura untuk berkeliling tanjung tebing dan pesisir laut.'),
            (8, 'Area Parkir Luas & Aman', 'Lahan parkir kendaraan roda dua dan roda empat dengan pengawasan petugas pengelola.'),
            (9, 'Wahana Rekreasi Air & Banana Boat', 'Wahana permainan air banana boat, persewaan ban karet pelampung renang, dan kano.'),
            (10, 'Pusat Informasi & Pos Retribusi Resmi', 'Pos tiket resmi Disporapar/Pokdarwis setempat dan informasi panduan wisata bahari.');");

        // Seed Wisata Bahari Kabupaten Pamekasan
        $pdo->exec("INSERT INTO wisata (id_wisata, id_kategori, nama_wisata, deskripsi, alamat, wilayah, latitude, longitude, harga_tiket, jam_operasional, status, id_user) VALUES
            (1, 2, 'Pantai Jumiang (Tebing Karang & Pasir Putih)', 'Destinasi bahari ikonik Pamekasan yang memadukan tebing batu karang terjal dengan panorama lepas Selat Madura (Jumiang Atas) dan pesisir pantai landai berpasir putih untuk berenang dan wahana air (Jumiang Bawah). Terkenal dengan spot sunrise dan sunset terbaik di Madura.', 'Dusun Jumiang, Desa Tanjung, Kecamatan Pademawu, Kabupaten Pamekasan, Madura', 'Pesisir Selatan', -7.2335225, 113.5492742, 5000.00, '06:00 - 18:00 WIB', 'aktif', 1),
            (2, 4, 'Pantai Talang Siring (Karang & Mangrove)', 'Destinasi wisata bahari di jalur utama lintas selatan-timur Madura yang menyuguhkan pemandangan batu karang eksotis, gazebo santai tepi laut, serta rimbunnya kawasan hutan mangrove di sisi selatan dengan perahu nelayan tradisional.', 'Jalan Raya Pamekasan - Sumenep, Desa Montok, Kecamatan Larangan, Kabupaten Pamekasan, Madura', 'Pesisir Timur', -7.1384095, 113.5894057, 5000.00, '06:30 - 17:30 WIB', 'aktif', 1),
            (3, 3, 'Pantai Batu Kerbuy (Pantura Pamekasan)', 'Wisata bahari pesisir pantai utara (Pantura) Pamekasan yang terkenal dengan hamparan gugusan batu karang alami seluas 5 hektar yang menyerupai bentuk kerbau, deburan ombak khas Laut Jawa, dan air laut jernih yang asri.', 'Pesisir Laut Jawa, Desa Batu Kerbuy, Kecamatan Pasean, Kabupaten Pamekasan, Madura', 'Pantura', -6.9005700, 113.5995100, 5000.00, '06:00 - 18:00 WIB', 'aktif', 1),
            (4, 1, 'Pantai The Legend (Pesisir Cemara Padelegan)', 'Pantai pesisir selatan Pamekasan yang asri dengan ribuan pepohonan cemara udang rindang, hamparan pasir putih bersih yang landai, spot swafoto tepi pantai, serta sejuk untuk rekreasi piknik keluarga dan berkemah.', 'Dusun Laok Tambak, Desa Padelegan, Kecamatan Pademawu, Kabupaten Pamekasan, Madura', 'Pesisir Selatan', -7.2389322, 113.5307488, 5000.00, '06:00 - 17:30 WIB', 'aktif', 1),
            (5, 4, 'Ekowisata Hutan Mangrove Lembung (Kampoeng Kerapu)', 'Kawasan konservasi pesisir dan ekowisata hutan bakau terluas di Pamekasan yang dilengkapi jembatan kayu titian sepanjang ratusan meter di atas perairan pasang surut, menara pantau burung, dan sentra budidaya kepiting bakau serta ikan kerapu.', 'Pesisir Lembung, Desa Lembung, Kecamatan Galis, Kabupaten Pamekasan, Madura', 'Pesisir Timur', -7.1650476, 113.5737476, 3000.00, '07:00 - 17:00 WIB', 'aktif', 1),
            (6, 5, 'Pantai & Dermaga Wisata Branta Pesisir', 'Kawasan pesisir dan pelabuhan nelayan terbesar di barat daya Pamekasan dengan dermaga panjang menjorok ke Selat Madura, pusat sandar ratusan perahu jukung nelayan Madura berwarna-warni, serta sentra kuliner ikan bakar pesisir lezat.', 'Desa Branta Pesisir, Kecamatan Tlanakan, Kabupaten Pamekasan, Madura', 'Pesisir Selatan', -7.2172680, 113.4378290, 2000.00, '05:30 - 21:00 WIB', 'aktif', 1),
            (7, 6, 'Eduwisata Garam Desa Bunder', 'Kawasan eduwisata bahari terpadu sentra garam rakyat Pamekasan yang menyajikan pemandangan kristalisasi garam putih, teknologi rumah garam prisma geomembran, jembatan pantau tambak, dan edukasi maritim kebudayaan Madura.', 'Kawasan Tambak Garam Pesisir, Desa Bunder, Kecamatan Pademawu, Kabupaten Pamekasan, Madura', 'Pesisir Selatan', -7.2052000, 113.5186000, 5000.00, '07:00 - 17:00 WIB', 'aktif', 1),
            (8, 1, 'Pantai Padelegan (Sentra Budaya Bahari & Ikan Segar)', 'Pantai pesisir alami dengan pemandangan perahu layar tradisional nelayan Madura, pasar ikan segar hasil tangkapan laut langsung, suasana pantai tenang, dan pemandangan sunrise spektakuler menghadap Selat Madura.', 'Pesisir Selatan Padelegan, Desa Padelegan, Kecamatan Pademawu, Kabupaten Pamekasan, Madura', 'Pesisir Selatan', -7.2285000, 113.5412000, 3000.00, '05:00 - 18:00 WIB', 'aktif', 1),
            (9, 2, 'Spot Ayunan Tebing & Gardu Pandang Jumiang Atas', 'Titik ketinggian tebing karang Pantai Jumiang dengan instalasi ayunan swafoto gantung di atas laut lepas, gardu pandang panorama siluet Selat Madura, dan spot favorit muda-mudi menikmati matahari terbenam (sunset).', 'Bibir Tebing Karang Jumiang, Desa Tanjung, Kecamatan Pademawu, Kabupaten Pamekasan, Madura', 'Pesisir Selatan', -7.2348000, 113.5496000, 0.00, '05:00 - 18:00 WIB', 'aktif', 1),
            (10, 1, 'Zona Rekreasi Air & Pangkalan Banana Boat Jumiang Bawah', 'Titik rekreasi watersport pesisir pantai pasir putih Jumiang dengan wahana banana boat melintasi teluk karang, penyewaan ban renang pelampung, serta perahu motor wisata pesisir keliling gugusan karang tanjung.', 'Teluk Pasir Putih Jumiang Bawah, Desa Tanjung, Kecamatan Pademawu, Kabupaten Pamekasan, Madura', 'Pesisir Selatan', -7.2323000, 113.5505000, 30000.00, '07:00 - 17:00 WIB', 'aktif', 1);");

        // Seed Wisata Fasilitas
        $pdo->exec("INSERT INTO wisata_fasilitas (id_wisata, id_fasilitas, keterangan) VALUES
            (1, 1, 'Gazebo bambu santai di tepi tebing karang'),
            (1, 2, 'Gardu pandang alami menghadap deburan ombak Selat Madura'),
            (1, 4, 'Kamar mandi bilas air tawar bersih'),
            (1, 5, 'Mushola wisata di area tengah'),
            (1, 6, 'Sentra warung rujak petis Madura dan es kelapa muda'),
            (1, 7, 'Sewa perahu tradisional keliling tanjung karang'),
            (1, 8, 'Area parkir kendaraan roda 2 dan 4'),
            (1, 9, 'Wahana banana boat dan sewa ban pelampung renang'),
            (1, 10, 'Pos tiket masuk resmi Pokdarwis Desa Tanjung'),
            (2, 1, 'Gazebo payung dan saung kayu tepi pantai'),
            (2, 3, 'Trek jembatan titian di kawasan mangrove'),
            (2, 4, 'Toilet dan kamar mandi umum'),
            (2, 5, 'Mushola pesisir'),
            (2, 6, 'Deretan warung kopi dan kuliner seafood'),
            (2, 8, 'Parkir motor dan mobil di pinggir jalan raya'),
            (2, 10, 'Loket informasi dan tiket masuk'),
            (3, 1, 'Gazebo santai di bawah rindang pepohonan pesisir'),
            (3, 2, 'Spot bebatuan karang tinggi untuk panorama laut Jawa'),
            (3, 4, 'Kamar bilas air tawar sederhana'),
            (3, 6, 'Warung es kelapa muda dan ikan bakar khas pantura'),
            (3, 8, 'Area parkir pesisir'),
            (3, 10, 'Pos retribusi tiket kawasan'),
            (4, 1, 'Saung kayu dan deretan bangku santai di bawah cemara'),
            (4, 4, 'Toilet dan kamar bilas air tawar bersih'),
            (4, 5, 'Mushola tepi pantai'),
            (4, 6, 'Warung jajanan pesisir dan kelapa muda'),
            (4, 8, 'Lahan parkir luas untuk bus dan mobil pribadi'),
            (4, 10, 'Pos tiket dan pusat informasi'),
            (5, 1, 'Gazebo istirahat di tengah rimbunnya pohon bakau'),
            (5, 3, 'Jembatan titian kayu sepanjang 400 meter'),
            (5, 4, 'Toilet umum'),
            (5, 5, 'Mushola wisata ekologi'),
            (5, 8, 'Area parkir pengunjung'),
            (5, 10, 'Pusat edukasi pembibitan mangrove dan kepiting'),
            (6, 1, 'Gazebo santai di tepi dermaga laut'),
            (6, 4, 'Kamar mandi dan toilet umum nelayan'),
            (6, 5, 'Masjid dan mushola pesisir'),
            (6, 6, 'Sentra kuliner ikan bakar segar dan seafood khas Madura'),
            (6, 7, 'Sewa perahu nelayan jukung bermesin'),
            (6, 8, 'Area parkir dermaga pelabuhan'),
            (6, 10, 'Pos jaga pelabuhan dan retribusi'),
            (7, 1, 'Gazebo pengamatan tambak garam'),
            (7, 4, 'Toilet umum bersih'),
            (7, 5, 'Mushola'),
            (7, 8, 'Area parkir kendaraan roda 2 dan roda 4'),
            (7, 10, 'Pusat edukasi pembuatan garam prisma Madura'),
            (8, 1, 'Gazebo tepi pantai nelayan'),
            (8, 4, 'Kamar bilas air tawar'),
            (8, 6, 'Pasar ikan segar tangkapan perahu nelayan'),
            (8, 7, 'Sewa perahu layar tradisional'),
            (8, 8, 'Lahan parkir sepeda motor'),
            (9, 1, 'Bangku santai bibir tebing karang'),
            (9, 2, 'Gardu pandang panorama matahari terbit/terbenam'),
            (9, 6, 'Dekat dengan warung rujak petis Jumiang'),
            (9, 8, 'Parkir motor bukit Jumiang'),
            (10, 1, 'Tikar dan payung pantai teluk pasir putih'),
            (10, 4, 'Kamar mandi bilas air tawar'),
            (10, 6, 'Warung es kelapa muda dan jajanan'),
            (10, 7, 'Pangkalan perahu motor wisata pesisir'),
            (10, 9, 'Penyewaan banana boat dan ban pelampung renang');");

        // Seed Foto Wisata
        $pdo->exec("INSERT INTO foto_wisata (id_foto, id_wisata, nama_file, keterangan) VALUES
            (1, 1, 'assets/img/pantai_jumiang_hero.jpg', 'Panorama Tebing Karang Jumiang Atas Menghadap Selat Madura'),
            (2, 1, 'https://images.unsplash.com/photo-1519046904884-53103b34b206?auto=format&fit=crop&w=1200&q=80', 'Deburan Ombak Menghempas Batuan Karang Jumiang'),
            (3, 2, 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1200&q=80', 'Keindahan Pantai Talang Siring Larangan Pamekasan'),
            (4, 2, 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1200&q=80', 'Rimbunnya Hutan Mangrove dan Bebatuan Karang Talang Siring'),
            (5, 3, 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1200&q=80', 'Gugusan Batu Karang Eksotis Pantai Batu Kerbuy Pantura'),
            (6, 3, 'https://images.unsplash.com/photo-1468413253725-0d5181091126?auto=format&fit=crop&w=1200&q=80', 'Hamparan Pantai dan Ombak Jernih Laut Jawa'),
            (7, 4, 'https://images.unsplash.com/photo-1473496169904-658ba7c44d8a?auto=format&fit=crop&w=1200&q=80', 'Deretan Ribuan Pohon Cemara Udang Pantai The Legend Padelegan'),
            (8, 4, 'https://images.unsplash.com/photo-1509233725247-49e657c54213?auto=format&fit=crop&w=1200&q=80', 'Hamparan Pasir Putih Bersih Pesisir Pademawu'),
            (9, 5, 'https://images.unsplash.com/photo-1448375240586-882707db888b?auto=format&fit=crop&w=1200&q=80', 'Jembatan Titian Kayu Melintasi Hutan Mangrove Lembung'),
            (10, 5, 'https://images.unsplash.com/photo-1518495973542-4542c06a5843?auto=format&fit=crop&w=1200&q=80', 'Keasrian Konservasi Bakau dan Sentra Budidaya Kepiting Galis'),
            (11, 6, 'https://images.unsplash.com/photo-1513553404607-988bf2703777?auto=format&fit=crop&w=1200&q=80', 'Dermaga Branta Pesisir dan Kapal Nelayan Madura'),
            (12, 6, 'https://images.unsplash.com/photo-1559827291-72ee739d0d9a?auto=format&fit=crop&w=1200&q=80', 'Sunset Spektakuler di Pelabuhan Branta Pamekasan'),
            (13, 7, 'https://images.unsplash.com/photo-1518495973542-4542c06a5843?auto=format&fit=crop&w=1200&q=80', 'Hamparan Kristal Putih Tambak Garam Eduwisata Desa Bunder'),
            (14, 8, 'https://images.unsplash.com/photo-1510414842594-a61c69b5ae57?auto=format&fit=crop&w=1200&q=80', 'Perahu Layar Tradisional Nelayan Madura di Pantai Padelegan'),
            (15, 9, 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1200&q=80', 'Ayunan Kayu Instagramable di Bibir Tebing Karang Jumiang'),
            (16, 10, 'https://images.unsplash.com/photo-1502680390469-be75c86b636f?auto=format&fit=crop&w=1200&q=80', 'Keseruan Wahana Banana Boat di Perairan Teluk Pasir Putih');");
    }

    private static function migrateSQLiteDatabase(PDO $pdo): void {
        try {
            // 1. Periksa apakah kolom 'wilayah' sudah ada pada tabel wisata
            $hasWilayah = false;
            $cols = $pdo->query("PRAGMA table_info(wisata)")->fetchAll(PDO::FETCH_ASSOC);
            foreach ($cols as $col) {
                if (strtolower($col['name']) === 'wilayah') {
                    $hasWilayah = true;
                    break;
                }
            }

            if (!$hasWilayah) {
                $pdo->exec("ALTER TABLE wisata ADD COLUMN wilayah TEXT DEFAULT 'Pesisir Selatan'");
            }

            // 2. Sinkronkan zonasi 10 spot riil di Kabupaten Pamekasan
            $pdo->exec("
                UPDATE wisata SET wilayah = 'Pesisir Timur' WHERE id_wisata IN (2, 5);
                UPDATE wisata SET wilayah = 'Pantura' WHERE id_wisata = 3;
                UPDATE wisata SET wilayah = 'Pesisir Selatan' WHERE id_wisata NOT IN (2, 3, 5);
            ");

            // 3. Perbaiki URL foto edukasi garam jika masih lama
            $pdo->exec("
                UPDATE foto_wisata 
                SET nama_file = 'https://images.unsplash.com/photo-1518495973542-4542c06a5843?auto=format&fit=crop&w=1200&q=80' 
                WHERE id_foto = 13 OR id_wisata = 7;
            ");
        } catch (Throwable $e) {
            // Fail safe, jangan hentikan aplikasi jika sudah termigrasi
        }
    }
}

// Global Helper Functions
function getDB(): PDO {
    return Database::getConnection();
}

function getDBDriver(): string {
    return Database::getDriver();
}

function getDBStatus(): string {
    return Database::getStatusMessage();
}

function sanitize(string $input): string {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function formatRupiah(float|int $amount): string {
    if ($amount <= 0) return 'Gratis / Bebas';
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

function jsonResponse(array $data, int $statusCode = 200): void {
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function checkAdminAuth(): void {
    if (empty($_SESSION['user_id'])) {
        $isApi = str_contains($_SERVER['SCRIPT_NAME'] ?? '', '/api/');
        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
        if ($isApi || $isAjax) {
            jsonResponse(['status' => false, 'message' => 'Akses ditolak. Sesi login admin diperlukan.'], 401);
        }
        header('Location: /admin/login.php');
        exit;
    }
}
