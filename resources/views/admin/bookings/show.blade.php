<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Booking #{{ $booking->booking_code }}</h2>
    </x-slot>

    <div class="py-8 sm:py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-4 sm:p-6 border-b border-gray-100">
                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-3">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">Booking #{{ $booking->booking_code }}</h3>
                            <p class="text-sm text-gray-500">{{ $booking->booking_date->format('l, d F Y') }}</p>
                        </div>
                        <span class="self-start px-3 py-1 text-sm rounded-full font-medium
                            @if($booking->status === 'approved') bg-green-100 text-green-700
                            @elseif($booking->status === 'pending') bg-yellow-100 text-yellow-700
                            @elseif($booking->status === 'completed') bg-blue-100 text-blue-700
                            @else bg-red-100 text-red-700
                            @endif">{{ $booking->status }}</span>
                    </div>
                </div>

                <div class="p-4 sm:p-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="p-3 bg-gray-50 rounded-lg">
                        <p class="text-xs text-gray-500 uppercase tracking-wider">User</p>
                        <p class="font-medium mt-0.5">{{ $booking->user->name }}</p>
                        <p class="text-sm text-gray-500">{{ $booking->user->email }}</p>
                    </div>
                    <div class="p-3 bg-gray-50 rounded-lg">
                        <p class="text-xs text-gray-500 uppercase tracking-wider">Lapangan</p>
                        <p class="font-medium mt-0.5">{{ $booking->field->name }}</p>
                        <p class="text-sm text-gray-500">{{ $booking->field->sportType->name }}</p>
                    </div>
                    <div class="p-3 bg-gray-50 rounded-lg">
                        <p class="text-xs text-gray-500 uppercase tracking-wider">Jam Booking</p>
                        <p class="font-medium mt-0.5">{{ $booking->start_time }} - {{ $booking->end_time }} ({{ $booking->duration }} jam)</p>
                    </div>
                    <div class="p-3 bg-gray-50 rounded-lg">
                        <p class="text-xs text-gray-500 uppercase tracking-wider">Total Harga</p>
                        <p class="font-bold text-emerald-600 mt-0.5">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                    </div>
                    <div class="p-3 bg-gray-50 rounded-lg">
                        <p class="text-xs text-gray-500 uppercase tracking-wider">Status Pembayaran</p>
                        <p class="font-medium mt-0.5">{{ $booking->payment_status }}</p>
                    </div>
                    <div class="p-3 bg-gray-50 rounded-lg">
                        <p class="text-xs text-gray-500 uppercase tracking-wider">Check-in</p>
                        <p class="font-medium mt-0.5">{{ $booking->checked_in_at ? $booking->checked_in_at->format('d M Y H:i') : '-' }}</p>
                    </div>
                </div>

                @if($booking->payment)
                <div class="p-4 sm:p-6 border-t border-gray-100">
                    <h4 class="font-semibold text-gray-900 mb-4">Informasi Pembayaran</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="p-3 bg-gray-50 rounded-lg">
                            <p class="text-xs text-gray-500 uppercase tracking-wider">Pengirim</p>
                            <p class="font-medium mt-0.5">{{ $booking->payment->sender_name }}</p>
                        </div>
                        <div class="p-3 bg-gray-50 rounded-lg">
                            <p class="text-xs text-gray-500 uppercase tracking-wider">Bank</p>
                            <p class="font-medium mt-0.5">{{ $booking->payment->sender_bank }}</p>
                        </div>
                        <div class="p-3 bg-gray-50 rounded-lg">
                            <p class="text-xs text-gray-500 uppercase tracking-wider">Nominal</p>
                            <p class="font-medium mt-0.5">Rp {{ number_format($booking->payment->amount, 0, ',', '.') }}</p>
                        </div>
                        <div class="p-3 bg-gray-50 rounded-lg">
                            <p class="text-xs text-gray-500 uppercase tracking-wider">Status</p>
                            <span class="mt-0.5 inline-block px-2 py-1 text-xs rounded-full font-medium
                                @if($booking->payment->status === 'valid') bg-green-100 text-green-700
                                @elseif($booking->payment->status === 'invalid') bg-red-100 text-red-700
                                @else bg-yellow-100 text-yellow-700
                                @endif">{{ $booking->payment->status }}</span>
                        </div>
                    </div>
                    @if($booking->payment->payment_proof)
                    <div class="mt-4">
                        <p class="text-sm text-gray-500 mb-2">Bukti Pembayaran</p>
                        <img src="{{ Storage::url($booking->payment->payment_proof) }}" class="w-full sm:max-w-sm rounded-lg border">
                    </div>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
