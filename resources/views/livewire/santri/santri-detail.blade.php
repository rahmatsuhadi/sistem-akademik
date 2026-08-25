<div>
    {{-- Header Breadcrumb & Actions --}}
    <div class="bg-surface-container-lowest rounded-md border border-outline-variant/10 shadow-xs px-5 sm:px-6 py-5 sm:py-6 mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-sm font-semibold text-on-surface-variant">
                <a href="{{ route('santri.index') }}" wire:navigate class="inline-flex items-center gap-1 hover:text-primary transition">
                    <x-heroicon-o-arrow-left class="w-4 h-4" />
                    Data Santri
                </a>
                <span class="text-outline">/</span>
                <span class="text-primary">Detail Santri</span>
            </div>
            <div class="flex items-center gap-3 mt-3">
                <h2 class="text-xl sm:text-2xl font-extrabold text-on-surface tracking-tight">
                    Profil Santri
                </h2>
                @if (!empty($santri->nis))
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-primary-fixed/40 text-on-primary-fixed-variant">
                        NIS: {{ $santri->nis }}
                    </span>
                @endif
            </div>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('santri.index') }}" wire:navigate>
                <x-button variant="ghost" size="md">
                    <x-heroicon-o-arrow-left class="w-4 h-4" />
                    Kembali
                </x-button>
            </a>
            <a href="{{ route('santri.edit', $santri->id) }}" wire:navigate>
                <x-button variant="primary" size="md">
                    <x-heroicon-o-pencil-square class="w-4 h-4" />
                    Edit Profil
                </x-button>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Sisi Kiri: Profil Card --}}
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-surface-container-lowest rounded-md border border-outline-variant/10 shadow-xs overflow-hidden text-center p-6">
                <div class="relative inline-block mx-auto mb-4">
                    @if (!empty($santri->foto))
                        <img src="{{ asset('storage/' . $santri->foto) }}" alt="Foto {{ $santri->nama }}"
                             class="w-32 h-32 rounded-xl object-cover shadow-sm ring-4 ring-surface-container border border-outline-variant/20 mx-auto">
                    @else
                        <div class="w-32 h-32 rounded-xl bg-surface-container text-primary flex items-center justify-center mx-auto shadow-inner text-3xl font-extrabold ring-4 ring-surface-container">
                            {{ strtoupper(substr($santri->nama, 0, 2)) }}
                        </div>
                    @endif
                </div>

                <h3 class="text-lg font-extrabold text-on-surface">{{ $santri->nama }}</h3>
                <p class="text-xs font-semibold text-outline mt-0.5">{{ $santri->nis ? 'NIS: ' . $santri->nis : 'Belum memiliki NIS' }}</p>

                <div class="flex flex-wrap justify-center gap-1.5 mt-4">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-primary-fixed/30 text-on-primary-fixed-variant">
                        KMI {{ $santri->kelas_kmi }}
                    </span>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-secondary-fixed/40 text-on-secondary-fixed-variant">
                        Kelas {{ $santri->kelas_umum }}
                    </span>
                </div>

                <div class="mt-6 pt-5 border-t border-outline-variant/15 text-left space-y-3">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-medium text-on-surface-variant">Satuan Pendidikan</span>
                        <span class="font-bold text-on-surface text-right">{{ $santri->satuan_pendidikan }}</span>
                    </div>
                    @if ($santri->nomor_telepon)
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-medium text-on-surface-variant">Kontak / WA</span>
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $santri->nomor_telepon) }}" target="_blank"
                               class="font-bold text-primary hover:underline inline-flex items-center gap-1">
                                {{ $santri->nomor_telepon }}
                                <x-heroicon-o-arrow-top-right-on-square class="w-3.5 h-3.5" />
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Sisi Kanan: Detail Lengkap --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Informasi Pribadi --}}
            <section class="bg-surface-container-lowest rounded-md border border-outline-variant/10 shadow-xs overflow-hidden">
                <div class="px-6 py-4 bg-surface-container/60 border-b border-outline-variant/15 flex items-center gap-2.5">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-sm bg-primary-fixed text-primary">
                        <x-heroicon-o-user class="w-5 h-5" />
                    </span>
                    <div>
                        <h3 class="text-base font-extrabold text-on-surface">Informasi Pribadi & Keluarga</h3>
                        <p class="text-xs font-medium text-on-surface-variant">Biodata lengkap santri</p>
                    </div>
                </div>

                <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-y-4 gap-x-6 text-sm">
                    <div>
                        <dt class="text-xs font-bold text-on-surface-variant/80 uppercase tracking-wider">NIS</dt>
                        <dd class="mt-1 font-semibold text-on-surface">{{ $santri->nis ?? '-' }}</dd>
                    </div>

                    <div>
                        <dt class="text-xs font-bold text-on-surface-variant/80 uppercase tracking-wider">Nama Lengkap</dt>
                        <dd class="mt-1 font-semibold text-on-surface">{{ $santri->nama }}</dd>
                    </div>

                    <div>
                        <dt class="text-xs font-bold text-on-surface-variant/80 uppercase tracking-wider">Tempat, Tanggal Lahir</dt>
                        <dd class="mt-1 font-semibold text-on-surface">
                            {{ $santri->tempat_lahir }}, 
                            {{ is_object($santri->tanggal_lahir) ? $santri->tanggal_lahir->translatedFormat('d F Y') : \Carbon\Carbon::parse($santri->tanggal_lahir)->translatedFormat('d F Y') }}
                            <span class="text-xs text-outline font-medium">({{ \Carbon\Carbon::parse($santri->tanggal_lahir)->age }} tahun)</span>
                        </dd>
                    </div>

                    <div>
                        <dt class="text-xs font-bold text-on-surface-variant/80 uppercase tracking-wider">Nama Orang Tua / Wali</dt>
                        <dd class="mt-1 font-semibold text-on-surface">{{ $santri->nama_orang_tua ?? '-' }}</dd>
                    </div>

                    <div>
                        <dt class="text-xs font-bold text-on-surface-variant/80 uppercase tracking-wider">Nomor Telepon / WhatsApp</dt>
                        <dd class="mt-1 font-semibold text-on-surface">{{ $santri->nomor_telepon ?? '-' }}</dd>
                    </div>

                    <div class="sm:col-span-2">
                        <dt class="text-xs font-bold text-on-surface-variant/80 uppercase tracking-wider">Alamat Lengkap</dt>
                        <dd class="mt-1 font-medium text-on-surface leading-relaxed whitespace-pre-line">{{ $santri->alamat }}</dd>
                    </div>
                </div>
            </section>

            {{-- Informasi Akademik --}}
            <section class="bg-surface-container-lowest rounded-md border border-outline-variant/10 shadow-xs overflow-hidden">
                <div class="px-6 py-4 bg-surface-container/60 border-b border-outline-variant/15 flex items-center gap-2.5">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-sm bg-secondary-fixed text-secondary">
                        <x-heroicon-o-academic-cap class="w-5 h-5" />
                    </span>
                    <div>
                        <h3 class="text-base font-extrabold text-on-surface">Informasi Akademik</h3>
                        <p class="text-xs font-medium text-on-surface-variant">Jenjang kelas dan kurikulum yang ditempuh</p>
                    </div>
                </div>

                <div class="p-6 grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
                    <div class="bg-surface-container-low/60 rounded-md p-4 border border-outline-variant/15">
                        <span class="text-xs font-bold text-on-surface-variant block mb-1">Kelas KMI</span>
                        <span class="text-lg font-black text-primary">KMI {{ $santri->kelas_kmi }}</span>
                    </div>

                    <div class="bg-surface-container-low/60 rounded-md p-4 border border-outline-variant/15">
                        <span class="text-xs font-bold text-on-surface-variant block mb-1">Kelas Umum</span>
                        <span class="text-lg font-black text-secondary">Kelas {{ $santri->kelas_umum }}</span>
                    </div>

                    <div class="bg-surface-container-low/60 rounded-md p-4 border border-outline-variant/15">
                        <span class="text-xs font-bold text-on-surface-variant block mb-1">Satuan Pendidikan</span>
                        <span class="text-base font-extrabold text-on-surface">{{ $santri->satuan_pendidikan }}</span>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>
