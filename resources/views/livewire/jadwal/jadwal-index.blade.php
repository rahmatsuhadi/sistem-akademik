<div>
    <div
        class="bg-surface-container-lowest rounded-md border border-outline-variant/10 shadow-xs px-5 sm:px-6 py-5 sm:py-6 mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-md bg-primary-fixed/25 text-primary flex items-center justify-center shrink-0">
                <x-heroicon-o-calendar class="w-6 h-6" />
            </div>
            <div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-on-surface tracking-tight mt-1.5">Jadwal Pelajaran
                </h2>
                <p class="text-sm text-on-surface-variant font-medium mt-0.5">Kelola slot KBM, mata pelajaran, dan
                    pengajar per kelas per hari.</p>
            </div>
        </div>
        <x-button  wire:loading.attr="disabled">
            <x-heroicon-o-plus class="w-4 h-4" />
            Tambah Jadwal
        </x-button>
    </div>

    @if (session()->has('success'))
        <div class="mb-5 flex items-center gap-3 p-4 bg-primary-fixed/20 border border-primary-fixed-dim/50 rounded-md"
            x-data x-cloak x-show="true" x-transition>
            <div class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center text-primary shrink-0">
                <x-heroicon-o-check class="w-6 h-6" />
            </div>
            <p class="text-sm font-semibold text-on-primary-fixed-variant">{{ session('success') }}</p>
            <button class="ml-auto text-on-surface-variant hover:text-on-surface"
                x-on:click="$root.remove()">&times;</button>
        </div>
    @endif





</div>
