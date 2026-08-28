# 📄 Product Requirements Document (PRD)

## Sistem Manajemen Sekolah — Pondok Pesantren

| Field           | Detail                                          |
| --------------- | ----------------------------------------------- |
| **Nama Produk** | Sistem Akademik (Sistem Akademik Pesantren)    |
| **Versi**       | 1.0                                             |
| **Tanggal**     | 8 Agustus 2026                                  |
| **Status**      | Draft                                           |
| **Stack**       | Laravel · MySQL · Blade/Livewire · Tailwind CSS |
| **Platform**    | Web (Responsive)                                |
| **Hosting**     | Hostinger (Shared/VPS)                          |

---

## 1. Executive Summary

Sistem Manajemen Sekolah ini dibangun untuk mendigitalisasi seluruh proses administrasi akademik di lingkungan Pondok Pesantren. Sistem ini menggantikan pencatatan manual (spreadsheet/buku) menjadi platform web terpusat yang mencakup manajemen data santri, data guru, jadwal pelajaran, dan presensi harian.

### 1.1 Core Problem

Administrasi pesantren masih dikelola secara manual atau semi-digital (spreadsheet), menyebabkan:
- Data santri dan guru tersebar dan tidak konsisten
- Presensi harian memakan waktu dan rawan human error
- Tidak ada rekap otomatis untuk monitoring perkembangan santri
- Sulit melacak histori perubahan data (siapa yang mengubah, kapan, apa)

### 1.2 Proposed Solution

Membangun sistem web responsive standalone berbasis **Laravel + MySQL** yang menyediakan:
- Manajemen data santri & guru secara terpusat
- Jadwal pelajaran yang terstruktur per kelas
- Presensi digital dengan rekap otomatis multi-dimensi
- Audit trail untuk setiap perubahan data

---

## 2. Goals & Success Metrics

### 2.1 Goals

| #   | Goal                                 | Prioritas |
| --- | ------------------------------------ | --------- |
| G1  | Digitalisasi data santri & guru      | 🔴 High   |
| G2  | Presensi paperless dan realtime      | 🔴 High   |
| G3  | Reporting & rekap otomatis           | 🔴 High   |
| G4  | Audit trail perubahan data           | 🟡 Medium |
| G5  | Pencatatan prestasi & pelanggaran    | 🟡 Medium |
| G6  | Monitoring perkembangan fisik santri | 🟢 Low    |

### 2.2 Success Metrics

| Metric                                              | Target                      |
| --------------------------------------------------- | --------------------------- |
| Waktu input presensi per kelas (30 santri)          | ≤ 2 menit                   |
| Waktu generate rekap presensi (per kelas/per bulan) | ≤ 3 detik                   |
| Response time halaman utama                         | ≤ 500ms (p95)               |
| Data santri/guru yang berhasil dimigrasikan         | 100% dari data existing     |
| Downtime per bulan                                  | ≤ 1 jam                     |
| User adoption rate (guru aktif menggunakan)         | ≥ 80% dalam 3 bulan pertama |

### 2.3 Non-Goals (Out of Scope v1.0)

- ❌ Sistem pembayaran / keuangan
- ❌ E-learning / LMS (Learning Management System)
- ❌ Native mobile app (Android/iOS)
- ❌ Integrasi dengan sistem PSB external
- ❌ Penjadwalan otomatis (auto-scheduling)
- ❌ Sistem ujian / bank soal online
- ❌ Notifikasi push ke wali santri

---

## 3. User Personas & Roles

### 3.1 Roles

| Role      | Deskripsi                                  | Akses                                                    |
| --------- | ------------------------------------------ | -------------------------------------------------------- |
| **Admin** | Staff TU / operator sekolah                | Full CRUD semua modul, kelola user, lihat audit log      |
| **Guru**  | Pengajar / ustadz yang terdaftar di sistem | Input presensi kelasnya, lihat jadwal, lihat data santri |

