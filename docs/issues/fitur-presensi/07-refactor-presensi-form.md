# 07: Refactor PresensiForm Component & Service Integration

**What to build:** Konsolidasikan query di `PresensiForm` untuk sepenuhnya memanfaatkan `PresensiService` dan hapus hardcoded fallback User ID untuk aspek keamanan.

**Blocked by:** 06: Batch Upsert Presensi di PresensiService

**Status:** ready-for-agent

- [x] Logic pengambil data santri & status existing pada `PresensiForm::mount()` menggunakan `PresensiService`.
- [x] Menghapus fallback user ID hardcoded (`auth()->id() ?? 1`) pada method `save()`.
- [x] Memastikan exception/unauthorized dilempar jika user tidak terautentikasi saat menyimpan.
