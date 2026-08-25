<div>
    {{-- Header Breadcrumb & Actions --}}
    <div class="bg-surface-container-lowest rounded-md border border-outline-variant/10 shadow-xs px-5 sm:px-6 py-5 sm:py-6 mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-sm font-semibold text-on-surface-variant">
                <a href="{{ route('prestasi.index') }}" wire:navigate class="inline-flex items-center gap-1 hover:text-primary transition">
                    <x-heroicon-o-arrow-left class="w-4 h-4" />
                    Data Prestasi
                </a>
                <span class="text-outline">/</span>
                <span class="text-primary">Detail Prestasi</span>
            </div>
            <div class="flex items-center gap-3 mt-3">
                <h2 class="text-xl sm:text-2xl font-extrabold text-on-surface tracking-tight">
                    Rincian Prestasi Santri
                </h2>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
            <a href="{{ route('prestasi.index') }}" wire:navigate class="shrink-0">
                <x-button variant="ghost" size="md">
                    <x-heroicon-o-arrow-left class="w-4 h-4 shrink-0" />
                    Kembali
                </x-button>
            </a>

            @if ($prestasi->dokumen_file && $prestasi->access_token)
                <div x-data="{ copied: false }">
                    <x-button type="button"
                              variant="outline"
                              size="md"
                              @click="navigator.clipboard.writeText('{{ route('public.prestasi.dokumen', $prestasi->access_token) }}'); copied = true; setTimeout(() => copied = false, 2500)">
                        <x-heroicon-o-link class="w-4 h-4 text-primary shrink-0" />
                        <span x-text="copied ? 'Link Tersalin! ✓' : 'Salin Link Dokumen'">Salin Link Dokumen</span>
                    </x-button>
                </div>
            @endif

            <a href="{{ route('prestasi.edit', $prestasi->id) }}" wire:navigate class="shrink-0">
                <x-button variant="primary" size="md">
                    <x-heroicon-o-pencil-square class="w-4 h-4 shrink-0" />
                    Edit Data
                </x-button>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Sisi Kiri: Profil Santri Peraih --}}
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-surface-container-lowest rounded-md border border-outline-variant/10 shadow-xs p-6 text-center">
                <h4 class="text-xs font-bold uppercase tracking-wider text-outline mb-4 text-left">Santri Peraih</h4>
                
                @if ($prestasi->santri)
                    <div class="relative inline-block mx-auto mb-4">
                    @if (!empty($prestasi->santri->foto))
                        <img src="{{ asset('storage/' . $prestasi->santri->foto) }}" alt="Foto {{ $prestasi->santri->nama }}"
                             class="w-32 h-32 rounded-xl object-cover shadow-sm ring-4 ring-surface-container border border-outline-variant/20 mx-auto">
                    @else
                        <div class="w-32 h-32 rounded-xl bg-surface-container text-primary flex items-center justify-center mx-auto shadow-inner text-3xl font-extrabold ring-4 ring-surface-container">
                            {{ strtoupper(substr($prestasi->santri->nama, 0, 2)) }}
                        </div>
                    @endif
                </div>

                    <h3 class="text-base font-extrabold text-on-surface">
                        <a href="{{ route('santri.show', $prestasi->santri->id) }}" wire:navigate class="hover:text-primary transition">
                            {{ $prestasi->santri->nama }}
                        </a>
                    </h3>
                    <p class="text-xs font-semibold text-outline mt-0.5">NIS: {{ $prestasi->santri->nis ?? '-' }}</p>

                    <div class="flex flex-wrap justify-center gap-1.5 mt-3">
                        <span class="inline-flex items-center px-2.5 py-0.5  text-xs font-bold ">
                            KMI {{ $prestasi->santri->kelas_kmi }}
                        </span>
                        <span class="inline-flex items-center px-2.5 py-0.5  text-xs font-bold ">
                            Kelas {{ $prestasi->santri->kelas_umum }}
                        </span>
                    </div>

                    <div class="mt-5 pt-4 border-t border-outline-variant/15 text-left">
                        <a href="{{ route('santri.show', $prestasi->santri->id) }}" wire:navigate class="text-xs font-bold text-primary hover:underline flex items-center justify-center gap-1">
                            <x-heroicon-o-user class="w-4 h-4" />
                            Lihat Profil Lengkap Santri
                        </a>
                    </div>
                @else
                    <div class="text-sm font-semibold text-outline py-6">Data santri tidak ditemukan atau sudah dihapus.</div>
                @endif
            </div>

            {{-- Ringkasan Waktu --}}
            <div class="bg-surface-container-lowest rounded-md border border-outline-variant/10 shadow-xs p-5 space-y-3 text-sm">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-on-surface-variant">Tanggal Dicapai</span>
                    <span class="font-bold text-on-surface">
                        {{ is_object($prestasi->tanggal) ? $prestasi->tanggal->translatedFormat('d F Y') : \Carbon\Carbon::parse($prestasi->tanggal)->translatedFormat('d F Y') }}
                    </span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-on-surface-variant">Dicatat Pada</span>
                    <span class="font-medium text-outline text-xs">
                        {{ $prestasi->created_at->translatedFormat('d M Y, H:i') }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Sisi Kanan: Detail Prestasi & Piagam --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Info Prestasi --}}
            <section class="bg-surface-container-lowest rounded-md border border-outline-variant/10 shadow-xs overflow-hidden">
                <div class="px-6 py-4 bg-surface-container/60 border-b border-outline-variant/15 flex items-center gap-2.5">
                    <span class="inline-flex items-center justify-center w-8 h-8  text-primary">
                        <x-heroicon-o-trophy class="w-5 h-5" />
                    </span>
                    <div>
                        <h3 class="text-base font-extrabold text-on-surface">Capaian Prestasi</h3>
                        <p class="text-xs font-medium text-on-surface-variant">Judul dan deskripsi kegiatan</p>
                    </div>
                </div>

                <div class="p-6 space-y-5">
                    <div>
                        <dt class="text-xs font-bold text-on-surface-variant/80 uppercase tracking-wider">Nama / Judul Prestasi</dt>
                        <dd class="mt-1 text-lg font-extrabold text-on-surface">{{ $prestasi->prestasi }}</dd>
                    </div>

                    <div>
                        <dt class="text-xs font-bold text-on-surface-variant/80 uppercase tracking-wider">Keterangan / Deskripsi</dt>
                        <dd class="mt-1 font-medium text-on-surface leading-relaxed whitespace-pre-line bg-surface-container-low/50 p-4 rounded-lg border border-outline-variant/15">
                            {{ $prestasi->keterangan ?: 'Tidak ada keterangan tambahan.' }}
                        </dd>
                    </div>
                </div>
            </section>

            {{-- Dokumen / Piagam Sertifikat --}}
            <section class="bg-surface-container-lowest rounded-md border border-outline-variant/10 shadow-xs overflow-hidden">
                <div class="px-6 py-4 bg-surface-container/60 border-b border-outline-variant/15 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="inline-flex items-center justify-center w-8 h-8   text-secondary">
                            <x-heroicon-o-document-text class="w-5 h-5" />
                        </span>
                        <div>
                            <h3 class="text-base font-extrabold text-on-surface">Dokumen Piagam / Sertifikat</h3>
                            <p class="text-xs font-medium text-on-surface-variant">Bukti fisik dokumen penghargaan</p>
                        </div>
                    </div>

                    @if ($prestasi->dokumen_file)
                        <a href="{{ route('prestasi.dokumen', ['id' => $prestasi->id, 'download' => 1]) }}"
                           class="inline-flex items-center gap-1.5 text-xs font-bold  hover:underline">
                            <x-heroicon-o-arrow-down-tray class="w-4 h-4" />
                            Unduh File
                        </a>
                    @endif
                </div>

                <div class="p-6">
                    @if ($prestasi->dokumen_file)
                        @php
                            $isPdf = str_ends_with(strtolower($prestasi->dokumen_file), '.pdf');
                        @endphp

                        @if ($isPdf)
                            <div class="space-y-4">
                                <div class="p-4 flex items-center justify-between gap-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 rounded-lg  text-error flex items-center justify-center shrink-0">
                                            <x-heroicon-o-document-text class="w-6 h-6" />
                                        </div>
                                        <div>
                                            <div class="text-sm font-extrabold text-on-surface">Dokumen Sertifikat (PDF)</div>
                                            <div class="text-xs text-outline font-medium">Klik tombol di samping untuk membuka atau mengunduh dokumen</div>
                                        </div>
                                    </div>
                                    <a href="{{ route('prestasi.dokumen', $prestasi->id) }}" target="_blank">
                                        <x-button variant="outline" size="sm">
                                            <x-heroicon-o-arrow-top-right-on-square class="w-4 h-4 text-primary" />
                                            Buka Dokumen PDF
                                        </x-button>
                                    </a>
                                </div>

                                {{-- PDF Embed Viewer --}}
                                <div class="rounded-xl overflow-hidden border border-outline-variant/20 bg-surface-container-low w-full min-h-[650px] lg:min-h-[800px] h-[85vh] shadow-xs">
                                    <iframe src="{{ route('prestasi.dokumen', $prestasi->id) }}#toolbar=0&navpanes=0&view=FitH"
                                            class="w-full h-full border-0 block"
                                            title="Pratinjau Dokumen PDF"></iframe>
                                </div>
                            </div>
                        @else
                            <div class="rounded-lg overflow-hidden border border-outline-variant/20 bg-surface-container-low flex flex-col items-center justify-center shadow-xs">
                                <img src="{{ route('prestasi.dokumen', $prestasi->id) }}"
                                     alt="Dokumen {{ $prestasi->prestasi }}"
                                     class="w-full max-h-[500px] object-contain">
                                <div class="w-full bg-surface-container-lowest p-3 border-t border-outline-variant/15 flex justify-end">
                                    <a href="{{ route('prestasi.dokumen', $prestasi->id) }}" target="_blank"
                                       class="text-xs font-bold  hover:underline inline-flex items-center gap-1">
                                        <x-heroicon-o-magnifying-glass-plus class="w-4 h-4" />
                                        Buka Gambar Penuh
                                    </a>
                                </div>
                            </div>
                        @endif
                    @else
                        <div class="py-10 text-center flex flex-col items-center justify-center text-outline gap-2">
                            <x-heroicon-o-document-minus class="w-10 h-10 stroke-1" />
                            <p class="text-sm font-semibold">Tidak ada lampiran dokumen/sertifikat untuk prestasi ini.</p>
                        </div>
                    @endif
                </div>
            </section>
        </div>
    </div>
</div>
