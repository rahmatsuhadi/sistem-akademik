<x-app-layout>
    <section class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-on-primary tracking-tight">Dashboard Pengajar</h2>
            <p class="text-xs sm:text-sm text-on-primary-container/80 mt-0.5 flex items-center gap-1.5 font-medium">
                <x-heroicon-o-calendar class="w-4 h-4 text-on-primary-container/70" />
                <span>{{ now()->translatedFormat('l, d F Y') }}</span>
            </p>
        </div>

        <button class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-surface-container-lowest text-primary font-bold text-xs sm:text-sm rounded-lg shadow-md hover:bg-surface-container active:scale-[0.98] transition self-start sm:self-auto">
            <x-heroicon-o-pencil-square class="w-4 h-4 text-primary" />
            Input Presensi
        </button>
    </section>

    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-6 mb-8">
        <div class="bg-surface-container-lowest p-5 rounded-2xl border-l-4 border-l-primary shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all duration-300 relative overflow-hidden flex flex-col justify-between group">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-on-surface-variant tracking-wide">Kelas hari ini</span>
                <div class="w-10 h-10 rounded-lg bg-surface-container group-hover:bg-primary-fixed/40 transition-colors flex items-center justify-center text-primary">
                    <x-heroicon-o-book-open class="w-5 h-5" />
                </div>
            </div>
            <div class="mt-4 flex items-baseline gap-2">
                <span class="text-3xl font-extrabold text-on-surface" style="font-variant-numeric: tabular-nums">4</span>
                <span class="text-xs font-bold text-outline">Sesi</span>
            </div>
        </div>
        <div class="bg-surface-container-lowest p-5 rounded-2xl border border-outline-variant/10 shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all duration-300 relative overflow-hidden flex flex-col justify-between group">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-on-surface-variant tracking-wide">Total santri</span>
                <div class="w-10 h-10 rounded-lg bg-surface-container group-hover:bg-primary-fixed/40 transition-colors flex items-center justify-center text-primary">
                    <x-heroicon-o-users class="w-5 h-5" />
                </div>
            </div>
            <div class="mt-4 flex items-baseline gap-2">
                <span class="text-3xl font-extrabold text-on-surface" style="font-variant-numeric: tabular-nums">128</span>
                <span class="text-xs font-bold text-outline">Orang</span>
            </div>
        </div>

        <div class="bg-surface-container-lowest p-5 rounded-2xl border border-outline-variant/10 border-b-4 border-b-primary shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all duration-300 relative overflow-hidden flex flex-col justify-between group">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-on-surface-variant tracking-wide">Presensi selesai</span>
                <div class="w-10 h-10 rounded-lg bg-primary-fixed/40 group-hover:bg-primary-fixed transition-colors flex items-center justify-center text-primary">
                    <x-heroicon-o-check-circle class="w-5 h-5" />
                </div>
            </div>
            <div class="mt-4">
                <div class="text-3xl font-extrabold text-primary" style="font-variant-numeric: tabular-nums">75%</div>
            </div>
        </div>

        <div class="bg-red-50 p-5 rounded-2xl border border-error-container/50 shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all duration-300 relative overflow-hidden flex flex-col justify-between group">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-error tracking-wide">Laporan tertunda</span>
                <div class="w-10 h-10 rounded-lg bg-error-container/60 group-hover:bg-error-container transition-colors flex items-center justify-center text-error">
                    <x-heroicon-o-exclamation-triangle class="w-5 h-5" />
                </div>
            </div>
            <div class="mt-4 flex items-baseline gap-2">
                <span class="text-3xl font-extrabold text-error" style="font-variant-numeric: tabular-nums">2</span>
                <span class="text-xs font-bold text-error">Tugas</span>
            </div>
        </div>
    </section>

    <section class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant/10 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-0 mb-6">
                <div>
                    <h3 class="text-base sm:text-lg font-bold text-on-surface tracking-tight">Jadwal Mengajar Hari Ini</h3>
                    <p class="text-xs text-outline font-medium sm:hidden">Daftar kelas yang diampu hari ini.</p>
                </div>
                <button class="self-start sm:self-auto px-3.5 py-1.5 bg-surface-container hover:bg-surface-container-high text-on-surface text-xs font-bold rounded-lg active:scale-[0.98] transition border border-outline-variant/20">
                    Lihat Jadwal Lengkap
                </button>
            </div>

            <div class="block sm:hidden space-y-3">
                <div class="p-4 bg-surface-container-low/40 rounded-xl border border-outline-variant/15 flex flex-col gap-3">
                    <div class="flex items-center justify-between border-b border-outline-variant/10 pb-2.5">
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 bg-surface-container text-on-surface text-[11px] font-extrabold rounded-md">Jam 1 - 2</span>
                            <span class="text-xs font-semibold text-outline">07:00 - 08:30</span>
                        </div>
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 bg-primary-fixed/30 text-primary text-xs font-bold rounded-full">
                            <x-heroicon-o-check class="w-3 h-3" />
                            Selesai
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="text-sm font-bold text-on-surface">Aqidah Akhlak</h4>
                            <span class="text-xs text-outline font-medium">Kelas: X - IPA 1</span>
                        </div>
                    </div>
                </div>

                <div class="p-4 bg-surface-container-low/40 rounded-xl border border-outline-variant/15 flex flex-col gap-3">
                    <div class="flex items-center justify-between border-b border-outline-variant/10 pb-2.5">
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 bg-surface-container text-on-surface text-[11px] font-extrabold rounded-md">Jam 3 - 4</span>
                            <span class="text-xs font-semibold text-outline">08:30 - 10:00</span>
                        </div>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <div>
                            <h4 class="text-sm font-bold text-on-surface">Fiqih</h4>
                            <span class="text-xs text-outline font-medium">Kelas: X - IPS 2</span>
                        </div>
                        <button class="px-3.5 py-1.5 bg-primary text-on-primary hover:bg-primary-container text-xs font-bold rounded-lg active:scale-[0.98] transition shadow-2xs shrink-0">
                            Isi Presensi
                        </button>
                    </div>
                </div>

                <div class="p-4 bg-surface-container-low/40 rounded-xl border border-outline-variant/15 flex flex-col gap-3">
                    <div class="flex items-center justify-between border-b border-outline-variant/10 pb-2.5">
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 bg-surface-container text-on-surface text-[11px] font-extrabold rounded-md">Jam 5 - 6</span>
                            <span class="text-xs font-semibold text-outline">10:30 - 12:00</span>
                        </div>
                        <span class="text-xs font-semibold text-outline">Menunggu</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="text-sm font-bold text-on-surface">Sejarah Kebudayaan Islam</h4>
                            <span class="text-xs text-outline font-medium">Kelas: XI - Agama 1</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="hidden sm:block overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs sm:text-sm">
                    <thead>
                        <tr class="border-b border-outline-variant/20 text-[11px] font-semibold text-on-surface-variant tracking-wide">
                            <th class="py-3 px-3">Jam ke</th>
                            <th class="py-3 px-3">Waktu</th>
                            <th class="py-3 px-3">Mata pelajaran</th>
                            <th class="py-3 px-3">Kelas</th>
                            <th class="py-3 px-3 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant/10 text-on-surface font-medium">
                        <!-- Row 1 -->
                        <tr class="hover:bg-surface-container-low/50 transition">
                            <td class="py-4 px-3 font-bold">1 - 2</td>
                            <td class="py-4 px-3 text-outline">07:00 - 08:30</td>
                            <td class="py-4 px-3 font-semibold">Aqidah Akhlak</td>
                            <td class="py-4 px-3">X - IPA 1</td>
                            <td class="py-4 px-3 text-center">
                                <span class="inline-flex items-center gap-1 px-3 py-1 bg-primary-fixed/30 text-primary text-xs font-bold rounded-full">
                                    <x-heroicon-o-check class="w-3.5 h-3.5" />
                                    Selesai
                                </span>
                            </td>
                        </tr>

                        <tr class="hover:bg-surface-container-low/50 transition">
                            <td class="py-4 px-3 font-bold">3 - 4</td>
                            <td class="py-4 px-3 text-outline">08:30 - 10:00</td>
                            <td class="py-4 px-3 font-semibold">Fiqih</td>
                            <td class="py-4 px-3">X - IPS 2</td>
                            <td class="py-4 px-3 text-center">
                                <button class="px-4 py-1.5 bg-primary text-on-primary hover:bg-primary-container text-xs font-bold rounded-lg active:scale-[0.98] transition shadow-2xs">
                                    Isi Presensi
                                </button>
                            </td>
                        </tr>

                        <tr class="hover:bg-surface-container-low/50 transition">
                            <td class="py-4 px-3 font-bold">5 - 6</td>
                            <td class="py-4 px-3 text-outline">10:30 - 12:00</td>
                            <td class="py-4 px-3 font-semibold">Sejarah Kebudayaan Islam</td>
                            <td class="py-4 px-3">XI - Agama 1</td>
                            <td class="py-4 px-3 text-center">
                                <span class="text-xs font-semibold text-outline">Menunggu</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant/10 shadow-xs">
            <div class="flex items-center gap-2 mb-6 text-on-surface">
                <x-heroicon-o-bell class="w-5 h-5 text-secondary" />
                <h3 class="text-base font-bold tracking-tight">Notifikasi Penting</h3>
            </div>

            <div class="space-y-4">
                <div class="p-4 bg-surface-container-low/60 rounded-xl border border-outline-variant/10 flex items-start gap-3">
                    <div class="w-9 h-9 rounded-lg bg-secondary-fixed/50 flex items-center justify-center text-secondary shrink-0">
                        <x-heroicon-o-calendar class="w-4 h-4" />
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-on-surface">Rapat Evaluasi Bulanan</h4>
                        <p class="text-[11px] text-on-surface-variant leading-snug mt-1">
                            Diharapkan kehadiran seluruh asatidz di Ruang Rapat Utama bada Ashar.
                        </p>
                        <span class="text-[10px] font-semibold text-outline mt-2 block">2 Jam yang lalu</span>
                    </div>
                </div>

                <!-- Notification Item 2 -->
                <div class="p-4 bg-surface-container-low/60 rounded-xl border border-outline-variant/10 flex items-start gap-3">
                    <div class="w-9 h-9 rounded-lg bg-error-container/40 flex items-center justify-center text-error shrink-0">
                        <x-heroicon-o-exclamation-triangle class="w-4 h-4" />
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-on-surface">Santri Sakit (Kelas X-IPA 1)</h4>
                        <p class="text-[11px] text-on-surface-variant leading-snug mt-1">
                            Ananda Ahmad Fikri sedang dirawat di poskestren. Harap maklum.
                        </p>
                        <span class="text-[10px] font-semibold text-outline mt-2 block">5 Jam yang lalu</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
