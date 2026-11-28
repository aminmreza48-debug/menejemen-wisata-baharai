<?php
/**
 * Seeder Wisata Bahari di Kabupaten Pamekasan, Madura
 * Merombak seluruh data menjadi komprehensif mencakup destinasi pesisir di Kabupaten Pamekasan.
 */
require_once __DIR__ . '/../config/db.php';
$db = getDB();

echo "Mereset dan mengisi data WebGIS Wisata Bahari Kabupaten Pamekasan..." . PHP_EOL;

// 1. Matikan pengecekan Foreign Key untuk migrasi bersih
if (getDBDriver() === 'sqlite') {
    $db->exec("PRAGMA foreign_keys = OFF;");
} else {
    $db->exec("SET FOREIGN_KEY_CHECKS = 0;");
}

$db->exec("DELETE FROM foto_wisata;");
$db->exec("DELETE FROM wisata_fasilitas;");
$db->exec("DELETE FROM wisata;");
$db->exec("DELETE FROM fasilitas;");
$db->exec("DELETE FROM kategori_wisata;");

// Reset Auto Increment pada SQLite / MySQL
if (getDBDriver() === 'sqlite') {
    $db->exec("DELETE FROM sqlite_sequence WHERE name IN ('wisata', 'kategori_wisata', 'fasilitas', 'foto_wisata');");
} else {
    $db->exec("ALTER TABLE wisata AUTO_INCREMENT = 1;");
    $db->exec("ALTER TABLE kategori_wisata AUTO_INCREMENT = 1;");
    $db->exec("ALTER TABLE fasilitas AUTO_INCREMENT = 1;");
    $db->exec("ALTER TABLE foto_wisata AUTO_INCREMENT = 1;");
}

// 2. Kategori Wisata Bahari Kabupaten Pamekasan
$kategoriList = [
    [1, 'Pantai Pasir & Pesisir Landai', 'Area pesisir pantai berpasir landai, ombak tenang, dan deretan pohon cemara untuk rekreasi keluarga.'],
    [2, 'Tebing Karang & Panorama Laut', 'Kawasan tebing batu karang tinggi menghadap Selat Madura dengan spot sunset/sunrise dan gardu pandang.'],
    [3, 'Pantai Karang Unik Pantura', 'Kawasan pesisir utara Pamekasan dengan gugusan batuan karang alami eksotis di tepi Laut Jawa.'],
    [4, 'Ekowisata Mangrove & Konservasi', 'Hutan bakau pesisir dengan jembatan titian kayu, menara pantau burung, dan budidaya kepiting/kerapu.'],
    [5, 'Dermaga & Pangkalan Nelayan', 'Pelabuhan perikanan tradisional, dermaga pesisir, perahu jukung Madura, dan sentra kuliner ikan bakar.'],
    [6, 'Eduwisata Bahari & Tambak Garam', 'Sentra edukasi pembuatan garam rakyat pesisir Madura dengan teknologi prisma geomembran dan kristalisasi.']
];

$stmtKat = $db->prepare("INSERT INTO kategori_wisata (id_kategori, nama_kategori, deskripsi) VALUES (?, ?, ?)");
foreach ($kategoriList as $k) {
    $stmtKat->execute($k);
}
echo "✓ " . count($kategoriList) . " Kategori Wisata Bahari Pamekasan tersimpan." . PHP_EOL;

// 3. Master Fasilitas
$fasilitasList = [
    [1, 'Gazebo & Saung Santai Tepi Laut', 'Deretan saung kayu/bambu di tepi pantai untuk berteduh menikmati hembusan angin laut.'],
    [2, 'Gardu Pandang Sunset & Sunrise', 'Balkon elevasi tinggi untuk menikmati panorama cakrawala laut lepas 360 derajat.'],
    [3, 'Jembatan Titian Kayu / Trek Mangrove', 'Jalur titian jembatan kayu di atas air payau melintasi rimbunnya hutan mangrove pesisir.'],
    [4, 'Kamar Mandi & Bilas Air Tawar', 'Fasilitas kamar mandi bilas air tawar bersih dan toilet umum setelah bermain di pantai.'],
    [5, 'Mushola Wisata Pesisir', 'Tempat ibadah bersih dan nyaman bagi pengunjung muslim di kawasan wisata.'],
    [6, 'Sentra Kuliner Ikan Bakar & Rujak Petis', 'Warung kuliner khas pesisir Madura: seafood segar, ikan bakar, rujak petis, & es kelapa muda.'],
    [7, 'Sewa Perahu Tradisional Nelayan', 'Perahu jukung bermesin khas Madura untuk berkeliling tanjung tebing dan pesisir laut.'],
    [8, 'Area Parkir Luas & Aman', 'Lahan parkir kendaraan roda dua dan roda empat dengan pengawasan petugas pengelola.'],
    [9, 'Wahana Rekreasi Air & Banana Boat', 'Wahana permainan air banana boat, persewaan ban karet pelampung renang, dan kano.'],
    [10, 'Pusat Informasi & Pos Retribusi Resmi', 'Pos tiket resmi Disporapar/Pokdarwis setempat dan informasi panduan wisata bahari.']
];

