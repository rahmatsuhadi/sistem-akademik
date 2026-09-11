<div x-data="{ confirmSaveModal: false }" class="max-w-6xl mx-auto space-y-6 pb-24">

    <!-- Top Sub-Header & Navigation -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b-2 border-primary">
        <div>
            <div class="flex items-center gap-2">
                <a href="{{ route('presensi.index') }}" wire:navigate class="text-xs font-bold uppercase tracking-widest text-secondary-dark font-mono hover:underline flex items-center gap-1">
                    <x-heroicon-o-chevron-left class="w-3.5 h-3.5" />
                    List Jadwal
                </a>
                <span class="text-on-surface-variant/50">/</span>
                <span class="text-xs font-bold uppercase tracking-widest text-primary font-mono">Presensi Kelas</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-black text-primary tracking-tight mt-0.5">
                Input Presensi: {{ $jadwal->mata_pelajaran }}
            </h2>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center gap-2 flex-wrap self-start sm:self-auto">
            <x-button variant="outline" size="sm" :href="route('presensi.index')" wire:navigate>
                <x-heroicon-o-arrow-left class="w-4 h-4 text-secondary-dark" />
                <span>Kembali</span>
            </x-button>
        </div>
    </div>

    <!-- Flash Message Notification -->
    @if (session()->has('message'))
        <div class="flex items-center gap-3 p-4 bg-primary-container/10 border border-primary/30 text-on-surface rounded-lg">
            <div class="w-7 h-7 rounded-full bg-primary text-on-primary-container flex items-center justify-center shrink-0 shadow-xs">
                <x-heroicon-o-check class="w-4 h-4" />
            </div>
            <p class="text-xs font-bold">{{ session('message') }}</p>
        </div>
    @endif

    <!-- Header Section Card -->
    <div class="bg-white border border-outline/70 border-l-4 border-l-primary rounded-r-xl rounded-l-sm p-5 shadow-xs space-y-4">
        
        <!-- Category & Date Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-outline/40 pb-3">
            <div class="flex items-center gap-2 text-xs font-extrabold tracking-wider text-primary uppercase">
                <span class="w-2.5 h-2.5 bg-secondary rounded-full"></span>
                <span>Presensi Kelas {{ $jadwal->nama_kelas_formatted }}</span>
            </div>

            <div class="flex items-center gap-3 text-xs text-on-surface-variant font-medium">
                <span>{{ \Carbon\Carbon::parse($tanggal)->isoFormat('D MMMM YYYY') }}</span>
                <span>•</span>
                <span class="font-mono font-bold text-primary">{{ $jadwal->kbm ? $jadwal->kbm->rentang_waktu : '-' }}</span>
                {{-- <span class="px-2 py-0.5 bg-primary text-on-primary font-bold text-[10px] rounded uppercase">
                    {{ $jadwal->guru ? 'Ust' : 'Guru' }}
                </span> --}}
            </div>
        </div>

        <!-- Title & Teacher Info -->
        <div class="space-y-1">
            <h3 class="text-lg sm:text-xl font-extrabold text-primary tracking-tight">
                {{ $jadwal->mata_pelajaran }}
            </h3>
            <p class="text-xs text-on-surface-variant/90 font-medium">
                Pengajar: <span class="font-bold text-primary">{{ $jadwal->pengajar_formatted }}</span>
                @if ($jadwal->buku)
                    • Buku / Kitab: <span class="font-bold text-on-surface">{{ $jadwal->buku }}</span>
                @endif
            </p>
        </div>

        <!-- Toolbar Section: Search & Counters -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-3 border-t border-outline/40">
            <!-- Search Bar -->
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-primary/70">
                    <x-heroicon-o-magnifying-glass class="w-4 h-4" />
                </div>
                
                <x-input 
                                    type="text" 
                    wire:model.live.debounce.300ms="search" 
                    placeholder="Cari nama santri atau NIS..." 

                class="pl-10"/>
            </div>

            <!-- Summary Badges -->
            <div class="flex items-center gap-2 shrink-0">
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-primary-container/10 text-primary border border-primary/30 rounded-md text-xs font-bold">
                    <span class="w-2 h-2 rounded-full bg-attendance-h"></span>
                    <span>{{ $counts['hadir'] }} Hadir</span>
                </span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-error-container text-on-error-container border border-error/30 rounded-md text-xs font-bold">
                    <span class="w-2 h-2 rounded-full bg-attendance-a"></span>
                    <span>{{ $counts['absen'] }} Absen</span>
                </span>
            </div>
        </div>

        <!-- Bottom Row: Status Legend Guide -->
        <div class="pt-3 border-t border-outline/30 flex items-center justify-between flex-wrap gap-2 text-xs">
            <div class="flex flex-wrap items-center gap-3 text-xs font-bold text-on-surface-variant">
                <span class="text-primary font-extrabold uppercase tracking-wider text-[11px]">Keterangan Status:</span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-sm"><span class="w-2.5 h-2.5 rounded bg-attendance-h"></span> H (Hadir)</span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-sm"><span class="w-2.5 h-2.5 rounded bg-attendance-s"></span> S (Sakit)</span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-sm"><span class="w-2.5 h-2.5 rounded bg-attendance-i"></span> I (Izin)</span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-sm"><span class="w-2.5 h-2.5 rounded bg-attendance-a"></span> A (Alpa)</span>
            </div>
        </div>

    </div>

    <!-- Student List Rows -->
    <div class="space-y-3">
        @forelse ($santris as $santri)
            @php
                $currentStatus = $statuses[$santri->id] ?? 'H';
            @endphp
            <div wire:key="santri-row-{{ $santri->id }}" class="bg-white border border-outline/70 border-l-4 border-l-secondary rounded-r-xl rounded-l-sm p-4 shadow-2xs flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:border-outline transition-all duration-200">
                
                <!-- Santri Info -->
                <div class="flex items-center gap-3.5">
                    @if (!empty($santri->foto))
                        <img src="{{ asset('storage/' . $santri->foto) }}" class="w-10 h-10 rounded-lg bg-primary-container object-cover border border-secondary/40" alt="Foto {{ $santri->nama }}">
                    @else
                        <div class="w-10 h-10 rounded-lg bg-primary-container text-on-primary-container border border-secondary flex items-center justify-center font-black text-sm shrink-0">
                            <span>{{ strtoupper(substr($santri->nama, 0, 1)) }}</span>
                        </div>
                    @endif

                    <div>
                        <h4 class="font-extrabold text-primary text-base leading-tight">
                            {{ $santri->nama }}
                        </h4>
                        <p class="text-xs text-on-surface-variant font-mono mt-0.5">
                            {{ $santri->nis ? 'NIS: ' . $santri->nis : 'Belum Terdaftar NIS' }}
                        </p>
                    </div>
                </div>

                <!-- Presensi Status Toggle Buttons (H, S, I, A) -->
                <div class="flex items-center gap-1.5 self-end sm:self-center bg-surface-dim p-1.5 rounded-lg border border-outline/60">
                    <!-- Hadir (H) -->
                    <button type="button" 
                            wire:click="setStatus({{ $santri->id }}, 'H')"
                            class="w-9 h-9 sm:w-10 sm:h-10 rounded-md font-black text-sm flex items-center justify-center transition cursor-pointer {{ $currentStatus === 'H' ? 'bg-attendance-h text-white shadow-sm' : 'text-on-surface-variant hover:bg-surface-bright hover:text-primary' }}">
                        H
                    </button>

                    <!-- Sakit (S) -->
                    <button type="button" 
                            wire:click="setStatus({{ $santri->id }}, 'S')"
                            class="w-9 h-9 sm:w-10 sm:h-10 rounded-md font-black text-sm flex items-center justify-center transition cursor-pointer {{ $currentStatus === 'S' ? 'bg-attendance-s text-white shadow-sm' : 'text-on-surface-variant hover:bg-surface-bright hover:text-primary' }}">
                        S
                    </button>

                    <!-- Izin (I) -->
                    <button type="button" 
                            wire:click="setStatus({{ $santri->id }}, 'I')"
                            class="w-9 h-9 sm:w-10 sm:h-10 rounded-md font-black text-sm flex items-center justify-center transition cursor-pointer {{ $currentStatus === 'I' ? 'bg-attendance-i text-white shadow-sm' : 'text-on-surface-variant hover:bg-surface-bright hover:text-primary' }}">
                        I
                    </button>

                    <!-- Alpa (A) -->
                    <button type="button" 
                            wire:click="setStatus({{ $santri->id }}, 'A')"
                            class="w-9 h-9 sm:w-10 sm:h-10 rounded-md font-black text-sm flex items-center justify-center transition cursor-pointer {{ $currentStatus === 'A' ? 'bg-attendance-a text-white shadow-sm' : 'text-on-surface-variant hover:bg-surface-bright hover:text-primary' }}">
                        A
                    </button>
                </div>

            </div>
        @empty
            <div class="bg-white border border-outline/70 border-l-4 border-l-primary rounded-r-xl rounded-l-sm p-12 text-center text-on-surface-variant/70">
                <div class="flex flex-col items-center gap-2">
                    <x-heroicon-o-user-group class="w-8 h-8 text-stone-400" />
                    <p class="font-bold text-sm text-on-surface">Santri Tidak Ditemukan</p>
                    <p class="text-xs text-on-surface-variant/70">Belum ada santri terdaftar di kelas ini atau kata kunci pencarian tidak cocok.</p>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Floating Sticky Actions Bar (Always Visible Floating Card) -->
    <div class="sticky bottom-4 z-30 bg-white border border-outline/80 border-l-4 border-l-primary rounded-xl p-4 shadow-xl backdrop-blur-md">
        <div class="flex items-center justify-between gap-4">
            <div class="text-xs font-extrabold text-primary">
                <span>{{ $counts['total'] }} santri telah diproses</span>
            </div>

            <x-button type="button" x-on:click="confirmSaveModal = true">
                <x-heroicon-o-document-check class="w-4 h-4" />
                <span>Simpan Data Presensi</span>
            </x-button>
        </div>
    </div>

    <!-- Modal Konfirmasi Simpan Presensi -->
    <x-modal x-model="confirmSaveModal" maxWidth="md">
        <div class="flex items-center gap-3 text-primary mb-3">
            <div class="w-9 h-9 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center shrink-0">
                <x-heroicon-o-document-check class="w-5 h-5" />
            </div>
            <div>
                <h3 class="text-base font-extrabold tracking-tight">Simpan Data Presensi</h3>
                <p class="text-xs text-on-surface-variant/80">Konfirmasi data presensi kelas</p>
            </div>
        </div>

        <p class="text-sm text-on-surface-variant leading-relaxed">
            Apakah kamu yakin ingin menyimpan data presensi pelajaran <span class="font-bold text-primary">{{ $jadwal->mata_pelajaran }}</span>?
        </p>

        <div class="my-4 p-3.5 bg-surface-bright border border-outline/60 rounded-lg space-y-1.5 text-xs font-medium">
            <div class="flex justify-between">
                <span class="text-on-surface-variant">Total Santri Diproses:</span>
                <span class="font-bold text-primary font-mono">{{ $counts['total'] }} Santri</span>
            </div>
            <div class="flex justify-between">
                <span class="text-emerald-700 font-bold">Santri Hadir (H):</span>
                <span class="font-bold text-emerald-700 font-mono">{{ $counts['hadir'] }} Santri</span>
            </div>
            <div class="flex justify-between">
                <span class="text-red-700 font-bold">Santri Tidak Hadir (S/I/A):</span>
                <span class="font-bold text-red-700 font-mono">{{ $counts['absen'] }} Santri</span>
            </div>
        </div>

        <div class="mt-6 flex justify-end gap-2">
            <x-button variant="outline" type="button" x-on:click="confirmSaveModal = false">
                Batal
            </x-button>
            <x-button type="button" x-on:click="$wire.save(); confirmSaveModal = false">
                <x-heroicon-o-check class="w-4 h-4" />
                <span>Ya, Simpan Presensi</span>
            </x-button>
        </div>
    </x-modal>

</div>
