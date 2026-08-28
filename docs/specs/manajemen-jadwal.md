# Spesifikasi Fitur: Manajemen Jadwal Pelajaran

## 1. Ringkasan
Fitur untuk mengelola jadwal pelajaran secara efisien. Jadwal disusun berdasarkan slot waktu KBM (Kegiatan Belajar Mengajar) yang berlaku di sistem.

## 2. Struktur Tampilan (UI)
- **Komponen Utama**: `Livewire\Jadwal\JadwalTable`
- **Navigasi Hari**: Berupa sistem Tab (Senin - Minggu) di atas tabel.
- **Tampilan Data**: Tabel jadwal untuk *satu kelas spesifik* yang sedang dipilih.
- **Kolom Tabel**:
  - Jam (Diambil dari relasi `Kbm`)
  - Mata Pelajaran
  - Pengajar (Relasi ke `Guru` atau input manual)
  - Buku rujukan
  - Aksi (Edit, Hapus)
- **Pencarian & Filter**: 
  - Input pencarian (mencari berdasar nama mata pelajaran atau nama pengajar).
  - Dropdown filter Kelas.
- **Form Input**: Menggunakan sistem Modal bawaan project (AlpineJS/Livewire), tidak menggunakan halaman baru.

## 3. Logika & Perilaku Sistem
- **State Awal**: Jika pengguna pertama kali membuka halaman dan belum memilih kelas, sistem akan secara otomatis memuat dan menampilkan jadwal untuk *kelas pertama* yang ada di database.
- **Konflik Slot KBM**: Saat menyimpan jadwal, jika slot waktu (jam KBM) di hari dan kelas tersebut sudah terisi, sistem akan *menimpa (overwrite)* jadwal yang lama. Hal ini ditujukan untuk efisiensi admin agar tidak terblokir oleh validasi.

## 4. Struktur Database (Relasi)
Fitur ini berinteraksi dengan tabel/model berikut:
- **Kbm**: Menyimpan slot waktu/jam mengajar (id, nama, jam_mulai, jam_selesai).
- **Jadwal**: Menyimpan detail jadwal (kbm_id, hari, mata_pelajaran, buku, guru_id, pengajar_label).
- **JadwalKelas**: Tabel pivot yang menghubungkan Jadwal dengan Kelas.
- **Guru**: Menyimpan data guru/pengajar.
- **Kelas**: Menyimpan data kelas.