### 3.2 User Persona: Admin (TU)

- **Nama**: Pak Ahmad (Staff TU)
- **Kebutuhan**: Mengelola data santri, guru, jadwal pelajaran, dan mencetak rekap presensi bulanan
- **Pain Point**: Sekarang harus buka banyak file Excel terpisah dan sering ada data yang bentrok

### 3.3 User Persona: Guru

- **Nama**: Ustadz Ridwan (Pengajar)
- **Kebutuhan**: Input presensi harian dengan cepat, melihat jadwal mengajarnya
- **Pain Point**: Presensi manual di kertas sering hilang atau terlambat diserahkan ke TU

### 3.4 Akses Santri/Wali Santri (Read-Only, Future)

Untuk v1.0, santri dan wali santri belum memiliki login. Data santri dikelola sepenuhnya oleh Admin. Akses view-only untuk wali santri direncanakan di v2.0.

---

## 4. User Stories

### 4.1 Modul Data Santri

| ID    | User Story                                                                                              | Prioritas |
| ----- | ------------------------------------------------------------------------------------------------------- | --------- |
| US-01 | Sebagai Admin, aku ingin menambah data santri baru agar data tersimpan di sistem secara terpusat        | 🔴 High   |
| US-02 | Sebagai Admin, aku ingin mengedit data santri agar informasi selalu up-to-date                          | 🔴 High   |
| US-03 | Sebagai Admin, aku ingin mencari santri berdasarkan NIS, nama, kelas KMI, kelas umum, atau satuan pendidikan | 🔴 High   |
| US-04 | Sebagai Admin, aku ingin mencatat prestasi santri (tanggal, deskripsi, upload bukti)                    | 🟡 Medium |
| US-05 | Sebagai Admin, aku ingin mencatat pelanggaran santri (tanggal, deskripsi, upload bukti)                 | 🟡 Medium |
| US-06 | Sebagai Admin, aku ingin mencatat perkembangan fisik santri (tinggi & berat badan) setiap bulan         | 🟢 Low    |
| US-07 | Sebagai Admin, aku ingin melihat histori perubahan data santri (siapa yang mengubah, kapan)             | 🟡 Medium |

### 4.2 Modul Data Guru

| ID    | User Story                                                                                                | Prioritas |
| ----- | --------------------------------------------------------------------------------------------------------- | --------- |
| US-08 | Sebagai Admin, aku ingin menambah dan mengelola data guru termasuk NIP, pendidikan, dan status kepegawaian | 🔴 High   |
| US-09 | Sebagai Admin, aku ingin mengategorikan guru berdasarkan bagian (KMI, Riayah, TU, IT, dll)                | 🔴 High   |
| US-10 | Sebagai Admin, aku ingin mencatat prestasi & pelanggaran guru                                             | 🟡 Medium |
| US-11 | Sebagai Admin, aku ingin mengelola status kepegawaian guru (Pengabdian, Kontrak, Tetap)                   | 🔴 High   |

### 4.3 Modul Jadwal Pelajaran

| ID    | User Story                                                                                                | Prioritas |
| ----- | --------------------------------------------------------------------------------------------------------- | --------- |
| US-12 | Sebagai Admin, aku ingin membuat jadwal pelajaran per kelas per hari                                      | 🔴 High   |
| US-13 | Sebagai Admin, aku ingin menentukan KBM ke berapa (1-6, Idhofah 1, Idhofah 2, Muwajahah) untuk tiap slot | 🔴 High   |
| US-14 | Sebagai Admin, aku ingin memilih mata pelajaran dan pengajar dari data guru yang terdaftar                | 🔴 High   |
| US-15 | Sebagai Guru, aku ingin melihat jadwal mengajar ku sendiri                                                | 🔴 High   |

### 4.4 Modul Presensi

