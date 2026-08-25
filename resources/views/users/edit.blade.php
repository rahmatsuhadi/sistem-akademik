<x-app-layout>
    <div class="bg-surface-container-lowest rounded-md border border-outline-variant/10 shadow-xs px-5 sm:px-6 py-5 sm:py-6 mb-6">
        <div class="flex items-center gap-2 text-sm font-semibold text-on-surface-variant">
            <a href="{{ route('users.index') }}" wire:navigate class="inline-flex items-center gap-1 hover:text-primary transition">
                <x-heroicon-o-arrow-left class="w-4 h-4" />
                Kelola User
            </a>
            <span class="text-outline">/</span>
            <span class="text-primary">Edit User</span>
        </div>
        <div class="flex items-center gap-4 mt-3">
            <div>
                <h2 class="text-xl sm:text-lg font-extrabold text-on-surface tracking-tight">
                    Edit Data User
                </h2>
                <p class="text-sm text-on-surface-variant font-medium mt-0.5">{{ $user->name }} ({{ $user->email }})</p>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('users.update', $user) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <section class="bg-surface-container-lowest rounded-md border border-outline-variant/10 shadow-xs overflow-hidden">
            <div class="px-6 py-4 bg-surface-container/60 border-b border-outline-variant/15 flex items-center gap-2.5">
                <span class="inline-flex items-center justify-center w-8 h-8 text-primary">
                    <x-heroicon-o-user class="w-6 h-6" />
                </span>
                <div>
                    <h3 class="text-base font-extrabold text-on-surface">Informasi Akun</h3>
                    <p class="text-sm font-medium text-on-surface-variant">Perbarui profil dan peran pengguna</p>
                </div>
            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <x-input-label for="name" value="Nama Lengkap" :required="true" />
                    <x-input id="name" name="name" type="text" :value="old('name', $user->name)" :error="$errors->has('name')" required autofocus />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="email" value="Alamat Email" :required="true" />
                    <x-input id="email" name="email" type="email" :value="old('email', $user->email)" :error="$errors->has('email')" required />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="password" value="Password Baru (Opsional)" />
                    <x-input id="password" name="password" type="password" placeholder="Kosongkan jika tidak ingin diubah" :error="$errors->has('password')" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="role" value="Role / Peran" :required="true" />
                    <x-select id="role" name="role" :error="$errors->has('role')">
                        @foreach ($roles as $role)
                            <option value="{{ $role }}" {{ old('role', $user->role) === $role ? 'selected' : '' }}>
                                {{ ucfirst($role) }}
                            </option>
                        @endforeach
                    </x-select>
                    <x-input-error :messages="$errors->get('role')" class="mt-2" />
                </div>
            </div>

            <div class="px-6 py-4 bg-surface-container/40 border-t border-outline-variant/15 flex items-center justify-end gap-3">
                <a href="{{ route('users.index') }}" wire:navigate>
                    <x-button variant="ghost">Batal</x-button>
                </a>
                <x-button type="submit">Simpan Perubahan</x-button>
            </div>
        </section>
    </form>
</x-app-layout>