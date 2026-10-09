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

<!-- Sidebar Container -->
<aside x-data="navigationMenu()"
       class="sidebar-root fixed inset-y-0 left-0 z-50 lg:sticky top-0 bg-primary-container text-white border-r border-white/10 flex flex-col h-screen transition-all duration-300 w-72 max-w-[85vw] backdrop-blur-md"
       :class="{ 'translate-x-0': mobileOpen, '-translate-x-full lg:translate-x-0': !mobileOpen }">
    
    <!-- Sidebar Header & Branding -->
    <div class="h-20 px-6 flex items-center justify-between border-b border-white/10 bg-primary-dark/40 shrink-0">
        <div class="flex items-center gap-3.5 min-w-0">
            <x-application-logo />
            <div class="flex flex-col min-w-0">
                <h1 class="sidebar-text font-bold text-sm tracking-wider text-white uppercase truncate">
                    {{ config('app.name', 'Sistem Akademik') }}
                </h1>
            </div>
        </div>

        <!-- Close Button (Mobile) -->
        <button @click="mobileOpen = false" 
                type="button"
                class="lg:hidden p-2 min-w-[44px] min-h-[44px] flex items-center justify-center text-white/70 hover:text-white transition-colors cursor-pointer"
                aria-label="Tutup Menu">
            <x-heroicon-o-x-mark class="w-6 h-6" />
        </button>
    </div>

    <!-- Status Periode Akademik Aktif -->
    <div class="px-5 py-3 bg-primary-dark/40 border-b border-white/10 flex items-center justify-between text-xs text-white/70 sidebar-status-card shrink-0">
        @if ($activeTahunAjaran)
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="flex flex-col min-w-0">
                    <span class="font-bold text-white truncate text-sm leading-tight">TA {{ $activeTahunAjaran->tahun }} - {{ ucfirst($activeTahunAjaran->semester) }}</span>
                    <span class="text-xs mt-1 text-white/60 truncate leading-tight">Periode Berjalan</span>
                </div>
            </div>
            
        @else
            <a href="{{ auth()->user()?->isAdmin() ? route('tahun-ajaran.index') : '#' }}" wire:navigate class="flex items-center justify-between w-full text-amber-400 hover:text-amber-300 transition-colors">
                <span class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-amber-400 shrink-0"></span>
                    <span class="font-medium text-xs">TA Belum Aktif</span>
                </span>
                @if (auth()->user()?->isAdmin())
                    <span class="text-[10px] underline underline-offset-2 font-medium">Atur</span>
                @endif
            </a>
        @endif
    </div>

    <!-- Bilah Pencarian Cepat Inline -->
    <div class="px-4 pt-3 pb-1 sidebar-search shrink-0">
        <div class="relative flex items-center">
            <x-heroicon-o-magnifying-glass class="w-4 h-4 text-white/40 absolute left-3 pointer-events-none" />
            <input type="text"
                   x-model="searchQuery"
                   placeholder="Cari menu..."
                   class="w-full pl-9 pr-8 py-2 bg-primary-dark/40 border border-white/10 rounded-lg text-xs text-white placeholder:text-white/40 focus:outline-none focus:ring-1 focus:ring-white/30 focus:border-white/30 transition min-h-[44px]" />
            <button type="button"
                    x-show="searchQuery.length > 0"
                    @click="clearSearch()"
                    class="absolute right-2.5 text-on-surface-variant hover:text-on-surface p-1 rounded cursor-pointer transition-colors"
                    aria-label="Bersihkan pencarian">
                <x-heroicon-o-x-mark class="w-4 h-4" />
            </button>
        </div>
    </div>

    <!-- Kontainer Navigasi Menu -->
    <nav class="flex-1 px-4 py-3 space-y-4 custom-scrollbar overflow-y-auto">

        <!-- Kelompok 1: IKHTISAR -->
        <div x-show="matches('Dashboard Utama')" class="space-y-1">
            <button type="button"
                    @click="toggleGroup('ikhtisar')"
                    class="w-full flex items-center justify-between px-3 py-1.5 min-h-[44px] text-[11px] font-bold tracking-wider text-white/60 uppercase hover:text-white transition-colors cursor-pointer group">
                <div class="flex items-center gap-2 min-w-0">
                    <x-heroicon-o-squares-2x2 class="w-4 h-4 shrink-0 text-white/40 group-hover:text-white" />
                    <span class="sidebar-text sidebar-group-title truncate">IKHTISAR</span>
                </div>
                <x-heroicon-o-chevron-down class="w-3.5 h-3.5 shrink-0 sidebar-group-arrow transition-transform duration-200"
                                           x-bind:class="{ 'rotate-180': isGroupExpanded('ikhtisar') }" />
            </button>
            <div x-show="isGroupExpanded('ikhtisar')" x-collapse class="space-y-1">
                <a href="{{ route('dashboard') }}" 
                   x-show="matches('Dashboard Utama')"
                   class="sidebar-link-center flex items-center gap-3 px-3.5 py-2.5 min-h-[44px] rounded-lg text-sm font-medium transition-all duration-150 {{ request()->routeIs('dashboard') ? 'bg-white/10 text-white  font-semibold' : 'text-white/70 hover:bg-white/5 hover:text-white ' }}">
                    <x-heroicon-o-home class="w-5 h-5 shrink-0 opacity-80" />
                    <span class="sidebar-text truncate">Dashboard Utama</span>
                </a>
            </div>
        </div>

        <!-- Kelompok 2: KBM & PRESENSI -->
        <div x-show="hasVisibleItemsInKbm()" class="space-y-1">
            <button type="button"
                    @click="toggleGroup('kbm')"
                    class="w-full flex items-center justify-between px-3 py-1.5 min-h-[44px] text-[11px] font-bold tracking-wider text-white/60 uppercase hover:text-white transition-colors cursor-pointer group">
                <div class="flex items-center gap-2 min-w-0">
                    <x-heroicon-o-calendar-days class="w-4 h-4 shrink-0 text-white/40 group-hover:text-white" />
                    <span class="sidebar-text sidebar-group-title truncate">KBM &amp; PRESENSI</span>
                </div>
                <x-heroicon-o-chevron-down class="w-3.5 h-3.5 shrink-0 sidebar-group-arrow transition-transform duration-200"
                                           x-bind:class="{ 'rotate-180': isGroupExpanded('kbm') }" />
            </button>
            <div x-show="isGroupExpanded('kbm')" x-collapse class="space-y-1">
                <!-- Presensi Santri -->
                <a href="{{ route('presensi.index') }}" wire:navigate
                   x-show="matches('Presensi Santri')"
                   class="sidebar-link-center flex items-center gap-3 px-3.5 py-2.5 min-h-[44px] rounded-lg text-sm font-medium transition-all duration-150 {{ request()->routeIs('presensi.*') ? 'bg-white/10 text-white  font-semibold' : 'text-white/70 hover:bg-white/5 hover:text-white ' }}">
                    <x-heroicon-o-check-circle class="w-5 h-5 shrink-0 opacity-80" />
                    <span class="sidebar-text truncate">Presensi Santri</span>
                </a>

                @if (auth()->user()?->isAdmin())
                    <!-- Rekap Presensi -->
                    <a href="{{ Route::has('presensi.rekap') ? route('presensi.rekap') : '#' }}" wire:navigate
                       x-show="matches('Rekap Presensi')"
                       class="sidebar-link-center flex items-center gap-3 px-3.5 py-2.5 min-h-[44px] rounded-lg text-sm font-medium transition-all duration-150 {{ request()->routeIs('presensi.rekap') ? 'bg-white/10 text-white  font-semibold' : 'text-white/70 hover:bg-white/5 hover:text-white ' }}">
                        <x-heroicon-o-chart-bar class="w-5 h-5 shrink-0 opacity-80" />
                        <span class="sidebar-text truncate">Rekap Presensi</span>
                    </a>
                @endif
            </div>
        </div>

        @if (auth()->user()?->isAdmin())
            <!-- Kelompok 3: AKADEMIK -->
            <div x-show="hasVisibleItemsInAkademik()" class="space-y-1">
                <button type="button"
                        @click="toggleGroup('akademik')"
                        class="w-full flex items-center justify-between px-3 py-1.5 min-h-[44px] text-[11px] font-bold tracking-wider text-white/60 uppercase hover:text-white transition-colors cursor-pointer group">
                    <div class="flex items-center gap-2 min-w-0">
                        <x-heroicon-o-academic-cap class="w-4 h-4 shrink-0 text-white/40 group-hover:text-white" />
                        <span class="sidebar-text sidebar-group-title truncate">AKADEMIK</span>
                    </div>
                    <x-heroicon-o-chevron-down class="w-3.5 h-3.5 shrink-0 sidebar-group-arrow transition-transform duration-200"
                                               x-bind:class="{ 'rotate-180': isGroupExpanded('akademik') }" />
                </button>
                <div x-show="isGroupExpanded('akademik')" x-collapse class="space-y-1">
                    <!-- Tahun Pelajaran -->
                    <a href="{{ route('tahun-ajaran.index') }}" wire:navigate
                       x-show="matches('Tahun Pelajaran')"
                       class="sidebar-link-center flex items-center gap-3 px-3.5 py-2.5 min-h-[44px] rounded-lg text-sm font-medium transition-all duration-150 {{ request()->routeIs('tahun-ajaran.*') ? 'bg-white/10 text-white  font-semibold' : 'text-white/70 hover:bg-white/5 hover:text-white ' }}">
                        <x-heroicon-o-academic-cap class="w-5 h-5 shrink-0 opacity-80" />
                        <span class="sidebar-text truncate">Tahun Pelajaran</span>
                    </a>

                    <!-- Data Kelas -->
                    <a href="{{ route('kelas.index') }}" wire:navigate
                       x-show="matches('Data Kelas')"
                       class="sidebar-link-center flex items-center gap-3 px-3.5 py-2.5 min-h-[44px] rounded-lg text-sm font-medium transition-all duration-150 {{ request()->routeIs('kelas.*') ? 'bg-white/10 text-white  font-semibold' : 'text-white/70 hover:bg-white/5 hover:text-white ' }}">
                        <x-heroicon-o-rectangle-stack class="w-5 h-5 shrink-0 opacity-80" />
                        <span class="sidebar-text truncate">Data Kelas</span>
                    </a>

                    <!-- Jadwal Pelajaran -->
                    <a href="{{ route('jadwal.index') }}" wire:navigate
                       x-show="matches('Jadwal Pelajaran')"
                       class="sidebar-link-center flex items-center gap-3 px-3.5 py-2.5 min-h-[44px] rounded-lg text-sm font-medium transition-all duration-150 {{ request()->routeIs('jadwal.*') ? 'bg-white/10 text-white  font-semibold' : 'text-white/70 hover:bg-white/5 hover:text-white ' }}">
                        <x-heroicon-o-clock class="w-5 h-5 shrink-0 opacity-80" />
                        <span class="sidebar-text truncate">Jadwal Pelajaran</span>
                    </a>

                    <!-- Kenaikan Kelas -->
                    <a href="{{ route('kenaikan-kelas.index') }}" wire:navigate
                       x-show="matches('Kenaikan Kelas')"
                       class="sidebar-link-center flex items-center gap-3 px-3.5 py-2.5 min-h-[44px] rounded-lg text-sm font-medium transition-all duration-150 {{ request()->routeIs('kenaikan-kelas.*') ? 'bg-white/10 text-white  font-semibold' : 'text-white/70 hover:bg-white/5 hover:text-white ' }}">
                        <x-heroicon-o-arrow-trending-up class="w-5 h-5 shrink-0 opacity-80" />
                        <span class="sidebar-text truncate">Kenaikan Kelas</span>
                    </a>
                </div>
            </div>

            <!-- Kelompok 4: KESISWAAN & SDM -->
            <div x-show="hasVisibleItemsInKesiswaan()" class="space-y-1">
                <button type="button"
                        @click="toggleGroup('kesiswaan')"
                        class="w-full flex items-center justify-between px-3 py-1.5 min-h-[44px] text-[11px] font-bold tracking-wider text-white/60 uppercase hover:text-white transition-colors cursor-pointer group">
                    <div class="flex items-center gap-2 min-w-0">
                        <x-heroicon-o-user-group class="w-4 h-4 shrink-0 text-white/40 group-hover:text-white" />
                        <span class="sidebar-text sidebar-group-title truncate">KESISWAAN &amp; SDM</span>
                    </div>
                    <x-heroicon-o-chevron-down class="w-3.5 h-3.5 shrink-0 sidebar-group-arrow transition-transform duration-200"
                                               x-bind:class="{ 'rotate-180': isGroupExpanded('kesiswaan') }" />
                </button>
                <div x-show="isGroupExpanded('kesiswaan')" x-collapse class="space-y-1">
                    <!-- Data Santri -->
                    <a href="{{ route('santri.index') }}" wire:navigate
                       x-show="matches('Data Santri')"
                       class="sidebar-link-center flex items-center gap-3 px-3.5 py-2.5 min-h-[44px] rounded-lg text-sm font-medium transition-all duration-150 {{ request()->routeIs('santri.*') ? 'bg-white/10 text-white  font-semibold' : 'text-white/70 hover:bg-white/5 hover:text-white ' }}">
                        <x-heroicon-o-user-group class="w-5 h-5 shrink-0 opacity-80" />
                        <span class="sidebar-text truncate">Data Santri</span>
                        <span class="sidebar-badge ml-auto text-xs px-2 py-0.5 rounded-full font-mono font-bold border {{ request()->routeIs('santri.*') ? 'bg-white text-on-surface-variant ' : 'bg-secondary/20 text-on-surface-variant' }}">
                            {{ $totalSantri }}
                        </span>
                    </a>

                    <!-- Data Guru -->
                    <a href="{{ route('guru.index') }}" wire:navigate
                       x-show="matches('Data Guru')"
                       class="sidebar-link-center flex items-center gap-3 px-3.5 py-2.5 min-h-[44px] rounded-lg text-sm font-medium transition-all duration-150 {{ request()->routeIs('guru.*') ? 'bg-white/10 text-white  font-semibold' : 'text-white/70 hover:bg-white/5 hover:text-white ' }}">
                        <x-heroicon-o-newspaper class="w-5 h-5 shrink-0 opacity-80" />
                        <span class="sidebar-text truncate">Data Guru</span>
                    </a>

                    <!-- Perkembangan Fisik -->
                    <a href="{{ route('perkembangan-fisik.index') }}" wire:navigate
                       x-show="matches('Perkembangan Fisik')"
                       class="sidebar-link-center flex items-center gap-3 px-3.5 py-2.5 min-h-[44px] rounded-lg text-sm font-medium transition-all duration-150 {{ request()->routeIs('perkembangan-fisik.*') ? 'bg-white/10 text-white  font-semibold' : 'text-white/70 hover:bg-white/5 hover:text-white ' }}">
                        <x-heroicon-o-heart class="w-5 h-5 shrink-0 opacity-80" />
                        <span class="sidebar-text truncate">Perkembangan Fisik</span>
                    </a>
                </div>
            </div>

            <!-- Kelompok 5: KEDISIPLINAN & PRESTASI -->
            <div x-show="hasVisibleItemsInKedisiplinan()" class="space-y-1">
                <button type="button"
                        @click="toggleGroup('kedisiplinan')"
                        class="w-full flex items-center justify-between px-3 py-1.5 min-h-[44px] text-[11px] font-bold tracking-wider text-white/60 uppercase hover:text-white transition-colors cursor-pointer group">
                    <div class="flex items-center gap-2 min-w-0">
                        <x-heroicon-o-shield-check class="w-4 h-4 shrink-0 text-white/40 group-hover:text-white" />
                        <span class="sidebar-text sidebar-group-title truncate">KEDISIPLINAN &amp; PRESTASI</span>
                    </div>
                    <x-heroicon-o-chevron-down class="w-3.5 h-3.5 shrink-0 sidebar-group-arrow transition-transform duration-200"
                                               x-bind:class="{ 'rotate-180': isGroupExpanded('kedisiplinan') }" />
                </button>
                <div x-show="isGroupExpanded('kedisiplinan')" x-collapse class="space-y-1">
                    <!-- Prestasi Santri -->
                    <a href="{{ route('prestasi.index') }}" wire:navigate
                       x-show="matches('Prestasi Santri')"
                       class="sidebar-link-center flex items-center gap-3 px-3.5 py-2.5 min-h-[44px] rounded-lg text-sm font-medium transition-all duration-150 {{ request()->routeIs('prestasi.*') ? 'bg-white/10 text-white  font-semibold' : 'text-white/70 hover:bg-white/5 hover:text-white ' }}">
                        <x-heroicon-o-sparkles class="w-5 h-5 shrink-0 opacity-80" />
                        <span class="sidebar-text truncate">Prestasi Santri</span>
                    </a>

                    <!-- Pelanggaran Santri -->
                    <a href="{{ route('pelanggaran-santri.index') }}" wire:navigate
                       x-show="matches('Pelanggaran Santri')"
                       class="sidebar-link-center flex items-center gap-3 px-3.5 py-2.5 min-h-[44px] rounded-lg text-sm font-medium transition-all duration-150 {{ request()->routeIs('pelanggaran-santri.*') ? 'bg-white/10 text-white  font-semibold' : 'text-white/70 hover:bg-white/5 hover:text-white ' }}">
                        <x-heroicon-o-exclamation-triangle class="w-5 h-5 shrink-0 opacity-80" />
                        <span class="sidebar-text truncate">Pelanggaran Santri</span>
                    </a>

                    <!-- Pelanggaran Guru -->
                    <a href="{{ route('pelanggaran-guru.index') }}" wire:navigate
                       x-show="matches('Pelanggaran Guru')"
                       class="sidebar-link-center flex items-center gap-3 px-3.5 py-2.5 min-h-[44px] rounded-lg text-sm font-medium transition-all duration-150 {{ request()->routeIs('pelanggaran-guru.*') ? 'bg-white/10 text-white  font-semibold' : 'text-white/70 hover:bg-white/5 hover:text-white ' }}">
                        <x-heroicon-o-information-circle class="w-5 h-5 shrink-0 opacity-80" />
                        <span class="sidebar-text truncate">Pelanggaran Guru</span>
                    </a>
                </div>
            </div>

            <!-- Kelompok 6: TATA KELOLA & AUDIT -->
            <div x-show="hasVisibleItemsInTatakelola()" class="space-y-1">
                <button type="button"
                        @click="toggleGroup('tatakelola')"
                        class="w-full flex items-center justify-between px-3 py-1.5 min-h-[44px] text-[11px] font-bold tracking-wider text-white/60 uppercase hover:text-white transition-colors cursor-pointer group">
                    <div class="flex items-center gap-2 min-w-0">
                        <x-heroicon-o-clipboard-document-check class="w-4 h-4 shrink-0 text-white/40 group-hover:text-white" />
                        <span class="sidebar-text sidebar-group-title truncate">TATA KELOLA &amp; AUDIT</span>
                    </div>
                    <x-heroicon-o-chevron-down class="w-3.5 h-3.5 shrink-0 sidebar-group-arrow transition-transform duration-200"
                                               x-bind:class="{ 'rotate-180': isGroupExpanded('tatakelola') }" />
                </button>
                <div x-show="isGroupExpanded('tatakelola')" x-collapse class="space-y-1">
                    <!-- Log Audit Tracking -->
                    <a href="{{ route('audit-log.index') }}" wire:navigate
                       x-show="matches('Log Audit Tracking')"
                       class="sidebar-link-center flex items-center gap-3 px-3.5 py-2.5 min-h-[44px] rounded-lg text-sm font-medium transition-all duration-150 {{ request()->routeIs('audit-log.*') ? 'bg-white/10 text-white  font-semibold' : 'text-white/70 hover:bg-white/5 hover:text-white ' }}">
                        <x-heroicon-o-clipboard-document-list class="w-5 h-5 shrink-0 opacity-80" />
                        <span class="sidebar-text truncate">Log Audit Tracking</span>
                    </a>
                </div>
            </div>
        @endif

        <!-- Pesan Hasil Kosong Saat Pencarian -->
        <div x-show="searchQuery.trim() !== '' && !hasVisibleItems()" x-cloak class="px-4 py-8 text-center">
            <x-heroicon-o-magnifying-glass class="w-8 h-8 mx-auto text-white/20 mb-2" />
            <p class="text-xs text-white/60 font-medium">Menu tidak ditemukan</p>
            <button @click="clearSearch()" type="button" class="mt-2 text-[11px] text-primary/70 hover:underline cursor-pointer">
                Reset Pencarian
            </button>
        </div>

    </nav>

    <!-- Footer Profil Pengurus & Logout -->
    <div class="p-3.5 border-t border-white/10 bg-primary-dark/40 flex items-center justify-between gap-3 min-h-[56px] shrink-0">
        <div class="flex items-center gap-3 min-w-0">
            <x-avatar name="{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}"/>
            <div class="sidebar-text min-w-0">
                <p class="text-xs font-bold text-white truncate leading-tight">{{ Auth::user()->name }}</p>
                <p class="text-[11px] capitalize text-on-surface-variant/80 truncate leading-tight mt-0.5">
                    {{ Auth::user()->role }}
                </p>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}" class="shrink-0">
            @csrf
            <button type="submit" 
                    class="min-w-[44px] min-h-[44px] flex items-center justify-center text-white/70 hover:text-white rounded-lg hover:bg-white/10 transition cursor-pointer" 
                    title="Keluar Aplikasi"
                    aria-label="Keluar Aplikasi">
                <x-heroicon-o-arrow-left-on-rectangle class="w-5 h-5" />
            </button>
        </form>
    </div>