| ID    | User Story                                                                                                          | Prioritas |
| ----- | ------------------------------------------------------------------------------------------------------------------- | --------- |
| US-16 | Sebagai Guru, aku ingin melakukan presensi santri di kelas ku dengan default status "Hadir"                         | 🔴 High   |
| US-17 | Sebagai Guru, aku ingin mengubah status presensi menjadi Alpa (A), Sakit (S), Ijin (I), atau Tugas (T)             | 🔴 High   |
| US-18 | Sebagai Admin, aku ingin melihat rekap presensi per kelas, per santri, per hari, atau per rentang tanggal           | 🔴 High   |
| US-19 | Sebagai Admin, aku ingin sistem membatasi waktu input presensi sesuai jam pelajaran aktual                          | 🟡 Medium |
| US-20 | Sebagai Admin, aku ingin setiap record presensi mencatat siapa yang membuat, mengubah, atau menghapus               | 🔴 High   |

---

## 5. Functional Requirements

### 5.1 Autentikasi & Autorisasi

| ID   | Requirement                                                                          |
| ---- | ------------------------------------------------------------------------------------ |
| FR-1 | Sistem harus menyediakan halaman login dengan email dan password                     |
| FR-2 | Sistem harus mendukung 2 role: **Admin** dan **Guru**                                |
| FR-3 | Admin memiliki akses full CRUD ke seluruh modul                                      |
| FR-4 | Guru hanya bisa input presensi untuk kelas yang diajarnya dan melihat jadwal sendiri |
| FR-5 | Password harus di-hash menggunakan bcrypt (Laravel default)                          |
| FR-6 | Session timeout setelah 120 menit tidak aktif                                        |

### 5.2 Modul Data Santri

| ID    | Requirement                                                                                                       |
| ----- | ----------------------------------------------------------------------------------------------------------------- |
| FR-7  | Sistem harus menyimpan data dasar santri (NIS, nama, tempat/tanggal lahir, alamat, foto, dll)                     |
| FR-8  | Sistem harus menyimpan **Kelas KMI** dengan opsi: 1, 2, 3, 4, 5, 6                                                |
| FR-9  | Sistem harus menyimpan **Kelas Umum** dengan opsi: 7, 8, 9, 10, 11, 12, Kuliah                                    |
| FR-10 | Sistem harus menyimpan **Satuan Pendidikan**: SPM Wustho, SPM Ulya, PKBM Armada, PKBM Rawa Cinde, MA Cokroaminoto |
| FR-11 | Sistem harus menyediakan sub-modul **Prestasi** (tanggal, deskripsi prestasi, keterangan, upload file)            |
| FR-12 | Sistem harus menyediakan sub-modul **Pelanggaran** (tanggal, deskripsi pelanggaran, keterangan, upload file)      |
| FR-13 | Sistem harus menyediakan sub-modul **Perkembangan Fisik** (tinggi & berat badan per bulan, auto-kalkulasi BMI & status gizi, input oleh Admin/BK dengan validasi min/max TB, min BB) |
| FR-14 | Sistem harus mendukung pencarian dan filter santri berdasarkan NIS, nama, kelas KMI, kelas umum, satuan pendidikan |

### 5.3 Modul Data Guru

| ID    | Requirement                                                                                                      |
| ----- | ---------------------------------------------------------------------------------------------------------------- |
| FR-15 | Sistem harus menyimpan data dasar guru (NIP, nama, tempat/tanggal lahir, alamat, foto, kontak, dll)              |
| FR-16 | Sistem harus menyimpan **Pendidikan** (input manual teks bebas)                                                  |
| FR-17 | Sistem harus menyimpan **Status Kepegawaian**: Pengabdian, Kontrak, Tetap                                        |
| FR-18 | Sistem harus menyimpan **Status Pernikahan**: Lajang, Menikah, Duda, Janda                                       |
| FR-19 | Sistem harus menyediakan sub-modul **Prestasi** guru (tanggal, prestasi, keterangan, upload)                     |
| FR-20 | Sistem harus menyediakan sub-modul **Pelanggaran** guru (tanggal, pelanggaran, keterangan, upload)               |
| FR-21 | Sistem harus menyimpan **Bagian**: KMI, Riayah, TU, IT, Sekretaris, Teknik, Unit Usaha, Multimedia              |

