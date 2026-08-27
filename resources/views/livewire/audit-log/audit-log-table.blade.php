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

            <!-- Filter Toolbar (Manuscript Card Style - High Contrast & Clean Accent) -->
            <div class="bg-white border border-outline/70 border-l-4 border-l-primary rounded-r-xl rounded-l-sm p-4 sm:p-5 space-y-4">
                
                <!-- Search Bar & Quick Reset -->
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-primary/70">
                            <x-heroicon-o-magnifying-glass class="w-4 h-4" />
                        </div>
                        <input 
                            type="text" 
                            wire:model.live.debounce.300ms="search" 
                            placeholder="Cari log aktivitas, causer, deskripsi..." 
                            class="w-full pl-10 pr-4 py-2.5 bg-surface-bright/50 border border-outline/80 rounded-lg text-sm font-medium text-primary placeholder:text-on-surface-variant/50 focus:bg-white focus:border-primary focus:ring-1 focus:ring-primary transition-all outline-none"
                        />
                    </div>

                    @if($search || $actionFilter)
                        <button 
                            type="button" 
                            wire:click="$set('search', ''); $set('actionFilter', '')" 
                            class="inline-flex items-center justify-center gap-1.5 px-3 py-2.5 text-xs font-bold text-red-700 hover:text-red-800 cursor-pointer shrink-0"
                        >
                            <x-heroicon-o-x-mark class="w-3.5 h-3.5" />
                            <span>Reset Filter</span>
                        </button>
                    @endif
                </div>

                <!-- Dropdown Filter Section -->
                <div class="pt-3 border-t border-outline/40 max-w-xs">
                    <div class="space-y-1">
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-primary">Tipe Aksi</label>
                        <x-select wire:model.live="actionFilter">
                            <option value="">Semua Aksi</option>
                            @foreach(\App\Enums\AuditAction::cases() as $action)
                                <option value="{{ $action->value }}">{{ $action->label() }}</option>
                            @endforeach
                        </x-select>
                    </div>
                </div>

            </div>
        </div>

        <!-- Administrative Table Ledger (Manuscript Hairline Table) -->
        <div class="bg-white border border-outline rounded-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-primary text-on-primary uppercase tracking-wider text-xs border-b border-secondary/40">
                            <th class="py-3.5 px-4 font-bold min-w-[240px]">Deskripsi</th>
                            <th class="py-3.5 px-4 font-bold">Aksi</th>
                            <th class="py-3.5 px-4 font-bold">Subjek</th>
                            <th class="py-3.5 px-4 font-bold">Causer</th>
                            <th class="py-3.5 px-4 font-bold">Waktu</th>
                            <th class="py-3.5 px-4 font-bold text-right">Detail</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline">
                        @forelse($logs as $index => $log)
                            @php
                                $badgeInfo = \App\Enums\AuditAction::getBadgeInfo($log->event);
                            @endphp
                            <tr wire:key="audit-log-row-{{ $log->id }}" 
                                class="hover:bg-surface/90 transition {{ $index % 2 === 0 ? 'bg-white' : 'bg-surface-bright' }}">
                                
                                <!-- Deskripsi -->
                                <td class="py-3.5 px-4 text-sm font-medium text-on-surface leading-relaxed">
                                    <x-audit-description :log="$log" />
                                </td>

                                <!-- Aksi (Badge) -->
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-bold  {{ $badgeInfo['class'] }}">
                                        @if($log->event === 'create')
                                            <x-heroicon-o-plus-circle class="w-3.5 h-3.5 shrink-0" />
                                        @elseif($log->event === 'update')
                                            <x-heroicon-o-pencil-square class="w-3.5 h-3.5 shrink-0" />
                                        @elseif($log->event === 'delete')
                                            <x-heroicon-o-trash class="w-3.5 h-3.5 shrink-0" />
                                        @elseif($log->event === 'bulk_create')
                                            <x-heroicon-o-document-duplicate class="w-3.5 h-3.5 shrink-0" />
                                        @elseif($log->event === 'bulk_update')
                                            <x-heroicon-o-queue-list class="w-3.5 h-3.5 shrink-0" />
                                        @else
                                            <x-heroicon-o-clipboard-document-list class="w-3.5 h-3.5 shrink-0" />
                                        @endif
                                        <span>{{ $badgeInfo['label'] }}</span>
                                    </span>
                                </td>

                                <!-- Subjek -->
                                <td class="py-3.5 px-4 text-sm text-on-surface whitespace-nowrap">
                                    @if($log->subject)
                                        <p class="font-bold text-primary text-sm">{{ class_basename($log->subject_type) }}</p>
                                        <p class="font-mono text-on-surface-variant/70 text-xs">#{{ $log->subject_id }}</p>
                                    @else
                                        <span class="text-on-surface-variant/50 text-xs">-</span>
                                    @endif
                                </td>

                                <!-- User (Causer) -->
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <div class="relative group inline-block">
                                        <p class="font-bold text-primary text-sm leading-tight cursor-pointer" title="{{ $log->causer && isset($log->causer->email) ? $log->causer->email : 'Sistem' }}">
                                            {{ $log->causer ? $log->causer->name : 'Sistem' }}
                                        </p>
                                        @if($log->causer && isset($log->causer->email))
                                            <div class="absolute left-0 bottom-full mb-1 hidden group-hover:flex items-center gap-1 px-2.5 py-1 text-xs font-mono z-30 pointer-events-none whitespace-nowrap border transition-all">
                                                <span>{{ $log->causer->email }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </td>

                                <!-- Waktu -->
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <p class="font-bold text-on-surface text-sm leading-tight">{{ $log->created_at->format('d M Y') }}</p>
                                    <p class="text-on-surface-variant/70 font-mono text-xs leading-tight mt-0.5">{{ $log->created_at->format('H:i:s') }}</p>
                                </td>

                                <!-- Perubahan (Properties) -->
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    @if($log->properties && count($log->properties) > 0)
                                        <details class="group cursor-pointer inline-block text-left">
                                            <summary class="inline-flex items-center gap-1.5 font-bold text-primary hover:text-secondary-dark transition text-xs select-none bg-surface-bright border border-outline px-2.5 py-1 rounded shadow-2xs">
                                                <x-heroicon-o-code-bracket class="w-3.5 h-3.5 text-primary" />
                                                <span>Rincian</span>
                                                <x-heroicon-o-chevron-down class="w-3 h-3 group-open:rotate-180 transition-transform text-on-surface-variant" />
                                            </summary>
                                            <div class="mt-2 rounded bg-surface border border-outline p-3 text-xs font-mono shadow-xl text-on-surface max-w-md space-y-2">
                                                @if(isset($log->properties['attributes']) || isset($log->properties['old']))
                                                    <div class="space-y-1.5">
                                                        @php
                                                            $attributes = $log->properties['attributes'] ?? [];
                                                            $old = $log->properties['old'] ?? [];
                                                            $keys = array_unique(array_merge(array_keys($attributes), array_keys($old)));
                                                        @endphp
                                                        @foreach($keys as $key)
                                                            <div class="border-b border-outline/40 pb-1 last:border-b-0">
                                                                <span class="font-bold text-primary">{{ $key }}:</span>
                                                                @if(array_key_exists($key, $old))
                                                                    <span class="text-rose-600 line-through mr-1">{{ is_array($old[$key]) ? json_encode($old[$key]) : (string) $old[$key] }}</span>
                                                                @endif
                                                                @if(array_key_exists($key, $attributes))
                                                                    <span class="text-emerald-700 font-semibold">{{ is_array($attributes[$key]) ? json_encode($attributes[$key]) : (string) $attributes[$key] }}</span>
                                                                @endif
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @else
                                                    <pre class="whitespace-pre-wrap break-all text-xs leading-relaxed text-on-surface-variant">{{ json_encode($log->properties, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                                @endif
                                            </div>
                                        </details>
                                    @else
                                        <span class="text-on-surface-variant/50 text-xs">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center text-on-surface-variant/70">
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
