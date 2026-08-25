@php
    $isCollapsed = request()->cookie('sidebar_collapsed') === 'true';
    $isSantriActive = request()->routeIs('santri.*') || request()->routeIs('prestasi.*') || request()->routeIs('pelanggaran-santri.*');
    $isGuruActive = request()->routeIs('guru.*') || request()->routeIs('pelanggaran-guru.*');
    $isLaporanActive = request()->routeIs('presensi.rekap');
@endphp

<div x-show="mobileOpen" 
     x-transition:enter="transition-opacity ease-linear duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition-opacity ease-linear duration-300"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     @click="mobileOpen = false" 
     class="fixed inset-0 bg-neutral-950/60 backdrop-blur-xs z-40 lg:hidden" 
     x-cloak></div>

<aside :class="{
        'translate-x-0': mobileOpen,
        '-translate-x-full lg:translate-x-0': !mobileOpen,
        'lg:w-72': !collapsed,
        'lg:w-20': collapsed
       }"
       class="fixed inset-y-0 left-0 z-50 lg:z-30 lg:sticky top-0 bg-surface-container-lowest border-r border-outline-variant/20 flex flex-col h-screen shrink-0 py-5 transition-all duration-300 ease-[cubic-bezier(0.2,0,0,1)] select-none w-72 max-w-[85vw] {{ $isCollapsed ? 'lg:w-20' : 'lg:w-72' }}">
    
    <!-- Header: Logo, Title & Collapse Toggle -->
    <div class="flex flex-col flex-1 min-h-0">
        <div class="flex items-center mb-6 transition-all duration-300 shrink-0 justify-between px-4 {{ $isCollapsed ? 'lg:flex-col lg:gap-3 lg:px-2 lg:justify-center' : 'lg:flex-row lg:justify-between lg:px-4' }}" 
             :class="{ 'lg:flex-col lg:gap-3 lg:px-2 lg:justify-center': collapsed, 'lg:flex-row lg:justify-between lg:px-4': !collapsed }">
            <div class="flex items-center gap-3 overflow-hidden min-w-0 flex-1 {{ $isCollapsed ? 'lg:flex-none lg:justify-center' : 'lg:flex-1' }}"
                 :class="{ 'lg:flex-none lg:justify-center': collapsed, 'lg:flex-1': !collapsed }">
                <img src="{{ asset('logo.jpg') }}" class="w-10 h-10 object-contain shrink-0" alt="Logo SIAKAD"/>
                <div :class="{ 'lg:hidden': collapsed }"
                     class="flex flex-col justify-center leading-tight min-w-0 overflow-hidden {{ $isCollapsed ? 'lg:hidden' : '' }}">
                    <h1 class="font-extrabold text-base text-on-surface tracking-tight truncate" title="{{ config('app.name', 'SIAKAD') }}">
                        {{ config('app.name', 'SIAKAD') }}
                    </h1>
                    <span class="text-xs font-medium text-outline truncate block max-w-[150px]" title="{{ config('app.school_name', 'Darul Falah Cijati') }}">
                        {{ config('app.school_name', 'Darul Falah Cijati') }}
                    </span>
                </div>
            </div>

            <!-- Desktop Toggle Button -->
            <button @click="collapsed = !collapsed" 
                    type="button"
                    class="hidden lg:flex items-center justify-center w-8 h-8 rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-colors duration-150 cursor-pointer shrink-0"
                    :title="collapsed ? 'Perluas Sidebar' : 'Ciutkan Sidebar'">
                <x-heroicon-o-chevron-left class="w-4 h-4 transition-transform duration-300 ease-in-out {{ $isCollapsed ? 'rotate-180' : '' }}" x-bind:class="{ 'rotate-180': collapsed }" />
            </button>

            <!-- Mobile Close Button -->
            <button @click="mobileOpen = false" 
                    type="button"
                    class="lg:hidden p-1.5 rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-colors shrink-0">
                <x-heroicon-o-x-mark class="w-5 h-5" />
            </button>
        </div>

        <!-- Navigation Links -->
        <nav :class="{ 'lg:overflow-visible': collapsed, 'overflow-y-auto': !collapsed }"
             class="flex-1 space-y-1.5 px-3.5 min-h-0 scrollbar-none [&::-webkit-scrollbar]:hidden {{ $isCollapsed ? 'lg:overflow-visible' : 'overflow-y-auto' }}">
            
            <!-- Dashboard -->
            <div class="relative group">
                <a href="{{ route('dashboard') }}" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-primary/10 text-primary font-bold shadow-xs' : 'text-on-surface-variant font-medium hover:bg-surface-container-low hover:text-on-surface' }} {{ $isCollapsed ? 'lg:justify-center lg:px-0' : '' }}"
                   :class="{ 'lg:justify-center lg:px-0': collapsed }">
                    <div class="w-9 h-9 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-primary text-on-primary shadow-xs' : 'bg-surface-container text-on-surface-variant group-hover:text-on-surface group-hover:bg-surface-container-high' }} flex items-center justify-center shrink-0 transition-colors duration-200">
                        <x-heroicon-o-home class="w-4 h-4" />
                    </div>
                    <span :class="{ 'lg:hidden': collapsed }" class="text-sm whitespace-nowrap transition-opacity duration-200 {{ $isCollapsed ? 'lg:hidden' : '' }}">Dashboard</span>
                </a>
                <!-- Tooltip saat Collapsed (Desktop Only) -->
                <div :class="{ 'lg:block': collapsed, 'hidden': !collapsed }" class="hidden {{ $isCollapsed ? 'lg:block' : '' }} absolute left-full top-1/2 -translate-y-1/2 ml-3.5 px-2.5 py-1.5 bg-neutral-900/90 backdrop-blur-xs text-white text-xs font-medium rounded-lg whitespace-nowrap opacity-0 group-hover:opacity-100 pointer-events-none transition-all duration-150 delay-75 z-50 shadow-xl border border-white/10">
                    Dashboard
                </div>
            </div>

            <!-- Submenu Accordion & Floating Menu: Santri (Khusus Admin) -->
            @if (auth()->user()->isAdmin())
                <div x-data="{ openSantri: {{ $isSantriActive ? 'true' : 'false' }} }" class="relative group">
                    <button type="button" 
                            @click="if (!collapsed) { openSantri = !openSantri; }"
                            class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl transition-all duration-200 cursor-pointer {{ $isSantriActive ? 'bg-primary/5 text-primary font-bold' : 'text-on-surface-variant font-medium hover:bg-surface-container-low hover:text-on-surface' }} {{ $isCollapsed ? 'lg:justify-center lg:px-0' : '' }}"
                            :class="{ 'lg:justify-center lg:px-0': collapsed }">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg {{ $isSantriActive ? 'bg-primary text-on-primary shadow-xs' : 'bg-surface-container text-on-surface-variant group-hover:text-on-surface group-hover:bg-surface-container-high' }} flex items-center justify-center shrink-0 transition-colors duration-200">
                                <x-heroicon-o-user-group class="w-4 h-4" />
                            </div>
                            <span :class="{ 'lg:hidden': collapsed }" class="text-sm whitespace-nowrap transition-opacity duration-200 {{ $isCollapsed ? 'lg:hidden' : '' }}">Santri</span>
                        </div>
                        <x-heroicon-o-chevron-right x-bind:class="{ 'rotate-90 text-primary': openSantri, 'lg:hidden': collapsed }" 
                             class="w-4 h-4 text-outline transition-transform duration-200 ease-out {{ $isSantriActive ? 'rotate-90 text-primary' : '' }} {{ $isCollapsed ? 'lg:hidden' : '' }}" />
                    </button>

                    <!-- Floating Submenu saat Collapsed (Desktop Only) -->
                    <div :class="{ 'lg:block': collapsed, 'hidden': !collapsed }" 
                         class="hidden {{ $isCollapsed ? 'lg:block' : '' }} absolute left-full top-0 ml-3.5 z-50 opacity-0 pointer-events-none group-hover:opacity-100 group-hover:pointer-events-auto transition-all duration-200 ease-out translate-x-1 group-hover:translate-x-0 before:absolute before:-left-4 before:top-0 before:bottom-0 before:w-4">
                        <div class="w-52 py-2 px-1.5 bg-surface-container-lowest/95 backdrop-blur-md rounded-2xl shadow-2xl border border-outline-variant/30 text-on-surface">
                            <div class="px-3 py-1.5 text-[11px] font-bold uppercase tracking-wider text-outline border-b border-outline-variant/20 mb-1 flex items-center gap-2">
                                <x-heroicon-o-user-group class="w-3.5 h-3.5 text-primary" />
                                <span>Menu Santri</span>
                            </div>
                            <div class="space-y-0.5">
                                <a href="{{ route('santri.index') }}" wire:navigate
                                   class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium transition-colors duration-150 {{ request()->routeIs('santri.*') ? 'bg-primary/10 text-primary font-bold' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('santri.*') ? 'bg-primary' : 'bg-outline/50' }}"></span>
                                    <span>Data Santri</span>
                                </a>
                                <a href="{{ route('prestasi.index') }}" wire:navigate
                                   class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium transition-colors duration-150 {{ request()->routeIs('prestasi.*') ? 'bg-primary/10 text-primary font-bold' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('prestasi.*') ? 'bg-primary' : 'bg-outline/50' }}"></span>
                                    <span>Prestasi</span>
                                </a>
                                <a href="{{ route('pelanggaran-santri.index') }}" wire:navigate
                                   class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium transition-colors duration-150 {{ request()->routeIs('pelanggaran-santri.*') ? 'bg-primary/10 text-primary font-bold' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('pelanggaran-santri.*') ? 'bg-primary' : 'bg-outline/50' }}"></span>
                                    <span>Pelanggaran</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Submenu Accordion Items (Hanya Tampil Saat Expanded) -->
                    <div :class="{ 'hidden': collapsed, 'grid-rows-[1fr] opacity-100 mt-1': !collapsed && openSantri, 'grid-rows-[0fr] opacity-0 mt-0 pointer-events-none': !collapsed && !openSantri }"
                         class="grid transition-all duration-200 ease-out overflow-hidden {{ $isCollapsed ? 'hidden' : ($isSantriActive ? 'grid-rows-[1fr] opacity-100 mt-1' : 'grid-rows-[0fr] opacity-0 mt-0 pointer-events-none') }}">
                        <div class="min-h-0 pl-6 pr-1 space-y-1 border-l-2 border-outline-variant/30 ml-5 my-0.5">
                            <!-- Data Santri -->
                            <a href="{{ route('santri.index') }}" wire:navigate
                               class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs transition-colors duration-150 {{ request()->routeIs('santri.*') ? 'text-primary font-bold bg-primary/10' : 'text-on-surface-variant font-medium hover:text-on-surface hover:bg-surface-container-low' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('santri.*') ? 'bg-primary' : 'bg-outline/50' }}"></span>
                                <span class="whitespace-nowrap">Data Santri</span>
                            </a>
                            <!-- Prestasi Santri -->
                            <a href="{{ route('prestasi.index') }}" wire:navigate
                               class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs transition-colors duration-150 {{ request()->routeIs('prestasi.*') ? 'text-primary font-bold bg-primary/10' : 'text-on-surface-variant font-medium hover:text-on-surface hover:bg-surface-container-low' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('prestasi.*') ? 'bg-primary' : 'bg-outline/50' }}"></span>
                                <span class="whitespace-nowrap">Prestasi</span>
                            </a>
                            <!-- Pelanggaran Santri -->
                            <a href="{{ route('pelanggaran-santri.index') }}" wire:navigate
                               class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs transition-colors duration-150 {{ request()->routeIs('pelanggaran-santri.*') ? 'text-primary font-bold bg-primary/10' : 'text-on-surface-variant font-medium hover:text-on-surface hover:bg-surface-container-low' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('pelanggaran-santri.*') ? 'bg-primary' : 'bg-outline/50' }}"></span>
                                <span class="whitespace-nowrap">Pelanggaran</span>
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Submenu Accordion & Floating Menu: Guru (Khusus Admin) -->
            @if (auth()->user()->isAdmin())
                <div x-data="{ openGuru: {{ $isGuruActive ? 'true' : 'false' }} }" class="relative group">
                    <button type="button" 
                            @click="if (!collapsed) { openGuru = !openGuru; }"
                            class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl transition-all duration-200 cursor-pointer {{ $isGuruActive ? 'bg-primary/5 text-primary font-bold' : 'text-on-surface-variant font-medium hover:bg-surface-container-low hover:text-on-surface' }} {{ $isCollapsed ? 'lg:justify-center lg:px-0' : '' }}"
                            :class="{ 'lg:justify-center lg:px-0': collapsed }">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg {{ $isGuruActive ? 'bg-primary text-on-primary shadow-xs' : 'bg-surface-container text-on-surface-variant group-hover:text-on-surface group-hover:bg-surface-container-high' }} flex items-center justify-center shrink-0 transition-colors duration-200">
                                <x-heroicon-o-academic-cap class="w-4 h-4" />
                            </div>
                            <span :class="{ 'lg:hidden': collapsed }" class="text-sm whitespace-nowrap transition-opacity duration-200 {{ $isCollapsed ? 'lg:hidden' : '' }}">Guru</span>
                        </div>
                        <x-heroicon-o-chevron-right x-bind:class="{ 'rotate-90 text-primary': openGuru, 'lg:hidden': collapsed }" 
                             class="w-4 h-4 text-outline transition-transform duration-200 ease-out {{ $isGuruActive ? 'rotate-90 text-primary' : '' }} {{ $isCollapsed ? 'lg:hidden' : '' }}" />
                    </button>

                    <!-- Floating Submenu saat Collapsed (Desktop Only) -->
                    <div :class="{ 'lg:block': collapsed, 'hidden': !collapsed }" 
                         class="hidden {{ $isCollapsed ? 'lg:block' : '' }} absolute left-full top-0 ml-3.5 z-50 opacity-0 pointer-events-none group-hover:opacity-100 group-hover:pointer-events-auto transition-all duration-200 ease-out translate-x-1 group-hover:translate-x-0 before:absolute before:-left-4 before:top-0 before:bottom-0 before:w-4">
                        <div class="w-52 py-2 px-1.5 bg-surface-container-lowest/95 backdrop-blur-md rounded-2xl shadow-2xl border border-outline-variant/30 text-on-surface">
                            <div class="px-3 py-1.5 text-[11px] font-bold uppercase tracking-wider text-outline border-b border-outline-variant/20 mb-1 flex items-center gap-2">
                                <x-heroicon-o-academic-cap class="w-3.5 h-3.5 text-primary" />
                                <span>Menu Guru</span>
                            </div>
                            <div class="space-y-0.5">
                                <a href="{{ route('guru.index') }}" wire:navigate
                                   class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium transition-colors duration-150 {{ request()->routeIs('guru.*') ? 'bg-primary/10 text-primary font-bold' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('guru.*') ? 'bg-primary' : 'bg-outline/50' }}"></span>
                                    <span>Data Guru</span>
                                </a>
                                <a href="{{ route('pelanggaran-guru.index') }}" wire:navigate
                                   class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium transition-colors duration-150 {{ request()->routeIs('pelanggaran-guru.*') ? 'bg-primary/10 text-primary font-bold' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('pelanggaran-guru.*') ? 'bg-primary' : 'bg-outline/50' }}"></span>
                                    <span>Pelanggaran</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Submenu Accordion Items (Hanya Tampil Saat Expanded) -->
                    <div :class="{ 'hidden': collapsed, 'grid-rows-[1fr] opacity-100 mt-1': !collapsed && openGuru, 'grid-rows-[0fr] opacity-0 mt-0 pointer-events-none': !collapsed && !openGuru }"
                         class="grid transition-all duration-200 ease-out overflow-hidden {{ $isCollapsed ? 'hidden' : ($isGuruActive ? 'grid-rows-[1fr] opacity-100 mt-1' : 'grid-rows-[0fr] opacity-0 mt-0 pointer-events-none') }}">
                        <div class="min-h-0 pl-6 pr-1 space-y-1 border-l-2 border-outline-variant/30 ml-5 my-0.5">
                            <!-- Data Guru -->
                            <a href="{{ route('guru.index') }}" wire:navigate
                               class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs transition-colors duration-150 {{ request()->routeIs('guru.*') ? 'text-primary font-bold bg-primary/10' : 'text-on-surface-variant font-medium hover:text-on-surface hover:bg-surface-container-low' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('guru.*') ? 'bg-primary' : 'bg-outline/50' }}"></span>
                                <span class="whitespace-nowrap">Data Guru</span>
                            </a>
                            <!-- Pelanggaran Guru -->
                            <a href="{{ route('pelanggaran-guru.index') }}" wire:navigate
                               class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs transition-colors duration-150 {{ request()->routeIs('pelanggaran-guru.*') ? 'text-primary font-bold bg-primary/10' : 'text-on-surface-variant font-medium hover:text-on-surface hover:bg-surface-container-low' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('pelanggaran-guru.*') ? 'bg-primary' : 'bg-outline/50' }}"></span>
                                <span class="whitespace-nowrap">Pelanggaran</span>
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Jadwal Pelajaran (Khusus Admin) -->
            @if (auth()->user()->isAdmin())
                <div class="relative group">
                    <a href="{{ route('jadwal.index') }}" wire:navigate
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('jadwal.*') ? 'bg-primary/10 text-primary font-bold shadow-xs' : 'text-on-surface-variant font-medium hover:bg-surface-container-low hover:text-on-surface' }} {{ $isCollapsed ? 'lg:justify-center lg:px-0' : '' }}"
                       :class="{ 'lg:justify-center lg:px-0': collapsed }">
                        <div class="w-9 h-9 rounded-lg {{ request()->routeIs('jadwal.*') ? 'bg-primary text-on-primary shadow-xs' : 'bg-surface-container text-on-surface-variant group-hover:text-on-surface group-hover:bg-surface-container-high' }} flex items-center justify-center shrink-0 transition-colors duration-200">
                            <x-heroicon-o-calendar-days class="w-4 h-4" />
                        </div>
                        <span :class="{ 'lg:hidden': collapsed }" class="text-sm whitespace-nowrap transition-opacity duration-200 {{ $isCollapsed ? 'lg:hidden' : '' }}">Jadwal Pelajaran</span>
                    </a>
                    <div :class="{ 'lg:block': collapsed, 'hidden': !collapsed }" class="hidden {{ $isCollapsed ? 'lg:block' : '' }} absolute left-full top-1/2 -translate-y-1/2 ml-3.5 px-2.5 py-1.5 bg-neutral-900/90 backdrop-blur-xs text-white text-xs font-medium rounded-lg whitespace-nowrap opacity-0 group-hover:opacity-100 pointer-events-none transition-all duration-150 delay-75 z-50 shadow-xl border border-white/10">
                        Jadwal Pelajaran
                    </div>
                </div>
            @endif

            <!-- Presensi Santri (Guru & Admin) -->
            @if (auth()->user()->isGuru())
                <div class="relative group">
                    <a href="{{ route('presensi.index') }}" wire:navigate
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('presensi.index') || request()->routeIs('presensi.input') ? 'bg-primary/10 text-primary font-bold shadow-xs' : 'text-on-surface-variant font-medium hover:bg-surface-container-low hover:text-on-surface' }} {{ $isCollapsed ? 'lg:justify-center lg:px-0' : '' }}"
                       :class="{ 'lg:justify-center lg:px-0': collapsed }">
                        <div class="w-9 h-9 rounded-lg {{ request()->routeIs('presensi.index') || request()->routeIs('presensi.input') ? 'bg-primary text-on-primary shadow-xs' : 'bg-surface-container text-on-surface-variant group-hover:text-on-surface group-hover:bg-surface-container-high' }} flex items-center justify-center shrink-0 transition-colors duration-200">
                            <x-heroicon-o-check-circle class="w-4 h-4" />
                        </div>
                        <span :class="{ 'lg:hidden': collapsed }" class="text-sm whitespace-nowrap transition-opacity duration-200 {{ $isCollapsed ? 'lg:hidden' : '' }}">Presensi Santri</span>
                    </a>
                    <div :class="{ 'lg:block': collapsed, 'hidden': !collapsed }" class="hidden {{ $isCollapsed ? 'lg:block' : '' }} absolute left-full top-1/2 -translate-y-1/2 ml-3.5 px-2.5 py-1.5 bg-neutral-900/90 backdrop-blur-xs text-white text-xs font-medium rounded-lg whitespace-nowrap opacity-0 group-hover:opacity-100 pointer-events-none transition-all duration-150 delay-75 z-50 shadow-xl border border-white/10">
                        Presensi Santri
                    </div>
                </div>
            @endif

            <!-- Kelola User (Khusus Admin) -->
            @if (auth()->user()->isAdmin())
                <div class="relative group">
                    <a href="{{ route('users.index') }}" 
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('users.*') ? 'bg-primary/10 text-primary font-bold shadow-xs' : 'text-on-surface-variant font-medium hover:bg-surface-container-low hover:text-on-surface' }} {{ $isCollapsed ? 'lg:justify-center lg:px-0' : '' }}"
                       :class="{ 'lg:justify-center lg:px-0': collapsed }">
                        <div class="w-9 h-9 rounded-lg {{ request()->routeIs('users.*') ? 'bg-primary text-on-primary shadow-xs' : 'bg-surface-container text-on-surface-variant group-hover:text-on-surface group-hover:bg-surface-container-high' }} flex items-center justify-center shrink-0 transition-colors duration-200">
                            <x-heroicon-o-cog-6-tooth class="w-4 h-4" />
                        </div>
                        <span :class="{ 'lg:hidden': collapsed }" class="text-sm whitespace-nowrap transition-opacity duration-200 {{ $isCollapsed ? 'lg:hidden' : '' }}">Kelola User</span>
                    </a>
                    <div :class="{ 'lg:block': collapsed, 'hidden': !collapsed }" class="hidden {{ $isCollapsed ? 'lg:block' : '' }} absolute left-full top-1/2 -translate-y-1/2 ml-3.5 px-2.5 py-1.5 bg-neutral-900/90 backdrop-blur-xs text-white text-xs font-medium rounded-lg whitespace-nowrap opacity-0 group-hover:opacity-100 pointer-events-none transition-all duration-150 delay-75 z-50 shadow-xl border border-white/10">
                        Kelola User
                    </div>
                </div>
            @endif

            <!-- Divider / Section Title -->
            <div class="pt-3 pb-1 px-3">
                <span :class="{ 'lg:hidden': collapsed }" class="{{ $isCollapsed ? 'lg:hidden' : '' }} text-[11px] font-bold uppercase tracking-wider text-outline/80 whitespace-nowrap">
                    Laporan &amp; Audit
                </span>
                <hr :class="{ 'lg:block': collapsed, 'hidden': !collapsed }" class="hidden {{ $isCollapsed ? 'lg:block' : '' }} border-outline-variant/30 my-2"/>
            </div>

            <!-- Submenu Accordion & Floating Menu: Laporan & Audit -->
            <div x-data="{ 
                     openSubmenu: {{ $isLaporanActive ? 'true' : 'false' }} 
                 }" 
                 class="relative group">
                
                <!-- Submenu Trigger Button -->
                <button type="button" 
                        @click="if (!collapsed) { openSubmenu = !openSubmenu; }"
                        class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl transition-all duration-200 cursor-pointer {{ $isLaporanActive ? 'bg-primary/5 text-primary font-bold' : 'text-on-surface-variant font-medium hover:bg-surface-container-low hover:text-on-surface' }} {{ $isCollapsed ? 'lg:justify-center lg:px-0' : '' }}"
                        :class="{ 'lg:justify-center lg:px-0': collapsed }">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg {{ $isLaporanActive ? 'bg-primary text-on-primary shadow-xs' : 'bg-surface-container text-on-surface-variant group-hover:text-on-surface group-hover:bg-surface-container-high' }} flex items-center justify-center shrink-0 transition-colors duration-200">
                            <x-heroicon-o-document-chart-bar class="w-4 h-4" />
                        </div>
                        <span :class="{ 'lg:hidden': collapsed }" class="text-sm whitespace-nowrap transition-opacity duration-200 {{ $isCollapsed ? 'lg:hidden' : '' }}">Laporan & Audit</span>
                    </div>

                    <!-- Animated Chevron Icon -->
                    <x-heroicon-o-chevron-right x-bind:class="{ 'rotate-90 text-primary': openSubmenu, 'lg:hidden': collapsed }" 
                         class="w-4 h-4 text-outline transition-transform duration-200 ease-out {{ $isLaporanActive ? 'rotate-90 text-primary' : '' }} {{ $isCollapsed ? 'lg:hidden' : '' }}" />
                </button>

                <!-- Floating Submenu saat Collapsed (Desktop Only) -->
                <div :class="{ 'lg:block': collapsed, 'hidden': !collapsed }" 
                     class="hidden {{ $isCollapsed ? 'lg:block' : '' }} absolute left-full top-0 ml-3.5 z-50 opacity-0 pointer-events-none group-hover:opacity-100 group-hover:pointer-events-auto transition-all duration-200 ease-out translate-x-1 group-hover:translate-x-0 before:absolute before:-left-4 before:top-0 before:bottom-0 before:w-4">
                    <div class="w-56 py-2 px-1.5 bg-surface-container-lowest/95 backdrop-blur-md rounded-2xl shadow-2xl border border-outline-variant/30 text-on-surface">
                        <div class="px-3 py-1.5 text-[11px] font-bold uppercase tracking-wider text-outline border-b border-outline-variant/20 mb-1 flex items-center gap-2">
                            <x-heroicon-o-document-chart-bar class="w-3.5 h-3.5 text-primary" />
                            <span>Laporan & Audit</span>
                        </div>
                        <div class="space-y-0.5">
                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('presensi.rekap') }}" wire:navigate
                                   class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium transition-colors duration-150 {{ request()->routeIs('presensi.rekap') ? 'bg-primary/10 text-primary font-bold' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('presensi.rekap') ? 'bg-primary' : 'bg-outline/50' }}"></span>
                                    <span>Rekap Presensi</span>
                                </a>
                            @endif
                            <a href="#" 
                               class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low transition-colors duration-150">
                                <span class="w-1.5 h-1.5 rounded-full bg-outline/50"></span>
                                <span>Rekap Nilai & Akademik</span>
                            </a>
                            @if (auth()->user()->isAdmin())
                                <a href="#" 
                                   class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low transition-colors duration-150">
                                    <span class="w-1.5 h-1.5 rounded-full bg-outline/50"></span>
                                    <span>Audit Trail</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Submenu Accordion Items (Hanya Tampil Saat Expanded) -->
                <div :class="{ 'hidden': collapsed, 'grid-rows-[1fr] opacity-100 mt-1': !collapsed && openSubmenu, 'grid-rows-[0fr] opacity-0 mt-0 pointer-events-none': !collapsed && !openSubmenu }"
                     class="grid transition-all duration-200 ease-out overflow-hidden {{ $isCollapsed ? 'hidden' : ($isLaporanActive ? 'grid-rows-[1fr] opacity-100 mt-1' : 'grid-rows-[0fr] opacity-0 mt-0 pointer-events-none') }}">
                    <div class="min-h-0 pl-6 pr-1 space-y-1 border-l-2 border-outline-variant/30 ml-5 my-0.5">
                        
                        @if (auth()->user()->isAdmin())
                            <!-- Rekap Presensi -->
                            <a href="{{ route('presensi.rekap') }}" wire:navigate
                                class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs transition-colors duration-150 {{ request()->routeIs('presensi.rekap') ? 'text-primary font-bold bg-primary/10' : 'text-on-surface-variant font-medium hover:text-on-surface hover:bg-surface-container-low' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('presensi.rekap') ? 'bg-primary' : 'bg-outline/50' }}"></span>
                                <span class="whitespace-nowrap">Rekap Presensi</span>
                            </a>
                        @endif

                        <!-- Rekap & Laporan Tambahan -->
                        <a href="#" 
                           class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs text-on-surface-variant font-medium hover:text-on-surface hover:bg-surface-container-low transition-colors duration-150">
                            <span class="w-1.5 h-1.5 rounded-full bg-outline/50"></span>
                            <span class="whitespace-nowrap">Rekap Nilai &amp; Akademik</span>
                        </a>

                        @if (auth()->user()->isAdmin())
                            <!-- Audit Trail -->
                            <a href="#" 
                               class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs text-on-surface-variant font-medium hover:text-on-surface hover:bg-surface-container-low transition-colors duration-150">
                                <span class="w-1.5 h-1.5 rounded-full bg-outline/50"></span>
                                <span class="whitespace-nowrap">Audit Trail</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>

        </nav>
    </div>

    <!-- Footer: Logout Button -->
    <div class="px-3.5 pt-3 border-t border-outline-variant/15 shrink-0">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <div class="relative group">
                <button type="submit" 
                        class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl bg-surface-container/60 text-on-surface-variant font-semibold text-sm hover:bg-error-container/50 hover:text-error transition-all duration-200 cursor-pointer {{ $isCollapsed ? 'lg:justify-center lg:px-0' : '' }}"
                        :class="{ 'lg:justify-center lg:px-0': collapsed }">
                    <x-heroicon-o-arrow-left-on-rectangle class="w-4 h-4 shrink-0 transition-transform duration-200 group-hover:-translate-x-0.5" />
                    <span :class="{ 'lg:hidden': collapsed }" class="whitespace-nowrap transition-opacity duration-200 {{ $isCollapsed ? 'lg:hidden' : '' }}">Keluar</span>
                </button>
                <!-- Tooltip saat Collapsed (Desktop Only) -->
                <div :class="{ 'lg:block': collapsed, 'hidden': !collapsed }" class="hidden {{ $isCollapsed ? 'lg:block' : '' }} absolute left-full top-1/2 -translate-y-1/2 ml-3.5 px-2.5 py-1.5 bg-neutral-900/90 backdrop-blur-xs text-white text-xs font-medium rounded-lg whitespace-nowrap opacity-0 group-hover:opacity-100 pointer-events-none transition-all duration-150 delay-75 z-50 shadow-xl border border-white/10">
                    Keluar
                </div>
            </div>
        </form>
    </div>
</aside>




