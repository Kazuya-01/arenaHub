<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Konfirmasi Pembayaran</h2>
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
                                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Booking</th>
                                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">User</th>
                                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Metode</th>
                                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Pengirim</th>
                                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Nominal</th>
                                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($payments as $payment)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm font-medium">{{ $payment->booking->booking_code }}</td>
                                <td class="px-6 py-4 text-sm">{{ $payment->booking->user->name }}</td>
                                <td class="px-6 py-4 text-sm">
                                    @if($payment->gateway && $payment->gateway !== 'manual')
                                        <span class="font-medium">{{ ucwords(str_replace(['.', '_'], [' ', ' '], $payment->gateway)) }}</span>
                                    @else
                                        <span>Transfer Manual</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    @if($payment->gateway && $payment->gateway !== 'manual')
                                        @php $data = $payment->gateway_data; @endphp
                                        @if($data && isset($data['va_number']))
                                            <span class="font-mono text-xs">{{ $data['va_number'] }}</span>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    @else
                                        {{ $payment->sender_name ?: '-' }}
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs rounded-full font-medium
                                        @if($payment->status === 'valid') bg-green-100 text-green-700
                                        @elseif($payment->status === 'invalid') bg-red-100 text-red-700
                                        @else bg-yellow-100 text-yellow-700
                                        @endif">{{ $payment->status }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('admin.payments.show', $payment) }}" class="text-emerald-600 hover:text-emerald-800 text-sm">Detail</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="sm:hidden divide-y divide-gray-100">
                    @foreach($payments as $payment)
                    <a href="{{ route('admin.payments.show', $payment) }}" class="block p-4 hover:bg-gray-50 transition">
                        <div class="flex items-center justify-between mb-2">
                            <span class="font-mono font-semibold text-emerald-600">{{ $payment->booking->booking_code }}</span>
                            <span class="px-2 py-0.5 text-xs rounded-full font-medium
                                @if($payment->status === 'valid') bg-green-100 text-green-700
                                @elseif($payment->status === 'invalid') bg-red-100 text-red-700
                                @else bg-yellow-100 text-yellow-700
                                @endif">{{ $payment->status }}</span>
                        </div>
                        <div class="space-y-1 text-sm text-gray-600">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                {{ $payment->booking->user->name }}
                            </div>
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Rp {{ number_format($payment->amount, 0, ',', '.') }}
                            </div>
                            <div>
                                {{ $payment->sender_name ?: ($payment->gateway ? ucwords(str_replace(['.', '_'], [' ', ' '], $payment->gateway)) : 'Manual') }}
                            </div>
                        </div>
                        <div class="mt-2 text-xs text-emerald-600 font-medium">Detail →</div>
                    </a>
                    @endforeach
                </div>
            </div>
            <div class="mt-6">{{ $payments->links() }}</div>
        </div>
    </div>
</x-app-layout>
