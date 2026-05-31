<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Jenis Olahraga</h2>
            <a href="{{ route('admin.sport-types.create') }}" class="self-start sm:self-auto px-4 py-2 bg-emerald-600 text-white rounded-lg text-sm font-semibold hover:bg-emerald-700 transition inline-flex items-center gap-1.5">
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

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="hidden sm:block overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Nama</th>
                                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Slug</th>
                                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Jumlah Lapangan</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($sportTypes as $st)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 font-medium">{{ $st->name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $st->slug }}</td>
                                <td class="px-6 py-4 text-sm">{{ $st->fields_count }}</td>
                                <td class="px-6 py-4 text-right space-x-2">
                                    <a href="{{ route('admin.sport-types.edit', $st) }}" class="text-emerald-600 hover:text-emerald-800 text-sm">Edit</a>
                                    <form method="POST" action="{{ route('admin.sport-types.destroy', $st) }}" class="inline" onsubmit="return confirm('Hapus jenis olahraga ini?')">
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
                    @foreach($sportTypes as $st)
                    <div class="p-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="font-medium text-gray-900">{{ $st->name }}</h4>
                                <p class="text-xs text-gray-500">{{ $st->slug }} · {{ $st->fields_count }} lapangan</p>
                            </div>
                            <div class="flex gap-3 text-sm shrink-0">
                                <a href="{{ route('admin.sport-types.edit', $st) }}" class="text-emerald-600 hover:text-emerald-800 font-medium">Edit</a>
                                <form method="POST" action="{{ route('admin.sport-types.destroy', $st) }}" class="inline" onsubmit="return confirm('Hapus jenis olahraga ini?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-600 hover:text-red-800 font-medium">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="mt-6">{{ $sportTypes->links() }}</div>
        </div>
    </div>
</x-app-layout>
