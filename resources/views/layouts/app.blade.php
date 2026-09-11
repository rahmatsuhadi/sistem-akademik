<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-surface text-on-surface">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SIAKAD') }} - {{ config('app.school_name', 'Pesantren') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/css/sidebar.css', 'resources/js/app.js'])
        @livewireStyles
        @stack('styles')

        <script>
            try {
                if (localStorage.getItem('sidebar_collapsed') === 'true') {
                    document.documentElement.classList.add('sidebar-collapsed');
                }
            } catch (e) {}
        </script>
    </head>
    <body class="h-full font-sans antialiased bg-surface text-on-surface min-h-screen">
        <div x-data="{ mobileOpen: false, sidebarCollapsed: false, init() { this.sidebarCollapsed = localStorage.getItem('sidebar_collapsed') === 'true'; this.$watch('sidebarCollapsed', value => { document.documentElement.classList.toggle('sidebar-collapsed', value); localStorage.setItem('sidebar_collapsed', value); }); } }" class="flex min-h-screen relative">
            <!-- Sidebar Navigation  -->
            @include('layouts.navigation')

            <!-- Main Content Area -->
            <div class="flex-1 flex flex-col min-w-0 bg-surface min-h-screen overflow-x-hidden">
                <!-- Top Header Banner -->
                @include('layouts.header')

                <!-- Main Content Slot -->
                <main class="flex-1 p-4 md:p-8 max-w-7xl w-full mx-auto custom-scrollbar">
                    {{ $slot }}
                </main>
            </div>
        </div>
        @livewireScripts
        @stack('scripts')
    </body>

</html>


