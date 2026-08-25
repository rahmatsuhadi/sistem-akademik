
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SIAKAD Pesantren') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="font-sans text-on-surface antialiased bg-surface min-h-screen flex items-center justify-center p-4 selection:bg-primary-container selection:text-on-primary-container">
        <!-- Seamless Islamic Ornament Pattern Background -->
        <div class="fixed inset-0 pointer-events-none opacity-35 bg-repeat bg-center" style="background-image: url('{{ asset('images/islamic-pattern.jpg') }}'); background-size: 380px;"></div>

        <div class="relative w-full max-w-[420px] transition-all duration-300">
            <!-- Main Login Card Container -->
            <div class="bg-surface-container-low border border-outline-variant/40 rounded-2xl overflow-hidden">
                <!-- Header Badge / Icon -->
                <div class="pt-8 pb-4 text-center flex flex-col items-center">
                    <div class="mb-4">
                        <x-application-logo />
                    </div>

                    <h1 class="text-2xl font-bold text-on-surface tracking-tight">SIAKAD Pesantren</h1>
                    <p class="text-xs font-medium text-on-surface-variant/80 mt-1">Sistem Informasi Akademik Pesantren</p>
                </div>

                <!-- Form Content -->
                <div class="px-7 pb-8 pt-2">
                    {{ $slot }}
                </div>

                <!-- Footer Support Banner -->
                <div class="bg-surface-container-high/60 border-t border-outline-variant/30 py-3.5 px-6 text-center">
                    <p class="text-xs text-on-surface-variant">
                        Butuh bantuan? <a href="#" class="font-semibold text-primary hover:underline transition-colors">Hubungi IT Support</a>
                    </p>
                </div>
            </div>
        </div>
        @livewireScripts
    </body>
</html>

