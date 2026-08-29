<div class="p-6">
    <h2 class="text-xl font-bold mb-4">Manajemen Tahun Ajaran & Semester</h2>

    @if (session()->has('message'))
        <div class="p-3 mb-4 bg-green-100 text-green-800 rounded">
            {{ session('message') }}
        </div>
    @endif

    <form wire:submit.prevent="save" class="mb-6 p-4 bg-white rounded shadow space-y-4">
        <div>
            <label class="block font-medium">Tahun Ajaran (Contoh: 2026/2027)</label>
            <input type="text" wire:model="tahun" class="w-full border rounded p-2" required>
            @error('tahun') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block font-medium">Semester</label>
            <select wire:model="semester" class="w-full border rounded p-2">
                <option value="ganjil">Ganjil</option>
                <option value="genap">Genap</option>
            </select>
            @error('semester') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
    </form>

    <div class="bg-white rounded shadow overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b bg-gray-50">
                    <th class="p-3">Tahun</th>
                    <th class="p-3">Semester</th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tahunAjarans as $ta)
                    <tr class="border-b">
                        <td class="p-3">{{ $ta->tahun }}</td>
                        <td class="p-3 capitalize">{{ $ta->semester }}</td>
                        <td class="p-3">
                            @if ($ta->is_active)
                                <span class="px-2 py-1 text-xs bg-green-100 text-green-800 rounded-full font-bold">Aktif</span>
                            @else
                                <span class="px-2 py-1 text-xs bg-gray-100 text-gray-600 rounded-full">Tidak Aktif</span>
                            @endif
                        </td>
                        <td class="p-3">
                            @if (!$ta->is_active)
                                <button wire:click="activate({{ $ta->id }})" class="bg-emerald-600 text-white px-3 py-1 text-sm rounded">Aktifkan</button>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
