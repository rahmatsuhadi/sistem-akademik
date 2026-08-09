<!-- Sidebar Navigation -->
<aside class="w-64 bg-surface-container-lowest border-r border-outline-variant/15 flex flex-col justify-between h-screen sticky top-0 shrink-0 z-30 py-6 px-4">
    <div>
        <!-- Brand Header / Logo UNY (2-Line Stack Layout matching image) -->
        <div class="flex items-center gap-3 px-2 mb-10">
            <x-application-logo class="w-10 h-10 shrink-0" />
            <div class="flex flex-col justify-center leading-tight">
                <h1 class="font-extrabold text-lg text-on-surface tracking-tight">
                    {{ config('app.name', 'SIAKAD') }}
                </h1>
                <span class="text-xs font-semibold text-outline">
                    {{ config('app.school_name', 'Darul Falah Cijati') }}
                </span>
            </div>
        </div>


        <!-- Navigation Links (Aligned with PRD.md Modules) -->
        <nav class="space-y-2">
            <!-- Dashboard Item -->
            <a href="{{ route('dashboard') }}" 
               class="flex items-center gap-4 px-2 py-2 rounded-xl transition-all duration-200 {{ request()->routeIs('dashboard') ? 'text-primary font-extrabold' : 'text-on-surface-variant font-medium hover:text-on-surface' }}">
                <div class="w-10 h-10 rounded-xl {{ request()->routeIs('dashboard') ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface-variant' }} flex items-center justify-center shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 00-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                </div>
                <span class="text-sm">Dashboard</span>
            </a>

            <!-- Data Santri -->
            <a href="#" class="flex items-center gap-4 px-2 py-2 text-on-surface-variant font-medium text-sm hover:text-on-surface transition">
                <div class="w-10 h-10 flex items-center justify-center text-outline">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <span>Data Santri</span>
            </a>

            <!-- Data Guru -->
            <a href="#" class="flex items-center gap-4 px-2 py-2 text-on-surface-variant font-medium text-sm hover:text-on-surface transition">
                <div class="w-10 h-10 flex items-center justify-center text-outline">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <span>Data Guru</span>
            </a>

            <!-- Jadwal Pelajaran -->
            <a href="#" class="flex items-center gap-4 px-2 py-2 text-on-surface-variant font-medium text-sm hover:text-on-surface transition">
                <div class="w-10 h-10 flex items-center justify-center text-outline">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <span>Jadwal Pelajaran</span>
            </a>

            <!-- Presensi Santri -->
            <a href="#" class="flex items-center gap-4 px-2 py-2 text-on-surface-variant font-medium text-sm hover:text-on-surface transition">
                <div class="w-10 h-10 flex items-center justify-center text-outline">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span>Presensi Santri</span>
            </a>

            @if (auth()->user()->isAdmin())
                <!-- Kelola User (Khusus Admin) -->
                <a href="{{ route('users.index') }}" 
                   class="flex items-center gap-4 px-2 py-2 rounded-xl transition-all duration-200 {{ request()->routeIs('users.*') ? 'text-primary font-extrabold' : 'text-on-surface-variant font-medium hover:text-on-surface' }}">
                    <div class="w-10 h-10 rounded-xl {{ request()->routeIs('users.*') ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface-variant' }} flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <span class="text-sm">Kelola User</span>
                </a>
            @endif

            <!-- Section Label: LAPORAN & AUDIT -->
            <div class="pt-4 pb-1 px-2 text-xs font-extrabold text-on-surface tracking-wider">LAPORAN & AUDIT</div>

            <!-- Rekap & Laporan -->
            <a href="#" class="flex items-center gap-4 px-2 py-2 text-on-surface-variant font-medium text-sm hover:text-on-surface transition">
                <div class="w-10 h-10 flex items-center justify-center text-outline">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <span>Rekap & Laporan</span>
            </a>

            @if (auth()->user()->isAdmin())
                <!-- Audit Trail (Khusus Admin) -->
                <a href="#" class="flex items-center gap-4 px-2 py-2 text-on-surface-variant font-medium text-sm hover:text-on-surface transition">
                    <div class="w-10 h-10 flex items-center justify-center text-outline">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <span>Audit Trail</span>
                </a>
            @endif
        </nav>

    </div>

    <!-- Bottom Log Out Button Box (Pill Container Background like image) -->
    <div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center gap-4 px-4 py-3 rounded-2xl bg-surface-container text-primary font-bold text-sm hover:bg-error-container/40 hover:text-error transition duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                <span>Log out</span>
            </button>
        </form>
    </div>
</aside>



