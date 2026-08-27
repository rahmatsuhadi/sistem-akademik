<x-guest-layout>
    <div class="mb-8 space-y-2">       
        <h2 class="text-2xl sm:text-3xl font-extrabold text-primary tracking-tight">Sistem Informasi Pesantren</h2>
        <p class="text-xs sm:text-sm text-on-surface-variant/80 leading-relaxed">
            Masuk ke portal manajemen akademik & pengasuhan santri.
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5" x-data="{ showPassword: false }">
        @csrf

        <div>
            <x-input-label for="email" value="Alamat Email / Username" class="text-xs font-bold uppercase tracking-wider text-primary mb-1.5 font-mono" />
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-secondary-dark">
                    <x-heroicon-o-user class="w-4 h-4" />
                </div>
                <x-input 
                    id="email" 
                    type="email" 
                    name="email" 
                    :value="old('email')" 
                    required 
                    autofocus 
                    autocomplete="username"
                    placeholder="Masukkan Email atau Username"
                    class="pl-10"
                    :error="$errors->has('email')"
                />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div>
            <x-input-label for="password" value="Password" class="text-xs font-bold uppercase tracking-wider text-primary mb-1.5 font-mono" />
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-secondary-dark">
                    <x-heroicon-o-lock-closed class="w-4 h-4" />
                </div>
                <x-input 
                    id="password" 
                    ::type="showPassword ? 'text' : 'password'"
                    name="password" 
                    required 
                    autocomplete="current-password"
                    placeholder="••••••••"
                    class="pl-10 pr-10"
                    :error="$errors->has('password')"
                />
                
                <button 
                    type="button" 
                    @click="showPassword = !showPassword" 
                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-secondary-dark hover:text-primary transition-colors focus:outline-none cursor-pointer"
                    aria-label="Toggle password visibility"
                >
                    <x-heroicon-o-eye x-show="!showPassword" class="w-4 h-4" />
                    <x-heroicon-o-eye-slash x-show="showPassword" x-cloak class="w-4 h-4" />
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div class="flex items-center justify-between text-xs pt-1">
            <label class="flex items-center gap-2 cursor-pointer select-none text-on-surface-variant/80 hover:text-primary">
                <input 
                    type="checkbox" 
                    name="remember" 
                    class="w-4 h-4 rounded border-outline text-primary accent-primary focus:ring-secondary cursor-pointer"
                >
                <span class="font-medium">Ingat Saya</span>
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="font-bold text-secondary-dark hover:text-primary transition-colors">
                    Lupa Password?
                </a>
            @endif
        </div>

        <x-button variant="primary" size="lg" type="submit" class="w-full">
            <span>Masuk ke Sistem</span>
            <x-heroicon-o-arrow-right class="w-4 h-4 text-on-primary-container group-hover:translate-x-1 transition-transform" />
        </x-button>
    </form>
</x-guest-layout>
