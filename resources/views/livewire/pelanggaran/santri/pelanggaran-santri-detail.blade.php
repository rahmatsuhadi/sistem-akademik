<div class="max-w-6xl mx-auto space-y-6">

    <!-- Top Sub-Header & Navigation -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b-2 border-primary">
        <div>
            <div class="flex items-center gap-2">
                <a href="{{ route('pelanggaran-santri.index') }}" wire:navigate class="text-xs font-bold uppercase tracking-widest text-secondary-dark font-mono hover:underline flex items-center gap-1">
                    <x-heroicon-o-chevron-left class="w-3.5 h-3.5" />
                    Data Pelanggaran
                </a>
                <span class="text-on-surface-variant/50">/</span>
                <span class="text-xs font-bold uppercase tracking-widest text-primary font-mono">Detail Pelanggaran</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-black text-primary tracking-tight mt-0.5">
                Rincian Catatan Pelanggaran Santri
            </h2>
        </div>

        <!-- Action Control Buttons -->
        <div class="flex flex-wrap items-center gap-2">
            <x-button variant="outline" size="sm" :href="route('pelanggaran-santri.index')" wire:navigate>
                <x-heroicon-o-arrow-left class="w-4 h-4 text-secondary-dark" />
                <span>Kembali</span>
            </x-button>

            @if ($pelanggaran->dokumen_file && $pelanggaran->access_token)
                <div x-data="{ copied: false }">
                    <x-button type="button"
                              variant="outline"
                              size="sm"
                              @click="navigator.clipboard.writeText('{{ route('public.pelanggaran-santri.dokumen', $pelanggaran->access_token) }}'); copied = true; setTimeout(() => copied = false, 2500)">
                        <x-heroicon-o-link class="w-4 h-4 text-secondary-dark" />
                        <span x-text="copied ? 'Link Tersalin! ✓' : 'Salin Link Bukti'">Salin Link Bukti</span>
                    </x-button>
                </div>
            @endif

            <x-button variant="primary" size="sm" :href="route('pelanggaran-santri.edit', $pelanggaran->id)" wire:navigate>
                <x-heroicon-o-pencil-square class="w-4 h-4" />
                <span>Edit Data</span>
            </x-button>
        </div>
    </div>

    <!-- Main Grid Content -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- Left Sidebar: Profil Santri & Waktu Pencatat (4 cols) -->
        <div class="lg:col-span-4 space-y-6">
            
            <!-- Profil Santri Card -->
            <div class="bg-white border border-outline rounded-lg p-6 text-center shadow-sm space-y-4">
                <div class="border-b border-outline pb-2 text-left">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-secondary-dark font-mono">Santri Bersangkutan</h3>
                </div>

                @if ($pelanggaran->santri)
                    <div class="w-28 h-28 mx-auto rounded-lg bg-surface-bright border-2 border-secondary/50 overflow-hidden shadow-xs">
                        @if (!empty($pelanggaran->santri->foto))
                            <img src="{{ asset('storage/' . $pelanggaran->santri->foto) }}" alt="Foto {{ $pelanggaran->santri->nama }}"
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center font-bold text-2xl text-primary bg-primary/10">
                                {{ strtoupper(substr($pelanggaran->santri->nama, 0, 2)) }}
                            </div>
                        @endif
                    </div>

                    <div>
                        <h4 class="text-base font-black text-primary hover:text-secondary-dark transition">
                            <a href="{{ route('santri.show', $pelanggaran->santri->id) }}" wire:navigate>
                                {{ $pelanggaran->santri->nama }}
                            </a>
                        </h4>
                        <p class="text-xs font-mono text-on-surface-variant/70 mt-0.5">NIS: {{ $pelanggaran->santri->nis ?? '-' }}</p>
                    </div>

                    <div class="flex items-center justify-center gap-2 pt-1">
                        <span class="px-2.5 py-0.5 rounded text-xs font-bold bg-primary/10 text-primary border border-primary/20">
                            KMI {{ $pelanggaran->santri->kelas?->nama ?? '-' }}
                        </span>
                        <span class="px-2.5 py-0.5 rounded text-xs font-bold bg-secondary/10 text-secondary-dark border border-secondary/30">
                            {{ $pelanggaran->santri->kelas_umum }}
                        </span>
                    </div>

                    <div class="pt-4 border-t border-outline">
                        <a href="{{ route('santri.show', $pelanggaran->santri->id) }}" wire:navigate 
                           class="inline-flex items-center gap-1.5 text-xs font-bold text-primary hover:underline">
                            <x-heroicon-o-user class="w-3.5 h-3.5 text-secondary-dark" />
                            <span>Lihat Profil Lengkap Santri</span>
                        </a>
                    </div>
                @else
                    <p class="text-xs text-on-surface-variant/60 py-4 italic">Data santri tidak ditemukan</p>
                @endif
            </div>

            <!-- Ringkasan Waktu & Pencatat Card -->
            <div class="bg-white border border-outline rounded-lg p-5 shadow-sm space-y-3.5 text-xs">
                <div class="border-b border-outline pb-2">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-secondary-dark font-mono">Informasi Riwayat</h3>
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-on-surface-variant/70 font-medium">Tanggal Pelanggaran</span>
                    <span class="font-bold text-primary">
                        {{ is_object($pelanggaran->tanggal) ? $pelanggaran->tanggal->translatedFormat('d F Y') : \Carbon\Carbon::parse($pelanggaran->tanggal)->translatedFormat('d F Y') }}
                    </span>
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-on-surface-variant/70 font-medium">Dicatat Pada</span>
                    <span class="font-mono text-on-surface">
                        {{ $pelanggaran->created_at->translatedFormat('d M Y, H:i') }}
                    </span>
                </div>

                <div class="pt-2 border-t border-outline flex items-center justify-between">
                    <span class="text-on-surface-variant/70 font-medium">Dicatat Oleh</span>
                    <span class="font-bold text-primary">
                        {{ $pelanggaran->creator->name ?? 'Sistem / Tidak Diketahui' }}
                    </span>
                </div>

                @if ($pelanggaran->updater && $pelanggaran->updated_by !== $pelanggaran->created_by)
                    <div class="pt-2 border-t border-outline flex items-center justify-between">
                        <span class="text-on-surface-variant/70 font-medium">Diubah Oleh</span>
                        <span class="font-bold text-primary">
                            {{ $pelanggaran->updater->name }}
                        </span>
                    </div>
                @endif
            </div>

        </div>

        <!-- Right Content: Detail Pelanggaran & Bukti Foto (8 cols) -->
        <div class="lg:col-span-8 space-y-6">
            
            <!-- Card Data Pelanggaran -->
            <div class="bg-white border border-outline rounded-lg p-6 shadow-sm space-y-5">
                <div class="border-b border-outline pb-3 flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-extrabold text-primary tracking-tight flex items-center gap-2">
                            <span class="w-2.5 h-2.5 bg-red-600 rounded-full"></span>
                            Rincian Pelanggaran
                        </h3>
                        <p class="text-xs text-on-surface-variant/80 mt-0.5">Bentuk pelanggaran dan catatan tindak lanjut</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <span class="text-[11px] font-mono font-bold uppercase tracking-wider text-secondary-dark">Nama / Bentuk Pelanggaran</span>
                        <h4 class="text-lg font-black text-primary mt-1">{{ $pelanggaran->pelanggaran }}</h4>
                    </div>

                    <div>
                        <span class="text-[11px] font-mono font-bold uppercase tracking-wider text-secondary-dark">Keterangan / Tindak Lanjut</span>
                        <div class="mt-1.5 p-4 rounded-lg bg-surface-bright border border-outline text-xs text-primary leading-relaxed whitespace-pre-line">
                            {{ $pelanggaran->keterangan ?: 'Tidak ada keterangan tambahan.' }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card Foto Bukti Dokumen -->
            <div class="bg-white border border-outline rounded-lg p-6 shadow-sm space-y-4">
                <div class="border-b border-outline pb-3 flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-extrabold text-primary tracking-tight flex items-center gap-2">
                            <span class="w-2.5 h-2.5 bg-secondary rounded-full"></span>
                            Foto Bukti Dokumen
                        </h3>
                        <p class="text-xs text-on-surface-variant/80 mt-0.5">Lampiran bukti kejadian atau foto berkas</p>
                    </div>

                    @if ($pelanggaran->dokumen_file)
                        <a href="{{ route('pelanggaran-santri.dokumen', ['id' => $pelanggaran->id, 'download' => 1]) }}"
                           class="inline-flex items-center gap-1 text-xs font-bold text-secondary-dark hover:underline">
                            <x-heroicon-o-arrow-down-tray class="w-4 h-4" />
                            <span>Unduh Foto</span>
                        </a>
                    @endif
                </div>

                <div>
                    @if ($pelanggaran->dokumen_file)
                        <div class="rounded-lg overflow-hidden border border-outline bg-surface-bright flex flex-col items-center justify-center">
                            <img src="{{ route('pelanggaran-santri.dokumen', $pelanggaran->id) }}"
                                 alt="Bukti {{ $pelanggaran->pelanggaran }}"
                                 class="w-full max-h-[480px] object-contain p-2">
                            <div class="w-full bg-white p-3 border-t border-outline flex justify-end">
                                <a href="{{ route('pelanggaran-santri.dokumen', $pelanggaran->id) }}" target="_blank"
                                   class="text-xs font-bold text-primary hover:text-secondary-dark inline-flex items-center gap-1">
                                    <x-heroicon-o-magnifying-glass-plus class="w-4 h-4 text-secondary-dark" />
                                    <span>Buka Foto Penuh</span>
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="py-12 text-center flex flex-col items-center justify-center text-on-surface-variant/60 gap-2">
                            <x-heroicon-o-photo class="w-10 h-10 text-primary/30" />
                            <p class="text-xs font-bold text-primary">Tidak Ada Lampiran Foto Bukti</p>
                            <p class="text-[11px] text-on-surface-variant/70">Catatan pelanggaran ini disimpan tanpa melampirkan foto dokumen.</p>
                        </div>
                    @endif
                </div>
            </div>

        </div>

    </div>

</div>
