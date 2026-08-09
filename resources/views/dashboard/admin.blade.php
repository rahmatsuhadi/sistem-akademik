<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Admin') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Stat Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-500 text-sm">Total User</div>
                    <div class="text-3xl font-bold text-gray-900 mt-1">
                        {{ \App\Models\User::count() }}
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-500 text-sm">Admin</div>
                    <div class="text-3xl font-bold text-gray-900 mt-1">
                        {{ \App\Models\User::where('role', 'admin')->count() }}
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-500 text-sm">Guru</div>
                    <div class="text-3xl font-bold text-gray-900 mt-1">
                        {{ \App\Models\User::where('role', 'guru')->count() }}
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <a href="{{ route('users.index') }}" class="text-indigo-600 hover:underline text-sm font-medium">
                        Kelola User →
                    </a>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <p class="text-gray-600">
                    Selamat datang, <strong>{{ auth()->user()->name }}</strong>! Kamu login sebagai <strong>Admin</strong>.
                </p>
            </div>
        </div>
    </div>
</x-app-layout>
