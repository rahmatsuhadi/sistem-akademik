# 02: Schedule Filters & Teacher Authorization

**What to build:** Pengguna dapat memfilter daftar jadwal berdasarkan Hari dan Kelas melalui UI dropdown. Selain itu, sistem menerapkan otorisasi di mana tombol "Absen Sekarang" dinonaktifkan atau diganti dengan "Lihat Detail" jika Guru yang sedang login tidak bertindak sebagai pengampu pada jadwal tersebut (Admin bebas mengakses semuanya).

**Blocked by:** 01: Basic Schedule List Component

**Status:** completed

- [x] Buat komponen Livewire & rute terpisah `PresensiJadwalTable` (`/presensi`) khusus menu Presensi, terpisah dari Master Data `/jadwal`.
- [x] Filter dropdown untuk "Hari" dan "Kelas" berfungsi mengubah data di grid.
- [x] Logika otorisasi diimplementasikan untuk mengecek apakah user login (jika guru) adalah pengampu jadwal tersebut.
- [x] UI merespons otorisasi dengan menyembunyikan/menonaktifkan tombol absen untuk kelas yang tidak berhak diakses.

