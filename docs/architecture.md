# 🏗️ Technical Architecture & System Flow — Sistem Akademik

| Field           | Detail                                       |
| --------------- | -------------------------------------------- |
| **Nama Produk** | Sistem Akademik (Sistem Akademik Pesantren) |
| **Versi**       | 1.0                                          |
| **Tanggal**     | 9 Agustus 2026                               |

---

## 1. Tech Stack

| Layer          | Technology                                |
| -------------- | ----------------------------------------- |
| Backend        | Laravel 11.x (PHP 8.2+)                  |
| Database       | MySQL 8.0                                |
| Frontend       | Blade Templates + Livewire / Alpine.js   |
| CSS Framework  | Tailwind CSS 3.x                         |
| Authentication | Laravel Breeze (Tailwind-based)           |
| File Storage   | Laravel Filesystem (local disk)           |
| Export         | Maatwebsite/Laravel-Excel + DomPDF       |
| Server         | Hostinger VPS (Nginx + PHP-FPM)          |

---

## 2. Database Schema Reference

Detail skema database lengkap dan ERD (Entity Relationship Diagram) tersimpan di dokumen khusus:
👉 **[Database Schema Documentation](database.md)**

---

## 3. User Flows

### 3.1 Flow Presensi (Guru)

```mermaid
flowchart TD
    A[Guru Login] --> B[Dashboard Guru]
    B --> C[Lihat Jadwal Hari Ini]
    C --> D[Pilih Kelas & KBM]
    D --> E[Halaman Presensi]
    E --> F["Semua santri default: H (Hadir)"]
    F --> G[Ubah status santri yang tidak hadir]
    G --> H[Klik Simpan]
    H --> I[Sistem catat presensi + audit log]
    I --> J[Redirect ke Dashboard]
```

### 3.2 Flow Manajemen Data Santri (Admin)

```mermaid
flowchart TD
    A[Admin Login] --> B[Dashboard Admin]
    B --> C[Menu Data Santri]
    C --> D{Aksi?}
    D -->|Tambah| E[Form Input Santri Baru]
    D -->|Edit| F[Form Edit Santri]
    D -->|Lihat| G[Detail Santri]
    D -->|Cari| H[Filter & Search]
    E --> I[Simpan + Audit Log]
    F --> I
    G --> J[Tab: Prestasi / Pelanggaran / Fisik]
    J --> K[CRUD Sub-modul]
    K --> I
```
