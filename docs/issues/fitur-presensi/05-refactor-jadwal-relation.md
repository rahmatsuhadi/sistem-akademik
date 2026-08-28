# 05: Refactor Model Relasi Jadwal & Eliminasi N+1 Query

**What to build:** Refactor relasi `Jadwal` -> `Kelas` dan perbaiki accessor `getNamaKelasFormattedAttribute` agar tidak menjalankan query SQL tambahan per-row saat rendering daftar jadwal.

**Blocked by:** None (can start immediately)

**Status:** ready-for-agent

- [x] Relasi `Jadwal` dengan `Kelas` diubah/dioptimasi agar mendukung eager loading yang bersih tanpa N+1 query.
- [x] Accessor `getNamaKelasFormattedAttribute` pada `Jadwal` tidak melakukan query DB manual (`$this->kelases()->with('kelas')->get()`) ketika dipanggil.
- [x] Seluruh halaman yang menampilkan tabel `Jadwal` tetap menampilkan format nama kelas dengan benar.
