<div x-show="mobileOpen" 
     x-transition:enter="transition-opacity ease-linear duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition-opacity ease-linear duration-300"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     @click="mobileOpen = false" 
     class="fixed inset-0 bg-neutral-900/50 backdrop-blur-xs z-40 lg:hidden" 
     x-cloak></div>

<aside :class="{
        'translate-x-0': mobileOpen,
        '-translate-x-full lg:translate-x-0': !mobileOpen,
        'lg:w-64': !collapsed,
        'lg:w-20': collapsed
       }"
       class="fixed inset-y-0 left-0 z-50 lg:z-30 lg:sticky top-0 bg-surface-container-lowest border-r border-outline-variant/15 flex flex-col h-screen shrink-0 py-6 transition-all duration-300 ease-in-out">
    
    <div class="flex flex-col flex-1 min-h-0">
        <div class="flex items-center mb-8 transition-all duration-300 shrink-0" :class="collapsed ? 'flex-col gap-3 px-2 justify-center' : 'justify-between px-3'">
            <div class="flex items-center gap-3">
                {{-- <x-application-logo class="w-10 h-10 shrink-0" /> --}}
                    <img src="{{ asset('logo.png') }}" width="50" height="50" alt="logo"/>
                <div x-show="!collapsed" 
                     {{-- x-transition:enter="transition ease-out duration-200" --}}
                     {{-- x-transition:enter-start="opacity-0 w-0" --}}
                     {{-- x-transition:enter-end="opacity-100 w-auto" --}}
                     class="flex flex-col justify-center leading-tight whitespace-nowrap overflow-hidden">
                    <h1 class="font-extrabold text-lg text-on-surface tracking-tight">
                        {{ config('app.name', 'SIAKAD') }}
                    </h1>
                    <span class="text-xs font-semibold text-outline">
                        {{ config('app.school_name', 'Darul Falah Cijati') }}
                    </span>
                </div>
            </div>

            <!-- Toggle Collapse Button (Desktop Only) -->
            <button @click="collapsed = !collapsed" 
                    class="hidden lg:flex items-center justify-center p-1.5 rounded-lg text-on-surface-variant hover:bg-surface-container transition"
                    :title="collapsed ? 'Expand Sidebar' : 'Collapse Sidebar'">
                <svg class="w-5 h-5 transition-transform duration-300" :class="{ 'rotate-180': collapsed }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
                </svg>
            </button>

            <button @click="mobileOpen = false" class="lg:hidden p-1.5 rounded-lg text-on-surface-variant hover:bg-surface-container">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Navigation Links -->
        <nav class="flex-1 overflow-y-auto space-y-1.5 px-3 min-h-0 scrollbar-none [&::-webkit-scrollbar]:hidden">
            <div class="relative group">
                <a href="{{ route('dashboard') }}" 
                   class="flex items-center gap-3 px-2 py-2 rounded-xl transition-all duration-200 {{ request()->routeIs('dashboard') ? 'text-primary font-extrabold' : 'text-on-surface-variant font-medium hover:text-on-surface' }}"
                   :class="collapsed ? 'justify-center' : ''">
                    <div class="w-10 h-10 rounded-xl {{ request()->routeIs('dashboard') ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface-variant' }} flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 00-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                    </div>
                    <span x-show="!collapsed" class="text-sm whitespace-nowrap transition-opacity duration-200">Dashboard</span>
                </a>
                <!-- Tooltip saat collapse -->
                <div x-show="collapsed" class="absolute left-full top-1/2 -translate-y-1/2 ml-3 px-3 py-1.5 bg-neutral-900 text-white text-xs font-semibold rounded-md whitespace-nowrap opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity z-50 shadow-lg">
                    Dashboard
                </div>
            </div>

            <!-- Data Santri -->
            @if (auth()->user()->isAdmin())
                <div class="relative group">
                    <a href="{{ route('santri.index') }}" wire:navigate
                       class="flex items-center gap-3 px-2 py-2 rounded-xl transition-all duration-200 {{ request()->routeIs('santri.*') ? 'text-primary font-extrabold' : 'text-on-surface-variant font-medium hover:text-on-surface' }}"
                       :class="collapsed ? 'justify-center' : ''">
                        <div class="w-10 h-10 rounded-xl {{ request()->routeIs('santri.*') ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface-variant' }} flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        </div>
                        <span x-show="!collapsed" class="text-sm whitespace-nowrap transition-opacity duration-200">Data Santri</span>
                    </a>
                    <div x-show="collapsed" class="absolute left-full top-1/2 -translate-y-1/2 ml-3 px-3 py-1.5 bg-neutral-900 text-white text-xs font-semibold rounded-md whitespace-nowrap opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity z-50 shadow-lg">
                        Data Santri
                    </div>
                </div>
            @endif

            <!-- Data Guru -->
            @if (auth()->user()->isAdmin())
                <div class="relative group">
                    <a href="{{ route('guru.index') }}" wire:navigate
                       class="flex items-center gap-3 px-2 py-2 rounded-xl transition-all duration-200 {{ request()->routeIs('guru.*') ? 'text-primary font-extrabold' : 'text-on-surface-variant font-medium hover:text-on-surface' }}"
                       :class="collapsed ? 'justify-center' : ''">
                        <div class="w-10 h-10 rounded-xl {{ request()->routeIs('guru.*') ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface-variant' }} flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <span x-show="!collapsed" class="text-sm whitespace-nowrap transition-opacity duration-200">Data Guru</span>
                    </a>
                    <div x-show="collapsed" class="absolute left-full top-1/2 -translate-y-1/2 ml-3 px-3 py-1.5 bg-neutral-900 text-white text-xs font-semibold rounded-md whitespace-nowrap opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity z-50 shadow-lg">
                        Data Guru
                    </div>
                </div>
            @endif

            @if (auth()->user()->isAdmin())
                <div class="relative group">
                    <a href="{{ route('jadwal.index') }}" wire:navigate
                       class="flex items-center gap-3 px-2 py-2 rounded-xl transition-all duration-200 {{ request()->routeIs('jadwal.*') ? 'text-primary font-extrabold' : 'text-on-surface-variant font-medium hover:text-on-surface' }}"
                       :class="collapsed ? 'justify-center' : ''">
                        <div class="w-10 h-10 rounded-xl {{ request()->routeIs('jadwal.*') ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface-variant' }} flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <span x-show="!collapsed" class="text-sm whitespace-nowrap transition-opacity duration-200">Jadwal Pelajaran</span>
                    </a>
                    <div x-show="collapsed" class="absolute left-full top-1/2 -translate-y-1/2 ml-3 px-3 py-1.5 bg-neutral-900 text-white text-xs font-semibold rounded-md whitespace-nowrap opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity z-50 shadow-lg">
                        Jadwal Pelajaran
                    </div>
                </div>
            @endif

            <!-- Presensi Santri -->
            <div class="relative group">
                <a href="{{ route('presensi.index') }}" wire:navigate
                   class="flex items-center gap-3 px-2 py-2 rounded-xl transition-all duration-200 {{ request()->routeIs('presensi.index') || request()->routeIs('presensi.input') ? 'text-primary font-extrabold' : 'text-on-surface-variant font-medium hover:text-on-surface' }}"
                   :class="collapsed ? 'justify-center' : ''">
                    <div class="w-10 h-10 rounded-xl {{ request()->routeIs('presensi.index') || request()->routeIs('presensi.input') ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface-variant' }} flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <span x-show="!collapsed" class="whitespace-nowrap transition-opacity duration-200">Presensi Santri</span>
                </a>
                <div x-show="collapsed" class="absolute left-full top-1/2 -translate-y-1/2 ml-3 px-3 py-1.5 bg-neutral-900 text-white text-xs font-semibold rounded-md whitespace-nowrap opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity z-50 shadow-lg">
                    Presensi Santri
                </div>
            </div>

            @if (auth()->user()->isAdmin())
                <!-- Kelola User (Khusus Admin) -->
                <div class="relative group">
                    <a href="{{ route('users.index') }}" 
                       class="flex items-center gap-3 px-2 py-2 rounded-xl transition-all duration-200 {{ request()->routeIs('users.*') ? 'text-primary font-extrabold' : 'text-on-surface-variant font-medium hover:text-on-surface' }}"
                       :class="collapsed ? 'justify-center' : ''">
                        <div class="w-10 h-10 rounded-xl {{ request()->routeIs('users.*') ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface-variant' }} flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <span x-show="!collapsed" class="text-sm whitespace-nowrap transition-opacity duration-200">Kelola User</span>
                    </a>
                    <div x-show="collapsed" class="absolute left-full top-1/2 -translate-y-1/2 ml-3 px-3 py-1.5 bg-neutral-900 text-white text-xs font-semibold rounded-md whitespace-nowrap opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity z-50 shadow-lg">
                        Kelola User
                    </div>
                </div>
            @endif

            <div class="pt-4 pb-1 px-2 text-xs font-bold text-on-surface overflow-hidden">
                <span x-show="!collapsed" class="whitespace-nowrap">Laporan &amp; audit</span>
                <hr x-show="collapsed" class="border-outline-variant/30 my-2"/>
            </div>

            <!-- Rekap & Laporan -->
            <div class="relative group">
                <a href="#" class="flex items-center gap-3 px-2 py-2 text-on-surface-variant font-medium text-sm hover:text-on-surface transition"
                   :class="collapsed ? 'justify-center' : ''">
                    <div class="w-10 h-10 flex items-center justify-center text-outline shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <span x-show="!collapsed" class="whitespace-nowrap transition-opacity duration-200">Rekap & Laporan</span>
                </a>
                <div x-show="collapsed" class="absolute left-full top-1/2 -translate-y-1/2 ml-3 px-3 py-1.5 bg-neutral-900 text-white text-xs font-semibold rounded-md whitespace-nowrap opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity z-50 shadow-lg">
                    Rekap & Laporan
                </div>
            </div>

            @if (auth()->user()->isAdmin())
                <!-- Rekap Presensi (Khusus Admin) -->
                <div class="relative group">
                    <a href="{{ route('presensi.rekap') }}" wire:navigate
                       class="flex items-center gap-3 px-2 py-2 rounded-xl transition-all duration-200 {{ request()->routeIs('presensi.rekap') ? 'text-primary font-extrabold' : 'text-on-surface-variant font-medium hover:text-on-surface' }}"
                       :class="collapsed ? 'justify-center' : ''">
                        <div class="w-10 h-10 rounded-xl {{ request()->routeIs('presensi.rekap') ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface-variant' }} flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <span x-show="!collapsed" class="whitespace-nowrap transition-opacity duration-200">Rekap Presensi</span>
                    </a>
                    <div x-show="collapsed" class="absolute left-full top-1/2 -translate-y-1/2 ml-3 px-3 py-1.5 bg-neutral-900 text-white text-xs font-semibold rounded-md whitespace-nowrap opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity z-50 shadow-lg">
                        Rekap Presensi
                    </div>
                </div>
            @endif

            @if (auth()->user()->isAdmin())
                <!-- Audit Trail (Khusus Admin) -->
                <div class="relative group">
                    <a href="#" class="flex items-center gap-3 px-2 py-2 text-on-surface-variant font-medium text-sm hover:text-on-surface transition"
                       :class="collapsed ? 'justify-center' : ''">
                        <div class="w-10 h-10 flex items-center justify-center text-outline shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <span x-show="!collapsed" class="whitespace-nowrap transition-opacity duration-200">Audit Trail</span>
                    </a>
                    <div x-show="collapsed" class="absolute left-full top-1/2 -translate-y-1/2 ml-3 px-3 py-1.5 bg-neutral-900 text-white text-xs font-semibold rounded-md whitespace-nowrap opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity z-50 shadow-lg">
                        Audit Trail
                    </div>
                </div>
            @endif
        </nav>
    </div>

    <div class="px-3 pt-4 border-t border-outline-variant/10 shrink-0">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <div class="relative group">
                <button type="submit" 
                        class="w-full flex items-center gap-3 px-3 py-3 rounded-xl bg-surface-container text-primary font-bold text-sm hover:bg-error-container/40 hover:text-error transition duration-200"
                        :class="collapsed ? 'justify-center' : ''">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span x-show="!collapsed" class="whitespace-nowrap transition-opacity duration-200">Log out</span>
                </button>
                <div x-show="collapsed" class="absolute left-full top-1/2 -translate-y-1/2 ml-3 px-3 py-1.5 bg-neutral-900 text-white text-xs font-semibold rounded-md whitespace-nowrap opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity z-50 shadow-lg">
                    Log out
                </div>
            </div>
        </form>
    </div>
</aside>



