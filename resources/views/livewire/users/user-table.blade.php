<div x-data="{ openDelete: false, selectedId: null, selectedName: '' }">
    {{-- Header --}}
    <div class="bg-surface-container-lowest rounded-md border border-outline-variant/10 shadow-xs px-5 sm:px-6 py-5 sm:py-6 mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-sm bg-primary-fixed/25 text-primary flex items-center justify-center shrink-0">
                <x-heroicon-o-users class="w-6 h-6" />
            </div>
            <div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-on-surface tracking-tight mt-1.5">Kelola User</h2>
                <p class="text-sm text-on-surface-variant font-medium mt-0.5">Kelola akun dan hak akses pengguna sistem secara terpusat.</p>
            </div>
        </div>
        <a href="{{ route('users.create') }}" wire:navigate>
            <x-button>
                <x-heroicon-o-plus class="w-4 h-4" />
                Tambah User
            </x-button>
        </a>
    </div>

    {{-- Flash Notifications --}}
    @if (session()->has('success'))
        <div class="mb-5 flex items-center gap-3 p-4 bg-primary-fixed/20 border border-primary-fixed-dim/50 rounded-md">
            <div class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center text-primary shrink-0">
                <x-heroicon-o-check class="w-6 h-6" />
            </div>
            <p class="text-sm font-semibold text-on-primary-fixed-variant">{{ session('success') }}</p>
        </div>
    @endif
    @if (session()->has('error'))
        <div class="mb-5 flex items-center gap-3 p-4 bg-error-container/40 border border-error-container rounded-md">
            <div class="w-8 h-8 rounded-full bg-error-container flex items-center justify-center text-error shrink-0">
                <x-heroicon-o-x-circle class="w-6 h-6" />
            </div>
            <p class="text-sm font-semibold text-on-error-container">{{ session('error') }}</p>
        </div>
    @endif

    {{-- Stats Cards Grid --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-6">
        <div class="bg-surface-container-lowest p-4 rounded-md border border-outline-variant/10 shadow-xs flex items-center gap-3">
            <div class="w-10 h-10 rounded-md bg-surface-container flex items-center justify-center text-primary shrink-0">
                <x-heroicon-o-users class="w-5 h-5" />
            </div>
            <div>
                <div class="text-2xl font-extrabold text-on-surface leading-none tabular-nums">{{ $totalUsers }}</div>
                <div class="text-xs font-semibold text-on-surface-variant mt-1">Total user</div>
            </div>
        </div>
        <div class="bg-surface-container-lowest p-4 rounded-md border border-outline-variant/10 shadow-xs flex items-center gap-3">
            <div class="w-10 h-10 rounded-md bg-primary-fixed/40 flex items-center justify-center text-primary shrink-0">
                <x-heroicon-o-shield-check class="w-5 h-5" />
            </div>
            <div>
                <div class="text-2xl font-extrabold text-primary leading-none tabular-nums">{{ $totalAdmin }}</div>
                <div class="text-xs font-semibold text-on-surface-variant mt-1">Administrator</div>
            </div>
        </div>
        <div class="bg-surface-container-lowest p-4 rounded-md border border-outline-variant/10 shadow-xs flex items-center gap-3">
            <div class="w-10 h-10 rounded-md bg-secondary-fixed/40 flex items-center justify-center text-secondary shrink-0">
                <x-heroicon-o-academic-cap class="w-5 h-5" />
            </div>
            <div>
                <div class="text-2xl font-extrabold text-on-surface leading-none tabular-nums">{{ $totalGuru }}</div>
                <div class="text-xs font-semibold text-on-surface-variant mt-1">Guru / Pengajar</div>
            </div>
        </div>
        <div class="bg-surface-container-lowest p-4 rounded-md border border-outline-variant/10 shadow-xs flex items-center gap-3">
            <div class="w-10 h-10 rounded-md bg-tertiary-fixed/40 flex items-center justify-center text-tertiary shrink-0">
                <x-heroicon-o-check-circle class="w-5 h-5" />
            </div>
            <div>
                <div class="text-2xl font-extrabold text-tertiary leading-none tabular-nums">100%</div>
                <div class="text-xs font-semibold text-on-surface-variant mt-1">Akun aktif</div>
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="bg-surface-container-lowest rounded-sm border border-outline-variant/10 shadow-xs p-4 sm:p-5 mb-5">
        <div class="flex flex-col sm:flex-row sm:items-center gap-3">
            <div class="relative flex-1 min-w-55">
                <div class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-outline">
                    <x-heroicon-o-magnifying-glass class="w-4 h-4" />
                </div>
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama atau email user..."
                    class="w-full pl-10 pr-4 py-2.5 rounded-lg text-sm font-medium border border-outline-variant/60 bg-surface-container-lowest focus:border-primary focus:ring-2 focus:ring-primary-container/30 outline-none transition-all">
            </div>

            <div class="w-full sm:w-48">
                <x-select wire:model.live="role">
                    <option value="">Semua Role</option>
                    @foreach ($roleOptions as $r)
                        <option value="{{ $r }}">{{ ucfirst($r) }}</option>
                    @endforeach
                </x-select>
            </div>

            @if ($search || $role)
                <button wire:click="resetFilters"
                    class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 rounded-lg text-sm font-semibold text-on-surface-variant bg-surface-container hover:bg-surface-container-high transition">
                    <x-heroicon-o-x-mark class="w-4 h-4" />
                    Reset
                </button>
            @endif
        </div>
    </div>

    {{-- Table --}}
    <div class="bg-surface-container-lowest rounded-sm border border-outline-variant/10 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-outline-variant/20">
                <thead class="bg-surface-container/60">
                    <tr>
                        <th class="px-5 py-3.5 text-left text-xs font-extrabold text-on-surface-variant">User</th>
                        <th class="px-5 py-3.5 text-left text-xs font-extrabold text-on-surface-variant">Email</th>
                        <th class="px-5 py-3.5 text-left text-xs font-extrabold text-on-surface-variant">Role</th>
                        <th class="px-5 py-3.5 text-left text-xs font-extrabold text-on-surface-variant hidden md:table-cell">Terdaftar</th>
                        <th class="px-5 py-3.5 text-right text-xs font-extrabold text-on-surface-variant">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/15 bg-surface-container-lowest">
                    @forelse ($users as $user)
                        <tr wire:key="user-row-{{ $user->id }}" class="hover:bg-surface-container-low/60 transition-colors group">
                            <td class="px-5 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <x-avatar :name="$user->name" />
                                    <div>
                                        <div class="text-sm font-extrabold text-on-surface">
                                            {{ $user->name }}
                                            @if ($user->id === auth()->id())
                                                <span class="ml-1.5 px-1.5 py-0.5 text-[10px] font-bold rounded-sm bg-primary-fixed text-primary">Anda</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap text-sm font-medium text-on-surface-variant">
                                {{ $user->email }}
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-sm text-xs font-bold {{ $user->role === 'admin' ? 'bg-primary-fixed/40 text-on-primary-fixed-variant' : 'bg-surface-container text-on-surface-variant' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap text-xs font-medium text-outline hidden md:table-cell">
                                {{ $user->created_at->translatedFormat('d M Y') }}
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap text-right">
                                <div class="flex items-center justify-end gap-1 opacity-70 group-hover:opacity-100 transition-opacity">
                                    <a href="{{ route('users.edit', $user->id) }}" wire:navigate>
                                        <x-button variant="ghost" title="Edit" aria-label="Edit {{ $user->name }}">
                                            <x-heroicon-o-pencil-square class="w-4 h-4" />
                                        </x-button>
                                    </a>

                                    @if ($user->id !== auth()->id())
                                        <x-button variant="ghost" 
                                            x-on:click="openDelete = true; selectedId = {{ $user->id }}; selectedName = '{{ addslashes($user->name) }}'"
                                            title="Hapus" aria-label="Hapus {{ $user->name }}">
                                            <x-heroicon-o-trash class="w-4 h-4" />
                                        </x-button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-16 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="w-14 h-14 rounded-lg bg-surface-container flex items-center justify-center text-outline">
                                        <x-heroicon-o-users class="w-6 h-6" />
                                    </div>
                                    <div>
                                        <p class="text-base font-extrabold text-on-surface">Data user tidak ditemukan</p>
                                        <p class="text-sm font-medium text-outline mt-1">Tambahkan user baru atau sesuaikan filter pencarian.</p>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-5 py-4 border-t border-outline-variant/15">
            {{ $users->onEachSide(1)->links() }}
        </div>
    </div>

    {{-- Delete Modal Alert --}}
    <template x-teleport="body">
        <div x-show="openDelete" x-cloak x-on:keydown.escape.window="openDelete = false"
            class="fixed inset-0 z-50 flex items-center justify-center p-4">

            <div x-show="openDelete"
                x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                class="absolute inset-0 bg-on-surface/40" x-on:click="openDelete = false"></div>

            <div x-show="openDelete"
                x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                class="relative w-full max-w-sm bg-surface-container-lowest rounded-xl shadow-xl p-5">

                <h3 class="text-base font-extrabold text-on-surface tracking-tight">Hapus Akun User</h3>
                <p class="mt-2 text-sm text-on-surface-variant leading-relaxed">
                    User <span class="font-bold text-on-surface" x-text="selectedName"></span> akan dihapus permanen. Aksi ini tidak bisa dibatalkan.
                </p>

                <div class="mt-5 flex justify-end gap-2">
                    <x-button variant="ghost" x-on:click="openDelete = false">Batal</x-button>
                    <x-button variant="danger"
                        x-on:click="$wire.delete(selectedId); openDelete = false"
                        wire:loading.attr="disabled">
                        Hapus
                    </x-button>
                </div>
            </div>
        </div>
    </template>
</div>

