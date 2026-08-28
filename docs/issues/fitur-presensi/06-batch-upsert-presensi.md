# 06: Batch Upsert Presensi di PresensiService

**What to build:** Refactor method `PresensiService::saveBatch()` agar menggunakan query bulk `upsert()` Eloquent alih-alih melakukan loop query `where()->first()` dan `save()` terpisah per santri.

**Blocked by:** None (can start immediately)

**Status:** ready-for-agent

- [x] Method `PresensiService::saveBatch()` memproses simpan/update status presensi massal dalam 1 query `upsert()`.
- [x] Timestamp `created_at`, `updated_at`, `created_by`, dan `updated_by` tercatat dengan akurat saat insert atau update.
- [x] Fitur simpan presensi di halaman `PresensiForm` berfungsi normal tanpa error constraint.
