<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Check-in Booking</h2>
    </x-slot>

    <div class="py-8 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg flex items-center gap-3 text-sm">
                    <svg class="w-5 h-5 text-green-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg flex items-center gap-3 text-sm">
                    <svg class="w-5 h-5 text-red-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
                <div class="lg:col-span-3 space-y-4">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="px-4 py-3 border-b border-gray-100 flex items-center gap-2">
                            <div class="w-6 h-6 rounded-lg bg-emerald-100 flex items-center justify-center">
                                <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                                </svg>
                            </div>
                            <h3 class="text-sm font-semibold text-gray-900">Scan QR</h3>
                        </div>

                        <div class="p-3">
                            <div id="scanner-wrapper" class="relative">
                                <div id="qr-scanner" class="w-full max-w-[280px] mx-auto bg-gray-900 rounded-xl overflow-hidden relative" style="min-height: 200px;">
                                    <div id="scanner-loading" class="absolute inset-0 flex items-center justify-center bg-gray-900" style="z-index: 10;">
                                        <div class="text-center">
                                            <div class="w-10 h-10 border-4 border-emerald-400 border-t-transparent rounded-full animate-spin mx-auto"></div>
                                            <p class="mt-2 text-xs text-gray-400">Mengaktifkan kamera...</p>
                                        </div>
                                    </div>
                                    <div id="scanner-overlay" class="absolute inset-0 hidden" style="z-index: 5;">
                                        <div class="absolute inset-4 border-2 border-emerald-400 rounded-xl">
                                            <div class="absolute -top-0.5 -left-0.5 w-3 h-3 border-t-3 border-l-3 border-emerald-400 rounded-tl"></div>
                                            <div class="absolute -top-0.5 -right-0.5 w-3 h-3 border-t-3 border-r-3 border-emerald-400 rounded-tr"></div>
                                            <div class="absolute -bottom-0.5 -left-0.5 w-3 h-3 border-b-3 border-l-3 border-emerald-400 rounded-bl"></div>
                                            <div class="absolute -bottom-0.5 -right-0.5 w-3 h-3 border-b-3 border-r-3 border-emerald-400 rounded-br"></div>
                                            <div class="absolute left-0 right-0 top-0 h-0.5 bg-gradient-to-r from-transparent via-emerald-400 to-transparent animate-pulse" id="scan-line" style="z-index: 6;"></div>
                                        </div>
                                        <div class="absolute bottom-3 left-0 right-0 text-center">
                                            <p class="text-xs text-gray-300">Cari QR di dalam bingkai</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div id="scan-result" class="mt-3 hidden">
                                <div class="p-3 bg-emerald-50 border border-emerald-200 rounded-lg flex items-center gap-2">
                                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <div class="text-xs">
                                        <p class="text-emerald-800">Kode: <strong class="font-mono text-sm" id="scanned-code"></strong></p>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-3 flex gap-2">
                                <button id="start-scanner" class="flex-1 px-3 py-2 bg-gradient-to-r from-emerald-600 to-lime-500 text-white rounded-lg text-sm font-semibold hover:from-emerald-700 hover:to-lime-700 transition flex items-center justify-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    Scan
                                </button>
                                <button id="stop-scanner" class="flex-1 px-3 py-2 bg-red-500 text-white rounded-lg text-sm font-semibold hover:bg-red-600 transition flex items-center justify-center gap-1.5 hidden">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                    Stop
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="px-4 py-3 border-b border-gray-100 flex items-center gap-2">
                            <div class="w-6 h-6 rounded-lg bg-lime-100 flex items-center justify-center">
                                <svg class="w-3 h-3 text-lime-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                </svg>
                            </div>
                            <h3 class="text-sm font-semibold text-gray-900">Input Manual</h3>
                        </div>
                        <div class="p-4">
                            <form method="POST" action="{{ route('admin.check-ins.process') }}">
                                @csrf
                                <div class="flex gap-2">
                                    <div class="relative flex-1">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                            </svg>
                                        </div>
                                        <x-text-input id="booking_code" name="booking_code" type="text" class="block w-full pl-8 text-sm" placeholder="Kode booking..." required />
                                    </div>
                                    <button type="submit" class="px-4 py-2 bg-gradient-to-r from-emerald-600 to-lime-500 text-white rounded-lg text-sm font-semibold hover:from-emerald-700 hover:to-lime-700 transition shrink-0">
                                        Check-in
                                    </button>
                                </div>
                                <x-input-error :messages="$errors->get('booking_code')" class="mt-2" />
                            </form>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-9 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-4 sm:px-5 py-3 border-b border-gray-100 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                            </svg>
                            <h3 class="text-sm font-semibold text-gray-900">Booking Hari Ini</h3>
                            <span class="text-xs bg-blue-50 text-blue-600 px-2 py-0.5 rounded-full font-medium">{{ $approvedBookings->count() }}</span>
                        </div>
                    </div>
                    <div class="hidden sm:block overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-gray-50">
                                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Kode</th>
                                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">User</th>
                                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Lapangan</th>
                                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Jam</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($approvedBookings as $booking)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4">
                                        <span class="font-mono font-medium text-emerald-600 bg-emerald-50 px-2 py-1 rounded text-sm">{{ $booking->booking_code }}</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <div class="w-7 h-7 rounded-full bg-gray-200 flex items-center justify-center text-xs font-bold text-gray-600 shrink-0">
                                                {{ strtoupper(substr($booking->user->name, 0, 1)) }}
                                            </div>
                                            <span class="text-sm text-gray-700">{{ $booking->user->name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $booking->field->name }}</td>
                                    <td class="px-6 py-4">
                                        <span class="text-sm font-medium text-gray-700">{{ $booking->start_time }} - {{ $booking->end_time }}</span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center gap-2">
                                            <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            <p class="text-gray-500 font-medium">Tidak ada booking hari ini</p>
                                            <p class="text-xs text-gray-400">Semua booking sudah di-check-in atau tidak ada jadwal hari ini</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="sm:hidden divide-y divide-gray-100">
                        @forelse($approvedBookings as $booking)
                        <div class="p-4">
                            <span class="font-mono font-semibold text-emerald-600 bg-emerald-50 px-2 py-1 rounded text-sm">{{ $booking->booking_code }}</span>
                            <div class="mt-2 space-y-1 text-sm text-gray-600">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-full bg-gray-200 flex items-center justify-center text-xs font-bold text-gray-600 shrink-0">
                                        {{ strtoupper(substr($booking->user->name, 0, 1)) }}
                                    </div>
                                    {{ $booking->user->name }}
                                </div>
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    {{ $booking->field->name }}
                                </div>
                                <div class="flex items-center gap-2 font-medium text-gray-800">
                                    <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    {{ $booking->start_time }} - {{ $booking->end_time }}
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="p-8 text-center text-gray-500">
                            <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <p class="font-medium">Tidak ada booking hari ini</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const scannerEl = document.getElementById('qr-scanner');
            const startBtn = document.getElementById('start-scanner');
            const stopBtn = document.getElementById('stop-scanner');
            const scanResult = document.getElementById('scan-result');
            const scannedCode = document.getElementById('scanned-code');
            const bookingInput = document.getElementById('booking_code');
            const scannerLoading = document.getElementById('scanner-loading');
            const scannerOverlay = document.getElementById('scanner-overlay');
            let html5QrCode = null;
            let isScanning = false;

            function onScanSuccess(decodedText) {
                if (!isScanning) return;
                isScanning = false;

                if (html5QrCode) {
                    html5QrCode.stop().then(() => {
                        scannerOverlay.classList.add('hidden');
                    }).catch(() => {});
                }

                stopBtn.classList.add('hidden');
                startBtn.classList.remove('hidden');
                startBtn.innerHTML = `
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Scan Lagi
                `;

                let code = decodedText;
                try {
                    const data = JSON.parse(decodedText);
                    if (data.booking_code) {
                        code = data.booking_code;
                    }
                } catch {}

                scannedCode.textContent = code;
                scanResult.classList.remove('hidden');
                bookingInput.value = code;

                setTimeout(() => {
                    const submitBtn = document.querySelector('form button[type="submit"]');
                    if (submitBtn) submitBtn.click();
                }, 500);
            }

            startBtn.addEventListener('click', function() {
                if (html5QrCode) {
                    html5QrCode.stop().then(() => {
                        html5QrCode.clear();
                    }).catch(() => {});
                }

                scanResult.classList.add('hidden');
                isScanning = true;
                html5QrCode = new Html5Qrcode('qr-scanner');
                scannerLoading.classList.remove('hidden');
                startBtn.classList.add('hidden');
                stopBtn.classList.remove('hidden');

                html5QrCode.start(
                    { facingMode: 'environment' },
                    { fps: 15, qrbox: { width: 150, height: 150 } },
                    onScanSuccess,
                    function() {}
                ).then(() => {
                    scannerLoading.classList.add('hidden');
                    scannerOverlay.classList.remove('hidden');
                }).catch(function(err) {
                    scannerLoading.classList.add('hidden');
                    startBtn.classList.remove('hidden');
                    stopBtn.classList.add('hidden');
                    isScanning = false;
                    alert('Tidak dapat mengakses kamera: ' + err);
                });
            });

            stopBtn.addEventListener('click', function() {
                if (html5QrCode) {
                    html5QrCode.stop().then(() => {
                        html5QrCode.clear();
                    }).catch(() => {});
                }
                scannerOverlay.classList.add('hidden');
                stopBtn.classList.add('hidden');
                startBtn.classList.remove('hidden');
                startBtn.innerHTML = `
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Mulai Scan
                `;
                isScanning = false;
            });
        });
    </script>
    @endpush
</x-app-layout>