### 5.4 Modul Jadwal Pelajaran

| ID    | Requirement                                                            |
| ----- | ---------------------------------------------------------------------- |
| FR-22 | Sistem harus mengelola jadwal per kelas per hari                       |
| FR-23 | Setiap slot jadwal harus memiliki **KBM ke-** sesuai struktur berikut: |

**Detail Slot KBM & Jam Pelajaran:**

| Slot            | Jam             |
| --------------- | --------------- |
| KBM 1           | 07:00 – 07:40   |
| KBM 2           | 07:40 – 08:20   |
| KBM 3           | 08:50 – 09:30   |
| KBM 4           | 09:30 – 10:10   |
| KBM 5           | 10:30 – 11:10   |
| KBM 6           | 11:10 – 11:50   |
| KBM 7           | 13:30 – 14:10   |
| KBM 8           | 14:10 – 14:50   |
| Idhofah         | 12:30 – 13:00   |
| Idhofah 2       | 15:30 – 16:00   |
| Belajar Malam   | 20:30 – 21:30   |

| ID    | Requirement                                                                                              |
| ----- | -------------------------------------------------------------------------------------------------------- |
| FR-24 | Setiap slot harus memiliki **Mata Pelajaran** (bisa lebih dari satu per slot, contoh: "Istima Kalam" atau "Matematika / IPA") |
| FR-25 | Setiap slot harus memiliki **Buku** (input manual teks bebas)                                            |
| FR-26 | Setiap slot harus memiliki **Pengajar** yang dipilih dari data guru terdaftar                            |

### 5.5 Modul Presensi

| ID    | Requirement                                                                                              |
| ----- | -------------------------------------------------------------------------------------------------------- |
| FR-27 | Status presensi yang tersedia: **H** (Hadir), **A** (Alpa), **S** (Sakit), **I** (Ijin), **T** (Tugas)  |
| FR-28 | Default status presensi untuk semua santri adalah **H** (Hadir)                                          |
| FR-29 | Presensi diisi per kelas per KBM (sesuai jadwal pelajaran hari itu)                                     |
| FR-30 | Waktu input presensi harus dibatasi sesuai jam pelajaran aktual (lihat tabel slot KBM di FR-23)          |
| FR-31 | Sistem harus menyediakan **rekap presensi** dengan filter: per kelas, per santri, per hari, per rentang tanggal |
| FR-32 | Setiap record presensi harus mencatat: `created_by`, `updated_by`, `deleted_by` beserta timestamp        |

### 5.6 Export & Cetak Laporan

| ID    | Requirement                                                                                                   |
| ----- | ------------------------------------------------------------------------------------------------------------- |
| FR-33 | Sistem harus mendukung **export rekap presensi ke Excel (.xlsx) dan PDF** dengan template khusus              |
| FR-34 | Format export presensi: header kelas & periode, kolom tanggal, baris per santri, cell berisi kode status (H/A/S/I/T), footer total per status |
| FR-35 | Sistem harus mendukung **export laporan perkembangan fisik santri ke PDF** (grafik tinggi & berat badan per bulan) |
| FR-36 | Sistem harus mendukung **export data santri dan data guru ke Excel (.xlsx)**                                  |
| FR-37 | Sistem harus mendukung **export laporan prestasi santri/guru ke PDF** (daftar prestasi + bukti)               |
| FR-38 | Sistem harus mendukung **export laporan pelanggaran santri/guru ke PDF** (daftar pelanggaran + bukti)         |
| FR-39 | Semua export laporan harus menyertakan header: nama sekolah, logo, tanggal cetak, dan periode data            |
| FR-40 | Export PDF harus siap cetak (print-friendly) dengan layout yang rapi dan profesional                          |

