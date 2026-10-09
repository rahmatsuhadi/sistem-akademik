<header class="h-20 bg-surface border-b border-outline px-4 sm:px-8 flex items-center justify-between gap-4 shrink-0 z-10">
    <div class="flex items-center gap-3">
        <button @click="sidebarCollapsed = !sidebarCollapsed" type="button" class="sidebar-expand-btn hidden lg:hidden p-2 min-w-[44px] min-h-[44px] flex items-center justify-center rounded-lg text-primary hover:bg-surface-dim transition cursor-pointer" aria-label="Perluas sidebar">
            <x-heroicon-o-bars-3 class="w-5 h-5" />
        </button>
        <!-- Mobile Menu Button -->
        <button @click="mobileOpen = !mobileOpen" 
                type="button"
                class="lg:hidden p-2 min-w-[44px] min-h-[44px] flex items-center justify-center rounded-lg text-primary hover:bg-surface-dim transition cursor-pointer"
                aria-label="Buka Menu">
            <x-heroicon-o-bars-3 class="w-6 h-6" />
        </button>

        <div>
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-secondary"></span>
                <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-widest text-secondary-dark font-mono">
                    {{ config('app.school_name', 'Sistem Akademik') }}
                </span>
            </div>
            <h1 class="text-base sm:text-xl font-extrabold text-primary tracking-tight leading-tight">
                Assalamu'alaikum, {{ Auth::user()->name }}
            </h1>
        </div>
    </div>

    <div class="flex items-center gap-3">
        <button @click="sidebarCollapsed = !sidebarCollapsed" type="button" class="sidebar-toggle-desktop hidden lg:inline-flex p-2 min-w-[44px] min-h-[44px] flex items-center justify-center rounded-lg text-primary hover:bg-surface-dim transition cursor-pointer" aria-label="Ciutkan sidebar">
            <x-heroicon-o-bars-3 class="w-5 h-5" />
        </button>

        @if ($activeTahunAjaran ?? null)
            <div class="hidden sm:flex items-center gap-2 bg-primary-container/10 border border-primary/20 px-3 py-1.5 rounded-lg text-xs">
                <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                <span class="font-bold text-primary text-sm">TA {{ $activeTahunAjaran->tahun }} ({{ ucfirst($activeTahunAjaran->semester) }})</span>
            </div>
        @else
            <div class="hidden sm:flex items-center gap-2 bg-amber-500/10 border border-amber-500/30 px-3 py-1.5 rounded-lg text-xs">
                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                <span class="font-medium text-amber-800">TA Belum Aktif</span>
            </div>
        @endif
    </div>
</header>
