# 09: Perbaikan Activity Log pada Batch Save (Presensi & Perkembangan Fisik)

**What to build:** Refactor pemanggilan `auditLog()` di `PresensiService::saveBatch()` dan `PerkembanganFisikService::saveBulk()` agar dapat membedakan aksi `BULK_CREATE` vs `BULK_UPDATE` serta mencatat jumlah santri yang benar-benar diperbarui.

**Blocked by:** None (can start immediately)

**Status:** ready-for-agent

- [x] Lakukan pre-check data existing sebelum `upsert()` di `PresensiService::saveBatch()` dan `PerkembanganFisikService::saveBulk()`.
- [x] Gunakan `AuditAction::BULK_CREATE` jika data awal belum ada, dengan format deskripsi: `"Presensi/Perkembangan fisik ... tercatat ({total_santri} santri tercatat)"`.
- [x] Gunakan `AuditAction::BULK_UPDATE` jika data awal sudah ada, dengan format deskripsi: `"Memperbarui presensi/perkembangan fisik ... ({updated_count} santri diperbarui)"` (di mana `updated_count` adalah jumlah santri yang datanya benar-benar berubah/di-update).
- [x] Pastikan tidak ada log unnecessary jika `updated_count` bernilai 0 pada saat update.