$stmtFas = $db->prepare("INSERT INTO fasilitas (id_fasilitas, nama_fasilitas, deskripsi) VALUES (?, ?, ?)");
foreach ($fasilitasList as $f) {
    $stmtFas->execute($f);
}
echo "✓ " . count($fasilitasList) . " Master Fasilitas tersimpan." . PHP_EOL;

// 4. Data 10 Objek Wisata Bahari Riil di Kabupaten Pamekasan
$wisataList = [
    [
        1, 2, 'Pantai Jumiang (Tebing Karang & Pasir Putih)',
        'Destinasi bahari ikonik Pamekasan yang memadukan tebing batu karang terjal dengan panorama lepas Selat Madura (Jumiang Atas) dan pesisir pantai landai berpasir putih untuk berenang dan wahana air (Jumiang Bawah). Terkenal dengan spot sunrise dan sunset terbaik di Madura.',
        'Dusun Jumiang, Desa Tanjung, Kecamatan Pademawu, Kabupaten Pamekasan, Madura',
        'Pesisir Selatan',
        -7.2335225, 113.5492742, 5000.00, '06:00 - 18:00 WIB', 'aktif', 1
    ],
    [
        2, 4, 'Pantai Talang Siring (Karang & Mangrove)',
        'Destinasi wisata bahari di jalur utama lintas selatan-timur Madura yang menyuguhkan pemandangan batu karang eksotis, gazebo santai tepi laut, serta rimbunnya kawasan hutan mangrove di sisi selatan dengan perahu nelayan tradisional.',
        'Jalan Raya Pamekasan - Sumenep, Desa Montok, Kecamatan Larangan, Kabupaten Pamekasan, Madura',
        'Pesisir Timur',
        -7.1384095, 113.5894057, 5000.00, '06:30 - 17:30 WIB', 'aktif', 1
    ],
    [
        3, 3, 'Pantai Batu Kerbuy (Pantura Pamekasan)',
        'Wisata bahari pesisir pantai utara (Pantura) Pamekasan yang terkenal dengan hamparan gugusan batu karang alami seluas 5 hektar yang menyerupai bentuk kerbau, deburan ombak khas Laut Jawa, dan air laut jernih yang asri.',
        'Pesisir Laut Jawa, Desa Batu Kerbuy, Kecamatan Pasean, Kabupaten Pamekasan, Madura',
        'Pantura',
        -6.9005700, 113.5995100, 5000.00, '06:00 - 18:00 WIB', 'aktif', 1
    ],
    [
        4, 1, 'Pantai The Legend (Pesisir Cemara Padelegan)',
        'Pantai pesisir selatan Pamekasan yang asri dengan ribuan pepohonan cemara udang rindang, hamparan pasir putih bersih yang landai, spot swafoto tepi pantai, serta sejuk untuk rekreasi piknik keluarga dan berkemah.',
        'Dusun Laok Tambak, Desa Padelegan, Kecamatan Pademawu, Kabupaten Pamekasan, Madura',
        'Pesisir Selatan',
        -7.2389322, 113.5307488, 5000.00, '06:00 - 17:30 WIB', 'aktif', 1
    ],
    [
        5, 4, 'Ekowisata Hutan Mangrove Lembung (Kampoeng Kerapu)',
        'Kawasan konservasi pesisir dan ekowisata hutan bakau terluas di Pamekasan yang dilengkapi jembatan kayu titian sepanjang ratusan meter di atas perairan pasang surut, menara pantau burung, dan sentra budidaya kepiting bakau serta ikan kerapu.',
        'Pesisir Lembung, Desa Lembung, Kecamatan Galis, Kabupaten Pamekasan, Madura',
        'Pesisir Timur',
        -7.1650476, 113.5737476, 3000.00, '07:00 - 17:00 WIB', 'aktif', 1
    ],
    [
        6, 5, 'Pantai & Dermaga Wisata Branta Pesisir',
        'Kawasan pesisir dan pelabuhan nelayan terbesar di barat daya Pamekasan dengan dermaga panjang menjorok ke Selat Madura, pusat sandar ratusan perahu jukung nelayan Madura berwarna-warni, serta sentra kuliner ikan bakar pesisir lezat.',
        'Desa Branta Pesisir, Kecamatan Tlanakan, Kabupaten Pamekasan, Madura',
        'Pesisir Selatan',
        -7.2172680, 113.4378290, 2000.00, '05:30 - 21:00 WIB', 'aktif', 1
    ],
    [
        7, 6, 'Eduwisata Garam Desa Bunder',
        'Kawasan eduwisata bahari terpadu sentra garam rakyat Pamekasan yang menyajikan pemandangan kristalisasi garam putih, teknologi rumah garam prisma geomembran, jembatan pantau tambak, dan edukasi maritim kebudayaan Madura.',
        'Kawasan Tambak Garam Pesisir, Desa Bunder, Kecamatan Pademawu, Kabupaten Pamekasan, Madura',
        'Pesisir Selatan',
        -7.2052000, 113.5186000, 5000.00, '07:00 - 17:00 WIB', 'aktif', 1
    ],
    [
        8, 1, 'Pantai Padelegan (Sentra Budaya Bahari & Ikan Segar)',
        'Pantai pesisir alami dengan pemandangan perahu layar tradisional nelayan Madura, pasar ikan segar hasil tangkapan laut langsung, suasana pantai tenang, dan pemandangan sunrise spektakuler menghadap Selat Madura.',
        'Pesisir Selatan Padelegan, Desa Padelegan, Kecamatan Pademawu, Kabupaten Pamekasan, Madura',
        'Pesisir Selatan',
        -7.2285000, 113.5412000, 3000.00, '05:00 - 18:00 WIB', 'aktif', 1
    ],
    [
        9, 2, 'Spot Ayunan Tebing & Gardu Pandang Jumiang Atas',
        'Titik ketinggian tebing karang Pantai Jumiang dengan instalasi ayunan swafoto gantung di atas laut lepas, gardu pandang panorama siluet Selat Madura, dan spot favorit muda-mudi menikmati matahari terbenam (sunset).',
        'Bibir Tebing Karang Jumiang, Desa Tanjung, Kecamatan Pademawu, Kabupaten Pamekasan, Madura',
        'Pesisir Selatan',
        -7.2348000, 113.5496000, 0.00, '05:00 - 18:00 WIB', 'aktif', 1
    ],
    [
        10, 1, 'Zona Rekreasi Air & Pangkalan Banana Boat Jumiang Bawah',
        'Titik rekreasi watersport pesisir pantai pasir putih Jumiang dengan wahana banana boat melintasi teluk karang, penyewaan ban renang pelampung, serta perahu motor wisata pesisir keliling gugusan karang tanjung.',
        'Teluk Pasir Putih Jumiang Bawah, Desa Tanjung, Kecamatan Pademawu, Kabupaten Pamekasan, Madura',
        'Pesisir Selatan',
        -7.2323000, 113.5505000, 30000.00, '07:00 - 17:00 WIB', 'aktif', 1
    ]
];

