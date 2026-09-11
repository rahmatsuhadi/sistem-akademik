<!-- Mobile Backdrop -->
<div x-show="mobileOpen" 
     x-transition:enter="transition-opacity ease-linear duration-200"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition-opacity ease-linear duration-150"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     @click="mobileOpen = false" 
     class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-40 lg:hidden" 
     x-cloak></div>

      @php
        $totalSantri = \App\Models\Santri::count() ?: 0;
    @endphp

<!-- Sidebar Container  -->
<aside :class="{ 'translate-x-0': mobileOpen }"
       class="-translate-x-full lg:translate-x-0 sidebar-root fixed inset-y-0 left-0 z-50 lg:sticky top-0 bg-primary text-on-primary border-r border-secondary/30 flex flex-col h-screen transition-transform duration-300 ease-in-out w-72 max-w-[85vw]">
    
    <!-- Sidebar Header & Branding -->
    <div class="h-20 px-6 flex items-center justify-between border-b border-secondary/20 bg-primary-container/80 ">
        <div class="flex items-center gap-3.5 min-w-0">
            
            <x-application-logo/>
            <div class="flex flex-col min-w-0">
                <h1 class="sidebar-text font-bold text-sm tracking-wider text-surface-bright uppercase truncate">
                    {{ config('app.name', 'Sistem Akademik') }}
                </h1>
                {{-- <p class="text-xs text-on-primary-container font-arabic tracking-wide truncate">
                    {{ config('app.school_name', 'معهد دار الحكمة الإسلامي') }}
                </p> --}}
            </div>
        </div>

        <!-- Close Button -->
        <button @click="mobileOpen = false" 
                type="button"
                class="lg:hidden text-outline hover:text-white transition-colors">
            <x-heroicon-o-x-mark class="w-6 h-6" />
        </button>
    </div>

    <div class="px-6 py-2.5 bg-primary-dark/60 border-b border-secondary/15 flex items-center justify-between text-xs text-surface-dim">
        @if ($activeTahunAjaran)
            <span class="flex items-center gap-2 truncate">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse shrink-0"></span>
                <span class="font-medium text-surface-bright truncate">TA {{ $activeTahunAjaran->tahun }} - {{ ucfirst($activeTahunAjaran->semester) }}</span>
            </span>
            <span class="bg-secondary/20 text-on-primary-container px-2 py-0.5 rounded border border-secondary/30 text-[11px] font-mono shrink-0">Aktif</span>
        @else
            <a href="{{ auth()->user()?->isAdmin() ? route('tahun-ajaran.index') : '#' }}" wire:navigate class="flex items-center justify-between w-full text-amber-300 hover:text-amber-200 transition-colors">
                <span class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-amber-400 shrink-0"></span>
                    <span class="font-medium">TA Belum Aktif</span>
                </span>
                @if (auth()->user()?->isAdmin())
                    <span class="text-[10px] underline underline-offset-2">Atur</span>
                @endif
            </a>
        @endif
    </div>

    <!-- Navigation Menu Links-->
    <nav class="flex-1 px-4 py-5 space-y-6 custom-scrollbar overflow-y-auto">
        
        <!-- Main -->
        <div>
            <div class="sidebar-text px-3 text-[10px] font-bold tracking-widest text-on-primary-container/90 uppercase mb-2">
                UTAMA
            </div>
            <div class="space-y-1">
                <a href="{{ route('dashboard') }}" 
                   class="sidebar-link-center flex items-center gap-3 px-3.5 py-2.5 rounded-md text-sm font-medium transition-colors duration-150 {{ request()->routeIs('dashboard') ? 'bg-secondary text-primary-dark font-semibold shadow-xs' : 'text-surface-dim hover:bg-primary-container/60 hover:text-white' }}">
                    <x-heroicon-o-home class="w-5 h-5 " />
                    <span class="sidebar-text">Dashboard Utama</span>
                </a>
            </div>
        </div>

        <!-- Group: MASTER DATA -->
        @if (auth()->user()->isAdmin())
            <div>
                <div class="sidebar-text px-3 text-[10px] font-bold tracking-widest text-on-primary-container/90 uppercase mb-2">
                    MASTER DATA
                </div>
                <div class="space-y-1">
                    <!-- Data Santri -->
                    <a href="{{ route('santri.index') }}" wire:navigate
                       class="sidebar-link-center flex items-center gap-3 px-3.5 py-2.5 rounded-md text-sm font-medium transition-colors duration-150 {{ request()->routeIs('santri.*') ? 'bg-secondary text-primary-dark font-semibold shadow-xs' : 'text-surface-dim hover:bg-primary-container/60 hover:text-white' }}">
                        <x-heroicon-o-user-group class="w-5 h-5 " />
                        <span class="sidebar-text">Data Santri</span>
                        <span class="ml-auto text-xs px-2 py-0.5 rounded-full font-mono font-bold {{ request()->routeIs('santri.*') ? 'bg-primary-dark text-on-primary-container' : 'bg-primary-container text-surface-dim' }}">{{$totalSantri}}</span>
                    </a>

                    <!-- Data Guru -->
                    <a href="{{ route('guru.index') }}" wire:navigate
                       class="sidebar-link-center flex items-center gap-3 px-3.5 py-2.5 rounded-md text-sm font-medium transition-colors duration-150 {{ request()->routeIs('guru.*') ? 'bg-secondary text-primary-dark font-semibold shadow-xs' : 'text-surface-dim hover:bg-primary-container/60 hover:text-white' }}">
                        <x-heroicon-o-newspaper class="w-5 h-5 " />
                        <span class="sidebar-text">Data Guru</span>
                    </a>

                    <!-- Data Kelas -->
                    <a href="{{ route('kelas.index') }}" wire:navigate
                       class="sidebar-link-center flex items-center gap-3 px-3.5 py-2.5 rounded-md text-sm font-medium transition-colors duration-150 {{ request()->routeIs('kelas.*') ? 'bg-secondary text-primary-dark font-semibold shadow-xs' : 'text-surface-dim hover:bg-primary-container/60 hover:text-white' }}">
                        <x-heroicon-o-rectangle-stack class="w-5 h-5 " />
                        <span class="sidebar-text">Data Kelas</span>
                    </a>

                    <!-- Management Jadwal -->
                    <a href="{{ route('jadwal.index') }}" wire:navigate
                       class="sidebar-link-center flex items-center gap-3 px-3.5 py-2.5 rounded-md text-sm font-medium transition-colors duration-150 {{ request()->routeIs('jadwal.*') ? 'bg-secondary text-primary-dark font-semibold shadow-xs' : 'text-surface-dim hover:bg-primary-container/60 hover:text-white' }}">
                        <x-heroicon-o-calendar-days class="w-5 h-5 " />
                        <span class="sidebar-text">Management Jadwal</span>
                    </a>

                    <!-- Tahun Ajaran -->
                    <a href="{{ route('tahun-ajaran.index') }}" wire:navigate
                       class="sidebar-link-center flex items-center gap-3 px-3.5 py-2.5 rounded-md text-sm font-medium transition-colors duration-150 {{ request()->routeIs('tahun-ajaran.*') ? 'bg-secondary text-primary-dark font-semibold shadow-xs' : 'text-surface-dim hover:bg-primary-container/60 hover:text-white' }}">
                        <x-heroicon-o-academic-cap class="w-5 h-5 " />
                        <span class="sidebar-text">Tahun Ajaran</span>
                    </a>

                    <!-- Kenaikan Kelas -->
                    <a href="{{ route('kenaikan-kelas.index') }}" wire:navigate
                       class="sidebar-link-center flex items-center gap-3 px-3.5 py-2.5 rounded-md text-sm font-medium transition-colors duration-150 {{ request()->routeIs('kenaikan-kelas.*') ? 'bg-secondary text-primary-dark font-semibold shadow-xs' : 'text-surface-dim hover:bg-primary-container/60 hover:text-white' }}">
                        <x-heroicon-o-arrow-trending-up class="w-5 h-5 " />
                        <span class="sidebar-text">Kenaikan Kelas</span>
                    </a>
                </div>
            </div>
        @endif

        <!-- Group: KEDISIPLINAN & KESEHATAN -->
        <div>
            <div class="sidebar-text px-3 text-[10px] font-bold tracking-widest text-on-primary-container/90 uppercase mb-2">
                KEDISIPLINAN & KESEHATAN
            </div>
            <div class="space-y-1">
                @if (auth()->user()->isAdmin())
                    <!-- Pelanggaran Santri -->
                    <a href="{{ route('pelanggaran-santri.index') }}" wire:navigate
                       class="sidebar-link-center flex items-center gap-3 px-3.5 py-2.5 rounded-md text-sm font-medium transition-colors duration-150 {{ request()->routeIs('pelanggaran-santri.*') ? 'bg-secondary text-primary-dark font-semibold shadow-xs' : 'text-surface-dim hover:bg-primary-container/60 hover:text-white' }}">
                        <x-heroicon-o-exclamation-triangle class="w-5 h-5  text-amber-400" />
                        <span class="sidebar-text">Pelanggaran Santri</span>
                    </a>

                    <!-- Pelanggaran Guru -->
                    <a href="{{ route('pelanggaran-guru.index') }}" wire:navigate
                       class="sidebar-link-center flex items-center gap-3 px-3.5 py-2.5 rounded-md text-sm font-medium transition-colors duration-150 {{ request()->routeIs('pelanggaran-guru.*') ? 'bg-secondary text-primary-dark font-semibold shadow-xs' : 'text-surface-dim hover:bg-primary-container/60 hover:text-white' }}">
                        <x-heroicon-o-information-circle class="w-5 h-5  text-amber-400" />
                        <span class="sidebar-text">Pelanggaran Guru</span>
                    </a>

                    <!-- Prestasi Santri -->
                    <a href="{{ route('prestasi.index') }}" wire:navigate
                       class="sidebar-link-center flex items-center gap-3 px-3.5 py-2.5 rounded-md text-sm font-medium transition-colors duration-150 {{ request()->routeIs('prestasi.*') ? 'bg-secondary text-primary-dark font-semibold shadow-xs' : 'text-surface-dim hover:bg-primary-container/60 hover:text-white' }}">
                        <x-heroicon-o-sparkles class="w-5 h-5  text-on-primary-container" />
                        <span class="sidebar-text">Prestasi Santri</span>
                    </a>

                    <!-- Perkembangan Fisik Santri -->
                    <a href="{{ route('perkembangan-fisik.index') }}" wire:navigate
                       class="sidebar-link-center flex items-center gap-3 px-3.5 py-2.5 rounded-md text-sm font-medium transition-colors duration-150 {{ request()->routeIs('perkembangan-fisik.*') ? 'bg-secondary text-primary-dark font-semibold shadow-xs' : 'text-surface-dim hover:bg-primary-container/60 hover:text-white' }}">
                        <x-heroicon-o-heart class="w-5 h-5  text-emerald-400" />
                        <span class="sidebar-text">Perkembangan Fisik</span>
                    </a>
                @endif

                @if (auth()->user()->isAdmin() || auth()->user()->isGuru())
                    <!-- Presensi Santri -->
                    <a href="{{ route('presensi.index') }}" wire:navigate
                       class="sidebar-link-center flex items-center gap-3 px-3.5 py-2.5 rounded-md text-sm font-medium transition-colors duration-150 {{ request()->routeIs('presensi.*') ? 'bg-secondary text-primary-dark font-semibold shadow-xs' : 'text-surface-dim hover:bg-primary-container/60 hover:text-white' }}">
                        <x-heroicon-o-check-circle class="w-5 h-5  text-on-primary-container" />
                        <span class="sidebar-text">Presensi Santri</span>
                    </a>
                @endif

            </div>
        </div>

        <!-- Group: SYSTEM & AUDIT -->
        @if (auth()->user()->isAdmin())
            <div>
                <div class="sidebar-text px-3 text-[10px] font-bold tracking-widest text-on-primary-container/90 uppercase mb-2">
                    SYSTEM & AUDIT
                </div>
                <div class="space-y-1">
                    <!-- Admin (Kelola User) -->
                    {{-- <a href="{{ route('users.index') }}" 
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-md text-sm font-medium transition-colors duration-150 {{ request()->routeIs('users.*') ? 'bg-secondary text-primary-dark font-semibold shadow-xs' : 'text-surface-dim hover:bg-primary-container/60 hover:text-white' }}">
                        <x-heroicon-o-cog-6-tooth class="w-5 h-5 " />
                        <span>Admin</span>
                    </a> --}}

                    <!-- Log Audit Tracking -->
                    <a href="{{ route('audit-log.index') }}" wire:navigate
                       class="sidebar-link-center flex items-center gap-3 px-3.5 py-2.5 rounded-md text-sm font-medium transition-colors duration-150 {{ request()->routeIs('audit-log.*') ? 'bg-secondary text-primary-dark font-semibold shadow-xs' : 'text-surface-dim hover:bg-primary-container/60 hover:text-white' }}">
                        <x-heroicon-o-clipboard-document-list class="w-5 h-5 " />
                        <span class="sidebar-text">Log Audit Tracking Action</span>
                    </a>

                    <!-- Rekap Presensi -->
                    <a href="#" wire:navigate
                       class="sidebar-link-center flex items-center gap-3 px-3.5 py-2.5 rounded-md text-sm font-medium transition-colors duration-150 {{ request()->routeIs('presensi.rekap') ? 'bg-secondary text-primary-dark font-semibold shadow-xs' : 'text-surface-dim hover:bg-primary-container/60 hover:text-white' }}">
                        <x-heroicon-o-chart-bar class="w-5 h-5 " />
                        <span class="sidebar-text">Rekap Presensi</span>
                    </a>
                </div>
            </div>
        @endif

    </nav>

    <!-- Footer Profile Pengurus -->
    <div class="p-4 border-t border-secondary/20 bg-primary-container/90 flex items-center justify-between ">
        <div class="flex items-center gap-3 truncate">
            <x-avatar name="{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}"/>
            <div class="sidebar-text truncate">
                <p class="text-xs font-bold text-surface-bright truncate leading-tight">{{ Auth::user()->name }}</p>
                <p class="text-[11px] capitalize text-on-primary-container truncate leading-tight mt-0.5">
                    {{ Auth::user()->role}}
                </p>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" 
                    class="text-outline hover:text-on-primary-container p-1.5 rounded-md hover:bg-primary-dark transition cursor-pointer" 
                    title="Keluar Aplikasi">
                <x-heroicon-o-arrow-left-on-rectangle class="w-5 h-5" />
            </button>
        </form>
    </div>
</aside>