</aside>

<script>
    if (typeof window.navigationMenu !== 'function') {
        window.navigationMenu = function() {
            return {
                searchQuery: '',
                isAdmin: {{ auth()->user()?->isAdmin() ? 'true' : 'false' }},
                activeGroup: '{{ request()->routeIs('dashboard*') ? 'ikhtisar' : (request()->routeIs('presensi*') ? 'kbm' : (request()->routeIs('tahun-ajaran*', 'kelas*', 'jadwal*', 'kenaikan-kelas*') ? 'akademik' : (request()->routeIs('santri*', 'guru*', 'perkembangan-fisik*') ? 'kesiswaan' : (request()->routeIs('prestasi*', 'pelanggaran-santri*', 'pelanggaran-guru*') ? 'kedisiplinan' : (request()->routeIs('audit-log*') ? 'tatakelola' : ''))))) }}',
                expandedGroups: {
                    ikhtisar: true,
                    kbm: true,
                    akademik: true,
                    kesiswaan: true,
                    kedisiplinan: true,
                    tatakelola: true
                },
                init() {
                    try {
                        const stored = JSON.parse(localStorage.getItem('siakad_nav_groups'));
                        if (stored && typeof stored === 'object') {
                            this.expandedGroups = Object.assign(this.expandedGroups, stored);
                        }
                    } catch (e) {}

                    if (this.activeGroup && this.expandedGroups[this.activeGroup] !== undefined) {
                        this.expandedGroups[this.activeGroup] = true;
                    }
                },
                toggleGroup(key) {
                    this.expandedGroups[key] = !this.expandedGroups[key];
                    try {
                        localStorage.setItem('siakad_nav_groups', JSON.stringify(this.expandedGroups));
                    } catch (e) {}
                },
                isGroupExpanded(key) {
                    if (this.searchQuery && this.searchQuery.trim() !== '') {
                        return true;
                    }
                    return !!this.expandedGroups[key];
                },
                matches(label) {
                    if (!this.searchQuery || this.searchQuery.trim() === '') {
                        return true;
                    }
                    return label.toLowerCase().includes(this.searchQuery.trim().toLowerCase());
                },
                hasVisibleItemsInKbm() {
                    return this.matches('Presensi Santri') || (this.isAdmin && this.matches('Rekap Presensi'));
                },
                @if (auth()->user()?->isAdmin())
                hasVisibleItemsInAkademik() {
                    return this.matches('Tahun Pelajaran') || this.matches('Data Kelas') || this.matches('Jadwal Pelajaran') || this.matches('Kenaikan Kelas');
                },
                hasVisibleItemsInKesiswaan() {
                    return this.matches('Data Santri') || this.matches('Data Guru') || this.matches('Perkembangan Fisik');
                },
                hasVisibleItemsInKedisiplinan() {
                    return this.matches('Prestasi Santri') || this.matches('Pelanggaran Santri') || this.matches('Pelanggaran Guru');
                },
                hasVisibleItemsInTatakelola() {
                    return this.matches('Log Audit Tracking');
                },
                @endif
                hasVisibleItems() {
                    if (!this.searchQuery || this.searchQuery.trim() === '') {
                        return true;
                    }
                    if (this.matches('Dashboard Utama') || this.hasVisibleItemsInKbm()) {
                        return true;
                    }
                    @if (auth()->user()?->isAdmin())
                        return this.hasVisibleItemsInAkademik() ||
                            this.hasVisibleItemsInKesiswaan() ||
                            this.hasVisibleItemsInKedisiplinan() ||
                            this.hasVisibleItemsInTatakelola();
                    @else
                        return false;
                    @endif
                },
                clearSearch() {
                    this.searchQuery = '';
                }
            };
        };
    }
</script>
