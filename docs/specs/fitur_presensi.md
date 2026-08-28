# Fitur Presensi Harian Santri

## Problem Statement
Guru membutuhkan cara yang efisien untuk mencatat dan memantau kehadiran santri di setiap jadwal mata pelajaran secara digital, menggantikan pencatatan manual. Admin juga membutuhkan visibilitas menyeluruh terhadap kehadiran santri di seluruh sekolah.

## Solution
Sistem presensi terintegrasi dalam SIAKAD di mana admin dapat melihat semua jadwal dan mengelola presensi, sementara guru dapat melihat jadwal seluruh sekolah namun hanya memiliki akses untuk mengisi/mengedit presensi pada kelas yang diampunya. Status jadwal (Sedang Berlangsung, Selesai, Akan Datang) dihitung otomatis berdasarkan jam sistem. Guru dapat mengisi status kehadiran (Hadir, Sakit, Izin, Alpa) yang dapat diedit kembali pada hari yang sama.

## User Stories
1. Sebagai Admin, saya ingin melihat daftar seluruh jadwal kelas hari ini, agar saya bisa memantau kelas mana saja yang sedang berjalan.
2. Sebagai Admin, saya ingin bisa mengedit data presensi semua kelas, agar saya bisa memperbaiki kesalahan input atau menangani kasus khusus.
3. Sebagai Guru, saya ingin melihat seluruh jadwal kelas, agar saya mengetahui jadwal sekolah secara umum.
4. Sebagai Guru, saya ingin tombol "Absen Sekarang" hanya aktif pada jadwal yang saya ampu, agar saya tidak salah mengisi presensi kelas lain.
5. Sebagai Guru, saya ingin melihat status jadwal (Sedang Berlangsung, Selesai, Akan Datang) secara otomatis, agar saya tahu kelas mana yang harus segera diisi presensinya.
6. Sebagai Guru, saya ingin mencari nama atau NIS santri di halaman presensi, agar saya bisa cepat menemukan santri tertentu.
7. Sebagai Guru, saya ingin status kehadiran default adalah "Hadir" (H), agar mempercepat proses pengisian jika sebagian besar santri hadir.
8. Sebagai Guru, saya ingin bisa mengubah data presensi yang sudah disimpan di hari yang sama, agar saya bisa mengoreksi jika ada kesalahan atau perubahan status kehadiran santri di tengah pelajaran.
9. Sebagai Guru, saya ingin menyimpan semua data presensi kelas dalam satu kali klik (batch save), agar prosesnya cepat dan efisien.

## Implementation Decisions
- **Modules**: `Presensi` (Livewire Component), `Jadwal` (Livewire Component)
- Halaman List Jadwal dibangun dengan Livewire, menampilkan grid card jadwal harian. Terdapat filter dropdown untuk Hari dan Kelas.
- Halaman Input Presensi dibangun dengan Livewire, menampilkan daftar santri berdasarkan relasi kelas dari jadwal.
- Penentuan status jadwal (Sedang Berlangsung, dll) dihitung di tingkat model (Accessor) dengan membandingkan `now()` (jam sistem) dengan `jam_mulai` dan `jam_selesai` dari tabel `jadwal`.
- Saat guru membuka halaman input presensi, sistem akan memuat data dari tabel `presensi` jika sudah ada record untuk jadwal dan tanggal tersebut (Mode Edit). Jika belum, sistem memuat daftar santri default dengan status 'H' (Mode Create).
- Penyimpanan dilakukan secara batch insert/update saat tombol "Simpan Data Presensi" ditekan.
- Pembatasan akses guru di-handle di tingkat Controller/Service dan direfleksikan di UI (menonaktifkan tombol atau menyembunyikan link jika bukan pengampu jadwal).

## Testing Decisions
- **Testing Seams**: 
  - Unit test pada method service untuk mengecekan otorisasi guru terhadap jadwal.
  - Unit test pada kalkulasi status waktu jadwal di model.
  - Feature test (Livewire) untuk memastikan data tersimpan secara batch dan filter pencarian bekerja dengan baik.
- **Good Test**: Fokus pada fungsionalitas (apakah status tersimpan ke DB, apakah otorisasi dicegah dengan benar) bukan pada detail markup HTML.

## Out of Scope
- Notifikasi otomatis ke orang tua santri.
- Integrasi mesin presensi fingerprint atau barcode.
- Halaman rekap bulanan/semester (fokus pada pencatatan harian).

## Further Notes
- Implementasi frontend akan sepenuhnya mengacu pada 2 mockup desain yang telah diberikan (menggunakan Tailwind CSS & gaya Manuscript/High Contrast).