### 5.7 Audit Trail (Cross-Module)

| ID    | Requirement                                                                                                   |
| ----- | ------------------------------------------------------------------------------------------------------------- |
| FR-40 | Setiap operasi create, update, dan delete pada seluruh modul harus dicatat di audit log                       |
| FR-41 | Audit log harus mencatat: user_id, action (create/update/delete), tabel target, data sebelum & sesudah, timestamp |
| FR-42 | Admin harus bisa melihat audit log dengan filter berdasarkan user, modul, dan rentang tanggal                 |

---

## 6. Non-Functional Requirements

| ID    | Category       | Requirement                                                                        |
| ----- | -------------- | ---------------------------------------------------------------------------------- |
| NFR-1 | Performance    | Response time ≤ 500ms (p95) untuk halaman list dan form                            |
| NFR-2 | Performance    | Query rekap presensi per kelas per bulan harus selesai ≤ 3 detik                   |
| NFR-3 | Scalability    | Sistem harus mendukung minimal 500 santri dan 100 guru aktif                       |
| NFR-4 | Security       | Semua password di-hash dengan bcrypt                                               |
| NFR-5 | Security       | Proteksi CSRF pada semua form (Laravel default)                                    |
| NFR-6 | Security       | Upload file dibatasi maksimal 5MB, format: jpg, jpeg, png, pdf                     |
| NFR-7 | Availability   | Downtime ≤ 1 jam per bulan (99.86% uptime)                                        |
| NFR-8 | Usability      | UI harus responsive (desktop, tablet, mobile) dan mendukung browser modern         |
| NFR-9 | Backup         | Database harus di-backup otomatis minimal 1x per hari                              |
| NFR-10| Maintainability| Kode harus mengikuti Laravel best practices (Repository pattern, Form Request, dll)|

---

## 7. Technical Architecture & User Flow

Detail arsitektur teknis (tech stack), skema database, dan alur pengguna (user flow) dipisahkan ke file tersendiri:
👉 **[Architecture & User Flow Documentation](architecture.md)**
👉 **[Database Schema Documentation](database.md)**

---

---

## 9. Wireframe Descriptions

### 9.1 Dashboard Admin
- **Header**: Logo, nama sekolah, notifikasi, profil user
- **Sidebar**: Menu navigasi (Dashboard, Santri, Guru, Jadwal, Presensi, Audit Log)
- **Main Content**: 4 stat cards (Total Santri, Total Guru, Presensi Hari Ini %, Jumlah Kelas)
- **Charts**: Grafik presensi mingguan, distribusi santri per kelas

### 9.2 Dashboard Guru
- **Header**: Logo, nama guru, profil
- **Main Content**: Jadwal mengajar hari ini, quick-action button "Input Presensi"
- **Sidebar**: Menu (Dashboard, Jadwal Saya, Presensi)

### 9.3 Halaman Presensi
- **Layout**: Tabel dengan kolom Nomor, Nama Santri, dan radio button/dropdown status (H/A/S/I/T)
- **Default**: Semua baris default "H"
- **Action**: Tombol "Simpan Presensi" di bawah tabel

---

## 10. API Endpoints (Internal)

> Catatan: Jika menggunakan Livewire, endpoint ini menjadi Livewire component actions. Berikut endpoint jika menggunakan traditional controller.

