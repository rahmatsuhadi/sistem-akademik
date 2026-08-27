<div>
    <!-- Header & Action Controls -->
    <div class="space-y-6">
        <div class="space-y-4">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 pb-4 border-b-2 border-primary">
                <div>
                    <h3 class="text-xl sm:text-2xl font-black text-primary tracking-tight">Audit Log</h3>
                    <p class="text-xs text-on-surface-variant/80 mt-1">Riwayat aktivitas dan perubahan data sistem</p>
                </div>
            </div>

            <!-- Filter Toolbar (Manuscript Card Style) -->
            <div class="bg-white border border-outline/70 border-l-4 border-l-primary rounded-r-xl rounded-l-sm p-4 sm:p-5 space-y-4">
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-primary/70">
                            <x-heroicon-o-magnifying-glass class="w-4 h-4" />
                        </div>
                        <input 
                            type="text" 
                            wire:model.live.debounce.300ms="search" 
                            placeholder="Cari log aktivitas..." 
                            class="w-full pl-10 pr-4 py-2.5 bg-surface-bright/50 border border-outline/80 rounded-lg text-sm font-medium text-primary placeholder:text-on-surface-variant/50 focus:bg-white focus:border-primary focus:ring-1 focus:ring-primary transition-all outline-none"
                        />
                    </div>

                    @if($search)
                        <button 
                            type="button" 
                            wire:click="$set('search', '')" 
                            class="inline-flex items-center justify-center gap-1.5 px-3 py-2.5 text-xs font-bold text-red-700 hover:text-red-800 cursor-pointer"
                        >
                            <x-heroicon-o-x-mark class="w-3.5 h-3.5" />
                            <span>Reset Filter</span>
                        </button>
                    @endif
                </div>
            </div>
        </div>

        <!-- Administrative Table Ledger (Manuscript Hairline Table) -->
        <div class="bg-white border border-outline rounded-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-primary text-on-primary uppercase tracking-wider text-xs border-b border-secondary/40">
                            <th class="py-3.5 px-4 font-bold">Waktu</th>
                            <th class="py-3.5 px-4 font-bold">User (Causer)</th>
                            <th class="py-3.5 px-4 font-bold">Aksi</th>
                            <th class="py-3.5 px-4 font-bold">Subjek</th>
                            <th class="py-3.5 px-4 font-bold">Perubahan (Properties)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline">
                        @forelse($logs as $index => $log)
                            <tr wire:key="audit-log-row-{{ $log->id }}" 
                                class="hover:bg-surface/90 transition {{ $index % 2 === 0 ? 'bg-white' : 'bg-surface-bright' }}">
                                
                                <!-- Waktu -->
                                <td class="py-3.5 px-4 text-xs font-mono font-semibold text-on-surface whitespace-nowrap">
                                    {{ $log->created_at->format('d M Y H:i:s') }}
                                </td>

                                <!-- User (Causer) -->
                                <td class="py-3.5 px-4">
                                    <div class="">
                                       
                                            <p class="font-bold text-primary text-sm leading-tight">
                                                {{ $log->causer ? $log->causer->name : 'Sistem' }}
                                            </p>
                                            @if($log->causer && isset($log->causer->email))
                                                <p class="text-on-surface-variant/70 font-mono text-[11px] leading-tight">
                                                    {{ $log->causer->email }}
                                                </p>
                                            @endif
                                    </div>
                                </td>

                                <!-- Aksi -->
                                <td class="py-3.5 px-4">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded text-xs font-bold bg-primary-container/20 border border-primary/30 text-primary">
                                        <x-heroicon-o-clipboard-document-list class="w-3.5 h-3.5 text-primary shrink-0" />
                                        <x-audit-description :log="$log" />
                                    </span>
                                </td>

                                <!-- Subjek -->
                                <td class="py-3.5 px-4 text-xs text-on-surface">
                                    @if($log->subject)
                                        <span class="font-bold text-primary">{{ class_basename($log->subject_type) }}</span>
                                        <span class="font-mono text-on-surface-variant/70">#{{ $log->subject_id }}</span>
                                    @else
                                        <span class="text-on-surface-variant/50">-</span>
                                    @endif
                                </td>

                                <!-- Perubahan (Properties) -->
                                <td class="py-3.5 px-4 max-w-xs text-xs">
                                    @if($log->properties && count($log->properties) > 0)
                                        <details class="group cursor-pointer">
                                            <summary class="inline-flex items-center gap-1 font-bold text-secondary-dark hover:text-primary transition text-xs select-none">
                                                <x-heroicon-o-code-bracket class="w-3.5 h-3.5" />
                                                <span>Lihat Detail</span>
                                            </summary>
                                            <div class="mt-2 rounded bg-surface border border-outline p-2.5 text-[11px] font-mono overflow-x-auto shadow-inner text-on-surface">
                                                <pre class="whitespace-pre-wrap break-all">{{ json_encode($log->properties, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                            </div>
                                        </details>
                                    @else
                                        <span class="text-on-surface-variant/50">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 text-center text-on-surface-variant/70">
                                    <div class="flex flex-col items-center gap-2">
                                        <x-heroicon-o-shield-exclamation class="w-8 h-8 text-stone-400" />
                                        <p class="font-bold text-sm text-on-surface">Tidak Ada Log Aktivitas</p>
                                        <p class="text-xs text-on-surface-variant/70">Belum ada riwayat aktivitas yang tercatat atau cocok dengan pencarian.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Bar -->
            @if($logs->hasPages())
                <div class="px-4 py-3 bg-surface border-t border-outline">
                    {{ $logs->onEachSide(1)->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
