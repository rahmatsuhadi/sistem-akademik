<header class="h-20 bg-surface border-b border-outline px-4 sm:px-8 flex items-center justify-between gap-4 shrink-0 z-10">
    <div class="flex items-center gap-3">
        <!--Menu Button -->
        <button @click="mobileOpen = !mobileOpen" 
                class="lg:hidden p-2 rounded-lg text-primary hover:bg-surface-dim transition cursor-pointer"
                aria-label="Buka Menu">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>

        <div>
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-secondary"></span>
                <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-widest text-secondary-dark font-mono">
                    {{ config('app.school_name', 'SIAKAD Pesantren') }}
                </span>
            </div>
            <h1 class="text-base sm:text-xl font-extrabold text-primary tracking-tight leading-tight">
                Assalamu'alaikum, {{ Auth::user()->name }}
            </h1>
        </div>
    </div>

    <!-- Dual Date Indicator -->
    {{-- <div class="flex items-center gap-3">
        <div class="hidden sm:flex items-center gap-3 bg-white/70 border border-outline px-3.5 py-1.5 rounded-lg text-xs shadow-xs">
            <x-heroicon-o-calendar-days class="w-4 h-4 text-secondary-dark" />
            <span class="font-bold text-primary font-mono">8 SAFAR 1448 H</span>
            <span class="text-outline">|</span>
            <span class="text-on-surface-variant font-medium">{{ date('d F Y') }}</span>
        </div>
    </div> --}}
</header>