| Method   | Endpoint                          | Deskripsi                        | Role  |
| -------- | --------------------------------- | -------------------------------- | ----- |
| `GET`    | `/dashboard`                      | Dashboard sesuai role            | All   |
| `GET`    | `/santri`                         | List santri (+ filter/search)    | Admin |
| `POST`   | `/santri`                         | Tambah santri baru               | Admin |
| `GET`    | `/santri/{id}`                    | Detail santri                    | All   |
| `PUT`    | `/santri/{id}`                    | Update data santri               | Admin |
| `DELETE` | `/santri/{id}`                    | Hapus santri (soft delete)       | Admin |
| `POST`   | `/santri/{id}/prestasi`           | Tambah prestasi santri           | Admin |
| `POST`   | `/santri/{id}/pelanggaran`        | Tambah pelanggaran santri        | Admin |
| `POST`   | `/santri/{id}/fisik`              | Tambah data perkembangan fisik   | Admin |
| `GET`    | `/guru`                           | List guru (+ filter)             | Admin |
| `POST`   | `/guru`                           | Tambah guru baru                 | Admin |
| `GET`    | `/guru/{id}`                      | Detail guru                      | Admin |
| `PUT`    | `/guru/{id}`                      | Update data guru                 | Admin |
| `DELETE` | `/guru/{id}`                      | Hapus guru (soft delete)         | Admin |
| `GET`    | `/jadwal`                         | List jadwal (filter per kelas)   | All   |
| `POST`   | `/jadwal`                         | Tambah slot jadwal               | Admin |
| `PUT`    | `/jadwal/{id}`                    | Update slot jadwal               | Admin |
| `DELETE` | `/jadwal/{id}`                    | Hapus slot jadwal                | Admin |
| `GET`    | `/presensi`                       | Halaman input presensi           | Guru  |
| `POST`   | `/presensi`                       | Simpan presensi batch            | Guru  |
| `GET`    | `/presensi/rekap`                 | Rekap presensi (multi-filter)    | Admin |
| `GET`    | `/audit-log`                      | Lihat audit log                  | Admin |

---

## 11. Risk Analysis

| #  | Risk                                                         | Impact   | Likelihood | Mitigation                                                                 |
| -- | ------------------------------------------------------------ | -------- | ---------- | -------------------------------------------------------------------------- |
| R1 | Guru enggan adopsi sistem baru                               | 🔴 High  | 🟡 Medium  | Training intensif, UX yang simple, default presensi "Hadir" untuk percepat |
| R2 | Data migration dari spreadsheet yang inconsistent            | 🟡 Medium| 🔴 High    | Buat migration script + validasi, cleaning data sebelum import             |
| R3 | Server down saat jam sibuk (presensi pagi)                   | 🔴 High  | 🟢 Low     | Server sizing yang tepat, queue untuk heavy operations                     |
| R4 | Upload file membebani storage                                | 🟡 Medium| 🟡 Medium  | Limit file 5MB, kompresi gambar, monitoring disk usage                     |
| R5 | Kesalahan input presensi setelah jam pelajaran               | 🟡 Medium| 🟡 Medium  | Pembatasan waktu input + override khusus Admin                             |
| R6 | Data breach / unauthorized access                            | 🔴 High  | 🟢 Low     | RBAC ketat, CSRF protection, password hashing, session management          |

---

## 12. Milestones & Phases

### Phase 1 — Foundation (Sprint 1-2)
- [ ] Setup project Laravel + database
- [ ] Autentikasi & RBAC (Admin, Guru)
- [ ] CRUD Data Santri (termasuk kelas KMI, umum, satuan pendidikan)
- [ ] CRUD Data Guru (termasuk bagian, status kepegawaian)

### Phase 2 — Core Features (Sprint 3-4)
- [ ] Modul Jadwal Pelajaran (CRUD + relasi ke Guru)
- [ ] Modul Presensi (input per kelas, default H, batasan waktu)
- [ ] Rekap presensi (filter per kelas, per santri, per hari, per range tanggal)
- [ ] Audit trail implementation

### Phase 3 — Sub-Modules (Sprint 5-6)
- [ ] Sub-modul Prestasi (Santri & Guru, polymorphic)
- [ ] Sub-modul Pelanggaran (Santri & Guru, polymorphic)
- [ ] Sub-modul Perkembangan Fisik Santri
- [ ] Dashboard dengan statistik & chart

### Phase 4 — Polish & Deploy (Sprint 7-8)
- [ ] UI/UX polishing & responsive testing
- [ ] Data migration dari spreadsheet existing
- [ ] User training & documentation
- [ ] Deployment ke production server
- [ ] Monitoring & bug fixes

