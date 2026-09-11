<div class="space-y-4">
    <div class="flex items-center justify-between pb-2 border-b border-outline">
        <h4 class="text-sm font-black text-primary flex items-center gap-2">
            <x-heroicon-o-academic-cap class="w-4 h-4 text-secondary" />
            <span>Linimasa Riwayat Penempatan & Mutasi Kelas</span>
        </h4>
        <span class="text-xs text-on-surface-variant font-medium">{{ $riwayat->count() }} Periode</span>
    </div>

    @if ($riwayat->isEmpty())
        <div class="py-8 text-center text-on-surface-variant/70 border border-dashed border-outline rounded-lg">
            <p class="text-xs font-semibold">Belum ada riwayat penempatan rombel untuk santri ini.</p>
        </div>
    @else
        <div class="relative pl-6 space-y-6 before:absolute before:left-2 before:top-2 before:bottom-2 before:w-0.5 before:bg-outline">
            @foreach ($riwayat as $item)
                @php
                    $badgeStyle = match ($item->status) {
                        'aktif' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                        'pindah' => 'bg-blue-100 text-blue-800 border-blue-300',
                        'naik' => 'bg-purple-100 text-purple-800 border-purple-300',
                        'tinggal' => 'bg-amber-100 text-amber-800 border-amber-300',
                        'lulus' => 'bg-emerald-200 text-emerald-900 border-emerald-400',
                        'keluar' => 'bg-rose-100 text-rose-800 border-rose-300',
                        default => 'bg-stone-100 text-stone-800 border-stone-300',
                    };
                    $dotStyle = match ($item->status) {
                        'aktif' => 'bg-emerald-500 ring-emerald-100',
                        'pindah' => 'bg-blue-500 ring-blue-100',
                        'naik' => 'bg-purple-500 ring-purple-100',
                        'tinggal' => 'bg-amber-500 ring-amber-100',
                        'lulus' => 'bg-emerald-600 ring-emerald-200',
                        'keluar' => 'bg-rose-500 ring-rose-100',
                        default => 'bg-stone-400 ring-stone-100',
                    };
                @endphp
                <div class="relative group">
                    <div class="absolute -left-[27px] top-1 w-3.5 h-3.5 rounded-full ring-4 {{ $dotStyle }}"></div>
                    <div class="bg-surface-container-lowest border border-outline/80 rounded-lg p-3.5 hover:shadow-xs transition">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <span class="font-extrabold text-primary text-sm">{{ $item->kelas?->nama ?? '-' }}</span>
                                <span class="text-xs text-on-surface-variant font-medium">({{ $item->tahunAjaran?->tahun ?? '-' }} - Semester {{ ucfirst($item->tahunAjaran?->semester ?? '-') }})</span>
                            </div>
                            <span class="px-2 py-0.5 text-2xs font-bold uppercase rounded-full border {{ $badgeStyle }}">
                                {{ $item->status }}
                            </span>
                        </div>

                        <div class="mt-2 text-xs text-on-surface-variant grid sm:grid-cols-2 gap-1.5">
                            <div>
                                <span class="text-on-surface-variant/70">Wali Kelas:</span>
                                <span class="font-semibold text-on-surface">{{ $item->kelas?->waliKelas?->nama ?? '-' }}</span>
                            </div>
                            <div>
                                <span class="text-on-surface-variant/70">Periode Efektif:</span>
                                <span class="font-semibold text-on-surface">
                                    {{ $item->tanggal_mulai ? $item->tanggal_mulai->format('d/m/Y') : '-' }} s/d {{ $item->tanggal_selesai ? $item->tanggal_selesai->format('d/m/Y') : 'Sekarang' }}
                                </span>
                            </div>
                        </div>

                        @if ($item->alasan)
                            <p class="mt-2 text-2xs text-on-surface-variant/80 italic bg-surface-container-high/30 px-2 py-1 rounded">
                                Catatan: {{ $item->alasan }}
                            </p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
