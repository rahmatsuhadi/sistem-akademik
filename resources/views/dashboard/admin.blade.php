<x-app-layout>
    @php
        $totalSantri = \App\Models\Santri::count() ?: 0;
        $totalGuru = \App\Models\User::where('role', 'guru')->count() ?: 0;
    @endphp

    <div class="space-y-8">

        <!-- Header Info Periode Akademik -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-2 border-b border-paper-300">
            <div>
                <h2 class="text-xl font-bold text-emerald-950 tracking-tight">Ringkasan Akademik</h2>
                <p class="text-xs text-stone-600">Pusat kendali dan monitoring aktivitas kegiatan belajar mengajar.</p>
            </div>
            @if ($activeTahunAjaran ?? null)
                <div class="inline-flex items-center gap-2 self-start sm:self-auto px-3 py-1.5 bg-emerald-50 border border-emerald-300 text-emerald-900 rounded-lg text-xs font-medium">
                    <span class="w-2 h-2 rounded-full bg-emerald-600 animate-pulse"></span>
                    <span>Tahun Ajaran: <strong class="font-bold">{{ $activeTahunAjaran->tahun }}</strong> (Semester {{ ucfirst($activeTahunAjaran->semester) }})</span>
                </div>
            @else
                <a href="{{ route('tahun-ajaran.index') }}" wire:navigate class="inline-flex items-center gap-2 self-start sm:self-auto px-3 py-1.5 bg-amber-50 border border-amber-300 text-amber-900 rounded-lg text-xs font-semibold hover:bg-amber-100 transition">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                    <span>TA Belum Aktif — Klik untuk Konfigurasi</span>
                </a>
            @endif
        </div>

        <!-- (Manuscript Paper Bar) -->
        <section class="border-y border-paper-300 py-4 bg-white/50 backdrop-blur-xs  shadow-2xs">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-paper-300/80">
              
                <!-- Total Santri -->
                <div class="px-5 py-3 space-y-1">
                    <div class="flex items-center justify-between text-[11px] font-bold uppercase tracking-wider text-stone-500">
                        <span>Total Santri Aktif</span>
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-700"></span>
                    </div>
                    <div class="flex items-baseline gap-2">
                        <span class="text-3xl font-black text-emerald-850 tracking-tight">{{ number_format($totalSantri) }}</span>
                        <span class="text-xs font-semibold text-emerald-800">Santri</span>
                    </div>
                    {{-- <p class="text-[11px] text-stone-600 pt-0.5">Ula: 420 • Wustho: 512 • Ulya: 316</p> --}}
                </div>

                <!-- Presensi Halaqah -->
                <div class="px-5 py-3 space-y-1">
                    <div class="flex items-center justify-between text-[11px] font-bold uppercase tracking-wider text-stone-500">
                        <span>Presensi Halaqah Hari Ini</span>
                        <span class="w-1.5 h-1.5 rounded-full bg-brass-500"></span>
                    </div>
                    <div class="flex items-baseline gap-2">
                        <span class="text-3xl font-black text-emerald-850 tracking-tight">96.4%</span>
                        <span class="text-xs font-semibold text-brass-600">Terbuku</span>
                    </div>
                    {{-- <p class="text-[11px] text-stone-600 pt-0.5">1,203 Hadir • 45 Sakit/Izin</p> --}}
                </div>

                <!-- Capaian Tahfiz -->
                <div class="px-5 py-3 space-y-1">
                    <div class="flex items-center justify-between text-[11px] font-bold uppercase tracking-wider text-stone-500">
                        <span>Capaian Tahfiz Bulan Ini</span>
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                    </div>
                    <div class="flex items-baseline gap-2">
                        <span class="text-3xl font-black text-emerald-850 tracking-tight">+42</span>
                        <span class="text-xs font-semibold text-amber-700">Setoran</span>
                    </div>
                    {{-- <p class="text-[11px] text-amber-800 font-medium pt-0.5">Mumtaz & Syahadah Khatam</p> --}}
                </div>

                <!-- Tindakan Disiplin -->
                <div class="px-5 py-3 space-y-1">
                    <div class="flex items-center justify-between text-[11px] font-bold uppercase tracking-wider text-stone-500">
                        <span>Perlu Tindakan Disiplin</span>
                        <span class="w-1.5 h-1.5 rounded-full bg-red-600 "></span>
                    </div>
                    <div class="flex items-baseline gap-2">
                        <span class="text-3xl font-black text-red-700 tracking-tight">3</span>
                        <span class="text-xs font-semibold text-red-600">Catatan</span>
                    </div>
                    {{-- <p class="text-[11px] text-red-600 font-medium pt-0.5">2 Keterlambatan • 1 Perizinan</p> --}}
                </div>

            </div>
        </section>

        <!-- MAIN LAYOUT:-->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- Presensi  -->
            <div class="lg:col-span-8 space-y-8">

                <!-- Section: Presensi -->
                <div class="space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-2 border-b-2 border-emerald-850/20">
                        <div>
                            <h3 class="text-lg font-bold text-emerald-850 tracking-tight flex items-center gap-2">
                                <span>Presensi Halaqah & Kajian Kitab Kuning</span>
                            </h3>
                            <p class="text-xs text-stone-500">Status kehadiran real-time per kelas & sesi mengajar asatidz</p>
                        </div>
                        <span class="self-start sm:self-auto text-xs bg-emerald-850 text-paper-100 px-3 py-1 font-mono font-bold tracking-wider rounded border border-brass-500/30">
                            Sesi Pagi (06.30 - 08.00)
                        </span>
                    </div>

                    <!-- Timetable List -->
                    <div class="divide-y divide-paper-300 border-t border-b border-paper-300 bg-white/40 rounded-xl overflow-hidden shadow-2xs">
                      
                        <!-- Row 1 -->
                        <div class="py-3.5 px-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-white/80 transition">
                            <div class="space-y-0.5 min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                                    <h4 class="font-bold text-sm text-emerald-850 truncate">Kelas Ula A (Tahfiz 1)</h4>
                                    <span class="text-xs font-bold px-2 py-0.5  text-emerald-800 ">Lengkap (30/30)</span>
                                </div>
                                <p class="text-xs text-stone-500 pl-4">Ust. Ahmad Syauqi • Ruang Al-Ghazali</p>
                            </div>

                            <div class="flex items-center gap-4 shrink-0 pl-4 sm:pl-0">
                                <div class="w-32 bg-paper-200 h-2 rounded-full overflow-hidden hidden sm:block">
                                    <div class="bg-emerald-850 h-full rounded-full" style="width: 100%"></div>
                                </div>
                                <span class="text-xs font-mono font-bold text-emerald-850 w-12 text-right">100%</span>
                                <a href="#" wire:navigate class="text-xs text-brass-600 hover:text-brass-500 font-bold border-b border-brass-600">Lihat Log</a>
                            </div>
                        </div>

                        <!-- Row 2 -->
                        <div class="py-3.5 px-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-white/80 transition">
                            <div class="space-y-0.5 min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-brass-500"></span>
                                    <h4 class="font-bold text-sm text-emerald-850 truncate">Kelas Wustho B (Nahwu)</h4>
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-amber-100 text-amber-800 border border-amber-300">2 Izin (28/30)</span>
                                </div>
                                <p class="text-xs text-stone-500 pl-4">Ust. Mansur Al-Baghdadi • Ruang Ibn Sina</p>
                            </div>

                            <div class="flex items-center gap-4 shrink-0 pl-4 sm:pl-0">
                                <div class="w-32 bg-paper-200 h-2 rounded-full overflow-hidden hidden sm:block">
                                    <div class="bg-brass-500 h-full rounded-full" style="width: 93.3%"></div>
                                </div>
                                <span class="text-xs font-mono font-bold text-emerald-850 w-12 text-right">93.3%</span>
                                <a href="#" wire:navigate class="text-xs text-brass-600 hover:text-brass-500 font-bold border-b border-brass-600">Lihat Log</a>
                            </div>
                        </div>

                        <!-- Row 3 -->
                        <div class="py-3.5 px-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-white/80 transition">
                            <div class="space-y-0.5 min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                                    <h4 class="font-bold text-sm text-emerald-850 truncate">Kelas Ulya C (Hadits Bulughul Maram)</h4>
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 border border-emerald-300">Lengkap (35/35)</span>
                                </div>
                                <p class="text-xs text-stone-500 pl-4">KH. Zarkasyi • Aula Utama Pesantren</p>
                            </div>

                            <div class="flex items-center gap-4 shrink-0 pl-4 sm:pl-0">
                                <div class="w-32 bg-paper-200 h-2 rounded-full overflow-hidden hidden sm:block">
                                    <div class="bg-emerald-850 h-full rounded-full" style="width: 100%"></div>
                                </div>
                                <span class="text-xs font-mono font-bold text-emerald-850 w-12 text-right">100%</span>
                                <a href="#" wire:navigate class="text-xs text-brass-600 hover:text-brass-500 font-bold border-b border-brass-600">Lihat Log</a>
                            </div>
                        </div>

                        <!-- Row 4 -->
                        <div class="py-3.5 px-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-white/80 transition">
                            <div class="space-y-0.5 min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-blue-600 animate-pulse"></span>
                                    <h4 class="font-bold text-sm text-emerald-850 truncate">Halaqah Sore (Dirasah Arabiyah)</h4>
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-blue-100 text-blue-800 border border-blue-300">Berlangsung</span>
                                </div>
                                <p class="text-xs text-stone-500 pl-4">Ust. Farhan Siddiq • Ruang Az-Zahrawi</p>
                            </div>

                            <div class="flex items-center gap-4 shrink-0 pl-4 sm:pl-0">
                                <div class="w-32 bg-paper-200 h-2 rounded-full overflow-hidden hidden sm:block">
                                    <div class="bg-blue-600 h-full rounded-full" style="width: 75%"></div>
                                </div>
                                <span class="text-xs font-mono font-bold text-blue-700 w-12 text-right">Proses</span>
                                <a href="#" wire:navigate class="text-xs text-emerald-850 font-extrabold bg-brass-400 hover:bg-brass-500 px-3 py-1 rounded shadow-xs transition">Absen Now</a>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Section: Agenda Akademik & Imtihan Terdekat -->
                {{-- <div class="space-y-4 pt-2">
                    <div class="flex items-center justify-between pb-2 border-b border-paper-300">
                        <h4 class="font-bold text-emerald-850 text-sm tracking-wide uppercase font-mono">Agenda Imtihan & Akademik Terdekat</h4>
                        <span class="text-xs text-stone-500">Tahun Ajaran 1448 H</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                      
                        <div class="p-4 bg-white/60 border-l-2 border-brass-500 space-y-1 rounded-r-lg shadow-2xs">
                            <span class="text-[10px] font-mono font-bold text-brass-600 tracking-wider">15 SAFAR 1448 H</span>
                            <h5 class="font-bold text-emerald-850 text-sm">Imtihan Syafahi (Lisan)</h5>
                            <p class="text-xs text-stone-600">Ujian Setoran Hafalan Kitab & Al-Qur'an 30 Juz</p>
                        </div>

                        <div class="p-4 bg-white/60 border-l-2 border-emerald-850 space-y-1 rounded-r-lg shadow-2xs">
                            <span class="text-[10px] font-mono font-bold text-emerald-800 tracking-wider">01 RABIUL AWAL H</span>
                            <h5 class="font-bold text-emerald-850 text-sm">Ujian Tahriri (Tulis)</h5>
                            <p class="text-xs text-stone-600">Evaluasi Dirasah Islamiyah & Grammatika Nahwu</p>
                        </div>

                        <div class="p-4 bg-white/60 border-l-2 border-amber-600 space-y-1 rounded-r-lg shadow-2xs">
                            <span class="text-[10px] font-mono font-bold text-amber-700 tracking-wider">20 RABIUL AWAL H</span>
                            <h5 class="font-bold text-emerald-850 text-sm">Musabaqah Hifzil Qur'an</h5>
                            <p class="text-xs text-stone-600">Perlombaan MHQ & Syarhil Qur'an Antar Asrama</p>
                        </div>

                    </div>
                </div> --}}

            </div>

            <!-- RIGHT AREA (4 cols): Vertical Manuscript Journal (Live Stream Disiplin) -->
            <div class="lg:col-span-4 space-y-4">
              
                <div class="flex items-center justify-between pb-2 border-b-2 border-emerald-850/20">
                    <h3 class="text-base font-bold text-emerald-850 tracking-tight flex items-center gap-2">
                        <span>Jurnal Disiplin & Prestasi</span>
                    </h3>
                </div>

                <!-- Vertical Continuous Timeline -->
                <div class="relative pl-6 border-l-2 border-brass-500/40 space-y-6 py-2">
                
                    <!-- Event 1 -->
                    <div class="relative group">
                        <div class="absolute -left-[31px] top-0.5 w-4 h-4 rounded-full bg-emerald-850 border-2 border-paper-100 flex items-center justify-center">
                            <div class="w-1.5 h-1.5 rounded-full bg-brass-400"></div>
                        </div>
                  
                        <div class="space-y-1">
                            <div class="flex items-center justify-between">
                                <p class="text-xs font-bold text-emerald-850">M. Rayhan (NISN 20260401)</p>
                                <span class="text-[10px] text-stone-500 font-mono">10m lalu</span>
                            </div>
                            <p class="text-xs text-stone-700">Setoran Hafalan Juz 30 (Kategori Mumtaz)</p>
                        </div>
                    </div>

                    <!-- Event 2 -->
                    <div class="relative group">
                        <div class="absolute -left-[31px] top-0.5 w-4 h-4 rounded-full bg-red-600 border-2 border-paper-100 flex items-center justify-center">
                            <div class="w-1.5 h-1.5 rounded-full bg-white"></div>
                        </div>
                  
                        <div class="space-y-1">
                            <div class="flex items-center justify-between">
                                <p class="text-xs font-bold text-red-900">Ahmad Fauzi (NISN 20260112)</p>
                                <span class="text-[10px] text-stone-500 font-mono">35m lalu</span>
                            </div>
                            <p class="text-xs text-stone-700">Terlambat Jamaah Subuh (Kategori Ringan)</p>
                        </div>
                    </div>

                    <!-- Event 3 -->
                    <div class="relative group">
                        <div class="absolute -left-[31px] top-0.5 w-4 h-4 rounded-full bg-brass-500 border-2 border-paper-100 flex items-center justify-center">
                            <div class="w-1.5 h-1.5 rounded-full bg-emerald-950"></div>
                        </div>
                  
                        <div class="space-y-1">
                            <div class="flex items-center justify-between">
                                <p class="text-xs font-bold text-emerald-850">Zubair bin Awwam (NISN 20260330)</p>
                                <span class="text-[10px] text-stone-500 font-mono">1j lalu</span>
                            </div>
                            <p class="text-xs text-stone-700">Izin Berobat (Kembali esok pkl 17.00)</p>
                            
                        </div>
                    </div>

                </div>

                <!-- Button Link to Directory -->
                <div class="pt-4 border-t border-paper-300">
                    <a href="{{ route('santri.index') }}" wire:navigate class="w-full py-2.5 bg-emerald-850 hover:bg-emerald-900 text-brass-400 font-bold text-xs rounded-lg transition flex items-center justify-center gap-2 shadow-xs">
                        <span>Buka Selengkapnya</span>
                        <x-heroicon-o-arrow-right class="w-4 h-4" />
                    </a>
                </div>

            </div>

        </div>

    </div>
</x-app-layout>

