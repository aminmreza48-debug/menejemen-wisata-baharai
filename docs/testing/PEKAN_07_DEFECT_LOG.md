# Log Manajemen Cacat & Kerentanan (Defect Tracking Log)
**Standar:** ISO/IEC/IEEE 29119-3 & PMBOK 7th Edition  
**Proyek:** BahariGIS — Sistem Informasi Geografis Wisata Bahari Pantai Jumiang Pamekasan  
**Mata Kuliah:** Manajemen dan Proyek SI (Semester 5 Ganjil)  

---

## 1. Ringkasan Matriks Defect
| ID Defect | Komponen / Modul | Tingkat Keparahan (Severity) | Prioritas | Status | Deskripsi Singkat |
| :---: | :--- | :---: | :---: | :---: | :--- |
| **DEF-01** | `api/wisata.php:187` | **Critical (Blokir)** | P1 | **RESOLVED** | Sintaks fungsi `NOW()` tidak dikenali pada driver SQLite fallback, menyebabkan error saat tambah data wisata baru. |
| **DEF-02** | `admin/login.php` | **High** | P2 | **RESOLVED** | Kredensial demo ditampilkan secara terbuka dan tombol auto-fill demo aktif di antarmuka publik login. |
| **DEF-03** | `api/wisata.php:172` | **Medium** | P2 | **RESOLVED** | Validasi rentang koordinat latitude (-90 s/d 90) dan longitude (-180 s/d 180) wajib divalidasi server-side. |
| **DEF-04** | `config/db.php` | **Medium** | P3 | **RESOLVED** | Pengamanan input fungsi sanitize menggunakan `htmlspecialchars` dengan bendera `ENT_QUOTES` untuk mencegah XSS. |
| **DEF-05** | `config/db.php:292` | **High** | P2 | **RESOLVED** | `checkAdminAuth()` merespon HTTP 302 redirect HTML alih-alih HTTP 401 JSON saat endpoint `/api/*.php` diakses tanpa sesi admin. |

---

## 2. Rincian Temuan & Solusi Riil

### Defect ID: DEF-01
- **File Terkena:** `api/wisata.php` baris 187
- **Gejala Riil:** Saat pengujian penambahan data wisata baru pada mode standalone SQLite, server merespon dengan pesan: `SQLSTATE[HY000]: General error: 1 no such function: NOW`.
- **Akar Masalah:** Fungsi `NOW()` adalah bawaan spesifik MySQL dan tidak didukung oleh SQLite standar ANSI.
- **Tindakan Perbaikan:** Mengubah sintaks `NOW()` menjadi `CURRENT_TIMESTAMP` yang didukung penuh secara universal oleh kedua mesin basis data (MySQL dan SQLite).
- **Hasil Pengujian Ulang:** Pengujian penambahan wisata baru pada Pekan 03 & 07 berhasil 100%.

### Defect ID: DEF-02
- **File Terkena:** `admin/login.php`
- **Gejala Riil:** Kotak helper demo menampilkan email `admin@baharigis.id` dan password `admin123` di bawah formulir login.
- **Akar Masalah:** Sisa kode tahap pengembangan awal (development scaffold).
- **Tindakan Perbaikan:** Menghapus seluruh elemen DOM akun pengujian default dan fungsi JS `fillDemoCredentials()`, serta memperbarui hash password akun admin di database menjadi `Admin@2024`.
- **Hasil Pengujian Ulang:** Halaman login bersih dan aman dari kebocoran kredensial.
