# Laporan Tinjauan Pasca-Implementasi & Rencana Pemeliharaan (PIR & Maintenance Plan)
**Standar Acuan:** ISO/IEC 14764 (Software Engineering — Software Life Cycle Processes — Maintenance)  
**Aplikasi:** BahariGIS — Wisata Bahari Pantai Jumiang Pamekasan  
**Fase:** Pasca Peluncuran Sistem (*Post-Go-Live*)  

---

## 1. Post-Implementation Review (PIR)
Tinjauan evaluasi pasca-implementasi dilakukan untuk mengukur keselarasan sistem dengan target bisnis dan tujuan awal proyek:

### 1.1 Evaluasi Kinerja & Target Bisnis
- **Pencapaian Fungsional:** 100% kebutuhan fungsional (KF-01 s/d KF-10) berhasil beroperasi. Peta interaktif Leaflet dapat diakses oleh pengunjung umum tanpa gangguan autentikasi.
- **Kinerja Teknis:** Rata-rata waktu muat (*latency response time*) berada pada kisaran 8 ms s/d 45 ms pada pengujian lokal, dengan tingkat kegagalan (*error rate*) sebesar 0.0%.
- **Umpan Balik Pengguna:** Tampilan antarmuka *mobile-friendly* sangat membantu wisatawan saat menjelajahi kawasan tebing dan pantai secara langsung di lapangan.

---

## 2. Rencana Pemeliharaan Sistem (Software Maintenance Plan)

Mengacu pada klasifikasi standar **ISO/IEC 14764**, pemeliharaan sistem dibagi menjadi 4 jenis:

| Jenis Pemeliharaan | Frekuensi | Deskripsi Kegiatan & Prosedur | Penanggung Jawab |
| :--- | :---: | :--- | :---: |
| **Corrective Maintenance** | Insidental (Jika terjadi bug) | Memperbaiki bug tak terduga, error kueri, atau broken link gambar foto wisata (SLA respons perbaikan: < 24 jam). | Tim Teknis / Developer |
| **Adaptive Maintenance** | Bulanan | Penyesuaian konfigurasi versi PHP (misal PHP 8.3), pembaruan versi CDN Leaflet & Bootstrap, atau pergantian token Google Maps. | Administrator Sistem |
| **Perfective Maintenance** | Triwulanan | Penambahan fitur baru seperti integrasi e-ticketing QRIS atau perluasan spot wahana air baru di teluk Jumiang. | Tim Pengembang |
| **Preventive Maintenance** | Mingguan | Pencadangan berkala (*automated backup*) basis data `baharigis_db`, pembersihan log error, dan optimalisasi indeks tabel. | Tim Operasional |

---

## 3. Matriks Estimasi Biaya Pemeliharaan Tahunan (Annual Maintenance Budget)
- **Domain & Cloud Hosting / VPS:** Rp 600.000 / tahun (Cloud VPS 2 vCPU, 4GB RAM)
- **Sertifikat SSL (Let’s Encrypt):** Gratis (Otomatis terbarui via Certbot)
- **Pencadangan Data Off-site (Google Drive / GitHub Backup):** Gratis / Termasuk fasilitas institusi
- **Dukungan Teknis & Pelatihan Pokdarwis:** Didukung program Pengabdian kepada Masyarakat (PkM) Universitas Islam Madura
