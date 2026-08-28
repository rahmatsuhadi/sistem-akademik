# 03: Attendance Input Page (UI & Load Data)

**What to build:** Halaman input presensi berbasis Livewire yang menampilkan header info kelas/jadwal dan daftar santri di kelas tersebut. Sistem secara cerdas memuat data: jika presensi hari ini belum ada, semua santri diset ke default 'Hadir' (H). Jika sudah ada, muat data sebelumnya dari database agar bisa diedit. UI tombol H/S/I/A bersifat interaktif.

**Blocked by:** 02: Schedule Filters & Teacher Authorization

**Status:** completed

- [x] Komponen Livewire halaman presensi berhasil dibuat dengan rute yang sesuai (menerima ID jadwal).
- [x] UI header menampilkan info yang benar (Mapel, Kelas, Jam, Guru).
- [x] UI daftar santri sesuai dengan desain, memiliki tombol toggle H, S, I, A.
- [x] Saat halaman dimuat, status kehadiran tiap santri mengikuti data di DB (jika sudah disave sebelumnya hari itu) atau default 'H'.

