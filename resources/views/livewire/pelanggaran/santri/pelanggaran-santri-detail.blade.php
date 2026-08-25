<div>
    {{-- Header Breadcrumb & Actions --}}
    <div class="bg-surface-container-lowest rounded-md border border-outline-variant/10 shadow-xs px-5 sm:px-6 py-5 sm:py-6 mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-sm font-semibold text-on-surface-variant">
                <a href="{{ route('pelanggaran-santri.index') }}" wire:navigate class="inline-flex items-center gap-1 hover:text-primary transition">
                    <x-heroicon-o-arrow-left class="w-4 h-4" />
                    Data Pelanggaran
                </a>
                <span class="text-outline">/</span>
                <span class="text-primary">Detail Pelanggaran</span>
            </div>
            <div class="flex items-center gap-3 mt-3">
                <h2 class="text-xl sm:text-2xl font-extrabold text-on-surface tracking-tight">
                    Rincian Pelanggaran Santri
                </h2>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
            <a href="{{ route('pelanggaran-santri.index') }}" wire:navigate class="shrink-0">
                <x-button variant="ghost" size="md">
                    <x-heroicon-o-arrow-left class="w-4 h-4 shrink-0" />
                    Kembali
                </x-button>
            </a>

            @if ($pelanggaran->dokumen_file && $pelanggaran->access_token)
                <div x-data="{ copied: false }">
                    <x-button type="button"
                              variant="outline"
                              size="md"
                              @click="navigator.clipboard.writeText('{{ route('public.pelanggaran-santri.dokumen', $pelanggaran->access_token) }}'); copied = true; setTimeout(() => copied = false, 2500)">
                        <x-heroicon-o-link class="w-4 h-4 text-primary shrink-0" />
                        <span x-text="copied ? 'Link Tersalin! ✓' : 'Salin Link Bukti'">Salin Link Bukti</span>
                    </x-button>
                </div>
            @endif
           
            <a href="{{ route('pelanggaran-santri.edit', $pelanggaran->id) }}" wire:navigate class="shrink-0">
                <x-button variant="primary" size="md">
                    <x-heroicon-o-pencil-square class="w-4 h-4 shrink-0" />
                    Edit Data
                </x-button>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Sisi Kiri: Profil Santri --}}
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-surface-container-lowest rounded-md border border-outline-variant/10 shadow-xs p-6 text-center">
                <h4 class="text-xs font-bold uppercase tracking-wider text-outline mb-4 text-left">Santri Bersangkutan</h4>
                
                @if ($pelanggaran->santri)
                    <div class="relative inline-block mx-auto mb-4">
                        @if (!empty($pelanggaran->santri->foto))
                            <img src="{{ asset('storage/' . $pelanggaran->santri->foto) }}" alt="Foto {{ $pelanggaran->santri->nama }}"
                                 class="w-32 h-32 rounded-xl object-cover shadow-sm ring-4 ring-surface-container border border-outline-variant/20 mx-auto">
                        @else
                            <div class="w-32 h-32 rounded-xl bg-surface-container text-primary flex items-center justify-center mx-auto shadow-inner text-3xl font-extrabold ring-4 ring-surface-container">
                                {{ strtoupper(substr($pelanggaran->santri->nama, 0, 2)) }}
                            </div>
                        @endif
                    </div>

                    <h3 class="text-base font-extrabold text-on-surface">
                        <a href="{{ route('santri.show', $pelanggaran->santri->id) }}" wire:navigate class="hover:text-primary transition">
                            {{ $pelanggaran->santri->nama }}
                        </a>
                    </h3>
                    <p class="text-xs font-semibold text-outline mt-0.5">NIS: {{ $pelanggaran->santri->nis ?? '-' }}</p>

                    <div class="flex flex-wrap justify-center gap-1.5 mt-3">
                        <span class="inline-flex items-center px-2.5 py-0.5 text-xs font-bold">
                            KMI {{ $pelanggaran->santri->kelas_kmi }}
                        </span>
                        <span class="inline-flex items-center px-2.5 py-0.5 text-xs font-bold">
                            Kelas {{ $pelanggaran->santri->kelas_umum }}
                        </span>
                    </div>

                    <div class="mt-5 pt-4 border-t border-outline-variant/15 text-left">
                        <a href="{{ route('santri.show', $pelanggaran->santri->id) }}" wire:navigate class="text-xs font-bold text-primary hover:underline flex items-center justify-center gap-1">
                            <x-heroicon-o-user class="w-4 h-4" />
                            Lihat Profil Lengkap Santri
                        </a>
                    </div>
                @else
                    <div class="text-sm font-semibold text-outline py-6">Data santri tidak ditemukan atau sudah dihapus.</div>
                @endif
            </div>

            {{-- Ringkasan Waktu & Pencatat --}}
            <div class="bg-surface-container-lowest rounded-md border border-outline-variant/10 shadow-xs p-5 space-y-4 text-sm">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-on-surface-variant">Tanggal Pelanggaran</span>
                    <span class="font-bold text-on-surface">
                        {{ is_object($pelanggaran->tanggal) ? $pelanggaran->tanggal->translatedFormat('d F Y') : \Carbon\Carbon::parse($pelanggaran->tanggal)->translatedFormat('d F Y') }}
                    </span>
                </div>
                
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-on-surface-variant">Dicatat Pada</span>
                    <span class="font-medium text-outline text-xs">
                        {{ $pelanggaran->created_at->translatedFormat('d M Y, H:i') }}
                    </span>
                </div>

                <div class="pt-3 border-t border-outline-variant/15 flex items-center justify-between">
                    <span class="text-xs font-medium text-on-surface-variant">Dicatat Oleh</span>
                    <div class="text-right">
                        @if ($pelanggaran->creator)
                            <div class="font-bold text-on-surface text-xs">{{ $pelanggaran->creator->name }}</div>
                        @else
                            <span class="font-medium text-outline text-xs italic">Sistem / Tidak Diketahui</span>
                        @endif
                    </div>
                </div>

                @if ($pelanggaran->updater && $pelanggaran->updated_by !== $pelanggaran->created_by)
                    <div class="pt-2 flex items-center justify-between">
                        <span class="text-xs font-medium text-on-surface-variant">Diubah Oleh</span>
                        <div class="text-right">
                            <div class="font-bold text-on-surface text-xs">{{ $pelanggaran->updater->name }}</div>
                            <span class="text-[11px] font-semibold text-outline capitalize">{{ $pelanggaran->updater->role ?? 'Petugas' }}</span>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Sisi Kanan: Detail Pelanggaran & Foto Bukti --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Info Pelanggaran --}}
            <section class="bg-surface-container-lowest rounded-md border border-outline-variant/10 shadow-xs overflow-hidden">
                <div class="px-6 py-4 bg-surface-container/60 border-b border-outline-variant/15 flex items-center gap-2.5">
                    <span class="inline-flex items-center justify-center w-8 h-8 text-error">
                        <x-heroicon-o-exclamation-triangle class="w-5 h-5" />
                    </span>
                    <div>
                        <h3 class="text-base font-extrabold text-on-surface">Data Pelanggaran</h3>
                        <p class="text-xs font-medium text-on-surface-variant">Bentuk pelanggaran dan keterangan</p>
                    </div>
                </div>

                <div class="p-6 space-y-5">
                    <div>
                        <dt class="text-xs font-bold text-on-surface-variant/80 uppercase tracking-wider">Nama / Bentuk Pelanggaran</dt>
                        <dd class="mt-1 text-lg font-extrabold text-on-surface">{{ $pelanggaran->pelanggaran }}</dd>
                    </div>

                    <div>
                        <dt class="text-xs font-bold text-on-surface-variant/80 uppercase tracking-wider">Keterangan / Tindak Lanjut</dt>
                        <dd class="mt-1 font-medium text-on-surface leading-relaxed whitespace-pre-line bg-surface-container-low/50 p-4 rounded-lg border border-outline-variant/15">
                            {{ $pelanggaran->keterangan ?: 'Tidak ada keterangan tambahan.' }}
                        </dd>
                    </div>
                </div>
            </section>

            {{-- Bukti Foto Dokumen --}}
            <section class="bg-surface-container-lowest rounded-md border border-outline-variant/10 shadow-xs overflow-hidden">
                <div class="px-6 py-4 bg-surface-container/60 border-b border-outline-variant/15 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="inline-flex items-center justify-center w-8 h-8 text-secondary">
                            <x-heroicon-o-photo class="w-5 h-5" />
                        </span>
                        <div>
                            <h3 class="text-base font-extrabold text-on-surface">Foto Bukti Dokumen</h3>
                            <p class="text-xs font-medium text-on-surface-variant">Lampiran bukti kejadian atau berkas pendukung</p>
                        </div>
                    </div>

                    @if ($pelanggaran->dokumen_file)
                        <a href="{{ route('pelanggaran-santri.dokumen', ['id' => $pelanggaran->id, 'download' => 1]) }}"
                           class="inline-flex items-center gap-1.5 text-xs font-bold hover:underline">
                            <x-heroicon-o-arrow-down-tray class="w-4 h-4" />
                            Unduh Foto
                        </a>
                    @endif
                </div>

                <div class="p-6">
                    @if ($pelanggaran->dokumen_file)
                        <div class="rounded-lg overflow-hidden border border-outline-variant/20 bg-surface-container-low flex flex-col items-center justify-center shadow-xs">
                            <img src="{{ route('pelanggaran-santri.dokumen', $pelanggaran->id) }}"
                                 alt="Bukti {{ $pelanggaran->pelanggaran }}"
                                 class="w-full max-h-[500px] object-contain">
                            <div class="w-full bg-surface-container-lowest p-3 border-t border-outline-variant/15 flex justify-end">
                                <a href="{{ route('pelanggaran-santri.dokumen', $pelanggaran->id) }}" target="_blank"
                                   class="text-xs font-bold hover:underline inline-flex items-center gap-1">
                                    <x-heroicon-o-magnifying-glass-plus class="w-4 h-4" />
                                    Buka Foto Penuh
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="py-10 text-center flex flex-col items-center justify-center text-outline gap-2">
                            <x-heroicon-o-photo class="w-10 h-10 stroke-1" />
                            <p class="text-sm font-semibold">Tidak ada lampiran foto bukti untuk pelanggaran ini.</p>
                        </div>
                    @endif
                </div>
            </section>
        </div>
    </div>

</div>