$stmtWis = $db->prepare("INSERT INTO wisata (id_wisata, id_kategori, nama_wisata, deskripsi, alamat, wilayah, latitude, longitude, harga_tiket, jam_operasional, status, id_user) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
foreach ($wisataList as $w) {
    $stmtWis->execute($w);
}
echo "✓ " . count($wisataList) . " Objek Wisata Bahari Pamekasan tersimpan." . PHP_EOL;

// 5. Relasi Wisata Fasilitas
$relasiFasilitas = [
    // 1. Pantai Jumiang
    [1, 1, 'Gazebo bambu santai di tepi tebing karang'],
    [1, 2, 'Gardu pandang alami menghadap deburan ombak Selat Madura'],
    [1, 4, 'Kamar mandi bilas air tawar bersih'],
    [1, 5, 'Mushola wisata di area tengah'],
    [1, 6, 'Sentra warung rujak petis Madura dan es kelapa muda'],
    [1, 7, 'Sewa perahu tradisional keliling tanjung karang'],
    [1, 8, 'Area parkir kendaraan roda 2 dan 4'],
    [1, 9, 'Wahana banana boat dan sewa ban pelampung renang'],
    [1, 10, 'Pos tiket masuk resmi Pokdarwis Desa Tanjung'],

    // 2. Pantai Talang Siring
    [2, 1, 'Gazebo payung dan saung kayu tepi pantai'],
    [2, 3, 'Trek jembatan titian di kawasan mangrove'],
    [2, 4, 'Toilet dan kamar mandi umum'],
    [2, 5, 'Mushola pesisir'],
    [2, 6, 'Deretan warung kopi dan kuliner seafood'],
    [2, 8, 'Parkir motor dan mobil di pinggir jalan raya'],
    [2, 10, 'Loket informasi dan tiket masuk'],

    // 3. Pantai Batu Kerbuy (Pantura)
    [3, 1, 'Gazebo santai di bawah rindang pepohonan pesisir'],
    [3, 2, 'Spot bebatuan karang tinggi untuk panorama laut Jawa'],
    [3, 4, 'Kamar bilas air tawar sederhana'],
    [3, 6, 'Warung es kelapa muda dan ikan bakar khas pantura'],
    [3, 8, 'Area parkir pesisir'],
    [3, 10, 'Pos retribusi tiket kawasan'],

    // 4. Pantai The Legend Padelegan
    [4, 1, 'Saung kayu dan deretan bangku santai di bawah cemara'],
    [4, 4, 'Toilet dan kamar bilas air tawar bersih'],
    [4, 5, 'Mushola tepi pantai'],
    [4, 6, 'Warung jajanan pesisir dan kelapa muda'],
    [4, 8, 'Lahan parkir luas untuk bus dan mobil pribadi'],
    [4, 10, 'Pos tiket dan pusat informasi'],

    // 5. Ekowisata Mangrove Lembung
    [5, 1, 'Gazebo istirahat di tengah rimbunnya pohon bakau'],
    [5, 3, 'Jembatan titian kayu sepanjang 400 meter'],
    [5, 4, 'Toilet umum'],
    [5, 5, 'Mushola wisata ekologi'],
    [5, 8, 'Area parkir pengunjung'],
    [5, 10, 'Pusat edukasi pembibitan mangrove dan kepiting'],

    // 6. Pantai & Dermaga Branta Pesisir
    [6, 1, 'Gazebo santai di tepi dermaga laut'],
    [6, 4, 'Kamar mandi dan toilet umum nelayan'],
    [6, 5, 'Masjid dan mushola pesisir'],
    [6, 6, 'Sentra kuliner ikan bakar segar dan seafood khas Madura'],
    [6, 7, 'Sewa perahu nelayan jukung bermesin'],
    [6, 8, 'Area parkir dermaga pelabuhan'],
    [6, 10, 'Pos jaga pelabuhan dan retribusi'],

    // 7. Eduwisata Garam Desa Bunder
    [7, 1, 'Gazebo pengamatan tambak garam'],
    [7, 4, 'Toilet umum bersih'],
    [7, 5, 'Mushola'],
    [7, 8, 'Area parkir kendaraan roda 2 dan roda 4'],
    [7, 10, 'Pusat edukasi pembuatan garam prisma Madura'],

    // 8. Pantai Padelegan
    [8, 1, 'Gazebo tepi pantai nelayan'],
    [8, 4, 'Kamar bilas air tawar'],
    [8, 6, 'Pasar ikan segar tangkapan perahu nelayan'],
    [8, 7, 'Sewa perahu layar tradisional'],
    [8, 8, 'Lahan parkir sepeda motor'],

    // 9. Spot Ayunan Tebing Jumiang Atas
    [9, 1, 'Bangku santai bibir tebing karang'],
    [9, 2, 'Gardu pandang panorama matahari terbit/terbenam'],
    [9, 6, 'Dekat dengan warung rujak petis Jumiang'],
    [9, 8, 'Parkir motor bukit Jumiang'],

    // 10. Zona Rekreasi Air Jumiang Bawah
    [10, 1, 'Tikar dan payung pantai teluk pasir putih'],
    [10, 4, 'Kamar mandi bilas air tawar'],
    [10, 6, 'Warung es kelapa muda dan jajanan'],
    [10, 7, 'Pangkalan perahu motor wisata pesisir'],
    [10, 9, 'Penyewaan banana boat dan ban pelampung renang']
];

$stmtWf = $db->prepare("INSERT INTO wisata_fasilitas (id_wisata, id_fasilitas, keterangan) VALUES (?, ?, ?)");
foreach ($relasiFasilitas as $rf) {
    $stmtWf->execute($rf);
}
echo "✓ " . count($relasiFasilitas) . " Relasi Fasilitas Wisata tersimpan." . PHP_EOL;

// 6. Galeri Foto Wisata Bahari Pamekasan
$fotoList = [
    // Pantai Jumiang
    [1, 1, 'assets/img/pantai_jumiang_hero.jpg', 'Panorama Tebing Karang Jumiang Atas Menghadap Selat Madura'],
    [2, 1, 'https://images.unsplash.com/photo-1519046904884-53103b34b206?auto=format&fit=crop&w=1200&q=80', 'Deburan Ombak Menghempas Batuan Karang Jumiang'],
    
    // Pantai Talang Siring
    [3, 2, 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1200&q=80', 'Keindahan Pantai Talang Siring Larangan Pamekasan'],
    [4, 2, 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1200&q=80', 'Rimbunnya Hutan Mangrove dan Bebatuan Karang Talang Siring'],

    // Pantai Batu Kerbuy
    [5, 3, 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1200&q=80', 'Gugusan Batu Karang Eksotis Pantai Batu Kerbuy Pantura'],
    [6, 3, 'https://images.unsplash.com/photo-1468413253725-0d5181091126?auto=format&fit=crop&w=1200&q=80', 'Hamparan Pantai dan Ombak Jernih Laut Jawa'],

    // Pantai The Legend
    [7, 4, 'https://images.unsplash.com/photo-1473496169904-658ba7c44d8a?auto=format&fit=crop&w=1200&q=80', 'Deretan Ribuan Pohon Cemara Udang Pantai The Legend Padelegan'],
    [8, 4, 'https://images.unsplash.com/photo-1509233725247-49e657c54213?auto=format&fit=crop&w=1200&q=80', 'Hamparan Pasir Putih Bersih Pesisir Pademawu'],

    // Mangrove Lembung
    [9, 5, 'https://images.unsplash.com/photo-1448375240586-882707db888b?auto=format&fit=crop&w=1200&q=80', 'Jembatan Titian Kayu Melintasi Hutan Mangrove Lembung'],
    [10, 5, 'https://images.unsplash.com/photo-1518495973542-4542c06a5843?auto=format&fit=crop&w=1200&q=80', 'Keasrian Konservasi Bakau dan Sentra Budidaya Kepiting Galis'],

    // Dermaga Branta
    [11, 6, 'https://images.unsplash.com/photo-1513553404607-988bf2703777?auto=format&fit=crop&w=1200&q=80', 'Dermaga Branta Pesisir dan Kapal Nelayan Madura'],
    [12, 6, 'https://images.unsplash.com/photo-1559827291-72ee739d0d9a?auto=format&fit=crop&w=1200&q=80', 'Sunset Spektakuler di Pelabuhan Branta Pamekasan'],

    // Eduwisata Garam Bunder
    [13, 7, 'https://images.unsplash.com/photo-1518495973542-4542c06a5843?auto=format&fit=crop&w=1200&q=80', 'Hamparan Kristal Putih Tambak Garam Eduwisata Desa Bunder'],

    // Pantai Padelegan
    [14, 8, 'https://images.unsplash.com/photo-1510414842594-a61c69b5ae57?auto=format&fit=crop&w=1200&q=80', 'Perahu Layar Tradisional Nelayan Madura di Pantai Padelegan'],

    // Spot Ayunan Tebing Jumiang Atas
    [15, 9, 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1200&q=80', 'Ayunan Kayu Instagramable di Bibir Tebing Karang Jumiang'],

    // Rekreasi Air Jumiang Bawah
    [16, 10, 'https://images.unsplash.com/photo-1502680390469-be75c86b636f?auto=format&fit=crop&w=1200&q=80', 'Keseruan Wahana Banana Boat di Perairan Teluk Pasir Putih']
];

$stmtFoto = $db->prepare("INSERT INTO foto_wisata (id_foto, id_wisata, nama_file, keterangan) VALUES (?, ?, ?, ?)");
foreach ($fotoList as $ft) {
    $stmtFoto->execute($ft);
}
echo "✓ " . count($fotoList) . " Foto Dokumentasi Wisata tersimpan." . PHP_EOL;

// Hidupkan kembali Foreign Key check
if (getDBDriver() === 'sqlite') {
    $db->exec("PRAGMA foreign_keys = ON;");
} else {
    $db->exec("SET FOREIGN_KEY_CHECKS = 1;");
}

echo "Migrasi & Seeder WebGIS Wisata Bahari Kabupaten Pamekasan SELESAI DENGAN SUKSES!" . PHP_EOL;
