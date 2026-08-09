<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-surface">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SIAKAD') }} - {{ config('app.school_name', 'Pesantren') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-surface text-on-surface min-h-screen">
        <div class="flex min-h-screen">
            <!-- Sidebar Navigation (Kiri) -->
            @include('layouts.navigation')

            <!-- Main Right Container -->
            <div class="flex-1 flex flex-col min-w-0 bg-surface">
                <!-- Top Dark Header Banner (Nuansa Pesantren / Islamic Portal) -->
                <header class="bg-primary text-on-primary px-8 pt-8 pb-16 relative">
                    <div class="max-w-7xl mx-auto flex items-start justify-between">
                        <div>
                            <h1 class="text-2xl font-bold tracking-tight">Assalamu'alaikum, {{ Auth::user()->name }}</h1>
                            <p class="text-xs text-on-primary-container/80 mt-1 font-medium">Selamat datang di {{ config('app.name', 'SIAKAD') }} {{ config('app.school_name', 'Darul Falah Cijati') }}</p>
                        </div>

                        
                        <!-- Top Right User & Icons -->
                        <div class="flex items-center gap-6">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-surface-container-lowest text-primary font-bold flex items-center justify-center text-sm shadow-md overflow-hidden">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                                </div>
                                <div class="text-right">
                                    <div class="text-sm font-bold leading-tight">{{ Auth::user()->name }}</div>
                                    <div class="text-[11px] text-on-primary-container font-medium">{{ Auth::user()->email }}</div>
                                </div>
                            </div>
                            
                            <div class="flex items-center gap-2 text-on-primary">
                                <button class="p-1.5 hover:bg-primary-container/50 rounded-lg transition" title="Notifikasi">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 01-6 0v-1m6 0H9"/>
                                    </svg>
                                </button>
                                <button class="p-1.5 hover:bg-primary-container/50 rounded-lg transition" title="Pengaturan">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </header>


                <!-- Main Content Slot (Negative Margin to overlap top cards like in image) -->
                <main class="flex-1 px-8 pb-8 max-w-7xl w-full mx-auto -mt-8 relative z-20">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>


