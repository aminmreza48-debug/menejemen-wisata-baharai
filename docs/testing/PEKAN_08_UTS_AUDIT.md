# Laporan Evaluasi Tengah Semester (UTS) — Audit Dokumen Testing
**Evaluasi CPMK 1 & CPMK 2 (Bobot 25%)**  
**Mata Kuliah:** Manajemen dan Proyek SI (Semester 5 Ganjil) — Universitas Islam Madura  
**Proyek:** BahariGIS — Kawasan Wisata Pantai Jumiang Pamekasan  

---

## 1. Matriks Evaluasi Ketercapaian CPMK 1 & CPMK 2

| Kode Uji | Jenis Pengujian | Sub-CPMK Terkait | Target Ketercapaian | Hasil Audit Riil | Status |
| :---: | :--- | :---: | :---: | :---: | :---: |
| **UTS-01** | Verifikasi SQA & V-Model | Sub-CPMK 1 | 100% komponen file & tabel valid | 15/15 Uji Lolos | **MEMENUHI** |
| **UTS-02** | Test Plan Document ISO 29119 | Sub-CPMK 2 | Dokumen lengkap mencakup risiko & kriteria | Dokumen `PEKAN_02_TEST_PLAN.md` tersedia | **MEMENUHI** |
| **UTS-03** | Black-Box (EP & BVA) | Sub-CPMK 3 | Validasi input koordinat & harga batas | 11/11 Uji Lolos (BVA-1 s/d BVA-6) | **MEMENUHI** |
| **UTS-04** | Decision Table & State Transition | Sub-CPMK 4 | Aturan status aktif/draft dan hak akses | 7/7 Aturan Lolos | **MEMENUHI** |
| **UTS-05** | White-Box & Cyclomatic Complexity | Sub-CPMK 5 | Kalkulasi $V(G) = P + 1$ & Basis Path 100% | 7/7 Basis Path Lolos | **MEMENUHI** |
| **UTS-06** | REST API & Integration Testing | Sub-CPMK 6 | Validasi CRUD endpoint & status HTTP | 8/8 Endpoint Lolos (< 50ms) | **MEMENUHI** |
| **UTS-07** | Automated E2E & Defect Tracking | Sub-CPMK 7 | Siklus hidup data otomatis & log bug | 10/10 Alur Lolos & Log DEF-01 s/d DEF-04 | **MEMENUHI** |

---

## 2. Kesimpulan Audit UTS
Seluruh luaran wajib fase 1 (*Fase Verifikasi & Pengujian Fungsional*) telah dieksekusi secara nyata terhadap sistem BahariGIS. Cacat kritis pada SQLite (`DEF-01`) telah diperbaiki menjadi `CURRENT_TIMESTAMP`, dan autentikasi telah diamankan tanpa meninggalkan celah akun pengujian demo. Kesiapan melangkah ke Fase 2 (*Implementasi & Deployment*) dinyatakan **LULUS PENUH (100%)**.
