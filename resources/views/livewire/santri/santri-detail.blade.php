<div class="max-w-6xl mx-auto space-y-6">

    <!-- Top Sub-Header & Navigation -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b-2 border-primary">
        <div>
            <div class="flex items-center gap-2">
                <a href="{{ route('santri.index') }}" wire:navigate class="text-xs font-bold uppercase tracking-widest text-secondary-dark font-mono hover:underline flex items-center gap-1">
                    <x-heroicon-o-chevron-left class="w-3.5 h-3.5" />
                    Buku Induk Santri
                </a>
                <span class="text-on-surface-variant/50">/</span>
                <span class="text-xs font-bold uppercase tracking-widest text-primary font-mono">Detail Santri</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-black text-primary tracking-tight mt-0.5">
                Profil Santri: {{ $santri->nama }}
            </h2>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center gap-2 flex-wrap self-start sm:self-auto">
            <x-button variant="outline" size="sm" :href="route('santri.index')" wire:navigate>
                <x-heroicon-o-arrow-left class="w-4 h-4 text-secondary-dark" />
                <span>Kembali</span>
            </x-button>

            <x-button variant="primary" size="sm" :href="route('santri.edit', $santri->id)" wire:navigate>
                <x-heroicon-o-pencil-square class="w-4 h-4" />
                <span>Edit Data</span>
            </x-button>
        </div>
    </div>

    <!-- Flash Message Notification -->
    @if (session()->has('success'))
        <div class="flex items-center gap-3 p-4 bg-primary-container/10 border border-primary/30 text-on-surface rounded-lg">
            <div class="w-7 h-7 rounded-full bg-primary text-on-primary-container flex items-center justify-center shrink-0 shadow-xs">
                <x-heroicon-o-check class="w-4 h-4" />
            </div>
            <p class="text-xs font-bold">{{ session('success') }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Left Column: Card Profil Avatar & Quick Summary -->
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white border border-outline shadow-sm p-6 rounded-lg text-center space-y-4">
                
                <!-- Foto Avatar -->
                <div class="relative inline-block mx-auto">
                    @if (!empty($santri->foto))
                        <img src="{{ asset('storage/' . $santri->foto) }}" alt="Foto {{ $santri->nama }}"
                             class="w-36 h-44 rounded-lg object-cover shadow-sm border-2 border-secondary/40 mx-auto">
                    @else
                        <div class="w-36 h-44 rounded-lg bg-surface-bright border-2 border-dashed border-outline/80 flex flex-col items-center justify-center mx-auto text-primary p-4 space-y-2">
                            <div class="w-12 h-12 rounded-full bg-primary/10 text-primary flex items-center justify-center font-bold text-lg">
                                {{ strtoupper(substr($santri->nama, 0, 2)) }}
                            </div>
                            <span class="text-xs font-bold text-primary">Belum Ada Foto</span>
                        </div>
                    @endif
                </div>

                <div>
                    <h3 class="text-lg font-extrabold text-primary tracking-tight">{{ $santri->nama }}</h3>
                    <p class="text-xs font-mono font-bold text-secondary-dark mt-1">
                        {{ $santri->nis ? 'NIS: ' . $santri->nis : 'Belum Terdaftar NIS' }}
                    </p>
                </div>

                <div class="flex flex-wrap justify-center gap-1.5">
                    <span class="px-2.5 py-1 text-xs font-mono font-bold text-secondary-dark bg-secondary/10 border border-secondary/30 rounded">
                        KMI {{ $santri->kelas?->nama ?? '-' }}
                    </span>
                    <span class="px-2.5 py-1 text-xs font-bold text-primary bg-primary/10 border border-primary/20 rounded">
                        Kelas {{ $santri->kelas_umum }}
                    </span>
                </div>



            </div>
        </div>

        <!-- Right Column: Detail Sections -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Biodata & Data Lengkap Santri -->
            <div class="bg-white border border-outline shadow-sm p-6 space-y-6 rounded-lg">
                <div class="border-b border-outline pb-3">
                    <h3 class="text-base font-extrabold text-primary tracking-tight flex items-center gap-2">
                        <span class="w-2.5 h-2.5 bg-secondary rounded-full"></span>
                        Informasi Biodata Santri
                    </h3>
                    <p class="text-xs text-on-surface-variant/80 mt-0.5">Biodata pribadi, akademik, dan data wali santri</p>
                </div>

                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-xs">
                    <div>
                        <dt class="font-bold text-on-surface-variant/70 uppercase tracking-wider text-[10px]">NIS (Nomor Induk Santri)</dt>
                        <dd class="mt-1 font-mono font-bold text-primary text-sm">{{ $santri->nis ?? '-' }}</dd>
                    </div>

                    <div>
                        <dt class="font-bold text-on-surface-variant/70 uppercase tracking-wider text-[10px]">Nama Lengkap Santri</dt>
                        <dd class="mt-1 font-extrabold text-primary text-sm">{{ $santri->nama }}</dd>
                    </div>

                    <div>
                        <dt class="font-bold text-on-surface-variant/70 uppercase tracking-wider text-[10px]">Tempat, Tanggal Lahir</dt>
                        <dd class="mt-1 font-bold text-on-surface">
                            {{ $santri->tempat_lahir ? $santri->tempat_lahir . ', ' : '' }}{{ \App\Helpers\DateHelper::formatDate($santri->tanggal_lahir) }}
                        </dd>
                    </div>

                    <div>
                        <dt class="font-bold text-on-surface-variant/70 uppercase tracking-wider text-[10px]">Estimasi Umur</dt>
                        <dd class="mt-1 font-bold text-on-surface">{{ $santri->umur ?? '-' }} Tahun</dd>
                    </div>

                    <div>
                        <dt class="font-bold text-on-surface-variant/70 uppercase tracking-wider text-[10px]">Kelas KMI / Kelas Umum</dt>
                        <dd class="mt-1 font-bold text-primary">KMI {{ $santri->kelas?->nama ?? '-' }} &bull; {{ $santri->kelas_umum }}</dd>
                    </div>

                    <div>
                        <dt class="font-bold text-on-surface-variant/70 uppercase tracking-wider text-[10px]">Satuan Pendidikan</dt>
                        <dd class="mt-1 font-bold text-primary">{{ $santri->satuan_pendidikan }}</dd>
                    </div>

                    <div>
                        <dt class="font-bold text-on-surface-variant/70 uppercase tracking-wider text-[10px]">Nama Orang Tua / Wali</dt>
                        <dd class="mt-1 font-bold text-on-surface">{{ $santri->nama_orang_tua ?? '-' }}</dd>
                    </div>

                    <div>
                        <dt class="font-bold text-on-surface-variant/70 uppercase tracking-wider text-[10px]">Nomor Telepon / WA Wali</dt>
                        <dd class="mt-1 font-mono font-bold text-on-surface">
                            @if ($santri->nomor_telepon)
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $santri->nomor_telepon) }}" target="_blank" class="hover:underline text-secondary-dark inline-flex items-center gap-1">
                                    <span>{{ $santri->nomor_telepon }}</span>
                                    <x-heroicon-o-arrow-top-right-on-square class="w-3.5 h-3.5" />
                                </a>
                            @else
                                -
                            @endif
                        </dd>
                    </div>

                    <div class="sm:col-span-2 pt-2 border-t border-outline/50">
                        <dt class="font-bold text-on-surface-variant/70 uppercase tracking-wider text-[10px]">Alamat Domisili Rumah</dt>
                        <dd class="mt-1 font-medium text-on-surface leading-relaxed whitespace-pre-line">{{ $santri->alamat ?? '-' }}</dd>
                    </div>
                </dl>
            </div>

            <!-- Section 2: Riwayat Prestasi -->
            <div class="bg-white border border-outline shadow-sm p-6 space-y-4 rounded-lg">
                <div class="border-b border-outline pb-3 flex items-center justify-between flex-wrap gap-2">
                    <div>
                        <h3 class="text-base font-extrabold text-primary tracking-tight flex items-center gap-2">
                            <span class="w-2.5 h-2.5 bg-secondary rounded-full"></span>
                            Riwayat Prestasi Santri
                        </h3>
                        <p class="text-xs text-on-surface-variant/80 mt-0.5">Capaian dan kejuaraan yang pernah diraih santri</p>
                    </div>
                    <x-button variant="outline" size="sm" :href="route('prestasi.create', ['santri_id' => $santri->id])" wire:navigate>
                        <x-heroicon-o-plus class="w-3.5 h-3.5" />
                        <span>Tambah Prestasi</span>
                    </x-button>
                </div>

                @if ($santri->prestasi && $santri->prestasi->isNotEmpty())
                    <div class="space-y-3 max-h-80 overflow-y-auto custom-scrollbar pr-1">
                        @foreach ($santri->prestasi as $p)
                            <div class="flex items-center justify-between p-3.5 rounded-lg bg-surface-bright border border-outline/60 hover:border-secondary transition">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-md bg-secondary/15 text-secondary-dark flex items-center justify-center shrink-0">
                                        <x-heroicon-o-trophy class="w-4 h-4" />
                                    </div>
                                    <div>
                                        <a href="{{ route('prestasi.show', $p->id) }}" wire:navigate class="text-xs font-extrabold text-primary hover:underline line-clamp-1">
                                            {{ $p->prestasi }}
                                        </a>
                                        <div class="text-[11px] text-on-surface-variant/70 font-medium flex items-center gap-2 mt-0.5">
                                            <span>{{ is_object($p->tanggal) ? $p->tanggal->translatedFormat('d M Y') : \Carbon\Carbon::parse($p->tanggal)->translatedFormat('d M Y') }}</span>
                                            @if ($p->keterangan)
                                                <span>&bull;</span>
                                                <span class="line-clamp-1 max-w-xs">{{ $p->keterangan }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <x-button variant="ghost" size="sm" :href="route('prestasi.show', $p->id)" wire:navigate title="Lihat Detail">
                                    <x-heroicon-o-eye class="w-4 h-4" />
                                </x-button>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="py-8 text-center bg-surface-bright rounded-lg border border-dashed border-outline/70">
                        <x-heroicon-o-trophy class="w-8 h-8 mx-auto text-on-surface-variant/40 mb-1" />
                        <p class="text-xs font-bold text-on-surface-variant/60">Santri ini belum memiliki catatan prestasi.</p>
                    </div>
                @endif
            </div>

            <!-- Section 3: Riwayat Pelanggaran -->
            <div class="bg-white border border-outline shadow-sm p-6 space-y-4 rounded-lg">
                <div class="border-b border-outline pb-3 flex items-center justify-between flex-wrap gap-2">
                    <div>
                        <h3 class="text-base font-extrabold text-primary tracking-tight flex items-center gap-2">
                            <span class="w-2.5 h-2.5 bg-secondary rounded-full"></span>
                            Riwayat Pelanggaran
                        </h3>
                        <p class="text-xs text-on-surface-variant/80 mt-0.5">Catatan kedisiplinan dan poin evaluasi santri</p>
                    </div>
                    <x-button variant="outline" size="sm" :href="route('pelanggaran-santri.create', ['santri_id' => $santri->id])" wire:navigate>
                        <x-heroicon-o-plus class="w-3.5 h-3.5" />
                        <span>Catat Pelanggaran</span>
                    </x-button>
                </div>

                @if ($santri->pelanggaran && $santri->pelanggaran->isNotEmpty())
                    <div class="space-y-3 max-h-80 overflow-y-auto custom-scrollbar pr-1">
                        @foreach ($santri->pelanggaran as $pl)
                            <div class="flex items-center justify-between p-3.5 rounded-lg bg-surface-bright border border-outline/60 hover:border-red-300 transition">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-md bg-red-100 text-red-700 flex items-center justify-center shrink-0">
                                        <x-heroicon-o-exclamation-triangle class="w-4 h-4" />
                                    </div>
                                    <div>
                                        <a href="{{ route('pelanggaran-santri.show', $pl->id) }}" wire:navigate class="text-xs font-extrabold text-primary hover:underline line-clamp-1">
                                            {{ $pl->pelanggaran }}
                                        </a>
                                        <div class="text-[11px] text-on-surface-variant/70 font-medium flex items-center gap-2 mt-0.5">
                                            <span>{{ is_object($pl->tanggal) ? $pl->tanggal->translatedFormat('d M Y') : \Carbon\Carbon::parse($pl->tanggal)->translatedFormat('d M Y') }}</span>
                                            @if ($pl->keterangan)
                                                <span>&bull;</span>
                                                <span class="line-clamp-1 max-w-xs">{{ $pl->keterangan }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <x-button variant="ghost" size="sm" :href="route('pelanggaran-santri.show', $pl->id)" wire:navigate title="Lihat Detail">
                                    <x-heroicon-o-eye class="w-4 h-4" />
                                </x-button>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="py-8 text-center bg-surface-bright rounded-lg border border-dashed border-outline/70">
                        <x-heroicon-o-check-badge class="w-8 h-8 mx-auto text-primary/40 mb-1" />
                        <p class="text-xs font-bold text-on-surface-variant/60">Santri ini tidak memiliki catatan pelanggaran.</p>
                    </div>
                @endif
            </div>

        </div>
    </div>
</div>
