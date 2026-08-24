<x-app-layout>
    <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/10 px-5 sm:px-6 py-5 sm:py-6 mb-6">
        <div class="flex items-center gap-2 text-sm font-semibold text-on-surface-variant">
            <a href="{{ route('users.index') }}" class="inline-flex items-center gap-1 hover:text-primary transition">
                <x-heroicon-o-arrow-left class="w-4 h-4" />
                Kelola User
            </a>
            <span class="text-outline">/</span>
            <span class="text-primary">Edit User</span>
        </div>
        <div class="flex items-center gap-4 mt-3">
            <div class="w-12 h-12 rounded-xl bg-primary-fixed/25 text-primary flex items-center justify-center shrink-0">
                <x-heroicon-o-user class="w-6 h-6" />
            </div>
            <div>
                <h2 class="text-xl font-extrabold text-on-surface tracking-tight">Edit User</h2>
                <p class="text-sm text-on-surface-variant font-medium mt-0.5">{{ $user->name }}</p>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('users.update', $user) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <section class="bg-surface-container-lowest rounded-2xl border border-outline-variant/10 overflow-hidden">
            <div class="px-6 py-4 bg-surface-container/60 border-b border-outline-variant/15">
                <h3 class="text-base font-extrabold text-on-surface">Informasi Akun</h3>
                <p class="text-sm font-medium text-on-surface-variant">Data login dan peran pengguna</p>
            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <x-input-label for="name" value="Nama" :required="true" />
                    <x-input id="name" name="name" type="text" :value="old('name', $user->name)" :error="$errors->has('name')" required autofocus />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="email" value="Email" :required="true" />
                    <x-input id="email" name="email" type="email" :value="old('email', $user->email)" :error="$errors->has('email')" required />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="password" value="Password" />
                    <x-input id="password" name="password" type="password" placeholder="Kosongkan jika tidak diubah" :error="$errors->has('password')" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="role" value="Role" :required="true" />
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
                <a href="{{ route('users.index') }}">
                    <x-button variant="ghost">Batal</x-button>
                </a>
                <x-button type="submit">Update</x-button>
            </div>
        </section>
    </form>
</x-app-layout>