<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Admin Dashboard</h2>
    </x-slot>

    <div class="py-8 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6 mb-6 sm:mb-8">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6">
                    <div class="flex items-center gap-3 sm:gap-4">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 bg-emerald-100 rounded-xl flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-lg sm:text-2xl font-bold text-gray-900">{{ $totalFields }}</p>
                            <p class="text-xs sm:text-sm text-gray-500 truncate">Lapangan</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6">
                    <div class="flex items-center gap-3 sm:gap-4">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 bg-green-100 rounded-xl flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-lg sm:text-2xl font-bold text-gray-900">{{ $totalUsers }}</p>
                            <p class="text-xs sm:text-sm text-gray-500 truncate">User</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6">
                    <div class="flex items-center gap-3 sm:gap-4">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 bg-lime-100 rounded-xl flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6 text-lime-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-lg sm:text-2xl font-bold text-gray-900">{{ $totalBookings }}</p>
                            <p class="text-xs sm:text-sm text-gray-500 truncate">Booking</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6">
                    <div class="flex items-center gap-3 sm:gap-4">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 bg-yellow-100 rounded-xl flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm sm:text-2xl font-bold text-emerald-600 truncate">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                            <p class="text-xs sm:text-sm text-gray-500 truncate">Pendapatan</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-6 mb-6 sm:mb-8">
                <div class="bg-gradient-to-br from-emerald-600 to-emerald-700 rounded-xl shadow-sm p-4 sm:p-6">
                    <p class="text-emerald-100 text-xs sm:text-sm mb-1">Booking Hari Ini</p>
                    <p class="text-2xl sm:text-3xl font-bold text-white">{{ $todayBookings }}</p>
                </div>
                <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-xl shadow-sm p-4 sm:p-6">
                    <p class="text-yellow-100 text-xs sm:text-sm mb-1">Menunggu Konfirmasi</p>
                    <p class="text-2xl sm:text-3xl font-bold text-white">{{ $pendingConfirmations }}</p>
                </div>
                <div class="bg-gradient-to-br from-lime-500 to-lime-600 rounded-xl shadow-sm p-4 sm:p-6">
                    <p class="text-lime-100 text-xs sm:text-sm mb-1">Lapangan Terpopuler</p>
                    <p class="text-lg sm:text-xl font-bold text-white truncate">{{ $mostBookedField?->name ?? '-' }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6 mb-6 sm:mb-8">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6">
                    <h3 class="font-semibold text-gray-900 mb-4 text-sm sm:text-base">Pendapatan per Bulan</h3>
                    <canvas id="revenueChart" height="200"></canvas>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6">
                    <h3 class="font-semibold text-gray-900 mb-4 text-sm sm:text-base">Booking per Bulan</h3>
                    <canvas id="bookingChart" height="200"></canvas>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6">
                    <h3 class="font-semibold text-gray-900 mb-4 text-sm sm:text-base">Jenis Olahraga Terpopuler</h3>
                    <canvas id="sportTypeChart" height="200"></canvas>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6">
                    <h3 class="font-semibold text-gray-900 mb-4 text-sm sm:text-base">Jam Booking Terramai</h3>
                    <canvas id="peakHourChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const colors = ['#059669', '#10b981', '#34d399', '#84cc16', '#65a30d', '#eab308'];

        new Chart(document.getElementById('revenueChart'), {
            type: 'bar',
            data: {
                labels: [@foreach($revenuePerMonth as $r) '{{ $r->month }}', @endforeach],
                datasets: [{
                    label: 'Pendapatan',
                    data: [@foreach($revenuePerMonth as $r) {{ $r->total }}, @endforeach],
                    backgroundColor: '#059669'
                }]
            },
            options: { responsive: true, plugins: { legend: { display: false } } }
        });

        new Chart(document.getElementById('bookingChart'), {
            type: 'line',
            data: {
                labels: [@foreach($bookingsPerMonth as $b) '{{ $b->month }}', @endforeach],
                datasets: [{
                    label: 'Booking',
                    data: [@foreach($bookingsPerMonth as $b) {{ $b->total }}, @endforeach],
                    borderColor: '#10b981',
                    tension: 0.3
                }]
            },
            options: { responsive: true, plugins: { legend: { display: false } } }
        });

        new Chart(document.getElementById('sportTypeChart'), {
            type: 'doughnut',
            data: {
                labels: [@foreach($sportTypeBookings as $s) '{{ $s->name }}', @endforeach],
                datasets: [{
                    data: [@foreach($sportTypeBookings as $s) {{ $s->total }}, @endforeach],
                    backgroundColor: colors
                }]
            },
            options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
        });

        new Chart(document.getElementById('peakHourChart'), {
            type: 'bar',
            data: {
                labels: [@foreach($peakHours as $p) '{{ $p->hour }}:00', @endforeach],
                datasets: [{
                    label: 'Booking',
                    data: [@foreach($peakHours as $p) {{ $p->total }}, @endforeach],
                    backgroundColor: colors[0]
                }]
            },
            options: { responsive: true, plugins: { legend: { display: false } } }
        });
    </script>
    @endpush
</x-app-layout>
