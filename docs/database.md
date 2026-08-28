# 🗄️ Database Schema — Sistem Akademik

| Field           | Detail                                       |
| --------------- | -------------------------------------------- |
| **Nama Produk** | Sistem Akademik (Sistem Akademik Pesantren) |
| **Versi**       | 1.0                                          |
| **Database**    | MySQL 8.0                                    |
| **Tanggal**     | 9 Agustus 2026                               |

---

## 1. High-Level ERD (Entity Relationship Diagram)

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email
        string password
        enum role "admin, guru"
        timestamps created_at
    }

    SANTRI {
        bigint id PK
        string nis UK
        string nama
        string tempat_lahir
        date tanggal_lahir
        text alamat
        string foto
        enum kelas_kmi "1,2,3,4,5,6"
        enum kelas_umum "7,8,9,10,11,12,Kuliah"
        string satuan_pendidikan
        timestamps created_at
    }

    GURU {
        bigint id PK
        bigint user_id FK
        string nip UK
        string nama
        string tempat_lahir
        date tanggal_lahir
        text alamat
        string foto
        string kontak
        string pendidikan
        enum status_kepegawaian "Pengabdian,Kontrak,Tetap"
        enum status_pernikahan "Lajang,Menikah,Duda,Janda"
        string bagian
        timestamps created_at
    }

    PRESTASI {
        bigint id PK
        string prestasi_able_type
        bigint prestasi_able_id
        date tanggal
        string prestasi
        text keterangan
        string file_upload
        timestamps created_at
    }

    PELANGGARAN {
        bigint id PK
        string pelanggaran_able_type
        bigint pelanggaran_able_id
        date tanggal
        string pelanggaran
        text keterangan
        string file_upload
        timestamps created_at
    }

    PERKEMBANGAN_FISIK {
        bigint id PK
        bigint santri_id FK
        int bulan
        int tahun
        decimal tinggi_badan
        decimal berat_badan
        decimal bmi
        enum status_gizi "Kurus,Normal,Overweight,Obesitas"
        timestamps created_at
    }

    JADWAL {
        bigint id PK
        bigint kelas_id FK
        enum hari "Senin,Selasa,Rabu,Kamis,Jumat,Sabtu"
        string kbm_ke "KBM1-8,Idhofah,Idhofah2,BelajarMalam"
        time jam_mulai
        time jam_selesai
        string mata_pelajaran
        string buku
        bigint guru_id FK
        timestamps created_at
    }

    PRESENSI {
        bigint id PK
        bigint santri_id FK
        bigint jadwal_id FK
        date tanggal
        enum status "H,A,S,I,T"
        bigint created_by FK
        bigint updated_by FK
        bigint deleted_by FK
        timestamps created_at
        softDeletes deleted_at
    }

    AUDIT_LOG {
        bigint id PK
        bigint user_id FK
        string action
        string auditable_type
        bigint auditable_id
        json old_values
        json new_values
        timestamps created_at
    }

    USERS ||--o| GURU : "has profile"
    SANTRI ||--o{ PRESTASI : "has many"
    SANTRI ||--o{ PELANGGARAN : "has many"
    SANTRI ||--o{ PERKEMBANGAN_FISIK : "has many"
    SANTRI ||--o{ PRESENSI : "has many"
    GURU ||--o{ PRESTASI : "has many"
    GURU ||--o{ PELANGGARAN : "has many"
    GURU ||--o{ JADWAL : "teaches"
    JADWAL ||--o{ PRESENSI : "has many"
    USERS ||--o{ AUDIT_LOG : "performed by"
```

---

## 2. Structural & Relational Notes

1. **Polymorphic Relations** — Tabel `prestasi` dan `pelanggaran` menggunakan polymorphic relation (`*_able_type`, `*_able_id`) agar bisa digunakan baik oleh Santri maupun Guru tanpa perlu duplikasi tabel.
2. **Soft Deletes** — Modul presensi menggunakan soft delete (`deleted_at`, `deleted_by`) agar record presensi yang terhapus/dibatalkan tetap tercatat dalam histori audit.
3. **Audit Trail** — Tabel `audit_log` digunakan untuk mencatat detail perubahan data (siapa yang mengubah, tindakan apa, serta komparasi `old_values` & `new_values`).
