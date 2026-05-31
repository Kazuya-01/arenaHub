<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Laporan</h2>
            <div class="flex gap-2">
                <a href="{{ route('admin.reports.pdf', request()->query()) }}" class="px-4 py-2 bg-red-600 text-white rounded-lg text-sm font-semibold hover:bg-red-700 transition inline-flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    PDF
                </a>
                <a href="{{ route('admin.reports.excel', request()->query()) }}" class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-semibold hover:bg-green-700 transition inline-flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Excel
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <form method="GET" class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
                <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 sm:gap-4">
                    <div>
                        <input type="date" name="date_from" value="{{ request('date_from') }}" class="block w-full border-gray-300 rounded-lg shadow-sm focus:border-emerald-500 text-sm" placeholder="Dari">
                    </div>
                    <div>
                        <input type="date" name="date_to" value="{{ request('date_to') }}" class="block w-full border-gray-300 rounded-lg shadow-sm focus:border-emerald-500 text-sm" placeholder="Sampai">
                    </div>
                    <div>
                        <select name="status" class="block w-full border-gray-300 rounded-lg shadow-sm focus:border-emerald-500 text-sm">
                            <option value="">Semua Status</option>
                            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <button class="w-full px-4 py-2 bg-emerald-600 text-white rounded-lg text-sm font-semibold hover:bg-emerald-700 transition">Filter</button>
                    </div>
                </div>
                <div class="mt-3 text-right">
                    <p class="text-sm text-gray-500">Total Pendapatan: <strong class="text-emerald-600">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</strong></p>
                </div>
            </form>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="hidden sm:block overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Kode</th>
                                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">User</th>
                                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Lapangan</th>
                                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Tanggal</th>
                                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Jam</th>
                                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Total</th>
                                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
                                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Pembayaran</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($bookings as $booking)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium text-sm">{{ $booking->booking_code }}</td>
                                <td class="px-4 py-3 text-sm">{{ $booking->user->name }}</td>
                                <td class="px-4 py-3 text-sm">{{ $booking->field->name }}</td>
                                <td class="px-4 py-3 text-sm">{{ $booking->booking_date->format('d M Y') }}</td>
                                <td class="px-4 py-3 text-sm">{{ $booking->start_time }} - {{ $booking->end_time }}</td>
                                <td class="px-4 py-3 text-sm">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 text-xs rounded-full font-medium
                                        @if($booking->status === 'approved') bg-green-100 text-green-700
                                        @elseif($booking->status === 'pending') bg-yellow-100 text-yellow-700
                                        @elseif($booking->status === 'completed') bg-blue-100 text-blue-700
                                        @else bg-red-100 text-red-700
                                        @endif">{{ $booking->status }}</span>
                                </td>
                                <td class="px-4 py-3 text-xs">{{ $booking->payment_status }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="px-4 py-8 text-center text-gray-500">Tidak ada data.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="sm:hidden divide-y divide-gray-100">
                    @forelse($bookings as $booking)
                    <div class="p-4">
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
                        <div class="mt-1 text-xs text-gray-500">Bayar: {{ $booking->payment_status }}</div>
                    </div>
                    @empty
                    <div class="p-8 text-center text-gray-500">Tidak ada data.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
