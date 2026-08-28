<div class="space-y-6">

    <!-- Flash Message Notification -->
    @if (session()->has('message'))
        <div
            class="p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-bold flex items-center gap-2">
            <x-heroicon-o-check-circle class="w-5 h-5 text-emerald-600" />
            <span>{{ session('message') }}</span>
        </div>
    @endif

    <!-- Sub-Header & Navigation -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b-2 border-primary">
        <div class="flex items-center gap-3">
            <a href="{{ route('perkembangan-fisik.lihat', $kelas->id) }}"
                class="p-2 rounded-lg bg-surface-bright hover:bg-primary/10 text-primary border border-outline/70 transition cursor-pointer"
                title="Kembali ke Lihat Data Fisik">
                <x-heroicon-o-arrow-left class="w-5 h-5" />
            </a>
            <div>
                <h3 class="text-xl sm:text-2xl font-black text-primary tracking-tight">
                    Catat Data Fisik - Kelas {{ $kelas->nama }}
                </h3>
                <p class="text-sm text-on-surface-variant/80 mt-0.5">
                    Wali Kelas: <span
                        class="font-semibold text-primary">{{ $kelas->waliKelas->nama ?? 'Belum Ditentukan' }}</span>
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2">

            <x-button variant="outline" href="{{ route('perkembangan-fisik.lihat', $kelas->id) }}">
                <x-heroicon-o-eye class="w-4 h-4" />
                <span>Lihat Data Fisik</span>
            </x-button>

            <x-button type="button" wire:click="save" wire:loading.attr="disabled">
                <x-heroicon-o-check class="w-4 h-4" />
                <span wire:target="save">Simpan Semua Data</span>
            </x-button>
        </div>
    </div>

    <!-- Filter Bar: Tahun, Bulan Tabs & Search -->
    <div
        class="bg-white border border-outline/70 border-l-4 border-l-primary rounded-r-xl rounded-l-sm p-4 sm:p-5 space-y-4">

        <!-- Row 1: Tahun & Search -->
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4">

            <!-- Filter Tahun -->
            <div class="flex items-center gap-3">
                <label for="filterTahun"
                    class="text-xs font-bold uppercase tracking-wider text-secondary-dark whitespace-nowrap">
                    Tahun:
                </label>
                <div class="flex items-center gap-1">
                    <button type="button" wire:click="setTahun({{ $tahun - 1 }})"
                        class="p-2 rounded bg-surface-bright hover:bg-primary/10 border border-outline text-primary transition cursor-pointer">
                        <x-heroicon-o-chevron-left class="w-4 h-4" />
                    </button>

                    <input type="number" wire:model.live.lazy="tahun" min="2000" max="2100"
                        oninput="if (this.value.length > 4) this.value = this.value.slice(0, 4);"
                        class="w-24 px-2 py-1.5 text-center bg-surface-bright border border-outline rounded text-sm font-bold text-primary focus:ring-1 focus:ring-primary outline-none [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none" />

                    <button type="button" wire:click="setTahun({{ $tahun + 1 }})"
                        class="p-2 rounded bg-surface-bright hover:bg-primary/10 border border-outline text-primary transition cursor-pointer">
                        <x-heroicon-o-chevron-right class="w-4 h-4" />
                    </button>
                </div>
            </div>

            <!-- Search Input -->
            <div class="relative flex-1 max-w-md">
                <div class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-primary/70">
                    <x-heroicon-o-magnifying-glass class="w-4 h-4" />
                </div>
                <x-input type="text" wire:model.live.debounce.300ms="search"
                    placeholder="Cari nama santri atau NIS..." class="pl-10" />
            </div>
        </div>

        <!-- Row 2: Tabs Bulan (1 - 12) -->
        <div class="pt-2 border-t border-outline/40">
            <div class="flex items-center gap-1 overflow-x-auto pb-1 scrollbar-none">
                @foreach ($daftarBulan as $num => $namaBulan)
                    <button type="button" wire:click="setBulan({{ $num }})"
                        class="px-3 py-1.5 text-sm font-bold rounded transition whitespace-nowrap cursor-pointer {{ $bulan === $num ? 'bg-primary text-white shadow-xs' : 'bg-surface-dim text-on-surface-variant hover:bg-primary/10 hover:text-primary' }}">
                        {{ $namaBulan }}
                    </button>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Editable Physical Data Table with AlpineJS Live BMI -->
    <div class="bg-white border border-outline rounded-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr
                        class="bg-primary text-on-primary uppercase tracking-wider text-xs border-b border-secondary/40">
                        <th class="py-3.5 px-4 font-bold hidden md:table-cell">No</th>
                        <th class="py-3.5 px-4 font-bold hidden md:table-cell">NIS</th>
                        <th class="py-3.5 px-4 font-bold">Nama Santri</th>
                        <th class="py-3.5 px-4 font-bold text-center w-36">TB (cm)</th>
                        <th class="py-3.5 px-4 font-bold text-center w-36">BB (kg)</th>
                        <th class="py-3.5 px-4 font-bold text-center">BMI</th>
                        <th class="py-3.5 px-4 font-bold text-center">Status Gizi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline">
                    @forelse ($santris as $index => $santri)
                        <tr wire:key="santri-catat-row-{{ $santri->id }}" x-data="{
                            tb: $wire.entangle('form.formData.{{ $santri->id }}.tinggi_badan').live,
                            bb: $wire.entangle('form.formData.{{ $santri->id }}.berat_badan').live,
                            get bmi() {
                                const t = parseFloat(this.tb);
                                const b = parseFloat(this.bb);
                                if (!t || !b || t <= 0 || b <= 0) return null;
                                const meter = t / 100;
                                return (b / (meter * meter)).toFixed(1);
                            },
                            get statusGizi() {
                                const val = this.bmi;
                                if (!val) return '-';
                                const num = parseFloat(val);
                                if (num < {{ \App\Services\PerkembanganFisikService::BMI_GIZI_KURANG_LIMIT }}) return 'Gizi Kurang';
                                if (num <= {{ \App\Services\PerkembanganFisikService::BMI_NORMAL_LIMIT }}) return 'Normal';
                                return 'Gizi Lebih';
                            },
                            get statusClass() {
                                const status = this.statusGizi;
                                if (status === 'Normal') return 'bg-emerald-300 text-emerald-800 ';
                                if (status === 'Gizi Kurang') return 'bg-amber-300 text-amber-800 ';
                                if (status === 'Gizi Lebih') return 'bg-rose-300 text-rose-800 ';
                                return ' text-gray-500 ';
                            }
                        }"
                            class="hover:bg-surface/90 transition {{ $index % 2 === 0 ? 'bg-white' : 'bg-surface-bright' }}">

                            <!-- No -->
                            <td class="hidden md:table-cell py-3.5 px-4 font-mono text-xs text-on-surface-variant">
                                {{ $santris->firstItem() + $index }}
                            </td>

                            <!-- NIS -->
                            <td class="hidden md:table-cell py-3.5 px-4 font-mono text-xs font-bold text-secondary-dark">
                                {{ $santri->nis }}
                            </td>

                            <!-- Nama Santri -->
                            <td class="py-3.5 px-4 whitespace-nowrap font-bold text-primary">
                                {{ $santri->nama }}
                            </td>

                            <!-- Input Tinggi Badan -->
                            <td class="py-2 px-3 text-center min-w-[100px] w-28">
                                <input type="number" step="0.1" min="0" x-model="tb" placeholder=""
                                    class="w-full px-2.5 py-1.5 text-center font-mono font-bold text-sm bg-surface-bright border border-outline rounded focus:bg-white focus:border-primary focus:ring-1 focus:ring-primary outline-none" />
                                @error('form.formData.' . $santri->id . '.tinggi_badan')
                                    <p class="text-[10px] text-rose-600 font-medium mt-0.5">{{ $message }}</p>
                                @enderror
                            </td>

                            <!-- Input Berat Badan -->
                            <td class="py-2 px-3 text-center min-w-[100px] w-28">
                                <input type="number" step="0.1" min="0" x-model="bb" placeholder=""
                                    class="w-full px-2.5 py-1.5 text-center font-mono font-bold text-sm bg-surface-bright border border-outline rounded focus:bg-white focus:border-primary focus:ring-1 focus:ring-primary outline-none" />
                                @error('form.formData.' . $santri->id . '.berat_badan')
                                    <p class="text-[10px] text-rose-600 font-medium mt-0.5">{{ $message }}</p>
                                @enderror
                            </td>

                            <!-- Live BMI Calculation -->
                            <td class="py-3.5 px-4 text-center whitespace-nowrap font-mono font-bold text-primary">
                                <span x-text="bmi ? bmi : '-'"></span>
                            </td>

                            <!-- Live Status Gizi Calculation -->
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                <span x-text="statusGizi" :class="statusClass"
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold ">
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-on-surface-variant/70">
                                <div class="flex flex-col items-center gap-2">
                                    <x-heroicon-o-user-group class="w-8 h-8 text-primary/40" />
                                    <p class="font-bold text-sm text-on-surface">Data Santri Tidak Ditemukan</p>
                                    <p class="text-xs text-on-surface-variant/70">Belum ada santri terdaftar di kelas
                                        ini atau sesuaikan kata kunci pencarian.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Bottom Save Button Bar & Pagination -->
        <div
            class="px-4 py-3 bg-surface border-t border-outline flex flex-col sm:flex-row items-center justify-between gap-4">
            <div>
                {{ $santris->links() }}
            </div>
            <x-button type="button" wire:click="save" wire:loading.attr="disabled">
                <span wire:target="save">Simpan Semua Data</span>

            </x-button>
        </div>
    </div>
</div>
