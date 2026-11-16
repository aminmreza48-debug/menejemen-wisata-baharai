# Dokumen Strategi Implementasi Sistem & Manajemen Perubahan (Change Management)
**Standar Acuan:** PMBOK Guide 7th Edition & Kotter’s 8-Step Change Model  
**Mata Kuliah:** Manajemen dan Proyek SI (Semester 5 Ganjil) — Universitas Islam Madura  
**Studi Kasus:** Transisi Sistem Informasi Pengelolaan Kawasan Wisata Pantai Jumiang Pamekasan  

---

## 1. Analisis Perbandingan Strategi Transisi (Cutover Strategies)

| Strategi Cutover | Deskripsi Karakteristik | Kelebihan | Risiko & Kelemahan | Rekomendasi untuk Pantai Jumiang |
| :--- | :--- | :--- | :--- | :---: |
| **Direct Cutover (Big Bang)** | Menghentikan sistem pencatatan manual lama secara total dan langsung beralih 100% ke Web GIS. | Biaya transisi paling rendah, tidak ada redundansi pencatatan. | Risiko kegagalan sangat tinggi jika pengguna belum terbiasa. | *Tidak Direkomendasikan* |
| **Parallel Conversion** | Sistem manual lama dan Web GIS dijalankan bersamaan selama 1–2 bulan pertama. | Sangat aman; ada backup riil jika terjadi kendala teknis. | Beban kerja ganda (*double workload*) bagi petugas loket Pokdarwis. | *Direkomendasikan Tahap Transisi Awal* |
| **Phased Implementation** | Penerapan bertahap per modul: Modul Peta Publik -> Modul Katalog -> Modul Pengelolaan Admin. | Risiko tersebar, adaptasi tim Pokdarwis berlangsung bertahap. | Integrasi antar modul memerlukan koordinasi berkala. | **Paling Direkomendasikan (Tahap Lanjutan)** |
| **Pilot Conversion** | Menguji implementasi sistem pada 1 zona spot wisata tertentu sebelum diterapkan ke seluruh kawasan. | Memberikan bukti kelayakan pada skala kecil. | Membutuhkan perlakuan khusus untuk zona percontohan. | *Alternatif Pendukung* |

---

## 2. Strategi Manajemen Perubahan (Change Management Plan)
Berdasarkan pendekatan **Kotter’s 8-Step Change Model**:
1. **Menumbuhkan Urgensi (*Create Urgency*):** Sosialisasi kepada Pokdarwis dan pelaku usaha UMKM rujak petis/perahu nelayan bahwa promosi digital berbasis peta spasial dapat meningkatkan kunjungan wisatawan luar Pamekasan hingga 40%.
2. **Membentuk Tim Penggerak (*Form a Powerful Coalition*):** Menggandeng Kepala Desa Tanjung, Ketua Pokdarwis, dan pemuda karang taruna lokal sebagai motor penggerak digitalisasi.
3. **Pelatihan & Pendampingan (*Enable Action by Removing Barriers*):** Menyediakan panduan penggunaan ringkas antarmuka admin yang responsif dan mudah diakses melalui HP Android.
4. **Pencapaian Cepat (*Generate Short-Term Wins*):** Publikasi peta spot foto sunrise tebing Jumiang di media sosial desa yang langsung menarik wisatawan di akhir pekan.
5. **Konsolidasi & Pembudayaan (*Anchor Changes in Culture*):** Menjadikan pembaruan data tiket dan fasilitas di BahariGIS sebagai SOP resmi Pokdarwis setiap hari Jumat sebelum jam operasional akhir pekan.
