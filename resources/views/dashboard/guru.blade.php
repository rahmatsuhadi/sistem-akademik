<x-app-layout>
    <section class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-on-primary tracking-tight">Dashboard Pengajar</h2>
            <p class="text-xs sm:text-sm text-on-primary-container/80 mt-0.5 flex items-center gap-1.5 font-medium">
                <x-heroicon-o-calendar class="w-4 h-4 text-on-primary-container/70" />
                <span>{{ now()->translatedFormat('l, d F Y') }}</span>
            </p>
        </div>

        <button class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-surface-container-lowest text-primary font-bold text-xs sm:text-sm rounded-lg hover:bg-surface-container active:scale-[0.98] transition self-start sm:self-auto">
            <x-heroicon-o-pencil-square class="w-4 h-4 text-primary" />
            Input Presensi
        </button>
    </section>
</x-app-layout>
