<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ArenaHub - Booking Lapangan Olahraga</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased" x-data="{ mobileMenu: false }">
    <nav class="fixed top-0 left-0 right-0 z-50 bg-white/80 backdrop-blur-md border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-14 sm:h-16">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 sm:w-8 sm:h-8 bg-gradient-to-br from-emerald-600 to-lime-500 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <span class="text-lg sm:text-xl font-bold bg-gradient-to-r from-emerald-600 to-lime-500 bg-clip-text text-transparent">ArenaHub</span>
                </div>
                <div class="hidden md:flex items-center gap-6 lg:gap-8">
                    <a href="#features" class="text-sm lg:text-base text-gray-600 hover:text-emerald-600 transition">Fitur</a>
                    <a href="#how-it-works" class="text-sm lg:text-base text-gray-600 hover:text-emerald-600 transition">Cara Booking</a>
                    <a href="#popular" class="text-sm lg:text-base text-gray-600 hover:text-emerald-600 transition">Lapangan</a>
                    @auth
                        <a href="{{ route(Auth::user()->role === 'admin' ? 'admin.dashboard' : 'user.dashboard') }}" class="px-4 py-2 text-sm bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm lg:text-base text-gray-600 hover:text-emerald-600 transition">Masuk</a>
                        <a href="{{ route('register') }}" class="px-4 py-2 text-sm bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">Daftar</a>
                    @endauth
                </div>
                <button @click="mobileMenu = !mobileMenu" class="md:hidden p-2 rounded-lg text-gray-500 hover:bg-gray-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path :class="{'hidden': mobileMenu, 'inline-flex': !mobileMenu}" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path :class="{'hidden': !mobileMenu, 'inline-flex': mobileMenu}" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div x-cloak x-show="mobileMenu" x-transition class="pb-4 md:hidden">
                <div class="flex flex-col gap-2">
                    <a href="#features" @click="mobileMenu = false" class="px-3 py-2 text-sm text-gray-600 hover:bg-emerald-50 hover:text-emerald-600 rounded-lg transition">Fitur</a>
                    <a href="#how-it-works" @click="mobileMenu = false" class="px-3 py-2 text-sm text-gray-600 hover:bg-emerald-50 hover:text-emerald-600 rounded-lg transition">Cara Booking</a>
                    <a href="#popular" @click="mobileMenu = false" class="px-3 py-2 text-sm text-gray-600 hover:bg-emerald-50 hover:text-emerald-600 rounded-lg transition">Lapangan</a>
                    <div class="border-t border-gray-100 pt-2 mt-1">
                        @auth
                            <a href="{{ route(Auth::user()->role === 'admin' ? 'admin.dashboard' : 'user.dashboard') }}" @click="mobileMenu = false" class="block px-3 py-2 text-sm font-medium text-emerald-600 hover:bg-emerald-50 rounded-lg transition">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" @click="mobileMenu = false" class="block px-3 py-2 text-sm text-gray-600 hover:bg-emerald-50 rounded-lg transition">Masuk</a>
                            <a href="{{ route('register') }}" @click="mobileMenu = false" class="block px-3 py-2 text-sm font-medium text-emerald-600 hover:bg-emerald-50 rounded-lg transition">Daftar</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <main>
        <section class="pt-24 sm:pt-32 pb-16 sm:pb-20 px-4 bg-gradient-to-br from-emerald-50 via-white to-lime-50">
            <div class="max-w-7xl mx-auto text-center">
                <h1 class="text-3xl sm:text-5xl md:text-6xl font-bold text-gray-900 mb-4 sm:mb-6 leading-tight">
                    Booking Lapangan Olahraga
                    <span class="block sm:inline bg-gradient-to-r from-emerald-600 to-lime-500 bg-clip-text text-transparent">Mudah & Cepat</span>
                </h1>
                <p class="text-base sm:text-xl text-gray-600 mb-8 sm:mb-10 max-w-2xl mx-auto px-2">
                    Temukan dan booking lapangan olahraga favoritmu dengan mudah. Dari futsal hingga badminton, semua ada di ArenaHub.
                </p>
                <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 justify-center px-4 sm:px-0">
                    <a href="{{ route('user.fields.index') }}" class="w-full sm:w-auto px-6 sm:px-8 py-3 sm:py-4 bg-gradient-to-r from-emerald-600 to-lime-500 text-white rounded-xl font-semibold hover:from-emerald-700 hover:to-lime-700 transition shadow-lg shadow-emerald-200 text-center">
                        Booking Sekarang
                    </a>
                    <a href="#how-it-works" class="w-full sm:w-auto px-6 sm:px-8 py-3 sm:py-4 bg-white text-gray-700 rounded-xl font-semibold border border-gray-200 hover:border-emerald-300 transition text-center">
                        Cara Booking
                    </a>
                </div>
            </div>
        </section>

        <section id="features" class="py-16 sm:py-20 px-4">
            <div class="max-w-7xl mx-auto">
                <h2 class="text-2xl sm:text-3xl font-bold text-center text-gray-900 mb-8 sm:mb-12">Kenapa Memilih ArenaHub?</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 sm:gap-6 lg:gap-8">
                    <div class="p-5 sm:p-6 bg-white rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
                        <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Booking Real-time</h3>
                        <p class="text-gray-600">Lihat jadwal kosong secara real-time dan booking langsung tanpa antri.</p>
                    </div>
                    <div class="p-6 bg-white rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
                        <div class="w-12 h-12 bg-lime-100 rounded-xl flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-lime-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Pembayaran Aman</h3>
                        <p class="text-gray-600">Upload bukti transfer dengan mudah dan dapatkan konfirmasi cepat dari admin.</p>
                    </div>
                    <div class="p-6 bg-white rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
                        <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">QR Check-in</h3>
                        <p class="text-gray-600">Check-in praktis dengan QR Code booking. Cukup scan, langsung main!</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="how-it-works" class="py-16 sm:py-20 px-4 bg-gray-50">
            <div class="max-w-7xl mx-auto">
                <h2 class="text-2xl sm:text-3xl font-bold text-center text-gray-900 mb-8 sm:mb-12">Cara Booking</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-8">
                    @php $steps = [
                        ['num' => '1', 'title' => 'Cari Lapangan', 'desc' => 'Temukan lapangan olahraga favoritmu', 'color' => 'emerald'],
                        ['num' => '2', 'title' => 'Pilih Jadwal', 'desc' => 'Pilih tanggal dan jam yang tersedia', 'color' => 'lime'],
                        ['num' => '3', 'title' => 'Bayar', 'desc' => 'Transfer dan upload bukti pembayaran', 'color' => 'green'],
                        ['num' => '4', 'title' => 'Main!', 'desc' => 'Check-in dengan QR Code dan bermain', 'color' => 'amber'],
                    ] @endphp
                    @foreach($steps as $step)
                    <div class="text-center">
                        <div class="w-16 h-16 bg-{{ $step['color'] }}-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-2xl font-bold text-{{ $step['color'] }}-600">{{ $step['num'] }}</span>
                        </div>
                        <h3 class="font-semibold text-gray-900 mb-2">{{ $step['title'] }}</h3>
                        <p class="text-gray-600 text-sm">{{ $step['desc'] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

        @if($popularFields->count() > 0)
        <section id="popular" class="py-16 sm:py-20 px-4">
            <div class="max-w-7xl mx-auto">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 mb-8 sm:mb-12">
                    <h2 class="text-2xl sm:text-3xl font-bold text-gray-900">Lapangan Populer</h2>
                    <a href="{{ route('user.fields.index') }}" class="text-sm sm:text-base text-emerald-600 hover:text-emerald-700 font-semibold">Lihat Semua &rarr;</a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                    @foreach($popularFields as $field)
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition group">
                        <div class="h-48 bg-gradient-to-br from-gray-200 to-gray-300 relative">
                            <img src="{{ $field->photoUrl() }}" alt="{{ $field->name }}" class="w-full h-full object-cover" loading="lazy">
                            <div class="absolute top-3 left-3">
                                <span class="px-3 py-1 bg-white/90 backdrop-blur-sm text-xs font-semibold text-emerald-600 rounded-full">{{ $field->sportType->name }}</span>
                            </div>
                        </div>
                        <div class="p-5">
                            <h3 class="font-semibold text-gray-900 mb-1">{{ $field->name }}</h3>
                            <p class="text-sm text-gray-500 mb-3">
                                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                {{ $field->location }}
                            </p>
                            <div class="flex justify-between items-center">
                                <span class="text-lg font-bold text-emerald-600">Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}<span class="text-sm text-gray-500 font-normal">/jam</span></span>
                                <a href="{{ route('user.fields.show', $field) }}" class="px-4 py-2 bg-emerald-50 text-emerald-600 rounded-lg text-sm font-semibold hover:bg-emerald-100 transition">Detail</a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        <footer class="bg-gray-900 text-gray-400 py-10 sm:py-12 px-4">
            <div class="max-w-7xl mx-auto">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 sm:gap-8">
                    <div>
                        <div class="flex items-center gap-2 mb-4">
                            <div class="w-8 h-8 bg-gradient-to-br from-emerald-500 to-lime-500 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                            </div>
                            <span class="text-xl font-bold text-white">ArenaHub</span>
                        </div>
                        <p class="text-sm">Platform booking lapangan olahraga terpercaya untuk kamu yang aktif dan suka berolahraga.</p>
                    </div>
                    <div>
                        <h4 class="font-semibold text-white mb-4">Menu</h4>
                        <ul class="space-y-2 text-sm">
                            <li><a href="#features" class="hover:text-white transition">Fitur</a></li>
                            <li><a href="#how-it-works" class="hover:text-white transition">Cara Booking</a></li>
                            <li><a href="#popular" class="hover:text-white transition">Lapangan</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-semibold text-white mb-4">Olahraga</h4>
                        <ul class="space-y-2 text-sm">
                            @foreach($sportTypes as $st)
                            <li><a href="{{ route('user.fields.index', ['sport_type' => $st->id]) }}" class="hover:text-white transition">{{ $st->name }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-semibold text-white mb-4">Kontak</h4>
                        <ul class="space-y-2 text-sm">
                            <li>hello@arenahub.com</li>
                            <li>+62 812 3456 7890</li>
                            <li>Jakarta, Indonesia</li>
                        </ul>
                    </div>
                </div>
                <div class="border-t border-gray-800 mt-8 pt-8 text-center text-sm">
                    &copy; {{ date('Y') }} ArenaHub. All rights reserved.
                </div>
            </div>
        </footer>
    </main>
</body>
</html>
