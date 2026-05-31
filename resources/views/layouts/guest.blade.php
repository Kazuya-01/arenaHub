<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'ArenaHub') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
        <div class="min-h-dvh flex">
        <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden bg-gradient-to-br from-emerald-700 via-emerald-600 to-lime-500">
            <div class="absolute inset-0 opacity-10">
                <div class="absolute top-10 left-10 w-72 h-72 bg-white rounded-full blur-3xl"></div>
                <div class="absolute bottom-20 right-10 w-96 h-96 bg-lime-300 rounded-full blur-3xl"></div>
                <div class="absolute top-1/3 right-1/4 w-48 h-48 bg-emerald-300 rounded-full blur-3xl"></div>
            </div>
            <div class="relative z-10 flex flex-col justify-between p-16 w-full">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <span class="text-2xl font-bold text-white">ArenaHub</span>
                </div>
                <div class="space-y-6">
                    <h1 class="text-4xl font-bold text-white leading-tight">
                        Siap untuk<br>
                        <span class="text-lime-200">Bermain?</span>
                    </h1>
                    <p class="text-emerald-100 text-lg max-w-md">
                        Booking lapangan olahraga favoritmu dengan mudah. Dari futsal hingga badminton, semua ada di sini.
                    </p>
                    <div class="flex gap-4">
                        <div class="flex -space-x-2">
                            <div class="w-10 h-10 rounded-full bg-emerald-400 border-2 border-emerald-600 flex items-center justify-center text-sm font-bold text-white">A</div>
                            <div class="w-10 h-10 rounded-full bg-lime-400 border-2 border-emerald-600 flex items-center justify-center text-sm font-bold text-white">B</div>
                            <div class="w-10 h-10 rounded-full bg-green-400 border-2 border-emerald-600 flex items-center justify-center text-sm font-bold text-white">C</div>
                            <div class="w-10 h-10 rounded-full bg-emerald-300 border-2 border-emerald-600 flex items-center justify-center text-sm font-bold text-white">D</div>
                        </div>
                        <p class="text-emerald-100 text-sm">Bergabung dengan <strong class="text-white">ribuan</strong> pengguna lainnya</p>
                    </div>
                </div>
                <p class="text-emerald-200 text-sm">&copy; {{ date('Y') }} ArenaHub. All rights reserved.</p>
            </div>
        </div>
        <div class="flex-1 flex flex-col justify-center items-center px-6 py-12 bg-gradient-to-br from-emerald-50 via-white to-lime-50">
                <div class="w-full max-w-sm sm:max-w-md">
                <div class="lg:hidden flex items-center gap-2 mb-6 sm:mb-10 justify-center">
                    <div class="w-8 h-8 sm:w-10 sm:h-10 bg-gradient-to-br from-emerald-600 to-lime-500 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <span class="text-xl sm:text-2xl font-bold bg-gradient-to-r from-emerald-600 to-lime-500 bg-clip-text text-transparent">ArenaHub</span>
                </div>
                <div class="bg-white rounded-2xl shadow-xl shadow-emerald-100/50 border border-emerald-100/50 px-5 py-6 sm:p-8">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>
</body>
</html>