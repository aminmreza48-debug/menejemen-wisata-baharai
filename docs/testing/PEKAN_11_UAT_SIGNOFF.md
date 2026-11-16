# Berita Acara Uji Penerimaan Pengguna (User Acceptance Testing / UAT Sign-Off)
**Standar Acuan:** ISO/IEC/IEEE 29119-3 & PMBOK Change Control Governance  
**Aplikasi:** BahariGIS — Sistem Informasi Geografis Wisata Bahari Pantai Jumiang  
**Mitra Penguji (Stakeholder):** Kelompok Sadar Wisata (Pokdarwis) Desa Tanjung, Kecamatan Pademawu, Pamekasan  

---

## 1. Matriks Skenario Uji Penerimaan (Acceptance Criteria)

| No | Skenario Pengujian (User Scenario) | Kriteria Keberterimaan (Acceptance Criteria) | Hasil Pengujian | Status Penerimaan |
| :-: | :--- | :--- | :--- | :---: |
| 1 | Pengunjung membuka peta persebaran wisata di ponsel/laptop | Peta interaktif memuat 10 titik spot wisata kawasan Pantai Jumiang secara cepat dengan ikon penanda yang jelas. | Peta memuat koordinat presisi Desa Tanjung dengan basemap Satelit & Peta Jalan. | **DITERIMA** |
| 2 | Pengunjung memfilter kategori "Jumiang Atas (Tebing)" | Hanya spot yang berada di area tebing (Bukit Karang, Gardu Pandang, Ayunan Tebing) yang muncul. | Filter responsif menyaring spot secara akurat tanpa refresh halaman. | **DITERIMA** |
| 3 | Pengunjung mencari rute ke spot Sentra Rujak Petis | Tombol "Buka Rute Google Maps" mengarahkan ke navigasi GPS Google Maps dengan koordinat presisi. | Tautan navigasi membuka Google Maps menuju -7.2329500, 113.5478000. | **DITERIMA** |
| 4 | Pengelola Pokdarwis login ke panel admin | Form login aman, hanya menerima email dan password admin resmi. | Autentikasi berhasil mengarahkan ke dashboard pengelolaan data. | **DITERIMA** |
| 5 | Pengelola menambah spot wahana baru dengan klik di peta | Pengelola dapat menggeser penanda di peta (*drag & drop marker*) untuk menentukan koordinat otomatis. | Input latitude & longitude terisi otomatis mengikuti posisi pin peta. | **DITERIMA** |
| 6 | Pengelola mengubah informasi harga tiket masuk | Data harga tiket dan jam operasional langsung diperbarui di portal publik secara instan. | Pembaruan data tersimpan di basis data dan terefleksi di katalog wisata. | **DITERIMA** |

---

## 2. Lembar Persetujuan & Serah Terima (Sign-Off Governance)

Berdasarkan hasil pengujian penerimaan pengguna (*User Acceptance Testing*) yang telah dilaksanakan pada seluruh modul aplikasi BahariGIS, pihak mitra dan tim pengembang menyatakan bahwa sistem:
- Telah memenuhi seluruh kriteria fungsional dan aturan bisnis yang disepakati.
- Siap digunakan untuk operasional promosi dan pemetaan kawasan Wisata Pantai Jumiang.

**Tertanda Pihak Terkait:**

| Pengembang Sistem (Mahasiswa) | Perwakilan Pokdarwis Desa Tanjung | Dosen Pengampu / Supervisor |
| :---: | :---: | :---: |
| *(Tim Pengembang BahariGIS)* | *(Ketua Pokdarwis Pantai Jumiang)* | **Aang Kisnu Darmawan, ST, MM** |
| NIDN / NIM: Mahasiswa SI UIM | Desa Tanjung, Pademawu, Pamekasan | Universitas Islam Madura |
