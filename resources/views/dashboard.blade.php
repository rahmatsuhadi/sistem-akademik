<x-app-layout>
    <div class="space-y-6">
        <!-- Top Stats Row (3 Cards Overlapping Header Banner) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Stat 1: IPK -->
            <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant/20 shadow-sm flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-2 text-xs font-bold text-on-surface">
                        <span class="w-2.5 h-2.5 rounded bg-primary"></span>
                        Indeks Prestasi Kumulatif
                    </div>
                    <div class="flex items-baseline gap-3 mt-3">
                        <span class="text-3xl font-extrabold text-on-surface tracking-tight">3.9</span>
                        <span class="text-xs font-semibold text-outline">Bagus! Ada Peningkatan!</span>
                    </div>
                </div>
            </div>

            <!-- Stat 2: SKS -->
            <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant/20 shadow-sm flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-2 text-xs font-bold text-on-surface">
                        <span class="w-2.5 h-2.5 rounded bg-primary"></span>
                        SKS yang ditempuh
                    </div>
                    <div class="flex items-baseline gap-3 mt-3">
                        <span class="text-3xl font-extrabold text-on-surface tracking-tight">121</span>
                        <span class="text-xs font-semibold text-outline">Kamu butuh 146 SKS untuk lulus</span>
                    </div>
                </div>
            </div>

            <!-- Stat 3: Skor TOEFL -->
            <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant/20 shadow-sm flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-2 text-xs font-bold text-on-surface">
                        <span class="w-2.5 h-2.5 rounded bg-primary"></span>
                        Skor ProTOEFL
                    </div>
                    <div class="flex items-baseline gap-3 mt-3">
                        <span class="text-3xl font-extrabold text-on-surface tracking-tight">666</span>
                        <span class="text-xs font-semibold text-outline">Bagus! Kamu telah Lulus!</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Area Grid (2/3 Left, 1/3 Right) -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column (2 Cols) -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Row: ICT Mahasiswa & Grafik IPK -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- ICT Mahasiswa Status Card (1 Col) -->
                    <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant/20 shadow-sm flex flex-col justify-between">
                        <div class="flex items-center gap-2 text-xs font-bold text-on-surface">
                            <span class="w-2.5 h-2.5 rounded bg-primary"></span>
                            ICT Mahasiswa
                        </div>
                        <div class="my-8 flex flex-col items-center justify-center">
                            <div class="w-20 h-20 rounded-full border-4 border-primary text-primary flex items-center justify-center mb-4">
                                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <span class="font-bold text-sm text-on-surface">Bagus!</span>
                            <span class="text-xs text-outline font-medium mt-1">Kamu telah Lulus!</span>
                        </div>
                    </div>

                    <!-- Grafik IPK Card (2 Cols) -->
                    <div class="md:col-span-2 bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant/20 shadow-sm flex flex-col justify-between">
                        <div class="flex items-center gap-2 text-xs font-bold text-on-surface mb-4">
                            <span class="w-2.5 h-2.5 rounded bg-primary"></span>
                            Grafik IPK
                        </div>

                        <!-- Bar Chart Representation -->
                        <div class="relative pt-6 pb-2 border-b border-dashed border-outline-variant/40">
                            <!-- Y-Axis labels (Simulated lines) -->
                            <div class="absolute inset-0 flex flex-col justify-between text-[10px] text-outline font-medium pointer-events-none">
                                <div class="border-b border-dashed border-outline-variant/20 w-full flex justify-between"><span>4.00</span></div>
                                <div class="border-b border-dashed border-outline-variant/20 w-full flex justify-between"><span>3.00</span></div>
                                <div class="border-b border-dashed border-outline-variant/20 w-full flex justify-between"><span>2.00</span></div>
                                <div class="border-b border-dashed border-outline-variant/20 w-full flex justify-between"><span>1.00</span></div>
                                <div class="w-full flex justify-between"><span>0.00</span></div>
                            </div>

                            <!-- Bars -->
                            <div class="flex items-end justify-around h-32 pl-6 pr-2 relative z-10">
                                <div class="w-7 bg-secondary-fixed rounded-t h-[90%]"></div>
                                <div class="w-7 bg-secondary-fixed rounded-t h-[65%]"></div>
                                <div class="w-7 bg-secondary-fixed rounded-t h-[75%]"></div>
                                <div class="w-7 bg-secondary-fixed rounded-t h-[60%]"></div>
                                <div class="w-7 bg-secondary-fixed rounded-t h-[60%]"></div>
                                <div class="w-7 bg-secondary-container rounded-t h-[72%] relative">
                                    <!-- Tooltip Badge on current semester -->
                                    <span class="absolute -top-7 left-1/2 -translate-x-1/2 bg-surface-container-lowest border border-outline-variant/40 shadow text-on-surface text-[10px] font-bold py-0.5 px-2 rounded-md whitespace-nowrap">
                                        IPK 3.9
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-around text-[10px] text-outline font-semibold pl-6 mt-2">
                            <span>Smt. 1</span>
                            <span>Smt. 2</span>
                            <span>Smt. 3</span>
                            <span>Smt. 4</span>
                            <span>Smt. 5</span>
                            <span>Smt. 6</span>
                        </div>
                    </div>
                </div>

                <!-- Schedule Card (Jadwal Kuliah Hari Ini) -->
                <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant/20 shadow-sm">
                    <div class="mb-5">
                        <h3 class="font-bold text-on-surface text-sm flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded bg-primary"></span>
                            Jadwal kuliah hari ini
                        </h3>
                        <p class="text-xs text-outline mt-1 font-medium">Hari ini adalah {{ date('l, d F Y') }}</p>
                    </div>

                    <div class="space-y-4">
                        <!-- Item 1: DKV -->
                        <div class="flex items-center gap-4">
                            <div class="text-xs font-semibold text-outline w-12 text-right space-y-4">
                                <div>07:30</div>
                                <div>09:30</div>
                            </div>
                            <div class="flex-1 bg-secondary-fixed/40 p-4 rounded-xl flex justify-between items-center border border-secondary-fixed/50">
                                <div>
                                    <h4 class="font-bold text-on-surface text-sm">Desain Komunikasi Visual</h4>
                                    <div class="text-xs text-on-surface-variant mt-1 space-y-0.5 font-medium">
                                        <p>👤 Purno Tri Aji, M.Eng</p>
                                        <p>📍 Ruang kuliah (RE4), [F.16.1.01.18]</p>
                                    </div>
                                </div>
                                <span class="text-xs font-bold text-on-surface">1 SKS</span>
                            </div>
                        </div>

                        <!-- Item 2: Praktek DKV -->
                        <div class="flex items-center gap-4">
                            <div class="text-xs font-semibold text-outline w-12 text-right space-y-4">
                                <div>11:30</div>
                                <div>12:00</div>
                            </div>
                            <div class="flex-1 bg-surface-container-high p-4 rounded-xl flex justify-between items-center border border-outline-variant/30">
                                <div>
                                    <h4 class="font-bold text-on-surface text-sm">Praktek Desain Komunikasi Visual</h4>
                                    <div class="text-xs text-on-surface-variant mt-1 space-y-0.5 font-medium">
                                        <p>👤 Purno Tri Aji, M.Eng</p>
                                        <p>📍 Ruang kuliah (RE4), [F.16.1.01.18]</p>
                                    </div>
                                </div>
                                <span class="text-xs font-bold text-on-surface">2 SKS</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column (1 Col) -->
            <div class="space-y-6">
                <!-- User Profile Card -->
                <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant/20 shadow-sm">
                    <div class="flex items-center gap-2 text-xs font-bold text-on-surface mb-6">
                        <span class="w-2.5 h-2.5 rounded bg-primary"></span>
                        Informasi Pengguna
                    </div>

                    <div class="flex flex-col items-center text-center">
                        <div class="w-24 h-24 rounded-full bg-primary text-on-primary text-3xl font-extrabold flex items-center justify-center shadow-lg border-4 border-surface-container-lowest mb-4">
                            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                        </div>

                        <h3 class="font-bold text-base text-on-surface">{{ Auth::user()->name }}</h3>
                        <p class="text-xs text-outline font-semibold mt-0.5">Pendidikan Kimia S1</p>
                    </div>

                    <div class="mt-8 space-y-4">
                        <div class="flex items-start gap-3">
                            <div class="p-2 rounded-lg bg-surface-container text-primary">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="text-[11px] font-bold text-on-surface">Email UNY</div>
                                <div class="text-xs text-outline font-medium">{strtolower(str_replace(' ', '', Auth::user()->name))}@student.uny.ac.id</div>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="p-2 rounded-lg bg-surface-container text-primary">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="text-[11px] font-bold text-on-surface">Username SIAKAD</div>
                                <div class="text-xs text-outline font-medium">99303244019</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Masa Studi Card -->
                <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant/20 shadow-sm">
                    <div class="flex items-center gap-2 text-xs font-bold text-on-surface mb-4">
                        <span class="w-2.5 h-2.5 rounded bg-primary"></span>
                        Masa studi
                    </div>

                    <div class="flex flex-col items-center my-6">
                        <!-- Progress Donut Circle -->
                        <div class="relative w-32 h-32 flex items-center justify-center">
                            <svg class="w-full h-full transform -rotate-90" viewBox="0 0 36 36">
                                <path class="text-surface-container" stroke-width="3.5" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                                <path class="text-primary" stroke-dasharray="50, 100" stroke-width="3.5" stroke-linecap="round" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                            </svg>
                            <span class="absolute text-2xl font-extrabold text-on-surface">50%</span>
                        </div>
                        <p class="text-xs font-bold text-on-surface mt-4">6 Semester telah ditempuh</p>
                    </div>

                    <div class="flex justify-center items-center gap-4 text-[10px] font-semibold text-outline pt-2 border-t border-outline-variant/20">
                        <div class="flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded bg-surface-container"></span>
                            <span>Sisa masa studi</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded bg-primary"></span>
                            <span>Studi yang ditempuh</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>


