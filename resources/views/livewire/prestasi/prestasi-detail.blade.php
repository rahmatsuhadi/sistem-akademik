<div class="max-w-6xl mx-auto space-y-6">

    <!-- Top Sub-Header & Navigation -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b-2 border-primary">
        <div>
            <div class="flex items-center gap-2">
                <a href="{{ route('prestasi.index') }}" wire:navigate class="text-xs font-bold uppercase tracking-widest text-secondary-dark font-mono hover:underline flex items-center gap-1">
                    <x-heroicon-o-chevron-left class="w-3.5 h-3.5" />
                    Data Prestasi
                </a>
                <span class="text-on-surface-variant/50">/</span>
                <span class="text-xs font-bold uppercase tracking-widest text-primary font-mono">Detail Prestasi</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-black text-primary tracking-tight mt-0.5">
                Rincian Catatan Prestasi Santri
            </h2>
        </div>

        <!-- Action Control Buttons -->
        <div class="flex flex-wrap items-center gap-2">
            <x-button variant="outline" size="sm" :href="route('prestasi.index')" wire:navigate>
                <x-heroicon-o-arrow-left class="w-4 h-4 text-secondary-dark" />
                <span>Kembali</span>
            </x-button>

            @if ($prestasi->dokumen_file && $prestasi->access_token)
                <div x-data="{ copied: false }">
                    <x-button type="button"
                              variant="outline"
                              size="sm"
                              @click="navigator.clipboard.writeText('{{ route('public.prestasi.dokumen', $prestasi->access_token) }}'); copied = true; setTimeout(() => copied = false, 2500)">
                        <x-heroicon-o-link class="w-4 h-4 text-secondary-dark" />
                        <span x-text="copied ? 'Link Tersalin! ✓' : 'Salin Link Dokumen'">Salin Link Dokumen</span>
                    </x-button>
                </div>
            @endif

            <x-button variant="primary" size="sm" :href="route('prestasi.edit', $prestasi->id)" wire:navigate>
                <x-heroicon-o-pencil-square class="w-4 h-4" />
                <span>Edit Data</span>
            </x-button>
        </div>
    </div>

    <!-- Main Grid Content -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- Left Sidebar: Profil Santri Peraih & Waktu (4 cols) -->
        <div class="lg:col-span-4 space-y-6">
            
            <!-- Profil Santri Card -->
            <div class="bg-white border border-outline rounded-lg p-6 text-center shadow-sm space-y-4">
                <div class="border-b border-outline pb-2 text-left">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-secondary-dark font-mono">Santri Peraih Prestasi</h3>
                </div>

                @if ($prestasi->santri)
                    <div class="w-28 h-28 mx-auto rounded-lg bg-surface-bright border-2 border-secondary/50 overflow-hidden shadow-xs">
                        @if (!empty($prestasi->santri->foto))
                            <img src="{{ asset('storage/' . $prestasi->santri->foto) }}" alt="Foto {{ $prestasi->santri->nama }}"
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center font-bold text-2xl text-primary bg-primary/10">
                                {{ strtoupper(substr($prestasi->santri->nama, 0, 2)) }}
                            </div>
                        @endif
                    </div>

                    <div>
                        <h4 class="text-base font-black text-primary hover:text-secondary-dark transition">
                            <a href="{{ route('santri.show', $prestasi->santri->id) }}" wire:navigate>
                                {{ $prestasi->santri->nama }}
                            </a>
                        </h4>
                        <p class="text-xs font-mono text-on-surface-variant/70 mt-0.5">NIS: {{ $prestasi->santri->nis ?? '-' }}</p>
                    </div>

                    <div class="flex items-center justify-center gap-2 pt-1">
                        <span class="px-2.5 py-0.5 rounded text-xs font-bold bg-primary/10 text-primary border border-primary/20">
                            KMI {{ $prestasi->santri->kelas?->nama ?? '-' }}
                        </span>
                        @if(!empty($prestasi->santri->kelas_umum))
                            <span class="px-2.5 py-0.5 rounded text-xs font-bold bg-secondary/10 text-secondary-dark border border-secondary/30">
                                {{ $prestasi->santri->kelas_umum }}
                            </span>
                        @endif
                    </div>

                    <div class="pt-4 border-t border-outline">
                        <a href="{{ route('santri.show', $prestasi->santri->id) }}" wire:navigate 
                           class="inline-flex items-center gap-1.5 text-xs font-bold text-primary hover:underline">
                            <x-heroicon-o-user class="w-3.5 h-3.5 text-secondary-dark" />
                            <span>Lihat Profil Lengkap Santri</span>
                        </a>
                    </div>
                @else
                    <p class="text-xs text-on-surface-variant/60 py-4 italic">Data santri tidak ditemukan</p>
                @endif
            </div>

            <!-- Ringkasan Waktu Pencapaian Card -->
            <div class="bg-white border border-outline rounded-lg p-5 shadow-sm space-y-3.5 text-xs">
                <div class="border-b border-outline pb-2">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-secondary-dark font-mono">Informasi Riwayat</h3>
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-on-surface-variant/70 font-medium">Tanggal Dicapai</span>
                    <span class="font-bold text-primary">
                        {{ is_object($prestasi->tanggal) ? $prestasi->tanggal->translatedFormat('d F Y') : \Carbon\Carbon::parse($prestasi->tanggal)->translatedFormat('d F Y') }}
                    </span>
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-on-surface-variant/70 font-medium">Dicatat Pada</span>
                    <span class="font-mono text-on-surface">
                        {{ $prestasi->created_at->translatedFormat('d M Y, H:i') }}
                    </span>
                </div>
            </div>

        </div>

        <!-- Right Content: Detail Prestasi & Sertifikat (8 cols) -->
        <div class="lg:col-span-8 space-y-6">
            
            <!-- Card Capaian Prestasi -->
            <div class="bg-white border border-outline rounded-lg p-6 shadow-sm space-y-5">
                <div class="border-b border-outline pb-3 flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-extrabold text-primary tracking-tight flex items-center gap-2">
                            <span class="w-2.5 h-2.5 bg-secondary rounded-full"></span>
                            Capaian Prestasi
                        </h3>
                        <p class="text-xs text-on-surface-variant/80 mt-0.5">Judul kejuaraan dan keterangan penyelenggara</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <span class="text-[11px] font-mono font-bold uppercase tracking-wider text-secondary-dark">Nama / Judul Prestasi</span>
                        <h4 class="text-lg font-black text-primary mt-1">{{ $prestasi->prestasi }}</h4>
                    </div>

                    <div>
                        <span class="text-[11px] font-mono font-bold uppercase tracking-wider text-secondary-dark">Keterangan / Deskripsi</span>
                        <div class="mt-1.5 p-4 rounded-lg bg-surface-bright border border-outline text-xs text-primary leading-relaxed whitespace-pre-line">
                            {{ $prestasi->keterangan ?: 'Tidak ada keterangan tambahan.' }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card Dokumen Piagam / Sertifikat -->
            <div class="bg-white border border-outline rounded-lg p-6 shadow-sm space-y-4">
                <div class="border-b border-outline pb-3 flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-extrabold text-primary tracking-tight flex items-center gap-2">
                            <span class="w-2.5 h-2.5 bg-primary rounded-full"></span>
                            Dokumen Piagam / Sertifikat
                        </h3>
                        <p class="text-xs text-on-surface-variant/80 mt-0.5">Bukti fisik piagam atau sertifikat penghargaan</p>
                    </div>

                    @if ($prestasi->dokumen_file)
                        <a href="{{ route('prestasi.dokumen', ['id' => $prestasi->id, 'download' => 1]) }}"
                           class="inline-flex items-center gap-1 text-xs font-bold text-secondary-dark hover:underline">
                            <x-heroicon-o-arrow-down-tray class="w-4 h-4" />
                            <span>Unduh Berkas</span>
                        </a>
                    @endif
                </div>

                <div>
                    @if ($prestasi->dokumen_file)
                        @php
                            $isPdf = str_ends_with(strtolower($prestasi->dokumen_file), '.pdf');
                        @endphp

                        @if ($isPdf)
                            <div class="space-y-4">
                                <div class="p-4 rounded-lg border border-outline bg-surface-bright flex items-center justify-between gap-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded bg-red-100 text-red-700 flex items-center justify-center shrink-0 border border-red-200">
                                            <x-heroicon-o-document-text class="w-5 h-5" />
                                        </div>
                                        <div>
                                            <div class="text-xs font-bold text-primary">Dokumen Sertifikat (PDF)</div>
                                            <div class="text-[11px] text-on-surface-variant/70">Klik tombol untuk membuka dokumen di jendela baru</div>
                                        </div>
                                    </div>
                                    <a href="{{ route('prestasi.dokumen', $prestasi->id) }}" target="_blank">
                                        <x-button variant="outline" size="sm">
                                            <x-heroicon-o-arrow-top-right-on-square class="w-4 h-4 text-secondary-dark" />
                                            <span>Buka PDF</span>
                                        </x-button>
                                    </a>
                                </div>

                                {{-- PDF Embed Viewer --}}
                                <div class="rounded-lg overflow-hidden border border-outline bg-surface-bright w-full min-h-[600px] h-[80vh] shadow-xs">
                                    <iframe src="{{ route('prestasi.dokumen', $prestasi->id) }}#toolbar=0&navpanes=0&view=FitH"
                                            class="w-full h-full border-0 block"
                                            title="Pratinjau Dokumen PDF"></iframe>
                                </div>
                            </div>
                        @else
                            <div class="rounded-lg overflow-hidden border border-outline bg-surface-bright flex flex-col items-center justify-center">
                                <img src="{{ route('prestasi.dokumen', $prestasi->id) }}"
                                     alt="Dokumen {{ $prestasi->prestasi }}"
                                     class="w-full max-h-[480px] object-contain p-2">
                                <div class="w-full bg-white p-3 border-t border-outline flex justify-end">
                                    <a href="{{ route('prestasi.dokumen', $prestasi->id) }}" target="_blank"
                                       class="text-xs font-bold text-primary hover:text-secondary-dark inline-flex items-center gap-1">
                                        <x-heroicon-o-magnifying-glass-plus class="w-4 h-4 text-secondary-dark" />
                                        <span>Buka Gambar Penuh</span>
                                    </a>
                                </div>
                            </div>
                        @endif
                    @else
                        <div class="py-12 text-center flex flex-col items-center justify-center text-on-surface-variant/60 gap-2">
                            <x-heroicon-o-trophy class="w-10 h-10 text-secondary/30" />
                            <p class="text-xs font-bold text-primary">Tidak Ada Lampiran Dokumen/Sertifikat</p>
                            <p class="text-[11px] text-on-surface-variant/70">Catatan prestasi ini disimpan tanpa melampirkan file sertifikat.</p>
                        </div>
                    @endif
                </div>
            </div>

        </div>

    </div>

</div>
