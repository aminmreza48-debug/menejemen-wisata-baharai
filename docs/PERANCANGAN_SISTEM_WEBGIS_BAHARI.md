# DOKUMEN PERANCANGAN SISTEM INFORMASI GEOGRAFIS (SYSTEM DESIGN DOCUMENT)
## SISTEM INFORMASI GEOGRAFIS WISATA BAHARI KABUPATEN PAMEKASAN (BAHARIGIS)

> **Mata Kuliah:** Manajemen Web GIS / Manajemen Proyek Sistem Informasi (Semester 5)  
> **Program Studi:** Sistem Informasi — Fakultas Teknik, Universitas Islam Madura  
> **Dosen Pengampu / Acuan:** Aang Kisnu Darmawan, S.T., M.M. (RPS OBE 2026)  
> **Studi Kasus:** Seluruh Kawasan Wisata Bahari & Pesisir Kabupaten Pamekasan, Madura (Pesisir Selatan, Timur, dan Pantura)  
> **Versi Dokumen:** 3.0 (Rombak Komprehensif Wisata Bahari Kabupaten Pamekasan & Fitur Pemetaan Per-Titik Lokasi)

---

## DAFTAR ISI
1. [BAB I: PENDAHULUAN & PROFIL SISTEM](#bab-i-pendahuluan--profil-sistem)
   - 1.1 Latar Belakang Masalah
   - 1.2 Identitas & Karakteristik Wilayah Studi Kasus (Kabupaten Pamekasan)
   - 1.3 Tujuan & Manfaat Perancangan
   - 1.4 Ruang Lingkup Sistem & Pemetaan Per-Titik
   - 1.5 Target Pengguna (Stakeholders)
2. [BAB II: ANALISIS KEBUTUHAN SISTEM (REQUIREMENTS SPECIFICATION)](#bab-ii-analisis-kebutuhan-sistem)
   - 2.1 Kebutuhan Fungsional (KF-01 s/d KF-10)
   - 2.2 Kebutuhan Non-Fungsional (KNF)
   - 2.3 Aturan Bisnis Sistem (Business Rules BR-01 s/d BR-15)
3. [BAB III: PERANCANGAN ARSITEKTUR SISTEM (SYSTEM ARCHITECTURE)](#bab-iii-perancangan-arsitektur-sistem)
   - 3.1 Arsitektur Perangkat Lunak 3-Tier
   - 3.2 Desain Model Dual-Deployment (Hybrid Static & Dynamic)
   - 3.3 Diagram Arsitektur Sistem (Mermaid Architecture Diagram)
4. [BAB IV: PERANCANGAN ALIRAN DATA (DATA FLOW DESIGN)](#bab-iv-perancangan-aliran-data)
   - 4.1 Diagram Konteks (DFD Level 0)
   - 4.2 Data Flow Diagram (DFD) Level 1
   - 4.3 Kamus Data Sistem (Data Dictionary)
5. [BAB V: PERANCANGAN BASIS DATA & ERD (DATABASE DESIGN)](#bab-v-perancangan-basis-data--erd)
   - 5.1 Entity Relationship Diagram (ERD Konseptual & Fisik)
   - 5.2 Analisis Normalisasi Basis Data (1NF, 2NF, 3NF)
   - 5.3 Spesifikasi & Struktur Tabel Relasional
   - 5.4 Integritas Referensial & Kebijakan Cascade
6. [BAB VI: PERANCANGAN INTERAKSI & PERILAKU SISTEM (BEHAVIORAL DESIGN)](#bab-vi-perancangan-interaksi--perilaku-sistem)
   - 6.1 Sequence Diagram: Eksplorasi Spasial & Navigasi Per-Titik
   - 6.2 Sequence Diagram: Manajemen Wisata & Coordinate Picker Admin
   - 6.3 State Transition Diagram: Siklus Hidup Status Data Wisata
7. [BAB VII: PERANCANGAN ANTARMUKA PENGGUNA (UI/UX DESIGN)](#bab-vii-perancangan-antarmuka-pengguna)
   - 7.1 Filosofi Desain Maritim (Oceanic Modern Theme)
   - 7.2 Struktur Tata Letak Portal Publik & Bilah Navigasi Per-Titik
   - 7.3 Struktur Tata Letak Dashboard Administrator
   - 7.4 Komponen Peta Interaktif & Coordinate Picker
8. [BAB VIII: PERANCANGAN KEAMANAN & PENGUJIAN SISTEM (SECURITY & QA)](#bab-viii-perancangan-keamanan--pengujian-sistem)
   - 8.1 Mitigasi OWASP Top 10
   - 8.2 Matriks Verifikasi V-Model & Rencana Pengujian 16 Pekan
9. [BAB IX: KESIMPULAN & REKOMENDASI PENGEMBANGAN](#bab-ix-kesimpulan--rekomendasi-pengembangan)

---

## BAB I: PENDAHULUAN & PROFIL SISTEM

### 1.1 Latar Belakang Masalah
Kabupaten Pamekasan yang terletak di bagian tengah Pulau Madura, Jawa Timur, dianugerahi bentang garis pantai bahari yang sangat kaya dan membentang pada tiga sisi geografis utama:
1. **Pesisir Selatan (Menghadap Selat Madura):** Meliputi Kecamatan Pademawu dan Kecamatan Tlanakan. Memiliki destinasi unggulan tebing batu karang Pantai Jumiang, pesisir berpasir putih cemara Pantai The Legend Padelegan, perkampungan nelayan Pantai Padelegan, Pelabuhan & Wisata Dermaga Branta Pesisir, serta sentra Eduwisata Garam Rakyat Desa Bunder.
2. **Pesisir Timur (Jalur Lintas Madura):** Meliputi Kecamatan Larangan dan Kecamatan Galis. Memiliki pesisir batu karang dan gazebo Pantai Talang Siring (Desa Montok) serta bentangan konservasi hutan bakau terluas di Ekowisata Mangrove Lembung (Desa Lembung, Kampoeng Kerapu).
3. **Pesisir Utara / Pantura (Menghadap Laut Jawa):** Meliputi Kecamatan Pasean. Memiliki keunikan gugusan batuan karang alami seluas 5 hektar yang menyerupai bentuk kerbau di Pantai Batu Kerbuy dengan karakteristik ombak tenang dan air laut biru jernih.

Sebelum sistem ini dibangun, potensi wisata bahari di Kabupaten Pamekasan belum terpetakan secara terpadu dalam satu platform geospasial:
- Calon wisatawan dari luar Madura kesulitan mencari letak koordinat akurat, rute jalan, dan tarif retribusi resmi antar destinasi bahari di Pamekasan.
- Informasi per-titik lokasi wisata seringkali bercampur aduk, tanpa visualisasi citra satelit dan tanpa pengelompokan zona pesisir (Selatan, Timur, Pantura).
- Pengelola pariwisata daerah (Disporapar Pamekasan dan Pokdarwis) membutuhkan sistem informasi manajemen geografis yang modern, responsif, dan mudah diperbarui secara mandiri.

Oleh karena itu, dibangunlah **WebGIS Wisata Bahari Kabupaten Pamekasan (BahariGIS)** dengan fitur pemetaan interaktif per-titik lokasi destinasi secara menyeluruh.

### 1.2 Identitas & Karakteristik Wilayah Studi Kasus
- **Nama Wilayah:** Wilayah Pesisir Kabupaten Pamekasan
- **Cakupan Administratif:** Kecamatan Pademawu, Larangan, Pasean, Galis, dan Tlanakan, Kabupaten Pamekasan, Jawa Timur.
- **Titik Koordinat Pusat Wilayah:** Lintang `-7.1550000`, Bujur `113.5200000` (Datum WGS84).
- **Entitas Pengelola:** Dinas Pemuda, Olahraga, dan Pariwisata (Disporapar) Kabupaten Pamekasan bekerja sama dengan Kelompok Sadar Wisata (Pokdarwis) pesisir setempat.

### 1.3 Tujuan & Manfaat Perancangan
1. **Tujuan Akademik:** Memenuhi standar luaran Outcome-Based Education (OBE) pada mata kuliah Manajemen Web GIS dan Manajemen Proyek Sistem Informasi.
2. **Tujuan Teknis:** Membangun platform WebGIS berbasis Leaflet.js yang ringan, tanpa dependensi berbayar, dengan performa tinggi dan fitur navigasi spasial per-titik lokasi.
3. **Manfaat bagi Wisatawan:** Mengeksplorasi peta persebaran titik wisata bahari di Pamekasan, menggunakan fitur *Fly-To smooth zoom* per-titik, menghitung jarak titik terdekat dari lokasi pengunjung, dan memperoleh panduan navigasi Google Maps.
4. **Manfaat bagi Pengelola/Admin:** Mengelola master data wisata dengan *interactive map coordinate picker*, mengatur 6 kategori bahari, mengelola 10 sarana fasilitas, serta mempublikasikan pembaruan informasi secara real-time.

### 1.4 Ruang Lingkup Sistem & Fitur Pemetaan Per-Titik
- **Delimitasi Spasial:** Seluruh kawasan pesisir Kabupaten Pamekasan (Pesisir Selatan, Timur, dan Pantura) dengan poligon delimitasi zona bahari.
- **Fitur Pemetaan Per-Titik Wisata:**
  1. *Per-Point Navigator Bar:* Dropdown seleksi cepat 10 titik destinasi dengan animasi *smooth flyTo* (`zoom 16`) dan auto-open pop-up interaktif.
  2. *Color-Coded Custom Oceanic Pin:* Penanda peta dengan warna dan ikon berbeda berdasarkan 6 kategori wisata bahari.
  3. *Zone Quick Filters:* Tombol penyaring zona wilayah (Semua Wilayah, Pesisir Selatan, Pesisir Timur, Pantura Pasean).
  4. *Nearest Spot Calculator:* Kalkulasi jarak otomatis berbasis rumus Haversine dari koordinat GPS wisatawan ke titik wisata bahari terdekat.
  5. *Dual Layering Basemap:* Layer Citra Satelit Hybrid Google Maps dan Peta Jalan OpenStreetMap.
  6. *Rich Popup Card:* Menampilkan foto resolusi tinggi, jam buka, tarif tiket masuk, koordinat presisi 7 desimal, tombol salin koordinat, detail titik, dan rute Google Maps.

### 1.5 Target Pengguna (Stakeholders)
| Peran (Role) | Hak Akses | Kebutuhan Utama |
| :--- | :--- | :--- |
| **Wisatawan Publik** | Read-Only (Publik) | Melihat peta spasial, memfilter zona kategori, mencari spot, melihat galeri foto & fasilitas, serta membuka navigasi arah. |
| **Admin Pokdarwis** | Read-Write (Privat) | Login aman, mengelola data wisata (CRUD) via *map picker*, mengelola master kategori dan master fasilitas, serta mengekspor data ke cloud. |
| **Dosen / Penguji** | Audit & Evaluasi | Memeriksa kepatuhan silabus OBE, dokumentasi perancangan, integritas skema basis data, dan pipeline CI/CD. |

---

## BAB II: ANALISIS KEBUTUHAN SISTEM

### 2.1 Kebutuhan Fungsional (Functional Requirements)
Kebutuhan fungsional sistem diklasifikasikan ke dalam 10 kode kebutuhan (KF-01 s/d KF-10):

| Kode | Kebutuhan Fungsional | Masukan (Input) | Proses Sistem | Luaran (Output) |
| :---: | :--- | :--- | :--- | :--- |
| **KF-01** | Visualisasi Peta Spasial Interaktif | Koordinat GPS, tile server OpenStreetMap & Citra Satelit Esri/Google. | Leaflet.js merender layer peta, custom oceanic marker, popup, dan pengelompokan titik. | Tampilan peta digital interaktif di portal publik dan dashboard. |
| **KF-02** | Pencarian Objek Wisata Realtime | Kata kunci teks pada bilah pencarian (*search bar*). | Algoritma filter substring client-side & query LIKE SQL `%keyword%`. | Pembaruan instan pada marker peta dan kartu katalog wisata. |
| **KF-03** | Filterisasi Berdasarkan Kategori Zona | Klik tombol pill kategori atau pilihan dropdown. | Query filter atribut `id_kategori` pada database / dataset JSON. | Filterisasi tampilan spot wisata sesuai zona yang dipilih. |
| **KF-04** | Penyajian Detail Komprehensif | ID unik objek wisata (`id_wisata`). | Pengambilan relasi data master, galeri foto carousel, dan badge fasilitas. | Modal pop-up detail kaya informasi & halaman detail responsif. |
| **KF-05** | Informasi Koordinat Presisi | Seleksi marker atau baris data wisata. | Pengecekan atribut `latitude` dan `longitude` presisi 7 desimal. | Aksi *fly-to zoom* halus di peta dan tampilan nilai desimal koordinat. |
| **KF-06** | Navigasi Petunjuk Arah Eksternal | Koordinat tujuan spot wisata. | Penyusunan URL Google Maps Direction API: `destination=lat,lng`. | Pembukaan aplikasi Google Maps navigasi langsung dari posisi wisatawan. |
| **KF-07** | Autentikasi Pengguna Administrator | Alamat email dan kata sandi form login. | Query verifikasi pengguna & validasi hash kata sandi `password_verify()`. | Sesi aman admin (`$_SESSION['user_id']`) & pengalihan ke dashboard. |
| **KF-08** | Pengelolaan Data Wisata & Map Picker | Form data atribut wisata & interaksi klik/drag marker di peta picker. | Validasi boundary, sanitasi input, transaksi penyimpanan INSERT/UPDATE/DELETE. | Data objek wisata tersimpan akurat dengan koordinat lintang & bujur. |
| **KF-09** | Pengelolaan Master Fasilitas | Nama fasilitas, ikon, dan deskripsi sarana. | CRUD tabel `fasilitas` & sinkronisasi relasi persimpangan `wisata_fasilitas`. | Katalog fasilitas terdaftar dan terasosiasi pada spot wisata terkait. |
| **KF-10** | Pengelolaan Dokumentasi Galeri Foto | URL file gambar atau path aset lokal dan takarir (*caption*). | CRUD tabel `foto_wisata` dengan validasi keterkaitan ke `id_wisata`. | Galeri carousel foto multi-gambar pada masing-masing spot wisata. |

### 2.2 Kebutuhan Non-Fungsional (Non-Functional Requirements)
1. **Kinerja & Kecepatan Akses:** Waktu muat awal (*Initial Load Time*) halaman web publik $< 2.0$ detik pada koneksi standar 4G. Penggunaan CDN resmi untuk Bootstrap 5 dan Leaflet 1.9.4.
2. **Keamanan (Security):** Perlindungan penuh dari serangan SQL Injection melalui *PDO Prepared Statements*, pencegahan Cross-Site Scripting (XSS) melalui sanitasi entitas HTML (`htmlspecialchars`), dan enkripsi kata sandi BCRYPT (Blowfish).
3. **Responsivitas & Kompatibilitas Lintas Perangkat:** Tampilan antarmuka beradaptasi mulus (*fluid responsive*) pada resolusi desktop ($\ge 1200\text{px}$), laptop ($992\text{px} - 1199\text{px}$), tablet ($768\text{px} - 991\text{px}$), dan ponsel cerdas ($< 768\text{px}$) yang dilengkapi *mobile bottom navigation bar*.
4. **Keandalan & Integritas Basis Data:** Dukungan arsitektur *dual-mode* (MySQL XAMPP sebagai basis data utama dengan mekanisme *failover auto-setup* cerdas ke SQLite jika MySQL tidak aktif).
5. **Ketersediaan Publik (High Availability):** Kemampuan berjalan tanpa server backend aktif melalui ekspor statis Leaflet + JSON yang dideploy langsung ke **GitHub Pages**.

### 2.3 Aturan Bisnis Sistem (Business Rules BR-01 s/d BR-15)
- **BR-01:** Setiap objek wisata bahari wajib memiliki identitas primer numerik yang bersifat unik (`id_wisata`).
- **BR-02:** Atribut Nama Objek Wisata wajib diisi dengan panjang karakter antara 3 hingga 150 karakter.
- **BR-03:** Setiap objek wisata wajib terasosiasi dengan minimal 1 (satu) kategori zona bahari yang valid.
- **BR-04:** Koordinat Latitude wajib berada pada rentang batas valid $-90.0000000$ hingga $+90.0000000$, dan Longitude pada rentang $-180.0000000$ hingga $+180.0000000$.
- **BR-05:** Objek wisata dengan status publikasi `'aktif'` wajib memiliki deskripsi dan alamat lengkap.
- **BR-06:** Seluruh operasi mutasi data (CREATE, UPDATE, DELETE) pada REST API dan halaman admin hanya dapat diakses oleh sesi pengguna yang telah terotentikasi. Permintaan API tanpa sesi wajib mengembalikan respons HTTP 401 Unauthorized.
- **BR-07:** Kata sandi akun administrator tidak boleh disimpan dalam format plain-text, melainkan wajib di-hash menggunakan algoritma BCRYPT (`$2y$`).
- **BR-08:** Setiap dokumentasi gambar pada tabel `foto_wisata` wajib terhubung dengan `id_wisata` yang sah.
- **BR-09:** Keterkaitan antara objek wisata dan fasilitas dicatat pada tabel relasi `wisata_fasilitas` menggunakan kunci asing berpasangan.
- **BR-10:** Pengguna publik (wisatawan) hanya diizinkan melihat objek wisata dengan status `'aktif'`. Objek berstatus `'draft'` atau `'nonaktif'` hanya terlihat pada panel administrator.
- **BR-11:** Nilai tarif tiket masuk tidak boleh bernilai negatif ($\ge 0.00$). Nilai $0.00$ otomatis diformat sebagai `'Gratis / Bebas'`.
- **BR-12:** Penghapusan objek wisata akan menghapus foto-foto galeri dan relasi fasilitas terkait secara bertingkat (*Cascade*) untuk mencegah data yatim (*orphan records*).
- **BR-13:** Alamat email pengguna pada tabel `users` harus unik di seluruh sistem.
- **BR-14:** Penghapusan kategori yang masih digunakan oleh objek wisata wajib melalui mekanisme pengalihan (*reassign*) ke kategori pengganti guna menjaga integritas referensial.
- **BR-15:** Pranala navigasi arah eksternal wajib diarahkan ke API Google Maps resmi dengan format koordinat WGS84 desimal.

---

## BAB III: PERANCANGAN ARSITEKTUR SISTEM

### 3.1 Arsitektur Perangkat Lunak 3-Tier
Sistem dibangun mengadopsi model arsitektur 3-Tier (Tiga Lapisan):
1. **Presentation Tier (Lapisan Antarmuka):**
   - Dibangun menggunakan HTML5 semantik, CSS3 dengan tema *Oceanic Coastal* (`style.css` dan `admin.css`), Bootstrap 5.3, Bootstrap Icons 1.11, dan pustaka Leaflet.js 1.9.4.
   - Bertanggung jawab merender komponen visual peta spasial, form interaktif, kartu katalog, dan modal detail.
2. **Application / Logic Tier (Lapisan Logika Bisnis & API):**
   - Dibangun menggunakan bahasa pemrograman PHP 8.x dengan antarmuka objek data PDO (*PHP Data Objects*).
   - Menyediakan lapisan layanan RESTful API (`api/wisata.php`, `api/kategori.php`, `api/fasilitas.php`, `api/auth.php`) yang memproses validasi masukan, aturan bisnis, autentikasi sesi, serta menghasilkan keluaran standar JSON berheader HTTP.
3. **Data Tier (Lapisan Persistensi Basis Data):**
   - **Mode Dinamis (Local Server):** Engine basis data relasional MySQL (XAMPP Port 3306) dengan *smart fallback* ke SQLite 3 (`database/baharigis_db.sqlite`) berfitur WAL (*Write-Ahead Logging*) dan *busy timeout*.
   - **Mode Statis (GitHub Pages Cloud):** Kumpulan berkas data statis JSON terstruktur (`data/wisata.json`, `data/kategori.json`, `data/fasilitas.json`) yang disinkronkan secara otomatis.

### 3.2 Desain Model Dual-Deployment (Hybrid Static & Dynamic)
Salah satu keunggulan perancangan sistem ini adalah kemampuannya beroperasi dalam dua lingkungan yang berbeda tanpa mengubah kode sumber:
```
                               ┌────────────────────────────────────────────────────────┐
                               │                    PENGGUNA SISTEM                     │
                               └───────────────────────────┬────────────────────────────┘
                                                           │
                                        ┌──────────────────┴──────────────────┐
                                        ▼                                     ▼
                        ┌───────────────────────────────┐     ┌───────────────────────────────┐
                        │      LINGKUNGAN CLOUD         │     │     LINGKUNGAN SERVER LOKAL   │
                        │        (GitHub Pages)         │     │      (XAMPP / PHP Server)     │
                        └───────────────┬───────────────┘     └───────────────┬───────────────┘
                                        │                                     │
                        ┌───────────────▼───────────────┐     ┌───────────────▼───────────────┐
                        │  WebGIS Publik Statis         │     │  Portal Dinamis & Dashboard   │
                        │  (index.html, daftar-wisata)  │     │  (index.php, admin/*.php)     │
                        └───────────────┬───────────────┘     └───────────────┬───────────────┘
                                        │                                     │
                        ┌───────────────▼───────────────┐     ┌───────────────▼───────────────┐
                        │  Fallback Client-Side Cache   │     │  RESTful API Backend (PHP)    │
                        │  (data/*.json via fetch)      │     │  (api/*.php + PDO Connector)  │
                        └───────────────────────────────┘     └───────────────┬───────────────┘
                                                                              │
                                                              ┌───────────────▼───────────────┐
                                                              │  Relational Database Engine   │
                                                              │  (MySQL / SQLite WAL Mode)    │
                                                              └───────────────────────────────┘
```

### 3.3 Diagram Arsitektur Sistem (Mermaid Architecture Diagram)
```mermaid
graph TD
    subgraph ClientLayer["Presentation Tier (Client Browser)"]
        UI_User["Portal Publik Wisatawan\n(Peta Leaflet, Filter Pills, Katalog Card)"]
        UI_Admin["Dashboard Manajemen Admin\n(Sidebar, Map Picker, CRUD Modals)"]
    end

    subgraph ServiceLayer["Application Tier (Logic & REST API)"]
        Router["HTTP Request Dispatcher"]
        API_Wisata["API Wisata (api/wisata.php)"]
        API_Kat["API Kategori (api/kategori.php)"]
        API_Fas["API Fasilitas (api/fasilitas.php)"]
        API_Auth["API Autentikasi (api/auth.php)"]
        AuthGuard["Security Guard (checkAdminAuth)"]
    end

    subgraph DataLayer["Data Tier (Dual Persistence Engine)"]
        DB_Connector["PDO Database Wrapper (config/db.php)"]
        MySQL_DB[("MySQL Database Server\n(Port 3306 baharigis_db)")]
        SQLite_DB[("SQLite 3 Database File\n(baharigis_db.sqlite WAL)")]
        JSON_Cache[("Static JSON Storage\n(data/wisata.json, kategori.json)")]
    end

    UI_User --> Router
    UI_Admin --> Router
    Router --> API_Wisata
    Router --> API_Kat
    Router --> API_Fas
    Router --> API_Auth
    API_Wisata --> AuthGuard
    API_Kat --> AuthGuard
    API_Fas --> AuthGuard
    AuthGuard --> DB_Connector
    DB_Connector -->|Utama| MySQL_DB
    DB_Connector -->|Fallback Otomatis| SQLite_DB
    API_Wisata -.->|Sinkronisasi Ekspor| JSON_Cache
    UI_User -.->|Fallback GitHub Pages| JSON_Cache
```

---

## BAB IV: PERANCANGAN ALIRAN DATA (DATA FLOW DESIGN)

### 4.1 Diagram Konteks (DFD Level 0)
Diagram konteks menggambarkan batasan sistem (*system boundary*) dan aliran data antara sistem WebGIS dengan entitas luar:

```mermaid
flowchart LR
    Wisatawan(["Entitas Luar: Wisatawan"])
    Sistem(["(0.0) Sistem Informasi Geografis\nWisata Bahari Pantai Jumiang"])
    Admin(["Entitas Luar: Administrator / Pokdarwis"])

    Wisatawan -->|Kata Kunci Pencarian & Filter Kategori| Sistem
    Wisatawan -->|Permintaan Detail & Rute Koordinat| Sistem
    Sistem -->|Peta Spasial, Marker, Tile Satelit/OSM| Wisatawan
    Sistem -->|Katalog Spot, Foto Carousel, Info Tiket| Wisatawan
    Sistem -->|Tautan Navigasi Google Maps Direction| Wisatawan

    Admin -->|Kredensial Login (Email & Password)| Sistem
    Admin -->|Data Objek Wisata & Pin Koordinat Spasial| Sistem
    Admin -->|Master Data Kategori & Master Fasilitas| Sistem
    Admin -->|Instruksi Hapus & Reassign Kategori| Sistem
    Sistem -->|Sesi Login Terverifikasi & Token Sesi| Admin
    Sistem -->|Laporan KPI Ringkasan & Peta Sebaran Admin| Admin
    Sistem -->|Status Transaksi & Pesan Notifikasi Sukses/Gagal| Admin
```

### 4.2 Data Flow Diagram (DFD) Level 1
Rincian proses dekomposisi sistem diuraikan ke dalam 4 proses utama:

```mermaid
flowchart TD
    Wisatawan(["Wisatawan"])
    Admin(["Administrator"])

    P1["1.0 Proses Pencarian & Filter Spasial"]
    P2["2.0 Proses Eksplorasi Detail & Rute"]
    P3["3.0 Proses Autentikasi Pengguna"]
    P4["4.0 Proses Manajemen Wisata & Master Data"]

    D1[("D1: Data Wisata")]
    D2[("D2: Kategori Wisata")]
    D3[("D3: Fasilitas")]
    D4[("D4: Pengguna / Users")]
    D5[("D5: Foto Galeri")]
    D6[("D6: Relasi Fasilitas")]

    Wisatawan -->|Input Search & Filter ID| P1
    P1 <-->|Query Atribut & Koordinat| D1
    P1 <-->|Query Nama Zona Kategori| D2
    P1 -->|Layer Marker & Katalog Hasil| Wisatawan

    Wisatawan -->|Klik Detail Wisata ID| P2
    P2 <-->|Baca Detail Lengkap| D1
    P2 <-->|Baca Daftar Foto Terkait| D5
    P2 <-->|Baca Fasilitas Taut| D6
    P2 -->|Modal Detail & URL Navigasi| Wisatawan

    Admin -->|Kredensial Login| P3
    P3 <-->|Validasi Hash Bcrypt| D4
    P3 -->|Status Autentikasi & Hak Akses| Admin

    Admin -->|Input Form Wisata & Koordinat Picker| P4
    Admin -->|Input Master Kategori & Fasilitas| P4
    P4 -->|Simpan / Ubah / Hapus Data| D1
    P4 -->|Simpan / Ubah / Hapus Data| D2
    P4 -->|Simpan / Ubah / Hapus Data| D3
    P4 -->|Simpan Multi-Foto| D5
    P4 -->|Simpan Many-to-Many Relasi| D6
    P4 -->|Status Operasi CRUD| Admin
```

### 4.3 Kamus Data Sistem (Data Dictionary)
1. **Arus Data: Form_Wisata_Input**  
   - Format: `id_kategori + nama_wisata + deskripsi + alamat + latitude + longitude + harga_tiket + jam_operasional + status + fasilitas[] + foto[]`
   - Penjelasan: Paket data lengkap untuk pencatatan destinasi wisata baru.
2. **Arus Data: Kategori_Input**  
   - Format: `nama_kategori + deskripsi + {reassign_to}`
   - Penjelasan: Input pembuatan atau pemindahan relasi saat kategori dihapus.
3. **Arus Data: GeoJSON_Output**  
   - Format: `{ id_wisata, nama_wisata, nama_kategori, latitude, longitude, harga_tiket_format, foto_utama, google_maps_url }`
   - Penjelasan: Struktur JSON payload yang dikirim ke Leaflet.js untuk plotting penanda peta.

---

## BAB V: PERANCANGAN BASIS DATA & ERD

### 5.1 Entity Relationship Diagram (ERD)
Hubungan antar-entitas dimodelkan dalam diagram relasional berikut:

```mermaid
erDiagram
    USERS ||--o{ WISATA : "mengelola / mencatat"
    KATEGORI_WISATA ||--o{ WISATA : "mengklasifikasikan"
    WISATA ||--o{ FOTO_WISATA : "memiliki dokumentasi"
    WISATA ||--o{ WISATA_FASILITAS : "menyediakan"
    FASILITAS ||--o{ WISATA_FASILITAS : "ditautkan pada"

    USERS {
        int id_user PK
        string nama
        string email UK
        string password
        enum role
        datetime created_at
    }

    KATEGORI_WISATA {
        int id_kategori PK
        string nama_kategori
        text deskripsi
    }

    WISATA {
        int id_wisata PK
        int id_kategori FK
        string nama_wisata
        text deskripsi
        text alamat
        decimal latitude
        decimal longitude
        decimal harga_tiket
        string jam_operasional
        enum status
        int id_user FK
        datetime created_at
    }

    FASILITAS {
        int id_fasilitas PK
        string nama_fasilitas
        text deskripsi
    }

    WISATA_FASILITAS {
        int id_wisata PK,FK
        int id_fasilitas PK,FK
        string keterangan
    }

    FOTO_WISATA {
        int id_foto PK
        int id_wisata FK
        string nama_file
        string keterangan
    }
```

### 5.2 Analisis Normalisasi Basis Data
1. **Bentuk Normal Pertama (1NF):**  
   Seluruh atribut bernilai atomik tunggal. Tidak ada pengulangan grup atribut (misalnya foto wisata dan fasilitas tidak disimpan sebagai string terpisah koma, melainkan dibuatkan tabel relasi independen).
2. **Bentuk Normal Kedua (2NF):**  
   Telah memenuhi 1NF dan seluruh atribut non-kunci bergantung secara fungsional penuh (*fully functionally dependent*) pada Primary Key masing-masing tabel. Pada tabel komposit `wisata_fasilitas`, atribut `keterangan` bergantung pada kombinasi `(id_wisata, id_fasilitas)`.
3. **Bentuk Normal Ketiga (3NF):**  
   Telah memenuhi 2NF dan tidak ada ketergantungan transitif (*transitive dependency*). Atribut penjelas kategori berada pada tabel `kategori_wisata`, bukan menumpang pada tabel `wisata`.

### 5.3 Spesifikasi & Struktur Tabel Relasional

#### Tabel 1: `users` (Pengguna & Administrator)
| Nama Kolom | Tipe Data | Keterangan / Batasan |
| :--- | :--- | :--- |
| `id_user` | INT | Primary Key, Auto Increment, Not Null |
| `nama` | VARCHAR(100) | Nama lengkap pengguna / administrator |
| `email` | VARCHAR(100) | Unique Key, Not Null, format email valid |
| `password` | VARCHAR(255) | Hash kata sandi BCRYPT standar `$2y$` |
| `role` | ENUM('admin','operator') | Default `'admin'`, peran otorisasi sistem |
| `created_at` | DATETIME | Nilai default `CURRENT_TIMESTAMP` |

#### Tabel 2: `kategori_wisata` (Klasifikasi Zona / Jenis Wisata)
| Nama Kolom | Tipe Data | Keterangan / Batasan |
| :--- | :--- | :--- |
| `id_kategori` | INT | Primary Key, Auto Increment, Not Null |
| `nama_kategori` | VARCHAR(100) | Nama klasifikasi zona (contoh: Jumiang Atas) |
| `deskripsi` | TEXT | Uraian karakteristik kegiatan bahari |

#### Tabel 3: `wisata` (Objek Wisata Spasial Inti)
| Nama Kolom | Tipe Data | Keterangan / Batasan |
| :--- | :--- | :--- |
| `id_wisata` | INT | Primary Key, Auto Increment, Not Null |
| `id_kategori` | INT | Foreign Key menunjuk ke `kategori_wisata(id_kategori)` |
| `nama_wisata` | VARCHAR(150) | Nama objek daya tarik wisata bahari |
| `deskripsi` | TEXT | Deskripsi mendalam pesona alam & sejarah |
| `alamat` | TEXT | Lokasi administratif / petunjuk rute lokal |
| `latitude` | DECIMAL(10,7) | Lintang geografis WGS84 presisi tinggi |
| `longitude` | DECIMAL(10,7) | Bujur geografis WGS84 presisi tinggi |
| `harga_tiket` | DECIMAL(12,2) | Tarif retribusi (Rp), default `0.00` |
| `jam_operasional`| VARCHAR(100) | Jam kunjungan (misal: `06:00 - 17:30 WIB`) |
| `status` | ENUM('aktif','draft','nonaktif') | Status visibilitas publik, default `'aktif'` |
| `id_user` | INT | Foreign Key menunjuk ke `users(id_user)` |
| `created_at` | DATETIME | Nilai default `CURRENT_TIMESTAMP` |

#### Tabel 4: `fasilitas` (Master Fasilitas Publik)
| Nama Kolom | Tipe Data | Keterangan / Batasan |
| :--- | :--- | :--- |
| `id_fasilitas` | INT | Primary Key, Auto Increment, Not Null |
| `nama_fasilitas` | VARCHAR(100) | Nama fasilitas (Gazebo, Mushola, Bilas) |
| `deskripsi` | TEXT | Penjelasan ketersediaan dan fungsi fasilitas |

#### Tabel 5: `wisata_fasilitas` (Tabel Persimpangan Relasi Many-to-Many)
| Nama Kolom | Tipe Data | Keterangan / Batasan |
| :--- | :--- | :--- |
| `id_wisata` | INT | Composite PK & FK ke `wisata(id_wisata)` ON DELETE CASCADE |
| `id_fasilitas` | INT | Composite PK & FK ke `fasilitas(id_fasilitas)` ON DELETE CASCADE |
| `keterangan` | VARCHAR(255) | Catatan kondisi atau lokasi fasilitas pada objek tersebut |

#### Tabel 6: `foto_wisata` (Dokumentasi Galeri Gambar Multi-Foto)
| Nama Kolom | Tipe Data | Keterangan / Batasan |
| :--- | :--- | :--- |
| `id_foto` | INT | Primary Key, Auto Increment, Not Null |
| `id_wisata` | INT | Foreign Key ke `wisata(id_wisata)` ON DELETE CASCADE |
| `nama_file` | VARCHAR(255) | Path gambar lokal (`assets/img/`) atau URL HTTPS CDN |
| `keterangan` | VARCHAR(255) | Takarir gambar untuk atribut alt dan carousel |

### 5.4 Integritas Referensial & Kebijakan Cascade
- **Relasi Wisata $\to$ Foto & Fasilitas:** Menerapkan aturan `ON DELETE CASCADE`. Ketika suatu objek wisata dihapus, maka seluruh foto di tabel `foto_wisata` dan tautan fasilitas di `wisata_fasilitas` otomatis dibersihkan secara aman oleh DBMS.
- **Relasi Kategori $\to$ Wisata:** Menerapkan aturan `ON DELETE RESTRICT` pada level SQL, yang dikombinasikan dengan mekanisme proteksi cerdas pada lapisan aplikasi (`api/kategori.php`). Jika kategori masih digunakan oleh objek wisata, sistem menyediakan opsi **Reassign (Pengalihan Relasi)** ke kategori lain dalam satu transaksi ACID sebelum proses penghapusan dieksekusi.

---

## BAB VI: PERANCANGAN INTERAKSI & PERILAKU SISTEM

### 6.1 Sequence Diagram: Eksplorasi Spasial & Detail Wisatawan
```mermaid
sequenceDiagram
    autonumber
    actor W as Wisatawan Publik
    participant Browser as Web Browser (UI Leaflet)
    participant API as REST API (api/wisata.php)
    participant Cache as Static JSON (data/wisata.json)
    participant DB as Basis Data (MySQL / SQLite)

    W->>Browser: Membuka Beranda Portal (index.php / index.html)
    Browser->>API: GET /api/wisata.php?status=aktif
    alt Server Backend Aktif
        API->>DB: SELECT * FROM wisata JOIN kategori WHERE status='aktif'
        DB-->>API: Data Record Destinasi
        API-->>Browser: JSON Response (HTTP 200 OK)
    else Mode Static / GitHub Pages (API Offline)
        Browser->>Cache: Fetch data/wisata.json
        Cache-->>Browser: JSON Payload Statis
    end
    Browser->>Browser: Plotting Custom Pin Markers & Render Card List
    Browser-->>W: Peta Interaktif & Daftar Katalog Siap Digunakan

    W->>Browser: Mengklik Pin Marker atau Tombol Detail
    Browser->>Browser: Tampilkan Modal Dialog & Carousel Foto
    W->>Browser: Klik Tombol "Petunjuk Arah Navigasi"
    Browser->>W: Buka Google Maps Direction API (destination=lat,lng)
```

### 6.2 Sequence Diagram: Manajemen Wisata & Coordinate Picker Admin
```mermaid
sequenceDiagram
    autonumber
    actor A as Administrator
    participant UI as Dashboard Admin (wisata.php)
    participant Leaflet as Map Picker Component
    participant API as REST API (api/wisata.php)
    participant DB as Basis Data (PDO MySQL/SQLite)

    A->>UI: Buka Modal "Tambah Wisata Baru"
    UI->>Leaflet: Invalidate Size & Render Peta Picker [-7.2332, 113.5490]
    A->>Leaflet: Mengklik Lokasi Tebing / Pesisir pada Peta
    Leaflet->>Leaflet: Pindahkan Draggable Marker
    Leaflet->>UI: Isi Otomatis inputLatitude & inputLongitude (7 Desimal)
    A->>UI: Lengkapi Formulir (Nama, Tiket, Kategori, Fasilitas)
    A->>UI: Klik Tombol "Simpan Data Wisata"
    UI->>API: POST /api/wisata.php (FormData + Session Cookie)
    API->>API: checkAdminAuth() Verifikasi Sesi
    API->>DB: BEGIN TRANSACTION
    API->>DB: INSERT INTO wisata VALUES (...)
    API->>DB: INSERT INTO wisata_fasilitas VALUES (...)
    API->>DB: COMMIT TRANSACTION
    API-->>UI: JSON { status: true, message: "Berhasil disimpan" }
    UI-->>A: Notifikasi Sukses & Muat Ulang Tabel Realtime
```

### 6.3 State Transition Diagram: Siklus Hidup Status Data Wisata
```mermaid
stateDiagram-v2
    [*] --> Draft : Dibuat Awal (Belum Lengkap)
    Draft --> Aktif : Verifikasi Lengkap (Deskripsi & Alamat Ada)
    Aktif --> Nonaktif : Pemeliharaan / Ditutup Sementara
    Nonaktif --> Aktif : Dibuka Kembali untuk Umum
    Aktif --> [*] : Dihapus Permanen (Cascade)
    Draft --> [*] : Dihapus Permanen
    Nonaktif --> [*] : Dihapus Permanen
```

---

## BAB VII: PERANCANGAN ANTARMUKA PENGGUNA (UI/UX DESIGN)

### 7.1 Filosofi Desain Maritim (Oceanic Modern Theme)
Desain visual dibangun dengan palet warna khusus maritim (*Oceanic Coastal Palette*) untuk merefleksikan identitas geografis pesisir Selat Madura:
- **Warna Primer (*Oceanic Primary*):** `#0f4c81` — Biru laut dalam merepresentasikan stabilitas dan kredibilitas data SIG.
- **Warna Sekunder (*Oceanic Dark*):** `#072a48` — Biru gelap untuk sidebar panel administrator.
- **Warna Aksen (*Seafoam Accent*):** `#0096c7` — Biru cerah pesisir untuk elemen interaktif, tombol aksi, dan sorotan kursor.
- **Warna Latar (*Clean Canvas*):** `#f8fafc` — Putih abu-abu bersih untuk kenyamanan membaca data numerik dan koordinat.

### 7.2 Struktur Tata Letak Portal Publik
Portal publik terbagi ke dalam 4 zona struktural:
1. **Hero Section:** Banner selamat datang dengan pill informasi geografis Desa Tanjung Pademawu, ringkasan daya tarik, dan tombol aksi pembuka peta serta pengecekan tiket retribusi.
2. **Floating Search & Filter Bar:** Input pencarian teks *realtime* di sisi kiri dan tombol pil kategori zona (Semua Spot, Jumiang Atas, Jumiang Bawah, Hutan Cemara, Kuliner, Wahana Air) dengan badge angka counter destinasi di sisi kanan.
3. **Interactive Map Container:** Wadah peta Leaflet responsif dengan kontrol layer satelit/jalan, tombol *fullscreen*, dan penanda pin kustom dengan efek *pulsing ripple*.
4. **Grid Katalog Destinasi:** Kartu modern dengan rasio gambar 16:9, label kategori mengambang, format harga tiket Rupiah tebal, kutipan alamat, serta tombol aksi cepat (Detail Cepat, Modal Lengkap, dan Navigasi Google Maps).

### 7.3 Struktur Tata Letak Dashboard Administrator
Panel administrator dirancang dengan efisiensi tinggi:
1. **Fixed Sidebar:** Navigasi vertikal tetap selebar `260px` di sebelah kiri berisi brand logo Pantai Jumiang, menu Dashboard, Kelola Wisata, Kategori Wisata, Master Fasilitas, dan akses cepat ke Web Publik.
2. **Flexible Content Area:** Area konten utama menggunakan `width: calc(100% - 260px)` dengan margin adaptif sehingga tidak terjadi pemotongan konten (*no overflow clipping*).
3. **Top Navbar:** Menampilkan judul halaman, driver basis data aktif (MySQL/SQLite), avatar administrator, dan tombol keluar (*logout*).
4. **4 KPI Stat Cards:** Kartu ringkasan metrik Total Spot (Aktif & Draft), Total Kategori, Total Fasilitas, dan Total Galeri Foto dengan ikon vektor modern.
5. **Dua Kolom Analitik:** Kolom kiri berupa Peta Persebaran Spasial Admin (`adminOverviewMap`) dan kolom kanan berupa Tabel 6 Destinasi Terbaru Ditambahkan.

### 7.4 Komponen Peta Interaktif & Coordinate Picker
Pada modal input data wisata administrator, disematkan komponen peta pemilih koordinat (`#mapPicker`):
- Peta berpusat secara default di atas bukit tebing karang Pantai Jumiang.
- Mengklik titik manapun pada peta atau menggeser marker penanda (*draggable*) akan mengekstrak nilai lintang dan bujur secara otomatis ke dalam kotak masukan `inputLatitude` dan `inputLongitude` dengan format presisi hingga 7 angka desimal ($\approx 1.1\text{ cm}$ akurasi spasial di lapangan).
- Event `shown.bs.modal` memicu `map.invalidateSize()` untuk menjamin peta terender sempurna tanpa *gray box artifact*.

---

## BAB VIII: PERANCANGAN KEAMANAN & PENGUJIAN SISTEM

### 8.1 Mitigasi Kerentanan OWASP Top 10
| Kategori Kerentanan | Risiko Potensial | Implementasi Mitigasi dalam Kode |
| :--- | :--- | :--- |
| **A01: Broken Access Control** | Manipulasi parameter URL untuk manipulasi data tanpa login. | Fungsi `checkAdminAuth()` di `config/db.php` memverifikasi sesi login. Permintaan API tanpa sesi wajib mengembalikan respons HTTP 401 JSON. |
| **A02: Cryptographic Failures** | Kebocoran kata sandi administrator jika database terekspos. | Tidak ada teks polos (*plain text*). Penyimpanan wajib menggunakan algoritma `password_hash($pass, PASSWORD_BCRYPT)`. |
| **A03: Injection (SQLi)** | Injeksi payload SQL pada kolom pencarian atau login bypass (`' OR '1'='1`). | Penggunaan 100% *PDO Prepared Statements* dengan *parameterized binding* (`$stmt->prepare()` dan `$stmt->execute([$param])`). |
| **A04: Insecure Design** | Nilai koordinat fiktif di luar batas peta bumi. | Boundary Value Analysis: validasi Latitude ($-90$ s/d $+90$) dan Longitude ($-180$ s/d $+180$) di sisi server sebelum query dijalankan. |
| **A07: Identification Failures** | Pembajakan sesi atau pemalsuan identitas login. | Regenerasi ID sesi PHP saat login berhasil dan penghancuran sesi total saat logout. |
| **A08: Software & Data Integrity** | Kerusakan data akibat anomali transaksi relasional. | Penggunaan transaksi PDO (`beginTransaction`, `commit`, `rollBack`) pada proses simpan bertingkat (Wisata + Fasilitas + Foto). |

### 8.2 Matriks Verifikasi V-Model & Rencana Pengujian 16 Pekan
Rancangan sistem ini dilengkapi dengan rencana pengujian komprehensif yang telah dipetakan terhadap Capaian Pembelajaran Mata Kuliah (Sub-CPMK) RPS Manajemen Proyek:

```
        FASE PERANCANGAN & PENGEMBANGAN                      FASE PENGUJIAN & VERIFIKASI
        
    [Analisis Kebutuhan Sistem]  <─────────────────────>  [Pekan 11-12: UAT & Sign-Off]
                 │                                                        ▲
                 ▼                                                        │
    [Perancangan Arsitektur 3-Tier]  <─────────────────>  [Pekan 09-10: Stress & Security Test]
                 │                                                        ▲
                 ▼                                                        │
    [Perancangan Basis Data & DFD]  <──────────────────>  [Pekan 06: Integration Testing]
                 │                                                        ▲
                 ▼                                                        │
    [Implementasi Kode & Fungsi Unit]  <───────────────>  [Pekan 03-05: Black-Box & White-Box]
```

- **Pekan 01:** Audit SQA, struktur direktori, dan integritas skema database.
- **Pekan 03:** Pengujian Black-Box (Equivalence Partitioning & Boundary Value Analysis pada form login dan batas koordinat).
- **Pekan 04:** Pengujian Decision Table & State Transition pada siklus publikasi data.
- **Pekan 05:** Pengujian White-Box struktural menghitung *Cyclomatic Complexity* ($V(G)=2$) pada fungsi `formatRupiah()`.
- **Pekan 06:** Pengujian Integrasi REST API (HTTP 200, 400, 401).
- **Pekan 07:** Pengujian Otomatisasi E2E dan penelusuran cacat sistem (*Defect Tracking*).
- **Pekan 09:** Pengujian Kinerja, Latensi, dan Uji Beban (*Concurrency Load Test*).
- **Pekan 10:** Pemindaian Keamanan terhadap ancaman OWASP Top 10.
- **Pekan 13:** Pengujian Migrasi Data (ETL) dan simulasi *rollback* otomatis saat terjadi kegagalan kunci asing.
- **Pekan 14:** Otomatisasi deployment dan verifikasi pipa kerja GitHub Actions CI/CD Pipeline.

---

## BAB IX: KESIMPULAN & REKOMENDASI PENGEMBANGAN

### 9.1 Kesimpulan
Dokumen perancangan ini menyajikan spesifikasi arsitektural, struktural, fungsional, dan visual yang menyeluruh untuk **Sistem Informasi Geografis Wisata Madura Pantai Jumiang (BahariGIS)**. Melalui pendekatan rekayasa perangkat lunak yang sistematis, sistem ini berhasil menggabungkan:
1. Kemudahan akses publik tanpa kendala server melalui teknologi web statis GitHub Pages.
2. Kekuatan manajemen administratif lokal dengan basis data relasional ganda (MySQL & SQLite WAL).
3. Ketepatan pemetaan spasial objek wisata alam dan fasilitas pesisir di Desa Tanjung, Pademawu, Pamekasan dengan akurasi koordinat 7 desimal.
4. Kepatuhan akademik terhadap silabus RPS OBE 2026.

### 9.2 Rekomendasi Pengembangan Lanjutan
1. **Penerapan Geofencing & Delimitasi Poligon Spasial:** Menambahkan layer GeoJSON berupa batas poligon zona konservasi cemara udang dan sempadan pantai.
2. **Pencarian Rute Terdekat (Routing Dijkstra / OSRM):** Mengintegrasikan mesin routing internal (*Open Source Routing Machine*) untuk menghitung jarak tempuh antar-spot di dalam kawasan pantai.
3. **Integrasi Sensor Pasang-Surut Air Laut (IoT API):** Menampilkan prakiraan tinggi gelombang dan status pasang-surut air laut secara *realtime* untuk keselamatan wisatawan di spot tebing karang dan perahu jukung.

---
*Dokumen ini merupakan bagian resmi dari luaran proyek tugas akhir mata kuliah Manajemen Web GIS & Manajemen Proyek Sistem Informasi (Semester 5).*
