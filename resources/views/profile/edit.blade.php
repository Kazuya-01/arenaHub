<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Profil Saya</h2>
    </x-slot>

    <div class="py-8 sm:py-12">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6 sm:space-y-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-emerald-600 to-lime-500 px-6 py-8 text-center">
                    <div class="w-20 h-20 mx-auto bg-white/20 backdrop-blur rounded-full flex items-center justify-center mb-3">
                        <span class="text-3xl font-bold text-white">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                    </div>
                    <h3 class="text-xl font-bold text-white">{{ Auth::user()->name }}</h3>
                    <p class="text-emerald-100 text-sm">{{ Auth::user()->email }}</p>
                </div>
                <div class="px-4 sm:px-6 py-4 grid grid-cols-3 gap-2 sm:gap-4 text-center text-sm border-b border-gray-100">
                    <div>
                        <p class="font-bold text-gray-900 text-base sm:text-lg">{{ Auth::user()->bookings()->count() }}</p>
                        <p class="text-gray-500 text-xs sm:text-sm">Booking</p>
                    </div>
                    <div>
                        <p class="font-bold text-gray-900 text-base sm:text-lg">{{ Auth::user()->bookings()->where('status', 'completed')->count() }}</p>
                        <p class="text-gray-500 text-xs sm:text-sm">Selesai</p>
                    </div>
                    <div class="truncate">
                        <p class="font-bold text-emerald-600 text-base sm:text-lg truncate">{{ Auth::user()->phone ?? '-' }}</p>
                        <p class="text-gray-500 text-xs sm:text-sm">WhatsApp</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-4 sm:px-6 py-4 border-b border-gray-100 flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-emerald-100 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h3 class="font-semibold text-gray-900">Informasi Profil</h3>
                        <p class="text-xs text-gray-500">Perbarui informasi akun kamu</p>
                    </div>
                </div>
                <div class="p-4 sm:p-6">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-4 sm:px-6 py-4 border-b border-gray-100 flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-lime-100 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-lime-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h3 class="font-semibold text-gray-900">Kata Sandi</h3>
                        <p class="text-xs text-gray-500">Ganti kata sandi akun kamu</p>
                    </div>
                </div>
                <div class="p-4 sm:p-6">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-red-100 overflow-hidden">
                <div class="px-4 sm:px-6 py-4 border-b border-red-100 flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-red-100 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h3 class="font-semibold text-red-900">Hapus Akun</h3>
                        <p class="text-xs text-red-500">Hapus akun dan semua data kamu secara permanen</p>
                    </div>
                </div>
                <div class="p-4 sm:p-6">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
