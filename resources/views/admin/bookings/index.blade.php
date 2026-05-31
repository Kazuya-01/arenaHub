<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kelola Booking</h2>
    </x-slot>

    <div class="py-8 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <form method="GET" class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4">
                    <div>
                        <select name="status" class="block w-full border-gray-300 rounded-lg shadow-sm focus:border-emerald-500 text-sm" onchange="this.form.submit()">
                            <option value="">Semua Status</option>
                            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    <div>
                        <select name="payment_status" class="block w-full border-gray-300 rounded-lg shadow-sm focus:border-emerald-500 text-sm" onchange="this.form.submit()">
                            <option value="">Semua Bayar</option>
                            <option value="unpaid" {{ request('payment_status') === 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                            <option value="waiting_confirmation" {{ request('payment_status') === 'waiting_confirmation' ? 'selected' : '' }}>Menunggu</option>
                            <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="failed" {{ request('payment_status') === 'failed' ? 'selected' : '' }}>Failed</option>
                        </select>
                    </div>
                    <div>
                        <input type="date" name="date_from" value="{{ request('date_from') }}" class="block w-full border-gray-300 rounded-lg shadow-sm focus:border-emerald-500 text-sm" placeholder="Dari" onchange="this.form.submit()">
                    </div>
                    <div>
                        <input type="date" name="date_to" value="{{ request('date_to') }}" class="block w-full border-gray-300 rounded-lg shadow-sm focus:border-emerald-500 text-sm" placeholder="Sampai" onchange="this.form.submit()">
                    </div>
                </div>
            </form>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="hidden sm:block overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Kode</th>
                                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">User</th>
                                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Lapangan</th>
                                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Tanggal</th>
                                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Jam</th>
                                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Total</th>
                                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($bookings as $booking)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 font-medium text-sm">{{ $booking->booking_code }}</td>
                                <td class="px-6 py-4 text-sm">{{ $booking->user->name }}</td>
                                <td class="px-6 py-4 text-sm">{{ $booking->field->name }}</td>
                                <td class="px-6 py-4 text-sm">{{ $booking->booking_date->format('d M Y') }}</td>
                                <td class="px-6 py-4 text-sm">{{ $booking->start_time }} - {{ $booking->end_time }}</td>
                                <td class="px-6 py-4 text-sm">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs rounded-full font-medium
                                        @if($booking->status === 'approved') bg-green-100 text-green-700
                                        @elseif($booking->status === 'pending') bg-yellow-100 text-yellow-700
                                        @elseif($booking->status === 'completed') bg-blue-100 text-blue-700
                                        @else bg-red-100 text-red-700
                                        @endif">{{ $booking->status }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('admin.bookings.show', $booking) }}" class="text-emerald-600 hover:text-emerald-800 text-sm">Detail</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="sm:hidden divide-y divide-gray-100">
                    @foreach($bookings as $booking)
                    <a href="{{ route('admin.bookings.show', $booking) }}" class="block p-4 hover:bg-gray-50 transition">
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
                                <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                {{ $booking->user->name }}
                            </div>
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                {{ $booking->field->name }}
                            </div>
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                {{ $booking->booking_date->format('d M Y') }} · {{ $booking->start_time }} - {{ $booking->end_time }}
                            </div>
                            <div class="font-medium text-gray-800">
                                Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                            </div>
                        </div>
                        <div class="mt-2 text-xs text-emerald-600 font-medium">Detail →</div>
                    </a>
                    @endforeach
                </div>
            </div>
            <div class="mt-6">{{ $bookings->links() }}</div>
        </div>
    </div>
</x-app-layout>
