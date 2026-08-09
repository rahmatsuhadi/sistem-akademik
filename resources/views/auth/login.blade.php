<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-bold text-on-surface uppercase tracking-wider mb-1.5">
                Alamat Email
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-on-surface-variant/60">
                    <x-heroicon-o-envelope class="w-4 h-4" />
                </div>
                <x-input 
                    id="email" 
                    class="pl-9" 
                    type="email" 
                    name="email" 
                    :value="old('email')" 
                    placeholder="ustadz@pesantren.ac.id" 
                    required 
                    autofocus 
                    autocomplete="username" 
                />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <!-- Password -->
        <div x-data="{ showPassword: false }">
            <label for="password" class="block text-xs font-bold text-on-surface uppercase tracking-wider mb-1.5">
                Kata Sandi
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-on-surface-variant/60">
                    <x-heroicon-o-lock-closed class="w-4 h-4" />
                </div>
                <x-input 
                    id="password" 
                    ::type="showPassword ? 'text' : 'password'"
                    class="pl-9 pr-10" 
                    name="password" 
                    placeholder="••••••••" 
                    required 
                    autocomplete="current-password" 
                />
                <button 
                    type="button" 
                    @click="showPassword = !showPassword" 
                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-on-surface-variant/60 hover:text-on-surface transition-colors focus:outline-none"
                >
                    <x-heroicon-o-eye x-show="!showPassword" class="w-4 h-4" />
                    <x-heroicon-o-eye-slash x-show="showPassword" x-cloak class="w-4 h-4" />
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center pt-1">
            <label for="remember_me" class="inline-flex items-center cursor-pointer select-none">
                <input 
                    id="remember_me" 
                    type="checkbox" 
                    class="rounded border-outline-variant/80 text-primary shadow-sm focus:ring-primary/40 focus:ring-offset-0 w-4 h-4" 
                    name="remember"
                >
                <span class="ms-2 text-xs font-semibold text-on-surface-variant">Ingat Saya</span>
            </label>
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <x-button variant="primary" size="lg" type="submit" class="w-full shadow-md font-bold tracking-wide">
                Masuk
            </x-button>
        </div>
    </form>
</x-guest-layout>

