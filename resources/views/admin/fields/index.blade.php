<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kelola Lapangan</h2>
            <a href="{{ route('admin.fields.create') }}" class="self-start sm:self-auto px-4 py-2 bg-emerald-600 text-white rounded-lg text-sm font-semibold hover:bg-emerald-700 transition inline-flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Baru
            </a>
        </div>
    </x-slot>

    <div class="py-8 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
            @endif

            <form method="GET" class="mb-6">
                <select name="sport_type" class="w-full sm:w-auto border-gray-300 rounded-lg shadow-sm focus:border-emerald-500 text-sm" onchange="this.form.submit()">
                    <option value="">Semua Olahraga</option>
                    @foreach($sportTypes as $st)
                        <option value="{{ $st->id }}" {{ request('sport_type') == $st->id ? 'selected' : '' }}>{{ $st->name }}</option>
                    @endforeach
                </select>
            </form>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="hidden sm:block overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Nama</th>
                                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Jenis</th>
                                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Harga</th>
                                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Lokasi</th>
                                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($fields as $field)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 font-medium">{{ $field->name }}</td>
                                <td class="px-6 py-4 text-sm">{{ $field->sportType->name }}</td>
                                <td class="px-6 py-4 text-sm">Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $field->location }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs rounded-full font-medium {{ $field->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                        {{ $field->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right space-x-2">
                                    <a href="{{ route('admin.fields.edit', $field) }}" class="text-emerald-600 hover:text-emerald-800 text-sm">Edit</a>
                                    <form method="POST" action="{{ route('admin.fields.destroy', $field) }}" class="inline" onsubmit="return confirm('Hapus lapangan ini?')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-600 hover:text-red-800 text-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="sm:hidden divide-y divide-gray-100">
                    @foreach($fields as $field)
                    <div class="p-4">
                        <div class="flex items-start justify-between mb-2">
                            <div>
                                <h4 class="font-medium text-gray-900">{{ $field->name }}</h4>
                                <p class="text-xs text-gray-500">{{ $field->sportType->name }} · {{ $field->location }}</p>
                            </div>
                            <span class="px-2 py-0.5 text-xs rounded-full font-medium shrink-0 {{ $field->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $field->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                        <p class="text-sm font-semibold text-emerald-600 mb-2">Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}/jam</p>
                        <div class="flex gap-3 text-sm">
                            <a href="{{ route('admin.fields.edit', $field) }}" class="text-emerald-600 hover:text-emerald-800 font-medium">Edit</a>
                            <form method="POST" action="{{ route('admin.fields.destroy', $field) }}" class="inline" onsubmit="return confirm('Hapus lapangan ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600 hover:text-red-800 font-medium">Hapus</button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="mt-6">{{ $fields->links() }}</div>
        </div>
    </div>
</x-app-layout>
