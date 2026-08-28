# 04: Attendance Batch Save to Database

**What to build:** Fungsionalitas untuk menyimpan data presensi dari halaman input ke database. Saat tombol "Simpan Data Presensi" ditekan, semua status H/S/I/A dari daftar santri disave atau diupdate ke tabel `presensi` dalam satu transaksi yang efisien (batch save), disertai notifikasi sukses.

**Blocked by:** 03: Attendance Input Page (UI & Load Data)

**Status:** completed

- [x] Tombol "Simpan Data Presensi" memicu aksi penyimpanan di Livewire.
- [x] Data presensi seluruh santri berhasil di-insert secara batch ke tabel `presensi`.
- [x] Jika data hari itu sudah ada, sistem melakukan update (bukan duplikat insert) ke tabel `presensi`.
- [x] Menampilkan pesan/notifikasi sukses di layar setelah berhasil disimpan.