---

## 13. Open Questions

| #  | Question                                                                              | Status       |
| -- | ------------------------------------------------------------------------------------- | ------------ |
| Q1 | Apakah data PSB (Penerimaan Santri Baru) yang dimaksud di ringkasan ada format baku?  | ❓ Open       |
| Q2 | Berapa jumlah kelas aktif saat ini?                                                   | ❓ Open       |
| Q3 | Apakah ada kebutuhan export data ke Excel/PDF?                                        | ✅ Ya, Excel & PDF dengan template khusus |
| Q4 | Jam pelajaran (KBM) mulai dan berakhir jam berapa? (untuk pembatasan waktu presensi)  | ✅ KBM 1: 07:00 s/d Belajar Malam: 21:30 |
| Q5 | Apakah Idhofah 1, Idhofah 2, dan Belajar Malam punya jam tetap atau fleksibel?       | ✅ Tetap (12:30-13:00, 15:30-16:00, 20:30-21:30) |
| Q6 | Hosting preference: VPS sendiri atau cloud (shared hosting)?                           | ✅ Hostinger  |
| Q7 | CSS Framework preference: Bootstrap 5 atau Tailwind CSS?                              | ✅ Tailwind CSS |
| Q8 | Apakah format laporan perkembangan santri perlu tanda tangan kepala sekolah / wali kelas? | ❓ Open       |
| Q9 | Apakah ada template laporan resmi yang sudah dipakai sebelumnya (selain jadwal)?       | ❓ Open       |

---

## 14. Appendix

### A. Daftar Mata Pelajaran
Istima', Kalam, Qiroah, Kitabah, Terjamah, Qowaid, IPA, IPS, Uslub, Matan

### B. Daftar Satuan Pendidikan
SPM Wustho, SPM Ulya, PKBM Armada, PKBM Rawa Cinde, MA Cokroaminoto

### C. Daftar Bagian Guru
KMI, Riayah, TU, IT, Sekretaris, Teknik, Unit Usaha, Multimedia

### D. Status Presensi
| Kode | Status |
| ---- | ------ |
| H    | Hadir  |
| A    | Alpa   |
| S    | Sakit  |
| I    | Ijin   |
| T    | Tugas  |

### E. Daftar Laporan yang Bisa Di-Export

| No | Laporan                        | Format          | Deskripsi                                                    |
| -- | ------------------------------ | --------------- | ------------------------------------------------------------ |
| 1  | Rekap Presensi                 | Excel (.xlsx), PDF | Per kelas/santri/periode, tabel status H/A/S/I/T + total    |
| 2  | Laporan Perkembangan Fisik     | PDF             | Grafik tinggi & berat badan santri per bulan                 |
| 3  | Laporan Prestasi Santri/Guru   | PDF             | Daftar prestasi lengkap dengan keterangan & bukti            |
| 4  | Laporan Pelanggaran Santri/Guru| PDF             | Daftar pelanggaran lengkap dengan keterangan & bukti         |
| 5  | Data Santri                    | Excel (.xlsx)   | Seluruh data santri dengan filter kelas/satuan pendidikan    |
| 6  | Data Guru                      | Excel (.xlsx)   | Seluruh data guru dengan filter bagian/status kepegawaian    |

### F. Deployment Notes (Hostinger)
- **Hosting**: Hostinger Shared/VPS Hosting
- **PHP Version**: 8.2+ (pastikan tersedia di panel Hostinger)
- **MySQL**: MySQL 8.0 (tersedia di Hostinger)
- **SSL**: Free SSL dari Hostinger
- **Deployment**: Via Git deploy atau FTP
- **Cron Jobs**: Gunakan fitur Cron Jobs Hostinger untuk scheduled tasks (backup, dll)
- **Storage**: Perhatikan limit disk space untuk upload file prestasi/pelanggaran
