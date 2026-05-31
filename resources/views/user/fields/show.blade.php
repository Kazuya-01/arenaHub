<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $field->name }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="h-72 bg-gradient-to-br from-gray-200 to-gray-300">
                            <img src="{{ $field->photoUrl() }}" alt="{{ $field->name }}" class="w-full h-full object-cover" loading="lazy">
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                        <h3 class="font-semibold text-gray-900 mb-4">Deskripsi</h3>
                        <p class="text-gray-600">{{ $field->description ?: 'Tidak ada deskripsi.' }}</p>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                        <h3 class="font-semibold text-gray-900 mb-4">Fasilitas</h3>
                        @if($field->facilities && count($field->facilities) > 0)
                            <div class="flex flex-wrap gap-2">
                                @foreach($field->facilities as $facility)
                                    <span class="px-3 py-1 bg-emerald-50 text-emerald-600 text-sm rounded-full">{{ $facility }}</span>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500">Tidak ada informasi fasilitas.</p>
                        @endif
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                        <h3 class="font-semibold text-gray-900 mb-4">Informasi Lapangan</h3>
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-500">Jenis Olahraga</span>
                                <span class="font-medium">{{ $field->sportType->name }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Lokasi</span>
                                <span class="font-medium">{{ $field->location }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Harga</span>
                                <span class="font-bold text-emerald-600">Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}/jam</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Jam Operasional</span>
                                <span class="font-medium">{{ $field->opening_time }} - {{ $field->closing_time }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Status</span>
                                <span class="px-2 py-1 text-xs rounded-full font-medium {{ $field->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $field->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    @if($field->is_active)
                    <a href="{{ route('user.bookings.create', $field) }}" class="block w-full text-center px-6 py-3 bg-gradient-to-r from-emerald-600 to-lime-500 text-white rounded-xl font-semibold hover:from-emerald-700 hover:to-lime-700 transition shadow-lg shadow-emerald-200">
                        Booking Sekarang
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
