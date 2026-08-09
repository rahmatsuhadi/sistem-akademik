<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Guru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <p class="text-gray-600">
                    Selamat datang, <strong>{{ auth()->user()->name }}</strong>! Kamu login sebagai <strong>Guru</strong>.
                </p>
                <p class="text-gray-500 mt-4 text-sm">
                    Fitur jadwal dan presensi akan tersedia setelah modul terkait diimplementasi.
                </p>
            </div>
        </div>
    </div>
</x-app-layout>
