<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Booking Saya</h2>
    </x-slot>

    <div class="py-8 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="hidden sm:block overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Kode</th>
                                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Lapangan</th>
                                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Tanggal</th>
                                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Jam</th>
                                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Total</th>
                                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
                                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Pembayaran</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($bookings as $booking)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 font-medium">{{ $booking->booking_code }}</td>
                                <td class="px-6 py-4 text-sm">{{ $booking->field->name }}</td>
                                <td class="px-6 py-4 text-sm">{{ $booking->booking_date->format('d M Y') }}</td>
                                <td class="px-6 py-4 text-sm">{{ $booking->start_time }} - {{ $booking->end_time }}</td>
                                <td class="px-6 py-4 text-sm font-medium">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs rounded-full font-medium
                                        @if($booking->status === 'approved') bg-green-100 text-green-700
                                        @elseif($booking->status === 'pending') bg-yellow-100 text-yellow-700
                                        @elseif($booking->status === 'completed') bg-blue-100 text-blue-700
                                        @else bg-red-100 text-red-700
                                        @endif">{{ $booking->status }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs rounded-full font-medium
                                        @if($booking->payment_status === 'paid') bg-green-100 text-green-700
                                        @elseif($booking->payment_status === 'waiting_confirmation') bg-yellow-100 text-yellow-700
                                        @elseif($booking->payment_status === 'failed') bg-red-100 text-red-700
                                        @else bg-gray-100 text-gray-700
                                        @endif">{{ $booking->payment_status }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('user.bookings.show', $booking) }}" class="text-emerald-600 hover:text-emerald-800 text-sm font-medium">Detail</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                                    Belum ada booking. <a href="{{ route('user.fields.index') }}" class="text-emerald-600">Booking sekarang!</a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="sm:hidden divide-y divide-gray-100">
                    @forelse($bookings as $booking)
                    <a href="{{ route('user.bookings.show', $booking) }}" class="block p-4 hover:bg-gray-50 transition">
                        <div class="flex items-center justify-between mb-2">
                            <span class="font-mono font-semibold text-emerald-600">{{ $booking->booking_code }}</span>
                            <span class="px-2 py-0.5 text-xs rounded-full font-medium
                                @if($booking->status === 'approved') bg-green-100 text-green-700
                                @elseif($booking->status === 'pending') bg-yellow-100 text-yellow-700
                                @elseif($booking->status === 'completed') bg-blue-100 text-blue-700
                                @else bg-red-100 text-red-700
                                @endif">{{ $booking->status }}</span>
                        </div>
                        <div class="space-y-1 text-sm text-gray-600">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                {{ $booking->field->name }}
                            </div>
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                {{ $booking->booking_date->format('d M Y') }} · {{ $booking->start_time }} - {{ $booking->end_time }}
                            </div>
                            <div class="flex items-center gap-2 font-medium text-gray-800">
                                <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                            </div>
                        </div>
                        <div class="mt-2 flex items-center gap-2">
                            <span class="px-2 py-0.5 text-xs rounded-full font-medium
                                @if($booking->payment_status === 'paid') bg-green-100 text-green-700
                                @elseif($booking->payment_status === 'waiting_confirmation') bg-yellow-100 text-yellow-700
                                @elseif($booking->payment_status === 'failed') bg-red-100 text-red-700
                                @else bg-gray-100 text-gray-700
                                @endif">{{ $booking->payment_status }}</span>
                            <span class="text-xs text-emerald-600 font-medium ml-auto">Detail →</span>
                        </div>
                    </a>
                    @empty
                    <div class="p-8 text-center text-gray-500">
                        <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Belum ada booking. <a href="{{ route('user.fields.index') }}" class="text-emerald-600 font-medium">Booking sekarang!</a>
                    </div>
                    @endforelse
                </div>
            </div>
            <div class="mt-6">
                {{ $bookings->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
