<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Cari Lapangan</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form method="GET" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <x-input-label for="search" value="Cari" />
                        <x-text-input id="search" name="search" type="text" class="mt-1 block w-full" placeholder="Nama lapangan atau lokasi..." value="{{ request('search') }}" />
                    </div>
                    <div>
                        <x-input-label for="sport_type" value="Jenis Olahraga" />
                        <select id="sport_type" name="sport_type" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                            <option value="">Semua</option>
                            @foreach($sportTypes as $st)
                                <option value="{{ $st->id }}" {{ request('sport_type') == $st->id ? 'selected' : '' }}>{{ $st->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <x-input-label for="price_max" value="Harga Maksimal" />
                        <x-text-input id="price_max" name="price_max" type="number" class="mt-1 block w-full" placeholder="Rp..." value="{{ request('price_max') }}" />
                    </div>
                    <div class="flex items-end gap-2">
                        <x-primary-button class="w-full justify-center">Filter</x-primary-button>
                        <a href="{{ route('user.fields.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-sm">Reset</a>
                    </div>
                </div>
            </form>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($fields as $field)
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition group">
                    <div class="h-48 bg-gradient-to-br from-gray-200 to-gray-300 relative">
                        <img src="{{ $field->photoUrl() }}" alt="{{ $field->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300" loading="lazy">
                        <div class="absolute top-3 left-3">
                            <span class="px-3 py-1 bg-white/90 backdrop-blur-sm text-xs font-semibold text-emerald-600 rounded-full">{{ $field->sportType->name }}</span>
                        </div>
                        @if(!$field->is_active)
                        <div class="absolute top-3 right-3">
                            <span class="px-3 py-1 bg-red-500 text-white text-xs font-semibold rounded-full">Tidak Aktif</span>
                        </div>
                        @endif
                    </div>
                    <div class="p-5">
                        <h3 class="font-semibold text-gray-900 mb-1">{{ $field->name }}</h3>
                        <p class="text-sm text-gray-500 mb-3">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            {{ $field->location }}
                        </p>
                        <div class="flex justify-between items-center">
                            <span class="text-lg font-bold text-emerald-600">Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}<span class="text-sm text-gray-500 font-normal">/jam</span></span>
                            <a href="{{ route('user.fields.show', $field) }}" class="px-4 py-2 bg-emerald-50 text-emerald-600 rounded-lg text-sm font-semibold hover:bg-emerald-100 transition">Detail</a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-3 text-center py-12 text-gray-500">
                    Tidak ada lapangan ditemukan.
                </div>
                @endforelse
            </div>

            <div class="mt-8">
                {{ $fields->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
