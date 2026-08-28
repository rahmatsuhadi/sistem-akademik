# 08: Dekonstruksi Logika Otorisasi ke Laravel Policy

**What to build:** Pindahkan logic verifikasi otorisasi `canUserAbsen` dari Livewire component `PresensiJadwalTable` ke `Laravel Policy` atau method domain pada `User` model.

**Blocked by:** 05: Refactor Model Relasi Jadwal & Eliminasi N+1 Query

**Status:** ready-for-agent

- [x] Method `canUserAbsen` di `PresensiJadwalTable` direfactor menggunakan `Gate` / `Policy` Laravel (misal `JadwalPolicy@absen`).
- [x] Otorisasi untuk Admin, Guru Pengampu, dan Wali Kelas ter-cover dengan rapi pada Policy.
- [x] Komponen Livewire `PresensiJadwalTable` hanya memanggil `$this->authorize('absen', $jadwal)` atau `auth()->user()->can('absen', $jadwal)`.
