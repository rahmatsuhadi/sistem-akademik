

- Pengembagan menggunka laravel sail
- DILARANG KERAS memanggil Eloquent Model secara langsung di Controller atau Livewire - Component (contoh dilarang: `Santri::where(...)`, `Santri::create(...)`, `Santri::all()`).
- Terapkan separation of concerns dengan alur:
   * Livewire / Controller (Menangani HTTP/UI state, panggil Service)
   * Service Class (Menangani logika bisnis DAN query Eloquent ke Database)
- Komponen Livewire/Controller HANYA boleh memanggil method yang ada di Service Class.
- Manfaatkan Eloquent Local Scopes di dalam Model jika ada query yang sering digunakan ulang oleh Service.
- Gunakan Dependency Injection pada method/constructor untuk memasukkan Service Class.