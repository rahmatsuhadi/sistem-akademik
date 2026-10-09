<div x-data="{ confirmActivate: false, selectedTaId: null, selectedTaLabel: '', isGenap: false }" class="max-w-5xl mx-auto space-y-6">
    <div class="pb-4 border-b-2 border-primary">
        <h2 class="text-xl font-black text-primary">Manajemen Tahun Ajaran</h2>
        <p class="mt-1 text-xs text-on-surface-variant">Atur periode akademik dan semester aktif.</p>
    </div>

    @if (session()->has('message'))
        <div class="flex items-center gap-3 p-4 bg-primary-container/10 border border-primary/30 text-on-surface rounded-lg">
            <div class="w-7 h-7 rounded-full bg-primary text-on-primary-container flex items-center justify-center shrink-0">
                <x-heroicon-o-check class="w-4 h-4" />
            </div>
            <p class="text-xs font-bold">{{ session('message') }}</p>
        </div>
    @endif

    <form wire:submit.prevent="save" class="bg-surface-container-lowest border border-outline/70 border-l-4 border-l-primary rounded-r-xl rounded-l-sm p-5 space-y-4">
        <h3 class="text-sm font-extrabold text-primary">Tambah Tahun Ajaran</h3>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <x-input-label for="tahun" value="Tahun Ajaran"  :required="true"/>
                <x-input id="tahun" type="text" wire:model="tahun" required class="mt-1" placeholder="Contoh: 2026/2027" />
                <x-input-error :messages="$errors->get('tahun')" class="mt-1" />
            </div>
            <div>
                <x-input-label for="semester" value="Semester" :required="true"/>
                <x-select id="semester" wire:model="semester" class="mt-1">
                    <option value="ganjil">Ganjil</option>
                    <option value="genap">Genap</option>
                </x-select>
                <x-input-error :messages="$errors->get('semester')" class="mt-1" />
            </div>
            <div>
                <x-input-label for="tanggal_mulai" value="Tanggal Mulai"  :required="true"/>
                <x-input id="tanggal_mulai" type="date" wire:model="tanggal_mulai" class="mt-1" />
                <x-input-error :messages="$errors->get('tanggal_mulai')" class="mt-1" />
            </div>
            <div>
                <x-input-label for="tanggal_selesai" value="Tanggal Selesai"  :required="true"  />
                <x-input id="tanggal_selesai" type="date" wire:model="tanggal_selesai" class="mt-1" />
                <x-input-error :messages="$errors->get('tanggal_selesai')" class="mt-1" />
            </div>
        </div>
        <x-button type="submit"><x-heroicon-o-plus class="w-4 h-4" />Simpan</x-button>
    </form>

    <div class="bg-surface-container-lowest border border-outline rounded-sm overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="bg-primary text-on-primary uppercase tracking-wider text-xs border-b border-secondary/40">
                    <th class="p-3.5 font-bold">Tahun</th>
                    <th class="p-3.5 font-bold">Semester</th>
                    <th class="p-3.5 font-bold">Periode</th>
                    <th class="p-3.5 font-bold">Status</th>
                    <th class="p-3.5 font-bold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline">
                @foreach ($tahunAjarans as $ta)
                    <tr class="hover:bg-surface-bright transition">
                        <td class="p-3.5 font-bold text-primary">{{ $ta->tahun }}</td>
                        <td class="p-3.5 capitalize text-on-surface">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $ta->semester === 'ganjil' ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800' }}">
                                {{ $ta->semester }}
                            </span>
                        </td>
                        <td class="p-3.5 text-xs text-on-surface-variant">
                            {{ $ta->tanggal_mulai ? $ta->tanggal_mulai->format('d/m/Y') : '-' }} s/d {{ $ta->tanggal_selesai ? $ta->tanggal_selesai->format('d/m/Y') : '-' }}
                        </td>
                        <td class="p-3.5">
                            <span class="px-2 py-1 text-xs rounded-full font-bold {{ $ta->is_active ? 'bg-primary-container text-on-primary-container' : 'bg-surface-container-high text-on-surface-variant' }}">
                                {{ $ta->is_active ? 'Aktif' : 'Tidak Aktif' }}
                            </span>
                        </td>
                        <td class="p-3.5 text-right">
                            @if (! $ta->is_active)
                                <x-button size="sm" type="button" x-on:click="selectedTaId = {{ $ta->id }}; selectedTaLabel = '{{ $ta->tahun }} ({{ ucfirst($ta->semester) }})'; isGenap = {{ $ta->semester === 'genap' ? 'true' : 'false' }}; confirmActivate = true">
                                    Aktifkan
                                </x-button>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">
        {{ $tahunAjarans->links() }}
    </div>

    <!-- Modal Konfirmasi Aktivasi Tahun Ajaran -->
    <x-modal x-model="confirmActivate" maxWidth="md">
        <div class="flex items-center gap-3 text-secondary mb-2">
            <x-heroicon-o-academic-cap class="w-6 h-6 shrink-0" />
            <h3 class="text-base font-extrabold tracking-tight">Konfirmasi Aktivasi Periode</h3>
        </div>

        <p class="text-sm text-on-surface-variant leading-relaxed">
            Aktifkan periode akademik <span class="font-bold text-primary" x-text="selectedTaLabel"></span>?
        </p>
        <template x-if="isGenap">
            <p class="mt-2 text-xs text-amber-700 bg-amber-50 p-2.5 rounded-lg border border-amber-200">
                Anggota rombel aktif dari semester Ganjil akan disalin secara otomatis ke semester Genap ini.
            </p>
        </template>

        <div class="mt-6 flex justify-end gap-2">
            <x-button variant="outline" type="button" x-on:click="confirmActivate = false">
                Batal
            </x-button>
            <x-button type="button" x-on:click="$wire.activate(selectedTaId); confirmActivate = false">
                Aktifkan Sekarang
            </x-button>
        </div>
    </x-modal>
</div>

