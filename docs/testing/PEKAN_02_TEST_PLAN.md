# Dokumen Rencana Pengujian (Test Plan Document)
**Standar Acuan:** ISO/IEC/IEEE 29119-3:2013 (Test Documentation)  
**Mata Kuliah:** Manajemen dan Proyek SI (Semester 5 Ganjil) — Universitas Islam Madura  
**Aplikasi:** BahariGIS — Sistem Informasi Geografis Wisata Bahari Pantai Jumiang Pamekasan  
**Versi Dokumen:** 1.0 (Final)  

---

## 1. Pendahuluan & Ruang Lingkup (Scope)
Dokumen Test Plan ini merinci strategi, sumber daya, jadwal, dan kriteria pengujian untuk menjamin mutu perangkat lunak BahariGIS sesuai dengan spesifikasi kebutuhan fungsional (KF-01 s/d KF-10) dan aturan bisnis (BR-01 s/d BR-15).

### 1.1 Item yang Diuji (Items to be Tested)
- **Antarmuka Publik:** Beranda Peta Interaktif Leaflet, Filter Kategori Wisata, Pencarian Nama/Alamat, Detail Informasi & Fasilitas, Petunjuk Arah Google Maps.
- **Panel Manajemen Admin:** Autentikasi Admin, CRUD Objek Wisata, Coordinate Picker Peta, CRUD Kategori, CRUD Fasilitas, Manajemen Galeri Foto.
- **RESTful API Backend:** Endpoint `/api/auth.php`, `/api/wisata.php`, `/api/kategori.php`, `/api/fasilitas.php`.
- **Basis Data:** Dual-mode MySQL dan SQLite fallback, relasi tabel dan foreign keys.

### 1.2 Item yang Tidak Diuji (Out of Scope)
- Keandalan jaringan pihak ketiga (Tile Provider Esri Satelit & OpenStreetMap).
- Integrasi payment gateway (karena retribusi tiket masuk dikelola langsung secara tunai oleh Pokdarwis di pos pintu masuk).

---

## 2. Pendekatan & Strategi Pengujian (Test Strategy)
Pengujian mengikuti siklus **V-Model**:
1. **Verifikasi Komponen & Skema:** Memastikan kepatuhan kode dan integritas basis data.
2. **Pengujian Fungsional Black-Box:** Equivalence Partitioning (EP), Boundary Value Analysis (BVA), dan Decision Table.
3. **Pengujian Struktural White-Box:** Analisis Control Flow Graph (CFG) dan kalkulasi Cyclomatic Complexity $V(G) = P + 1$.
4. **Pengujian Integrasi & API:** Validasi status code HTTP, payload JSON, dan header response.
5. **Pengujian Non-Fungsional:** Performance/Load Testing menggunakan pengukuran latensi dan throughput; Security Testing berbasis OWASP Top 10.
6. **User Acceptance Testing (UAT):** Verifikasi skenario pengguna bersama Pokdarwis Desa Tanjung.

---

## 3. Kriteria Masuk & Keluar (Entry & Exit Criteria)
- **Kriteria Masuk (Entry Criteria):**
  - Server lokal aktif pada port 8000.
  - Skema basis data terisi data awal (seed) kawasan Pantai Jumiang.
  - Seluruh berkas PHP bebas dari kesalahan sintaks (`php -l` lulus 100%).
- **Kriteria Keluar (Exit Criteria):**
  - Seluruh *test case* Black-Box, API, dan Keamanan lulus minimal 95%.
  - Tidak ada *critical defect* (P1/P2) yang belum terselesaikan.
  - Rata-rata response time server < 500 ms dengan error rate 0.0%.

---

## 4. Analisis Risiko Pengujian (Risk Analysis & Mitigation)
| Risiko Teridentifikasi | Dampak | Probabilitas | Rencana Mitigasi |
| :--- | :---: | :---: | :--- |
| Mesin MySQL XAMPP tidak aktif saat pengujian | Tinggi | Sedang | Mekanisme cerdas *auto-fallback* ke SQLite tanpa crash. |
| Injeksi SQL pada formulir pencarian | Kritis | Rendah | Menggunakan PDO Prepared Statements dengan parameter binding. |
| Inkonsistensi data koordinat di luar wilayah | Sedang | Rendah | Validasi server-side latitude (-90 s/d 90) dan longitude (-180 s/d 180). |
| Kegagalan CI/CD saat merge ke branch main | Tinggi | Rendah | Menggunakan GitHub Actions dengan uji linting dan smoke test otomatis. |
