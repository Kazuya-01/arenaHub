<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pembayaran via Midtrans</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-900">Booking #{{ $booking->booking_code }}</h3>
                    <div class="mt-2 text-sm text-gray-600 space-y-1">
                        <p>Lapangan: {{ $booking->field->name }}</p>
                        <p>Tanggal: {{ $booking->booking_date->format('d M Y') }}</p>
                        <p>Jam: {{ $booking->start_time }} - {{ $booking->end_time }}</p>
                        <p>Total: <strong>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong></p>
                    </div>
                </div>

                <div class="p-6 text-center space-y-4">
                    <div id="loading" class="py-8">
                        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-emerald-600 mx-auto"></div>
                        <p class="mt-4 text-gray-600">Menyiapkan pembayaran...</p>
                    </div>

                    <div id="ready" class="hidden py-4 space-y-4">
                        <div class="text-6xl">🔒</div>
                        <h3 class="text-xl font-bold text-gray-900">Pembayaran Aman via Midtrans</h3>
                        <p class="text-sm text-gray-500">Klik tombol di bawah untuk membuka halaman pembayaran Midtrans</p>
                        <button id="pay-button"
                            class="w-full px-6 py-4 bg-gradient-to-r from-emerald-600 to-lime-500 text-white rounded-xl font-semibold hover:from-emerald-700 hover:to-lime-700 transition shadow-lg shadow-emerald-200 text-lg">
                            Bayar Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                        </button>
                    </div>

                    <div id="error-box" class="hidden p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg">
                        <p id="error-message">Gagal memproses pembayaran.</p>
                        <a href="{{ route('user.payments.pay', $booking) }}" class="mt-3 inline-block text-sm font-medium text-red-700 underline">Coba lagi</a>
                    </div>

                    <form id="midtrans-form" method="POST" action="{{ route('user.payments.midtrans-finish', [$booking, $payment]) }}" class="hidden">
                        @csrf
                        <input type="hidden" name="result_data" id="result-data">
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const snapToken = '{{ $snapToken }}';
            const loading = document.getElementById('loading');
            const ready = document.getElementById('ready');
            const errorBox = document.getElementById('error-box');
            const errorMessage = document.getElementById('error-message');
            const payButton = document.getElementById('pay-button');

            if (!snapToken) {
                loading.classList.add('hidden');
                errorBox.classList.remove('hidden');
                errorMessage.textContent = 'Gagal mendapatkan token pembayaran. Silakan coba lagi.';
                return;
            }

            loading.classList.add('hidden');
            ready.classList.remove('hidden');

            payButton.addEventListener('click', function() {
                payButton.disabled = true;
                payButton.textContent = 'Memproses...';
                snap.pay(snapToken, {
                    onSuccess: function(result) {
                        document.getElementById('result-data').value = JSON.stringify(result);
                        document.getElementById('midtrans-form').submit();
                    },
                    onPending: function(result) {
                        document.getElementById('result-data').value = JSON.stringify(result);
                        document.getElementById('midtrans-form').submit();
                    },
                    onError: function(result) {
                        payButton.disabled = false;
                        payButton.textContent = 'Bayar Rp {{ number_format($booking->total_price, 0, ',', '.') }}';
                        loading.classList.add('hidden');
                        ready.classList.add('hidden');
                        errorBox.classList.remove('hidden');
                        errorMessage.textContent = result.status_message || 'Pembayaran gagal. Silakan coba lagi.';
                    },
                    onClose: function() {
                        payButton.disabled = false;
                        payButton.textContent = 'Bayar Rp {{ number_format($booking->total_price, 0, ',', '.') }}';
                    }
                });
            });
        });
    </script>
    @endpush
</x-app-layout>
