<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Booking</h2>
    </x-slot>

    <div class="py-8 sm:py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
            @endif

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-4 sm:p-6 border-b border-gray-100">
                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-3">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">Booking #{{ $booking->booking_code }}</h3>
                            <p class="text-sm text-gray-500">{{ $booking->booking_date->format('l, d F Y') }}</p>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <span class="px-3 py-1 text-xs sm:text-sm rounded-full font-medium
                                @if($booking->status === 'approved') bg-green-100 text-green-700
                                @elseif($booking->status === 'pending') bg-yellow-100 text-yellow-700
                                @elseif($booking->status === 'completed') bg-blue-100 text-blue-700
                                @else bg-red-100 text-red-700
                                @endif">
                                {{ $booking->status }}
                            </span>
                            <span class="px-3 py-1 text-xs sm:text-sm rounded-full font-medium
                                @if($booking->payment_status === 'paid') bg-green-100 text-green-700
                                @elseif($booking->payment_status === 'waiting_confirmation') bg-yellow-100 text-yellow-700
                                @elseif($booking->payment_status === 'failed') bg-red-100 text-red-700
                                @else bg-gray-100 text-gray-700
                                @endif">
                                {{ $booking->payment_status }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="p-4 sm:p-6 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="p-3 bg-gray-50 rounded-lg">
                            <p class="text-xs text-gray-500 uppercase tracking-wider">Lapangan</p>
                            <p class="font-medium mt-0.5">{{ $booking->field->name }}</p>
                        </div>
                        <div class="p-3 bg-gray-50 rounded-lg">
                            <p class="text-xs text-gray-500 uppercase tracking-wider">Jenis Olahraga</p>
                            <p class="font-medium mt-0.5">{{ $booking->field->sportType->name }}</p>
                        </div>
                        <div class="p-3 bg-gray-50 rounded-lg">
                            <p class="text-xs text-gray-500 uppercase tracking-wider">Jam Booking</p>
                            <p class="font-medium mt-0.5">{{ $booking->start_time }} - {{ $booking->end_time }}</p>
                        </div>
                        <div class="p-3 bg-gray-50 rounded-lg">
                            <p class="text-xs text-gray-500 uppercase tracking-wider">Durasi</p>
                            <p class="font-medium mt-0.5">{{ $booking->duration }} jam</p>
                        </div>
                        <div class="p-3 bg-gray-50 rounded-lg">
                            <p class="text-xs text-gray-500 uppercase tracking-wider">Lokasi</p>
                            <p class="font-medium mt-0.5">{{ $booking->field->location }}</p>
                        </div>
                        <div class="p-3 bg-gray-50 rounded-lg">
                            <p class="text-xs text-gray-500 uppercase tracking-wider">Total Harga</p>
                            <p class="font-bold text-emerald-600 mt-0.5">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    @if($booking->checked_in_at)
                    <div class="p-4 bg-green-50 border border-green-200 rounded-lg">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-green-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <p class="text-green-700 font-medium text-sm">Sudah Check-in pada {{ $booking->checked_in_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>
                    @endif

                    @if($booking->qr_code)
                    <div class="p-4 sm:p-6 bg-gray-50 rounded-lg text-center">
                        <h4 class="font-semibold text-gray-900 mb-4">QR Code Booking</h4>
                        <img src="data:image/svg+xml;base64,{{ $booking->qr_code }}" alt="QR Code" class="mx-auto w-40 h-40 sm:w-48 sm:h-48">
                        <p class="text-sm text-gray-500 mt-2">Tunjukkan QR Code ini saat check-in</p>
                    </div>
                    @endif
                </div>

                <div class="p-4 sm:p-6 border-t border-gray-100">
                    @if($booking->payment_status === 'unpaid')
                        <a href="{{ route('user.payments.pay', $booking) }}" class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-emerald-600 to-lime-500 text-white rounded-xl font-semibold hover:from-emerald-700 hover:to-lime-700 transition shadow-lg shadow-emerald-200">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                            Bayar Sekarang
                        </a>
                    @elseif($booking->payment_status === 'waiting_confirmation' && $booking->payment)
                        <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                            <h4 class="font-semibold text-yellow-800 mb-2">Menunggu Konfirmasi</h4>
                            <div class="text-sm text-yellow-700 space-y-1">
                                @if($booking->payment->gateway && $booking->payment->gateway !== 'manual')
                                    <p>Metode: <strong>{{ ucwords(str_replace(['.', '_'], [' ', ' '], $booking->payment->gateway)) }}</strong></p>
                                    <p>Nominal: <strong>Rp {{ number_format($booking->payment->amount, 0, ',', '.') }}</strong></p>
                                    <p>Status: Menunggu verifikasi admin</p>
                                @else
                                    @if($booking->payment->sender_name)
                                    <p>Pengirim: {{ $booking->payment->sender_name }}</p>
                                    @endif
                                    @if($booking->payment->sender_bank)
                                    <p>Bank: {{ $booking->payment->sender_bank }}</p>
                                    @endif
                                    <p>Nominal: Rp {{ number_format($booking->payment->amount, 0, ',', '.') }}</p>
                                    <p>Status: Menunggu konfirmasi admin</p>
                                @endif
                            </div>
                        </div>
                    @elseif($booking->payment_status === 'paid')
                        <div class="p-4 bg-green-50 border border-green-200 rounded-lg">
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-green-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <h4 class="font-semibold text-green-800">Pembayaran Lunas</h4>
                            </div>
                            <p class="text-sm text-green-700 mt-1">Pembayaran berhasil dikonfirmasi. Selamat bermain!</p>
                        </div>
                    @elseif($booking->payment_status === 'failed' && $booking->payment)
                        <div class="p-4 bg-red-50 border border-red-200 rounded-lg">
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-red-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <h4 class="font-semibold text-red-800">Pembayaran Ditolak</h4>
                            </div>
                            <p class="text-sm text-red-700 mt-1">{{ $booking->payment->admin_notes ?: 'Tidak ada catatan.' }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
