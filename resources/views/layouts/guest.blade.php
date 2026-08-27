<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-surface text-on-surface">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SIAKAD Pesantren') }} - {{ config('app.school_name', 'Pondok Pesantren Indah Permata') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles

        <style>
            .bg-manuscript-pattern {
                background-color: #0F382C;
                background-image: radial-gradient(#C58B43 0.65px, transparent 0.65px);
                background-size: 24px 24px;
            }
        </style>
    </head>
    <body class="h-full font-sans antialiased text-on-surface bg-surface selection:bg-secondary selection:text-white">

        <main class="min-h-screen grid grid-cols-1 lg:grid-cols-2">

            <section class="flex flex-col justify-between p-6 sm:p-10 lg:p-14 xl:p-16 bg-white min-h-screen border-r border-outline/60 z-10">
                
                <header class="flex items-center justify-between">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <x-application-logo />
                        <div class="flex flex-col min-w-0">
                            <h1 class="font-bold text-sm tracking-wider text-primary uppercase leading-none truncate">
                                {{ config('app.name', 'SIAKAD Pesantren') }}
                            </h1>
                            <p class="text-xs text-secondary-dark tracking-wide truncate mt-0.5 font-medium">
                                {{ config('app.school_name', 'Pondok Pesantren Indah Permata') }}
                            </p>
                        </div>
                    </div>

                </header>

                <div class="my-auto py-8 max-w-md w-full mx-auto">
                    {{ $slot }}
                </div>

            </section>

            <section class="hidden lg:flex flex-col justify-between p-12 xl:p-16 bg-primary text-surface-bright relative overflow-hidden select-none border-l border-secondary/30">
                
                <div class="absolute inset-0 pointer-events-none">
                    <div class="absolute inset-0 opacity-20 bg-manuscript-pattern"></div>
                    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-secondary/10 rounded-full blur-3xl"></div>

                    <svg class="absolute inset-0 w-full h-full opacity-[0.06] text-on-primary-container" fill="none" stroke="currentColor" viewBox="0 0 800 800">
                        <pattern id="islamic-lattice" width="100" height="100" patternUnits="userSpaceOnUse">
                            <path d="M50 0 L100 50 L50 100 L0 50 Z" stroke="currentColor" stroke-width="1.5" fill="none"/>
                            <circle cx="50" cy="50" r="22" stroke="currentColor" stroke-width="1.5" fill="none"/>
                            <polygon points="50,25 56,44 75,50 56,56 50,75 44,56 25,50 44,44" stroke="currentColor" stroke-width="1" fill="none"/>
                        </pattern>
                        <rect width="100%" height="100%" fill="url(#islamic-lattice)"/>
                    </svg>

                    <div class="absolute -right-16 -bottom-16 opacity-5 text-on-primary-container">
                        <x-heroicon-o-academic-cap class="w-[500px] h-[500px]" />
                    </div>
                </div>


                <div class="relative z-10 max-w-lg mx-auto w-full my-auto text-center">
                    <div class="p-8 sm:p-10 rounded-xl bg-primary-container/80 border border-secondary/40 shadow-2xl relative backdrop-blur-sm">
                        
                        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-32 h-1 bg-secondary rounded-full"></div>

                        <div class="w-12 h-12 mx-auto mb-5 rounded-full bg-primary-dark border border-secondary/50 flex items-center justify-center shadow">
                            <x-heroicon-o-book-open class="w-6 h-6 text-on-primary-container" />
                        </div>

                        <p class="font-arabic text-2xl sm:text-3xl text-on-primary-container mb-3 tracking-wide font-bold">
                            العِلْمُ بِلَا عَمَلٍ كَالشَّجَرِ بِلَا ثَمَرٍ
                        </p>

                        <h3 class="text-xl sm:text-2xl font-bold text-surface-bright tracking-tight leading-snug">
                            "Mengabdi untuk Ilmu & Akhlak Santri"
                        </h3>

                        <p class="text-xs text-outline mt-3 max-w-sm mx-auto leading-relaxed">
                            Menghubungkan pengasuhan, akademik, dan kedisiplinan santri dalam satu ledger terpadu.
                        </p>

                        <div class="flex justify-center items-center gap-1.5 mt-6">
                            <span class="w-1.5 h-1.5 rounded-full bg-secondary/40"></span>
                            <span class="w-2.5 h-2.5 rounded-full bg-secondary"></span>
                            <span class="w-1.5 h-1.5 rounded-full bg-secondary/40"></span>
                        </div>

                    </div>
                </div>


            </section>

        </main>

        @livewireScripts
    </body>
</html>
