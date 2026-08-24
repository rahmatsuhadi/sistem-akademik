<x-app-layout>
    <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/10 px-5 sm:px-6 py-5 sm:py-6 mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-primary-fixed/25 text-primary flex items-center justify-center shrink-0">
                <x-heroicon-o-users class="w-6 h-6" />
            </div>
            <div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-on-surface tracking-tight mt-1.5">Kelola User</h2>
                <p class="text-sm text-on-surface-variant font-medium mt-0.5">Kelola akun pengguna sistem secara terpusat.</p>
            </div>
        </div>
        <a href="{{ route('users.create') }}">
            <x-button><x-heroicon-o-plus class="w-4 h-4" />
                Tambah User
            </x-button>
        </a>
    </div>

    @if (session('success'))
        <div class="mb-5 flex items-center gap-3 p-4 bg-primary-fixed/20 border border-primary-fixed-dim/50 rounded-md">
            <div class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center text-primary shrink-0">
                <x-heroicon-o-check class="w-6 h-6" />
            </div>
            <p class="text-sm font-semibold text-on-primary-fixed-variant">{{ session('success') }}</p>
        </div>
    @endif
    @if (session('error'))
        <div class="mb-5 flex items-center gap-3 p-4 bg-error-container/40 border border-error-container rounded-md">
            <div class="w-8 h-8 rounded-full bg-error-container flex items-center justify-center text-error shrink-0">
                <x-heroicon-o-x-circle class="w-6 h-6" />
            </div>
            <p class="text-sm font-semibold text-on-error-container">{{ session('error') }}</p>
        </div>
    @endif

    <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/10 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-outline-variant/20">
                <thead class="bg-surface-container/60">
                    <tr>
                        <th class="px-6 py-3.5 text-left text-xs font-extrabold text-on-surface-variant">Nama</th>
                        <th class="px-6 py-3.5 text-left text-xs font-extrabold text-on-surface-variant">Email</th>
                        <th class="px-6 py-3.5 text-left text-xs font-extrabold text-on-surface-variant">Role</th>
                        <th class="px-6 py-3.5 text-left text-xs font-extrabold text-on-surface-variant hidden md:table-cell">Dibuat</th>
                        <th class="px-6 py-3.5 text-right text-xs font-extrabold text-on-surface-variant">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/15 bg-surface-container-lowest">
                    @forelse ($users as $user)
                        <tr class="hover:bg-surface-container-low/60 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <x-avatar :name="$user->name" />
                                    <div class="text-sm font-extrabold text-on-surface">{{ $user->name }}</div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-on-surface-variant">{{ $user->email }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold {{ $user->role === 'admin' ? 'bg-primary-fixed/30 text-on-primary-fixed-variant' : 'bg-surface-container text-on-surface-variant' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-on-surface-variant hidden md:table-cell">
                                {{ $user->created_at->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('users.edit', $user) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold text-on-surface-variant bg-surface-container hover:bg-surface-container-high hover:text-on-surface transition">
                                        <x-heroicon-o-pencil-square class="w-4 h-4" />
                                        Edit
                                    </a>
                                    @if ($user->id !== auth()->id())
                                        <form action="{{ route('users.destroy', $user) }}" method="POST"
                                              onsubmit="return confirm('Yakin hapus user ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold text-error bg-error-container/40 hover:bg-error-container transition">
                                                <x-heroicon-o-trash class="w-4 h-4" />
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="w-14 h-14 rounded-xl bg-surface-container flex items-center justify-center text-outline">
                                        <x-heroicon-o-users class="w-6 h-6" />
                                    </div>
                                    <div>
                                        <p class="text-base font-extrabold text-on-surface">Belum ada user</p>
                                        <p class="text-sm font-medium text-outline mt-1">Tambahkan user baru untuk mulai menggunakan sistem.</p>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-3 border-t border-outline-variant/15">
            {{ $users->links() }}
        </div>
    </div>
</x-app-layout>
