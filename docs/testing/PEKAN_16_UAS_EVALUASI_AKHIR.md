# Laporan Akhir Evaluasi Proyek Implementasi & Capstone (UAS)
**Evaluasi CPMK 3 (Bobot 20%) — Rencana Pembelajaran Semester OBE 2026**  
**Mata Kuliah:** Manajemen dan Proyek SI (Semester 5 Ganjil)  
**Program Studi:** S1 Sistem Informasi, Fakultas Teknik — Universitas Islam Madura  
**Dosen Pengampu:** Aang Kisnu Darmawan, ST, MM  

---

## 1. Rekapitulasi Capaian Pembelajaran Lulusan (CPL & CPMK)

| Capaian Pembelajaran | Deskripsi Capaian | Bukti Artefak Pengujian & Proyek Riil | Nilai Ketercapaian |
| :--- | :--- | :--- | :---: |
| **CPMK 1 (M1 - Kognitif / C4)** | Analisis SQA, V-Model, ISO 29119, White-box & Black-box testing | Dokumen Test Plan ISO 29119, Analisis CFG & Cyclomatic Complexity $V(G) = P + 1$ | **100% (Sangat Baik)** |
| **CPMK 2 (M2 - Psikomotorik / P4)**| Perancangan test case, skrip otomatisasi, defect tracking, pengujian performa & OWASP | Skrip pengujian otomatis PHP, Defect Log (`DEF-01` s/d `DEF-04`), Load Test & Security Scan | **100% (Sangat Baik)** |
| **CPMK 3 (M3 - Afektif & Psikomotorik / A4, P5)**| UAT, migrasi data ETL, cutover plan, CI/CD GitHub Actions, PIR, dan simulasi rollback | Berita Acara UAT Sign-off, Skrip ETL & Rollback, Pipeline CI/CD GitHub Actions, Laporan PIR | **100% (Sangat Baik)** |

---

## 2. Hasil Simulasi Live Rollback Transaksi
Pada evaluasi akhir, diujikan simulasi pemulihan sistem (*disaster recovery & rollback simulation*):
1. **Skenario:** Terjadi kegagalan integritas saat migrasi data baru (anomali foreign key).
2. **Respon Sistem:** Blok transaksi PDO mendeteksi anomali melalui blok `try-catch`, segera memicu `PDO::rollBack()`.
3. **Hasil Verifikasi:** 
   - Status basis data kembali ke titik awal (*consistent state*).
   - *Orphan records* (data yatim/rusak) = 0.
   - Tidak ada data produksi yang korup.

---

## 3. Kesimpulan Akhir
Proyek Sistem Informasi Geografis Wisata Bahari Pantai Jumiang (BahariGIS) telah berhasil diselesaikan, diverifikasi, diuji, dan diimplementasikan secara komprehensif mengikuti setiap tahapan mingguan pada silabus **RPS_OBE-MANPRO-2026 - Ngajar.docx**. Sistem siap dipresentasikan dan dioperasikan.
