<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Pembayaran</h2>
    </x-slot>

    <div class="py-8 sm:py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6">
                    <h3 class="font-semibold text-gray-900 mb-4">Informasi Pembayaran</h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between items-center py-2 border-b border-gray-50">
                            <span class="text-gray-500">Kode Booking</span>
                            <span class="font-medium">{{ $payment->booking->booking_code }}</span>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b border-gray-50">
                            <span class="text-gray-500">User</span>
                            <span class="font-medium">{{ $payment->booking->user->name }}</span>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b border-gray-50">
                            <span class="text-gray-500">Lapangan</span>
                            <span class="font-medium">{{ $payment->booking->field->name }}</span>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b border-gray-50">
                            <span class="text-gray-500">Metode</span>
                            <span class="font-medium">{{ $payment->gateway ? ucwords(str_replace(['.', '_'], [' ', ' '], $payment->gateway)) : 'Manual' }}</span>
                        </div>
                        @if($payment->gateway && $payment->gateway !== 'manual')
                            @php $data = $payment->gateway_data; @endphp
                            @if($data && isset($data['va_number']))
                            <div class="flex justify-between items-center py-2 border-b border-gray-50">
                                <span class="text-gray-500">VA Number</span>
                                <span class="font-mono font-medium">{{ $data['va_number'] }}</span>
                            </div>
                            @endif
                            @if($data && isset($data['bank']))
                            <div class="flex justify-between items-center py-2 border-b border-gray-50">
                                <span class="text-gray-500">Bank</span>
                                <span class="font-medium">{{ strtoupper($data['bank']) }}</span>
                            </div>
                            @endif
                        @else
                        <div class="flex justify-between items-center py-2 border-b border-gray-50">
                            <span class="text-gray-500">Pengirim</span>
                            <span class="font-medium">{{ $payment->sender_name ?: '-' }}</span>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b border-gray-50">
                            <span class="text-gray-500">Bank</span>
                            <span class="font-medium">{{ $payment->sender_bank ?: '-' }}</span>
                        </div>
                        @endif
                        <div class="flex justify-between items-center py-2 border-b border-gray-50">
                            <span class="text-gray-500">Nominal</span>
                            <span class="font-bold text-emerald-600">Rp {{ number_format($payment->amount, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center py-2">
                            <span class="text-gray-500">Status</span>
                            <span class="px-2 py-1 text-xs rounded-full font-medium
                                @if($payment->status === 'valid') bg-green-100 text-green-700
                                @elseif($payment->status === 'invalid') bg-red-100 text-red-700
                                @else bg-yellow-100 text-yellow-700
                                @endif">{{ $payment->status }}</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6">
                    <h3 class="font-semibold text-gray-900 mb-4">Bukti Pembayaran</h3>
                    @if($payment->payment_proof)
                        <img src="{{ Storage::url($payment->payment_proof) }}" alt="Bukti Pembayaran" class="w-full rounded-lg border">
                    @else
                        <div class="p-8 text-center text-gray-400">
                            <svg class="w-16 h-16 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <p class="text-sm">Tidak ada bukti pembayaran.</p>
                        </div>
                    @endif
                </div>

                @if($payment->status === 'pending')
                <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6">
                    <h3 class="font-semibold text-gray-900 mb-4">Aksi</h3>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <form method="POST" action="{{ route('admin.payments.approve', $payment) }}">
                            @csrf
                            <button class="w-full sm:w-auto px-6 py-3 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 transition inline-flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Setujui Pembayaran
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.payments.reject', $payment) }}" onsubmit="return confirm('Tolak pembayaran ini?')">
                            @csrf
                            <div class="flex flex-col sm:flex-row gap-2 items-start">
                                <textarea name="admin_notes" placeholder="Alasan penolakan..." class="block w-full sm:w-64 border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500 text-sm" rows="2" required></textarea>
                                <button class="w-full sm:w-auto px-6 py-3 bg-red-600 text-white rounded-lg font-semibold hover:bg-red-700 transition inline-flex items-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    Tolak
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
