<div class="space-y-6">

    @if (session()->has('message'))
        <div class="flex items-center gap-3 p-4 bg-primary-container/10 border border-primary/30 text-on-surface rounded-lg">
            <div class="w-7 h-7 rounded-full bg-primary text-on-primary-container flex items-center justify-center shrink-0 shadow-xs">
                <x-heroicon-o-check class="w-4 h-4" />
            </div>
            <p class="text-xs font-bold">{{ session('message') }}</p>
        </div>
    @endif

    <div class="space-y-4">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 pb-4 border-b-2 border-primary">
            <div>
                <h3 class="text-xl sm:text-2xl font-black text-primary tracking-tight">Presensi Santri per Jadwal</h3>
                <p class="text-xs text-on-surface-variant/80 mt-1">Pilih jadwal pelajaran untuk mengisi atau melihat presensi kelas</p>
            </div>
        </div>

        <!-- Filter Toolbar -->
        <div class="bg-white border border-outline/70 border-l-4 border-l-primary rounded-r-xl rounded-l-sm p-4 sm:p-5 space-y-4">
            
            <!-- Top Section: Search Bar -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-primary/70">
                        <x-heroicon-o-magnifying-glass class="w-4 h-4" />
                    </div>
                    <x-input 
                        type="text" 
                        wire:model.live.debounce.300ms="search" 
                        placeholder="Cari jadwal, mata pelajaran, atau pengajar..." 
                        class="pl-10"
                    />
                </div>

                @if ($search || $selectedKelasId)
                    <button 
                        type="button" 
                        wire:click="resetFilters" 
                        class="inline-flex items-center justify-center gap-1.5 px-3 py-2.5 text-xs font-bold text-red-700 hover:text-red-800 cursor-pointer"
                    >
                        <x-heroicon-o-x-mark class="w-3.5 h-3.5" />
                        <span>Reset Filter</span>
                    </button>
                @endif
            </div>

            <!-- Bottom Section: Filter Dropdowns -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-3 border-t border-outline/40">
                <div class="space-y-1">
                    <label class="block font-extrabold uppercase tracking-wider text-primary text-xs">Pilih Kelas</label>
                    <x-select wire:model.live="selectedKelasId">
                        <option value="">Semua Kelas</option>
                        @foreach ($kelases as $k)
                            <option value="{{ $k->id }}">
                                {{ str_starts_with($k->nama, 'Kelas') ? $k->nama : 'Kelas ' . $k->nama }}
                            </option>
                        @endforeach
                    </x-select>
                </div>
            </div>

        </div>
    </div>

    <div class="flex flex-wrap items-center gap-2 border-b border-outline/80 pb-2">
        @foreach ($listHari as $hari)
            <button type="button"
                    wire:click="setHari('{{ $hari }}')"
                    class="px-4.5 py-2.5 text-sm sm:text-base font-extrabold border-b-2 transition-all cursor-pointer rounded-t-md {{ $activeHari === $hari ? 'border-primary text-primary bg-primary/5' : 'border-transparent text-on-surface-variant hover:text-primary hover:border-primary/40 hover:bg-surface-bright' }}">
                {{ $hari }}
            </button>
        @endforeach
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse ($jadwals as $jadwal)
            @php
                $status = $jadwal->status_waktu;
                $canAbsen = $this->canUserAbsen($jadwal);
                $badgeStyle = match($status) {
                    'SEDANG BERLANGSUNG' => 'bg-amber-500/10 text-amber-900 border-amber-500/30',
                    'SELESAI' => 'bg-surface-dim text-on-surface-variant/70 border-outline/60',
                    default => 'bg-primary-container/20 text-primary border-primary/30',
                };
                $dotStyle = match($status) {
                    'SEDANG BERLANGSUNG' => 'bg-amber-600 animate-pulse',
                    'SELESAI' => 'bg-on-surface-variant/50',
                    default => 'bg-primary',
                };
            @endphp
            <div wire:key="jadwal-card-{{ $jadwal->id }}" class="bg-white border border-outline/70 border-l-4 border-l-primary rounded-r-xl rounded-l-sm p-4 sm:p-5 shadow-xs flex flex-col justify-between hover:shadow-md hover:border-outline transition-all duration-200">
                
                <!-- Card Header: Status & Jam -->
                <div class="flex items-center justify-between gap-3 pb-3 border-b border-outline/40">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[10px] font-extrabold uppercase tracking-wider border {{ $badgeStyle }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $dotStyle }}"></span>
                        {{ $status }}
                    </span>

                    <div class="text-right">
                        <div class="text-xs font-black text-primary font-mono leading-none">
                            {{ $jadwal->kbm ? substr($jadwal->kbm->jam_mulai, 0, 5) : '-' }} - {{ $jadwal->kbm ? substr($jadwal->kbm->jam_selesai, 0, 5) : '-' }}
                        </div>
                    </div>
                </div>

                <!-- Card Body: Mapel, Pengajar, & Info -->
                <div class="space-y-3 my-4">
                    <div>
                        <h4 class="text-base sm:text-lg font-black text-primary leading-snug tracking-tight">
                            {{ $jadwal->mata_pelajaran }}
                        </h4>
                        <div class="flex items-center gap-1.5 text-xs text-on-surface-variant/90 mt-1">
                            <x-heroicon-o-user class="w-3.5 h-3.5 shrink-0 text-primary/70" />
                            <span class="font-bold truncate">{{ $jadwal->pengajar_formatted }}</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2 pt-3 border-t border-outline/40 text-xs">
                        <div>
                            <span class="block text-[10px] font-extrabold uppercase tracking-wider text-primary">Kelas</span>
                            <span class="font-bold text-on-surface text-sm">{{ $jadwal->nama_kelas_formatted ?: '-' }}</span>
                        </div>
                        <div>
                            <span class="block text-[10px] font-extrabold uppercase tracking-wider text-primary">Buku / Kitab</span>
                            <span class="font-bold text-on-surface text-sm truncate block">{{ $jadwal->buku ?: '-' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Card Footer: Action Button -->
                <div class="pt-2 border-t border-outline/30">
                    @if ($canAbsen)
                        <x-button href="{{ Route::has('presensi.input') ? route('presensi.input', $jadwal->id) : '#' }}" class="w-full justify-center gap-2 py-2">
                            <x-heroicon-o-pencil-square class="w-4 h-4" />
                            <span>Absen Sekarang</span>
                        </x-button>
                    @else
                        <x-button variant="outline" type="button" disabled class="w-full justify-center gap-2 py-2 opacity-60 cursor-not-allowed">
                            <x-heroicon-o-eye class="w-4 h-4" />
                            <span>Lihat Detail</span>
                        </x-button>
                    @endif
                </div>

            </div>
        @empty
            <div class="col-span-full py-12 text-center text-on-surface-variant/70 bg-white border border-outline/70 border-l-4 border-l-primary rounded-r-xl rounded-l-sm">
                <div class="flex flex-col items-center gap-2">
                    <x-heroicon-o-calendar class="w-8 h-8 text-stone-400" />
                    <p class="font-bold text-sm text-on-surface">Tidak Ada Jadwal Presensi</p>
                    <p class="text-xs text-on-surface-variant/70">Tidak ditemukan jadwal pelajaran untuk filter yang dipilih.</p>
                </div>
            </div>
        @endforelse
    </div>

</div>
